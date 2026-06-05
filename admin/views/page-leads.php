<?php if (!defined('ABSPATH')) exit; ?>
<?php include LCB_PLUGIN_DIR . 'admin/views/wp-styles.php'; ?>

<div class="wrap qq-wrap" style="max-width:1100px">
    <div class="qq-page-header">
        <div>
            <h1>
                <span class="dashicons dashicons-clipboard"></span>
                Leads
                <span class="qq-page-header-badge">CRM</span>
            </h1>
            <div class="qq-page-subtitle">Gestiona los leads del chatbot, estado del viaje y notas internas.</div>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <button class="qq-btn-add" onclick="qqExportLeads()" style="margin:0">Export</button>
            <button class="qq-btn-add" onclick="qqLoadLeads()" style="margin:0;font-size:11px;padding:6px 14px">↻ Refresh</button>
        </div>
    </div>

    <div class="qq-card" style="margin-bottom:20px">
        <div style="padding:12px 14px;border-bottom:1px solid #eef0f4;display:flex;gap:10px;flex-wrap:wrap;align-items:center">
            <input id="qq-leads-filter-search" type="text" placeholder="Buscar nombre, email, teléfono, from/to..." style="min-width:280px;flex:1;padding:8px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px">
            <select id="qq-leads-filter-type" style="min-width:180px;padding:8px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px">
                <option value="">Todos los servicios</option>
            </select>
            <select id="qq-leads-filter-status" style="min-width:160px;padding:8px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px">
                <option value="">Todos los estados</option>
                <option value="not confirmed">not confirmed</option>
                <option value="confirmed">confirmed</option>
            </select>
            <button id="qq-leads-filter-clear" type="button" class="qq-btn-add" style="margin:0;padding:7px 12px;font-size:11px">Limpiar</button>
        </div>
        <div id="qq-leads-table" style="max-height:650px;overflow-y:auto">
            <div class="qq-empty" style="padding:30px 0">
                <span class="qq-empty-icon">—</span>
                <div class="qq-empty-title">Loading leads...</div>
            </div>
        </div>
    </div>
</div>

<div class="qq-toast" id="qq-toast">Changes saved</div>
