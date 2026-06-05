/* ================================================================
   QUICK QUOTE CHATBOT WIDGET — limoChatbot Theme
   ================================================================ */
(function () {
    'use strict';

    // Read config: from WP (qqConfig) or fallback to localStorage
    const WP = typeof qqConfig !== 'undefined';
    const C = WP ? qqConfig.cfg : JSON.parse(localStorage.getItem('qq_cfg') || '{}');
    const COMPANY = C.company || 'Limo Luxury';
    const TD = C.wTyping || 2000, P = C.wPause || 150;
    const IMG_BASE = WP ? qqConfig.imgBase : (function () { const s = document.querySelectorAll('script[src*="chatbot"]'); const src = s.length ? s[s.length - 1].src : ''; return src ? src.substring(0, src.indexOf('public/')) + 'assets/images/demo/' : 'assets/images/demo/'; })();
    const AVATAR_URL = (WP ? qqConfig.imgBase.replace('images/demo/','images/amy-avatar.png') : 'assets/images/amy-avatar.png');
    const AJAX_URL = WP ? qqConfig.ajaxUrl : null;
    const COUNTRY = C.gmapsCountry || 'us';
    const SHOW_PRICES = C.showVehiclePrices === '1';
    const PRICING_ENABLED = C.pricingEnabled !== '0'; // enabled by default
    // Analytics: track steps for abandonment funnel
    const qqSteps = [];
    const CSS_URL = (function () { const s = document.querySelectorAll('script[src*="chatbot"]'); const src = s.length ? s[s.length - 1].src : ''; if (!src) return 'public/css/chatbot-widget.css'; return src.substring(0, src.lastIndexOf('/js/')) + '/css/chatbot-widget.css'; })();

    const ADDRS = [
        { name: 'New York', sub: 'New York, NY, USA' }, { name: 'New York Marriott Marquis', sub: 'Broadway, New York, NY' },
        { name: 'Newark Liberty Airport', sub: 'Newark, NJ, USA' }, { name: 'Washington DC', sub: 'Washington, DC, USA' },
        { name: 'The White House', sub: '1600 Pennsylvania Ave, DC' }, { name: 'Los Angeles', sub: 'Los Angeles, CA, USA' },
        { name: 'LAX Airport', sub: 'Los Angeles, CA, USA' }, { name: 'Chicago O\'Hare', sub: 'Chicago, IL, USA' },
        { name: 'Miami Beach', sub: 'Miami Beach, FL, USA' }, { name: 'Dallas Fort Worth', sub: 'Dallas, TX, USA' },
        { name: 'San Francisco', sub: 'San Francisco, CA, USA' }, { name: 'Boston Logan Airport', sub: 'Boston, MA, USA' },
    ];

    // Vehicles from wp_options or localStorage
    const VEHS = WP ? qqConfig.vehicles : JSON.parse(localStorage.getItem('qq_vehicles') || 'null') || [
        { name: 'Executive Sedan', cat: 'LUXURY SEDAN', badge: 'Best for Executive Trips', feat: 'Luxury Leather · WiFi · Professional Driver', seats: 3, bags: 3, img: 'sedan_100.png' },
        { name: 'Limousine', cat: 'STRETCH LIMO', badge: 'Best for Special Events', feat: 'Premium Bar · LED Lights · Privacy Partition', seats: 8, bags: 4, img: 'limosina.png' },
        { name: 'Executive SUV', cat: 'LUXURY SUV', badge: 'Best for Groups', feat: 'Spacious · Leather · Premium Sound', seats: 6, bags: 5, img: 'camioneta.png' },
        { name: 'Sprinter Van', cat: 'PREMIUM VAN', badge: 'Best for Large Groups', feat: 'WiFi · USB · Standing Room', seats: 14, bags: 14, img: 'splinter.png' },
        { name: 'Party Bus', cat: 'PARTY BUS', badge: 'Best for Celebrations', feat: 'Sound System · LED · Dance Floor', seats: 20, bags: 0, img: 'ban.png' },
    ];

    const PIN = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 2a8 8 0 0 0-8 8c0 5.4 7 11.5 7.3 11.8a1 1 0 0 0 1.4 0C13 21.5 20 15.4 20 10a8 8 0 0 0-8-8z"/></svg>`;

    let isOpen = false, hasInit = false, fab, widget, body, footer, root;
    let autoOpenTimer = null;

    function injectCriticalStyles() {
        if (!root || !root.appendChild) return;
        if (root.querySelector('#qq-runtime-hardening')) return;
        const s = document.createElement('style');
        s.id = 'qq-runtime-hardening';
        s.textContent = `
        .qq-widget, .qq-widget * { font-family:'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important; box-sizing:border-box !important; }
        .qq-avatar { width:40px !important; height:40px !important; min-width:40px !important; max-width:40px !important; min-height:40px !important; max-height:40px !important; border-radius:50% !important; object-fit:cover !important; display:block !important; flex-shrink:0 !important; }
        .qq-fab .qq-fab-avatar { width:36px !important; height:36px !important; min-width:36px !important; max-width:36px !important; min-height:36px !important; max-height:36px !important; border-radius:50% !important; object-fit:cover !important; display:block !important; }
        .qq-options.qq-options-vertical { display:flex !important; flex-direction:column !important; grid-template-columns:none !important; }
        .qq-sbtn-icon svg { width:18px !important; height:18px !important; }
        .qq-bubble.qq-bubble-bot.qq-bubble-with-avatar { display:flex !important; flex-direction:row !important; align-items:flex-start !important; gap:10px !important; background:transparent !important; border:none !important; padding:0 !important; }
        .qq-service-grid { display:grid !important; grid-template-columns:1fr 1fr !important; gap:10px !important; }
        .qq-service-card { display:flex !important; flex-direction:column !important; align-items:center !important; text-align:center !important; padding:18px 12px 16px !important; cursor:pointer !important; }
        .qq-sc-icon-wrap { width:48px !important; height:48px !important; min-width:48px !important; max-width:48px !important; border-radius:50% !important; flex-shrink:0 !important; }
        .qq-sc-icon { width:48px !important; height:48px !important; min-width:48px !important; max-width:48px !important; border-radius:50% !important; overflow:hidden !important; }
        .qq-sc-icon svg { width:22px !important; height:22px !important; max-width:22px !important; max-height:22px !important; flex-shrink:0 !important; }
        .qq-service-card.call-mobile-only { display:none !important; }
        @media (max-width:768px) { .qq-service-card.call-mobile-only { display:flex !important; } }
        @media (max-width:640px) { .qq-service-grid { grid-template-columns:1fr !important; } .qq-service-card { flex-direction:row !important; text-align:left !important; padding:14px 16px !important; } }
        .qq-phone-optin-row { display:grid !important; grid-template-columns:minmax(0,1fr) auto !important; gap:8px !important; align-items:stretch !important; }
        .qq-phone-optin-row .qq-input-field, .qq-phone-optin-row .qq-next-btn { height:48px !important; min-height:48px !important; }
        .qq-phone-optin-row .qq-input-field { font-size:14px !important; line-height:1.2 !important; padding:12px 16px !important; }
        .qq-phone-optin-row .qq-input-error, .qq-phone-optin-row .qq-optin-label { grid-column:1 / -1 !important; }
        .qq-phone-optin-row .qq-next-btn { display:inline-flex !important; align-items:center !important; justify-content:center !important; line-height:1 !important; }
        .qq-phone-optin-row .qq-optin-label { display:flex !important; align-items:flex-start !important; width:100% !important; }
        .qq-phone-optin-row .qq-optin-text { font-size:11.5px !important; line-height:1.45 !important; font-weight:400 !important; letter-spacing:0 !important; text-transform:none !important; }
        .qq-phone-optin-row .qq-optin-check { width:18px !important; height:18px !important; min-width:18px !important; }
        .qq-confirm .qq-cf-heading { font-size:22px !important; line-height:1.25 !important; font-weight:700 !important; }
        .qq-confirm .qq-cf-label { font-size:14px !important; line-height:1.5 !important; font-weight:500 !important; }
        .qq-confirm .qq-cf-btn-primary, .qq-confirm .qq-cf-btn-outline {
            font-size:12px !important; font-weight:700 !important; line-height:1 !important; letter-spacing:.7px !important; text-transform:uppercase !important;
            text-decoration:none !important; border-radius:8px !important; padding:14px 16px !important; min-height:44px !important;
            display:inline-flex !important; align-items:center !important; justify-content:center !important;
        }
        .qq-confirm .qq-cf-btn-primary { color:#fff !important; background:linear-gradient(135deg,#c8a94e 0%,#b89a3e 100%) !important; border:none !important; }
        .qq-confirm .qq-cf-btn-outline { color:#2c2a25 !important; background:transparent !important; border:1.5px solid rgba(180,160,120,.3) !important; }
        `;
        // In shadow DOM, append to shadow root; in document mode, append to head
        if (root === document) {
            document.head.appendChild(s);
        } else {
            root.appendChild(s);
        }
    }

    // Apply config to widget header + Google badge + FAB
    function applyConfig() {
        root.querySelectorAll('[data-qq-text]').forEach(el => {
            const k = el.dataset.qqText;
            if (C[k]) el.textContent = C[k];
        });
        const brand = root.querySelector('.qq-brand-name');
        if (brand && C.company) brand.textContent = C.company;
        const brandIcon = root.querySelector('.qq-brand-icon');
        if (brandIcon) {
            const logoUrl = (C.brandLogoUrl || '').trim();
            const logoW = parseInt(C.brandLogoWidth, 10) || 120;
            const logoH = parseInt(C.brandLogoHeight, 10) || 34;
            const hasBg = C.brandLogoHasBg === '1';
            const bgColor = (C.brandLogoBg || '#2c2a25').trim();
            const bgRadius = parseInt(C.brandLogoBgRadius, 10) || 10;
            if (logoUrl) {
                brandIcon.classList.add('has-logo');
                brandIcon.style.setProperty('--qq-logo-bg', hasBg ? bgColor : 'transparent');
                brandIcon.style.setProperty('--qq-logo-radius', (hasBg ? bgRadius : 0) + 'px');
                brandIcon.style.setProperty('--qq-logo-pad', hasBg ? '6px 10px' : '0');
                brandIcon.innerHTML = `<img class="qq-brand-logo" src="${logoUrl}" alt="${C.company || 'Brand'} logo" width="${logoW}" height="${logoH}" />`;
            } else {
                brandIcon.classList.remove('has-logo');
                brandIcon.style.removeProperty('--qq-logo-bg');
                brandIcon.style.removeProperty('--qq-logo-radius');
                brandIcon.style.removeProperty('--qq-logo-pad');
                brandIcon.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-2-2.2-3.3C12.9 5.5 12 5 11 5H6c-1 0-1.8.5-2.3 1.2L1 10"/><path d="M7 17l1-1h8l1 1"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>`;
            }
        }
        // Google badge + dynamic stars
        const rating = parseFloat(C.googleRating || '5.0');
        const gr = root.querySelector('[data-qq-text="googleRating"]');
        if (gr) gr.textContent = rating.toFixed(1);
        const gc = root.querySelector('[data-qq-text="googleReviewCount"]');
        if (gc && C.googleReviewCount) gc.textContent = C.googleReviewCount;
        // Dynamic stars in badge and trust bar
        const starStr = buildStars(rating);
        root.querySelectorAll('.qq-gbadge-stars').forEach(el => el.textContent = starStr);
        root.querySelectorAll('.qq-trust-stars').forEach(el => el.textContent = starStr);
        // Trust review text
        const tr = root.querySelector('[data-qq-text="trustRev"]');
        if (tr) tr.textContent = rating.toFixed(1);
    }

    function buildStars(r) {
        let s = '';
        const full = Math.floor(r);
        const half = r - full >= 0.3;
        for (let i = 0; i < full; i++) s += '\u2605';
        if (half) s += '\u2BEA';
        while (s.length < 5) s += '\u2606';
        return s;
    }

    function init() {
        const origFab = document.querySelector('#qq-fab');
        const origWidget = document.querySelector('#qq-widget');
        if (!origFab || !origWidget) return;

        // Detect admin preview mode (Appearance page)
        const isAdminPreview = !!document.getElementById('qq-app-preview-container');

        // ═══ Shadow DOM Isolation (only on public frontend) ═══
        if (!isAdminPreview && HTMLElement.prototype.attachShadow) {
            let host = document.getElementById('qq-shadow-host');
            if (!host) {
                host = document.createElement('div');
                host.id = 'qq-shadow-host';
                document.body.appendChild(host);
            }
            const shadow = host.shadowRoot || host.attachShadow({ mode: 'open' });
            while (shadow.firstChild) shadow.removeChild(shadow.firstChild);
            // Load widget CSS inside shadow root
            const link = document.createElement('link');
            link.rel = 'stylesheet'; link.href = CSS_URL;
            shadow.appendChild(link);
            // Clone dynamic admin styles if present
            const dyn = document.getElementById('qq-dynamic-styles');
            if (dyn) shadow.appendChild(dyn.cloneNode(true));
            // Move widget elements into shadow root
            shadow.appendChild(origFab);
            shadow.appendChild(origWidget);
            root = shadow;
        } else {
            // Admin preview or no Shadow DOM support
            root = document;
        }

        fab = root.querySelector('#qq-fab'); widget = root.querySelector('#qq-widget');

        // Apply widget position & FAB colors (only on public, not admin preview)
        if (!isAdminPreview) {
            const pos = C.wPosition || 'bottom-right';
            if(pos !== 'bottom-right'){
                widget.classList.add('qq-pos-' + pos);
                fab.classList.add('qq-pos-' + pos);
            }
            if(C.colorFab) { fab.style.setProperty('--qq-fab-bg', C.colorFab); }
            if(C.colorFabText) { fab.style.setProperty('--qq-fab-text', C.colorFabText); }
        }

        body = root.querySelector('#qq-body'); footer = root.querySelector('.qq-footer');
        if (!fab || !widget || !body) return;
        injectCriticalStyles();
        applyConfig();
        fab.addEventListener('click', toggle);
        root.querySelector('#qq-close')?.addEventListener('click', close);
        root.querySelector('#qq-reset')?.addEventListener('click', reset);
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && isOpen) close(); });
        // Don't close on outside click in admin preview (clicking controls would close the chat)
        if (!isAdminPreview) {
            document.addEventListener('mousedown', e => { if (isOpen) { const path = e.composedPath(); if (!path.includes(widget) && !path.includes(fab)) close(); } });
        }

        // Auto-open after delay (only on public pages)
        if (!isAdminPreview && C.autoOpenEnabled === '1') {
            const pagesMode = C.autoOpenPages || 'all';
            const isFront = WP ? qqConfig.isFrontPage : false;
            
            if (pagesMode === 'all' || (pagesMode === 'front' && isFront)) {
                const stopOnClose = C.autoOpenStopOnClose !== '0';
                const hasClosed = localStorage.getItem('qq_user_closed') === '1';
                const maxOpens = parseInt(C.autoOpenMax) || 0;
                const opens = parseInt(localStorage.getItem('qq_auto_opened_count') || '0');
                
                if (!(stopOnClose && hasClosed) && (maxOpens === 0 || opens < maxOpens)) {
                    const secs = parseInt(C.autoOpenSeconds) || 10;
                    autoOpenTimer = setTimeout(() => { 
                        if (!isOpen) {
                            open(); 
                            localStorage.setItem('qq_auto_opened_count', (opens + 1).toString());
                        }
                    }, secs * 1000);
                }
            }
        }
    }

    function toggle() { isOpen ? close() : open(); }
    function open() { isOpen = true; fab.classList.add('is-open'); widget.classList.remove('is-hidden'); widget.classList.add('is-visible'); if (!hasInit) { hasInit = true; go(); } }
    function close() {
        isOpen = false; fab.classList.remove('is-open'); widget.classList.remove('is-visible'); widget.classList.add('is-hidden');
        if (!document.getElementById('qq-app-preview-container')) localStorage.setItem('qq_user_closed', '1');
        // Track abandonment if not completed
        if (qqSteps.length && !qqSteps.includes('completed') && AJAX_URL) {
            try { const fd = new FormData(); fd.append('action','qq_track_abandon'); fd.append('steps', JSON.stringify(qqSteps)); fetch(AJAX_URL, {method:'POST',body:fd}); } catch(e){}
        }
    }
    function reset() {
        // Track abandonment before resetting
        if (qqSteps.length && !qqSteps.includes('completed') && AJAX_URL) {
            try { const fd = new FormData(); fd.append('action','qq_track_abandon'); fd.append('steps', JSON.stringify(qqSteps)); navigator.sendBeacon ? navigator.sendBeacon(AJAX_URL, fd) : fetch(AJAX_URL, {method:'POST',body:fd}); } catch(e){}
        }
        const cp = widget.querySelector('.qq-confirm'); if (cp) cp.remove(); body.innerHTML = ''; body.style.display = ''; if (footer) footer.style.display = ''; qqSteps.length = 0; hasInit = true; go();
    }
    // Also track on page unload (user navigates away)
    window.addEventListener('beforeunload', function() {
        if (qqSteps.length && !qqSteps.includes('completed') && AJAX_URL) {
            try { const fd = new FormData(); fd.append('action','qq_track_abandon'); fd.append('steps', JSON.stringify(qqSteps)); navigator.sendBeacon ? navigator.sendBeacon(AJAX_URL, fd) : fetch(AJAX_URL, {method:'POST',body:fd,keepalive:true}); } catch(e){}
        }
    });
    function trackStep(s) { if (!qqSteps.includes(s)) qqSteps.push(s); }

    // Expose open/close globally so external buttons ([qq_button] shortcode) can trigger the chat
    window.qqOpenChat = function() { if (fab && widget) open(); };
    window.qqCloseChat = function() { if (fab && widget) close(); };
    window.qqToggleChat = function() { if (fab && widget) toggle(); };

    // Auto-bind: any element with class "qq-open-chat" opens the chatbot on click
    document.addEventListener('click', function(e) {
        const trigger = e.target.closest('.qq-open-chat');
        if (trigger) { e.preventDefault(); if (fab && widget) open(); }
    });

    // Spinner: picks a random variant so messages feel natural
    function spin(arr) { return arr[Math.floor(Math.random() * arr.length)]; }
    // msg: uses the admin-configured message as one variant alongside alternatives
    function msg(cfgVal, alts) {
        const base = cfgVal || alts[0];
        const pool = [base, ...alts.filter(a => a !== base)];
        return pool[Math.floor(Math.random() * pool.length)];
    }

    async function go() { trackStep('opened'); await typ(); bot(msg(C.welcome, ["Hi, I'm Amy, I'm here to help you get an online quote. Please choose from the options below.", "Welcome! I'm Amy, your booking assistant. How can I help you today?", "Hello! I'm Amy. Let me help you get a quick quote \u2014 just pick a service to get started."])); await delay(P); menu(); }

    // Icons for service types
    const ICONS = {
        airport: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>`,
        p2p: PIN,
        hourly: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`,
        event: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`,
        call: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>`,
    };
    const COLORS = { airport: 'airport', p2p: 'point-to-point', hourly: 'hourly', event: 'special-event', call: 'call' };

    const DEF_SERVICES = [
        { id: 'airport', name: 'Airport Ride', sub: 'DCA \u00b7 IAD \u00b7 BWI', visible: true, flow: 'airport' },
        { id: 'p2p', name: 'City Transfer', sub: 'Door to door, any distance', visible: true, flow: 'p2p' },
        { id: 'hourly', name: 'Hourly Charter', sub: 'Minimum 2 hrs \u00b7 full flexibility', visible: true, flow: 'hourly' },
        { id: 'event', name: 'Special Occasion', sub: 'Weddings, galas, corporate events', visible: true, flow: 'event' },
        { id: 'call', name: 'Speak with Us', sub: 'Connect directly with our team', visible: true, flow: 'call' },
    ];

    function getServices() {
        if (WP && qqConfig.services && qqConfig.services.length) return qqConfig.services;
        const s = C.services; if (s && s.length) return s;
        return DEF_SERVICES;
    }

    function menu() {
        trackStep('menu');
        const isMobile = window.innerWidth <= 768;
        const services = getServices().filter(s => s.visible !== false && (s.flow !== 'call' || isMobile));
        const w = mk('div', 'qq-service-grid');
        w.style.cssText = 'display:grid;grid-template-columns:1fr 1fr;gap:10px';
        // Icon background & stroke color per service type
        const IC = {
            airport: { bg:'linear-gradient(145deg,rgba(200,169,78,0.18),rgba(200,169,78,0.06))', border:'rgba(200,169,78,0.25)', color:'#7c6b3a' },
            p2p:     { bg:'linear-gradient(145deg,rgba(139,117,66,0.18),rgba(139,117,66,0.06))', border:'rgba(139,117,66,0.25)', color:'#8b7542' },
            hourly:  { bg:'linear-gradient(145deg,rgba(107,138,94,0.22),rgba(107,138,94,0.06))', border:'rgba(107,138,94,0.25)', color:'#5a7a4e' },
            event:   { bg:'linear-gradient(145deg,rgba(166,140,60,0.18),rgba(166,140,60,0.06))', border:'rgba(166,140,60,0.25)', color:'#a68c3c' },
            call:    { bg:'linear-gradient(145deg,rgba(156,122,80,0.18),rgba(156,122,80,0.06))', border:'rgba(156,122,80,0.25)', color:'#9c7a50' },
        };
        services.forEach((o, idx) => {
            const c = mk('button', 'qq-service-card');
            c.type = 'button';
            if (o.flow === 'call') c.classList.add('call-mobile-only');
            // Card styling inline — prevents dark borders from theme interference
            c.style.cssText = `display:flex;flex-direction:column;align-items:center;text-align:center;gap:8px;padding:18px 12px 16px;background:#f9f6f1;border:1px solid rgba(180,160,120,0.15);border-radius:12px;cursor:pointer;font-family:var(--qq-font,'Outfit',sans-serif);position:relative;overflow:hidden;-webkit-tap-highlight-color:transparent;animation:qq-sc-enter 0.45s cubic-bezier(0.16,1,0.3,1) both;animation-delay:${0.08 * idx}s;transition:all 0.2s cubic-bezier(0.4,0,0.2,1)`;
            const icon = ICONS[o.flow] || ICONS.p2p;
            const desc = o.sub || '';
            const ic = IC[o.flow] || IC.p2p;
            c.innerHTML = `<div class="qq-sc-icon-wrap" style="width:48px;height:48px;min-width:48px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-bottom:2px"><span class="qq-sc-icon qq-sc-icon--${o.flow || 'p2p'}" style="width:48px;height:48px;min-width:48px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:${ic.bg};border:1px solid ${ic.border};color:${ic.color}">${icon}</span></div><div class="qq-sc-content" style="display:flex;flex-direction:column;gap:2px;min-width:0"><span class="qq-sc-title" style="font-size:13px;font-weight:700;color:#2c2a25;line-height:1.3">${o.name}</span>${desc ? '<span class="qq-sc-desc" style="font-size:10.5px;color:#7a7568;line-height:1.35">' + desc + '</span>' : ''}</div>`;
            // Force SVG sizing inside icon
            const svgs = c.querySelectorAll('.qq-sc-icon svg');
            svgs.forEach(svg => { svg.style.cssText = 'width:22px;height:22px;max-width:22px;max-height:22px;flex-shrink:0'; });
            // Hover effects via JS since inline styles override CSS hover
            c.addEventListener('mouseenter', () => { c.style.borderColor = 'rgba(200,169,78,0.4)'; c.style.background = '#f3efe7'; c.style.transform = 'translateY(-3px)'; c.style.boxShadow = '0 8px 24px rgba(200,169,78,0.12)'; });
            c.addEventListener('mouseleave', () => { c.style.borderColor = 'rgba(180,160,120,0.15)'; c.style.background = '#f9f6f1'; c.style.transform = ''; c.style.boxShadow = ''; });
            c.addEventListener('click', () => {
                w.remove(); usr(o.name); trackStep('service_' + o.flow);
                if (o.flow === 'airport') airportFlow(); else if (o.flow === 'p2p') p2pFlow(); else if (o.flow === 'hourly') hourlyFlow(); else if (o.flow === 'event') eventFlow(); else if (o.flow === 'call') callFlow(); else p2pFlow();
            });
            w.appendChild(c);
        });
        body.appendChild(w); scr();
    }

    /* ═══ CALL US ═══ */
    async function callFlow() {
        await typ(); bot(C.callMsg || "We'd love to hear from you!"); await delay(P);
        const phone = C.phone || '(571) 775-1632';
        const phoneHref = buildPhoneHref(phone);
        const email = C.email || 'info@limoluxury.com';
        const card = mk('div', 'qq-contact-card');
        card.innerHTML = `<p class="qq-contact-label">Give us a call</p><a class="qq-contact-phone" href="${phoneHref}"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>${phone}</a><p class="qq-contact-divider">or email</p><a class="qq-contact-email" href="mailto:${email}">${email}</a>`;
        body.appendChild(card); scr();
    }

    /* ═══ AIRPORT ═══ */
    async function airportFlow() {
        const d = { type: 'Airport Transfer', _serviceType: 'airport' };
        await typ(); bot(msg(C.airportQ, ['Great choice. Which airport will you be using?', 'Perfect! What airport are you flying from?', 'Excellent. Which airport do you need service for?'])); await delay(P);
        const airportOpts = (C.airports || 'Reagan (DCA),Dulles (IAD),BWI,Other').split(',').map(s => s.trim()).filter(Boolean);
        d.airport = await chips(airportOpts); usr(d.airport);
        await typ(); bot(msg(C.dirQ, ['Got it. Will you be heading to the airport or arriving from it?', 'Are you traveling to or from the airport?', 'Will this be a pickup or drop-off at the airport?'])); await delay(P);
        const dirOpts = (C.dirOpts || 'To Airport,From Airport').split(',').map(s => s.trim()).filter(Boolean);
        d.dir = await chips(dirOpts); usr(d.dir);
        const isTo = d.dir === dirOpts[0];
        await typ(); bot(isTo ? (msg(C.pickupTo, ['Perfect. Please enter your pickup location below.', 'Great. Where should we pick you up?', 'Where would you like us to come get you?'])) : (msg(C.pickupFrom, ['Noted. Where would you like to be dropped off?', 'Where are we taking you from the airport?', 'What is your destination address?']))); await delay(P);
        d.address = await addrInput(); usr(d.address);
        d.pickup = isTo ? d.address : d.airport;
        d.dropoff = isTo ? d.airport : d.address;
        await commonTripFlow(d);
    }

    /* ═══ POINT-TO-POINT ═══ */
    async function p2pFlow() {
        const d = { type: 'Point-to-Point', _serviceType: 'p2p' };
        await typ(); bot(msg(C.p2pPickup, ["Let's set up your ride. Please enter your pickup location.", "Where should we pick you up?", "Let's get started \u2014 what's your pickup address?"])); await delay(P);
        d.pickup = await addrInput(); usr(d.pickup);
        await typ(); bot(msg(C.p2pDest, ['And where would you like to go?', "What's your destination?", 'Where are you heading to?'])); await delay(P);
        d.dropoff = await addrInput(); usr(d.dropoff);
        await commonTripFlow(d);
    }

    /* ═══ HOURLY ═══ */
    async function hourlyFlow() {
        const d = { type: 'Hourly / As-Directed', _serviceType: 'hourly' };
        await typ(); bot(msg(C.hourlyPickup, ["Let's get started. Where should we pick you up?", "Where would you like us to meet you?", "What's the pickup address for your service?"])); await delay(P);
        d.pickup = await addrInput(); usr(d.pickup);
        await typ(); bot(msg(C.hourlyDropoff, ['And where would you like to be dropped off at the end of service?', 'Where should we take you at the end?', "What's the final drop-off location?"])); await delay(P);
        d.dropoff = await addrInput(); usr(d.dropoff);
        await typ(); bot(msg(C.hourlyDateQ, ['When would you like to schedule the service?', 'What date works best for you?', 'When do you need us?'])); await delay(P);
        d.date = await cal(); usr(d.date);
        await typ(); bot(msg(C.timeQ, ['What time should we arrive?', 'What pickup time works for you?', 'When should we be there?'])); await delay(P);
        d.time = await timePick(); usr(d.time);
        await typ(); bot(msg(C.hourlyHoursQ, ['How many hours of service will you need?', 'How long will you need the vehicle?', 'How many hours should we reserve?'])); await delay(P);
        d.hours = await hoursCounter(); usr(`${d.hours} hour${d.hours > 1 ? 's' : ''}`);
        await typ(); bot(msg(C.paxQ, ['How many passengers will be riding?', 'How many guests will be joining?', 'How many people in your group?'])); await delay(P);
        d.pax = await paxCounter(); usr(`${d.pax} passenger${d.pax > 1 ? 's' : ''}`);
        await askExtraQuestions(d);
        await typ(); bot(msg(C.vehQ, ["Now let's select your vehicle. Don't worry, you can always adjust this later.", "Time to pick your ride! You can change this anytime.", "Choose a vehicle below \u2014 we'll help you find the best fit."])); await delay(P);
        d.vehicle = await vehCards(d.pax, d); usr(d.vehicle);
        d.trip = 'One Way';
        await finalize(d);
    }

    /* ═══ SPECIAL EVENT ═══ */
    async function eventFlow() {
        const d = { type: 'Other Service', _serviceType: 'event' };
        await typ(); bot(msg(C.eventTypeQ, ['What type of occasion are we planning for?', 'What kind of event do you have coming up?', 'Tell us about your occasion — what type of event is it?'])); await delay(P);
        const EVT_ICONS = [
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`,
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`,
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>`,
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2h8l-1 7H9L8 2z"/><path d="M12 9v4"/><path d="M7 17h10"/><path d="M12 13a4 4 0 0 0 4 4H8a4 4 0 0 0 4-4z"/></svg>`,
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`,
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>`,
            `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>`,
        ];
        const evtStr = C.events || 'Wedding:Ceremony reception & more,Prom:Arrive in style,Graduation:Cap gown & a great ride,Concert:Venue drop-off & pickup,Wine / Brewery Tour:Full-day as-directed,Night Out:Safe stylish stress-free,Corporate Event:Conferences galas meetings,Other:Tell us what you need';
        const events = evtStr.split(',').map((s, i) => { const p = s.split(':'); return { t: p[0]?.trim() || 'Event', d: p[1]?.trim() || '', i: EVT_ICONS[i % EVT_ICONS.length], c: 'special-event' }; }).filter(e => e.t);
        const evtChoice = await showEventCards(events); usr(evtChoice);
        d.eventType = evtChoice;
        await typ(); bot(msg(C.eventPickup, ['Where should we meet you for pickup?', 'Where would you like us to pick you up?', "What's the pickup address for the event?"])); await delay(P);
        d.pickup = await addrInput(); usr(d.pickup);
        await typ(); bot(msg(C.eventDest, ['And where is the destination?', 'Where is the event taking place?', "What's the event venue address?"])); await delay(P);
        d.dropoff = await addrInput(); usr(d.dropoff);
        await typ(); bot(msg(C.eventDateQ, ['When is the occasion taking place?', 'What date is the event?', 'When should we plan for?'])); await delay(P);
        d.date = await cal(); usr(d.date);
        await typ(); bot(msg(C.timeQ, ['What time should we arrive?', 'What pickup time works for you?', 'When should we be there?'])); await delay(P);
        d.time = await timePick(); usr(d.time);
        await typ(); bot(msg(C.hourlyHoursQ, ['How many hours of service will you need?', 'How long will you need the vehicle?', 'How many hours should we reserve?'])); await delay(P);
        d.hours = await hoursCounter(); usr(`${d.hours} hour${d.hours > 1 ? 's' : ''}`);
        await typ(); bot(msg(C.paxQ, ['How many passengers will be riding?', 'How many guests will be joining?', 'How many people in your group?'])); await delay(P);
        d.pax = await paxCounter(); usr(`${d.pax} passenger${d.pax > 1 ? 's' : ''}`);
        await askExtraQuestions(d);
        await typ(); bot(msg(C.vehQ, ["Now let's select your vehicle. Don't worry, you can always adjust this later.", "Time to pick your ride! You can change this anytime.", "Choose a vehicle below \u2014 we'll help you find the best fit."])); await delay(P);
        d.vehicle = await vehCards(d.pax, d); usr(d.vehicle);
        d.trip = 'Event';
        await finalize(d);
    }

    function showEventCards(events) {
        return new Promise(r => {
            const w = mk('div', 'qq-options');
            events.forEach(o => {
                const c = mk('div', 'qq-option-card'); c.setAttribute('role', 'button'); c.tabIndex = 0;
                c.innerHTML = `<div class="qq-option-icon ${o.c}">${o.i}</div><div class="qq-option-text"><div class="qq-option-title">${o.t}</div><div class="qq-option-desc">${o.d}</div></div><svg class="qq-option-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>`;
                c.addEventListener('click', () => { w.remove(); r(o.t); });
                w.appendChild(c);
            });
            body.appendChild(w); scr();
        });
    }

    /* ═══ SHARED: trip type → combined date/time form → pax → vehicle → finalize ═══ */
    async function commonTripFlow(d) {
        await typ(); bot(msg(C.tripQ, ['Will this be a one-way trip or round trip?', 'One way or round trip for this ride?', 'Do you need a one-way transfer or round trip?'])); await delay(P);
        const tripOpts = (C.tripOpts || 'One Way,Round Trip').split(',').map(s => s.trim()).filter(Boolean);
        d.trip = await chips(tripOpts); usr(d.trip); trackStep('trip_type');
        const isRT = d.trip === tripOpts[1];
        await typ(); bot(isRT ? (msg(C.returnDateQ, ['Please select your departure and return dates below.', 'Pick your travel and return dates.', 'Choose your outbound and return dates.'])) : (msg(C.dateQ, ['When would you like to travel?', 'What date works best for your trip?', 'When are you planning to travel?']))); await delay(P);
        const dates = await tripDatesForm(isRT);
        d.date = dates.depDate; d.time = dates.depTime;
        if (isRT) { d.returnDate = dates.retDate; d.returnTime = dates.retTime; }
        usr(isRT ? `${d.date} ${d.time} → ${d.returnDate} ${d.returnTime}` : `${d.date} at ${d.time}`); trackStep('dates');
        await typ(); bot(msg(C.paxQ, ['How many passengers will be riding?', 'How many guests will be joining?', 'How many people in your group?'])); await delay(P);
        d.pax = await paxCounter(); usr(`${d.pax} passenger${d.pax > 1 ? 's' : ''}`); trackStep('passengers');
        await askExtraQuestions(d);
        await typ(); bot(msg(C.vehQ, ["Now let's select your vehicle. Don't worry, you can always adjust this later.", "Time to pick your ride! You can change this anytime.", "Choose a vehicle below \u2014 we'll help you find the best fit."])); await delay(P);
        d.vehicle = await vehCards(d.pax, d); usr(d.vehicle); trackStep('vehicle');
        await finalize(d);
    }

    /* ═══ Combined Trip Dates Form (calendar + time in one card) ═══ */
    function tripDatesForm(isRoundTrip) {
        return new Promise(resolve => {
            const MN = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            const MS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const now = new Date(); const todayKey = `${now.getFullYear()}-${now.getMonth()}-${now.getDate()}`;
            const result = { depDate: null, depTime: null, retDate: null, retTime: null };
            const form = mk('div', 'qq-trip-form');

            // Tabs
            let tabsHTML = '<div class="qq-tf-tabs"><button class="qq-tf-tab active" data-tab="dep">' + (C.tabDeparture || 'Departure') + '</button>';
            if (isRoundTrip) tabsHTML += '<button class="qq-tf-tab" data-tab="ret">' + (C.tabReturn || 'Return') + '</button>';
            tabsHTML += '</div>';

            // Build panels
            form.innerHTML = tabsHTML + '<div class="qq-tf-panel active" id="qq-tf-dep"></div>'
                + (isRoundTrip ? '<div class="qq-tf-panel" id="qq-tf-ret"></div>' : '')
                + '<div class="qq-tf-status"><div class="qq-tf-status-item"><span class="pending" id="qq-st-dep">○</span> ' + (C.tabDeparture || 'Departure') + '</div>'
                + (isRoundTrip ? '<div class="qq-tf-status-item"><span class="pending" id="qq-st-ret">○</span> ' + (C.tabReturn || 'Return') + '</div>' : '')
                + '</div><div class="qq-tf-confirm"><button disabled id="qq-tf-go">' + (C.btnConfirm || 'CONFIRM') + '</button></div>';

            // Hide badge + footer to free space for form
            const badge = root.querySelector('#qq-google-badge');
            if (badge) badge.style.display = 'none';
            const ftr = root.querySelector('.qq-footer');
            if (ftr) ftr.style.display = 'none';

            body.appendChild(form);
            scr(); setTimeout(scr, 100); setTimeout(scr, 300);

            // Tab switching
            form.querySelectorAll('.qq-tf-tab').forEach(tab => tab.addEventListener('click', () => {
                form.querySelectorAll('.qq-tf-tab').forEach(t => t.classList.remove('active'));
                form.querySelectorAll('.qq-tf-panel').forEach(p => p.classList.remove('active'));
                tab.classList.add('active');
                form.querySelector('#qq-tf-' + tab.dataset.tab).classList.add('active');
                setTimeout(scr, 50);
            }));

            function buildTimeRow() {
                let h = '<div class="qq-tf-time"><span class="qq-tf-time-label">Time</span>';
                h += '<select class="qq-time-select qq-tf-hr">';
                for (let i = 1; i <= 12; i++) h += '<option' + (i === 9 ? ' selected' : '') + '>' + i + '</option>';
                h += '</select><span class="qq-time-sep">:</span><select class="qq-time-select qq-tf-min">';
                for (let m = 0; m < 60; m += 5) { const v = String(m).padStart(2, '0'); h += '<option>' + v + '</option>'; }
                h += '</select><select class="qq-time-select qq-tf-ap"><option>AM</option><option>PM</option></select></div>';
                return h;
            }

            function buildCalendar(container, onSelect) {
                let yr = now.getFullYear(), mo = now.getMonth();
                function draw() {
                    const f = new Date(yr, mo, 1).getDay(), dim = new Date(yr, mo + 1, 0).getDate();
                    let h = '<div class="qq-cal-header"><button class="qq-cal-nav" data-d="-1">←</button><span class="qq-cal-title">' + MN[mo] + ' ' + yr + '</span><button class="qq-cal-nav" data-d="1">→</button></div><div class="qq-cal-grid">';
                    ['SU', 'MO', 'TU', 'WE', 'TH', 'FR', 'SA'].forEach(d => h += '<span class="qq-cal-dow">' + d + '</span>');
                    for (let i = 0; i < f; i++) h += '<span class="qq-cal-day is-empty"></span>';
                    for (let d = 1; d <= dim; d++) {
                        const past = new Date(yr, mo, d) < new Date(now.getFullYear(), now.getMonth(), now.getDate());
                        const today = yr + '-' + mo + '-' + d === todayKey;
                        h += '<button class="qq-cal-day' + (past ? ' is-disabled' : '') + (today ? ' is-today' : '') + '" data-d="' + d + '">' + d + '</button>';
                    }
                    h += '</div>';
                    container.innerHTML = h + buildTimeRow();
                    container.querySelectorAll('.qq-cal-nav').forEach(b => b.addEventListener('click', e => { e.stopPropagation(); mo += +b.dataset.d; if (mo > 11) { mo = 0; yr++; } if (mo < 0) { mo = 11; yr--; } draw(); }));
                    container.querySelectorAll('.qq-cal-day:not(.is-disabled):not(.is-empty)').forEach(b => b.addEventListener('click', () => {
                        container.querySelectorAll('.qq-cal-day').forEach(d => d.classList.remove('is-today'));
                        b.classList.add('is-today');
                        const dateStr = MS[mo] + ' ' + b.dataset.d + ', ' + yr;
                        const hr = container.querySelector('.qq-tf-hr').value;
                        const mn = container.querySelector('.qq-tf-min').value;
                        const ap = container.querySelector('.qq-tf-ap').value;
                        onSelect(dateStr, hr + ':' + mn + ' ' + ap);
                    }));
                    // Also listen to time changes
                    container.querySelectorAll('.qq-tf-hr,.qq-tf-min,.qq-tf-ap').forEach(sel => sel.addEventListener('change', () => {
                        const active = container.querySelector('.qq-cal-day.is-today');
                        if (active && active.dataset.d) {
                            const dateStr = MS[mo] + ' ' + active.dataset.d + ', ' + yr;
                            const hr = container.querySelector('.qq-tf-hr').value;
                            const mn = container.querySelector('.qq-tf-min').value;
                            const ap = container.querySelector('.qq-tf-ap').value;
                            onSelect(dateStr, hr + ':' + mn + ' ' + ap);
                        }
                    }));
                }
                draw();
            }

            function checkReady() {
                const depOk = result.depDate && result.depTime;
                const retOk = !isRoundTrip || (result.retDate && result.retTime);
                const btn = form.querySelector('#qq-tf-go');
                btn.disabled = !(depOk && retOk);
            }

            // Build departure calendar
            buildCalendar(form.querySelector('#qq-tf-dep'), function (date, time) {
                result.depDate = date; result.depTime = time;
                const st = form.querySelector('#qq-st-dep'); if (st) { st.textContent = '✓'; st.className = 'check'; }
                checkReady();
                // Auto-switch to return tab
                if (isRoundTrip && !result.retDate) {
                    const retTab = form.querySelector('[data-tab="ret"]');
                    if (retTab) retTab.click();
                }
            });

            // Build return calendar
            if (isRoundTrip) {
                buildCalendar(form.querySelector('#qq-tf-ret'), function (date, time) {
                    result.retDate = date; result.retTime = time;
                    const st = form.querySelector('#qq-st-ret'); if (st) { st.textContent = '✓'; st.className = 'check'; }
                    checkReady();
                });
            }

            // Confirm button
            form.querySelector('#qq-tf-go').addEventListener('click', () => {
                form.remove();
                if (badge) badge.style.display = '';
                if (ftr) ftr.style.display = '';
                resolve(result);
            });
            scr();
        });
    }

    /* ═══ EXTRA QUESTIONS (from admin config) ═══ */
    async function askExtraQuestions(d) {
        const eqs = WP ? (qqConfig.extraQs || []) : JSON.parse(localStorage.getItem('qq_extraQs') || '[]');
        if (!eqs.length) return;
        if (!d.extra) d.extra = {};
        for (let i = 0; i < eqs.length; i++) {
            const eq = eqs[i];
            if (!eq.question) continue;
            await typ(); bot(eq.question); await delay(P);
            let ans;
            if (eq.type === 'chips' && eq.opts) {
                const opts = eq.opts.split(',').map(s => s.trim()).filter(Boolean);
                if (opts.length) { ans = await chips(opts); } else { ans = await inputRow('Type your answer...', 'text'); }
            } else {
                ans = await inputRow('Type your answer...', 'text');
            }
            usr(ans);
            d.extra[eq.question] = ans;

            // Conditional logic for Discounts/Promo:
            // If the user answers 'No' (or 'No thanks') to a question, 
            // and the very next question is asking for a 'code' or 'código', skip the next question.
            const aLow = ans.toLowerCase();
            if (aLow === 'no' || aLow === 'no thanks' || aLow === 'no, gracias' || aLow === 'no gracias') {
                if (i + 1 < eqs.length) {
                    const nextQ = eqs[i+1].question.toLowerCase();
                    if (nextQ.includes('code') || nextQ.includes('código') || nextQ.includes('codigo')) {
                        i++; // skip the next question asking for the code
                    }
                }
            }
        }
    }

    /* ═══ SHARED: name → email → phone → send → redirect ═══ */
    async function finalize(d) {
        await typ(); bot(msg(C.nameQ, ["You're almost there! What name should we put on your quote?", "Just a few more details. What's your name?", "We're nearly done! Who should we address the quote to?"])); await delay(P);
        d.name = await nameInput('Your full name'); usr(d.name); trackStep('name');
        const emailQ = (msg(C.emailQ, ['Thanks, {name}! Where should we send your personalized quote?', 'Great, {name}! What email should we send the quote to?', 'Almost done, {name}! Please share your email for the quote.'])).replace('{name}', d.name.split(' ')[0]);
        await typ(); bot(emailQ); await delay(P);
        d.email = await emailInput('you@email.com'); usr(d.email); trackStep('email');
        await typ(); bot(msg(C.phoneQ, ['Last step — please share a phone number so we can confirm your trip details.', 'Finally, a phone number so we can reach you about your booking.', 'One last thing — what phone number can we contact you at?'])); await delay(P);
        const phoneBadgeText = C.badgePhone || '';
        if (phoneBadgeText) badge(phoneBadgeText);
        d.phone = await phoneInputWithOptin(); usr(d.phone); trackStep('phone');
        trackStep('completed');
        const confirmMsg = (msg(C.confirmMsg, ['All set, {name}! Your quote request has been submitted. Our team will follow up shortly with confirmed pricing.', 'Thank you, {name}! We received your request and will get back to you with pricing soon.', 'Perfect, {name}! Your booking request is in. Expect a response from our team shortly.'])).replace('{name}', d.name.split(' ')[0]);
        await typ(); bot(confirmMsg);
        console.log('[QQ] Booking:', d);
        // Send email via wp_mail
        if (AJAX_URL) {
            try {
                const fd = new FormData(); fd.append('action', 'lcb_send_booking'); fd.append('booking', JSON.stringify(d)); fd.append('steps', JSON.stringify(qqSteps));
                fetch(AJAX_URL, { method: 'POST', body: fd });
            } catch (e) { console.warn('[QQ] Email send failed:', e); }
        }
        // PRO: Google Analytics
        if (C.gaEnabled === '1' && typeof gtag === 'function') {
            gtag('event', 'generate_lead', { event_category:'booking', event_label:d.type, value:1, currency:'USD', vehicle:d.vehicle, trip_type:d.trip||d.eventType||'' });
        }
        // Redirect or show confirm page
        const redirectUrl = (C.redirectUrl || '').trim();
        if (redirectUrl) {
            await delay(1500);
            window.location.href = redirectUrl;
        } else {
            await delay(3000);
            showConfirmPage(d);
        }
    }

    /* ═══ COMPONENTS ═══ */
    function typ() { return new Promise(r => { const e = mk('div', 'qq-bubble qq-bubble-bot qq-bubble-with-avatar'); e.style.cssText='display:flex;flex-direction:row;align-items:flex-start;gap:10px;background:transparent;border:none;padding:0'; e.innerHTML = `<img class="qq-avatar" src="${AVATAR_URL}" alt="Amy" style="width:40px;height:40px;min-width:40px;max-width:40px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid var(--qq-gold);display:block" /><div class="qq-typing" style="background:var(--qq-bubble-bot-bg);border:1px solid var(--qq-bubble-bot-border);border-radius:4px 18px 18px 18px;padding:13px 17px"><span class="qq-typing-dot"></span><span class="qq-typing-dot"></span><span class="qq-typing-dot"></span></div>`; body.appendChild(e); scr(); setTimeout(() => { e.remove(); r(); }, TD); }); }
    function bot(h) { const e = mk('div', 'qq-bubble qq-bubble-bot qq-bubble-with-avatar'); e.style.cssText='display:flex;flex-direction:row;align-items:flex-start;gap:10px;background:transparent;border:none;padding:0'; e.innerHTML = `<img class="qq-avatar" src="${AVATAR_URL}" alt="Amy" style="width:40px;height:40px;min-width:40px;max-width:40px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid var(--qq-gold);display:block" /><p class="qq-bubble-text" style="background:var(--qq-bubble-bot-bg);border:1px solid var(--qq-bubble-bot-border);border-radius:4px 18px 18px 18px;padding:13px 17px;flex:1;min-width:0">${h}</p>`; body.appendChild(e); scr(); }
    function usr(t) { const e = mk('div', 'qq-bubble qq-bubble-user'); e.innerHTML = `<p class="qq-bubble-text">${t}</p>`; body.appendChild(e); scr(); }
    function badge(h) { const e = mk('div', 'qq-info-badge'); e.innerHTML = `<span class="qq-info-badge-icon">✓</span><span class="qq-info-badge-text">${h}</span>`; body.appendChild(e); scr(); }

    function chips(labels) { return new Promise(r => { const c = mk('div', 'qq-chips'); labels.forEach(l => { const b = document.createElement('button'); b.className = 'qq-chip'; b.type = 'button'; b.textContent = l; b.addEventListener('click', () => { c.remove(); r(l); }); c.appendChild(b); }); body.appendChild(c); scr(); }); }

    function addrInput() {
        return new Promise(r => {
            const w = mk('div', 'qq-address-input-wrap'); const inp = document.createElement('input');
            inp.type = 'text'; inp.className = 'qq-address-input'; inp.placeholder = 'Enter address, city, or airport...'; inp.autocomplete = 'off';
            w.appendChild(inp); body.appendChild(w); scr(); setTimeout(() => inp.focus(), 50);
            let list = null, debounce = null;
            const useGoogle = typeof google !== 'undefined' && google.maps && google.maps.places;
            const acService = useGoogle ? new google.maps.places.AutocompleteService() : null;

            inp.addEventListener('input', () => {
                const q = inp.value.trim(); if (list) { list.remove(); list = null; } if (q.length < 2) return;
                clearTimeout(debounce);
                debounce = setTimeout(() => {
                    if (acService) {
                        acService.getPlacePredictions({ input: q, types: ['geocode', 'establishment'], componentRestrictions: { country: 'us' } }, function (preds, status) {
                            if (status !== 'OK' || !preds || !preds.length) return;
                            list = mk('div', 'qq-autocomplete-list');
                            preds.slice(0, 5).forEach(p => {
                                const it = mk('div', 'qq-autocomplete-item');
                                const main = p.structured_formatting.main_text || p.description;
                                const sec = p.structured_formatting.secondary_text || '';
                                it.innerHTML = `${PIN}<div><div class="qq-autocomplete-name">${main}</div><div class="qq-autocomplete-sub">${sec}</div></div>`;
                                it.addEventListener('click', () => { w.remove(); r(p.description); });
                                list.appendChild(it);
                            });
                            w.appendChild(list); scr();
                        });
                    } else {
                        const ql = q.toLowerCase();
                        const m = ADDRS.filter(a => a.name.toLowerCase().includes(ql) || a.sub.toLowerCase().includes(ql)).slice(0, 5); if (!m.length) return;
                        list = mk('div', 'qq-autocomplete-list'); m.forEach(a => { const it = mk('div', 'qq-autocomplete-item'); it.innerHTML = `${PIN}<div><div class="qq-autocomplete-name">${a.name}</div><div class="qq-autocomplete-sub">${a.sub}</div></div>`; it.addEventListener('click', () => { w.remove(); r(a.name); }); list.appendChild(it); }); w.appendChild(list); scr();
                    }
                }, 250);
            });
            inp.addEventListener('keydown', e => { if (e.key === 'Enter' && inp.value.trim()) { w.remove(); r(inp.value.trim()); } });
        });
    }

    function cal() {
        return new Promise(r => {
            const now = new Date(); let yr = now.getFullYear(), mo = now.getMonth(); const tk = `${now.getFullYear()}-${now.getMonth()}-${now.getDate()}`;
            const c = mk('div', 'qq-calendar'); body.appendChild(c);
            const MN = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            const MS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            (function draw() {
                const f = new Date(yr, mo, 1).getDay(), dim = new Date(yr, mo + 1, 0).getDate();
                let h = `<div class="qq-cal-header"><button class="qq-cal-nav" data-d="-1">←</button><span class="qq-cal-title">${MN[mo]} ${yr}</span><button class="qq-cal-nav" data-d="1">→</button></div><div class="qq-cal-grid">`;
                ['SU', 'MO', 'TU', 'WE', 'TH', 'FR', 'SA'].forEach(d => h += `<span class="qq-cal-dow">${d}</span>`);
                for (let i = 0; i < f; i++)h += `<span class="qq-cal-day is-empty"></span>`;
                for (let d = 1; d <= dim; d++) { const past = new Date(yr, mo, d) < new Date(now.getFullYear(), now.getMonth(), now.getDate()); const today = `${yr}-${mo}-${d}` === tk; h += `<button class="qq-cal-day${past ? ' is-disabled' : ''}${today ? ' is-today' : ''}" data-d="${d}">${d}</button>`; }
                h += '</div>'; c.innerHTML = h;
                c.querySelectorAll('.qq-cal-nav').forEach(b => b.addEventListener('click', e => { e.stopPropagation(); mo += +b.dataset.d; if (mo > 11) { mo = 0; yr++; } if (mo < 0) { mo = 11; yr--; } draw(); }));
                c.querySelectorAll('.qq-cal-day:not(.is-disabled):not(.is-empty)').forEach(b => b.addEventListener('click', () => { c.remove(); r(`${MS[mo]} ${b.dataset.d}, ${yr}`); })); scr();
            })();
        });
    }

    function timePick() {
        return new Promise(r => {
            const w = mk('div', 'qq-time-picker');
            const hS = document.createElement('select'); hS.className = 'qq-time-select'; for (let h = 1; h <= 12; h++) { const o = document.createElement('option'); o.value = h; o.textContent = h; if (h === 9) o.selected = true; hS.appendChild(o); }
            const sep = mk('span', 'qq-time-sep'); sep.textContent = ':';
            const mS = document.createElement('select'); mS.className = 'qq-time-select'; for (let m = 0; m < 60; m += 5) { const v = String(m).padStart(2, '0'); const o = document.createElement('option'); o.value = v; o.textContent = v; mS.appendChild(o); }
            const aS = document.createElement('select'); aS.className = 'qq-time-select';['AM', 'PM'].forEach(v => { const o = document.createElement('option'); o.value = v; o.textContent = v; aS.appendChild(o); });
            const btn = document.createElement('button'); btn.className = 'qq-set-btn'; btn.type = 'button'; btn.textContent = C.btnSet || 'SET';
            btn.addEventListener('click', () => { w.remove(); r(`${hS.value}:${mS.value} ${aS.value}`); });
            w.append(hS, sep, mS, aS, btn); body.appendChild(w); scr();
        });
    }

    function paxCounter() {
        return new Promise(r => {
            let n = 1; const w = mk('div', 'qq-passenger-counter');
            const lbl = mk('span', 'qq-pax-label'); lbl.textContent = C.lblPassengers || 'Passengers';
            const mi = document.createElement('button'); mi.className = 'qq-pax-btn'; mi.type = 'button'; mi.textContent = '−';
            const num = mk('span', 'qq-pax-count'); num.textContent = n;
            const pl = document.createElement('button'); pl.className = 'qq-pax-btn'; pl.type = 'button'; pl.textContent = '+';
            const btn = document.createElement('button'); btn.className = 'qq-set-btn'; btn.type = 'button'; btn.textContent = 'SET';
            mi.addEventListener('click', () => { if (n > 1) { n--; num.textContent = n; } });
            pl.addEventListener('click', () => { if (n < 50) { n++; num.textContent = n; } });
            btn.addEventListener('click', () => { w.remove(); r(n); });
            w.append(lbl, mi, num, pl, btn); body.appendChild(w); scr();
        });
    }

    function hoursCounter() {
        return new Promise(r => {
            let n = 4; const w = mk('div', 'qq-passenger-counter');
            const lbl = mk('span', 'qq-pax-label'); lbl.textContent = C.lblHours || 'Hours';
            const mi = document.createElement('button'); mi.className = 'qq-pax-btn'; mi.type = 'button'; mi.textContent = '−';
            const num = mk('span', 'qq-pax-count'); num.textContent = n;
            const pl = document.createElement('button'); pl.className = 'qq-pax-btn'; pl.type = 'button'; pl.textContent = '+';
            const btn = document.createElement('button'); btn.className = 'qq-set-btn'; btn.type = 'button'; btn.textContent = 'SET';
            mi.addEventListener('click', () => { if (n > 2) { n--; num.textContent = n; } });
            pl.addEventListener('click', () => { if (n < 24) { n++; num.textContent = n; } });
            btn.addEventListener('click', () => { w.remove(); r(n); });
            w.append(lbl, mi, num, pl, btn); body.appendChild(w); scr();
        });
    }

    function vehCards(minSeats, flowData) {
        return new Promise(r => {
            const pax = parseInt(minSeats, 10) || 1;
            const d = flowData || {};
            const serviceType = d._serviceType || 'p2p';

            // Determine if we should calculate dynamic prices
            const canCalcPrice = AJAX_URL && SHOW_PRICES && PRICING_ENABLED && (d.pickup || d.dropoff);

            if (canCalcPrice) {
                // Show loading spinner while calculating
                const loader = mk('div', 'qq-price-loader');
                loader.innerHTML = `<div style="text-align:center;padding:24px 0">
                    <div class="qq-typing" style="display:inline-flex;gap:6px;background:var(--qq-bubble-bot-bg,#f5f2ec);border:1px solid var(--qq-bubble-bot-border,rgba(180,160,120,.12));border-radius:18px;padding:13px 22px">
                        <span class="qq-typing-dot"></span><span class="qq-typing-dot"></span><span class="qq-typing-dot"></span>
                    </div>
                    <div style="margin-top:10px;font-size:12px;color:var(--qq-text-secondary,#7a7568);font-weight:500">Calculating prices for your route...</div>
                </div>`;
                body.appendChild(loader); scr();

                // Call backend for price calculation
                const fd = new FormData();
                fd.append('action', 'lcb_calculate_prices');
                fd.append('pickup', d.pickup || '');
                fd.append('dropoff', d.dropoff || '');
                fd.append('service_type', serviceType);
                fd.append('hours', d.hours || 0);
                fd.append('pax', pax);
                fd.append('round_trip', d.trip === (C.tripOpts || 'One Way,Round Trip').split(',').map(s => s.trim())[1] ? '1' : '0');

                fetch(AJAX_URL, { method: 'POST', body: fd })
                    .then(res => res.json())
                    .then(resp => {
                        loader.remove();
                        if (resp.success && resp.data && resp.data.vehicles && resp.data.vehicles.length) {
                            // Show distance info badge
                            if (resp.data.distance_miles > 0 && ['p2p', 'airport'].includes(serviceType)) {
                                const distBadge = mk('div', 'qq-info-badge');
                                const isRT = d.trip === (C.tripOpts || 'One Way,Round Trip').split(',').map(s => s.trim())[1];
                                const rtLabel = isRT ? ' <strong>(Round Trip)</strong>' : '';
                                distBadge.innerHTML = `<span class="qq-info-badge-icon">📍</span><span class="qq-info-badge-text">Route: <strong>${resp.data.distance_miles} mi</strong> · ~${fmtDuration(resp.data.duration_min)}${rtLabel}</span>`;
                                body.appendChild(distBadge); scr();
                            }
                            renderVehicleCards(resp.data.vehicles, pax, r, true);
                        } else {
                            // Fallback to static prices
                            renderVehicleCardsStatic(pax, r);
                        }
                    })
                    .catch(() => {
                        loader.remove();
                        renderVehicleCardsStatic(pax, r);
                    });
            } else {
                // No dynamic pricing — use static prices
                renderVehicleCardsStatic(pax, r);
            }
        });
    }

    function renderVehicleCards(vehicles, pax, resolve, isDynamic) {
        const c = mk('div', 'qq-vehicles');
        vehicles.forEach(v => {
            const card = mk('div', 'qq-vehicle-card');
            const imgSrc = v.imgData || IMG_BASE + v.img;
            const priceHtml = isDynamic && v.price > 0
                ? `<div class="qq-vehicle-price" title="${buildPriceTooltip(v.breakdown)}">$${v.price.toFixed(2)}</div>`
                : (SHOW_PRICES && v.price ? `<div class="qq-vehicle-price">$${v.price}</div>` : '');
            const icSeats = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:-1px"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
            const icBags = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:-1px"><rect x="4" y="8" width="16" height="14" rx="2"/><path d="M8 8V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3"/></svg>';
            card.innerHTML = `<div class="qq-vehicle-img-wrap"><img class="qq-vehicle-img" src="${imgSrc}" alt="${v.name}" loading="lazy" onerror="this.style.background='linear-gradient(135deg,#c8a94e,#a8893a)';this.style.minHeight='90px';this.src='data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=='"/></div><div class="qq-vehicle-body"><div class="qq-vehicle-name">${v.name}</div><div class="qq-vehicle-cat">${v.cat}</div>${priceHtml}<div class="qq-vehicle-meta"><span>${icSeats} ${v.seats} Seats</span><span>${icBags} ${v.bags} Bags</span></div><button class="qq-vehicle-select-btn" type="button">SELECT</button></div>`;
            card.querySelector('.qq-vehicle-select-btn').addEventListener('click', () => { c.remove(); resolve(v.name); });
            c.appendChild(card);
        }); body.appendChild(c); scr();
    }

    function renderVehicleCardsStatic(pax, resolve) {
        const maxCap = Math.max(4, pax * 3);
        let pool = VEHS.filter(v => { const s = parseInt(v.seats, 10) || 0; return s >= pax && s <= maxCap; });
        if (!pool.length) pool = VEHS.filter(v => { const s = parseInt(v.seats, 10) || 0; return s >= pax && s <= pax * 5; });
        if (!pool.length) pool = VEHS.filter(v => (parseInt(v.seats, 10) || 0) >= pax);
        if (!pool.length) { bot((C.vehFallbackMsg || 'We couldn\'t find an exact match for that group size. Here are all available options for you.')); pool = VEHS; }
        pool.sort((a, b) => Math.abs((parseInt(a.seats,10)||0) - pax) - Math.abs((parseInt(b.seats,10)||0) - pax));

        const mapped = pool.map(v => ({
            name: v.name, cat: v.cat || '', seats: parseInt(v.seats,10)||0, bags: parseInt(v.bags,10)||0,
            img: v.img || '', imgData: v.imgData || '', price: parseFloat(v.price) || 0, breakdown: []
        }));
        renderVehicleCards(mapped, pax, resolve, false);
    }

    function buildPriceTooltip(breakdown) {
        if (!breakdown || !breakdown.length) return '';
        return breakdown.map(b => b.desc + ': $' + (b.amount || 0).toFixed(2)).join(' | ');
    }

    function tripSummary(d) {
        const rows = [['TYPE', d.eventType ? `${d.type} — ${d.eventType}` : `${d.type} (${d.trip})`], ['PICKUP', d.pickup || '—'], ['DROP-OFF', d.dropoff || '—'], ['DATE', d.date], ['TIME', d.time]];
        if (d.hours) rows.push(['HOURS', d.hours]);
        rows.push(['PASSENGERS', d.pax], ['VEHICLE', d.vehicle]);
        if (d.trip === 'Round Trip') { rows.push(['RETURN', d.returnDate], ['RETURN TIME', d.returnTime]); }
        const card = mk('div', 'qq-trip-summary');
        let h = '<div class="qq-trip-summary-title">' + (C.tripSummaryTitle || 'Trip Summary') + '</div>';
        rows.forEach(([l, v]) => h += `<div class="qq-trip-row"><span class="qq-trip-label">${l}</span><span class="qq-trip-value">${v}</span></div>`);
        card.innerHTML = h; body.appendChild(card); scr();
    }

    function inputRow(ph, type) {
        return new Promise(r => {
            const w = mk('div', 'qq-input-row');
            const inp = document.createElement('input'); inp.className = 'qq-input-field'; inp.type = type || 'text'; inp.placeholder = ph; inp.autocomplete = 'off';
            const btn = document.createElement('button'); btn.className = 'qq-next-btn'; btn.type = 'button'; btn.textContent = C.btnNext || 'Next';
            const go = () => { const v = inp.value.trim(); if (v) { w.remove(); r(v); } };
            btn.addEventListener('click', go); inp.addEventListener('keydown', e => { if (e.key === 'Enter') go(); });
            w.append(inp, btn); body.appendChild(w); scr(); setTimeout(() => inp.focus(), 50);
        });
    }

    /* Name input — letters and spaces only, no numbers */
    function nameInput(ph) {
        return new Promise(r => {
            const w = mk('div', 'qq-input-row');
            const inp = document.createElement('input'); inp.className = 'qq-input-field'; inp.type = 'text'; inp.placeholder = ph || 'Your full name'; inp.autocomplete = 'name';
            // Block numbers on keypress
            inp.addEventListener('input', () => { inp.value = inp.value.replace(/[0-9]/g, ''); });
            const btn = document.createElement('button'); btn.className = 'qq-next-btn'; btn.type = 'button'; btn.textContent = C.btnNext || 'Next';
            const err = mk('div', 'qq-input-error'); err.style.cssText = 'display:none;color:#e05555;font-size:11px;margin-top:4px;width:100%';
            const go = () => {
                const v = inp.value.trim();
                if (!v) { showErr('Please enter your name'); return; }
                if (v.length < 2) { showErr('Name must be at least 2 characters'); return; }
                if (/[0-9]/.test(v)) { showErr('Name cannot contain numbers'); return; }
                w.remove(); r(v);
            };
            function showErr(msg) { err.textContent = msg; err.style.display = 'block'; inp.style.borderColor = '#e05555'; setTimeout(() => { err.style.display = 'none'; inp.style.borderColor = ''; }, 3000); }
            btn.addEventListener('click', go); inp.addEventListener('keydown', e => { if (e.key === 'Enter') go(); });
            w.append(inp, btn, err); body.appendChild(w); scr(); setTimeout(() => inp.focus(), 50);
        });
    }

    /* Email input — must be valid email format */
    function emailInput(ph) {
        return new Promise(r => {
            const w = mk('div', 'qq-input-row');
            const inp = document.createElement('input'); inp.className = 'qq-input-field'; inp.type = 'email'; inp.placeholder = ph || 'you@email.com'; inp.autocomplete = 'email';
            const btn = document.createElement('button'); btn.className = 'qq-next-btn'; btn.type = 'button'; btn.textContent = C.btnNext || 'Next';
            const err = mk('div', 'qq-input-error'); err.style.cssText = 'display:none;color:#e05555;font-size:11px;margin-top:4px;width:100%';
            const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const go = () => {
                const v = inp.value.trim();
                if (!v) { showErr('Please enter your email'); return; }
                if (!emailRe.test(v)) { showErr('Please enter a valid email address'); return; }
                w.remove(); r(v);
            };
            function showErr(msg) { err.textContent = msg; err.style.display = 'block'; inp.style.borderColor = '#e05555'; setTimeout(() => { err.style.display = 'none'; inp.style.borderColor = ''; }, 3000); }
            btn.addEventListener('click', go); inp.addEventListener('keydown', e => { if (e.key === 'Enter') go(); });
            w.append(inp, btn, err); body.appendChild(w); scr(); setTimeout(() => inp.focus(), 50);
        });
    }

    /* Phone input with SMS opt-in checkbox (configurable from admin) */
    function phoneInputWithOptin() {
        return new Promise(r => {
            const w = mk('div', 'qq-input-row qq-phone-optin-row');
            w.style.display = 'grid';
            w.style.gridTemplateColumns = 'minmax(0, 1fr) auto';
            w.style.gap = '8px';
            w.style.alignItems = 'stretch';
            const inp = document.createElement('input'); inp.className = 'qq-input-field'; inp.type = 'tel'; inp.placeholder = '(555) 123-4567'; inp.autocomplete = 'tel';
            inp.style.height = '48px';
            inp.style.minHeight = '48px';
            // Block letters — only allow digits, spaces, dashes, parens, plus
            inp.addEventListener('input', () => { inp.value = inp.value.replace(/[a-zA-Z]/g, ''); });
            const btn = document.createElement('button'); btn.className = 'qq-next-btn'; btn.type = 'button'; btn.textContent = C.btnNext || 'Next';
            btn.style.height = '48px';
            btn.style.minHeight = '48px';
            btn.style.display = 'inline-flex';
            btn.style.alignItems = 'center';
            btn.style.justifyContent = 'center';
            btn.style.lineHeight = '1';
            const err = mk('div', 'qq-input-error'); err.style.cssText = 'display:none;color:#e05555;font-size:11px;margin-top:4px;width:100%';
            err.style.gridColumn = '1 / -1';

            // SMS opt-in checkbox (only if enabled in admin)
            const showOptin = C.smsOptinEnabled === '1';
            let optinWrap = null;
            if (showOptin) {
                optinWrap = mk('label', 'qq-optin-label');
                optinWrap.style.gridColumn = '1 / -1';
                const cb = document.createElement('input'); cb.type = 'checkbox'; cb.className = 'qq-optin-check';
                const txt = document.createElement('span'); txt.className = 'qq-optin-text';
                txt.textContent = C.smsOptinText || 'Opt-in to receive texts with pictures and pricing. Standard messaging and data rates may apply.';
                optinWrap.append(cb, txt);
            }

            function showErr(msg) { err.textContent = msg; err.style.display = 'block'; inp.style.borderColor = '#e05555'; setTimeout(() => { err.style.display = 'none'; inp.style.borderColor = ''; }, 3000); }
            const go = () => {
                const v = inp.value.trim();
                if (!v) { showErr('Please enter your phone number'); return; }
                const digits = v.replace(/\D/g, '');
                if (digits.length < 7) { showErr('Phone number must have at least 7 digits'); return; }
                w.remove(); r(v);
            };
            btn.addEventListener('click', go); inp.addEventListener('keydown', e => { if (e.key === 'Enter') go(); });
            w.append(inp, btn, err);
            if (optinWrap) w.appendChild(optinWrap);
            body.appendChild(w); scr(); setTimeout(() => inp.focus(), 50);
        });
    }

    /* ═══ CONFIRMATION PAGE — Simple checklist (per boss request) ═══ */
    function showConfirmPage(d) {
        body.style.display = 'none';
        if (footer) footer.style.display = 'none';
        const gbadge = widget.querySelector('.qq-google-badge');
        if (gbadge) gbadge.style.display = 'none';

        const page = mk('div', 'qq-confirm');
        const phone = C.phone || '(571) 775-1632';
        const phoneHref = buildPhoneHref(phone);

        const cfTitle = C.cfTitle || 'We will contact you shortly';
        const cfLine1 = C.cfLine1 || 'Check your email (and your spam just in case)';
        const cfLine2 = C.cfLine2 || 'Click on the link to call us back if you have any questions';

        page.innerHTML = `
        <div class="qq-cf-inner">
            <div class="qq-cf-top">
                <div class="qq-cf-check-circle">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <h2 class="qq-cf-heading">${cfTitle}</h2>
            </div>
            <div class="qq-cf-checklist">
                <div class="qq-cf-row">
                    <span class="qq-cf-check">✓</span>
                    <span class="qq-cf-label">${cfLine1}</span>
                </div>
                <div class="qq-cf-row">
                    <span class="qq-cf-check">✓</span>
                    <span class="qq-cf-label">${cfLine2}</span>
                </div>
            </div>
            <div class="qq-cf-btns">
                <a class="qq-cf-btn-primary" href="${phoneHref}">${C.btnCall || 'CALL'} ${phone}</a>
                <button class="qq-cf-btn-outline" id="qq-back-home">${C.btnHome || 'BACK TO HOME'}</button>
            </div>
        </div>`;

        widget.insertBefore(page, footer);
        page.querySelector('#qq-back-home').addEventListener('click', () => {
            page.remove();
            body.style.display = '';
            if (footer) footer.style.display = '';
            if (gbadge) gbadge.style.display = '';
            reset();
        });
    }

    function mk(tag, cls) { const e = document.createElement(tag); if (cls) e.className = cls; return e; }
    function buildPhoneHref(phoneRaw) {
        const raw = String(phoneRaw || '').trim();
        if (!raw) return 'tel:';
        const startsWithPlus = raw.charAt(0) === '+';
        const digits = raw.replace(/\D/g, '');
        // 10-digit and 11-digit NANP numbers are normalized to +1 to avoid accidental +7 dialing.
        if (digits.length === 10) return `tel:+1${digits}`;
        if (digits.length === 11 && digits.charAt(0) === '1') return `tel:+${digits}`;
        if (startsWithPlus) return `tel:+${digits}`;
        return `tel:${digits}`;
    }
    function scr() { requestAnimationFrame(() => { body.scrollTop = body.scrollHeight; }); }
    function fmtDuration(totalMin) {
        const m = Math.round(totalMin || 0);
        if (m < 60) return m + ' min';
        const days = Math.floor(m / 1440);
        const hrs  = Math.floor((m % 1440) / 60);
        const mins = m % 60;
        const parts = [];
        if (days > 0) parts.push(days + (days === 1 ? ' day' : ' days'));
        if (hrs > 0)  parts.push(hrs + (hrs === 1 ? ' hr' : ' hrs'));
        if (mins > 0 && days === 0) parts.push(mins + ' min');
        return parts.join(' ') || '0 min';
    }
    function delay(ms) { return new Promise(r => setTimeout(r, ms)); }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();