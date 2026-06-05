<?php
/**
 * AJAX Handler for Quick Quote Chatbot
 */

if (!defined('ABSPATH')) {
    exit;
}

class LCB_Ajax_Handler {
    
    public function __construct() {
        add_action('wp_ajax_qq_chat_interaction', [$this, 'handle_interaction']);
        add_action('wp_ajax_nopriv_qq_chat_interaction', [$this, 'handle_interaction']);
    }
    
    /**
     * Handle chat interaction AJAX requests
     */
    public function handle_interaction() {
        check_ajax_referer('qq_chatbot_nonce', 'nonce');
        
        $service = isset($_POST['service']) ? sanitize_text_field($_POST['service']) : '';
        $step    = isset($_POST['step']) ? sanitize_text_field($_POST['step']) : '';
        
        if (!qq_validate_service_type($service)) {
            wp_send_json_error(['message' => 'Invalid service type']);
        }
        
        // Log the interaction
        global $wpdb;
        $wpdb->insert(
            $wpdb->prefix . 'qq_chat_interactions',
            [
                'session_id' => sanitize_text_field($_POST['session_id'] ?? ''),
                'step'       => $step,
                'user_input' => $service,
            ],
            ['%s', '%s', '%s']
        );
        
        wp_send_json_success(['service' => $service, 'step' => $step]);
    }
}
