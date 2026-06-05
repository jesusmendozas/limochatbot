<?php
/*
Plugin Name: Limochatbot by limopress.com
Plugin URI: https://limochatbot.com
Description: An elegant conversational booking chatbot for the limousine industry with real-time dynamic pricing powered by Google Maps API, custom vehicle filtering, and integrated lead management.
Version: 1.0.0
Author: limopress.com
Author URI: https://limochatbot.com
License: GPL2
*/

if (!defined('ABSPATH')) {
    exit;
}

define('LCB_BOOTSTRAP', true);
define('LCB_PLUGIN_FILE', __FILE__);

require_once plugin_dir_path(__FILE__) . 'includes/lcb-plugin-config.php';

define('LCB_VERSION', LCB_PLUGIN_VERSION);
define('LCB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('LCB_PLUGIN_URL', plugin_dir_url(__FILE__));
define('LCB_PLUGIN_BASENAME', plugin_basename(__FILE__));

require_once LCB_PLUGIN_DIR . 'config/db.php';
require_once LCB_PLUGIN_DIR . 'includes/qq-functions.php';
require_once LCB_PLUGIN_DIR . 'includes/class-quick-quote.php';
require_once LCB_PLUGIN_DIR . 'includes/class-quick-quote-admin.php';
require_once LCB_PLUGIN_DIR . 'includes/class-qq-settings.php';
require_once LCB_PLUGIN_DIR . 'includes/class-ajax-handler.php';
require_once LCB_PLUGIN_DIR . 'includes/class-widget-ajax.php';
require_once LCB_PLUGIN_DIR . 'includes/class-qq-pricing.php';
require_once LCB_PLUGIN_DIR . 'includes/class-qq-free-licensing.php';
require_once LCB_PLUGIN_DIR . 'includes/class-qq-free-updater.php';

register_activation_hook(__FILE__, 'lcb_activate_plugin');
register_deactivation_hook(__FILE__, 'lcb_deactivate_plugin');
register_uninstall_hook(__FILE__, 'lcb_uninstall_plugin');

function lcb_activate_plugin() {
    try {
        require_once LCB_PLUGIN_DIR . 'config/db.php';
        $db = LCB_Database::get_instance();
        $db->create_tables();

        LCB_Quick_Quote::activate();
        flush_rewrite_rules();
        if (LCB_Free_Licensing::get_status() === 'active') {
            LCB_Free_Licensing::refresh_plugin_updates();
        }
    } catch (Exception $e) {
        error_log('Error activating Limochatbot: ' . $e->getMessage());
        wp_die('Error activating Limochatbot: ' . $e->getMessage());
    }
}

function lcb_deactivate_plugin() {
    LCB_Quick_Quote::deactivate();
    flush_rewrite_rules();
}

function lcb_uninstall_plugin() {
    if (!defined('QQ_QUOTE_PURGE_ON_DELETE') || !QQ_QUOTE_PURGE_ON_DELETE) {
        return;
    }
    try {
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE 'qq_chatbot_%'");
        require_once LCB_PLUGIN_DIR . 'config/db.php';
        $db = LCB_Database::get_instance();
        $db->drop_tables();
    } catch (Exception $e) {
        error_log('Error uninstalling Limochatbot: ' . $e->getMessage());
    }
}

function lcb_init_plugin() {
    $plugin = new LCB_Quick_Quote();
    $plugin->run();

    new LCB_Ajax_Handler();
    LCB_Settings::register_ajax();
    LCB_Pricing::register_ajax();

    LCB_Free_Licensing::init();
    new LCB_Free_Updater(__FILE__);

    if (is_admin()) {
        LCB_Quick_Quote_Admin::get_instance();
        lcb_admin_init();
    }
}
add_action('plugins_loaded', 'lcb_init_plugin', 10);

add_filter('auto_update_plugin', function ($update, $item) {
    if (isset($item->slug) && $item->slug === 'limochatbot') {
        return false;
    }
    return $update;
}, 10, 2);

add_action('init', 'lcb_migrate_v5_updates');
function lcb_migrate_v5_updates() {
    if (get_option('lcb_migrated_v5_1', false) || get_option('qq_migrated_v5_1', false)) {
        return;
    }

    $svcs = get_option('qq_chatbot_services', []);
    if (!empty($svcs)) {
        $changed = false;
        foreach ($svcs as &$s) {
            if (isset($s['name']) && $s['name'] === 'Special Event') {
                $s['name'] = 'Other Service';
                $changed = true;
            }
        }
        if ($changed) {
            update_option('qq_chatbot_services', $svcs);
        }
    }

    $cfg = get_option('qq_chatbot_config', []);
    if (!empty($cfg)) {
        if (isset($cfg['welcome']) && strpos($cfg['welcome'], 'What type of trip are you planning?') !== false) {
            $cfg['welcome'] = str_replace('What type of trip are you planning?', 'Please choose your trip below.', $cfg['welcome']);
            update_option('qq_chatbot_config', $cfg);
        }
    }

    update_option('lcb_migrated_v5_1', true);
    update_option('qq_migrated_v5_1', true);
}

add_action('admin_notices', 'lcb_limoluxury_admin_banner');
function lcb_limoluxury_admin_banner() {
    $screen = get_current_screen();
    if (!$screen || !in_array($screen->id, ['dashboard', 'plugins', 'toplevel_page_quick-quote'], true)) {
        return;
    }
    $dismissed = get_option('limoluxury_banner_dismissed', false);
    if ($dismissed || LCB_Free_Licensing::get_status() === 'active') {
        return;
    }
    ?>
    <div class="notice notice-info is-dismissible" id="limoluxury-banner" style="border-left-color:#c8a94e;padding:12px 16px;display:flex;align-items:center;gap:14px">
        <div style="background:linear-gradient(135deg,#c8a94e,#a8893a);color:#fff;padding:8px 14px;border-radius:8px;font-weight:700;font-size:14px;letter-spacing:1px;white-space:nowrap">Limo Luxury</div>
        <div>
            <p style="margin:0;font-size:13px"><strong>Limochatbot</strong> is powered by <strong>Limo Luxury</strong> — the premium booking engine for the limousine industry.
            <a href="https://limopress.com" target="_blank" style="font-weight:600;text-decoration:none">Upgrade to Pro →</a> for SMS, webhooks, Google Calendar & Analytics tracking.</p>
        </div>
    </div>
    <script>
    jQuery(document).on('click','#limoluxury-banner .notice-dismiss',function(){
        jQuery.post(ajaxurl,{action:'lcb_dismiss_banner'});
    });
    </script>
    <?php
}
add_action('wp_ajax_lcb_dismiss_banner', function () {
    update_option('limoluxury_banner_dismissed', true);
    wp_die();
});

function lcb_admin_init() {
    add_action('wp_ajax_lcb_free_activate_license', 'lcb_ajax_activate_license');
    add_action('wp_ajax_lcb_free_deactivate_license', 'lcb_ajax_deactivate_license');
}

function lcb_ajax_activate_license() {
    check_ajax_referer(LCB_Settings::AJAX_NONCE_ACTION, 'nonce');
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => 'Unauthorized']);
    }

    $key = sanitize_text_field($_POST['key'] ?? '');
    $result = LCB_Free_Licensing::activate($key);
    if ($result['success']) {
        wp_send_json_success($result);
    }
    wp_send_json_error($result);
}

function lcb_ajax_deactivate_license() {
    check_ajax_referer(LCB_Settings::AJAX_NONCE_ACTION, 'nonce');
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => 'Unauthorized']);
    }

    $result = LCB_Free_Licensing::deactivate();
    wp_send_json_success($result);
}
