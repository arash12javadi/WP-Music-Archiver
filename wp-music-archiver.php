<?php
/**
 * Plugin Name: WP Music Archiver
 * Plugin URI:  https://arashjavadi.com
 * Description: Save, organise, and play music links or audio uploads using albums, playlists, ratings, favourites, and shortcodes.
 * Version:     1.0.0
 * Author:      AJDWP - Arash Javadi WordPress Developer
 * Author URI:  https://arashjavadi.com
 * Text Domain: wp-music-archiver
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

final class WP_Music_Archiver {

    /** Plugin version */
    const VERSION = '1.0.0';

    /** Singleton instance */
    private static $instance = null;

    /** Plugin paths */
    public $plugin_path;
    public $plugin_url;
    public $plugin_basename;

    /**
     * Singleton loader
     */
    public static function instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {

        $this->plugin_path     = plugin_dir_path(__FILE__);
        $this->plugin_url      = plugin_dir_url(__FILE__);
        $this->plugin_basename = plugin_basename(__FILE__);

        // Load plugin files
        $this->includes();

        // Hooks
        add_action('plugins_loaded', [$this, 'load_textdomain']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    /**
     * Load translation files
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'wp-music-archiver',
            false,
            dirname($this->plugin_basename) . '/languages'
        );
    }

    /**
     * Include plugin components
     */
    private function includes() {
        // Future includes:
        // require_once $this->plugin_path . 'includes/class-wpma-cpt-album.php';
        // require_once $this->plugin_path . 'includes/class-wpma-cpt-track.php';
        // require_once $this->plugin_path . 'includes/class-wpma-shortcodes.php';
        // require_once $this->plugin_path . 'includes/class-wpma-rest.php';
        // require_once $this->plugin_path . 'includes/class-wpma-database.php';
    }

    /**
     * Enqueue front-end assets
     */
    public function enqueue_assets() {

        $css_file = 'assets/css/wpma.css';
        $js_file  = 'assets/js/wpma.js';

        $css_version = file_exists($this->plugin_path . $css_file)
            ? filemtime($this->plugin_path . $css_file)
            : self::VERSION;

        $js_version = file_exists($this->plugin_path . $js_file)
            ? filemtime($this->plugin_path . $js_file)
            : self::VERSION;

        wp_enqueue_style(
            'wpma-css',
            $this->plugin_url . $css_file,
            [],
            $css_version
        );

        wp_enqueue_script(
            'wpma-js',
            $this->plugin_url . $js_file,
            ['jquery'],
            $js_version,
            true
        );
    }

    /**
     * Activation hook
     */
    public static function activate() {
        // Future: create custom tables, flush rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Deactivation hook
     */
    public static function deactivate() {
        flush_rewrite_rules();
    }
}

// Initialize plugin
function wpma() {
    return WP_Music_Archiver::instance();
}
wpma();

// Activation / Deactivation hooks
register_activation_hook(__FILE__, ['WP_Music_Archiver', 'activate']);
register_deactivation_hook(__FILE__, ['WP_Music_Archiver', 'deactivate']);
