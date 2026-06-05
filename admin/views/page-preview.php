<?php if (!defined('ABSPATH')) exit; ?>
<?php include LCB_PLUGIN_DIR . 'admin/views/wp-styles.php'; ?>

<div class="wrap qq-wrap" style="max-width:720px">

    <!-- Page Header -->
    <div class="qq-page-header">
        <div>
            <h1>
                <span class="dashicons dashicons-format-chat"></span>
                Chatbot Preview
                <span class="qq-page-header-badge" style="background:linear-gradient(135deg,#10b981,#059669)">● Live</span>
            </h1>
            <div class="qq-page-subtitle">Interact with the chatbot below to test all flows and configurations.</div>
        </div>
    </div>

    <!-- Preview Container -->
    <div style="display:flex;justify-content:center;padding:28px;background:linear-gradient(145deg,#ebedf2,#e2e5ea);border-radius:16px;border:1px solid var(--qq-border,#e2e5ea);position:relative;overflow:hidden">
        <!-- Decorative dots -->
        <div style="position:absolute;top:12px;left:16px;display:flex;gap:6px">
            <span style="width:10px;height:10px;border-radius:50%;background:#ef4444;opacity:.6"></span>
            <span style="width:10px;height:10px;border-radius:50%;background:#f59e0b;opacity:.6"></span>
            <span style="width:10px;height:10px;border-radius:50%;background:#10b981;opacity:.6"></span>
        </div>

        <div style="width:620px" id="qq-preview-container">
            <style>
                #qq-preview-container .qq-widget {
                    position:relative!important; bottom:auto!important; right:auto!important;
                    display:flex!important; opacity:1!important; transform:none!important;
                    pointer-events:auto!important; width:100%!important; max-height:820px;
                    border-radius:16px;
                    box-shadow:0 16px 48px rgba(0,0,0,.12), 0 0 0 1px rgba(200,169,78,.06);
                }
                #qq-preview-container .qq-widget.is-hidden {
                    display:flex!important; opacity:1!important; transform:none!important;
                }
                #qq-preview-container .qq-fab { display:none!important; }
                #qq-preview-container .qq-body { min-height:500px; }
            </style>
            <?php include LCB_PLUGIN_DIR . 'public/views/chatbot-widget.php'; ?>
        </div>
    </div>

    <div style="text-align:center;margin-top:12px">
        <span style="font-size:12px;color:var(--qq-text-muted,#9ca0b0);display:inline-flex;align-items:center;gap:6px">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 4v6h6"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
            Use the Reset button (top-right) to restart the conversation
        </span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    var w = document.querySelector('#qq-preview-container .qq-widget');
    if (w) { w.classList.remove('is-hidden'); w.classList.add('is-visible'); }
    var fab = document.getElementById('qq-fab');
    if (fab) fab.click();
});
</script>
