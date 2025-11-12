<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/admin
 */

class WPAI_Admin {

    /**
     * The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     */
    private $version;

    /**
     * Initialize the class.
     *
     * @param string $plugin_name Plugin name
     * @param string $version Plugin version
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register stylesheets for the admin area.
     */
    public function enqueue_styles() {
        // Admin styles
        wp_enqueue_style(
            $this->plugin_name,
            WPAI_PLUGIN_URL . 'admin/css/admin.css',
            array(),
            $this->version,
            'all'
        );

        // Chat widget styles (on all admin pages)
        wp_enqueue_style(
            $this->plugin_name . '-chat',
            WPAI_PLUGIN_URL . 'admin/css/chat-widget.css',
            array(),
            $this->version,
            'all'
        );
    }

    /**
     * Register scripts for the admin area.
     */
    public function enqueue_scripts() {
        // Chat widget script (on all admin pages)
        wp_enqueue_script(
            $this->plugin_name . '-chat',
            WPAI_PLUGIN_URL . 'admin/js/chat-widget.js',
            array('jquery'),
            $this->version,
            true
        );

        // Localize script
        wp_localize_script(
            $this->plugin_name . '-chat',
            'wpaiData',
            array(
                'ajaxurl'     => admin_url('admin-ajax.php'),
                'nonce'       => wp_create_nonce('wpai_chat_nonce'),
                'adminNonce'  => wp_create_nonce('wpai_admin_nonce'),
                'enabled'     => get_option('wpai_enabled', true),
                'userEmail'   => wp_get_current_user()->user_email,
                'userName'    => wp_get_current_user()->display_name,
                'currentPage' => $this->get_current_page_info(),
            )
        );

        // Visual navigator script
        wp_enqueue_script(
            $this->plugin_name . '-navigator',
            WPAI_PLUGIN_URL . 'admin/js/visual-navigator.js',
            array('jquery'),
            $this->version,
            true
        );
    }

    /**
     * Get current page info.
     */
    private function get_current_page_info() {
        global $pagenow;

        return array(
            'pagenow' => $pagenow,
            'page'    => isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '',
        );
    }

    /**
     * Register admin menu.
     */
    public function add_admin_menu() {
        add_menu_page(
            __('WP AI Assistant', 'wp-ai-assistant'),
            __('AI Assistant', 'wp-ai-assistant'),
            'manage_options',
            'wp-ai-assistant',
            array($this, 'display_admin_page'),
            'dashicons-superhero',
            80
        );

        add_submenu_page(
            'wp-ai-assistant',
            __('Settings', 'wp-ai-assistant'),
            __('Settings', 'wp-ai-assistant'),
            'manage_options',
            'wp-ai-assistant',
            array($this, 'display_admin_page')
        );

        add_submenu_page(
            'wp-ai-assistant',
            __('Site Scanner', 'wp-ai-assistant'),
            __('Site Scanner', 'wp-ai-assistant'),
            'manage_options',
            'wpai-scanner',
            array($this, 'display_scanner_page')
        );
    }

    /**
     * Display main admin page.
     */
    public function display_admin_page() {
        include WPAI_PLUGIN_DIR . 'admin/views/settings.php';
    }

    /**
     * Display scanner page.
     */
    public function display_scanner_page() {
        include WPAI_PLUGIN_DIR . 'admin/views/scanner.php';
    }

    /**
     * Register settings.
     */
    public function register_settings() {
        // General settings section
        add_settings_section(
            'wpai_general_settings',
            __('General Settings', 'wp-ai-assistant'),
            array($this, 'general_settings_callback'),
            'wp-ai-assistant'
        );

        // Claude API Key
        register_setting('wpai_settings', 'wpai_claude_api_key', array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => '',
        ));

        add_settings_field(
            'wpai_claude_api_key',
            __('Claude API Key', 'wp-ai-assistant'),
            array($this, 'api_key_field_callback'),
            'wp-ai-assistant',
            'wpai_general_settings'
        );

        // Enable/Disable
        register_setting('wpai_settings', 'wpai_enabled', array(
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => true,
        ));

        add_settings_field(
            'wpai_enabled',
            __('Enable AI Assistant', 'wp-ai-assistant'),
            array($this, 'enabled_field_callback'),
            'wp-ai-assistant',
            'wpai_general_settings'
        );

        // Show on pages
        register_setting('wpai_settings', 'wpai_show_on_pages', array(
            'type'              => 'array',
            'sanitize_callback' => array($this, 'sanitize_pages_array'),
            'default'           => array('all'),
        ));

        add_settings_field(
            'wpai_show_on_pages',
            __('Show Assistant On', 'wp-ai-assistant'),
            array($this, 'show_on_pages_field_callback'),
            'wp-ai-assistant',
            'wpai_general_settings'
        );

        // Analytics
        register_setting('wpai_settings', 'wpai_collect_analytics', array(
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => true,
        ));

        add_settings_field(
            'wpai_collect_analytics',
            __('Collect Usage Analytics', 'wp-ai-assistant'),
            array($this, 'analytics_field_callback'),
            'wp-ai-assistant',
            'wpai_general_settings'
        );

        // Proactive suggestions
        register_setting('wpai_settings', 'wpai_proactive_suggestions', array(
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => true,
        ));

        add_settings_field(
            'wpai_proactive_suggestions',
            __('Proactive Suggestions', 'wp-ai-assistant'),
            array($this, 'proactive_field_callback'),
            'wp-ai-assistant',
            'wpai_general_settings'
        );
    }

    /**
     * General settings section callback.
     */
    public function general_settings_callback() {
        echo '<p>' . esc_html__('Configure your AI Assistant settings below.', 'wp-ai-assistant') . '</p>';
    }

    /**
     * API key field callback.
     */
    public function api_key_field_callback() {
        $api_key = get_option('wpai_claude_api_key', '');
        $masked_key = !empty($api_key) ? substr($api_key, 0, 10) . '...' . substr($api_key, -4) : '';
        ?>
        <input type="password"
               id="wpai_claude_api_key"
               name="wpai_claude_api_key"
               value="<?php echo esc_attr($api_key); ?>"
               class="regular-text"
               placeholder="sk-ant-api03-...">
        <?php if (!empty($api_key)): ?>
            <p class="description"><?php printf(__('Current key: %s', 'wp-ai-assistant'), esc_html($masked_key)); ?></p>
        <?php endif; ?>
        <p class="description">
            <?php
            printf(
                __('Get your API key from <a href="%s" target="_blank">Anthropic Console</a>', 'wp-ai-assistant'),
                'https://console.anthropic.com/'
            );
            ?>
        </p>
        <?php
    }

    /**
     * Enabled field callback.
     */
    public function enabled_field_callback() {
        $enabled = get_option('wpai_enabled', true);
        ?>
        <label>
            <input type="checkbox"
                   name="wpai_enabled"
                   value="1"
                   <?php checked($enabled, true); ?>>
            <?php esc_html_e('Show AI Assistant chat widget in admin', 'wp-ai-assistant'); ?>
        </label>
        <?php
    }

    /**
     * Show on pages field callback.
     */
    public function show_on_pages_field_callback() {
        $pages = get_option('wpai_show_on_pages', array('all'));

        $options = array(
            'all'      => __('All admin pages', 'wp-ai-assistant'),
            'dashboard' => __('Dashboard', 'wp-ai-assistant'),
            'posts'    => __('Posts/Pages', 'wp-ai-assistant'),
            'plugins'  => __('Plugins page', 'wp-ai-assistant'),
            'settings' => __('Settings pages', 'wp-ai-assistant'),
        );

        foreach ($options as $key => $label) {
            $checked = in_array($key, $pages) ? 'checked' : '';
            ?>
            <label style="display: block; margin-bottom: 5px;">
                <input type="checkbox"
                       name="wpai_show_on_pages[]"
                       value="<?php echo esc_attr($key); ?>"
                       <?php echo $checked; ?>>
                <?php echo esc_html($label); ?>
            </label>
            <?php
        }
    }

    /**
     * Analytics field callback.
     */
    public function analytics_field_callback() {
        $analytics = get_option('wpai_collect_analytics', true);
        ?>
        <label>
            <input type="checkbox"
                   name="wpai_collect_analytics"
                   value="1"
                   <?php checked($analytics, true); ?>>
            <?php esc_html_e('Collect anonymous usage data to improve the assistant', 'wp-ai-assistant'); ?>
        </label>
        <p class="description">
            <?php esc_html_e('We collect anonymous data about features used and common questions to improve the AI.', 'wp-ai-assistant'); ?>
        </p>
        <?php
    }

    /**
     * Proactive suggestions field callback.
     */
    public function proactive_field_callback() {
        $proactive = get_option('wpai_proactive_suggestions', true);
        ?>
        <label>
            <input type="checkbox"
                   name="wpai_proactive_suggestions"
                   value="1"
                   <?php checked($proactive, true); ?>>
            <?php esc_html_e('Allow assistant to make proactive suggestions', 'wp-ai-assistant'); ?>
        </label>
        <p class="description">
            <?php esc_html_e('AI will suggest relevant plugins and optimizations based on your site.', 'wp-ai-assistant'); ?>
        </p>
        <?php
    }

    /**
     * Sanitize pages array.
     */
    public function sanitize_pages_array($input) {
        if (!is_array($input)) {
            return array('all');
        }

        return array_map('sanitize_text_field', $input);
    }

    /**
     * Run daily site scan.
     */
    public function run_daily_scan() {
        $scanner = new WPAI_Site_Scanner();
        $scanner->scan_site();
    }
}
