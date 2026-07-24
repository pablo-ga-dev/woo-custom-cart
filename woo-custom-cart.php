<?php
/**
 * Plugin Name: Woo Custom Cart
 * Description: Carrito flotante personalizado para WooCommerce con popup y botón. Incluye página de ajustes.
 * Version: 1.0.0
 * Author: Crear & Co
 * Text Domain: woo-custom-cart
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WCC_VERSION', '1.0.0' );
define( 'WCC_PLUGIN_FILE', __FILE__ );
define( 'WCC_PLUGIN_DIR', __DIR__ );

// Composer autoload if present
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// Fallback autoload if composer not run yet
spl_autoload_register(function($class){
    $prefix = 'WCC\\';
    $base_dir = __DIR__ . '/src/';
    if ( strpos($class, $prefix) !== 0 ) return;
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = $base_dir . $relative . '.php';
    if ( file_exists($file) ) require $file;
});

use WCC\Plugin;

function wcc_init_plugin() {
    if ( class_exists( 'WCC\\Plugin' ) ) {
        $plugin = new Plugin();
        $plugin->init();
    }
}
add_action( 'plugins_loaded', 'wcc_init_plugin' );
