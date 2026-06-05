<?php
/**
 * Widget-specific AJAX handler
 */

if (!defined('ABSPATH')) {
    exit;
}

class LCB_Widget_Ajax {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_ajax_qq_widget_config', [$this, 'get_widget_config']);
        add_action('wp_ajax_nopriv_qq_widget_config', [$this, 'get_widget_config']);
    }
    
    /**
     * Return widget configuration as JSON
     */
    public function get_widget_config() {
        check_ajax_referer('qq_chatbot_nonce', 'nonce');
        
        wp_send_json_success([
            'companyName' => qq_get_company_name(),
            'accentColor' => qq_get_accent_color(),
        ]);
    }
}
