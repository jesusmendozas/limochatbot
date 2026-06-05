// Admin Panel Logic — saves to wp_options via AJAX in WordPress, localStorage fallback
(function () {
    'use strict';

    // Load from WP or defaults
    const WP = typeof qqAdminData !== 'undefined';
    const D = {
        company: 'Limo Luxury', phone: '(571) 775-1632', website: 'https://limoluxury.com', email: 'info@limoluxury.com',
        gmaps: 'AIzaSyArdNu3mN7_HMYEBEaBuP5VCi2j1eObfNo', gmapsCountry: 'us',
        fabLabel: 'Online Quote',
        googleRating: '5.0', googleReviewCount: '229',
        welcome: "Hi, I'm Amy, I'm here to help you to get an online quote, please choose from the options below",
        airportQ: 'Which airport?', airports: 'Reagan (DCA),Dulles (IAD),BWI,Other',
        dirQ: 'Are you going to or from the airport?', dirOpts: 'To Airport,From Airport',
        pickupTo: 'Where should we pick you up?', pickupFrom: 'Where are we taking you?',
        tripQ: 'One way or round trip?', tripOpts: 'One Way,Round Trip',
        dateQ: 'When is your trip?', timeQ: 'What time?',
        returnDateQ: 'When is your return?', returnTimeQ: 'Return time?',
        paxQ: 'How many passengers?',
        vehQ: "Pick your ride. You can always change this later — we'll help you choose if unsure.",
        p2pPickup: 'Where should we pick you up?', p2pDest: 'Where are you heading?',
        hourlyPickup: 'Where should we pick you up?', hourlyDateQ: 'When do you need service?',
        hourlyHoursQ: 'How many hours do you need?',
        eventTypeQ: 'What type of event?',
        events: 'Wedding:Ceremony reception & more,Prom:Arrive in style,Graduation:Cap gown & a great ride,Concert:Venue drop-off & pickup,Wine / Brewery Tour:Full-day as-directed,Night Out:Safe stylish stress-free,Corporate Event:Conferences galas meetings,Other:Tell us what you need',
        eventPickup: 'Where should we pick you up?', eventDest: 'Where is the event / destination?',
        eventDateQ: 'When is the event?',
        nameQ: 'Almost done! Your custom quote is being prepared. What name should we put on it?',
        emailQ: 'Thanks {name}! Where should we send your quote?',
        phoneQ: 'Last step! A phone number so we can confirm any trip details — your quote is on the way.',
        confirmMsg: "Quote request received! We'll get back to you shortly with confirmed pricing. Thank you, {name}!",
        badgePhone: "Used <strong>only for your booking</strong>. We never call/text you with promotions and never share your number.",
        callMsg: "We'd love to hear from you!",
        cfTitle: 'We will contact you shortly',
        cfLine1: 'Check your email (and your spam just in case)',
        cfLine2: 'Click on the link to call us back if you have any questions',
        cfRating: '5.0 on Google \u00b7 229 verified reviews \u00b7 Licensed & Insured',
        wWidth: 560, wHeight: 780, wRadius: 20, wTyping: 2000, wPause: 150, vehImgH: 180,
        trust1: '60-Second Quote', trust2: 'No Obligation', trustRev: '5.0',
        notifyEmail: '',
        // Appearance
        colorAccent: '#c8a94e', colorBg: '#ffffff', colorBgCard: '#f9f6f1',
        colorText: '#2c2a25', colorTextSecondary: '#7a7568',
        colorBubbleBot: '#f5f2ec', colorBubbleUser: '#2c2a25',
        colorButton: '#c8a94e',
        colorFab: '#2c2a25', colorFabText: '#f0ece4',
        fontFamily: 'Outfit', fontSizeBase: '13', fontSizeTitle: '14',
        // Auto-open
        autoOpenEnabled: '0', autoOpenSeconds: '10',
        // SMS opt-in
        smsOptinEnabled: '0', smsOptinText: 'Opt-in to receive texts with pictures and pricing. Standard messaging and data rates may apply.',
        brandLogoUrl: '', brandLogoWidth: '120', brandLogoHeight: '34',
        brandLogoHasBg: '0', brandLogoBg: '#2c2a25', brandLogoBgRadius: '10',
        vehMaxSeatsSmallGroup: '14',
        webhookEnabled: '0', webhookUrl: '', webhookSecret: '',
        redirectUrl: '',
        showVehiclePrices: '0',
    };

    const defVehs = [
        { name: 'Executive Sedan', cat: 'LUXURY SEDAN', badge: 'Best for Executive Trips', feat: 'Luxury Leather · WiFi · Professional Driver', seats: 3, bags: 3, img: 'sedan_100.png', color: 'Black', year: '2024', visible: true },
        { name: 'Limousine', cat: 'STRETCH LIMO', badge: 'Best for Special Events', feat: 'Premium Bar · LED Lights · Privacy Partition', seats: 8, bags: 4, img: 'limosina.png', color: 'Black', year: '2024', visible: true },
        { name: 'Executive SUV', cat: 'LUXURY SUV', badge: 'Best for Groups', feat: 'Spacious · Leather · Premium Sound', seats: 6, bags: 5, img: 'camioneta.png', color: 'Black', year: '2024', visible: true },
        { name: 'Sprinter Van', cat: 'PREMIUM VAN', badge: 'Best for Large Groups', feat: 'WiFi · USB · Standing Room', seats: 14, bags: 14, img: 'splinter.png', color: 'Black', year: '2024', visible: true },
        { name: 'Party Bus', cat: 'PARTY BUS', badge: 'Best for Celebrations', feat: 'Sound System · LED · Dance Floor', seats: 20, bags: 0, img: 'ban.png', color: 'Black', year: '2024', visible: true },
        { name: 'Lincoln Town Car', cat: 'CLASSIC SEDAN', badge: 'Timeless Elegance', feat: 'Classic · Leather · Smooth Ride', seats: 3, bags: 3, img: 'lincoln_town_car.png', color: 'Black', year: '2024', visible: false },
        { name: 'Cadillac Escalade', cat: 'PREMIUM SUV', badge: 'VIP Experience', feat: 'Premium Sound · Captain Seats · Privacy Glass', seats: 6, bags: 5, img: 'cadillac_escalade.png', color: 'Black', year: '2024', visible: false },
        { name: 'Mercedes S-Class', cat: 'FIRST CLASS', badge: 'Ultimate Luxury', feat: 'Massage Seats · Champagne · Chauffeur', seats: 3, bags: 2, img: 'mercedes_sclass.png', color: 'Black', year: '2024', visible: false },
        { name: 'Mini Bus', cat: 'SHUTTLE', badge: 'Group Travel', feat: 'Comfortable · Luggage Bay · PA System', seats: 28, bags: 28, img: 'mini_bus.png', color: 'White', year: '2024', visible: false },
        { name: 'Motor Coach', cat: 'CHARTER BUS', badge: 'Large Events', feat: 'Restroom · WiFi · Reclining Seats', seats: 56, bags: 56, img: 'motor_coach.png', color: 'White', year: '2024', visible: false },
    ];

    // Default services
    const defServices = [
        { id: 'airport', name: 'Airport Transfer', sub: 'DCA · IAD · BWI', visible: true, flow: 'airport' },
        { id: 'p2p', name: 'Point-to-Point', sub: 'Door to door, any distance', visible: true, flow: 'p2p' },
        { id: 'hourly', name: 'Hourly / As-Directed', sub: 'Minimum 2 hrs · full flexibility', visible: true, flow: 'hourly' },
        { id: 'event', name: 'Other Service', sub: 'Weddings, galas, corporate events', visible: true, flow: 'event' },
        { id: 'call', name: 'Call Us', sub: 'Speak directly with our team', visible: true, flow: 'call' },
    ];

    // Load data from WP or localStorage
    let cfg = WP ? { ...D, ...qqAdminData.cfg } : { ...D, ...JSON.parse(localStorage.getItem('qq_cfg') || '{}') };
    let vehs = WP ? (qqAdminData.vehicles || [...defVehs]) : JSON.parse(localStorage.getItem('qq_vehicles') || 'null') || [...defVehs];
    let extraQs = WP ? (qqAdminData.extraQs || []) : JSON.parse(localStorage.getItem('qq_extraQs') || '[]');
    let services = WP ? (qqAdminData.services || [...defServices]) : JSON.parse(localStorage.getItem('qq_services') || 'null') || [...defServices];

    // Image base
    const imgBase = WP ? qqAdminData.imgBase : '../assets/images/demo/';

    // Services UI — drag & drop
    function renderServices() {
        const c = document.getElementById('svc-list'); if (!c) return;
        let h = '';
        services.forEach((s, i) => {
            h += `<div class="qq-sortable-item" data-idx="${i}">
            <span class="qq-grip" title="Drag to reorder">⠿</span>
            <input type="checkbox" ${s.visible !== false ? 'checked' : ''} data-si="${i}" data-sf="visible" style="width:15px;height:15px;cursor:pointer;flex-shrink:0">
            <input value="${s.name || ''}" data-si="${i}" data-sf="name" placeholder="Name" class="qq-si-name">
            <input value="${s.sub || ''}" data-si="${i}" data-sf="sub" placeholder="Subtitle" class="qq-si-sub">
            <select data-si="${i}" data-sf="flow" class="qq-si-sel">
                <option value="airport" ${s.flow === 'airport' ? 'selected' : ''}>Airport</option>
                <option value="p2p" ${s.flow === 'p2p' ? 'selected' : ''}>P2P</option>
                <option value="hourly" ${s.flow === 'hourly' ? 'selected' : ''}>Hourly</option>
                <option value="event" ${s.flow === 'event' ? 'selected' : ''}>Event</option>
                <option value="call" ${s.flow === 'call' ? 'selected' : ''}>Call</option>
            </select>
            <button onclick="delService(${i})" class="qq-si-del">&times;</button>
        </div>`;
        });
        c.innerHTML = h;
        c.querySelectorAll('input[type=checkbox]').forEach(el => el.addEventListener('change', () => { services[+el.dataset.si].visible = el.checked; }));
        c.querySelectorAll('input:not([type=checkbox])').forEach(el => el.addEventListener('input', () => { services[+el.dataset.si][el.dataset.sf] = el.value; }));
        c.querySelectorAll('select').forEach(el => el.addEventListener('change', () => { services[+el.dataset.si][el.dataset.sf] = el.value; }));
        if (typeof Sortable !== 'undefined') Sortable.create(c, { handle: '.qq-grip', animation: 180, ghostClass: 'qq-ghost', onEnd: function (e) { const it = services.splice(e.oldIndex, 1)[0]; services.splice(e.newIndex, 0, it); renderServices(); } });
    }
    function addService() { services.push({ id: 'svc_' + Date.now(), name: 'New Service', sub: '', visible: true, flow: 'p2p' }); renderServices(); }
    function delService(i) { if (confirm('Delete this service?')) { services.splice(i, 1); renderServices(); } }
    function moveService(i, dir) { const j = i + dir; if (j < 0 || j >= services.length) return;[services[i], services[j]] = [services[j], services[i]]; renderServices(); }

    // Live preview style sync
    function syncPreviewStyles() {
        const w = document.querySelector('.qq-preview-box .qq-widget') || document.querySelector('#qq-app-preview-container .qq-widget');
        if (!w) return;
        const s = w.style;
        s.setProperty('--qq-accent', cfg.colorAccent || '#c8a94e');
        s.setProperty('--qq-gold', cfg.colorAccent || '#c8a94e');
        s.setProperty('--qq-bg-panel', cfg.colorBg || '#ffffff');
        s.setProperty('--qq-bg-card', cfg.colorBgCard || '#f9f6f1');
        s.setProperty('--qq-text-primary', cfg.colorText || '#2c2a25');
        s.setProperty('--qq-text-secondary', cfg.colorTextSecondary || '#7a7568');
        s.setProperty('--qq-bubble-bot-bg', cfg.colorBubbleBot || '#f5f2ec');
        s.setProperty('--qq-bubble-user-bg', cfg.colorBubbleUser || '#2c2a25');
        s.setProperty('--qq-font', "'" + (cfg.fontFamily || 'Outfit') + "', sans-serif");
        w.querySelectorAll('.qq-bubble-text').forEach(el => { el.style.fontSize = (cfg.fontSizeBase || 13) + 'px'; });
        w.querySelectorAll('.qq-brand-name').forEach(el => { el.style.fontSize = (cfg.fontSizeTitle || 14) + 'px'; });
        w.querySelectorAll('.qq-vehicle-select-btn').forEach(el => { el.style.background = 'linear-gradient(135deg,' + (cfg.colorButton || '#c8a94e') + ',' + (cfg.colorButton || '#c8a94e') + 'cc)'; });
        // Also sync FAB
        const fab = document.querySelector('#qq-app-preview-container #qq-fab') || document.getElementById('qq-fab');
        if (fab) {
            fab.style.setProperty('--qq-accent', cfg.colorAccent || '#c8a94e');
            fab.style.setProperty('--qq-gold', cfg.colorAccent || '#c8a94e');
            fab.style.setProperty('--qq-fab-bg', cfg.colorFab || '#2c2a25');
            fab.style.setProperty('--qq-fab-text', cfg.colorFabText || '#f0ece4');
        }
    }

    // Bind inputs to cfg
    function bind() {
        document.querySelectorAll('[data-cfg]').forEach(el => {
            const k = el.dataset.cfg;
            if (el.type === 'checkbox') {
                el.checked = cfg[k] === '1';
                el.addEventListener('change', () => { cfg[k] = el.checked ? '1' : '0'; });
            } else if (el.tagName === 'SELECT') {
                el.value = cfg[k] !== undefined ? cfg[k] : '';
                el.addEventListener('change', () => { cfg[k] = el.value; if (k.startsWith('color') || k.startsWith('font')) syncPreviewStyles(); });
            } else {
                el.value = cfg[k] !== undefined ? cfg[k] : '';
                el.addEventListener('input', () => {
                    cfg[k] = el.type === 'number' ? +el.value : el.value;
                    if (k === 'googleRating' || k === 'googleReviewCount') syncCfRating();
                    if (k.startsWith('color') || k.startsWith('font')) syncPreviewStyles();
                });
            }
        });
        syncCfRating();
    }

    function syncCfRating() {
        const r = cfg.googleRating || '5.0';
        const c = cfg.googleReviewCount || '229';
        cfg.cfRating = r + ' on Google \u00b7 ' + c + ' verified reviews \u00b7 Licensed & Insured';
        const el = document.querySelector('[data-cfg="cfRating"]');
        if (el) el.value = cfg.cfRating;
    }

    function initLogoUploader() {
        const input = document.querySelector('[data-cfg="brandLogoUrl"]');
        const preview = document.getElementById('qq-logo-preview');
        const uploadBtn = document.getElementById('qq-logo-upload');
        const removeBtn = document.getElementById('qq-logo-remove');
        if (!input || !preview || !uploadBtn || !removeBtn) return;

        function renderPreview(url) {
            const clean = String(url || '').trim();
            if (!clean) {
                preview.style.display = 'none';
                preview.src = '';
                return;
            }
            preview.src = clean;
            preview.style.display = 'block';
        }

        renderPreview(input.value || cfg.brandLogoUrl || '');
        input.addEventListener('input', () => renderPreview(input.value));

        uploadBtn.addEventListener('click', function () {
            if (typeof wp === 'undefined' || !wp.media) {
                alert('WordPress media library is not available.');
                return;
            }
            const frame = wp.media({
                title: 'Select Chat Header Logo',
                button: { text: 'Use this logo' },
                library: { type: 'image' },
                multiple: false
            });
            frame.on('select', function () {
                const att = frame.state().get('selection').first().toJSON();
                const url = att.url || '';
                input.value = url;
                cfg.brandLogoUrl = url;
                renderPreview(url);
                markDirty();
                input.dispatchEvent(new Event('input', { bubbles: true }));
            });
            frame.open();
        });

        removeBtn.addEventListener('click', function () {
            input.value = '';
            cfg.brandLogoUrl = '';
            renderPreview('');
            markDirty();
            input.dispatchEvent(new Event('input', { bubbles: true }));
        });
    }

    // Chip editor — drag & drop reorder
    function chipEditor(containerId, cfgKey) {
        const c = document.getElementById(containerId); if (!c) return;
        function render() {
            const items = (cfg[cfgKey] || '').split(',').map(s => s.trim()).filter(Boolean);
            let h = '<div class="qq-chip-list" id="cl-' + containerId + '">';
            items.forEach((it, i) => {
                h += `<span class="qq-chip" data-i="${i}">
                <span class="qq-chip-grip" title="Drag">⠿</span>
                <span class="qq-chip-text">${it}</span>
                <span class="ce" data-i="${i}" title="Edit">✎</span>
                <span class="cx" data-i="${i}" title="Delete">&times;</span>
            </span>`;
            });
            h += '</div><div style="display:flex;gap:6px;margin-top:6px"><input placeholder="Add option..." style="flex:1;padding:5px 10px;font-size:12px;border:1px solid #e5e7eb;border-radius:6px;outline:none"/><button type="button" style="padding:5px 12px;font-size:11px;font-weight:600;background:linear-gradient(135deg,#c8a94e,#a8893a);color:#fff;border:none;border-radius:6px;cursor:pointer">Add</button></div>';
            c.innerHTML = h;
            c.querySelectorAll('.cx').forEach(x => x.addEventListener('click', () => {
                const arr = items.slice(); arr.splice(+x.dataset.i, 1); cfg[cfgKey] = arr.join(','); render();
            }));
            c.querySelectorAll('.ce').forEach(x => x.addEventListener('click', () => {
                const idx = +x.dataset.i;
                const nv = prompt('Edit option:', items[idx]);
                if (nv !== null && nv.trim()) { items[idx] = nv.trim(); cfg[cfgKey] = items.join(','); render(); }
            }));
            const inp = c.querySelector('input'), btn = c.querySelector('button');
            const add = () => { const v = inp.value.trim(); if (v) { cfg[cfgKey] = items.concat(v).join(','); render(); } };
            btn.addEventListener('click', add);
            inp.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); add(); } });
            // SortableJS on chip list
            const list = document.getElementById('cl-' + containerId);
            if (list && typeof Sortable !== 'undefined') {
                Sortable.create(list, {
                    handle: '.qq-chip-grip', animation: 180, ghostClass: 'qq-chip-ghost', onEnd: function (e) {
                        const arr = items.slice();
                        const moved = arr.splice(e.oldIndex, 1)[0];
                        arr.splice(e.newIndex, 0, moved);
                        cfg[cfgKey] = arr.join(',');
                        render();
                    }
                });
            }
        }
        render();
    }

    // Event types
    function eventEditor() {
        const c = document.getElementById('evt-list'); if (!c) return;
        function parse() { return (cfg.events || '').split(',').map(s => { const p = s.split(':'); return { n: p[0]?.trim() || '', d: p[1]?.trim() || '' }; }).filter(e => e.n); }
        function serialize(arr) { cfg.events = arr.map(e => `${e.n}:${e.d}`).join(','); }
        function render() {
            const arr = parse(); let h = '';
            arr.forEach((e, i) => { h += `<div class="qq-evt"><input value="${e.n}" data-i="${i}" data-f="n" placeholder="Name"><input value="${e.d}" data-i="${i}" data-f="d" placeholder="Description"><button data-i="${i}">&times;</button></div>`; });
            h += '<button class="qq-btn-add" id="add-evt" style="margin-top:6px">+ Add Event Type</button>';
            c.innerHTML = h;
            c.querySelectorAll('input').forEach(inp => inp.addEventListener('input', () => { const a = parse(); a[+inp.dataset.i][inp.dataset.f] = inp.value; serialize(a); }));
            c.querySelectorAll('.qq-evt button').forEach(b => b.addEventListener('click', () => { const a = parse(); a.splice(+b.dataset.i, 1); serialize(a); render(); }));
            document.getElementById('add-evt')?.addEventListener('click', () => { const a = parse(); a.push({ n: 'New Event', d: 'Description' }); serialize(a); render(); });
        }
        render();
    }

    // Vehicles (card grid) — drag & drop reorder via SortableJS
    function renderV() {
        const list = document.getElementById('vlist'); if (!list) return;
        list.innerHTML = '';
        vehs.forEach((v, i) => {
            const card = document.createElement('div'); card.className = 'qq-vcard'; card.dataset.idx = i;
            const hasImg = v.imgData || v.img;
            const imgSrc = hasImg ? (v.imgData || imgBase + v.img) : 'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==';
            const fallbackStyle = !hasImg ? "style=\"background:linear-gradient(135deg,#c8a94e,#8b7d5e);min-height:140px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:11px;font-weight:600;letter-spacing:.5px;text-transform:uppercase\"" : "";
            card.innerHTML = `<div class="qq-vcard-img" ${fallbackStyle}>${!hasImg ? '<span style="opacity:.7">'+v.name+'</span>' : ''}<img src="${imgSrc}" alt="${v.name}" ${hasImg ? '' : 'style="display:none"'} onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#c8a94e,#8b7d5e)';this.parentElement.style.minHeight='140px';this.parentElement.style.display='flex';this.parentElement.style.alignItems='center';this.parentElement.style.justifyContent='center'"><input type="file" accept="image/*"></div>
    <div class="qq-vcard-body">
        <input class="qq-vcard-name" value="${v.name}" data-v="${i}" data-f="name" placeholder="Vehicle Name">
        <div style="display:inline-block;padding:2px 8px;background:#f0ede5;color:#8b7d5e;border-radius:6px;font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">${v.cat || 'SEDAN'}</div>
        <div class="qq-vr"><div class="qq-vf"><label>Category</label><input value="${v.cat}" data-v="${i}" data-f="cat" placeholder="e.g. LUXURY SEDAN"></div><div class="qq-vf"><label>Static Price ($)</label><input type="number" value="${v.price || ''}" data-v="${i}" data-f="price" placeholder="150" min="0"></div></div>
        <div class="qq-vr"><div class="qq-vf"><label>Passengers</label><input type="number" value="${v.seats}" data-v="${i}" data-f="seats"></div><div class="qq-vf"><label>Luggage</label><input type="number" value="${v.bags}" data-v="${i}" data-f="bags"></div></div>
        <div class="qq-vr"><div class="qq-vf"><label>Color</label><input value="${v.color || 'Black'}" data-v="${i}" data-f="color"></div><div class="qq-vf"><label>Year</label><input value="${v.year || '2024'}" data-v="${i}" data-f="year"></div></div>

        <div style="margin-top:14px;padding-top:12px;border-top:1px solid #eef0f4">
            <div style="font-size:11px;font-weight:700;color:#8b7d5e;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;display:flex;align-items:center;gap:6px">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#c8a94e" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                Dynamic Pricing
            </div>
            <div class="qq-vr"><div class="qq-vf"><label>Base Price ($)</label><input type="number" step="0.01" value="${v.base_price || ''}" data-v="${i}" data-f="base_price" placeholder="85"></div><div class="qq-vf"><label>Base Miles</label><input type="number" value="${v.base_miles || '20'}" data-v="${i}" data-f="base_miles" placeholder="20"></div></div>
            <div class="qq-vr"><div class="qq-vf"><label>Extra $/Mile</label><input type="number" step="0.01" value="${v.extra_mile || ''}" data-v="${i}" data-f="extra_mile" placeholder="2.50"></div><div class="qq-vf"><label>Hourly Rate ($)</label><input type="number" step="0.01" value="${v.hourly_rate || ''}" data-v="${i}" data-f="hourly_rate" placeholder="65"></div></div>
            <div class="qq-vr"><div class="qq-vf"><label>Extra $/Hour</label><input type="number" step="0.01" value="${v.extra_hour_rate || ''}" data-v="${i}" data-f="extra_hour_rate" placeholder="55"></div><div class="qq-vf"><label>Min Hours</label><input type="number" value="${v.minimum_hours || '2'}" data-v="${i}" data-f="minimum_hours" placeholder="2"></div></div>
            <div class="qq-vr"><div class="qq-vf"><label>Tip %</label><input type="number" step="0.01" value="${v.tip_pct || '20'}" data-v="${i}" data-f="tip_pct" placeholder="20"></div><div class="qq-vf"><label>Tax %</label><input type="number" step="0.01" value="${v.tax_pct || '0'}" data-v="${i}" data-f="tax_pct" placeholder="0"></div></div>
            <div style="margin-top:8px">
                <label style="font-size:10px;font-weight:600;color:#9ca0b0;text-transform:uppercase;letter-spacing:.4px">Distance Tiers <span style="font-weight:400;text-transform:none;letter-spacing:0">(optional — override extra/mi at distance thresholds)</span></label>
                <div class="qq-tiers-list" data-v="${i}"></div>
                <button type="button" class="qq-btn-add-tier" data-v="${i}" style="margin-top:4px;padding:4px 10px;font-size:10px;font-weight:600;background:#f5f3ef;border:1px solid #e5e0d5;border-radius:6px;cursor:pointer;color:#8b7d5e">+ Add Tier</button>
            </div>
        </div>
    </div>
    <div class="qq-vcard-actions">
        <span class="qq-vcard-grip qq-grip" title="Drag to reorder">&#x2807;</span>
        <button class="qq-vbtn qq-vbtn-del" onclick="delVeh(${i})"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Remove</button>
    </div>`;
            const imgWrap = card.querySelector('.qq-vcard-img'), fi = card.querySelector('input[type=file]');
            imgWrap.addEventListener('click', () => fi.click());
            fi.addEventListener('change', function () { const f = this.files[0]; if (!f) return; const r = new FileReader(); r.onload = e => { vehs[i].imgData = e.target.result; vehs[i].img = f.name; card.querySelector('img').src = e.target.result; }; r.readAsDataURL(f); });
            card.querySelectorAll('input:not([type=file])').forEach(inp => inp.addEventListener('input', () => {
                const idx = +inp.dataset.v, f = inp.dataset.f;
                vehs[idx][f] = inp.type === 'number' ? +inp.value : inp.value;
            }));
            // Render distance tiers
            renderDistanceTiers(card, i);
            // Tier add button
            card.querySelector('.qq-btn-add-tier')?.addEventListener('click', () => {
                if (!vehs[i].distance_tiers) vehs[i].distance_tiers = [];
                vehs[i].distance_tiers.push({ start_miles: 0, rate_per_mile: 0 });
                markDirty();
                renderDistanceTiers(card, i);
            });
            list.appendChild(card);
        });
        // Init SortableJS on vehicle grid
        if (typeof Sortable !== 'undefined') {
            Sortable.create(list, {
                handle: '.qq-vcard-grip', animation: 250, ghostClass: 'qq-vcard-ghost', onEnd: function (e) {
                    const it = vehs.splice(e.oldIndex, 1)[0];
                    vehs.splice(e.newIndex, 0, it);
                    renderV();
                }
            });
        }
    }

    function renderDistanceTiers(card, vIdx) {
        const container = card.querySelector('.qq-tiers-list[data-v="' + vIdx + '"]');
        if (!container) return;
        const tiers = vehs[vIdx].distance_tiers || [];
        if (!tiers.length) { container.innerHTML = '<div style="font-size:10px;color:#bbb;padding:4px 0">No tiers — using flat extra/mile rate.</div>'; return; }
        let h = '';
        tiers.forEach((t, ti) => {
            h += `<div style="display:flex;gap:6px;align-items:center;margin-top:4px">
                <input type="number" value="${t.start_miles || 0}" data-vi="${vIdx}" data-ti="${ti}" data-tf="start_miles" placeholder="Start mi" style="width:70px;padding:4px 6px;font-size:11px;border:1px solid #e5e0d5;border-radius:4px">
                <span style="font-size:10px;color:#9ca0b0">mi →</span>
                <input type="number" step="0.01" value="${t.rate_per_mile || 0}" data-vi="${vIdx}" data-ti="${ti}" data-tf="rate_per_mile" placeholder="$/mi" style="width:70px;padding:4px 6px;font-size:11px;border:1px solid #e5e0d5;border-radius:4px">
                <span style="font-size:10px;color:#9ca0b0">$/mi</span>
                <button type="button" data-vi="${vIdx}" data-ti="${ti}" style="background:none;border:none;color:#e05555;cursor:pointer;font-size:14px;padding:0 4px" title="Remove tier">&times;</button>
            </div>`;
        });
        container.innerHTML = h;
        container.querySelectorAll('input').forEach(inp => inp.addEventListener('input', () => {
            const vi = +inp.dataset.vi, ti = +inp.dataset.ti, tf = inp.dataset.tf;
            if (!vehs[vi].distance_tiers[ti]) return;
            vehs[vi].distance_tiers[ti][tf] = +inp.value;
            markDirty();
        }));
        container.querySelectorAll('button').forEach(btn => btn.addEventListener('click', () => {
            const vi = +btn.dataset.vi, ti = +btn.dataset.ti;
            vehs[vi].distance_tiers.splice(ti, 1);
            markDirty();
            renderDistanceTiers(card, vi);
        }));
    }

    function addV() { vehs.push({ name: 'New Vehicle', cat: 'SEDAN', badge: '', feat: '', seats: 4, bags: 4, img: '', color: 'Black', year: '2024', price: 0, base_price: 0, base_miles: 20, extra_mile: 0, hourly_rate: 0, extra_hour_rate: 0, minimum_hours: 2, tip_pct: 20, tax_pct: 0, distance_tiers: [] }); markDirty(); renderV(); }
    function delVeh(i) { qqModal('Delete Vehicle', 'Remove "' + vehs[i].name + '"? This cannot be undone.', '\u00d7', 'Delete', function () { vehs.splice(i, 1); markDirty(); renderV(); }); }
    function moveVeh(i, dir) { const j = i + dir; if (j < 0 || j >= vehs.length) return;[vehs[i], vehs[j]] = [vehs[j], vehs[i]]; renderV(); }

    // Extra Questions — drag & drop
    function renderExtraQs() {
        const c = document.getElementById('extra-q-list'); if (!c) return;
        if (extraQs.length === 0) { c.innerHTML = '<div class="qq-empty"><span class="qq-empty-icon">\u2014</span><div class="qq-empty-title">No extra questions yet</div>Add custom questions before vehicle selection.<div class="qq-empty-action"><button class="qq-btn-add" onclick="addExtraQ()">+ Add First Question</button></div></div>'; return; }
        let h = '';
        extraQs.forEach((q, i) => {
            h += `<div class="qq-sortable-item" data-idx="${i}">
        <span class="qq-grip" title="Drag to reorder">⠿</span>
        <input value="${q.question || ''}" placeholder="Question text" data-eq="${i}" data-f="question" style="flex:2">
        <select data-eq="${i}" data-f="type" class="qq-si-sel">
            <option value="text" ${q.type === 'text' ? 'selected' : ''}>Text</option>
            <option value="chips" ${q.type === 'chips' ? 'selected' : ''}>Chips</option>
        </select>
        <input value="${q.opts || ''}" placeholder="Opt1, Opt2, ..." style="flex:1.5;${q.type === 'text' ? 'opacity:.4' : ''}" data-eq="${i}" data-f="opts">
        <button class="qq-si-del" data-eq="${i}">&times;</button>
        </div>`;
        });
        c.innerHTML = h;
        c.querySelectorAll('input,select').forEach(el => el.addEventListener('change', () => {
            extraQs[+el.dataset.eq][el.dataset.f] = el.value; markDirty();
            if (el.dataset.f === 'type') renderExtraQs();
        }));
        c.querySelectorAll('input').forEach(el => el.addEventListener('input', () => {
            extraQs[+el.dataset.eq][el.dataset.f] = el.value; markDirty();
        }));
        c.querySelectorAll('.qq-si-del').forEach(b => b.addEventListener('click', () => {
            extraQs.splice(+b.dataset.eq, 1); markDirty(); renderExtraQs();
        }));
        if (typeof Sortable !== 'undefined') Sortable.create(c, { handle: '.qq-grip', animation: 180, ghostClass: 'qq-ghost', onEnd: function (e) { const it = extraQs.splice(e.oldIndex, 1)[0]; extraQs.splice(e.newIndex, 0, it); markDirty(); renderExtraQs(); } });
    }

    function addExtraQ() { extraQs.push({ question: '', type: 'text', opts: '' }); markDirty(); renderExtraQs(); }
    function moveExtraQ(i, dir) { const j = i + dir; if (j < 0 || j >= extraQs.length) return;[extraQs[i], extraQs[j]] = [extraQs[j], extraQs[i]]; renderExtraQs(); }

    // ═══ #1 Dirty State ═══
    let isDirty = false;
    function markDirty() {
        isDirty = true;
        document.querySelectorAll('.qq-dirty-dot,.qq-dirty-text').forEach(el => el.classList.add('visible'));
    }
    function clearDirty() {
        isDirty = false;
        document.querySelectorAll('.qq-dirty-dot,.qq-dirty-text').forEach(el => el.classList.remove('visible'));
    }
    window.addEventListener('beforeunload', function (e) { if (isDirty) { e.preventDefault(); e.returnValue = ''; } });

    // ═══ #2 Save with loading state ═══
    function save() {
        const btns = document.querySelectorAll('.qq-save button');
        btns.forEach(b => { b.classList.add('is-saving'); b.disabled = true; });

        function onDone(ok) {
            btns.forEach(b => {
                b.classList.remove('is-saving'); b.disabled = false;
                if (ok) {
                    b.classList.add('is-saved'); b.textContent = '✓ Saved!';
                    setTimeout(() => { b.classList.remove('is-saved'); b.textContent = 'Save All Changes'; }, 2000);
                }
            });
            if (ok) clearDirty();
        }

        if (WP) {
            const fd = new FormData();
            fd.append('action', 'lcb_save_config');
            fd.append('nonce', qqAdminData.nonce);
            fd.append('config', JSON.stringify(cfg));
            fd.append('vehicles', JSON.stringify(vehs));
            fd.append('extraQs', JSON.stringify(extraQs));
            fd.append('services', JSON.stringify(services));
            fetch(qqAdminData.ajaxUrl, { method: 'POST', body: fd })
                .then(r => r.json()).then(r => {
                    if (r.success) { toast('Settings saved to database', 'success'); onDone(true); }
                    else { toast('Error saving: ' + JSON.stringify(r.data), 'error'); onDone(false); }
                }).catch(() => { toast('Network error', 'error'); onDone(false); });
        } else {
            localStorage.setItem('qq_cfg', JSON.stringify(cfg));
            localStorage.setItem('qq_vehicles', JSON.stringify(vehs));
            localStorage.setItem('qq_extraQs', JSON.stringify(extraQs));
            localStorage.setItem('qq_services', JSON.stringify(services));
            toast('Settings saved locally', 'success'); onDone(true);
        }
    }

    // ═══ #3 Toast with types ═══
    function toast(msg, type) {
        const t = document.getElementById('toast') || document.getElementById('qq-toast');
        if (!t) return;
        t.className = 'qq-toast';
        if (type === 'error') t.classList.add('toast-error');
        else if (type === 'warning') t.classList.add('toast-warning');
        t.textContent = msg; t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 3000);
    }

    function qqSave() { save(); }

    // ═══ #7 Custom Modal ═══
    let _modalCb = null;
    function qqModal(title, msg, icon, btnText, cb) {
        document.getElementById('qq-modal-icon').textContent = icon || '⚠️';
        document.getElementById('qq-modal-title').textContent = title;
        document.getElementById('qq-modal-msg').textContent = msg;
        const confirmBtn = document.getElementById('qq-modal-confirm');
        confirmBtn.textContent = btnText || 'Confirm';
        confirmBtn.className = 'qq-modal-btn ' + (btnText === 'Delete' ? 'qq-modal-btn-danger' : 'qq-modal-btn-gold');
        _modalCb = cb;
        document.getElementById('qq-modal-overlay').classList.add('visible');
    }
    function qqModalClose() { document.getElementById('qq-modal-overlay')?.classList.remove('visible'); _modalCb = null; }
    function qqModalConfirm() { if (_modalCb) _modalCb(); qqModalClose(); }

    // ═══ #8 Export/Import ═══
    function qqExport() {
        const data = JSON.stringify({ cfg, vehicles: vehs, extraQs, services }, null, 2);
        const blob = new Blob([data], { type: 'application/json' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'qq-chatbot-config-' + new Date().toISOString().slice(0, 10) + '.json';
        a.click(); toast('Configuration exported', 'success');
    }
    function qqImport() { document.getElementById('qq-import-file')?.click(); }
    function qqImportFile(input) {
        const f = input.files[0]; if (!f) return;
        const r = new FileReader();
        r.onload = function (e) {
            try {
                const d = JSON.parse(e.target.result);
                if (d.cfg) Object.assign(cfg, d.cfg);
                if (d.vehicles) { vehs.length = 0; d.vehicles.forEach(v => vehs.push(v)); }
                if (d.extraQs) { extraQs.length = 0; d.extraQs.forEach(q => extraQs.push(q)); }
                if (d.services) { services.length = 0; d.services.forEach(s => services.push(s)); }
                bind(); renderV(); renderExtraQs(); renderServices(); markDirty();
                toast('Configuration imported — Save to apply', 'warning');
            } catch (err) { toast('Invalid JSON file', 'error'); }
        }; r.readAsText(f); input.value = '';
    }

    // ═══ #9 Reset to Defaults ═══
    function qqReset() {
        qqModal('Reset to Defaults', 'This will revert ALL settings to factory defaults. Your current config will be lost.', '↻', 'Reset', function () {
            Object.assign(cfg, D);
            vehs.length = 0; defVehs.forEach(v => vehs.push({ ...v }));
            extraQs.length = 0;
            services.length = 0; defServices.forEach(s => services.push({ ...s }));
            bind(); renderV(); renderExtraQs(); renderServices(); markDirty();
            toast('Reset to defaults — Save to apply', 'warning');
        });
    }

    // ═══ #10 Shortcode Copy ═══
    function qqCopyShortcode() {
        navigator.clipboard.writeText('[qq_chatbot]').then(() => {
            const btn = document.getElementById('qq-copy-btn');
            if (btn) {
                btn.textContent = 'Copied!'; btn.classList.add('copied');
                setTimeout(() => { btn.textContent = 'Copy'; btn.classList.remove('copied'); }, 2000);
            }
        });
    }

    // Generic copy text to clipboard
    function qqCopyText(text) {
        navigator.clipboard.writeText(text).then(() => {
            const t = document.getElementById('qq-toast');
            if (t) { t.textContent = 'Copied to clipboard!'; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 2000); }
        });
    }

    // ═══ Delete with modal (services) ═══
    function delService(i) { qqModal('Delete Service', 'Remove "' + services[i].name + '"?', '×', 'Delete', function () { services.splice(i, 1); markDirty(); renderServices(); }); }

    // ═══ #5 Update section counters ═══
    function updateCounters() {
        const sc = document.getElementById('qq-cnt-svc'); if (sc) sc.textContent = services.length;
        const vc = document.getElementById('qq-cnt-veh'); if (vc) vc.textContent = vehs.length;
        const ec = document.getElementById('qq-cnt-eq'); if (ec) ec.textContent = extraQs.length;
    }

    // Wrap renders to update counters
    const _origRenderV = renderV, _origRenderS = renderServices, _origRenderEQ = renderExtraQs;
    renderV = function () { _origRenderV(); updateCounters(); };
    renderServices = function () { _origRenderS(); updateCounters(); };
    renderExtraQs = function () { _origRenderEQ(); updateCounters(); };

    // Init
    bind();
    chipEditor('chips-airports', 'airports');
    chipEditor('chips-dir', 'dirOpts');
    chipEditor('chips-trip', 'tripOpts');
    initLogoUploader();
    eventEditor();
    renderV();
    renderExtraQs();
    renderServices();

    // Dirty tracking on all inputs
    document.addEventListener('input', function (e) { if (e.target.closest('.qq-wrap,.qq-wp-wrap,.qq-app-wrap')) markDirty(); });

    // Expose
    window.addV = addV; window.save = save; window.qqSave = qqSave; window.renderV = renderV; window.addExtraQ = addExtraQ; window.delVeh = delVeh; window.moveVeh = moveVeh;
    window.addService = addService; window.delService = delService; window.moveService = moveService;
    window.moveExtraQ = moveExtraQ;
    window.syncPreviewStyles = syncPreviewStyles;
    window.qqModal = qqModal; window.qqModalClose = qqModalClose; window.qqModalConfirm = qqModalConfirm;
    window.qqExport = qqExport; window.qqImport = qqImport; window.qqImportFile = qqImportFile;
    window.qqReset = qqReset; window.qqCopyShortcode = qqCopyShortcode; window.qqCopyText = qqCopyText;
    window.qqTab = function (btn, id) {
        document.querySelectorAll('.qq-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.qq-section').forEach(s => s.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('qs-' + id)?.classList.add('active');
    };

    // ═══ Leads ═══
    let leadsCache = [];
    let leadsFiltersReady = false;
    function escHtml(v) {
        return String(v || '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }
    function csvCell(v) {
        return '"' + String(v || '').replace(/"/g, '""') + '"';
    }
    function initLeadsFilters() {
        if (leadsFiltersReady) return;
        const searchEl = document.getElementById('qq-leads-filter-search');
        const typeEl = document.getElementById('qq-leads-filter-type');
        const statusEl = document.getElementById('qq-leads-filter-status');
        const clearEl = document.getElementById('qq-leads-filter-clear');
        if (!searchEl || !typeEl || !statusEl || !clearEl) return;
        const rerender = () => renderLeadsTable(leadsCache);
        searchEl.addEventListener('input', rerender);
        typeEl.addEventListener('change', rerender);
        statusEl.addEventListener('change', rerender);
        clearEl.addEventListener('click', function () {
            searchEl.value = '';
            typeEl.value = '';
            statusEl.value = '';
            rerender();
        });
        leadsFiltersReady = true;
    }
    function applyLeadsFilters(data) {
        const searchEl = document.getElementById('qq-leads-filter-search');
        const typeEl = document.getElementById('qq-leads-filter-type');
        const statusEl = document.getElementById('qq-leads-filter-status');
        const q = (searchEl?.value || '').trim().toLowerCase();
        const type = typeEl?.value || '';
        const status = statusEl?.value || '';
        return data.filter(function (l) {
            if (type && (l.type || '') !== type) return false;
            if (status && (l.tripStatus || 'not confirmed') !== status) return false;
            if (!q) return true;
            const haystack = [
                l.name, l.email, l.phone, l.type, l.trip, l.vehicle, l.pickup, l.dropoff, l.notes, l.eventType
            ].map(v => String(v || '').toLowerCase()).join(' ');
            return haystack.includes(q);
        });
    }
    function updateLeadTypeFilterOptions(data) {
        const typeEl = document.getElementById('qq-leads-filter-type');
        if (!typeEl) return;
        const current = typeEl.value || '';
        const types = Array.from(new Set(data.map(l => l.type).filter(Boolean))).sort();
        let html = '<option value="">Todos los servicios</option>';
        types.forEach(t => { html += '<option value="' + escHtml(t) + '">' + escHtml(t) + '</option>'; });
        typeEl.innerHTML = html;
        if (current && types.includes(current)) typeEl.value = current;
    }
    function renderLeadsTable(data) {
        const c = document.getElementById('qq-leads-table'); if (!c) return;
        const filtered = applyLeadsFilters(data);
        if (!filtered.length) {
            c.innerHTML = '<div class="qq-empty" style="padding:30px 0"><span class="qq-empty-icon">—</span><div class="qq-empty-title">No matching leads</div>Try changing or clearing the filters.</div>';
            return;
        }
        let h = '<div style="display:flex;flex-direction:column;gap:10px;padding:12px">';
        filtered.forEach(l => {
            const d = new Date(l.ts); const ds = d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }); const ts = d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
            const statusColor = l.tripStatus === 'confirmed' ? '#34a853' : '#e8912d';
            const statusBg = l.tripStatus === 'confirmed' ? '#ecfdf5' : '#fef3e2';
            const statusLabel = l.tripStatus === 'confirmed' ? 'Confirmed' : 'Pending';
            h += `<div style="border:1px solid #eef0f4;border-radius:12px;background:#fff;overflow:hidden;transition:box-shadow .2s" onmouseover="this.style.boxShadow='0 4px 20px rgba(0,0,0,0.06)'" onmouseout="this.style.boxShadow='none'">`;

            // Header bar
            h += `<div style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;background:linear-gradient(135deg,#faf8f4,#f5f3ef);border-bottom:1px solid #eef0f4">`;
            h += `<div style="display:flex;align-items:center;gap:12px">`;
            h += `<div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#c8a94e,#a8893a);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px">${(l.name || '?').charAt(0).toUpperCase()}</div>`;
            h += `<div><div style="font-weight:700;font-size:14px;color:#2c2a25">${escHtml(l.name || '—')}</div>`;
            h += `<div style="font-size:11px;color:#9ca0b0">${ds} at ${ts}</div></div>`;
            h += `</div>`;
            h += `<div style="display:flex;align-items:center;gap:8px">`;
            h += `<span style="background:#f0ede5;color:#8b7d5e;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:600">${escHtml(l.type || '—')}${l.trip && l.trip !== 'Event' ? ' · ' + l.trip : ''}${l.eventType ? ' · ' + l.eventType : ''}</span>`;
            h += `<span style="background:${statusBg};color:${statusColor};padding:3px 10px;border-radius:12px;font-size:11px;font-weight:600">${statusLabel}</span>`;
            h += `<button onclick="qqDeleteLead('${l.id}')" title="Delete" style="background:none;border:none;color:#ccc;cursor:pointer;font-size:16px;padding:2px 6px;transition:color .2s" onmouseover="this.style.color='#e05555'" onmouseout="this.style.color='#ccc'">✕</button>`;
            h += `</div></div>`;

            // Body
            h += `<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0;padding:0">`;

            // Column 1: Contact
            h += `<div style="padding:14px 16px;border-right:1px solid #f3f4f6">`;
            h += `<div style="font-size:10px;font-weight:600;color:#9ca0b0;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Contact</div>`;
            h += `<div style="display:flex;align-items:center;gap:6px;margin-bottom:4px"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><a href="mailto:${l.email}" style="color:#3b82f6;text-decoration:none;font-size:12px;font-weight:500">${escHtml(l.email || '—')}</a></div>`;
            h += `<div style="display:flex;align-items:center;gap:6px"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6b7084" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span style="font-size:12px;color:#6b7084">${escHtml(l.phone || '—')}</span></div>`;
            h += `</div>`;

            // Column 2: Trip Details
            const _ic = (path, color) => `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="${color||'#6b7084'}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:4px;flex-shrink:0">${path}</svg>`;
            const icCar = _ic('<rect x="1" y="13" width="22" height="6" rx="2"/><path d="M5 13V8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v5"/><circle cx="7" cy="19" r="2"/><circle cx="17" cy="19" r="2"/>','#c8a94e');
            const icCal = _ic('<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>','#6b7084');
            const icRet = _ic('<polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/>','#6b7084');
            const icPax = _ic('<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>','#6b7084');
            const icClk = _ic('<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>','#6b7084');
            h += `<div style="padding:14px 16px;border-right:1px solid #f3f4f6">`;
            h += `<div style="font-size:10px;font-weight:600;color:#9ca0b0;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Trip Details</div>`;
            if (l.vehicle) h += `<div style="font-size:12px;color:#2c2a25;margin-bottom:3px">${icCar}<strong>${escHtml(l.vehicle)}</strong></div>`;
            if (l.date) h += `<div style="font-size:11px;color:#6b7084;margin-bottom:2px">${icCal}${escHtml(l.date)}${l.time ? ' at ' + escHtml(l.time) : ''}</div>`;
            if (l.returnDate) h += `<div style="font-size:11px;color:#6b7084;margin-bottom:2px">${icRet}Return: ${escHtml(l.returnDate)}${l.returnTime ? ' at ' + escHtml(l.returnTime) : ''}</div>`;
            if (l.pax) h += `<div style="font-size:11px;color:#6b7084;margin-bottom:2px">${icPax}${l.pax} passenger${l.pax > 1 ? 's' : ''}</div>`;
            if (l.hours) h += `<div style="font-size:11px;color:#6b7084">${icClk}${l.hours} hours</div>`;
            if (l.pickup) h += `<div style="font-size:11px;color:#6b7084;margin-top:4px"><strong>From:</strong> ${escHtml(l.pickup)}</div>`;
            if (l.dropoff) h += `<div style="font-size:11px;color:#6b7084"><strong>To:</strong> ${escHtml(l.dropoff)}</div>`;
            h += `</div>`;

            // Column 3: Status + Notes
            h += `<div style="padding:14px 16px">`;
            h += `<div style="font-size:10px;font-weight:600;color:#9ca0b0;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">Status & Notes</div>`;
            h += `<select data-lead-status="${l.id}" style="width:100%;padding:7px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px;margin-bottom:8px;background:#fafafa;cursor:pointer">`;
            h += `<option value="not confirmed" ${(l.tripStatus || 'not confirmed') === 'not confirmed' ? 'selected' : ''}>Not Confirmed</option>`;
            h += `<option value="confirmed" ${l.tripStatus === 'confirmed' ? 'selected' : ''}>Confirmed</option>`;
            h += `</select>`;
            h += `<textarea data-lead-notes="${l.id}" placeholder="Add notes..." style="width:100%;min-height:52px;resize:vertical;padding:7px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px;background:#fafafa">${escHtml(l.notes || '')}</textarea>`;
            h += `</div>`;

            h += `</div></div>`;
        });
        h += '</div>'; c.innerHTML = h;
        c.querySelectorAll('[data-lead-status]').forEach(function (el) {
            el.addEventListener('change', function () {
                qqUpdateLead(this.dataset.leadStatus, { tripStatus: this.value });
            });
        });
        c.querySelectorAll('[data-lead-notes]').forEach(function (el) {
            el.addEventListener('blur', function () {
                qqUpdateLead(this.dataset.leadNotes, { notes: this.value });
            });
        });
    }

    function qqLoadLeads() {
        if (!WP) return;
        const c = document.getElementById('qq-leads-table'); if (!c) return;
        c.innerHTML = '<div class="qq-empty" style="padding:20px 0"><div class="qq-empty-title">Loading…</div></div>';
        const fd = new FormData(); fd.append('action', 'lcb_get_leads'); fd.append('nonce', qqAdminData.nonce);
        fetch(qqAdminData.ajaxUrl, { method: 'POST', body: fd }).then(r => r.json()).then(r => {
            if (!r.success || !r.data || !r.data.length) { c.innerHTML = '<div class="qq-empty" style="padding:30px 0"><span class="qq-empty-icon">—</span><div class="qq-empty-title">No leads yet</div>Leads will appear here once visitors submit a quote.</div>'; return; }
            leadsCache = r.data;
            initLeadsFilters();
            updateLeadTypeFilterOptions(leadsCache);
            const lc = document.getElementById('qq-cnt-leads'); if (lc) lc.textContent = r.data.length;
            renderLeadsTable(leadsCache);
        }).catch(() => { c.innerHTML = '<div class="qq-empty" style="padding:20px 0"><div class="qq-empty-title" style="color:#e05555">Error loading leads</div></div>'; });
    }

    function qqUpdateLead(id, fields) {
        if (!id || !fields) return;
        const fd = new FormData();
        fd.append('action', 'lcb_update_lead');
        fd.append('nonce', qqAdminData.nonce);
        fd.append('lead_id', id);
        if (Object.prototype.hasOwnProperty.call(fields, 'tripStatus')) fd.append('trip_status', fields.tripStatus);
        if (Object.prototype.hasOwnProperty.call(fields, 'notes')) fd.append('notes', fields.notes);
        fetch(qqAdminData.ajaxUrl, { method: 'POST', body: fd }).then(r => r.json()).then(r => {
            if (!r.success) toast('No se pudo guardar lead', 'error');
        }).catch(() => toast('Error guardando lead', 'error'));
    }

    function qqExportLeads() {
        if (!leadsCache.length) { toast('No hay leads para exportar', 'warning'); return; }
        const rows = [['Date', 'Name', 'Email', 'Phone', 'Type', 'Trip', 'Trip Status', 'Notes', 'Vehicle', 'Pickup', 'Dropoff', 'Date Trip', 'Time']];
        leadsCache.forEach(function (l) {
            rows.push([
                l.ts || '',
                l.name || '',
                l.email || '',
                l.phone || '',
                l.type || '',
                l.trip || '',
                l.tripStatus || 'not confirmed',
                l.notes || '',
                l.vehicle || '',
                l.pickup || '',
                l.dropoff || '',
                l.date || '',
                l.time || ''
            ]);
        });
        const csv = rows.map(r => r.map(csvCell).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'qq-leads-' + new Date().toISOString().slice(0, 10) + '.csv';
        a.click();
        toast('Leads exportados', 'success');
    }

    function qqDeleteLead(id) {
        if (!confirm('Delete this lead?')) return;
        const fd = new FormData(); fd.append('action', 'lcb_delete_lead'); fd.append('nonce', qqAdminData.nonce); fd.append('lead_id', id);
        fetch(qqAdminData.ajaxUrl, { method: 'POST', body: fd }).then(r => r.json()).then(r => { if (r.success) qqLoadLeads(); });
    }
    window.qqLoadLeads = qqLoadLeads; window.qqDeleteLead = qqDeleteLead; window.qqExportLeads = qqExportLeads;

    // Auto-load leads on page init
    setTimeout(qqLoadLeads, 500);

})();
