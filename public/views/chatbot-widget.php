<?php
// Load config from DB for server-side rendering
$qq_cfg = class_exists('QQ_Settings') ? QQ_Settings::get_config() : [];
$qq_rating = !empty($qq_cfg['googleRating']) ? $qq_cfg['googleRating'] : '5.0';
$qq_reviews = !empty($qq_cfg['googleReviewCount']) ? $qq_cfg['googleReviewCount'] : '229';
$qq_company = !empty($qq_cfg['company']) ? strtoupper($qq_cfg['company']) : 'LIMO LUXURY';
$qq_fab = !empty($qq_cfg['fabLabel']) ? $qq_cfg['fabLabel'] : 'Online Quote';
$qq_logo_url = !empty($qq_cfg['brandLogoUrl']) ? esc_url($qq_cfg['brandLogoUrl']) : '';
$qq_logo_w = !empty($qq_cfg['brandLogoWidth']) ? intval($qq_cfg['brandLogoWidth']) : 120;
$qq_logo_h = !empty($qq_cfg['brandLogoHeight']) ? intval($qq_cfg['brandLogoHeight']) : 34;

// Build dynamic stars
$r = floatval($qq_rating);
$stars = '';
for ($i = 1; $i <= 5; $i++) {
    if ($r >= $i) $stars .= '★';
    elseif ($r >= $i - 0.5) $stars .= '★';
    else $stars .= '☆';
}
?>
<!-- Quick Quote Chatbot Widget — limoChatbot -->

<!-- Floating Action Button with label -->
<button id="qq-fab" class="qq-fab" aria-label="Get an online quote" title="Get a free quote" role="button">
    <img class="qq-fab-avatar" src="<?php echo esc_url(LCB_PLUGIN_URL . 'assets/images/amy-avatar.png'); ?>" alt="Amy" />
    <span class="qq-fab-label" data-qq-text="fabLabel"><?php echo esc_html($qq_fab); ?></span>
</button>

<!-- Chat Widget Panel -->
<div id="qq-widget" class="qq-widget is-hidden" role="dialog" aria-label="Booking assistant" aria-modal="true">

    <!-- Header (trust bar removed per client request) -->
    <div class="qq-header" role="banner">
        <div class="qq-header-top">
            <div class="qq-brand">
                <div class="qq-brand-icon<?php echo $qq_logo_url ? ' has-logo' : ''; ?>" aria-hidden="true">
                    <?php if ($qq_logo_url): ?>
                    <img class="qq-brand-logo" src="<?php echo $qq_logo_url; ?>" alt="<?php echo esc_attr($qq_company); ?> logo" width="<?php echo esc_attr($qq_logo_w); ?>" height="<?php echo esc_attr($qq_logo_h); ?>" />
                    <?php else: ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-2-2.2-3.3C12.9 5.5 12 5 11 5H6c-1 0-1.8.5-2.3 1.2L1 10"/>
                        <path d="M7 17l1-1h8l1 1"/>
                        <circle cx="7" cy="17" r="2"/>
                        <circle cx="17" cy="17" r="2"/>
                    </svg>
                    <?php endif; ?>
                </div>
                <span class="qq-brand-name"><?php echo esc_html($qq_company); ?></span>
            </div>
            <div class="qq-header-actions">
                <button id="qq-reset" class="qq-reset-btn" aria-label="Restart conversation" title="Start over">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="23 4 23 10 17 10"/>
                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                    </svg>
                </button>
                <button id="qq-close" class="qq-close-btn" aria-label="Close booking assistant" title="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Chat Body -->
    <div id="qq-body" class="qq-body" role="log" aria-live="polite" aria-label="Conversation"></div>

    <!-- Google Review Badge (inside body via JS for scroll, outside for initial render) -->
    <div class="qq-google-badge" id="qq-google-badge">
        <div class="qq-gbadge-rating" data-qq-text="googleRating"><?php echo esc_html($qq_rating); ?></div>
        <div class="qq-gbadge-info">
            <div class="qq-gbadge-stars"><?php echo $stars; ?></div>
            <div class="qq-gbadge-text">Based on <span data-qq-text="googleReviewCount"><?php echo esc_html($qq_reviews); ?></span> reviews</div>
        </div>
        <div class="qq-gbadge-logo" aria-label="Google">
            <svg viewBox="0 0 24 24" width="20" height="20"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
        </div>
    </div>

    <div class="qq-footer" role="contentinfo">
        <p class="qq-footer-text">Powered by limoChatbot</p>
    </div>

</div>

<?php
// Inject dynamic appearance CSS from admin settings
$accent = !empty($qq_cfg['colorAccent']) ? $qq_cfg['colorAccent'] : '#c8a94e';
$bg = !empty($qq_cfg['colorBg']) ? $qq_cfg['colorBg'] : '#ffffff';
$bgCard = !empty($qq_cfg['colorBgCard']) ? $qq_cfg['colorBgCard'] : '#f9f6f1';
$textColor = !empty($qq_cfg['colorText']) ? $qq_cfg['colorText'] : '#2c2a25';
$textSec = !empty($qq_cfg['colorTextSecondary']) ? $qq_cfg['colorTextSecondary'] : '#7a7568';
$bubbleBot = !empty($qq_cfg['colorBubbleBot']) ? $qq_cfg['colorBubbleBot'] : '#f5f2ec';
$bubbleUser = !empty($qq_cfg['colorBubbleUser']) ? $qq_cfg['colorBubbleUser'] : '#2c2a25';
$btnColor = !empty($qq_cfg['colorButton']) ? $qq_cfg['colorButton'] : '#c8a94e';
$fontFamily = !empty($qq_cfg['fontFamily']) ? $qq_cfg['fontFamily'] : 'Outfit';
$fontSize = !empty($qq_cfg['fontSizeBase']) ? intval($qq_cfg['fontSizeBase']) : 13;
$fontTitle = !empty($qq_cfg['fontSizeTitle']) ? intval($qq_cfg['fontSizeTitle']) : 14;
?>
<style id="qq-dynamic-styles">
.qq-widget, .qq-fab {
    --qq-accent: <?php echo esc_attr($accent); ?>;
    --qq-gold: <?php echo esc_attr($accent); ?>;
    --qq-gold-soft: <?php echo esc_attr($accent); ?>1a;
    --qq-bg-panel: <?php echo esc_attr($bg); ?>;
    --qq-bg-card: <?php echo esc_attr($bgCard); ?>;
    --qq-text-primary: <?php echo esc_attr($textColor); ?>;
    --qq-text-secondary: <?php echo esc_attr($textSec); ?>;
    --qq-bubble-bot-bg: <?php echo esc_attr($bubbleBot); ?>;
    --qq-bubble-user-bg: <?php echo esc_attr($bubbleUser); ?>;
    --qq-font: '<?php echo esc_attr($fontFamily); ?>', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}
.qq-widget .qq-bubble-text { font-size: <?php echo $fontSize; ?>px; }
.qq-widget .qq-brand-name { font-size: <?php echo $fontTitle; ?>px; }
.qq-widget .qq-vehicle-select-btn {
    background: linear-gradient(135deg, <?php echo esc_attr($btnColor); ?>, <?php echo esc_attr($btnColor); ?>cc);
}
</style>
