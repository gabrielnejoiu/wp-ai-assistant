<?php
/**
 * Scans WordPress installation and builds knowledge base.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

class WPAI_Site_Scanner {

    /**
     * Run a complete site scan.
     *
     * @return array Complete site data
     */
    public function scan_site() {
        $scan_data = array(
            'wordpress'    => $this->scan_wordpress_core(),
            'plugins'      => $this->scan_plugins(),
            'theme'        => $this->scan_theme(),
            'post_types'   => $this->scan_post_types(),
            'taxonomies'   => $this->scan_taxonomies(),
            'shortcodes'   => $this->scan_shortcodes(),
            'users'        => $this->scan_user_roles(),
            'settings'     => $this->scan_settings(),
            'scanned_at'   => current_time('mysql')
        );

        // Save to database
        $this->save_scan_data($scan_data);

        return $scan_data;
    }

    /**
     * Scan WordPress core information.
     */
    private function scan_wordpress_core() {
        global $wp_version;

        return array(
            'version'             => $wp_version,
            'multisite'           => is_multisite(),
            'language'            => get_locale(),
            'timezone'            => get_option('timezone_string') ?: 'UTC',
            'permalink_structure' => get_option('permalink_structure') ?: 'default',
            'site_url'            => get_site_url(),
            'home_url'            => get_home_url(),
            'admin_email'         => get_option('admin_email'),
            'features'            => array(
                'gutenberg'         => function_exists('register_block_type'),
                'rest_api'          => class_exists('WP_REST_Controller'),
                'xmlrpc'            => get_option('enable_xmlrpc'),
                'comments'          => get_option('default_comment_status') === 'open',
                'post_thumbnails'   => current_theme_supports('post-thumbnails'),
                'widgets'           => current_theme_supports('widgets'),
            )
        );
    }

    /**
     * Scan all installed plugins.
     */
    private function scan_plugins() {
        if (!function_exists('get_plugins')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $all_plugins = get_plugins();
        $active_plugins = get_option('active_plugins', array());

        if (is_multisite()) {
            $network_plugins = get_site_option('active_sitewide_plugins', array());
            $active_plugins = array_merge($active_plugins, array_keys($network_plugins));
        }

        $plugins_data = array();

        foreach ($all_plugins as $plugin_path => $plugin_data) {
            $plugin_slug = dirname($plugin_path);
            if ($plugin_slug === '.') {
                $plugin_slug = basename($plugin_path, '.php');
            }

            $is_active = in_array($plugin_path, $active_plugins);

            $plugin_info = array(
                'name'           => $plugin_data['Name'],
                'slug'           => $plugin_slug,
                'path'           => $plugin_path,
                'version'        => $plugin_data['Version'],
                'description'    => $plugin_data['Description'],
                'author'         => $plugin_data['Author'],
                'author_uri'     => $plugin_data['AuthorURI'] ?? '',
                'plugin_uri'     => $plugin_data['PluginURI'] ?? '',
                'is_active'      => $is_active,
                'text_domain'    => $plugin_data['TextDomain'] ?? '',
                'network'        => $plugin_data['Network'] ?? false,
            );

            if ($is_active) {
                $plugin_info['readme'] = $this->parse_plugin_readme($plugin_slug);
                $plugin_info['settings_page'] = $this->detect_plugin_settings_page($plugin_slug);
                $plugin_info['features'] = $this->detect_plugin_features($plugin_slug);
                $plugin_info['is_smashballoon'] = $this->is_smashballoon_plugin($plugin_slug);
            }

            $plugins_data[] = $plugin_info;
        }

        return $plugins_data;
    }

    /**
     * Parse plugin readme.txt file.
     */
    private function parse_plugin_readme($plugin_slug) {
        $readme_path = WP_PLUGIN_DIR . '/' . $plugin_slug . '/readme.txt';

        if (!file_exists($readme_path)) {
            return null;
        }

        $readme_content = @file_get_contents($readme_path);
        if ($readme_content === false) {
            return null;
        }

        return array(
            'description'  => $this->extract_readme_section($readme_content, 'Description'),
            'installation' => $this->extract_readme_section($readme_content, 'Installation'),
            'faq'          => $this->extract_readme_section($readme_content, 'FAQ'),
            'changelog'    => $this->extract_readme_section($readme_content, 'Changelog'),
        );
    }

    /**
     * Extract section from readme.
     */
    private function extract_readme_section($content, $section) {
        $pattern = '/==\s*' . preg_quote($section, '/') . '\s*==\s*(.*?)(?===|$)/is';
        if (preg_match($pattern, $content, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }

    /**
     * Detect plugin settings page.
     */
    private function detect_plugin_settings_page($plugin_slug) {
        global $menu, $submenu;

        // Common admin page patterns
        $common_pages = array(
            'admin.php?page=' . $plugin_slug,
            'admin.php?page=' . str_replace('-', '_', $plugin_slug),
            'options-general.php?page=' . $plugin_slug,
            'admin.php?page=' . str_replace('-', '', $plugin_slug),
        );

        foreach ($common_pages as $page) {
            if ($this->menu_exists($page)) {
                return admin_url($page);
            }
        }

        return null;
    }

    /**
     * Check if menu exists.
     */
    private function menu_exists($page_url) {
        global $menu, $submenu;

        if (is_array($menu)) {
            foreach ($menu as $item) {
                if (isset($item[2]) && $item[2] === $page_url) {
                    return true;
                }
            }
        }

        if (is_array($submenu)) {
            foreach ($submenu as $parent_items) {
                if (is_array($parent_items)) {
                    foreach ($parent_items as $item) {
                        if (isset($item[2]) && $item[2] === $page_url) {
                            return true;
                        }
                    }
                }
            }
        }

        return false;
    }

    /**
     * Detect plugin features.
     */
    private function detect_plugin_features($plugin_slug) {
        $features = array();

        // Check for common plugin types
        if (class_exists('WooCommerce') && strpos($plugin_slug, 'woo') !== false) {
            $features[] = 'woocommerce-extension';
        }

        // Detect registered post types
        $post_types = get_post_types(array('_builtin' => false), 'objects');
        foreach ($post_types as $post_type) {
            $slug_normalized = str_replace('-', '_', $plugin_slug);
            if (strpos($post_type->name, $slug_normalized) !== false) {
                $features[] = 'custom-post-type:' . $post_type->name;
            }
        }

        // Detect shortcodes
        global $shortcode_tags;
        if (is_array($shortcode_tags)) {
            foreach ($shortcode_tags as $tag => $callback) {
                if (is_string($callback) && strpos($callback, $plugin_slug) !== false) {
                    $features[] = 'shortcode:' . $tag;
                }
            }
        }

        if ($this->detect_plugin_settings_page($plugin_slug)) {
            $features[] = 'settings-page';
        }

        return $features;
    }

    /**
     * Check if plugin is a Smash Balloon plugin.
     */
    private function is_smashballoon_plugin($plugin_slug) {
        $sb_plugins = array(
            'instagram-feed',
            'custom-facebook-feed',
            'feeds-for-youtube',
            'custom-twitter-feeds',
            'reviews-feed',
            'social-wall',
        );

        return in_array($plugin_slug, $sb_plugins);
    }

    /**
     * Scan active theme.
     */
    private function scan_theme() {
        $theme = wp_get_theme();
        $parent_theme = $theme->parent();

        $theme_data = array(
            'name'           => $theme->get('Name'),
            'version'        => $theme->get('Version'),
            'author'         => $theme->get('Author'),
            'author_uri'     => $theme->get('AuthorURI'),
            'description'    => $theme->get('Description'),
            'template'       => $theme->get_template(),
            'stylesheet'     => $theme->get_stylesheet(),
            'is_child_theme' => $parent_theme !== false,
            'parent_theme'   => $parent_theme ? $parent_theme->get('Name') : null,
        );

        // Get theme features
        $theme_data['features'] = array(
            'menus'             => get_registered_nav_menus(),
            'sidebars'          => isset($GLOBALS['wp_registered_sidebars']) ? array_keys($GLOBALS['wp_registered_sidebars']) : array(),
            'post_thumbnails'   => current_theme_supports('post-thumbnails'),
            'custom_logo'       => current_theme_supports('custom-logo'),
            'custom_header'     => current_theme_supports('custom-header'),
            'custom_background' => current_theme_supports('custom-background'),
            'html5'             => current_theme_supports('html5'),
            'widgets'           => current_theme_supports('widgets'),
            'editor_style'      => current_theme_supports('editor-style'),
        );

        return $theme_data;
    }

    /**
     * Scan custom post types.
     */
    private function scan_post_types() {
        $post_types = get_post_types(array('_builtin' => false), 'objects');

        $result = array();
        foreach ($post_types as $post_type) {
            $result[] = array(
                'name'         => $post_type->name,
                'label'        => $post_type->label,
                'labels'       => (array) $post_type->labels,
                'description'  => $post_type->description,
                'public'       => $post_type->public,
                'hierarchical' => $post_type->hierarchical,
                'has_archive'  => $post_type->has_archive,
                'supports'     => get_all_post_type_supports($post_type->name),
                'taxonomies'   => get_object_taxonomies($post_type->name),
                'menu_icon'    => $post_type->menu_icon,
            );
        }

        return $result;
    }

    /**
     * Scan custom taxonomies.
     */
    private function scan_taxonomies() {
        $taxonomies = get_taxonomies(array('_builtin' => false), 'objects');

        $result = array();
        foreach ($taxonomies as $taxonomy) {
            $result[] = array(
                'name'         => $taxonomy->name,
                'label'        => $taxonomy->label,
                'labels'       => (array) $taxonomy->labels,
                'description'  => $taxonomy->description,
                'hierarchical' => $taxonomy->hierarchical,
                'public'       => $taxonomy->public,
                'post_types'   => $taxonomy->object_type,
            );
        }

        return $result;
    }

    /**
     * Scan registered shortcodes.
     */
    private function scan_shortcodes() {
        global $shortcode_tags;

        $result = array();

        if (is_array($shortcode_tags)) {
            foreach ($shortcode_tags as $tag => $callback) {
                $result[] = array(
                    'tag'      => $tag,
                    'callback' => $this->get_callback_info($callback),
                );
            }
        }

        return $result;
    }

    /**
     * Get callback information.
     */
    private function get_callback_info($callback) {
        if (is_string($callback)) {
            return array('type' => 'function', 'name' => $callback);
        } elseif (is_array($callback) && count($callback) >= 2) {
            return array(
                'type'   => 'method',
                'class'  => is_object($callback[0]) ? get_class($callback[0]) : $callback[0],
                'method' => $callback[1]
            );
        }
        return array('type' => 'unknown');
    }

    /**
     * Scan user roles.
     */
    private function scan_user_roles() {
        if (!function_exists('wp_roles')) {
            return array();
        }

        $wp_roles = wp_roles();
        $result = array();

        foreach ($wp_roles->roles as $role_slug => $role_data) {
            $result[] = array(
                'slug'         => $role_slug,
                'name'         => $role_data['name'],
                'capabilities' => array_keys(array_filter($role_data['capabilities'])),
            );
        }

        return $result;
    }

    /**
     * Scan important settings.
     */
    private function scan_settings() {
        return array(
            'site_url'                => get_option('siteurl'),
            'home_url'                => get_option('home'),
            'admin_email'             => get_option('admin_email'),
            'posts_per_page'          => get_option('posts_per_page'),
            'date_format'             => get_option('date_format'),
            'time_format'             => get_option('time_format'),
            'default_comment_status'  => get_option('default_comment_status'),
            'show_on_front'           => get_option('show_on_front'),
            'page_on_front'           => get_option('page_on_front'),
            'page_for_posts'          => get_option('page_for_posts'),
        );
    }

    /**
     * Save scan data to database.
     */
    private function save_scan_data($scan_data) {
        global $wpdb;

        $table = $wpdb->prefix . 'wpai_site_data';

        foreach ($scan_data as $key => $value) {
            $wpdb->replace(
                $table,
                array(
                    'data_key'   => $key,
                    'data_value' => maybe_serialize($value),
                ),
                array('%s', '%s')
            );
        }

        // Also save as option for quick access
        update_option('wpai_site_scan_data', $scan_data, false);
        update_option('wpai_last_scan_time', time());
    }

    /**
     * Get cached scan data.
     */
    public function get_scan_data() {
        $data = get_option('wpai_site_scan_data');

        if (!$data) {
            // Return minimal data instead of triggering heavy scan
            // Scan should be triggered explicitly from admin or scheduled task
            global $wp_version;

            $current_theme = wp_get_theme();

            return array(
                'wordpress' => array(
                    'version' => $wp_version,
                    'multisite' => is_multisite(),
                    'language' => get_locale(),
                    'site_url' => get_site_url(),
                ),
                'plugins' => array(),
                'theme' => array(
                    'name' => $current_theme->get('Name'),
                    'version' => $current_theme->get('Version'),
                    'author' => $current_theme->get('Author'),
                    'is_child_theme' => is_child_theme(),
                    'parent_theme' => is_child_theme() ? $current_theme->parent()->get('Name') : '',
                ),
                'post_types' => array(),
                'taxonomies' => array(),
                'shortcodes' => array(),
                'users' => array(),
                'settings' => array(),
                'scanned_at' => null,
            );
        }

        return $data;
    }

    /**
     * Check if scan data is stale.
     */
    public function is_scan_stale() {
        $last_scan = get_option('wpai_last_scan_time', 0);
        $age = time() - $last_scan;

        // Consider stale after 24 hours
        return $age > DAY_IN_SECONDS;
    }
}
