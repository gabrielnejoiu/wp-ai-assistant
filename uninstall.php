<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package    WP_AI_Assistant
 */

// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

// Delete database tables
$table_conversations = $wpdb->prefix . 'wpai_conversations';
$table_site_data = $wpdb->prefix . 'wpai_site_data';
$table_analytics = $wpdb->prefix . 'wpai_analytics';

$wpdb->query("DROP TABLE IF EXISTS $table_conversations");
$wpdb->query("DROP TABLE IF EXISTS $table_site_data");
$wpdb->query("DROP TABLE IF EXISTS $table_analytics");

// Delete plugin options
$options = array(
    'wpai_claude_api_key',
    'wpai_enabled',
    'wpai_show_on_pages',
    'wpai_collect_analytics',
    'wpai_proactive_suggestions',
    'wpai_version',
    'wpai_site_scan_data',
    'wpai_last_scan_time',
);

foreach ($options as $option) {
    delete_option($option);
}

// Delete user meta data
$wpdb->query("DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE 'wpai_%'");

// Clear scheduled events
wp_clear_scheduled_hook('wpai_daily_site_scan');
