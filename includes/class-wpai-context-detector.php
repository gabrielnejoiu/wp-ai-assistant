<?php
/**
 * Detects user context and location in WordPress admin.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

class WPAI_Context_Detector {

    /**
     * Get current admin context.
     *
     * @return array Context information
     */
    public function get_current_context() {
        if (!is_admin()) {
            return $this->get_frontend_context();
        }

        $screen = function_exists('get_current_screen') ? get_current_screen() : null;

        $context = array(
            'location' => 'admin',
            'page'     => $this->detect_admin_page(),
            'action'   => $this->detect_current_action(),
            'user'     => $this->get_user_context(),
        );

        if ($screen) {
            $context['screen'] = array(
                'id'        => $screen->id,
                'base'      => $screen->base,
                'post_type' => $screen->post_type,
                'taxonomy'  => $screen->taxonomy,
            );

            $context['plugin_context'] = $this->detect_plugin_context($screen);
        }

        $context['relevant_docs'] = $this->get_relevant_documentation($context);
        $context['suggestions'] = $this->get_contextual_suggestions($context);

        return $context;
    }

    /**
     * Detect which admin page user is on.
     */
    private function detect_admin_page() {
        global $pagenow;

        $page_map = array(
            'index.php'           => 'dashboard',
            'edit.php'            => 'posts_list',
            'post.php'            => 'post_edit',
            'post-new.php'        => 'post_new',
            'edit-tags.php'       => 'taxonomy_list',
            'term.php'            => 'taxonomy_edit',
            'upload.php'          => 'media_library',
            'media-new.php'       => 'media_upload',
            'themes.php'          => 'themes',
            'plugins.php'         => 'plugins',
            'users.php'           => 'users',
            'user-new.php'        => 'user_new',
            'tools.php'           => 'tools',
            'options-general.php' => 'settings_general',
            'options-writing.php' => 'settings_writing',
            'options-reading.php' => 'settings_reading',
            'customize.php'       => 'customizer',
            'widgets.php'         => 'widgets',
            'nav-menus.php'       => 'menus',
        );

        $base_page = isset($page_map[$pagenow]) ? $page_map[$pagenow] : 'unknown';

        // Check for plugin-specific pages
        if (isset($_GET['page'])) {
            $page_slug = sanitize_text_field($_GET['page']);

            return array(
                'type'   => 'plugin_page',
                'slug'   => $page_slug,
                'plugin' => $this->identify_plugin_from_page($page_slug),
                'file'   => $pagenow,
            );
        }

        return array(
            'type' => 'core',
            'page' => $base_page,
            'file' => $pagenow,
        );
    }

    /**
     * Detect current action.
     */
    private function detect_current_action() {
        $action = null;

        if (isset($_GET['action'])) {
            $action = sanitize_text_field($_GET['action']);
        } elseif (isset($_POST['action'])) {
            $action = sanitize_text_field($_POST['action']);
        }

        return $action;
    }

    /**
     * Get user context.
     */
    private function get_user_context() {
        $current_user = wp_get_current_user();

        if (!$current_user->exists()) {
            return null;
        }

        return array(
            'id'         => $current_user->ID,
            'login'      => $current_user->user_login,
            'email'      => $current_user->user_email,
            'roles'      => $current_user->roles,
            'expertise'  => $this->determine_user_expertise($current_user->ID),
        );
    }

    /**
     * Determine user expertise level.
     */
    private function determine_user_expertise($user_id) {
        // Get site scan data
        $scanner = new WPAI_Site_Scanner();
        $site_data = $scanner->get_scan_data();

        // Count active plugins (complexity indicator)
        $active_plugins = 0;
        if (isset($site_data['plugins'])) {
            foreach ($site_data['plugins'] as $plugin) {
                if ($plugin['is_active']) {
                    $active_plugins++;
                }
            }
        }

        // User's time on site
        $user = get_userdata($user_id);
        $registered = strtotime($user->user_registered);
        $days_active = (time() - $registered) / DAY_IN_SECONDS;

        // Simple expertise scoring
        $expertise_score = 0;

        // Time factor
        if ($days_active > 180) {
            $expertise_score += 3;
        } elseif ($days_active > 30) {
            $expertise_score += 2;
        } else {
            $expertise_score += 1;
        }

        // Plugin usage factor
        if ($active_plugins > 10) {
            $expertise_score += 2;
        } elseif ($active_plugins > 5) {
            $expertise_score += 1;
        }

        // Role factor
        if (in_array('administrator', $user->roles)) {
            $expertise_score += 1;
        }

        // Classify
        if ($expertise_score >= 5) {
            return 'expert';
        } elseif ($expertise_score >= 3) {
            return 'intermediate';
        } else {
            return 'beginner';
        }
    }

    /**
     * Detect which plugin's context we're in.
     */
    private function detect_plugin_context($screen) {
        // Check if we're on a plugin settings page
        if (isset($_GET['page'])) {
            $page_slug = sanitize_text_field($_GET['page']);
            $plugin = $this->identify_plugin_from_page($page_slug);

            if ($plugin) {
                return $plugin;
            }
        }

        // Check custom post types
        if (!empty($screen->post_type) && !in_array($screen->post_type, array('post', 'page', 'attachment'))) {
            return $this->identify_plugin_from_post_type($screen->post_type);
        }

        // Check custom taxonomies
        if (!empty($screen->taxonomy) && !in_array($screen->taxonomy, array('category', 'post_tag', 'nav_menu', 'link_category'))) {
            return $this->identify_plugin_from_taxonomy($screen->taxonomy);
        }

        return null;
    }

    /**
     * Identify plugin from page slug.
     */
    private function identify_plugin_from_page($page_slug) {
        $scanner = new WPAI_Site_Scanner();
        $site_data = $scanner->get_scan_data();

        if (!isset($site_data['plugins'])) {
            return null;
        }

        // Try exact match first
        foreach ($site_data['plugins'] as $plugin) {
            if (!$plugin['is_active']) {
                continue;
            }

            if (strpos($page_slug, $plugin['slug']) !== false) {
                return $plugin;
            }
        }

        // Try partial match
        foreach ($site_data['plugins'] as $plugin) {
            if (!$plugin['is_active']) {
                continue;
            }

            $normalized_slug = str_replace('-', '', $plugin['slug']);
            $normalized_page = str_replace('-', '', $page_slug);

            if (strpos($normalized_page, $normalized_slug) !== false) {
                return $plugin;
            }
        }

        return null;
    }

    /**
     * Identify plugin from post type.
     */
    private function identify_plugin_from_post_type($post_type) {
        $scanner = new WPAI_Site_Scanner();
        $site_data = $scanner->get_scan_data();

        if (!isset($site_data['plugins'])) {
            return null;
        }

        foreach ($site_data['plugins'] as $plugin) {
            if (!$plugin['is_active'] || empty($plugin['features'])) {
                continue;
            }

            foreach ($plugin['features'] as $feature) {
                if (strpos($feature, 'custom-post-type:' . $post_type) !== false) {
                    return $plugin;
                }
            }
        }

        return null;
    }

    /**
     * Identify plugin from taxonomy.
     */
    private function identify_plugin_from_taxonomy($taxonomy) {
        // Similar logic to post type
        return $this->identify_plugin_from_post_type($taxonomy);
    }

    /**
     * Get relevant documentation for current context.
     */
    private function get_relevant_documentation($context) {
        $docs = array();

        if (!isset($context['page'])) {
            return $docs;
        }

        $page = $context['page'];

        // WordPress official documentation
        $codex_map = array(
            'dashboard'        => 'https://wordpress.org/documentation/article/dashboard-screen/',
            'posts_list'       => 'https://wordpress.org/documentation/article/posts-screen/',
            'post_edit'        => 'https://wordpress.org/documentation/article/writing-posts/',
            'post_new'         => 'https://wordpress.org/documentation/article/writing-posts/',
            'media_library'    => 'https://wordpress.org/documentation/article/media-library-screen/',
            'themes'           => 'https://wordpress.org/documentation/article/appearance-themes-screen/',
            'plugins'          => 'https://wordpress.org/documentation/article/plugins-screen/',
            'users'            => 'https://wordpress.org/documentation/article/users-screen/',
            'settings_general' => 'https://wordpress.org/documentation/article/settings-general-screen/',
        );

        $page_type = $page['type'] === 'core' ? $page['page'] : 'plugin_page';

        if (isset($codex_map[$page_type])) {
            $docs[] = array(
                'title'  => 'WordPress Documentation',
                'url'    => $codex_map[$page_type],
                'source' => 'wordpress.org'
            );
        }

        // Plugin-specific documentation
        if (isset($context['plugin_context']) && !empty($context['plugin_context']['plugin_uri'])) {
            $plugin = $context['plugin_context'];

            $docs[] = array(
                'title'  => $plugin['name'] . ' Documentation',
                'url'    => $plugin['plugin_uri'],
                'source' => 'plugin'
            );
        }

        return $docs;
    }

    /**
     * Get contextual suggestions.
     */
    private function get_contextual_suggestions($context) {
        $suggestions = array();

        // Generic suggestions
        $suggestions[] = "What can I do on this page?";
        $suggestions[] = "Show me installed plugins";

        if (!isset($context['page'])) {
            return $suggestions;
        }

        $page = $context['page'];

        // Context-specific suggestions
        if (isset($context['plugin_context'])) {
            $plugin = $context['plugin_context'];
            $suggestions[] = "How do I use {$plugin['name']}?";
            $suggestions[] = "What features does {$plugin['name']} have?";
        }

        if ($page['type'] === 'core') {
            switch ($page['page']) {
                case 'post_edit':
                case 'post_new':
                    $suggestions[] = "How do I optimize this post for SEO?";
                    $suggestions[] = "What's the difference between categories and tags?";
                    break;

                case 'plugins':
                    $suggestions[] = "What plugins should I install?";
                    $suggestions[] = "How do I update my plugins safely?";
                    break;

                case 'themes':
                    $suggestions[] = "How do I customize my theme?";
                    $suggestions[] = "Should I use a child theme?";
                    break;

                case 'media_library':
                    $suggestions[] = "How do I optimize images?";
                    $suggestions[] = "What's the best image size for my site?";
                    break;
            }
        }

        return array_slice($suggestions, 0, 4);
    }

    /**
     * Get frontend context.
     */
    private function get_frontend_context() {
        return array(
            'location' => 'frontend',
            'type'     => $this->get_page_type(),
            'template' => get_page_template_slug(),
            'user'     => $this->get_user_context(),
        );
    }

    /**
     * Determine page type.
     */
    private function get_page_type() {
        if (is_front_page()) return 'front_page';
        if (is_home()) return 'blog_home';
        if (is_single()) return 'single_post';
        if (is_page()) return 'page';
        if (is_archive()) return 'archive';
        if (is_search()) return 'search';
        if (is_404()) return '404';

        return 'unknown';
    }

    /**
     * Describe context in human terms.
     */
    public function describe_context($context) {
        if ($context['location'] !== 'admin') {
            return 'the frontend of the website';
        }

        if (!isset($context['page'])) {
            return 'the WordPress admin';
        }

        $page = $context['page'];

        if ($page['type'] === 'plugin_page' && isset($page['plugin'])) {
            return "the settings page for {$page['plugin']['name']}";
        }

        $descriptions = array(
            'dashboard'        => 'the WordPress dashboard',
            'posts_list'       => 'the posts list',
            'post_edit'        => 'editing a post',
            'post_new'         => 'creating a new post',
            'media_library'    => 'the media library',
            'themes'           => 'the themes page',
            'plugins'          => 'the plugins page',
            'users'            => 'the users page',
            'settings_general' => 'the general settings page',
            'customizer'       => 'the theme customizer',
        );

        if ($page['type'] === 'core' && isset($descriptions[$page['page']])) {
            return $descriptions[$page['page']];
        }

        return 'an admin page';
    }
}
