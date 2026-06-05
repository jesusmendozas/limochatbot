<?php
if (!defined('ABSPATH')) exit;

class LCB_Free_Licensing {
    
    const OPT_KEY = 'qq_free_license_key';
    const OPT_STATUS = 'qq_free_license_status';
    const OPT_SERVER = 'qq_free_license_server_url';
    const OPT_PRODUCT_ID = 'qq_free_license_product_id';
    const OPT_API_KEY = 'qq_free_license_api_key';
    const OPT_EXPIRY = 'qq_free_license_expiry';

    public static function init() {
        add_action('admin_init', [__CLASS__, 'check_license_cron']);
    }

    public static function refresh_plugin_updates() {
        delete_site_transient('update_plugins');
        if (function_exists('wp_clean_plugins_cache')) {
            wp_clean_plugins_cache();
        }
        if (!function_exists('wp_update_plugins')) {
            require_once ABSPATH . 'wp-admin/includes/update.php';
        }
        if (function_exists('wp_update_plugins')) {
            wp_update_plugins();
        }
    }

    public static function get_server_url() {
        return defined('LCB_LICENSE_SERVER_URL') ? LCB_LICENSE_SERVER_URL : 'https://limochatbot.com/';
    }

    public static function get_license_key() {
        return get_option(self::OPT_KEY, '');
    }

    public static function get_status() {
        return get_option(self::OPT_STATUS, 'inactive');
    }

    public static function get_product_id() {
        $default = defined('LCB_LICENSE_PRODUCT_ID_LIMO_FREE') ? LCB_LICENSE_PRODUCT_ID_LIMO_FREE : '400';
        return get_option(self::OPT_PRODUCT_ID, $default);
    }

    public static function get_api_key() {
        return defined('LCB_LICENSE_API_KEY') ? LCB_LICENSE_API_KEY : '';
    }

    public static function get_expiry_date() {
        return get_option(self::OPT_EXPIRY, '');
    }

    public static function get_days_remaining() {
        $expiry = self::get_expiry_date();
        if (empty($expiry) || $expiry === '0000-00-00' || $expiry === '0000-00-00 00:00:00' || strpos($expiry, 'Doesn') !== false) {
            return 'lifetime';
        }
        $expiry_time = strtotime($expiry);
        if (!$expiry_time) return 0;
        
        $diff = $expiry_time - time();
        if ($diff <= 0) return 0;
        
        return (int) ceil($diff / DAY_IN_SECONDS);
    }

    public static function activate($key) {
        $server = self::get_server_url();
        $api_key = self::get_api_key();
        $device_id = home_url();

        $response = wp_remote_post($server, [
            'body' => [
                'fslm_v2_api_request' => 'activate',
                'fslm_api_key'        => $api_key,
                'license_key'         => $key,
                'device_id'           => $device_id,
            ],
            'timeout' => 15
        ]);

        if (is_wp_error($response)) {
            return ['success' => false, 'message' => $response->get_error_message()];
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (!$data || !isset($data['result'])) {
            if (trim($body) === 'OK') {
                update_option(self::OPT_KEY, $key);
                update_option(self::OPT_STATUS, 'active');
                self::refresh_plugin_updates();
                return ['success' => true, 'message' => 'License activated successfully.'];
            }
            return ['success' => false, 'message' => 'Invalid server response: ' . esc_html(substr($body, 0, 150))];
        }

        if ($data['result'] === 'success') {
            update_option(self::OPT_KEY, $key);
            update_option(self::OPT_STATUS, 'active');

            // Fetch license details to save expiration date & product ID dynamically
            $details_response = wp_remote_post($server, [
                'body' => [
                    'fslm_v2_api_request' => 'details',
                    'fslm_api_key'        => $api_key,
                    'license_key'         => $key,
                ],
                'timeout' => 10
            ]);
            if (!is_wp_error($details_response)) {
                $details_data = json_decode(wp_remote_retrieve_body($details_response), true);
                if (is_array($details_data)) {
                    if (isset($details_data['expiration_date'])) {
                        update_option(self::OPT_EXPIRY, $details_data['expiration_date']);
                    }
                    if (isset($details_data['product_id'])) {
                        update_option(self::OPT_PRODUCT_ID, $details_data['product_id']);
                    }
                }
            }

            self::refresh_plugin_updates();
            return ['success' => true, 'message' => $data['message'] ?? 'License activated successfully.'];
        } else {
            return ['success' => false, 'message' => $data['message'] ?? 'Activation failed.'];
        }
    }

    public static function deactivate() {
        $key = self::get_license_key();
        if (empty($key)) {
            update_option(self::OPT_STATUS, 'inactive');
            update_option(self::OPT_EXPIRY, '');
            return ['success' => true, 'message' => 'License cleared locally.'];
        }

        $server = self::get_server_url();
        $api_key = self::get_api_key();
        $device_id = home_url();

        $response = wp_remote_post($server, [
            'body' => [
                'fslm_v2_api_request' => 'deactivate',
                'fslm_api_key'        => $api_key,
                'license_key'         => $key,
                'device_id'           => $device_id,
            ],
            'timeout' => 15
        ]);

        update_option(self::OPT_KEY, '');
        update_option(self::OPT_STATUS, 'inactive');
        update_option(self::OPT_EXPIRY, '');
        self::refresh_plugin_updates();

        if (is_wp_error($response)) {
            return ['success' => true, 'message' => 'Cleared locally, but server was unreachable.'];
        }

        return ['success' => true, 'message' => 'License deactivated successfully.'];
    }

    public static function verify() {
        $key = self::get_license_key();
        if (empty($key)) {
            update_option(self::OPT_STATUS, 'inactive');
            return false;
        }

        $server = self::get_server_url();
        $api_key = self::get_api_key();
        $device_id = home_url();

        $response = wp_remote_post($server, [
            'body' => [
                'fslm_v2_api_request' => 'verify',
                'fslm_api_key'        => $api_key,
                'license_key'         => $key,
                'device_id'           => $device_id,
            ],
            'timeout' => 10
        ]);

        if (is_wp_error($response)) {
            return true; // Keep active temporarily on network error
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if ($data && isset($data['result']) && $data['result'] === 'success') {
            update_option(self::OPT_STATUS, 'active');
            return true;
        } else {
            update_option(self::OPT_STATUS, 'inactive');
            return false;
        }
    }

    public static function check_license_cron() {
        if (get_transient('qq_free_license_check')) return;
        
        self::verify();
        set_transient('qq_free_license_check', '1', DAY_IN_SECONDS);
    }
}
