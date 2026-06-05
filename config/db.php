<?php
/**
 * Database configuration and schema for Quick Quote Chatbot
 */

if (!defined('ABSPATH')) {
    exit;
}

class LCB_Database {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Create plugin tables
     */
    public function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        
        // Chat sessions table
        $table_sessions = $wpdb->prefix . 'qq_chat_sessions';
        $sql_sessions = "CREATE TABLE IF NOT EXISTS $table_sessions (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            session_id VARCHAR(64) NOT NULL,
            visitor_ip VARCHAR(45),
            user_agent TEXT,
            service_selected VARCHAR(100),
            status VARCHAR(20) DEFAULT 'active',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY session_id (session_id)
        ) $charset_collate;";
        
        // Chat interactions table
        $table_interactions = $wpdb->prefix . 'qq_chat_interactions';
        $sql_interactions = "CREATE TABLE IF NOT EXISTS $table_interactions (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            session_id VARCHAR(64) NOT NULL,
            step VARCHAR(50) NOT NULL,
            user_input TEXT,
            bot_response TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY session_id (session_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_sessions);
        dbDelta($sql_interactions);
    }
    
    /**
     * Drop plugin tables
     */
    public function drop_tables() {
        global $wpdb;
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}qq_chat_sessions");
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}qq_chat_interactions");
    }
}
