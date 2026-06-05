<?php
/**
 * Global utility functions for Quick Quote Chatbot
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get plugin option with default
 */
function qq_get_option($key, $default = '') {
    return get_option('qq_chatbot_' . $key, $default);
}

/**
 * Update plugin option
 */
function qq_update_option($key, $value) {
    return update_option('qq_chatbot_' . $key, $value);
}

/**
 * Get the company name
 */
function qq_get_company_name() {
    return qq_get_option('company_name', 'Your Limo Service');
}

/**
 * Get the widget accent color
 */
function qq_get_accent_color() {
    return qq_get_option('accent_color', '#c8a94e');
}

/**
 * Sanitize and validate service type
 */
function qq_validate_service_type($service) {
    $valid_services = ['airport', 'point-to-point', 'hourly', 'special-event', 'call'];
    return in_array($service, $valid_services) ? $service : false;
}
