<?php
/**
 * Handle AJAX requests.
 *
 * @package    WP_AI_Assistant
 * @subpackage WP_AI_Assistant/admin
 */

class WPAI_Ajax {

    /**
     * Handle chat message.
     */
    public function handle_chat() {
        check_ajax_referer('wpai_chat_nonce', 'nonce');

        if (!current_user_can('read')) {
            wp_send_json_error(array('message' => 'Insufficient permissions'));
        }

        $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
        $history = isset($_POST['history']) ? json_decode(wp_unslash($_POST['history']), true) : array();
        $context = isset($_POST['context']) ? json_decode(wp_unslash($_POST['context']), true) : array();

        if (empty($message)) {
            wp_send_json_error(array('message' => 'Message cannot be empty'));
        }

        $ai_handler = new WPAI_AI_Handler();
        $response = $ai_handler->chat($message, $history, $context);

        // Debug: log full response
        error_log('WPAI Full Response: ' . print_r($response, true));

        if ($response['error']) {
            // Send full response for debugging
            wp_send_json_error(array(
                'message' => $response['message'],
                'debug' => $response
            ));
        }

        // Track analytics
        $this->track_event('chat_message', array(
            'message_length' => strlen($message),
            'context_page'   => isset($context['page']['type']) ? $context['page']['type'] : 'unknown',
        ));

        wp_send_json_success(array(
            'message' => $response['message'],
            'usage'   => isset($response['usage']) ? $response['usage'] : null,
        ));
    }

    /**
     * Get current context.
     */
    public function get_context() {
        check_ajax_referer('wpai_chat_nonce', 'nonce');

        if (!current_user_can('read')) {
            wp_send_json_error(array('message' => 'Insufficient permissions'));
        }

        $context_detector = new WPAI_Context_Detector();
        $context = $context_detector->get_current_context();

        wp_send_json_success($context);
    }

    /**
     * Get contextual suggestions.
     */
    public function get_suggestions() {
        check_ajax_referer('wpai_chat_nonce', 'nonce');

        if (!current_user_can('read')) {
            wp_send_json_error(array('message' => 'Insufficient permissions'));
        }

        $context = isset($_POST['context']) ? json_decode(wp_unslash($_POST['context']), true) : array();

        $ai_handler = new WPAI_AI_Handler();
        $suggestions = $ai_handler->get_suggested_questions($context);

        wp_send_json_success($suggestions);
    }

    /**
     * Trigger site scan.
     */
    public function trigger_scan() {
        check_ajax_referer('wpai_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Insufficient permissions'));
        }

        $scanner = new WPAI_Site_Scanner();
        $scan_data = $scanner->scan_site();

        wp_send_json_success(array(
            'message'   => 'Site scan completed successfully',
            'scan_data' => $scan_data,
        ));
    }

    /**
     * Clear conversation history.
     */
    public function clear_history() {
        check_ajax_referer('wpai_chat_nonce', 'nonce');

        if (!current_user_can('read')) {
            wp_send_json_error(array('message' => 'Insufficient permissions'));
        }

        $user_id = get_current_user_id();
        $ai_handler = new WPAI_AI_Handler();
        $result = $ai_handler->clear_conversation_history($user_id);

        if ($result) {
            wp_send_json_success(array('message' => 'Conversation history cleared'));
        } else {
            wp_send_json_error(array('message' => 'Failed to clear history'));
        }
    }

    /**
     * Track analytics event.
     *
     * @param string $event_type Event type
     * @param array  $event_data Event data
     */
    private function track_event($event_type, $event_data = array()) {
        if (!get_option('wpai_collect_analytics', true)) {
            return;
        }

        global $wpdb;

        $table = $wpdb->prefix . 'wpai_analytics';
        $user_id = get_current_user_id();

        $wpdb->insert(
            $table,
            array(
                'user_id'    => $user_id,
                'event_type' => $event_type,
                'event_data' => maybe_serialize($event_data),
            ),
            array('%d', '%s', '%s')
        );
    }
}
