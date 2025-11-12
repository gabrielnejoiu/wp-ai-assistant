<?php
/**
 * Plugin Name: WP AI Assistant
 * Plugin URI: https://github.com/gabrielnejoiu/wp-ai-assistant
 * Description: Your intelligent WordPress companion that helps you discover features, solve problems, and optimize your site. Powered by AI.
 * Version: 1.0.0
 * Author: Gabriel Nejoiu
 * Author URI: https://art-web.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: wp-ai-assistant
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Current plugin version.
 */
define('WPAI_VERSION', '1.0.0');
define('WPAI_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WPAI_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WPAI_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * The code that runs during plugin activation.
 */
function activate_wp_ai_assistant() {
    require_once WPAI_PLUGIN_DIR . 'includes/class-wpai-activator.php';
    WPAI_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_wp_ai_assistant() {
    require_once WPAI_PLUGIN_DIR . 'includes/class-wpai-deactivator.php';
    WPAI_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_wp_ai_assistant');
register_deactivation_hook(__FILE__, 'deactivate_wp_ai_assistant');

/**
 * The core plugin class.
 */
require WPAI_PLUGIN_DIR . 'includes/class-wp-ai-assistant.php';

/**
 * Begins execution of the plugin.
 */
function run_wp_ai_assistant() {
    $plugin = new WP_AI_Assistant();
    $plugin->run();
}

run_wp_ai_assistant();
