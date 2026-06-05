<?php if (!defined('ABSPATH')) exit; ?>
<style>
/* ═══════════════════════════════════════════════════════════════
   Quick Quote Admin — Unified Design System v2.0
   Premium dark-gold brand · Inter typography · Polished UI
   ═══════════════════════════════════════════════════════════════ */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

/* — Design Tokens — */
:root {
    --qq-font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --qq-bg: #f4f5f7;
    --qq-bg-subtle: #ebedf2;
    --qq-surface: #ffffff;
    --qq-surface-hover: #fafbfc;
    --qq-border: #e2e5ea;
    --qq-border-light: #eef0f4;
    --qq-border-focus: #c8a94e;
    --qq-text: #1a1d27;
    --qq-text-secondary: #5f6578;
    --qq-text-muted: #9ca0b0;
    --qq-gold: #c8a94e;
    --qq-gold-light: #d4ba6a;
    --qq-gold-dark: #a8893a;
    --qq-gold-bg: rgba(200,169,78,.06);
    --qq-gold-border: rgba(200,169,78,.18);
    --qq-blue: #3b82f6;
    --qq-green: #10b981;
    --qq-red: #ef4444;
    --qq-red-bg: rgba(239,68,68,.04);
    --qq-red-border: rgba(239,68,68,.15);
    --qq-radius: 12px;
    --qq-radius-sm: 8px;
    --qq-radius-xs: 6px;
    --qq-shadow: 0 1px 3px rgba(0,0,0,.05), 0 1px 2px rgba(0,0,0,.03);
    --qq-shadow-md: 0 4px 12px rgba(0,0,0,.06), 0 1px 3px rgba(0,0,0,.04);
    --qq-shadow-focus: 0 0 0 3px rgba(200,169,78,.12);
    --qq-transition: .2s cubic-bezier(.4,0,.2,1);
}

/* — Base Reset — */
.qq-wrap { font-family: var(--qq-font); color: var(--qq-text); -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
.qq-wrap *, .qq-wrap *::before, .qq-wrap *::after { box-sizing: border-box; }

/* — Page Header — */
.qq-page-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 18px; padding-bottom: 14px;
    border-bottom: 1px solid var(--qq-border-light);
}
.qq-page-header h1 {
    font-size: 20px; font-weight: 800; color: var(--qq-text);
    display: flex; align-items: center; gap: 12px; margin: 0; padding: 0;
    letter-spacing: -.025em; line-height: 1.2;
}
.qq-page-header h1 .dashicons {
    font-size: 22px; width: 22px; height: 22px;
    color: var(--qq-gold);
}
.qq-page-header-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 12px; border-radius: 20px;
    font-size: 11px; font-weight: 700; letter-spacing: .3px;
    background: linear-gradient(135deg, var(--qq-gold), var(--qq-gold-dark));
    color: #fff; text-transform: uppercase;
}
.qq-page-subtitle {
    font-size: 13px; color: var(--qq-text-secondary);
    margin-top: 4px; font-weight: 400;
}

/* — Section Headings — */
.qq-section-title {
    font-size: 13px; font-weight: 700; color: var(--qq-text);
    margin: 20px 0 10px; padding-bottom: 8px;
    border-bottom: 2px solid var(--qq-border-light);
    display: flex; align-items: center; gap: 10px;
    letter-spacing: -.01em;
}
.qq-section-title .dashicons {
    font-size: 18px; width: 18px; height: 18px; color: var(--qq-gold);
}
.qq-section-title:first-child { margin-top: 0; }

/* — Cards — */
.qq-card {
    background: var(--qq-surface); border: 1px solid var(--qq-border);
    border-radius: var(--qq-radius); padding: 16px 20px;
    margin-bottom: 12px; box-shadow: var(--qq-shadow);
    transition: box-shadow var(--qq-transition), border-color var(--qq-transition);
}
.qq-card:hover { box-shadow: var(--qq-shadow-md); }
.qq-card h3 {
    font-size: 13px; font-weight: 700; margin: 0 0 10px;
    display: flex; align-items: center; gap: 8px;
    color: var(--qq-text); letter-spacing: -.01em;
}
.qq-card h3 svg { width: 18px; height: 18px; color: var(--qq-gold); flex-shrink: 0; }
.qq-card h3 .qq-card-badge {
    font-size: 9px; font-weight: 700; padding: 2px 8px; border-radius: 10px;
    background: var(--qq-gold-bg); color: var(--qq-gold); border: 1px solid var(--qq-gold-border);
    text-transform: uppercase; letter-spacing: .5px;
}

/* — Grid Layouts — */
.qq-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.qq-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
@media (max-width: 768px) {
    .qq-grid-2, .qq-grid-3 { grid-template-columns: 1fr; }
}

/* — Table Form — */
.qq-tbl { width: 100%; border-collapse: collapse; }
.qq-tbl td { padding: 4px 6px; vertical-align: middle; font-size: 12px; }
.qq-tbl .ql {
    font-weight: 600; color: var(--qq-text-secondary);
    white-space: nowrap; width: 110px; font-size: 11px;
    text-transform: uppercase; letter-spacing: .3px;
}
.qq-tbl input, .qq-tbl textarea, .qq-tbl select {
    width: 100%; padding: 6px 10px;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-sm);
    font-family: var(--qq-font); font-size: 12px;
    outline: none; color: var(--qq-text);
    background: var(--qq-surface);
    transition: border-color var(--qq-transition), box-shadow var(--qq-transition);
}
.qq-tbl input:focus, .qq-tbl textarea:focus, .qq-tbl select:focus {
    border-color: var(--qq-border-focus);
    box-shadow: var(--qq-shadow-focus);
}
.qq-tbl input::placeholder, .qq-tbl textarea::placeholder {
    color: var(--qq-text-muted); font-weight: 400;
}
.qq-tbl textarea { min-height: 36px; resize: vertical; }

/* — Accordion — */
.qq-acc {
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius);
    margin-bottom: 10px; overflow: hidden;
    transition: border-color var(--qq-transition), box-shadow var(--qq-transition);
}
.qq-acc:hover { border-color: #d1d5db; }
.qq-acc-head {
    padding: 10px 14px; background: var(--qq-surface-hover);
    font-size: 12px; font-weight: 700; cursor: pointer;
    display: flex; justify-content: space-between; align-items: center;
    user-select: none; color: var(--qq-text);
    transition: background var(--qq-transition);
    letter-spacing: -.01em;
}
.qq-acc-head:hover { background: #eef0f5; }
.qq-acc-head svg {
    transition: transform .25s cubic-bezier(.4,0,.2,1);
    color: var(--qq-text-muted);
}
.qq-acc-body {
    display: none; padding: 12px 14px;
    border-top: 1px solid var(--qq-border-light);
    background: var(--qq-surface);
}
.qq-acc.open { border-color: var(--qq-gold-border); box-shadow: 0 2px 8px rgba(200,169,78,.06); }
.qq-acc.open .qq-acc-body { display: block; }
.qq-acc.open .qq-acc-head { background: var(--qq-gold-bg); }
.qq-acc.open .qq-acc-head svg { transform: rotate(180deg); color: var(--qq-gold); }

/* — Events / Extra Questions — */
.qq-evt {
    display: flex; gap: 8px; padding: 10px 12px;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-sm);
    margin-bottom: 6px; align-items: center;
    background: var(--qq-surface);
    transition: border-color var(--qq-transition), box-shadow var(--qq-transition);
}
.qq-evt:hover { border-color: #d1d5db; box-shadow: 0 1px 4px rgba(0,0,0,.03); }
.qq-evt input {
    flex: 1; padding: 6px 10px; font-size: 12px;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-xs);
    outline: none; font-family: var(--qq-font); color: var(--qq-text);
    transition: border-color var(--qq-transition), box-shadow var(--qq-transition);
}
.qq-evt input:focus { border-color: var(--qq-border-focus); box-shadow: var(--qq-shadow-focus); }
.qq-evt button {
    padding: 5px 10px; font-size: 11px; font-weight: 600;
    color: var(--qq-red); background: var(--qq-red-bg);
    border: 1px solid var(--qq-red-border); border-radius: var(--qq-radius-xs);
    cursor: pointer; transition: all var(--qq-transition);
}
.qq-evt button:hover { background: #fef2f2; border-color: var(--qq-red); }

.qq-eq {
    display: flex; flex-wrap: wrap; gap: 6px; padding: 10px 12px;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-sm);
    margin-bottom: 6px; align-items: center;
    background: var(--qq-surface);
}
.qq-eq input {
    flex: 2; padding: 6px 10px; font-size: 12px;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-xs);
    outline: none; font-family: var(--qq-font);
}
.qq-eq input:focus { border-color: var(--qq-border-focus); box-shadow: var(--qq-shadow-focus); }
.qq-eq select {
    padding: 6px 10px; border: 1px solid var(--qq-border);
    border-radius: var(--qq-radius-xs); font-size: 12px; font-family: var(--qq-font);
}
.qq-eq button {
    padding: 5px 10px; font-size: 11px; font-weight: 600;
    color: var(--qq-red); background: var(--qq-red-bg);
    border: 1px solid var(--qq-red-border); border-radius: var(--qq-radius-xs);
    cursor: pointer;
}

/* — Buttons — */
.qq-btn-add {
    padding: 8px 16px; font-size: 12px; font-weight: 600;
    background: var(--qq-surface); color: var(--qq-text);
    border: 1px dashed var(--qq-border); border-radius: var(--qq-radius-sm);
    cursor: pointer; font-family: var(--qq-font);
    transition: all var(--qq-transition);
    display: inline-flex; align-items: center; gap: 4px;
}
.qq-btn-add:hover {
    background: var(--qq-gold-bg); border-color: var(--qq-gold-border);
    color: var(--qq-gold-dark);
}

/* — Save Bar — */
.qq-save {
    display: flex; gap: 10px; justify-content: flex-end;
    margin-top: 24px; padding-top: 20px;
    border-top: 1px solid var(--qq-border-light);
}
.qq-save button {
    padding: 10px 28px; font-size: 13px; font-weight: 700;
    background: linear-gradient(135deg, var(--qq-gold), var(--qq-gold-dark));
    color: #fff; border: none; border-radius: var(--qq-radius-sm);
    cursor: pointer; font-family: var(--qq-font);
    letter-spacing: .3px; text-transform: uppercase;
    transition: all var(--qq-transition);
    box-shadow: 0 2px 8px rgba(200,169,78,.25);
}
.qq-save button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(200,169,78,.35);
}
.qq-save button:active { transform: translateY(0); }

/* — Toast Notification — */
.qq-toast {
    position: fixed; bottom: 24px; right: 24px;
    padding: 14px 24px; border-radius: var(--qq-radius-sm);
    font-size: 13px; font-weight: 600; font-family: var(--qq-font);
    color: #fff; background: linear-gradient(135deg, #10b981, #059669);
    box-shadow: 0 8px 24px rgba(16,185,129,.3);
    transform: translateY(80px); opacity: 0;
    transition: all .35s cubic-bezier(.4,0,.2,1);
    z-index: 99999;
    display: flex; align-items: center; gap: 8px;
}
.qq-toast::before { content: '✓'; font-weight: 800; font-size: 15px; }
.qq-toast.show { transform: translateY(0); opacity: 1; }

/* — Responsive — */
@media (max-width: 1100px) { .qq-wrap { max-width: 100%; } }
@media (max-width: 768px) {
    .qq-tbl td { display: block; width: 100%; padding: 3px 0; }
    .qq-tbl .ql { width: auto; margin-bottom: 3px; }
    .qq-page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
}

/* ═══════════════════════════════════════════════════════
   Sortable / Drag-and-Drop Items
   ═══════════════════════════════════════════════════════ */
.qq-sortable-item {
    display: flex; gap: 8px; align-items: center;
    padding: 10px 14px;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-sm);
    margin-bottom: 6px; background: var(--qq-surface);
    transition: all var(--qq-transition);
}
.qq-sortable-item:hover {
    border-color: #d1d5db;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.qq-grip {
    cursor: grab; color: #d1d5db; font-size: 16px;
    line-height: 1; user-select: none; flex-shrink: 0;
    padding: 0 2px; transition: color var(--qq-transition);
}
.qq-grip:hover { color: var(--qq-gold); }
.qq-grip:active { cursor: grabbing; }
.qq-ghost {
    opacity: .4; background: var(--qq-gold-bg) !important;
    border-color: var(--qq-gold) !important; border-style: dashed !important;
}
.qq-si-name {
    flex: 1; padding: 7px 10px; font-size: 13px; font-weight: 600;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-xs);
    outline: none; font-family: var(--qq-font); color: var(--qq-text);
    transition: border-color var(--qq-transition), box-shadow var(--qq-transition);
}
.qq-si-name:focus { border-color: var(--qq-border-focus); box-shadow: var(--qq-shadow-focus); }
.qq-si-sub {
    flex: 1.5; padding: 7px 10px; font-size: 12px;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-xs);
    outline: none; font-family: var(--qq-font); color: var(--qq-text-secondary);
    transition: border-color var(--qq-transition), box-shadow var(--qq-transition);
}
.qq-si-sub:focus { border-color: var(--qq-border-focus); box-shadow: var(--qq-shadow-focus); }
.qq-si-sel {
    padding: 7px 10px; border: 1px solid var(--qq-border);
    border-radius: var(--qq-radius-xs); font-size: 12px;
    font-family: var(--qq-font); color: var(--qq-text);
    background: var(--qq-surface); cursor: pointer;
}
.qq-si-del {
    padding: 5px 10px; font-size: 13px; font-weight: 700;
    color: var(--qq-red); background: var(--qq-red-bg);
    border: 1px solid var(--qq-red-border); border-radius: var(--qq-radius-xs);
    cursor: pointer; flex-shrink: 0; line-height: 1;
    transition: all var(--qq-transition);
}
.qq-si-del:hover { background: #fef2f2; border-color: var(--qq-red); }

/* ═══════════════════════════════════════════════════════
   Draggable Chips
   ═══════════════════════════════════════════════════════ */
.qq-chip-list {
    display: flex; flex-wrap: wrap; gap: 8px;
    margin-top: 6px; min-height: 32px;
}
.qq-chip {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 5px 10px; background: #f8f5ee;
    border: 1px solid #e8e2d0; border-radius: 20px;
    font-size: 12px; cursor: default;
    transition: all .15s ease;
}
.qq-chip:hover { border-color: var(--qq-gold); background: #f3ede0; }
.qq-chip-grip { cursor: grab; color: #d1d5db; font-size: 12px; transition: color .15s; }
.qq-chip-grip:hover { color: var(--qq-gold); }
.qq-chip-grip:active { cursor: grabbing; }
.qq-chip-text { font-weight: 600; color: var(--qq-text); }
.qq-chip .ce { cursor: pointer; color: var(--qq-gold); font-size: 11px; transition: color .15s; }
.qq-chip .ce:hover { color: var(--qq-gold-dark); }
.qq-chip .cx { cursor: pointer; color: #d1cfc9; font-weight: 700; font-size: 13px; transition: color .15s; }
.qq-chip .cx:hover { color: var(--qq-red); }
.qq-chip-ghost { opacity: .4; border-color: var(--qq-gold) !important; border-style: dashed !important; }

/* ═══════════════════════════════════════════════════════
   Info/Help Callouts
   ═══════════════════════════════════════════════════════ */
.qq-info {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 12px 16px; border-radius: var(--qq-radius-sm);
    background: var(--qq-gold-bg); border: 1px solid var(--qq-gold-border);
    font-size: 12px; color: var(--qq-text-secondary); line-height: 1.5;
    margin-bottom: 14px;
}
.qq-info::before {
    content: 'ℹ'; font-size: 14px; color: var(--qq-gold);
    flex-shrink: 0; font-weight: 700;
}

/* ═══════════════════════════════════════════════════════
   #2 Save Button States
   ═══════════════════════════════════════════════════════ */
.qq-save button { position: relative; min-width: 160px; }
.qq-save button.is-saving {
    pointer-events: none; opacity: .85;
    color: transparent;
}
.qq-save button.is-saving::after {
    content: ''; position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 700; font-size: 12px;
    content: 'Saving…';
}
.qq-save button.is-saving::before {
    content: ''; position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
    width: 14px; height: 14px; border: 2px solid rgba(255,255,255,.3);
    border-top-color: #fff; border-radius: 50%;
    animation: qq-spin .6s linear infinite;
}
@keyframes qq-spin { to { transform: translateY(-50%) rotate(360deg); } }
.qq-save button.is-saved {
    background: linear-gradient(135deg, var(--qq-green), #059669) !important;
}

/* ═══════════════════════════════════════════════════════
   #1 Dirty State Indicator
   ═══════════════════════════════════════════════════════ */
.qq-dirty-dot {
    display: none; width: 8px; height: 8px; border-radius: 50%;
    background: #f59e0b; animation: qq-pulse 1.5s ease-in-out infinite;
    flex-shrink: 0;
}
.qq-dirty-dot.visible { display: inline-block; }
@keyframes qq-pulse { 0%,100% { opacity: 1; } 50% { opacity: .4; } }
.qq-dirty-text {
    display: none; font-size: 11px; font-weight: 600; color: #f59e0b;
    letter-spacing: .02em;
}
.qq-dirty-text.visible { display: inline; }

/* ═══════════════════════════════════════════════════════
   #3 Toast Types (success / error / warning)
   ═══════════════════════════════════════════════════════ */
.qq-toast.toast-error {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    box-shadow: 0 8px 24px rgba(239,68,68,.3) !important;
}
.qq-toast.toast-error::before { content: '✕' !important; }
.qq-toast.toast-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    box-shadow: 0 8px 24px rgba(245,158,11,.3) !important;
}
.qq-toast.toast-warning::before { content: '⚠' !important; }

/* ═══════════════════════════════════════════════════════
   #4 Skeleton Loaders
   ═══════════════════════════════════════════════════════ */
.qq-skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: qq-shimmer 1.5s ease-in-out infinite;
    border-radius: var(--qq-radius-sm);
}
@keyframes qq-shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
.qq-skeleton-row { height: 42px; margin-bottom: 8px; border-radius: var(--qq-radius-sm); }
.qq-skeleton-card { height: 200px; border-radius: var(--qq-radius); }

/* ═══════════════════════════════════════════════════════
   #5 Section Counter Badge
   ═══════════════════════════════════════════════════════ */
.qq-counter {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 22px; height: 22px; padding: 0 7px;
    border-radius: 11px; font-size: 11px; font-weight: 700;
    background: var(--qq-gold-bg); color: var(--qq-gold);
    border: 1px solid var(--qq-gold-border);
    margin-left: 6px;
}

/* ═══════════════════════════════════════════════════════
   #6 Empty States
   ═══════════════════════════════════════════════════════ */
.qq-empty {
    text-align: center; padding: 32px 20px;
    color: var(--qq-text-muted); font-size: 13px;
}
.qq-empty-icon {
    font-size: 36px; margin-bottom: 10px; opacity: .4;
    display: block;
}
.qq-empty-title {
    font-size: 14px; font-weight: 700; color: var(--qq-text-secondary);
    margin-bottom: 4px;
}
.qq-empty-action {
    margin-top: 12px;
}

/* ═══════════════════════════════════════════════════════
   #7 Custom Delete Modal
   ═══════════════════════════════════════════════════════ */
.qq-modal-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,.45);
    backdrop-filter: blur(3px); z-index: 99998;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none;
    transition: opacity .25s ease;
}
.qq-modal-overlay.visible { opacity: 1; pointer-events: auto; }
.qq-modal {
    background: var(--qq-surface, #fff); border-radius: 16px;
    padding: 28px 32px; max-width: 400px; width: 90%;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    transform: scale(.9) translateY(20px);
    transition: transform .25s cubic-bezier(.4,0,.2,1);
}
.qq-modal-overlay.visible .qq-modal { transform: scale(1) translateY(0); }
.qq-modal-icon { font-size: 32px; margin-bottom: 12px; text-align: center; }
.qq-modal-title {
    font-size: 16px; font-weight: 800; color: var(--qq-text, #1a1d27);
    margin-bottom: 6px; text-align: center; letter-spacing: -.02em;
}
.qq-modal-msg {
    font-size: 13px; color: var(--qq-text-secondary, #5f6578);
    text-align: center; line-height: 1.5; margin-bottom: 20px;
}
.qq-modal-actions {
    display: flex; gap: 10px; justify-content: center;
}
.qq-modal-btn {
    padding: 9px 24px; font-size: 13px; font-weight: 700;
    border-radius: var(--qq-radius-sm, 8px); cursor: pointer;
    font-family: var(--qq-font, 'Inter', sans-serif);
    border: none; transition: all .2s;
}
.qq-modal-btn-cancel {
    background: var(--qq-bg, #f4f5f7); color: var(--qq-text, #1a1d27);
    border: 1px solid var(--qq-border, #e2e5ea);
}
.qq-modal-btn-cancel:hover { background: #ebedf2; }
.qq-modal-btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff; box-shadow: 0 2px 8px rgba(239,68,68,.3);
}
.qq-modal-btn-danger:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(239,68,68,.4); }
.qq-modal-btn-gold {
    background: linear-gradient(135deg, var(--qq-gold, #c8a94e), var(--qq-gold-dark, #a8893a));
    color: #fff; box-shadow: 0 2px 8px rgba(200,169,78,.3);
}
.qq-modal-btn-gold:hover { transform: translateY(-1px); }

/* ═══════════════════════════════════════════════════════
   #10 Shortcode Card
   ═══════════════════════════════════════════════════════ */
.qq-shortcode-box {
    display: flex; align-items: center; gap: 12px;
    padding: 14px 18px; background: #1a1d27; border-radius: var(--qq-radius-sm);
    font-family: 'SF Mono', 'Fira Code', 'Consolas', monospace;
}
.qq-shortcode-code {
    flex: 1; font-size: 14px; font-weight: 600; color: var(--qq-gold, #c8a94e);
    letter-spacing: .5px; user-select: all;
}
.qq-shortcode-copy {
    padding: 6px 14px; font-size: 11px; font-weight: 700;
    background: rgba(255,255,255,.1); color: #fff; border: 1px solid rgba(255,255,255,.15);
    border-radius: var(--qq-radius-xs); cursor: pointer;
    font-family: var(--qq-font, 'Inter', sans-serif);
    transition: all .2s; text-transform: uppercase; letter-spacing: .5px;
}
.qq-shortcode-copy:hover { background: rgba(255,255,255,.18); }
.qq-shortcode-copy.copied { background: var(--qq-green, #10b981); border-color: var(--qq-green); }

/* ═══════════════════════════════════════════════════════
   #8 Export/Import & #9 Reset Buttons
   ═══════════════════════════════════════════════════════ */
.qq-toolbar {
    display: flex; gap: 8px; align-items: center; flex-wrap: wrap;
}
.qq-toolbar-btn {
    padding: 7px 14px; font-size: 11px; font-weight: 600;
    border: 1px solid var(--qq-border); border-radius: var(--qq-radius-xs);
    background: var(--qq-surface); color: var(--qq-text-secondary);
    cursor: pointer; font-family: var(--qq-font, 'Inter', sans-serif);
    transition: all .2s; display: inline-flex; align-items: center; gap: 5px;
}
.qq-toolbar-btn:hover { background: var(--qq-bg); border-color: #d1d5db; }
.qq-toolbar-btn svg { width: 13px; height: 13px; }
.qq-toolbar-btn-danger { color: var(--qq-red); border-color: var(--qq-red-border); }
.qq-toolbar-btn-danger:hover { background: var(--qq-red-bg); }
#qq-import-file { display: none; }
</style>

<!-- Global Modal Container -->
<div class="qq-modal-overlay" id="qq-modal-overlay">
    <div class="qq-modal">
        <div class="qq-modal-icon" id="qq-modal-icon">⚠️</div>
        <div class="qq-modal-title" id="qq-modal-title">Are you sure?</div>
        <div class="qq-modal-msg" id="qq-modal-msg">This action cannot be undone.</div>
        <div class="qq-modal-actions">
            <button class="qq-modal-btn qq-modal-btn-cancel" onclick="qqModalClose()">Cancel</button>
            <button class="qq-modal-btn qq-modal-btn-danger" id="qq-modal-confirm" onclick="qqModalConfirm()">Delete</button>
        </div>
    </div>
</div>

<script>
// Auto-collapse accordions: only one open at a time within a container
document.addEventListener('click', function(e){
    var head = e.target.closest('.qq-acc-head');
    if (!head) return;
    var acc = head.parentElement;
    var wasOpen = acc.classList.contains('open');
    // Close all siblings
    acc.parentElement.querySelectorAll('.qq-acc.open').forEach(function(a){ a.classList.remove('open'); });
    // Toggle clicked
    if (!wasOpen) acc.classList.add('open');
    e.stopPropagation();
});

// Close modal on overlay click
document.getElementById('qq-modal-overlay')?.addEventListener('click', function(e){
    if (e.target === this) qqModalClose();
});
// Close modal on Escape
document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') qqModalClose();
});
</script>
