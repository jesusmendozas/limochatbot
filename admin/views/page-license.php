<?php if (!defined('ABSPATH')) exit; ?>
<?php include LCB_PLUGIN_DIR . 'admin/views/wp-styles.php'; ?>

<div class="wrap qq-wrap" style="max-width: 800px; margin: 20px auto;">

    <!-- Header -->
    <div class="qq-page-header" style="margin-bottom: 24px;">
        <div>
            <h1>
                <span class="dashicons dashicons-admin-network"></span>
                Quick Quote Chatbot
                <span class="qq-page-header-badge">License</span>
            </h1>
            <div class="qq-page-subtitle">Manage your product activation, unlock premium booking features, and enable automatic updates.</div>
        </div>
    </div>

    <!-- Activation Card -->
    <div class="qq-card" style="padding: 30px; border-radius: 16px; background: #fff;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; border-bottom: 1px solid var(--qq-border-light); padding-bottom: 18px; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="background: rgba(200, 169, 78, 0.1); padding: 10px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#c8a94e" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--qq-text);">License Activation</h3>
                    <div style="font-size: 11px; color: var(--qq-text-secondary); margin-top: 2px;">Enter your key to register your local site and enable background updates.</div>
                </div>
            </div>
            <div id="qq-license-status-badge" class="qq-card-badge" style="font-size: 11px; font-weight: 800; padding: 6px 14px; border-radius: 20px; letter-spacing: 0.5px; border: 1px solid var(--qq-gold-border); background: <?php echo LCB_Free_Licensing::get_status() === 'active' ? 'var(--qq-gold-bg)' : '#f3f4f6'; ?>; color: <?php echo LCB_Free_Licensing::get_status() === 'active' ? 'var(--qq-gold)' : 'var(--qq-text-secondary)'; ?>;">
                <?php echo strtoupper(esc_html(LCB_Free_Licensing::get_status() === 'active' ? 'Active' : 'Inactive')); ?>
            </div>
        </div>

        <div style="margin-bottom: 22px;">
            <label for="qq-license-key-input" style="display: block; font-size: 12px; font-weight: 600; color: var(--qq-text); margin-bottom: 8px;">License Key</label>
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 280px; position: relative;">
                    <input type="text" id="qq-license-key-input" placeholder="Enter your license key (e.g., LIMOCHATXXXX-XXXX-XXXX-FREE)" 
                           style="width: 100%; padding: 12px 16px 12px 42px; border: 1px solid var(--qq-border); border-radius: 10px; font-size: 14px; font-family: monospace; outline: none; transition: border-color var(--qq-transition);" 
                           value="<?php echo esc_attr(LCB_Free_Licensing::get_license_key()); ?>"
                           <?php echo LCB_Free_Licensing::get_status() === 'active' ? 'readonly style="background-color: #f9fafb; color: #6b7280;"' : ''; ?>>
                    <span class="dashicons dashicons-admin-links" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #a1a1aa; font-size: 18px; width: 18px; height: 18px;"></span>
                </div>
                <div>
                    <button type="button" id="qq-btn-lic-activate" onclick="qqToggleLicense()" 
                            style="min-width: 140px; padding: 12px 24px; border-radius: 10px; font-size: 13px; font-weight: 700; font-family: var(--qq-font); cursor: pointer; transition: all var(--qq-transition); border: none; background: linear-gradient(135deg, var(--qq-gold), var(--qq-gold-dark)); color: #fff; box-shadow: 0 2px 8px rgba(200,169,78,.25);">
                        <?php echo LCB_Free_Licensing::get_status() === 'active' ? 'Deactivate Key' : 'Activate Key'; ?>
                    </button>
                </div>
            </div>
        </div>

        <?php if (LCB_Free_Licensing::get_status() === 'active') : ?>
            <div class="qq-lic-expiry-info" style="width: 100%; padding: 14px 16px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; font-size: 13px; color: #166534; display: flex; align-items: center; gap: 8px; box-sizing: border-box;">
                <span class="dashicons dashicons-calendar-alt" style="font-size: 18px; width: 18px; height: 18px; color: #15803d;"></span>
                <span>
                    <?php 
                    $days = LCB_Free_Licensing::get_days_remaining();
                    if ($days === 'lifetime') {
                        echo 'Your active license is <strong>lifetime (never expires)</strong> and is successfully registered.';
                    } elseif ($days <= 0) {
                        echo 'Your active license has <strong>expired</strong>.';
                    } else {
                        echo 'Your active license expires on <strong>' . esc_html(LCB_Free_Licensing::get_expiry_date()) . '</strong>. There are <strong>' . $days . ' days</strong> of support and updates remaining.';
                    }
                    ?>
                </span>
            </div>
        <?php else : ?>
            <div style="padding: 14px 16px; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 10px; font-size: 13px; color: #92400e; display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-info" style="font-size: 18px; width: 18px; height: 18px; color: #d97706;"></span>
                <span>The plugin is currently running in local mode, but requires an active license key to receive background updates and support.</span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Script de Activación / Desactivación -->
    <script>
    function qqToggleLicense() {
        var key = jQuery('#qq-license-key-input').val().trim();
        var btn = jQuery('#qq-btn-lic-activate');
        var badge = jQuery('#qq-license-status-badge');
        var is_active = badge.text().trim() === 'ACTIVE';
        
        if (!is_active && key === '') {
            alert('Please enter your license key.');
            return;
        }
        
        btn.prop('disabled', true).text(is_active ? 'Deactivating...' : 'Activating...');
        
        var action = is_active ? 'lcb_free_deactivate_license' : 'lcb_free_activate_license';
        
        jQuery.post(ajaxurl, {
            action: action,
            nonce: '<?php echo wp_create_nonce(LCB_Settings::AJAX_NONCE_ACTION); ?>',
            key: key
        }, function(res) {
            btn.prop('disabled', false);
            if (res.success) {
                // Show custom toast notification
                var toast = jQuery('#qq-toast-alert');
                toast.text(res.data.message).addClass('show');
                setTimeout(function() { toast.removeClass('show'); }, 3000);
                
                if (is_active) {
                    badge.removeClass('active').addClass('inactive').text('INACTIVE').css({'background': '#f3f4f6', 'color': 'var(--qq-text-secondary)'});
                    btn.text('Activate Key');
                    jQuery('#qq-license-key-input').val('').prop('readonly', false).css({'background-color': '#fff', 'color': 'var(--qq-text)'});
                    jQuery('.qq-lic-expiry-info').remove();
                } else {
                    badge.removeClass('inactive').addClass('active').text('ACTIVE').css({'background': 'var(--qq-gold-bg)', 'color': 'var(--qq-gold)'});
                    btn.text('Deactivate Key');
                    // Reload briefly to show expiration date
                    setTimeout(function() { window.location.reload(); }, 800);
                }
            } else {
                alert('Error: ' + res.data.message);
                btn.text(is_active ? 'Deactivate Key' : 'Activate Key');
            }
        }).fail(function() {
            btn.prop('disabled', false);
            btn.text(is_active ? 'Deactivate Key' : 'Activate Key');
            alert('Connection error with the license server. Please verify your WordPress environment has access.');
        });
    }
    </script>
</div>

<!-- Premium Toast Container -->
<div class="qq-toast" id="qq-toast-alert" style="bottom: 24px; right: 24px;">Success</div>
