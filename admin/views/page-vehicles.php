<?php if (!defined('ABSPATH')) exit; ?>
<?php include LCB_PLUGIN_DIR . 'admin/views/wp-styles.php'; ?>
<style>
/* Vehicle Page Specific */
.qq-vgrid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px; }
.qq-vcard {
    background: var(--qq-surface, #fff); border: 1px solid var(--qq-border, #e2e5ea);
    border-radius: var(--qq-radius, 12px); overflow: hidden;
    box-shadow: var(--qq-shadow, 0 1px 3px rgba(0,0,0,.05));
    transition: all .2s cubic-bezier(.4,0,.2,1);
}
.qq-vcard:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,.08);
    transform: translateY(-2px);
    border-color: var(--qq-gold-border, rgba(200,169,78,.18));
}
.qq-vcard-img {
    position: relative; cursor: pointer;
    background: linear-gradient(135deg, #f0f2f7, #e5e7ed);
    overflow: hidden;
}
.qq-vcard-img img {
    width: 100%; height: 180px; object-fit: cover; display: block;
    transition: transform .3s ease;
}
.qq-vcard:hover .qq-vcard-img img { transform: scale(1.03); }
.qq-vcard-img input[type=file] { display: none; }
.qq-vcard-img:hover::after {
    content: 'Change Image'; position: absolute; inset: 0;
    background: rgba(0,0,0,.55); backdrop-filter: blur(2px);
    color: #fff; display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 600; letter-spacing: .3px;
}
.qq-vcard-body { padding: 16px; }
.qq-vcard-body input {
    width: 100%; padding: 4px 0; font-size: 12px;
    border: none; background: transparent; outline: none;
    font-family: var(--qq-font, 'Inter', sans-serif); color: var(--qq-text, #1a1d27);
    border-bottom: 1px solid transparent;
    transition: border-color .2s;
}
.qq-vcard-body input:focus { border-bottom-color: var(--qq-gold, #c8a94e); }
.qq-vcard-name {
    font-size: 16px !important; font-weight: 800 !important;
    margin-bottom: 10px; letter-spacing: -.02em;
}
.qq-vr { display: flex; gap: 10px; margin-bottom: 8px; }
.qq-vf { flex: 1; }
.qq-vf label {
    display: block; font-size: 9px; font-weight: 700;
    color: var(--qq-text-muted, #9ca0b0);
    text-transform: uppercase; letter-spacing: .5px; margin-bottom: 2px;
}
.qq-vcard-actions {
    display: flex; gap: 6px; padding: 12px 16px;
    border-top: 1px solid var(--qq-border-light, #eef0f4);
    background: var(--qq-surface-hover, #fafbfc);
}
.qq-vbtn {
    flex: 1; padding: 7px; font-size: 11px; font-weight: 600;
    border: 1px solid var(--qq-border, #e2e5ea); border-radius: var(--qq-radius-xs, 6px);
    background: var(--qq-surface, #fff); cursor: pointer;
    text-align: center; font-family: var(--qq-font, 'Inter', sans-serif);
    transition: all .15s ease;
    display: flex; align-items: center; justify-content: center; gap: 4px;
}
.qq-vbtn:hover { background: var(--qq-bg, #f4f5f7); border-color: #d1d5db; }
.qq-vbtn-del {
    color: var(--qq-red, #ef4444);
    border-color: var(--qq-red-border, rgba(239,68,68,.15));
}
.qq-vbtn-del:hover { background: var(--qq-red-bg, rgba(239,68,68,.04)); }
/* Drag handle */
.qq-vcard-grip {
    font-size: 18px; cursor: grab; color: #c8cad0;
    transition: color .2s; user-select: none;
    display: flex; align-items: center;
}
.qq-vcard-grip:hover { color: var(--qq-gold, #c8a94e); }
.qq-vcard-grip:active { cursor: grabbing; }
.qq-vcard-actions {
    display: flex; gap: 8px; padding: 12px 16px;
    border-top: 1px solid var(--qq-border-light, #eef0f4);
    background: var(--qq-surface-hover, #fafbfc);
    align-items: center; justify-content: space-between;
}
/* Ghost state while dragging */
.qq-vcard-ghost {
    opacity: .35;
    border: 2px dashed var(--qq-gold, #c8a94e) !important;
    box-shadow: none !important;
    transform: none !important;
}


</style>

<div class="wrap qq-wrap" style="max-width:1140px">

    <!-- Page Header -->
    <div class="qq-page-header">
        <div>
            <h1>
                <span class="dashicons dashicons-car"></span>
                Vehicle Management
            </h1>
            <div class="qq-page-subtitle">Click an image to change it. All fields are editable inline. Drag to reorder.</div>
        </div>
        <div style="display:flex;gap:10px;align-items:center">
            <button onclick="addV()" style="padding:10px 22px;font-size:13px;font-weight:700;background:linear-gradient(135deg,var(--qq-gold,#c8a94e),var(--qq-gold-dark,#a8893a));color:#fff;border:none;border-radius:8px;cursor:pointer;font-family:var(--qq-font,'Inter',sans-serif);display:flex;align-items:center;gap:6px;letter-spacing:.3px;text-transform:uppercase;box-shadow:0 2px 8px rgba(200,169,78,.25);transition:all .2s">
                <span style="font-size:16px;font-weight:800">+</span> Add Vehicle
            </button>
        </div>
    </div>

    <div id="vlist" class="qq-vgrid"></div>

    <div class="qq-save" style="margin-top:24px"><button onclick="qqSave()">Save All Changes</button></div>
</div>

<div class="qq-toast" id="qq-toast">Settings saved successfully</div>
