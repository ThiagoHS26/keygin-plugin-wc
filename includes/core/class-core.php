<?php
namespace Keygin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Clase principal del plugin.
 * Se encarga de inicializar módulos y registrar hooks globales.
 */
final class Core {

    /**
     * Instancia única (singleton).
     * @var Core|null
     */
    private static $instance = null;

    /**
     * Obtener la instancia única.
     * @return Core
     */
    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor privado para evitar instanciación externa.
     */
    private function __construct() {
        // Nada aquí, la inicialización va en init().
    }

    /**
     * Inicializar el núcleo del plugin.
     */
    public function init() {
        $this->load_dependencies();
        $this->register_hooks();
    }

    /**
     * Cargar clases y archivos necesarios.
     */
    private function load_dependencies() {
        // Aquí cargaremos otras clases en el futuro.
        // require_once KEYGIN_PATH . 'includes/utils/helpers.php';
    }

    /**
     * Registrar hooks globales del plugin.
     */
    private function register_hooks() {
        // Ejemplo: cargar traducciones
        add_action( 'init', [ $this, 'load_textdomain' ] );
    }

    /**
     * Cargar el archivo de traducciones.
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'keygin',
            false,
            dirname( plugin_basename( __FILE__ ), 2 ) . '/languages'
        );
    }
}