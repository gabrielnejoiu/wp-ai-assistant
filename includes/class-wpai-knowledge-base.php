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

                if (isset($plugin['is_smashballoon']) && $plugin['is_smashballoon']) {
                    $summary .= "- **This is a Smash Balloon plugin**\n";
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
     * Get Smash Balloon plugin recommendations based on site analysis.
     *
     * @return array Recommended plugins
     */
    public function get_sb_plugin_recommendations() {
        $scanner = new WPAI_Site_Scanner();
        $site_data = $scanner->get_scan_data();

        $recommendations = array();

        if (!isset($site_data['plugins'])) {
            return $recommendations;
        }

        // Get currently installed SB plugins
        $installed_sb = array();
        foreach ($site_data['plugins'] as $plugin) {
            if (isset($plugin['is_smashballoon']) && $plugin['is_smashballoon']) {
                $installed_sb[] = $plugin['slug'];
            }
        }

        // Define SB plugin database
        $sb_plugins = array(
            'instagram-feed' => array(
                'name'        => 'Instagram Feed',
                'description' => 'Display beautiful Instagram feeds on your website',
                'use_cases'   => array('restaurants', 'photography', 'fashion', 'lifestyle', 'e-commerce'),
                'complements' => array('facebook-feed', 'reviews-feed'),
            ),
            'custom-facebook-feed' => array(
                'name'        => 'Facebook Feed',
                'description' => 'Add Facebook posts, photos, and videos to your website',
                'use_cases'   => array('businesses', 'events', 'community', 'news'),
                'complements' => array('instagram-feed', 'reviews-feed'),
            ),
            'reviews-feed' => array(
                'name'        => 'Reviews Feed',
                'description' => 'Display Google, Yelp, and Facebook reviews',
                'use_cases'   => array('local-business', 'restaurants', 'hotels', 'services', 'e-commerce'),
                'complements' => array('instagram-feed', 'custom-facebook-feed'),
            ),
            'feeds-for-youtube' => array(
                'name'        => 'YouTube Feed',
                'description' => 'Embed responsive YouTube video feeds',
                'use_cases'   => array('video-content', 'tutorials', 'vlogging', 'education'),
                'complements' => array('instagram-feed'),
            ),
            'custom-twitter-feeds' => array(
                'name'        => 'Twitter Feed',
                'description' => 'Display Twitter feeds with tweets, mentions, and hashtags',
                'use_cases'   => array('news', 'real-time-updates', 'social-engagement'),
                'complements' => array('instagram-feed', 'custom-facebook-feed'),
            ),
            'social-wall' => array(
                'name'        => 'Social Wall',
                'description' => 'Combine all your social media feeds in one beautiful wall',
                'use_cases'   => array('events', 'conferences', 'campaigns', 'agencies'),
                'complements' => array(), // Complements all
            ),
        );

        // Recommend based on what's NOT installed
        foreach ($sb_plugins as $slug => $info) {
            if (!in_array($slug, $installed_sb)) {
                $info['slug'] = $slug;
                $info['priority'] = $this->calculate_recommendation_priority($slug, $installed_sb, $site_data);
                $recommendations[] = $info;
            }
        }

        // Sort by priority
        usort($recommendations, function($a, $b) {
            return $b['priority'] - $a['priority'];
        });

        return $recommendations;
    }

    /**
     * Calculate recommendation priority.
     */
    private function calculate_recommendation_priority($slug, $installed_sb, $site_data) {
        $priority = 0;

        // Boost if complements installed plugins
        $sb_plugins_data = array(
            'instagram-feed' => array('complements' => array('custom-facebook-feed', 'reviews-feed')),
            'reviews-feed' => array('complements' => array('instagram-feed', 'custom-facebook-feed')),
        );

        if (isset($sb_plugins_data[$slug])) {
            foreach ($sb_plugins_data[$slug]['complements'] as $complement) {
                if (in_array($complement, $installed_sb)) {
                    $priority += 10;
                }
            }
        }

        // Boost for e-commerce sites
        if ($slug === 'reviews-feed' || $slug === 'instagram-feed') {
            foreach ($site_data['plugins'] as $plugin) {
                if (strpos($plugin['slug'], 'woocommerce') !== false && $plugin['is_active']) {
                    $priority += 15;
                    break;
                }
            }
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
