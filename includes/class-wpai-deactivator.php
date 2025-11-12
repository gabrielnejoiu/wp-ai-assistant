<?php
/**
 * Fired during plugin deactivation.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

class WPAI_Deactivator {

    /**
     * Deactivation tasks.
     *
     * @since    1.0.0
     */
    public static function deactivate() {
        // Clear scheduled events
        wp_clear_scheduled_hook('wpai_daily_site_scan');

        // Note: We don't delete data on deactivation
        // Users might want to keep their conversation history
        // Data cleanup happens only on uninstall
    }
}
