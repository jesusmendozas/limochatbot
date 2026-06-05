<?php
/**
 * Admin panel controller for Quick Quote Chatbot
 */
if (!defined('ABSPATH')) exit;

class LCB_Quick_Quote_Admin {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) self::$instance = new self();
        return self::$instance;
    }

    private function __construct() {
        add_action('admin_menu', [$this, 'register_admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
    }

    public function register_admin_menu() {
        add_menu_page('Quick Quote Chatbot', 'QQ Chatbot', 'manage_options', 'qq-chatbot', [$this, 'render_preview'], 'dashicons-format-chat', 30);
        add_submenu_page('qq-chatbot', 'Leads', 'Leads', 'manage_options', 'qq-leads', [$this, 'render_leads']);
        add_submenu_page('qq-chatbot', 'Admin Panel', 'Admin Panel', 'manage_options', 'qq-admin-panel', [$this, 'render_admin_panel']);
        add_submenu_page('qq-chatbot', 'Vehicles', 'Vehicles', 'manage_options', 'qq-vehicles', [$this, 'render_vehicles']);
        add_submenu_page('qq-chatbot', 'Appearance', 'Appearance', 'manage_options', 'qq-appearance', [$this, 'render_appearance']);
        add_submenu_page('qq-chatbot', 'License', 'License', 'manage_options', 'qq-license', [$this, 'render_license']);
    }

    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'qq-') === false && strpos($hook, 'qq_') === false) return;
        wp_enqueue_media();

        $cfg = LCB_Settings::get_config();
        $gmapsKey = !empty($cfg['gmaps']) ? $cfg['gmaps'] : 'AIzaSyArdNu3mN7_HMYEBEaBuP5VCi2j1eObfNo';

        $v = LCB_VERSION . '.' . time(); // force cache bust
        wp_enqueue_style('qq-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap', [], null);
        wp_enqueue_style('qq-chatbot-preview', LCB_PLUGIN_URL . 'public/css/chatbot-widget.css', [], $v);

        wp_enqueue_script('google-maps-places', 'https://maps.googleapis.com/maps/api/js?key=' . $gmapsKey . '&libraries=places', [], null, true);
        wp_enqueue_script('sortablejs', 'https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js', [], '1.15.0', true);
        wp_enqueue_script('qq-chatbot-js', LCB_PLUGIN_URL . 'public/js/chatbot.js', ['google-maps-places'], $v, true);
        wp_enqueue_script('qq-admin-panel', LCB_PLUGIN_URL . 'admin/admin.js', ['qq-chatbot-js', 'sortablejs'], $v, true);

        // Pass all data from wp_options to admin JS
        wp_localize_script('qq-admin-panel', 'qqAdminData', [
            'cfg'      => $cfg,
            'vehicles' => LCB_Settings::get_vehicles(),
            'extraQs'  => LCB_Settings::get_extra_qs(),
            'services' => LCB_Settings::get_services(),
            'imgBase'  => LCB_PLUGIN_URL . 'assets/images/demo/',
            'ajaxUrl'  => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce(LCB_Settings::AJAX_NONCE_ACTION),
        ]);

        // Also pass to chatbot for preview
        wp_localize_script('qq-chatbot-js', 'qqConfig', [
            'cfg'      => $cfg,
            'vehicles' => LCB_Settings::get_vehicles(),
            'extraQs'  => LCB_Settings::get_extra_qs(),
            'services' => LCB_Settings::get_services(),
            'imgBase'  => LCB_PLUGIN_URL . 'assets/images/demo/',
            'ajaxUrl'  => admin_url('admin-ajax.php'),
        ]);
    }

    public function render_preview() { include LCB_PLUGIN_DIR . 'admin/views/page-preview.php'; }
    public function render_leads() { include LCB_PLUGIN_DIR . 'admin/views/page-leads.php'; }
    public function render_admin_panel() { include LCB_PLUGIN_DIR . 'admin/views/page-admin.php'; }
    public function render_vehicles() { include LCB_PLUGIN_DIR . 'admin/views/page-vehicles.php'; }
    public function render_appearance() { include LCB_PLUGIN_DIR . 'admin/views/page-appearance.php'; }
    public function render_license() { include LCB_PLUGIN_DIR . 'admin/views/page-license.php'; }
}
