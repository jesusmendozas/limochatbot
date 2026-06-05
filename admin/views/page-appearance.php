<?php if (!defined('ABSPATH')) exit; ?>
<style>
/* ═══════════════════════════════════════════════════════════════
   Appearance Page — 3-Column Studio Layout
   ═══════════════════════════════════════════════════════════════ */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

.qq-app-wrap {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    margin: -10px -20px 0; min-height: calc(100vh - 32px);
    background: #f0f2f5; display: flex; flex-direction: column;
    -webkit-font-smoothing: antialiased;
}

/* — Top Bar — */
.qq-app-topbar {
    background: #fff; border-bottom: 1px solid #e0e3e8;
    padding: 12px 28px; display: flex; align-items: center; justify-content: space-between;
    box-shadow: 0 1px 3px rgba(0,0,0,.03);
}
.qq-app-topbar h1 {
    font-size: 16px; font-weight: 800; color: #1a1d27;
    margin: 0; display: flex; align-items: center; gap: 10px;
    letter-spacing: -.025em;
}
.qq-app-topbar h1 .qq-app-icon {
    width: 28px; height: 28px; border-radius: 8px;
    background: linear-gradient(135deg, #c8a94e, #a8893a);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 14px; font-weight: 800;
}
.qq-app-topbar-badge {
    font-size: 9px; font-weight: 700; padding: 3px 10px;
    border-radius: 12px; background: rgba(200,169,78,.08);
    color: #c8a94e; border: 1px solid rgba(200,169,78,.15);
    text-transform: uppercase; letter-spacing: .5px;
}
.qq-app-save {
    padding: 9px 26px; font-size: 12px; font-weight: 700;
    background: linear-gradient(135deg, #c8a94e, #a8893a);
    color: #fff; border: none; border-radius: 8px; cursor: pointer;
    letter-spacing: .4px; text-transform: uppercase;
    transition: all .2s cubic-bezier(.4,0,.2,1);
    box-shadow: 0 2px 8px rgba(200,169,78,.25);
}
.qq-app-save:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(200,169,78,.35);
}

/* — 3-Column Layout — */
.qq-app-main { flex: 1; display: flex; overflow: hidden; }

/* — Side Panels — */
.qq-app-left, .qq-app-right {
    width: 280px; flex-shrink: 0; background: #fff;
    overflow-y: auto; padding: 20px;
}
.qq-app-left { border-right: 1px solid #e0e3e8; }
.qq-app-right { border-left: 1px solid #e0e3e8; }
.qq-app-left::-webkit-scrollbar, .qq-app-right::-webkit-scrollbar { width: 3px; }
.qq-app-left::-webkit-scrollbar-thumb, .qq-app-right::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

/* — Center Preview — */
.qq-app-center {
    flex: 1; display: flex; align-items: center; justify-content: center;
    padding: 20px; position: relative; overflow: hidden;
    background: linear-gradient(150deg, #e8eaef 0%, #dde0e6 50%, #e2e5eb 100%);
}
.qq-app-center::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(circle at 35% 30%, rgba(200,169,78,.04) 0%, transparent 55%);
    pointer-events: none;
}
/* Checkerboard pattern hint */
.qq-app-center::after {
    content: ''; position: absolute; bottom: 16px; left: 50%; transform: translateX(-50%);
    font-size: 11px; color: rgba(0,0,0,.15); letter-spacing: .5px;
}

/* Preview wrapper */
.qq-pv {
    position: relative;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    width: 100%; height: 100%;
    overflow: hidden;
}

/* Preview widget overrides */
#qq-app-preview-container .qq-widget {
    position: relative !important; bottom: auto !important; right: auto !important;
    left: auto !important; top: auto !important;
    display: flex !important; opacity: 1 !important;
    pointer-events: auto !important; border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0,0,0,.12), 0 0 0 1px rgba(200,169,78,.06);
    flex-shrink: 0;
}
#qq-app-preview-container .qq-widget.is-hidden {
    display: flex !important; opacity: 1 !important; transform: none !important; visibility: visible !important;
}
#qq-app-preview-container .qq-fab {
    position: relative !important; bottom: auto !important; right: auto !important;
    left: auto !important; top: auto !important;
    margin: 16px auto 0 !important; display: flex !important;
    animation: none !important;
}
/* Keep FAB always expanded in preview (even when chat is open) */
#qq-app-preview-container .qq-fab.is-open {
    width: auto !important;
    padding: 0 20px 0 16px !important;
    border-radius: 25px !important;
}
#qq-app-preview-container .qq-fab.is-open .qq-fab-label {
    display: inline !important;
}
#qq-app-preview-container .qq-fab.is-open svg {
    transform: none !important;
}
#qq-app-preview-container .qq-body { min-height: 300px; }

/* — Section Titles — */
.qq-sec { margin-bottom: 20px; }
.qq-sec-title {
    font-size: 10px; font-weight: 800; color: #c8a94e;
    text-transform: uppercase; letter-spacing: 1px;
    margin-bottom: 12px; padding-bottom: 8px;
    border-bottom: 1px solid #f0f2f5;
    display: flex; align-items: center; gap: 6px;
}
.qq-sec-title svg { width: 14px; height: 14px; color: #c8a94e; }

/* — Dividers — */
.qq-sep { height: 1px; background: #f0f2f5; margin: 16px 0; }

/* — Form Controls — */
.qq-fc { margin-bottom: 12px; }
.qq-fc-label {
    font-size: 11px; font-weight: 600; color: #5f6578;
    margin-bottom: 5px; letter-spacing: .02em;
}
.qq-fc-row { display: flex; align-items: center; gap: 8px; }

/* Color Picker */
.qq-fc-color {
    width: 34px; height: 34px; border: 2px solid #e5e7eb;
    border-radius: 8px; cursor: pointer; padding: 2px;
    flex-shrink: 0; transition: all .2s;
}
.qq-fc-color:hover { border-color: #c8a94e; box-shadow: 0 0 0 3px rgba(200,169,78,.1); }

/* Hex Input */
.qq-fc-hex {
    flex: 1; padding: 7px 10px; border: 1px solid #e5e7eb;
    border-radius: 6px; font-size: 12px; font-family: 'SF Mono', 'Fira Code', monospace;
    color: #1a1d27; outline: none; text-transform: uppercase;
    transition: border-color .2s, box-shadow .2s;
}
.qq-fc-hex:focus { border-color: #c8a94e; box-shadow: 0 0 0 3px rgba(200,169,78,.08); }

/* Number Input */
.qq-fc-num {
    width: 100%; padding: 7px 10px; border: 1px solid #e5e7eb;
    border-radius: 6px; font-size: 13px; font-family: 'Inter', sans-serif;
    color: #1a1d27; outline: none;
    transition: border-color .2s, box-shadow .2s;
}
.qq-fc-num:focus { border-color: #c8a94e; box-shadow: 0 0 0 3px rgba(200,169,78,.08); }
.qq-fc-unit { font-size: 10px; color: #9ca0b0; font-weight: 600; flex-shrink: 0; }

/* Dimensions Grid */
.qq-dims { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

/* — Toast — */
.qq-toast {
    position: fixed; bottom: 24px; right: 24px;
    padding: 14px 24px; border-radius: 8px;
    font-size: 13px; font-weight: 600; font-family: 'Inter', sans-serif;
    color: #fff; background: linear-gradient(135deg, #10b981, #059669);
    box-shadow: 0 8px 24px rgba(16,185,129,.3);
    transform: translateY(80px); opacity: 0;
    transition: all .35s cubic-bezier(.4,0,.2,1);
    z-index: 99999; display: flex; align-items: center; gap: 8px;
}
.qq-toast::before { content: '✓'; font-weight: 800; font-size: 15px; }
.qq-toast.show { transform: translateY(0); opacity: 1; }

/* — Responsive — */
@media (max-width: 1100px) {
    .qq-app-main { flex-direction: column; }
    .qq-app-left, .qq-app-right {
        width: 100%; max-height: none; border: none;
        border-bottom: 1px solid #e0e3e8;
    }
    .qq-app-main { overflow: auto; }
    .qq-app-center { min-height: 500px; }
}
</style>

<div class="qq-app-wrap">
    <!-- Top Bar -->
    <div class="qq-app-topbar">
        <h1>
            <span class="qq-app-icon">◆</span>
            Widget Appearance
            <span class="qq-app-topbar-badge">Design Studio</span>
        </h1>
        <button class="qq-app-save" onclick="qqSave()">Save Changes</button>
    </div>

    <div class="qq-app-main">

        <!-- ═══ LEFT PANEL: Colors ═══ -->
        <div class="qq-app-left">

            <!-- Theme Colors -->
            <div class="qq-sec">
                <div class="qq-sec-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="6.5" cy="13.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                    Brand Colors
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Accent / Gold</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorAccent" data-hex="h-accent"><input type="text" class="qq-fc-hex" id="h-accent" maxlength="7"></div>
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Button Color</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorButton" data-hex="h-button"><input type="text" class="qq-fc-hex" id="h-button" maxlength="7"></div>
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Bubble Background</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorFab" data-hex="h-fab"><input type="text" class="qq-fc-hex" id="h-fab" maxlength="7"></div>
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Bubble Text</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorFabText" data-hex="h-fabt"><input type="text" class="qq-fc-hex" id="h-fabt" maxlength="7"></div>
                </div>
            </div>

            <div class="qq-sep"></div>

            <!-- Backgrounds -->
            <div class="qq-sec">
                <div class="qq-sec-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg>
                    Backgrounds
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Panel Background</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorBg" data-hex="h-bg"><input type="text" class="qq-fc-hex" id="h-bg" maxlength="7"></div>
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Card Background</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorBgCard" data-hex="h-bgc"><input type="text" class="qq-fc-hex" id="h-bgc" maxlength="7"></div>
                </div>
            </div>

            <div class="qq-sep"></div>

            <!-- Text Colors -->
            <div class="qq-sec">
                <div class="qq-sec-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7V4h16v3"/><path d="M12 4v16"/></svg>
                    Text Colors
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Primary Text</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorText" data-hex="h-txt"><input type="text" class="qq-fc-hex" id="h-txt" maxlength="7"></div>
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Secondary Text</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorTextSecondary" data-hex="h-txs"><input type="text" class="qq-fc-hex" id="h-txs" maxlength="7"></div>
                </div>
            </div>
        </div>

        <!-- ═══ CENTER: Live Preview ═══ -->
        <div class="qq-app-center">
            <div class="qq-pv" id="qq-app-preview-container">
                <?php include LCB_PLUGIN_DIR . 'public/views/chatbot-widget.php'; ?>
            </div>
        </div>

        <!-- ═══ RIGHT PANEL: Bubbles + Dimensions + Timing ═══ -->
        <div class="qq-app-right">

            <!-- Bubble Colors -->
            <div class="qq-sec">
                <div class="qq-sec-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Chat Bubbles
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">Bot Bubble</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorBubbleBot" data-hex="h-bb"><input type="text" class="qq-fc-hex" id="h-bb" maxlength="7"></div>
                </div>
                <div class="qq-fc">
                    <div class="qq-fc-label">User Bubble</div>
                    <div class="qq-fc-row"><input type="color" class="qq-fc-color" data-cfg="colorBubbleUser" data-hex="h-bu"><input type="text" class="qq-fc-hex" id="h-bu" maxlength="7"></div>
                </div>
            </div>

            <div class="qq-sep"></div>

            <!-- Dimensions -->
            <div class="qq-sec">
                <div class="qq-sec-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/></svg>
                    Widget Dimensions
                </div>
                <div class="qq-dims">
                    <div class="qq-fc">
                        <div class="qq-fc-label">Width</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="wWidth"><span class="qq-fc-unit">px</span></div>
                    </div>
                    <div class="qq-fc">
                        <div class="qq-fc-label">Height</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="wHeight"><span class="qq-fc-unit">px</span></div>
                    </div>
                    <div class="qq-fc">
                        <div class="qq-fc-label">Border Radius</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="wRadius"><span class="qq-fc-unit">px</span></div>
                    </div>
                </div>
            </div>

            <div class="qq-sep"></div>

            <!-- Font Sizes -->
            <div class="qq-sec">
                <div class="qq-sec-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7V4h16v3"/><path d="M12 4v16"/><path d="M9 20h6"/></svg>
                    Typography
                </div>
                <div class="qq-dims">
                    <div class="qq-fc">
                        <div class="qq-fc-label">Body Size</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="fontSizeBase" min="10" max="20"><span class="qq-fc-unit">px</span></div>
                    </div>
                    <div class="qq-fc">
                        <div class="qq-fc-label">Title Size</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="fontSizeTitle" min="12" max="24"><span class="qq-fc-unit">px</span></div>
                    </div>
                </div>
            </div>

            <div class="qq-sep"></div>

            <!-- Timing -->
            <div class="qq-sec">
                <div class="qq-sec-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Animation Timing
                </div>
                <div class="qq-dims">
                    <div class="qq-fc">
                        <div class="qq-fc-label">Typing Speed</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="wTyping"><span class="qq-fc-unit">ms</span></div>
                    </div>
                    <div class="qq-fc">
                        <div class="qq-fc-label">Pause Duration</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="wPause"><span class="qq-fc-unit">ms</span></div>
                    </div>
                </div>
            </div>

            <div class="qq-sep"></div>

            <!-- Auto-Open -->
            <div class="qq-sec">
                <div class="qq-sec-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Auto-Open Behavior
                </div>
                
                <div class="qq-fc">
                    <div class="qq-fc-label">Enable Auto-Open</div>
                    <div class="qq-fc-row">
                        <select class="qq-fc-num" data-cfg="autoOpenEnabled" style="padding-right:30px">
                            <option value="0">No (Disabled)</option>
                            <option value="1">Yes (Enabled)</option>
                        </select>
                    </div>
                </div>
                
                <div class="qq-dims">
                    <div class="qq-fc">
                        <div class="qq-fc-label">Delay</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="autoOpenSeconds" min="1"><span class="qq-fc-unit">sec</span></div>
                    </div>
                    <div class="qq-fc">
                        <div class="qq-fc-label">Max Opens (0=unlimited)</div>
                        <div class="qq-fc-row"><input type="number" class="qq-fc-num" data-cfg="autoOpenMax" min="0"><span class="qq-fc-unit">times</span></div>
                    </div>
                </div>

                <div class="qq-fc">
                    <div class="qq-fc-label">Where to Auto-Open</div>
                    <div class="qq-fc-row">
                        <select class="qq-fc-num" data-cfg="autoOpenPages" style="padding-right:30px">
                            <option value="all">All Pages</option>
                            <option value="front">Front Page Only</option>
                        </select>
                    </div>
                </div>
                
                <div class="qq-fc">
                    <div class="qq-fc-label">Stop after user closes it?</div>
                    <div class="qq-fc-row">
                        <select class="qq-fc-num" data-cfg="autoOpenStopOnClose" style="padding-right:30px">
                            <option value="1">Yes (Never open again)</option>
                            <option value="0">No (Keep opening)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="qq-toast" id="qq-toast">Settings saved successfully</div>

<script>
// Sync color pickers ↔ hex inputs
document.querySelectorAll('.qq-fc-color[data-hex]').forEach(function(picker){
    var hex = document.getElementById(picker.dataset.hex);
    if (!hex) return;
    hex.value = picker.value;
    picker.addEventListener('input', function(){ hex.value = picker.value; });
    hex.addEventListener('input', function(){
        if (/^#[0-9a-fA-F]{6}$/.test(hex.value)){
            picker.value = hex.value;
            picker.dispatchEvent(new Event('input', {bubbles: true}));
        }
    });
});
// Auto-open + scale preview — use 'load' to ensure all footer scripts (chatbot.js) have executed
window.addEventListener('load', function(){
    var w = document.querySelector('#qq-app-preview-container .qq-widget');
    if (w) { w.classList.remove('is-hidden'); w.classList.add('is-visible'); }

    // Click FAB to open chatbot (chatbot.js init() has already run by now)
    setTimeout(function(){
        var fab = document.getElementById('qq-fab');
        if (fab) fab.click();
    }, 300);

    function scalePreview(){
        var center = document.querySelector('.qq-app-center');
        var widget = document.querySelector('#qq-app-preview-container .qq-widget');
        if (!center || !widget) return;
        var cw = center.clientWidth - 40, ch = center.clientHeight - 40;
        var ww = widget.scrollWidth || 520, wh = widget.scrollHeight || 760;
        var scale = Math.min(cw / ww, ch / wh, 0.85);
        widget.style.transform = 'scale(' + scale + ')';
        widget.style.transformOrigin = 'center center';
    }
    setTimeout(scalePreview, 1200);
    window.addEventListener('resize', scalePreview);
    setTimeout(function(){ if (typeof syncPreviewStyles === 'function') syncPreviewStyles(); }, 500);
});
</script>
