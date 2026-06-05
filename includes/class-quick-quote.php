<?php
/**
 * Main plugin class - Quick Quote Chatbot (Frontend)
 */
if (!defined('ABSPATH')) exit;

class LCB_Quick_Quote {

    public function run() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_public_assets']);
        add_action('wp_footer', [$this, 'render_chatbot_widget']);
        add_shortcode('qq_chatbot', [$this, 'chatbot_shortcode']);
        add_shortcode('qq_button', [$this, 'button_shortcode']);
        add_shortcode('qq_thankyou', [$this, 'thankyou_shortcode']);
    }

    public function enqueue_public_assets() {
        $cfg = LCB_Settings::get_config();
        $gmapsKey = !empty($cfg['gmaps']) ? $cfg['gmaps'] : 'AIzaSyArdNu3mN7_HMYEBEaBuP5VCi2j1eObfNo';

        $v = LCB_VERSION . '.' . time(); // force cache bust
        wp_enqueue_style('qq-chatbot-widget', LCB_PLUGIN_URL . 'public/css/chatbot-widget.css', [], $v);

        wp_enqueue_script('google-maps-places', 'https://maps.googleapis.com/maps/api/js?key=' . $gmapsKey . '&libraries=places', [], null, true);
        wp_enqueue_script('qq-chatbot-js', LCB_PLUGIN_URL . 'public/js/chatbot.js', ['google-maps-places'], $v, true);

        // PRO: features removed in basic version

        // Pass ALL config + vehicles + extra questions + services to frontend
        wp_localize_script('qq-chatbot-js', 'qqConfig', [
            'cfg'      => $cfg,
            'vehicles' => LCB_Settings::get_vehicles(),
            'extraQs'  => LCB_Settings::get_extra_qs(),
            'services' => LCB_Settings::get_services(),
            'imgBase'  => LCB_PLUGIN_URL . 'assets/images/demo/',
            'ajaxUrl'  => admin_url('admin-ajax.php'),
            'isFrontPage' => is_front_page(),
        ]);
    }

    public function render_chatbot_widget() {
        include LCB_PLUGIN_DIR . 'public/views/chatbot-widget.php';
    }

    public function chatbot_shortcode($atts) {
        ob_start();
        include LCB_PLUGIN_DIR . 'public/views/chatbot-widget.php';
        return ob_get_clean();
    }

    /**
     * [qq_button] — Renders a CTA button that opens the chatbot on click.
     * Attributes:
     *   text      = "Get a Quote" (button label)
     *   color     = "#2c2a25" (background color)
     *   textcolor = "#ffffff" (text color)
     *   size      = "medium" (small, medium, large)
     */
    public function button_shortcode($atts) {
        $a = shortcode_atts([
            'text'      => 'Get a Quote',
            'color'     => '#2c2a25',
            'textcolor' => '#ffffff',
            'size'      => 'medium',
        ], $atts, 'qq_button');

        $sizes = [
            'small'  => 'padding:8px 20px;font-size:12px;',
            'medium' => 'padding:12px 28px;font-size:14px;',
            'large'  => 'padding:16px 36px;font-size:16px;',
        ];
        $sz = isset($sizes[$a['size']]) ? $sizes[$a['size']] : $sizes['medium'];
        $bg = esc_attr($a['color']);
        $tc = esc_attr($a['textcolor']);
        $txt = esc_html($a['text']);

        return '<button onclick="if(window.qqOpenChat)window.qqOpenChat();" style="'
            . $sz
            . 'background:linear-gradient(135deg,' . $bg . ',' . $bg . 'dd);'
            . 'color:' . $tc . ';'
            . 'border:none;border-radius:8px;cursor:pointer;font-family:Outfit,sans-serif;'
            . 'font-weight:600;letter-spacing:.5px;display:inline-flex;align-items:center;gap:8px;'
            . 'transition:transform .2s,box-shadow .2s;box-shadow:0 4px 14px rgba(0,0,0,.12);'
            . '" onmouseover="this.style.transform=\'translateY(-2px)\';this.style.boxShadow=\'0 6px 20px rgba(0,0,0,.18)\';"'
            . ' onmouseout="this.style.transform=\'none\';this.style.boxShadow=\'0 4px 14px rgba(0,0,0,.12)\'">'
            . '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>'
            . $txt
            . '</button>';
    }

    /**
     * [qq_thankyou] — Premium styled confirmation page
     */
    public function thankyou_shortcode($atts) {
        $cfg = LCB_Settings::get_config();
        $company = esc_html($cfg['company'] ?? 'Limo Luxury');
        $phone = esc_html($cfg['phone'] ?? '(571) 775-1632');
        $phoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
        $email = esc_html($cfg['email'] ?? 'info@limoluxury.com');
        $cfTitle = esc_html($cfg['cfTitle'] ?? 'Quote Request Received');
        $cfLine1 = esc_html($cfg['cfLine1'] ?? 'Check your email (and your spam just in case)');
        $cfLine2 = esc_html($cfg['cfLine2'] ?? 'Click on the link to call us back if you have any questions');
        $homeUrl = esc_url(home_url('/'));

        return '
<style>
@import url("https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap");
.qq-ty-wrap{font-family:"Outfit",sans-serif;max-width:640px;margin:60px auto;padding:0 20px;text-align:center;animation:qqTyFadeIn .8s ease}
@keyframes qqTyFadeIn{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
@keyframes qqTyCheck{0%{transform:scale(0) rotate(-45deg);opacity:0}50%{transform:scale(1.2) rotate(0deg)}100%{transform:scale(1) rotate(0deg);opacity:1}}
@keyframes qqTyPulse{0%,100%{box-shadow:0 0 0 0 rgba(200,169,78,.3)}50%{box-shadow:0 0 0 20px rgba(200,169,78,0)}}
.qq-ty-icon{width:80px;height:80px;margin:0 auto 28px;background:linear-gradient(135deg,#c8a94e,#a8893a);border-radius:50%;display:flex;align-items:center;justify-content:center;animation:qqTyPulse 2s ease infinite}
.qq-ty-icon svg{width:40px;height:40px;stroke:#fff;stroke-width:2.5;fill:none;animation:qqTyCheck .6s ease .3s both}
.qq-ty-title{font-size:28px;font-weight:700;color:#2c2a25;margin-bottom:8px;letter-spacing:-.02em}
.qq-ty-sub{font-size:15px;color:#7a7568;margin-bottom:32px}
.qq-ty-card{background:#faf8f4;border:1px solid rgba(200,169,78,.15);border-radius:16px;padding:32px;margin-bottom:28px;text-align:left}
.qq-ty-step{display:flex;align-items:flex-start;gap:14px;padding:14px 0;border-bottom:1px solid rgba(200,169,78,.08)}
.qq-ty-step:last-child{border-bottom:none}
.qq-ty-step-num{width:28px;height:28px;min-width:28px;background:linear-gradient(135deg,#c8a94e,#a8893a);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700}
.qq-ty-step-text{font-size:14px;color:#4a4740;line-height:1.5}
.qq-ty-actions{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-bottom:24px}
.qq-ty-btn{padding:14px 28px;border-radius:10px;font-family:"Outfit",sans-serif;font-size:14px;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none;display:inline-flex;align-items:center;gap:8px;letter-spacing:.3px}
.qq-ty-btn-primary{background:linear-gradient(135deg,#c8a94e,#a8893a);color:#fff;border:none;box-shadow:0 4px 14px rgba(200,169,78,.3)}
.qq-ty-btn-primary:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(200,169,78,.4)}
.qq-ty-btn-secondary{background:#fff;color:#2c2a25;border:1.5px solid #e2ddd4}
.qq-ty-btn-secondary:hover{border-color:#c8a94e;color:#c8a94e}
.qq-ty-footer{font-size:12px;color:#b0a898}
</style>
<div class="qq-ty-wrap">
    <div class="qq-ty-icon">
        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
    </div>
    <div class="qq-ty-title">' . $cfTitle . '</div>
    <div class="qq-ty-sub">Thank you for choosing <strong>' . $company . '</strong></div>
    <div class="qq-ty-card">
        <div class="qq-ty-step">
            <span class="qq-ty-step-num">1</span>
            <span class="qq-ty-step-text">' . $cfLine1 . '</span>
        </div>
        <div class="qq-ty-step">
            <span class="qq-ty-step-num">2</span>
            <span class="qq-ty-step-text">' . $cfLine2 . '</span>
        </div>
    </div>
    <div class="qq-ty-actions">
        <a href="' . $phoneHref . '" class="qq-ty-btn qq-ty-btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            Call ' . $phone . '
        </a>
        <a href="' . $homeUrl . '" class="qq-ty-btn qq-ty-btn-secondary">Back to Home</a>
    </div>
    <div class="qq-ty-footer">Licensed &amp; Insured &middot; ' . $company . '</div>
</div>';
    }

    public static function activate() { flush_rewrite_rules(); }
    public static function deactivate() { flush_rewrite_rules(); }
}
