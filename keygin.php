<?php
/**
 * Plugin Name: Keygin: WooCommerce ERP Synchronizer
 * Description: Sincroniza tu tienda de WooCommerce con tu ERP.
 * Version: 1.0.0
 * Author: Santiago Heredia
 * Text Domain: wc-erp-sync
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; //Bloquear acceso directo
}

// Definir constantes globales del plugin.
define( 'KEYGIN_VERSION', '1.0.0' );
define( 'KEYGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'KEYGIN_URL', plugin_dir_url( __FILE__ ) );

// Cargar archivo de arranque principal.
require_once KEYGIN_PATH . 'includes/core/class-core.php';

// Inicializar el plugin.
add_action( 'plugins_loaded', function () {
    $core = \Keygin\Core::get_instance();
    $core->init();
} );
