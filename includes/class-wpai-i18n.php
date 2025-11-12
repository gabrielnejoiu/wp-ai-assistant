<?php
/**
 * Define the internationalization functionality.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

class WPAI_i18n {

    /**
     * Load the plugin text domain for translation.
     */
    public function load_plugin_textdomain() {
        load_plugin_textdomain(
            'wp-ai-assistant',
            false,
            dirname(dirname(plugin_basename(__FILE__))) . '/languages/'
        );
    }
}
