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
