<?php
/**
 * Plugin Name: WC Precio BCV
 * Description: Muestra en WooCommerce el precio en bolívares según la tasa oficial del BCV.
 * Version:     0.1.0
 * Author:      José Antonio Salas
 * License:     GPL-2.0-or-later
 * Text Domain: wc-precio-bcv
 */

// Evita que alguien ejecute este archivo directamente desde el navegador.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Constantes del plugin.
define( 'WC_PRECIO_BCV_VERSION', '0.1.0' );
define( 'WC_PRECIO_BCV_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Añade el ajuste "Tasa BCV manual" en WooCommerce > Ajustes > General.
 *
 * @param array $settings Ajustes de la pestaña General.
 * @return array
 */
function wcpbcv_ajuste_tasa_manual( $settings ) {
	$settings[] = array(
		'title' => __( 'Precio en bolívares', 'wc-precio-bcv' ),
		'type'  => 'title',
		'id'    => 'wcpbcv_opciones',
	);

	$settings[] = array(
		'title'             => __( 'Tasa BCV manual (Bs por USD)', 'wc-precio-bcv' ),
		'desc'              => __( 'Se usa si no se puede obtener la tasa automática.', 'wc-precio-bcv' ),
		'id'                => 'wcpbcv_tasa_manual',
		'type'              => 'number',
		'custom_attributes' => array( 'step' => '0.01', 'min' => '0' ),
		'default'           => '',
	);

	$settings[] = array(
		'type' => 'sectionend',
		'id'   => 'wcpbcv_opciones',
	);

	return $settings;
}
add_filter( 'woocommerce_general_settings', 'wcpbcv_ajuste_tasa_manual' );


/**
 * Muestra el precio en bolívares debajo del precio del producto.
 */
function wcpbcv_mostrar_precio_bolivares() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$tasa   = (float) get_option( 'wcpbcv_tasa_manual', 0 );
	$precio = (float) wc_get_price_to_display( $product );

	if ( $tasa <= 0 || $precio <= 0 ) {
		return;
	}

	$precio_bs = $precio * $tasa;

	printf(
		'<p class="wcpbcv-precio-bs">%s</p>',
		esc_html(
			sprintf(
				/* translators: %s: precio en bolívares */
				__( 'Precio en bolívares: Bs. %s', 'wc-precio-bcv' ),
				number_format_i18n( $precio_bs, 2 )
			)
		)
	);
}
add_action( 'woocommerce_single_product_summary', 'wcpbcv_mostrar_precio_bolivares', 11 );