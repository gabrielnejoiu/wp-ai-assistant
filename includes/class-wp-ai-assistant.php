<?php
/**
 * The core plugin class.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

class WP_AI_Assistant {

    /**
     * The loader that's responsible for maintaining and registering all hooks.
     *
     * @var      WPAI_Loader
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @var      string
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @var      string
     */
    protected $version;

    /**
     * Initialize the plugin.
     */
    public function __construct() {
        $this->version = WPAI_VERSION;
        $this->plugin_name = 'wp-ai-assistant';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     */
    private function load_dependencies() {
        // Core classes
        require_once WPAI_PLUGIN_DIR . 'includes/class-wpai-loader.php';
        require_once WPAI_PLUGIN_DIR . 'includes/class-wpai-i18n.php';

        // Functionality classes
        require_once WPAI_PLUGIN_DIR . 'includes/class-wpai-site-scanner.php';
        require_once WPAI_PLUGIN_DIR . 'includes/class-wpai-context-detector.php';
        require_once WPAI_PLUGIN_DIR . 'includes/class-wpai-ai-handler.php';
        require_once WPAI_PLUGIN_DIR . 'includes/class-wpai-knowledge-base.php';

        // Admin classes
        require_once WPAI_PLUGIN_DIR . 'admin/class-wpai-admin.php';
        require_once WPAI_PLUGIN_DIR . 'admin/class-wpai-ajax.php';

        $this->loader = new WPAI_Loader();
    }

    /**
     * Define the locale for internationalization.
     */
    private function set_locale() {
        $plugin_i18n = new WPAI_i18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    /**
     * Register all admin hooks.
     */
    private function define_admin_hooks() {
        $plugin_admin = new WPAI_Admin($this->get_plugin_name(), $this->get_version());

        // Enqueue admin scripts and styles
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');

        // Add admin menu
        $this->loader->add_action('admin_menu', $plugin_admin, 'add_admin_menu');

        // Register settings
        $this->loader->add_action('admin_init', $plugin_admin, 'register_settings');

        // AJAX handlers
        $plugin_ajax = new WPAI_Ajax();
        $this->loader->add_action('wp_ajax_wpai_chat', $plugin_ajax, 'handle_chat');
        $this->loader->add_action('wp_ajax_wpai_get_context', $plugin_ajax, 'get_context');
        $this->loader->add_action('wp_ajax_wpai_get_suggestions', $plugin_ajax, 'get_suggestions');
        $this->loader->add_action('wp_ajax_wpai_trigger_scan', $plugin_ajax, 'trigger_scan');
        $this->loader->add_action('wp_ajax_wpai_clear_history', $plugin_ajax, 'clear_history');

        // Scheduled tasks
        $this->loader->add_action('wpai_daily_site_scan', $plugin_admin, 'run_daily_scan');
    }

    /**
     * Register all public-facing hooks.
     */
    private function define_public_hooks() {
        // Reserved for future frontend features
    }

    /**
     * Run the loader to execute all hooks.
     */
    public function run() {
        $this->loader->run();
    }

    /**
     * The name of the plugin.
     */
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates hooks.
     */
    public function get_loader() {
        return $this->loader;
    }

    /**
     * Retrieve the version number.
     */
    public function get_version() {
        return $this->version;
    }
}
