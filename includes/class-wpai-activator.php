<?php
/**
 * Fired during plugin activation.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

class WPAI_Activator {

    /**
     * Activation tasks.
     *
     * @since    1.0.0
     */
    public static function activate() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Create table for conversation history
        $table_conversations = $wpdb->prefix . 'wpai_conversations';
        $sql_conversations = "CREATE TABLE IF NOT EXISTS $table_conversations (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            role varchar(20) NOT NULL,
            content longtext NOT NULL,
            context longtext DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY created_at (created_at)
        ) $charset_collate;";

        // Create table for site scan data
        $table_site_data = $wpdb->prefix . 'wpai_site_data';
        $sql_site_data = "CREATE TABLE IF NOT EXISTS $table_site_data (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            data_key varchar(100) NOT NULL,
            data_value longtext NOT NULL,
            last_updated datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY data_key (data_key)
        ) $charset_collate;";

        // Create table for analytics
        $table_analytics = $wpdb->prefix . 'wpai_analytics';
        $sql_analytics = "CREATE TABLE IF NOT EXISTS $table_analytics (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            event_type varchar(50) NOT NULL,
            event_data longtext DEFAULT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY event_type (event_type),
            KEY created_at (created_at)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_conversations);
        dbDelta($sql_site_data);
        dbDelta($sql_analytics);

        // Set default options
        $default_options = array(
            'wpai_enabled' => true,
            'wpai_show_on_pages' => array('all'),
            'wpai_collect_analytics' => true,
            'wpai_proactive_suggestions' => true,
            'wpai_version' => WPAI_VERSION
        );

        foreach ($default_options as $key => $value) {
            if (get_option($key) === false) {
                add_option($key, $value);
            }
        }

        // Schedule initial site scan
        if (!wp_next_scheduled('wpai_daily_site_scan')) {
            wp_schedule_event(time(), 'daily', 'wpai_daily_site_scan');
        }

        // Trigger initial scan
        do_action('wpai_trigger_site_scan');
    }
}
