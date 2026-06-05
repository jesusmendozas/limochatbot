<?php
if (!defined('ABSPATH')) exit;

class LCB_Free_Updater {
    
    private $plugin_file;
    private $plugin_slug;

    public function __construct($plugin_file) {
        $this->plugin_file = $plugin_file;
        $this->plugin_slug = plugin_basename($plugin_file);
        
        // Hook into the WordPress update cycle
        add_filter('pre_set_site_transient_update_plugins', [$this, 'check_for_update']);
        add_filter('plugins_api', [$this, 'plugin_info'], 20, 3);

        // Allow loopback requests for updates in local environments
        add_filter('http_request_host_is_external', function($is_external, $host) {
            if ($host === 'localhost' || $host === '127.0.0.1') {
                return true;
            }
            return $is_external;
        }, 10, 2);

        // Bypass HTTP downloads in local environments by using local file copy
        add_filter('upgrader_pre_download', [$this, 'bypass_local_download'], 10, 3);

        // Manage MU-Plugin helper to prevent file locks during updates on Windows
        if (is_admin()) {
            add_action('admin_init', [$this, 'manage_temp_mu_plugin']);
        }
    }

    /**
     * Dynamically creates or deletes the temporary MU-plugin helper to avoid Windows file locks.
     */
    public function manage_temp_mu_plugin($transient = null) {
        if ($transient === null) {
            $transient = get_site_transient('update_plugins');
        }
        $mu_dir = defined('WPMU_PLUGIN_DIR') ? WPMU_PLUGIN_DIR : WP_CONTENT_DIR . '/mu-plugins';
        $mu_file = $mu_dir . '/limochatbot-free-temp-updater.php';

        if (!empty($transient->response[$this->plugin_slug])) {
            // Update available! Create mu-plugins directory if needed
            if (!is_dir($mu_dir)) {
                @mkdir($mu_dir, 0755);
            }

            // Write helper plugin code with detailed logging to track execution
            $code = '<?php' . "\n" .
                    '/*' . "\n" .
                    'Plugin Name: Limochatbot Free Temp Updater Helper' . "\n" .
                    'Description: Temporary helper to prevent Windows file locks during Limochatbot Free updates.' . "\n" .
                    'Version: 1.1' . "\n" .
                    'Author: limopress.com' . "\n" .
                    '*/' . "\n\n" .
                    'if (!defined(\'ABSPATH\')) exit;' . "\n\n" .
                    'error_log(\'[MU-Plugin Free] Loaded helper plugin. REQUEST_URI: \' . ($_SERVER[\'REQUEST_URI\'] ?? \'\'));' . "\n\n" .
                    'function limochatbot_free_is_upgrading_this() {' . "\n" .
                    '    // 1. AJAX update' . "\n" .
                    '    if (defined(\'DOING_AJAX\') && DOING_AJAX && isset($_REQUEST[\'action\']) && $_REQUEST[\'action\'] === \'update-plugin\') {' . "\n" .
                    '        if (isset($_REQUEST[\'plugin\']) && $_REQUEST[\'plugin\'] === \'limochatbot/quick-quote.php\') {' . "\n" .
                    '            return true;' . "\n" .
                    '        }' . "\n" .
                    '        if (isset($_REQUEST[\'slug\']) && $_REQUEST[\'slug\'] === \'limochatbot\') {' . "\n" .
                    '            return true;' . "\n" .
                    '        }' . "\n" .
                    '    }' . "\n" .
                    '    // 2. Non-AJAX single plugin upgrade' . "\n" .
                    '    if (isset($_REQUEST[\'action\']) && $_REQUEST[\'action\'] === \'upgrade-plugin\') {' . "\n" .
                    '        if (isset($_REQUEST[\'plugin\']) && $_REQUEST[\'plugin\'] === \'limochatbot/quick-quote.php\') {' . "\n" .
                    '            return true;' . "\n" .
                    '        }' . "\n" .
                    '    }' . "\n" .
                    '    // 3. Bulk or selected update via update.php' . "\n" .
                    '    if (isset($_REQUEST[\'action\']) && $_REQUEST[\'action\'] === \'update-selected\') {' . "\n" .
                    '        if (isset($_REQUEST[\'plugins\']) && is_array($_REQUEST[\'plugins\']) && in_array(\'limochatbot/quick-quote.php\', $_REQUEST[\'plugins\'])) {' . "\n" .
                    '            return true;' . "\n" .
                    '        }' . "\n" .
                    '    }' . "\n" .
                    '    // 4. Fallback slug check' . "\n" .
                    '    if (isset($_REQUEST[\'slug\']) && $_REQUEST[\'slug\'] === \'limochatbot\') {' . "\n" .
                    '        return true;' . "\n" .
                    '    }' . "\n" .
                    '    // 5. Check if URL/URI contains upgrading limochatbot' . "\n" .
                    '    if (isset($_SERVER[\'REQUEST_URI\']) && (' . "\n" .
                    '        strpos($_SERVER[\'REQUEST_URI\'], \'plugin=limochatbot\') !== false ||' . "\n" .
                    '        strpos($_SERVER[\'REQUEST_URI\'], \'slug=limochatbot\') !== false' . "\n" .
                    '    )) {' . "\n" .
                    '        return true;' . "\n" .
                    '    }' . "\n" .
                    '    return false;' . "\n" .
                    '}' . "\n\n" .
                    '$is_upgrading = limochatbot_free_is_upgrading_this();' . "\n" .
                    'error_log(\'[MU-Plugin Free] Is upgrading Limochatbot Free? \' . ($is_upgrading ? \'Yes\' : \'No\'));' . "\n\n" .
                    'if ($is_upgrading) {' . "\n" .
                    '    error_log(\'[MU-Plugin Free] Actively filtering option_active_plugins to exclude Limochatbot Free!\');' . "\n" .
                    '    add_filter(\'option_active_plugins\', function($plugins) {' . "\n" .
                    '        if (is_array($plugins)) {' . "\n" .
                    '            $key = array_search(\'limochatbot/quick-quote.php\', $plugins);' . "\n" .
                    '            if ($key !== false) {' . "\n" .
                    '                unset($plugins[$key]);' . "\n" .
                    '                $plugins = array_values($plugins);' . "\n" .
                    '            }' . "\n" .
                    '        }' . "\n" .
                    '        return $plugins;' . "\n" .
                    '    });' . "\n\n" .
                    '    add_filter(\'site_option_active_sitewide_plugins\', function($plugins) {' . "\n" .
                    '        if (is_array($plugins)) {' . "\n" .
                    '            unset($plugins[\'limochatbot/quick-quote.php\']);' . "\n" .
                    '        }' . "\n" .
                    '        return $plugins;' . "\n" .
                    '    });' . "\n\n" .
                    '    add_filter(\'upgrader_pre_download\', function($reply, $package, $upgrader) {' . "\n" .
                    '        error_log(\'[MU-Plugin Free] upgrader_pre_download filter running. Package: \' . $package);' . "\n" .
                    '        if (strpos($package, \'fslm_v2_api_request=download_package\') !== false) {' . "\n" .
                    '            $parsed_url = parse_url($package);' . "\n" .
                    '            if (!empty($parsed_url[\'query\'])) {' . "\n" .
                    '                parse_str($parsed_url[\'query\'], $query_args);' . "\n" .
                    '                $license_key = $query_args[\'license_key\'] ?? \'\';' . "\n" .
                    '                if (!empty($license_key) && function_exists(\'fslm_get_downloadable_context_by_license_key\')) {' . "\n" .
                    '                    $context = fslm_get_downloadable_context_by_license_key($license_key);' . "\n" .
                    '                    if ($context[\'status\'] === \'ok\' && !empty($context[\'downloadable\'][\'file_path\'])) {' . "\n" .
                    '                        $file_path = $context[\'downloadable\'][\'file_path\'];' . "\n" .
                    '                        if (file_exists($file_path)) {' . "\n" .
                    '                            $temp_dir = get_temp_dir();' . "\n" .
                    '                            $temp_file = $temp_dir . \'limochatbot-free-update-\' . wp_generate_password(8, false) . \'.zip\';' . "\n" .
                    '                            if (copy($file_path, $temp_file)) {' . "\n" .
                    '                                error_log(\'[MU-Plugin Free] Successfully copied package to: \' . $temp_file);' . "\n" .
                    '                                return $temp_file;' . "\n" .
                    '                            }' . "\n" .
                    '                        }' . "\n" .
                    '                    }' . "\n" .
                    '                }' . "\n" .
                    '            }' . "\n" .
                    '        }' . "\n" .
                    '        return $reply;' . "\n" .
                    '    }, 10, 3);' . "\n\n" .
                    '    // CRITICAL WORKAROUND: Priority 20 upgrader_clear_destination filter' . "\n" .
                    '    add_filter(\'upgrader_clear_destination\', function($removed, $local_destination, $remote_destination, $hook_extra) {' . "\n" .
                    '        error_log(\'[MU-Plugin Free] upgrader_clear_destination filter running.\');' . "\n" .
                    '        $plugin_slug = \'limochatbot/quick-quote.php\';' . "\n" .
                    '        if (empty($hook_extra[\'plugin\']) || $hook_extra[\'plugin\'] !== $plugin_slug) {' . "\n" .
                    '            return $removed;' . "\n" .
                    '        }' . "\n" .
                    '        error_log(\'[MU-Plugin Free] Intercepted upgrade_clear_destination for limochatbot!\');' . "\n" .
                    '        if (function_exists(\'opcache_reset\')) {' . "\n" .
                    '            opcache_reset();' . "\n" .
                    '            error_log(\'[MU-Plugin Free] OPCache reset successfully.\');' . "\n" .
                    '        }' . "\n" .
                    '        $plugin_dir = WP_PLUGIN_DIR . \'/limochatbot\';' . "\n" .
                    '        if (!is_dir($plugin_dir)) {' . "\n" .
                    '            error_log(\'[MU-Plugin Free] Plugin directory does not exist. Returning true.\');' . "\n" .
                    '            return true;' . "\n" .
                    '        }' . "\n" .
                    '        $temp_dir_name = WP_PLUGIN_DIR . \'/~limochatbot-old-\' . wp_generate_password(8, false);' . "\n" .
                    '        error_log(\'[MU-Plugin Free] Attempting directory rename: \' . $plugin_dir . \' -> \' . $temp_dir_name);' . "\n" .
                    '        if (@rename($plugin_dir, $temp_dir_name)) {' . "\n" .
                    '            error_log(\'[MU-Plugin Free] Directory rename succeeded! Creating empty directory.\');' . "\n" .
                    '            @mkdir($plugin_dir, 0755);' . "\n" .
                    '            return true;' . "\n" .
                    '        }' . "\n" .
                    '        error_log(\'[MU-Plugin Free] Directory rename failed. Falling back to individual file renaming workaround...\');' . "\n" .
                    '        try {' . "\n" .
                    '            $iterator = new RecursiveIteratorIterator(' . "\n" .
                    '                new RecursiveDirectoryIterator($plugin_dir, RecursiveDirectoryIterator::SKIP_DOTS),' . "\n" .
                    '                RecursiveIteratorIterator::CHILD_FIRST' . "\n" .
                    '            );' . "\n" .
                    '            foreach ($iterator as $item) {' . "\n" .
                    '                $path = $item->getPathname();' . "\n" .
                    '                if ($item->isFile() && strpos($path, \'.old-locked\') === false) {' . "\n" .
                    '                    $new_path = $path . \'.\' . time() . \'.old-locked\';' . "\n" .
                    '                    if (@rename($path, $new_path)) {' . "\n" .
                    '                        error_log(\'[MU-Plugin Free] Renamed locked file: \' . basename($path) . \' -> \' . basename($new_path));' . "\n" .
                    '                        @unlink($new_path);' . "\n" .
                    '                    } else {' . "\n" .
                    '                        error_log(\'[MU-Plugin Free] FAILED to rename locked file: \' . basename($path));' . "\n" .
                    '                    }' . "\n" .
                    '                }' . "\n" .
                    '            }' . "\n" .
                    '            foreach ($iterator as $item) {' . "\n" .
                    '                $path = $item->getPathname();' . "\n" .
                    '                if ($item->isDir()) {' . "\n" .
                    '                    @rmdir($path);' . "\n" .
                    '                } else if (strpos($path, \'.old-locked\') === false) {' . "\n" .
                    '                    @unlink($path);' . "\n" .
                    '                }' . "\n" .
                    '            }' . "\n" .
                    '        } catch (Exception $e) {' . "\n" .
                    '            error_log(\'[MU-Plugin Free] Exception during file renaming: \' . $e->getMessage());' . "\n" .
                    '        }' . "\n" .
                    '        $dummy_file = $plugin_dir . \'/dummy-\' . time() . \'.old-locked\';' . "\n" .
                    '        @file_put_contents($dummy_file, \'dummy content to force copy_dir\');' . "\n" .
                    '        error_log(\'[MU-Plugin Free] Created dummy file to force copy_dir: \' . basename($dummy_file));' . "\n" .
                    '        error_log(\'[MU-Plugin Free] File-renaming workaround complete. Overriding remove_old_failed and returning true.\');' . "\n" .
                    '        return true;' . "\n" .
                    '    }, 20, 4);' . "\n" .
                    '}' . "\n\n" .
                    'add_action(\'shutdown\', function() {' . "\n" .
                    '    if (limochatbot_free_is_upgrading_this()) {' . "\n" .
                    '        error_log(\'[MU-Plugin Free] Shutdown: deleting self!\');' . "\n" .
                    '        @unlink(__FILE__);' . "\n" .
                    '    }' . "\n" .
                    '});' . "\n";

            @file_put_contents($mu_file, $code);
        }
    }

    public function check_for_update($transient) {
        if (empty($transient->checked)) {
            return $transient;
        }

        // Only check if license is active
        if (LCB_Free_Licensing::get_status() !== 'active') {
            return $transient;
        }

        $server = LCB_Free_Licensing::get_server_url();
        $api_key = LCB_Free_Licensing::get_api_key();
        $product_id = LCB_Free_Licensing::get_product_id();
        $license_key = LCB_Free_Licensing::get_license_key();

        $response = wp_remote_post($server, [
            'body' => [
                'fslm_v2_api_request' => 'extra_data',
                'fslm_api_key'        => $api_key,
                'product_id'          => $product_id
            ],
            'timeout' => 15
        ]);

        if (is_wp_error($response)) {
            return $transient;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (!$data || empty($data['software_version'])) {
            return $transient;
        }

        $current_version = LCB_VERSION;
        $new_version = sanitize_text_field($data['software_version']);

        if (version_compare($current_version, $new_version, '<')) {
            // Build the secure update package download URL
            $download_url = add_query_arg([
                'fslm_v2_api_request' => 'download_package',
                'fslm_api_key'        => $api_key,
                'license_key'         => $license_key
            ], $server);

            $obj = new stdClass();
            $obj->slug        = 'limochatbot';
            $obj->plugin      = $this->plugin_slug;
            $obj->new_version = $new_version;
            $obj->url         = !empty($data['software_url']) ? $data['software_url'] : $server;
            $obj->package     = $download_url;
            $obj->icons       = [
                'default' => LCB_PLUGIN_URL . 'assets/images/icon.png'
            ];

            $transient->response[$this->plugin_slug] = $obj;
            
            // Dynamically write the helper plugin right away
            $this->manage_temp_mu_plugin($transient);
        }

        return $transient;
    }

    public function plugin_info($res, $action, $args) {
        if ($action !== 'plugin_information') {
            return $res;
        }

        if (empty($args->slug) || $args->slug !== 'limochatbot') {
            return $res;
        }

        if (LCB_Free_Licensing::get_status() !== 'active') {
            return $res;
        }

        $server = LCB_Free_Licensing::get_server_url();
        $api_key = LCB_Free_Licensing::get_api_key();
        $product_id = LCB_Free_Licensing::get_product_id();

        $response = wp_remote_post($server, [
            'body' => [
                'fslm_v2_api_request' => 'extra_data',
                'fslm_api_key'        => $api_key,
                'product_id'          => $product_id
            ],
            'timeout' => 15
        ]);

        if (is_wp_error($response)) {
            return $res;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (!$data || empty($data['software_version'])) {
            return $res;
        }

        $res = new stdClass();
        $res->name           = !empty($data['software_name']) ? $data['software_name'] : (defined('LCB_MENU_LABEL_FREE') ? LCB_MENU_LABEL_FREE : 'Limochatbot');
        $res->slug           = 'limochatbot';
        $res->version        = sanitize_text_field($data['software_version']);
        $res->author         = !empty($data['software_author']) ? $data['software_author'] : 'limopress.com';
        $res->homepage       = !empty($data['software_url']) ? $data['software_url'] : (defined('LCB_STORE_URL') ? LCB_STORE_URL : 'https://limochatbot.com');
        $res->download_link  = add_query_arg([
            'fslm_v2_api_request' => 'download_package',
            'fslm_api_key'        => $api_key,
            'license_key'         => LCB_Free_Licensing::get_license_key()
        ], $server);

        $res->sections = [
            'description' => 'An elegant conversational booking chatbot for the limousine industry with real-time dynamic pricing powered by Google Maps API, custom vehicle filtering, and integrated lead management.',
            'changelog'   => '<h4>Version ' . esc_html($data['software_version']) . '</h4><p>Minor bug fixes and stability improvements.</p>'
        ];

        return $res;
    }

    /**
     * Safely bypasses the local deadlocking loopback request by copying the package locally
     */
    public function bypass_local_download($reply, $package, $upgrader) {
        if (strpos($package, 'fslm_v2_api_request=download_package') !== false) {
            $parsed_url = parse_url($package);
            if (!empty($parsed_url['query'])) {
                parse_str($parsed_url['query'], $query_args);
                $license_key = $query_args['license_key'] ?? '';
                
                if (!empty($license_key) && function_exists('fslm_get_downloadable_context_by_license_key')) {
                    $context = fslm_get_downloadable_context_by_license_key($license_key);
                    if ($context['status'] === 'ok' && !empty($context['downloadable']['file_path'])) {
                        $file_path = $context['downloadable']['file_path'];
                        if (file_exists($file_path)) {
                            // Copy to a temporary location with a .zip extension
                            $temp_dir = get_temp_dir();
                            $temp_file = $temp_dir . 'limochatbot-free-update-' . wp_generate_password(8, false) . '.zip';
                            if (copy($file_path, $temp_file)) {
                                return $temp_file;
                            }
                        }
                    }
                }
            }
        }
        return $reply;
    }
}
