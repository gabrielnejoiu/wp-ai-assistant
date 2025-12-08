<?php
/**
 * Visual Navigator - Highlights UI elements and guides users.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WPAI_Visual_Navigator
 *
 * Provides visual guidance through the WordPress admin interface
 * by highlighting elements and creating step-by-step walkthroughs.
 */
class WPAI_Visual_Navigator {

	/**
	 * Registered walkthroughs.
	 *
	 * @var array
	 */
	private $walkthroughs = array();

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->register_default_walkthroughs();
	}

	/**
	 * Register default walkthroughs for common tasks.
	 *
	 * @return void
	 */
	private function register_default_walkthroughs() {
		$this->walkthroughs = array(
			'create_post'       => array(
				'title' => __( 'Create a New Post', 'wp-ai-assistant' ),
				'steps' => array(
					array(
						'selector' => '#menu-posts',
						'message'  => __( 'Click on "Posts" in the menu', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => '.page-title-action',
						'message'  => __( 'Click "Add New" to create a new post', 'wp-ai-assistant' ),
						'position' => 'bottom',
					),
					array(
						'selector' => '.editor-post-title__input, #title',
						'message'  => __( 'Enter your post title here', 'wp-ai-assistant' ),
						'position' => 'bottom',
					),
					array(
						'selector' => '.editor-post-publish-button, #publish',
						'message'  => __( 'When ready, click "Publish" to make it live', 'wp-ai-assistant' ),
						'position' => 'left',
					),
				),
			),
			'install_plugin'    => array(
				'title' => __( 'Install a Plugin', 'wp-ai-assistant' ),
				'steps' => array(
					array(
						'selector' => '#menu-plugins',
						'message'  => __( 'Click on "Plugins" in the menu', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => '.page-title-action',
						'message'  => __( 'Click "Add New" to browse plugins', 'wp-ai-assistant' ),
						'position' => 'bottom',
					),
					array(
						'selector' => '#search-plugins',
						'message'  => __( 'Search for a plugin by name or feature', 'wp-ai-assistant' ),
						'position' => 'bottom',
					),
					array(
						'selector' => '.plugin-card .install-now',
						'message'  => __( 'Click "Install Now" on the plugin you want', 'wp-ai-assistant' ),
						'position' => 'bottom',
					),
				),
			),
			'customize_theme'   => array(
				'title' => __( 'Customize Your Theme', 'wp-ai-assistant' ),
				'steps' => array(
					array(
						'selector' => '#menu-appearance',
						'message'  => __( 'Click on "Appearance" in the menu', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => 'a[href*="customize.php"]',
						'message'  => __( 'Click "Customize" to open the Customizer', 'wp-ai-assistant' ),
						'position' => 'right',
					),
				),
			),
			'create_menu'       => array(
				'title' => __( 'Create a Navigation Menu', 'wp-ai-assistant' ),
				'steps' => array(
					array(
						'selector' => '#menu-appearance',
						'message'  => __( 'Click on "Appearance"', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => 'a[href*="nav-menus.php"]',
						'message'  => __( 'Click on "Menus"', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => '#menu-name',
						'message'  => __( 'Enter a name for your menu', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => '#save_menu_header',
						'message'  => __( 'Click "Create Menu" to save', 'wp-ai-assistant' ),
						'position' => 'left',
					),
				),
			),
			'manage_users'      => array(
				'title' => __( 'Manage Users', 'wp-ai-assistant' ),
				'steps' => array(
					array(
						'selector' => '#menu-users',
						'message'  => __( 'Click on "Users" in the menu', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => '.page-title-action',
						'message'  => __( 'Click "Add New" to create a new user', 'wp-ai-assistant' ),
						'position' => 'bottom',
					),
				),
			),
			'configure_wpai'    => array(
				'title' => __( 'Configure AI Assistant', 'wp-ai-assistant' ),
				'steps' => array(
					array(
						'selector' => '#toplevel_page_wpai-assistant, a[href*="wpai-assistant"]',
						'message'  => __( 'Click on "AI Assistant" in the menu', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => 'a[href*="wpai-settings"]',
						'message'  => __( 'Go to Settings', 'wp-ai-assistant' ),
						'position' => 'right',
					),
					array(
						'selector' => '#wpai_claude_api_key',
						'message'  => __( 'Enter your Claude API key here', 'wp-ai-assistant' ),
						'position' => 'bottom',
					),
					array(
						'selector' => '#submit',
						'message'  => __( 'Click "Save Settings" to apply changes', 'wp-ai-assistant' ),
						'position' => 'left',
					),
				),
			),
		);

		/**
		 * Filter to add custom walkthroughs.
		 *
		 * @param array $walkthroughs Registered walkthroughs.
		 */
		$this->walkthroughs = apply_filters( 'wpai_walkthroughs', $this->walkthroughs );
	}

	/**
	 * Get all available walkthroughs.
	 *
	 * @return array
	 */
	public function get_walkthroughs() {
		return $this->walkthroughs;
	}

	/**
	 * Get a specific walkthrough by ID.
	 *
	 * @param string $walkthrough_id Walkthrough identifier.
	 * @return array|null
	 */
	public function get_walkthrough( $walkthrough_id ) {
		return isset( $this->walkthroughs[ $walkthrough_id ] )
			? $this->walkthroughs[ $walkthrough_id ]
			: null;
	}

	/**
	 * Parse AI response for navigation commands.
	 *
	 * @param string $response AI response text.
	 * @return array Navigation commands found.
	 */
	public function parse_navigation_commands( $response ) {
		$commands = array();

		// Look for element highlighting commands.
		if ( preg_match_all( '/\[highlight:([^\]]+)\]/', $response, $matches ) ) {
			foreach ( $matches[1] as $selector ) {
				$commands[] = array(
					'type'     => 'highlight',
					'selector' => sanitize_text_field( $selector ),
				);
			}
		}

		// Look for tooltip commands.
		if ( preg_match_all( '/\[tooltip:([^\|]+)\|([^\]]+)\]/', $response, $matches ) ) {
			foreach ( $matches[1] as $index => $selector ) {
				$commands[] = array(
					'type'     => 'tooltip',
					'selector' => sanitize_text_field( $selector ),
					'message'  => sanitize_text_field( $matches[2][ $index ] ),
				);
			}
		}

		// Look for walkthrough commands.
		if ( preg_match( '/\[walkthrough:([^\]]+)\]/', $response, $match ) ) {
			$walkthrough_id = sanitize_key( $match[1] );
			if ( isset( $this->walkthroughs[ $walkthrough_id ] ) ) {
				$commands[] = array(
					'type'        => 'walkthrough',
					'walkthrough' => $this->walkthroughs[ $walkthrough_id ],
				);
			}
		}

		// Look for scroll-to commands.
		if ( preg_match_all( '/\[scrollto:([^\]]+)\]/', $response, $matches ) ) {
			foreach ( $matches[1] as $selector ) {
				$commands[] = array(
					'type'     => 'scroll',
					'selector' => sanitize_text_field( $selector ),
				);
			}
		}

		// Look for click commands.
		if ( preg_match_all( '/\[click:([^\]]+)\]/', $response, $matches ) ) {
			foreach ( $matches[1] as $selector ) {
				$commands[] = array(
					'type'     => 'click',
					'selector' => sanitize_text_field( $selector ),
				);
			}
		}

		return $commands;
	}

	/**
	 * Get element selector for common WordPress admin elements.
	 *
	 * @param string $element_name Friendly element name.
	 * @return string|null CSS selector.
	 */
	public function get_element_selector( $element_name ) {
		$selectors = array(
			// Admin menu items.
			'dashboard'        => '#menu-dashboard',
			'posts'            => '#menu-posts',
			'media'            => '#menu-media',
			'pages'            => '#menu-pages',
			'comments'         => '#menu-comments',
			'appearance'       => '#menu-appearance',
			'plugins'          => '#menu-plugins',
			'users'            => '#menu-users',
			'tools'            => '#menu-tools',
			'settings'         => '#menu-settings',

			// Common actions.
			'add_new'          => '.page-title-action',
			'publish'          => '.editor-post-publish-button, #publish',
			'save_draft'       => '.editor-post-save-draft, #save-post',
			'update'           => '.editor-post-publish-button, #publish',

			// Editor elements.
			'title'            => '.editor-post-title__input, #title',
			'content'          => '.block-editor-block-list__layout, #content',
			'featured_image'   => '.editor-post-featured-image, #postimagediv',
			'categories'       => '.editor-post-taxonomies__hierarchical-terms-list, #categorydiv',
			'tags'             => '.editor-post-taxonomies__flat-terms-input, #tagsdiv-post_tag',

			// Settings.
			'general_settings' => 'a[href="options-general.php"]',
			'writing_settings' => 'a[href="options-writing.php"]',
			'reading_settings' => 'a[href="options-reading.php"]',
			'discussion'       => 'a[href="options-discussion.php"]',
			'media_settings'   => 'a[href="options-media.php"]',
			'permalinks'       => 'a[href="options-permalink.php"]',

			// WP AI Assistant.
			'wpai_menu'        => '#toplevel_page_wpai-assistant',
			'wpai_settings'    => 'a[href*="wpai-settings"]',
			'wpai_scanner'     => 'a[href*="wpai-scanner"]',
		);

		$element_name = strtolower( str_replace( array( ' ', '-' ), '_', $element_name ) );

		return isset( $selectors[ $element_name ] ) ? $selectors[ $element_name ] : null;
	}

	/**
	 * Generate navigation instructions for the AI.
	 *
	 * @return string Instructions to include in system prompt.
	 */
	public function get_navigation_instructions() {
		$instructions = "## Visual Navigation Commands\n\n";
		$instructions .= "You can guide users visually using these commands in your response:\n\n";
		$instructions .= "- `[highlight:CSS_SELECTOR]` - Highlight an element\n";
		$instructions .= "- `[tooltip:CSS_SELECTOR|Message]` - Show tooltip on element\n";
		$instructions .= "- `[scrollto:CSS_SELECTOR]` - Scroll to an element\n";
		$instructions .= "- `[walkthrough:WALKTHROUGH_ID]` - Start a step-by-step guide\n\n";

		$instructions .= "### Available Walkthroughs\n";
		foreach ( $this->walkthroughs as $id => $walkthrough ) {
			$instructions .= "- `[walkthrough:{$id}]` - {$walkthrough['title']}\n";
		}

		$instructions .= "\n### Common Element Selectors\n";
		$instructions .= "- `#menu-posts` - Posts menu\n";
		$instructions .= "- `#menu-pages` - Pages menu\n";
		$instructions .= "- `#menu-plugins` - Plugins menu\n";
		$instructions .= "- `#menu-appearance` - Appearance menu\n";
		$instructions .= "- `#menu-settings` - Settings menu\n";
		$instructions .= "- `.page-title-action` - \"Add New\" button\n";
		$instructions .= "- `#publish` - Publish/Update button\n";

		return $instructions;
	}

	/**
	 * Register a custom walkthrough.
	 *
	 * @param string $id         Unique walkthrough identifier.
	 * @param string $title      Display title.
	 * @param array  $steps      Array of step definitions.
	 * @return bool
	 */
	public function register_walkthrough( $id, $title, $steps ) {
		if ( empty( $id ) || empty( $steps ) ) {
			return false;
		}

		$this->walkthroughs[ sanitize_key( $id ) ] = array(
			'title' => sanitize_text_field( $title ),
			'steps' => array_map( array( $this, 'sanitize_step' ), $steps ),
		);

		return true;
	}

	/**
	 * Sanitize a walkthrough step.
	 *
	 * @param array $step Step definition.
	 * @return array Sanitized step.
	 */
	private function sanitize_step( $step ) {
		return array(
			'selector' => isset( $step['selector'] ) ? sanitize_text_field( $step['selector'] ) : '',
			'message'  => isset( $step['message'] ) ? sanitize_text_field( $step['message'] ) : '',
			'position' => isset( $step['position'] ) ? sanitize_key( $step['position'] ) : 'bottom',
		);
	}
}
