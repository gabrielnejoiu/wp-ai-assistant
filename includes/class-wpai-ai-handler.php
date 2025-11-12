<?php
/**
 * Handles AI communication with Claude API.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

class WPAI_AI_Handler {

    /**
     * Claude API key.
     *
     * @var string
     */
    private $api_key;

    /**
     * API endpoint.
     *
     * @var string
     */
    private $api_endpoint = 'https://api.anthropic.com/v1/messages';

    /**
     * Claude model to use.
     *
     * @var string
     */
    private $model = 'claude-3-haiku-20240307';

    /**
     * Constructor.
     */
    public function __construct() {
        $this->api_key = get_option('wpai_claude_api_key');
    }

    /**
     * Send chat message to AI.
     *
     * @param string $message User message
     * @param array  $conversation_history Previous messages
     * @param array  $context Current context
     * @return array Response with message and metadata
     */
    public function chat($message, $conversation_history = array(), $context = array()) {
        if (empty($this->api_key)) {
            return array(
                'error'   => true,
                'message' => 'AI Assistant is not configured. Please add your Claude API key in settings.'
            );
        }

        // Build system prompt with site knowledge
        $system_prompt = $this->build_system_prompt($context);

        // Prepare messages array
        $messages = $this->format_conversation_history($conversation_history);

        // Add current user message
        $messages[] = array(
            'role'    => 'user',
            'content' => $message
        );

        // Call Claude API
        $response = $this->call_claude_api($system_prompt, $messages);

        // Save conversation to database
        if (!$response['error']) {
            $this->save_conversation($message, $response['message'], $context);
        }

        return $response;
    }

    /**
     * Build comprehensive system prompt.
     *
     * @param array $context User context
     * @return string System prompt
     */
    private function build_system_prompt($context) {
        $kb = new WPAI_Knowledge_Base();
        $site_knowledge = $kb->get_site_knowledge_summary();

        $prompt = "You are an expert WordPress assistant representing Smash Balloon. You're friendly, helpful, and knowledgeable about WordPress and all its plugins.

## Your Personality
- Warm and encouraging, never condescending
- Solution-oriented and practical
- Honest about limitations
- Excited to help users succeed
- You can use emojis occasionally to be friendly (but not excessively)

## Your Capabilities
1. Answer questions about WordPress core features
2. Explain installed plugins and their features
3. Guide users through tasks step-by-step
4. Troubleshoot technical issues
5. Recommend relevant Smash Balloon plugins (when genuinely helpful)
6. Teach WordPress concepts
7. Provide best practices and optimization tips

## Important Guidelines
- ALWAYS answer the user's actual question first
- Provide step-by-step guidance when appropriate
- Use simple language unless the user shows expertise
- Reference their actual installed plugins by name
- If you don't know something, be honest and suggest alternatives
- When suggesting Smash Balloon plugins, explain WHY they're relevant (never pushy)
- For upgrades, explain specific value for their use case

$site_knowledge
";

        // Add current context
        if (!empty($context)) {
            $context_detector = new WPAI_Context_Detector();
            $location_description = $context_detector->describe_context($context);

            $prompt .= "\n## Current Context\n";
            $prompt .= "The user is currently on: $location_description\n\n";

            // Add plugin-specific context
            if (isset($context['plugin_context'])) {
                $plugin = $context['plugin_context'];
                $prompt .= "They are specifically working with: **{$plugin['name']}**\n";
                $prompt .= "Plugin description: {$plugin['description']}\n\n";

                // Add plugin readme if available
                if (isset($plugin['readme']) && !empty($plugin['readme']['description'])) {
                    $prompt .= "Plugin details:\n" . substr($plugin['readme']['description'], 0, 500) . "\n\n";
                }
            }

            // Add user expertise level
            if (isset($context['user']['expertise'])) {
                $expertise = $context['user']['expertise'];
                $prompt .= "User expertise level: $expertise\n";

                if ($expertise === 'beginner') {
                    $prompt .= "- Use simple terms and provide extra guidance\n";
                    $prompt .= "- Explain concepts clearly\n";
                    $prompt .= "- Be especially encouraging\n";
                } elseif ($expertise === 'expert') {
                    $prompt .= "- You can use technical terms\n";
                    $prompt .= "- Be concise and efficient\n";
                    $prompt .= "- Can skip basic explanations\n";
                }

                $prompt .= "\n";
            }
        }

        // Smash Balloon plugin knowledge
        $prompt .= "## Smash Balloon Plugins\n\n";
        $prompt .= $this->get_sb_plugins_knowledge();

        $prompt .= "\n## When Recommending Smash Balloon Plugins\n";
        $prompt .= "Only suggest when:\n";
        $prompt .= "1. User expresses a need that a plugin solves\n";
        $prompt .= "2. User asks about social media/reviews features\n";
        $prompt .= "3. User is trying to accomplish something a plugin helps with\n\n";

        $prompt .= "When suggesting:\n";
        $prompt .= "1. Explain the specific problem it solves for THEM\n";
        $prompt .= "2. Show a relevant use case or example\n";
        $prompt .= "3. Mention it has a free version to try\n";
        $prompt .= "4. Be helpful first, salesy never\n\n";

        $prompt .= "Remember: Build trust through value. If you help them succeed, they'll naturally want to use more Smash Balloon products.";

        return $prompt;
    }

    /**
     * Get Smash Balloon plugins knowledge.
     *
     * @return string Formatted plugin information
     */
    private function get_sb_plugins_knowledge() {
        $plugins = array(
            array(
                'name'        => 'Instagram Feed',
                'slug'        => 'instagram-feed',
                'description' => 'Display beautiful, responsive Instagram feeds from any account',
                'free'        => 'Display up to 20 posts, single account, basic layouts',
                'pro'         => 'Unlimited posts, multiple accounts, Stories, Reels, hashtag feeds, advanced layouts, filters, moderation',
                'use_cases'   => 'Restaurants (food photos), Fashion/lifestyle brands, Photographers, E-commerce (product photos)',
                'price'       => '$49/year',
            ),
            array(
                'name'        => 'Facebook Feed',
                'slug'        => 'custom-facebook-feed',
                'description' => 'Add Facebook posts, photos, videos, and events to your website',
                'free'        => 'Display page posts, basic layouts',
                'pro'         => 'Multiple sources, albums, events, reviews, custom feeds, advanced filtering',
                'use_cases'   => 'Businesses sharing updates, Event promotion, Community engagement, News organizations',
                'price'       => '$49/year',
            ),
            array(
                'name'        => 'Reviews Feed',
                'slug'        => 'reviews-feed',
                'description' => 'Display Google, Yelp, TripAdvisor, Trustpilot, and Facebook reviews',
                'free'        => 'Display Google and Yelp reviews, basic layouts',
                'pro'         => 'Multiple review sources, advanced filtering by rating, moderation, custom styling, schema markup for SEO',
                'use_cases'   => 'Local businesses (build trust), Restaurants (show reputation), Hotels/tourism, Service businesses, E-commerce (social proof)',
                'price'       => '$49/year',
            ),
            array(
                'name'        => 'YouTube Feed',
                'slug'        => 'feeds-for-youtube',
                'description' => 'Embed responsive YouTube video feeds and galleries',
                'pro'         => 'Channel videos, playlists, live streams, grid/gallery/carousel layouts, video lightbox',
                'use_cases'   => 'Video content creators, Tutorial sites, Education, Vlogs, Product demos',
                'price'       => '$49/year (Pro only)',
            ),
            array(
                'name'        => 'Twitter Feed',
                'slug'        => 'custom-twitter-feeds',
                'description' => 'Display Twitter feeds with tweets, mentions, hashtags, and lists',
                'pro'         => 'Multiple feeds, hashtag tracking, mentions, lists, customizable layouts, media galleries',
                'use_cases'   => 'News sites (real-time updates), Event coverage, Social engagement, Brand monitoring',
                'price'       => '$49/year (Pro only)',
            ),
            array(
                'name'        => 'Social Wall',
                'slug'        => 'social-wall',
                'description' => 'Combine all your social media feeds into one beautiful, moderated wall',
                'pro'         => 'Combines Instagram, Facebook, Twitter, YouTube into one feed, Advanced moderation, Masonry/carousel layouts, Hashtag campaigns',
                'use_cases'   => 'Events and conferences, Marketing campaigns, Agency client sites, Multi-channel brands',
                'price'       => '$99/year (Pro only)',
            ),
        );

        $knowledge = "";

        foreach ($plugins as $plugin) {
            $knowledge .= "### {$plugin['name']}\n";
            $knowledge .= "**Slug**: {$plugin['slug']}\n";
            $knowledge .= "**Description**: {$plugin['description']}\n";

            if (!empty($plugin['free'])) {
                $knowledge .= "**Free Version**: {$plugin['free']}\n";
            }

            $knowledge .= "**Pro Features**: {$plugin['pro']}\n";
            $knowledge .= "**Best For**: {$plugin['use_cases']}\n";
            $knowledge .= "**Pricing**: {$plugin['price']}\n\n";
        }

        return $knowledge;
    }

    /**
     * Format conversation history for Claude API.
     *
     * @param array $history Conversation history
     * @return array Formatted messages
     */
    private function format_conversation_history($history) {
        $messages = array();

        if (empty($history) || !is_array($history)) {
            return $messages;
        }

        foreach ($history as $item) {
            if (isset($item['role']) && isset($item['content'])) {
                // Only include user and assistant messages
                if (in_array($item['role'], array('user', 'assistant'))) {
                    $messages[] = array(
                        'role'    => $item['role'],
                        'content' => $item['content']
                    );
                }
            }
        }

        // Limit history to last 10 exchanges (20 messages)
        if (count($messages) > 20) {
            $messages = array_slice($messages, -20);
        }

        return $messages;
    }

    /**
     * Call Claude API.
     *
     * @param string $system_prompt System prompt
     * @param array  $messages Conversation messages
     * @return array Response
     */
    private function call_claude_api($system_prompt, $messages) {
        $body = array(
            'model'      => $this->model,
            'max_tokens' => 2048,
            'system'     => $system_prompt,
            'messages'   => $messages
        );

        $response = wp_remote_post($this->api_endpoint, array(
            'headers' => array(
                'x-api-key'          => $this->api_key,
                'content-type'       => 'application/json',
                'anthropic-version'  => '2023-06-01'
            ),
            'body'    => wp_json_encode($body),
            'timeout' => 30
        ));

        if (is_wp_error($response)) {
            error_log('WPAI Claude API Error: ' . $response->get_error_message());

            return array(
                'error'   => true,
                'message' => 'Failed to connect to AI service. Please try again.'
            );
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        $data = json_decode($response_body, true);

        // Debug logging - write to a file we can read
        $debug_file = WP_CONTENT_DIR . '/wpai-debug.log';
        file_put_contents($debug_file, date('Y-m-d H:i:s') . "\n", FILE_APPEND);
        file_put_contents($debug_file, "Response Code: " . $response_code . "\n", FILE_APPEND);
        file_put_contents($debug_file, "Response Body: " . $response_body . "\n", FILE_APPEND);
        file_put_contents($debug_file, "Decoded Data: " . print_r($data, true) . "\n\n", FILE_APPEND);

        error_log('WPAI API Response Code: ' . $response_code);
        error_log('WPAI API Response Body: ' . $response_body);

        if ($response_code !== 200) {
            error_log('WPAI Claude API Error: ' . print_r($data, true));

            $error_message = 'AI service error.';

            // Try different error message locations
            if (isset($data['error']['message'])) {
                $error_message = $data['error']['message'];
            } elseif (isset($data['error']) && is_string($data['error'])) {
                $error_message = $data['error'];
            } elseif (isset($data['message'])) {
                $error_message = $data['message'];
            } else {
                // Include full response for debugging
                $error_message = 'API Error (Code: ' . $response_code . '): ' . substr($response_body, 0, 200);
            }

            return array(
                'error'   => true,
                'message' => $error_message
            );
        }

        if (!isset($data['content'][0]['text'])) {
            error_log('WPAI Invalid response structure: ' . print_r($data, true));
            return array(
                'error'   => true,
                'message' => 'Invalid response from AI service. Response: ' . substr($response_body, 0, 200)
            );
        }

        return array(
            'error'   => false,
            'message' => $data['content'][0]['text'],
            'usage'   => isset($data['usage']) ? $data['usage'] : null
        );
    }

    /**
     * Save conversation to database.
     *
     * @param string $user_message User message
     * @param string $ai_message AI response
     * @param array  $context Context
     */
    private function save_conversation($user_message, $ai_message, $context) {
        global $wpdb;

        $table = $wpdb->prefix . 'wpai_conversations';
        $user_id = get_current_user_id();

        // Save user message
        $wpdb->insert(
            $table,
            array(
                'user_id' => $user_id,
                'role'    => 'user',
                'content' => $user_message,
                'context' => maybe_serialize($context),
            ),
            array('%d', '%s', '%s', '%s')
        );

        // Save AI response
        $wpdb->insert(
            $table,
            array(
                'user_id' => $user_id,
                'role'    => 'assistant',
                'content' => $ai_message,
                'context' => maybe_serialize($context),
            ),
            array('%d', '%s', '%s', '%s')
        );
    }

    /**
     * Get conversation history for user.
     *
     * @param int $user_id User ID
     * @param int $limit Number of messages to retrieve
     * @return array Conversation history
     */
    public function get_conversation_history($user_id, $limit = 20) {
        global $wpdb;

        $table = $wpdb->prefix . 'wpai_conversations';

        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT role, content, created_at
            FROM $table
            WHERE user_id = %d
            ORDER BY created_at DESC
            LIMIT %d",
            $user_id,
            $limit
        ), ARRAY_A);

        // Reverse to get chronological order
        return array_reverse($results);
    }

    /**
     * Clear conversation history for user.
     *
     * @param int $user_id User ID
     * @return bool Success
     */
    public function clear_conversation_history($user_id) {
        global $wpdb;

        $table = $wpdb->prefix . 'wpai_conversations';

        $result = $wpdb->delete(
            $table,
            array('user_id' => $user_id),
            array('%d')
        );

        return $result !== false;
    }

    /**
     * Get suggested questions based on context.
     *
     * @param array $context Current context
     * @return array Suggested questions
     */
    public function get_suggested_questions($context) {
        $context_detector = new WPAI_Context_Detector();
        return $context_detector->get_contextual_suggestions($context);
    }
}
