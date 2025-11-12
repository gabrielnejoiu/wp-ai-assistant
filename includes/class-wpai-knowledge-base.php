<?php
/**
 * Manages and queries the knowledge base.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

class WPAI_Knowledge_Base {

    /**
     * Get formatted site knowledge for AI prompts.
     *
     * @return string Formatted knowledge text
     */
    public function get_site_knowledge_summary() {
        $scanner = new WPAI_Site_Scanner();
        $site_data = $scanner->get_scan_data();

        if (!$site_data) {
            return "No site data available.";
        }

        $summary = "# WordPress Site Information\n\n";

        // WordPress Core
        if (isset($site_data['wordpress'])) {
            $wp = $site_data['wordpress'];
            $summary .= "## WordPress Core\n";
            $summary .= "- Version: {$wp['version']}\n";
            $summary .= "- Multisite: " . ($wp['multisite'] ? 'Yes' : 'No') . "\n";
            $summary .= "- Language: {$wp['language']}\n";
            $summary .= "- Site URL: {$wp['site_url']}\n";
            $summary .= "\n";
        }

        // Active Plugins
        if (isset($site_data['plugins'])) {
            $active_plugins = array_filter($site_data['plugins'], function($p) {
                return $p['is_active'];
            });

            $summary .= "## Installed Plugins (" . count($active_plugins) . " active)\n\n";

            foreach ($active_plugins as $plugin) {
                $summary .= "### {$plugin['name']} (v{$plugin['version']})\n";
                $summary .= "- Description: {$plugin['description']}\n";

                if (!empty($plugin['settings_page'])) {
                    $summary .= "- Settings Page: {$plugin['settings_page']}\n";
                }

                if (!empty($plugin['features'])) {
                    $summary .= "- Features: " . implode(', ', $plugin['features']) . "\n";
                }

                $summary .= "\n";
            }
        }

        // Theme
        if (isset($site_data['theme'])) {
            $theme = $site_data['theme'];
            $summary .= "## Active Theme\n";
            $summary .= "- Name: {$theme['name']}\n";
            $summary .= "- Version: {$theme['version']}\n";
            $summary .= "- Author: {$theme['author']}\n";

            if ($theme['is_child_theme']) {
                $summary .= "- Child Theme of: {$theme['parent_theme']}\n";
            }

            $summary .= "\n";
        }

        // Custom Post Types
        if (!empty($site_data['post_types'])) {
            $summary .= "## Custom Post Types\n";
            foreach ($site_data['post_types'] as $cpt) {
                $summary .= "- {$cpt['label']} ({$cpt['name']})\n";
            }
            $summary .= "\n";
        }

        return $summary;
    }

    /**
     * Get plugin recommendations based on site analysis.
     *
     * @return array Recommended plugins
     */
    public function get_plugin_recommendations() {
        $scanner = new WPAI_Site_Scanner();
        $site_data = $scanner->get_scan_data();

        $recommendations = array();

        if (!isset($site_data['plugins'])) {
            return $recommendations;
        }

        // Analyze site characteristics
        $site_profile = $this->analyze_site_profile($site_data);

        // Get plugin recommendations based on site profile
        $plugin_database = $this->get_plugin_database();

        foreach ($plugin_database as $slug => $info) {
            // Check if plugin is already installed
            $is_installed = false;
            foreach ($site_data['plugins'] as $plugin) {
                if ($plugin['slug'] === $slug) {
                    $is_installed = true;
                    break;
                }
            }

            if (!$is_installed) {
                $info['slug'] = $slug;
                $info['priority'] = $this->calculate_recommendation_priority($info, $site_profile, $site_data);

                // Only recommend if priority > 0
                if ($info['priority'] > 0) {
                    $recommendations[] = $info;
                }
            }
        }

        // Sort by priority
        usort($recommendations, function($a, $b) {
            return $b['priority'] - $a['priority'];
        });

        return $recommendations;
    }

    /**
     * Analyze site profile to determine needs.
     */
    private function analyze_site_profile($site_data) {
        $profile = array(
            'has_woocommerce' => false,
            'has_bbpress' => false,
            'has_events' => false,
            'has_membership' => false,
            'has_forms' => false,
            'has_seo' => false,
            'has_backup' => false,
            'has_security' => false,
            'has_caching' => false,
            'installed_plugins' => array(),
        );

        if (isset($site_data['plugins'])) {
            foreach ($site_data['plugins'] as $plugin) {
                if (!$plugin['is_active']) {
                    continue;
                }

                $profile['installed_plugins'][] = $plugin['slug'];
                $slug_lower = strtolower($plugin['slug']);

                // Detect e-commerce
                if (strpos($slug_lower, 'woocommerce') !== false || strpos($slug_lower, 'easy-digital-downloads') !== false) {
                    $profile['has_woocommerce'] = true;
                }

                // Detect forum/community
                if (strpos($slug_lower, 'bbpress') !== false || strpos($slug_lower, 'buddypress') !== false) {
                    $profile['has_bbpress'] = true;
                }

                // Detect events
                if (strpos($slug_lower, 'event') !== false || strpos($slug_lower, 'calendar') !== false) {
                    $profile['has_events'] = true;
                }

                // Detect membership
                if (strpos($slug_lower, 'member') !== false || strpos($slug_lower, 'restrict') !== false) {
                    $profile['has_membership'] = true;
                }

                // Detect forms
                if (strpos($slug_lower, 'form') !== false || strpos($slug_lower, 'contact') !== false) {
                    $profile['has_forms'] = true;
                }

                // Detect SEO
                if (strpos($slug_lower, 'seo') !== false || strpos($slug_lower, 'yoast') !== false) {
                    $profile['has_seo'] = true;
                }

                // Detect backup
                if (strpos($slug_lower, 'backup') !== false || strpos($slug_lower, 'updraft') !== false) {
                    $profile['has_backup'] = true;
                }

                // Detect security
                if (strpos($slug_lower, 'security') !== false || strpos($slug_lower, 'wordfence') !== false) {
                    $profile['has_security'] = true;
                }

                // Detect caching
                if (strpos($slug_lower, 'cache') !== false || strpos($slug_lower, 'wp-rocket') !== false) {
                    $profile['has_caching'] = true;
                }
            }
        }

        return $profile;
    }

    /**
     * Get plugin database with recommendations.
     */
    private function get_plugin_database() {
        return array(
            // E-commerce
            'woocommerce' => array(
                'name'        => 'WooCommerce',
                'description' => 'Transform your WordPress site into a fully functional e-commerce store',
                'category'    => 'ecommerce',
                'complements' => array(),
                'excludes'    => array('easy-digital-downloads'),
            ),

            // SEO
            'wordpress-seo' => array(
                'name'        => 'Yoast SEO',
                'description' => 'Optimize your website for search engines with the #1 SEO plugin',
                'category'    => 'seo',
                'complements' => array(),
                'excludes'    => array('all-in-one-seo-pack'),
            ),

            // Security
            'wordfence' => array(
                'name'        => 'Wordfence Security',
                'description' => 'Secure your website with firewall, malware scanner, and login security',
                'category'    => 'security',
                'complements' => array(),
                'excludes'    => array('ithemes-security-pro'),
            ),

            // Backup
            'updraftplus' => array(
                'name'        => 'UpdraftPlus',
                'description' => 'Backup and restore your WordPress site with ease',
                'category'    => 'backup',
                'complements' => array(),
                'excludes'    => array('backwpup'),
            ),

            // Forms
            'contact-form-7' => array(
                'name'        => 'Contact Form 7',
                'description' => 'Create and manage multiple contact forms easily',
                'category'    => 'forms',
                'complements' => array(),
                'excludes'    => array('wpforms-lite', 'ninja-forms'),
            ),

            // Caching
            'wp-super-cache' => array(
                'name'        => 'WP Super Cache',
                'description' => 'Speed up your site by generating static HTML files',
                'category'    => 'performance',
                'complements' => array(),
                'excludes'    => array('w3-total-cache', 'wp-fastest-cache'),
            ),

            // Page Builder
            'elementor' => array(
                'name'        => 'Elementor',
                'description' => 'Build beautiful pages with the leading page builder',
                'category'    => 'page-builder',
                'complements' => array(),
                'excludes'    => array('beaver-builder-lite-version'),
            ),

            // Analytics
            'google-analytics-for-wordpress' => array(
                'name'        => 'MonsterInsights',
                'description' => 'Connect Google Analytics to WordPress and see insights in your dashboard',
                'category'    => 'analytics',
                'complements' => array(),
                'excludes'    => array(),
            ),

            // Social Media
            'instagram-feed' => array(
                'name'        => 'Instagram Feed',
                'description' => 'Display beautiful Instagram feeds on your website',
                'category'    => 'social',
                'complements' => array('woocommerce'),
                'excludes'    => array(),
            ),

            // Membership
            'members' => array(
                'name'        => 'Members',
                'description' => 'Create and manage user roles and capabilities',
                'category'    => 'membership',
                'complements' => array('woocommerce'),
                'excludes'    => array(),
            ),
        );
    }

    /**
     * Calculate recommendation priority based on site profile.
     */
    private function calculate_recommendation_priority($plugin_info, $site_profile, $site_data) {
        $priority = 0;

        // Base priority for essential plugins
        $essential_categories = array('security', 'backup', 'seo');
        if (in_array($plugin_info['category'], $essential_categories)) {
            $priority += 20;
        }

        // Check if plugin complements installed plugins
        if (!empty($plugin_info['complements'])) {
            foreach ($plugin_info['complements'] as $complement) {
                if (in_array($complement, $site_profile['installed_plugins'])) {
                    $priority += 15;
                }
            }
        }

        // Check if plugin is excluded due to conflicts
        if (!empty($plugin_info['excludes'])) {
            foreach ($plugin_info['excludes'] as $excluded) {
                if (in_array($excluded, $site_profile['installed_plugins'])) {
                    return 0; // Don't recommend conflicting plugins
                }
            }
        }

        // Category-specific boosts
        if ($plugin_info['category'] === 'ecommerce' && !$site_profile['has_woocommerce']) {
            $priority += 10;
        }

        if ($plugin_info['category'] === 'security' && !$site_profile['has_security']) {
            $priority += 25;
        }

        if ($plugin_info['category'] === 'backup' && !$site_profile['has_backup']) {
            $priority += 25;
        }

        if ($plugin_info['category'] === 'seo' && !$site_profile['has_seo']) {
            $priority += 20;
        }

        if ($plugin_info['category'] === 'forms' && !$site_profile['has_forms']) {
            $priority += 15;
        }

        if ($plugin_info['category'] === 'performance' && !$site_profile['has_caching']) {
            $priority += 15;
        }

        if ($plugin_info['category'] === 'social' && $site_profile['has_woocommerce']) {
            $priority += 10;
        }

        return $priority;
    }

    /**
     * Get plugin-specific help content.
     *
     * @param string $plugin_slug
     * @return string|null
     */
    public function get_plugin_help($plugin_slug) {
        $scanner = new WPAI_Site_Scanner();
        $site_data = $scanner->get_scan_data();

        if (!isset($site_data['plugins'])) {
            return null;
        }

        foreach ($site_data['plugins'] as $plugin) {
            if ($plugin['slug'] === $plugin_slug && isset($plugin['readme'])) {
                return $plugin['readme'];
            }
        }

        return null;
    }

    /**
     * Search knowledge base.
     *
     * @param string $query
     * @return array Results
     */
    public function search($query) {
        $scanner = new WPAI_Site_Scanner();
        $site_data = $scanner->get_scan_data();

        $results = array();
        $query_lower = strtolower($query);

        // Search plugins
        if (isset($site_data['plugins'])) {
            foreach ($site_data['plugins'] as $plugin) {
                $score = 0;

                // Name match
                if (stripos($plugin['name'], $query) !== false) {
                    $score += 10;
                }

                // Description match
                if (stripos($plugin['description'], $query) !== false) {
                    $score += 5;
                }

                // Feature match
                if (!empty($plugin['features'])) {
                    foreach ($plugin['features'] as $feature) {
                        if (stripos($feature, $query) !== false) {
                            $score += 3;
                        }
                    }
                }

                if ($score > 0) {
                    $results[] = array(
                        'type'  => 'plugin',
                        'data'  => $plugin,
                        'score' => $score,
                    );
                }
            }
        }

        // Sort by score
        usort($results, function($a, $b) {
            return $b['score'] - $a['score'];
        });

        return $results;
    }
}
