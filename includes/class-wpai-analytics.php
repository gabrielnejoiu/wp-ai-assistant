<?php
/**
 * Analytics tracking for WP AI Assistant.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/includes
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WPAI_Analytics
 *
 * Handles usage analytics and metrics tracking for the AI assistant.
 */
class WPAI_Analytics {

	/**
	 * Database table name.
	 *
	 * @var string
	 */
	private $table_name;

	/**
	 * Constructor.
	 */
	public function __construct() {
		global $wpdb;
		$this->table_name = $wpdb->prefix . 'wpai_analytics';
	}

	/**
	 * Track an analytics event.
	 *
	 * @param string $event_type Type of event.
	 * @param array  $event_data Additional event data.
	 * @return bool Success.
	 */
	public function track_event( $event_type, $event_data = array() ) {
		// Check if analytics collection is enabled.
		if ( ! get_option( 'wpai_collect_analytics', true ) ) {
			return false;
		}

		global $wpdb;

		$user_id = get_current_user_id();

		$result = $wpdb->insert(
			$this->table_name,
			array(
				'user_id'    => $user_id,
				'event_type' => sanitize_key( $event_type ),
				'event_data' => maybe_serialize( $event_data ),
				'created_at' => current_time( 'mysql' ),
			),
			array( '%d', '%s', '%s', '%s' )
		);

		return false !== $result;
	}

	/**
	 * Track a chat message event.
	 *
	 * @param string $message       User message.
	 * @param string $response      AI response.
	 * @param array  $context       Context data.
	 * @param array  $usage         API usage data.
	 * @return bool
	 */
	public function track_chat( $message, $response, $context = array(), $usage = array() ) {
		return $this->track_event(
			'chat_message',
			array(
				'message_length'  => strlen( $message ),
				'response_length' => strlen( $response ),
				'context_page'    => isset( $context['page']['type'] ) ? $context['page']['type'] : 'unknown',
				'input_tokens'    => isset( $usage['input_tokens'] ) ? $usage['input_tokens'] : 0,
				'output_tokens'   => isset( $usage['output_tokens'] ) ? $usage['output_tokens'] : 0,
			)
		);
	}

	/**
	 * Track a visual navigation event.
	 *
	 * @param string $navigation_type Type of navigation (highlight, walkthrough, etc.).
	 * @param string $target          Target element or walkthrough ID.
	 * @return bool
	 */
	public function track_navigation( $navigation_type, $target ) {
		return $this->track_event(
			'visual_navigation',
			array(
				'navigation_type' => $navigation_type,
				'target'          => $target,
			)
		);
	}

	/**
	 * Track a site scan event.
	 *
	 * @param int   $plugin_count Number of plugins found.
	 * @param int   $duration     Scan duration in seconds.
	 * @return bool
	 */
	public function track_scan( $plugin_count, $duration ) {
		return $this->track_event(
			'site_scan',
			array(
				'plugin_count' => $plugin_count,
				'duration'     => $duration,
			)
		);
	}

	/**
	 * Get analytics summary for a date range.
	 *
	 * @param string $start_date Start date (Y-m-d).
	 * @param string $end_date   End date (Y-m-d).
	 * @return array
	 */
	public function get_summary( $start_date = null, $end_date = null ) {
		global $wpdb;

		if ( null === $start_date ) {
			$start_date = gmdate( 'Y-m-d', strtotime( '-30 days' ) );
		}

		if ( null === $end_date ) {
			$end_date = gmdate( 'Y-m-d' );
		}

		// Get event counts by type.
		$event_counts = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT event_type, COUNT(*) as count
				FROM {$this->table_name}
				WHERE DATE(created_at) BETWEEN %s AND %s
				GROUP BY event_type",
				$start_date,
				$end_date
			),
			ARRAY_A
		);

		// Get unique users.
		$unique_users = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(DISTINCT user_id)
				FROM {$this->table_name}
				WHERE DATE(created_at) BETWEEN %s AND %s",
				$start_date,
				$end_date
			)
		);

		// Get daily activity.
		$daily_activity = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT DATE(created_at) as date, COUNT(*) as events
				FROM {$this->table_name}
				WHERE DATE(created_at) BETWEEN %s AND %s
				GROUP BY DATE(created_at)
				ORDER BY date",
				$start_date,
				$end_date
			),
			ARRAY_A
		);

		// Calculate token usage.
		$token_usage = $this->get_token_usage( $start_date, $end_date );

		return array(
			'date_range'     => array(
				'start' => $start_date,
				'end'   => $end_date,
			),
			'event_counts'   => $this->format_event_counts( $event_counts ),
			'unique_users'   => (int) $unique_users,
			'daily_activity' => $daily_activity,
			'token_usage'    => $token_usage,
		);
	}

	/**
	 * Get token usage statistics.
	 *
	 * @param string $start_date Start date.
	 * @param string $end_date   End date.
	 * @return array
	 */
	private function get_token_usage( $start_date, $end_date ) {
		global $wpdb;

		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT event_data
				FROM {$this->table_name}
				WHERE event_type = 'chat_message'
				AND DATE(created_at) BETWEEN %s AND %s",
				$start_date,
				$end_date
			),
			ARRAY_A
		);

		$total_input  = 0;
		$total_output = 0;

		foreach ( $results as $row ) {
			$data = maybe_unserialize( $row['event_data'] );
			if ( is_array( $data ) ) {
				$total_input  += isset( $data['input_tokens'] ) ? (int) $data['input_tokens'] : 0;
				$total_output += isset( $data['output_tokens'] ) ? (int) $data['output_tokens'] : 0;
			}
		}

		// Estimate cost (Claude pricing as of 2024).
		$input_cost  = ( $total_input / 1000000 ) * 0.25;  // $0.25 per 1M input tokens.
		$output_cost = ( $total_output / 1000000 ) * 1.25; // $1.25 per 1M output tokens.

		return array(
			'input_tokens'    => $total_input,
			'output_tokens'   => $total_output,
			'total_tokens'    => $total_input + $total_output,
			'estimated_cost'  => round( $input_cost + $output_cost, 4 ),
		);
	}

	/**
	 * Format event counts array.
	 *
	 * @param array $counts Raw counts from database.
	 * @return array
	 */
	private function format_event_counts( $counts ) {
		$formatted = array(
			'chat_message'      => 0,
			'visual_navigation' => 0,
			'site_scan'         => 0,
			'settings_changed'  => 0,
		);

		foreach ( $counts as $row ) {
			$formatted[ $row['event_type'] ] = (int) $row['count'];
		}

		return $formatted;
	}

	/**
	 * Get popular questions/topics.
	 *
	 * @param int $limit Number of results.
	 * @return array
	 */
	public function get_popular_topics( $limit = 10 ) {
		global $wpdb;

		$results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT event_data
				FROM {$this->table_name}
				WHERE event_type = 'chat_message'
				ORDER BY created_at DESC
				LIMIT %d",
				$limit * 10 // Get more to analyze.
			),
			ARRAY_A
		);

		$pages = array();

		foreach ( $results as $row ) {
			$data = maybe_unserialize( $row['event_data'] );
			if ( is_array( $data ) && isset( $data['context_page'] ) ) {
				$page = $data['context_page'];
				if ( ! isset( $pages[ $page ] ) ) {
					$pages[ $page ] = 0;
				}
				++$pages[ $page ];
			}
		}

		arsort( $pages );

		return array_slice( $pages, 0, $limit, true );
	}

	/**
	 * Get user engagement metrics.
	 *
	 * @return array
	 */
	public function get_user_engagement() {
		global $wpdb;

		// Get average messages per user.
		$avg_messages = $wpdb->get_var(
			"SELECT AVG(message_count) FROM (
				SELECT user_id, COUNT(*) as message_count
				FROM {$this->table_name}
				WHERE event_type = 'chat_message'
				GROUP BY user_id
			) as user_counts"
		);

		// Get returning users (users with > 1 session).
		$returning_users = $wpdb->get_var(
			"SELECT COUNT(*) FROM (
				SELECT user_id
				FROM {$this->table_name}
				GROUP BY user_id
				HAVING COUNT(DISTINCT DATE(created_at)) > 1
			) as returning"
		);

		$total_users = $wpdb->get_var(
			"SELECT COUNT(DISTINCT user_id) FROM {$this->table_name}"
		);

		return array(
			'average_messages_per_user' => round( (float) $avg_messages, 1 ),
			'returning_users'           => (int) $returning_users,
			'total_users'               => (int) $total_users,
			'retention_rate'            => $total_users > 0 ? round( ( $returning_users / $total_users ) * 100, 1 ) : 0,
		);
	}

	/**
	 * Export analytics data.
	 *
	 * @param string $format Export format (json, csv).
	 * @return string
	 */
	public function export( $format = 'json' ) {
		$summary    = $this->get_summary();
		$engagement = $this->get_user_engagement();
		$topics     = $this->get_popular_topics();

		$data = array(
			'summary'    => $summary,
			'engagement' => $engagement,
			'topics'     => $topics,
			'exported'   => current_time( 'mysql' ),
		);

		if ( 'csv' === $format ) {
			return $this->to_csv( $data );
		}

		return wp_json_encode( $data, JSON_PRETTY_PRINT );
	}

	/**
	 * Convert data to CSV format.
	 *
	 * @param array $data Data to convert.
	 * @return string
	 */
	private function to_csv( $data ) {
		$lines = array();

		// Summary section.
		$lines[] = 'Section,Metric,Value';
		$lines[] = 'Summary,Date Range,' . $data['summary']['date_range']['start'] . ' to ' . $data['summary']['date_range']['end'];
		$lines[] = 'Summary,Unique Users,' . $data['summary']['unique_users'];
		$lines[] = 'Summary,Total Tokens,' . $data['summary']['token_usage']['total_tokens'];
		$lines[] = 'Summary,Estimated Cost,$' . $data['summary']['token_usage']['estimated_cost'];

		// Event counts.
		foreach ( $data['summary']['event_counts'] as $event => $count ) {
			$lines[] = 'Events,' . $event . ',' . $count;
		}

		// Engagement.
		foreach ( $data['engagement'] as $metric => $value ) {
			$lines[] = 'Engagement,' . $metric . ',' . $value;
		}

		// Topics.
		foreach ( $data['topics'] as $topic => $count ) {
			$lines[] = 'Popular Topics,' . $topic . ',' . $count;
		}

		return implode( "\n", $lines );
	}

	/**
	 * Clean up old analytics data.
	 *
	 * @param int $days_to_keep Number of days of data to keep.
	 * @return int Number of rows deleted.
	 */
	public function cleanup( $days_to_keep = 90 ) {
		global $wpdb;

		$cutoff_date = gmdate( 'Y-m-d', strtotime( "-{$days_to_keep} days" ) );

		$deleted = $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$this->table_name}
				WHERE DATE(created_at) < %s",
				$cutoff_date
			)
		);

		return (int) $deleted;
	}
}
