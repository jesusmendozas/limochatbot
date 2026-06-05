<?php if (!defined('ABSPATH')) exit; ?>
<?php include LCB_PLUGIN_DIR . 'admin/views/wp-styles.php'; ?>

<div class="wrap qq-wrap" style="max-width:1020px">

    <!-- Page Header -->
    <div class="qq-page-header">
        <div>
            <h1>
                <span class="dashicons dashicons-admin-generic"></span>
                Admin Panel
                <span class="qq-page-header-badge">Quick Quote</span>
                <span class="qq-dirty-dot" id="qq-dirty-dot"></span>
                <span class="qq-dirty-text" id="qq-dirty-text">Unsaved changes</span>
            </h1>
            <div class="qq-page-subtitle">Configure your chatbot settings, services, chat flows, and lead capture.</div>
        </div>
        <div style="display:flex;align-items:center;gap:10px">
            <div class="qq-save" style="margin:0;padding:0;border:none">
                <button onclick="qqSave()">Save All Changes</button>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════
         ROW 1: Company Info + Integrations
         ═══════════════════════════════════════════════ -->
    <div class="qq-grid-2" style="margin-bottom:20px">

        <!-- Company Settings -->
        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Company Information
            </h3>
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Name</td><td><input data-cfg="company" placeholder="Your company name"></td></tr>
                <tr><td class="ql">Phone</td><td><input data-cfg="phone" placeholder="(555) 123-4567"></td></tr>
                <tr><td class="ql">Website</td><td><input data-cfg="website" placeholder="https://example.com"></td></tr>
                <tr><td class="ql">Email</td><td><input data-cfg="email" placeholder="info@example.com"></td></tr>
                <tr><td class="ql">FAB Label</td><td><input data-cfg="fabLabel" placeholder="Online Quote"></td></tr>
            </tbody></table>
        </div>

        <!-- Integrations Column -->
        <div style="display:flex;flex-direction:column;gap:16px">

            <!-- Google Maps -->
            <div class="qq-card" style="margin:0;flex:1">
                <h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Google Maps
                    <span class="qq-card-badge">API</span>
                </h3>
                <table class="qq-tbl"><tbody>
                    <tr><td class="ql">API Key</td><td><input data-cfg="gmaps" placeholder="AIzaSy..." style="font-family:monospace;font-size:12px"></td></tr>
                    <tr><td class="ql">Country</td><td>
                        <select data-cfg="gmapsCountry">
                            <option value="us">United States</option><option value="ca">Canada</option><option value="mx">Mexico</option>
                            <option value="gb">United Kingdom</option><option value="es">Spain</option><option value="fr">France</option>
                            <option value="de">Germany</option><option value="au">Australia</option><option value="">All Countries</option>
                        </select>
                    </td></tr>
                </tbody></table>
            </div>

            <!-- Trust & Reviews -->
            <div class="qq-card" style="margin:0;flex:1">
                <h3>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Trust & Reviews
                </h3>
                <table class="qq-tbl"><tbody>
                    <tr><td class="ql">Badge 1</td><td><input data-cfg="trust1"></td></tr>
                    <tr><td class="ql">Badge 2</td><td><input data-cfg="trust2"></td></tr>
                    <tr><td class="ql">Google Rating</td><td><input data-cfg="googleRating" placeholder="5.0" style="width:80px"></td></tr>
                    <tr><td class="ql">Review Count</td><td><input data-cfg="googleReviewCount" placeholder="229" style="width:80px"></td></tr>
                </tbody></table>
            </div>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="qq-card" style="margin-bottom:20px">
        <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Welcome Message
        </h3>
        <table class="qq-tbl"><tbody>
            <tr><td><textarea data-cfg="welcome" style="min-height:42px" placeholder="Welcome to your company..."></textarea></td></tr>
        </tbody></table>
    </div>

    <!-- ═══════════════════════════════════════════════
         SERVICES MENU
         ═══════════════════════════════════════════════ -->
    <div class="qq-section-title">
        <span class="dashicons dashicons-menu"></span>
        Services Menu
        <span class="qq-counter" id="qq-cnt-svc">0</span>
    </div>

    <div class="qq-card" style="margin-bottom:20px">
        <div class="qq-info">Drag to reorder services. Toggle visibility with the checkbox. Each service maps to a chat flow.</div>
        <div id="svc-list"></div>
        <button class="qq-btn-add" onclick="addService()" style="margin-top:10px">+ Add Service</button>
    </div>

    <!-- ═══════════════════════════════════════════════
         CHAT FLOWS
         ═══════════════════════════════════════════════ -->
    <div class="qq-section-title">
        <span class="dashicons dashicons-admin-comments"></span>
        Chat Flows
    </div>

    <!-- Airport Transfer -->
    <div class="qq-acc open">
        <div class="qq-acc-head">
            <span style="display:flex;align-items:center;gap:8px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.4-.1.9.3 1.1l6.4 3.8-3.2 3.2-2.2-.4c-.4-.1-.8.1-1 .4l-.1.2c-.2.3-.1.7.2.9l3.4 2.3 2.3 3.4c.2.3.6.4.9.2l.2-.1c.3-.2.5-.6.4-1l-.4-2.2 3.2-3.2 3.8 6.4c.2.4.7.5 1.1.3l.5-.3c.4-.2.6-.6.5-1.1z"/></svg>
                Airport Transfer
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="qq-acc-body">
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Airport Q</td><td><input data-cfg="airportQ"></td><td class="ql">Direction Q</td><td><input data-cfg="dirQ"></td></tr>
                <tr><td class="ql">Airports</td><td><div id="chips-airports"></div></td><td class="ql">Directions</td><td><div id="chips-dir"></div></td></tr>
                <tr><td class="ql">Pickup (To)</td><td><input data-cfg="pickupTo"></td><td class="ql">Dest (From)</td><td><input data-cfg="pickupFrom"></td></tr>
            </tbody></table>
        </div>
    </div>

    <!-- Point-to-Point -->
    <div class="qq-acc">
        <div class="qq-acc-head">
            <span style="display:flex;align-items:center;gap:8px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="5" cy="6" r="3"/><circle cx="19" cy="18" r="3"/><line x1="7" y1="8" x2="17" y2="16"/></svg>
                Point-to-Point
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="qq-acc-body">
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Pickup Q</td><td><input data-cfg="p2pPickup"></td><td class="ql">Dest Q</td><td><input data-cfg="p2pDest"></td></tr>
            </tbody></table>
        </div>
    </div>

    <!-- Hourly -->
    <div class="qq-acc">
        <div class="qq-acc-head">
            <span style="display:flex;align-items:center;gap:8px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Hourly / As-Directed
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="qq-acc-body">
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Pickup Q</td><td><input data-cfg="hourlyPickup"></td><td class="ql">Date Q</td><td><input data-cfg="hourlyDateQ"></td></tr>
                <tr><td class="ql">Hours Q</td><td><input data-cfg="hourlyHoursQ"></td><td></td><td></td></tr>
            </tbody></table>
        </div>
    </div>

    <!-- Other Service -->
    <div class="qq-acc">
        <div class="qq-acc-head">
            <span style="display:flex;align-items:center;gap:8px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                Other Service
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="qq-acc-body">
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Event Type Q</td><td><input data-cfg="eventTypeQ"></td><td class="ql">Date Q</td><td><input data-cfg="eventDateQ"></td></tr>
                <tr><td class="ql">Pickup Q</td><td><input data-cfg="eventPickup"></td><td class="ql">Dest Q</td><td><input data-cfg="eventDest"></td></tr>
            </tbody></table>
            <div style="margin-top:14px;padding-top:12px;border-top:1px solid var(--qq-border-light,#eef0f4)">
                <div style="font-size:12px;font-weight:700;color:var(--qq-text-secondary,#5f6578);margin-bottom:8px;display:flex;align-items:center;gap:6px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Event Types
                </div>
                <div id="evt-list"></div>
            </div>
        </div>
    </div>

    <!-- Shared Steps -->
    <div class="qq-acc">
        <div class="qq-acc-head">
            <span style="display:flex;align-items:center;gap:8px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>
                Shared Steps
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="qq-acc-body">
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Trip Type Q</td><td><input data-cfg="tripQ"></td><td class="ql">Options</td><td><div id="chips-trip"></div></td></tr>
                <tr><td class="ql">Date Q</td><td><input data-cfg="dateQ"></td><td class="ql">Time Q</td><td><input data-cfg="timeQ"></td></tr>
                <tr><td class="ql">Return Date</td><td><input data-cfg="returnDateQ"></td><td class="ql">Return Time</td><td><input data-cfg="returnTimeQ"></td></tr>
                <tr><td class="ql">Passengers Q</td><td><input data-cfg="paxQ"></td><td class="ql">Vehicle Prompt</td><td><input data-cfg="vehQ"></td></tr>
            </tbody></table>
        </div>
    </div>

    <!-- Extra Questions -->
    <div class="qq-acc">
        <div class="qq-acc-head">
            <span style="display:flex;align-items:center;gap:8px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Extra Questions
            </span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="qq-acc-body">
            <div class="qq-info">Custom questions asked before vehicle selection. Drag to reorder.</div>
            <div id="extra-q-list"></div>
            <button class="qq-btn-add" onclick="addExtraQ()">+ Add Question</button>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════
         LEAD CAPTURE
         ═══════════════════════════════════════════════ -->
    <div class="qq-section-title">
        <span class="dashicons dashicons-id-alt"></span>
        Lead Capture
    </div>

    <div class="qq-grid-2" style="margin-bottom:16px">
        <!-- Conversation Prompts -->
        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Conversation Prompts
            </h3>
            <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">Messages the chatbot sends when collecting visitor information.</p>
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Ask for Name</td><td><input data-cfg="nameQ"></td></tr>
                <tr><td class="ql">Ask for Email</td><td><input data-cfg="emailQ"></td></tr>
                <tr><td class="ql">Ask for Phone</td><td><input data-cfg="phoneQ"></td></tr>
                <tr><td class="ql">Phone Badge</td><td><input data-cfg="badgePhone" placeholder="Leave empty to hide"></td></tr>
                <tr><td class="ql">Quote Sent</td><td><input data-cfg="confirmMsg"></td></tr>
            </tbody></table>
        </div>

        <!-- Success Screen -->
        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                Success Screen
            </h3>
            <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">What visitors see after submitting the quote. Keep it simple.</p>
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Heading</td><td><input data-cfg="cfTitle" placeholder="We will contact you shortly"></td></tr>
                <tr><td class="ql">Step 1</td><td><input data-cfg="cfLine1" placeholder="Check your email (and your spam just in case)"></td></tr>
                <tr><td class="ql">Step 2</td><td><input data-cfg="cfLine2" placeholder="Click on the link to call us back if you have any questions"></td></tr>
                <tr style="background:linear-gradient(135deg,#fef9e7,#fdf6e3);border-radius:8px"><td class="ql" style="color:#8b6914;font-weight:700">Redirect URL</td><td><input data-cfg="redirectUrl" placeholder="https://example.com/thank-you" style="border-color:#c8a94e"><br><span style="font-size:11px;color:#8b6914;margin-top:4px;display:block">If set, visitor is redirected to this URL after booking instead of showing the confirmation screen.</span></td></tr>
            </tbody></table>
        </div>
    </div>

    <!-- Settings row: SMS Consent + Widget Behavior + Vehicle Display -->
    <div class="qq-grid-3" style="margin-bottom:12px">
        <!-- SMS Consent Checkbox -->
        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                SMS Consent
            </h3>
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Show Checkbox</td><td>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" data-cfg="smsOptinEnabled" style="width:16px;height:16px;accent-color:#c8a94e;cursor:pointer">
                        <span style="font-size:11px;color:#6b7084">Enable SMS opt-in</span>
                    </label>
                </td></tr>
                <tr><td class="ql">Consent Text</td><td><textarea data-cfg="smsOptinText" style="min-height:40px;font-size:11px" placeholder="Opt-in to receive texts..."></textarea></td></tr>
            </tbody></table>
        </div>

        <!-- Widget Behavior -->
        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Widget Behavior
            </h3>
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Auto-Open</td><td>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" data-cfg="autoOpenEnabled" style="width:16px;height:16px;accent-color:#c8a94e;cursor:pointer">
                        <span style="font-size:11px;color:#6b7084">Open after delay</span>
                    </label>
                </td></tr>
                <tr><td class="ql">Delay</td><td><input type="number" data-cfg="autoOpenSeconds" min="1" max="120" style="width:70px" placeholder="10"> sec</td></tr>
            </tbody></table>
        </div>

        <!-- Vehicle Display -->
        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14M5 17a2 2 0 0 1-2-2V6a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v9a2 2 0 0 1-2 2M5 17l-1 3h2m12-3l1 3h-2"/></svg>
                Vehicle Display
            </h3>
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Show Prices</td><td>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" data-cfg="showVehiclePrices" style="width:16px;height:16px;accent-color:#c8a94e;cursor:pointer">
                        <span style="font-size:11px;color:#6b7084">Show prices on cards</span>
                    </label>
                </td></tr>
            </tbody></table>
            <p style="font-size:10px;color:#9ca0b0;margin-top:6px">Configure in <strong>Vehicles</strong> page.</p>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════
         NOTIFICATIONS
         ═══════════════════════════════════════════════ -->
    <div class="qq-section-title">
        <span class="dashicons dashicons-email-alt"></span>
        Notifications
    </div>

    <div class="qq-grid-2" style="margin-bottom:12px">
        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                Email Notifications
                <span class="qq-card-badge" style="background:linear-gradient(135deg,#c8a94e,#a8893a);color:#fff">PRO</span>
            </h3>
            <p style="font-size:10px;color:#9ca0b0;margin-bottom:6px">Email with trip details on each new quote.</p>
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Send To</td><td><input data-cfg="notifyEmail" placeholder="Leave empty for Company Email"></td></tr>
            </tbody></table>
        </div>

        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-3-6.7"/><polyline points="21 3 21 9 15 9"/></svg>
                Webhook
                <span class="qq-card-badge" style="background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff">PRO</span>
            </h3>
            <table class="qq-tbl"><tbody>
                <tr><td class="ql">Enable</td><td>
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" data-cfg="webhookEnabled" style="width:16px;height:16px;accent-color:#6366f1;cursor:pointer">
                        <span style="font-size:11px;color:#6b7084">Send on each new quote</span>
                    </label>
                </td></tr>
                <tr><td class="ql">URL</td><td><input data-cfg="webhookUrl" placeholder="https://example.com/webhook"></td></tr>
                <tr><td class="ql">Secret</td><td><input data-cfg="webhookSecret" placeholder="optional signing key"></td></tr>
            </tbody></table>
        </div>
    </div>

    <div class="qq-section-title">
        <span class="dashicons dashicons-format-image"></span>
        Chat Header Logo
    </div>
    <div class="qq-card" style="margin-bottom:12px">
        <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            Brand Logo
        </h3>
        <p style="font-size:10px;color:#9ca0b0;margin-bottom:6px">Replaces the car icon in chat header. Transparent PNG/SVG recommended.</p>
        <table class="qq-tbl"><tbody>
            <tr><td class="ql">Logo URL</td><td>
                <div style="display:flex;gap:6px;align-items:center">
                    <input data-cfg="brandLogoUrl" placeholder="https://your-site.com/logo.png" style="flex:1">
                    <button type="button" class="qq-btn-add" id="qq-logo-upload" style="margin:0;padding:5px 10px;font-size:11px">Upload</button>
                    <button type="button" class="qq-btn-add" id="qq-logo-remove" style="margin:0;padding:5px 10px;font-size:11px;background:#f3f4f6;color:#4b5563">Remove</button>
                </div>
                <img id="qq-logo-preview" src="" alt="Logo preview" style="display:none;margin-top:6px;max-width:180px;max-height:50px;border:1px solid #e5e7eb;border-radius:4px;padding:4px;background:#fff">
            </td></tr>
            <tr><td class="ql">Size</td><td><div style="display:flex;gap:6px;align-items:center">
                <input type="number" min="40" max="260" data-cfg="brandLogoWidth" style="width:60px" placeholder="120"> × <input type="number" min="18" max="90" data-cfg="brandLogoHeight" style="width:60px" placeholder="34"> px
            </div></td></tr>
            <tr><td class="ql">Background</td><td><div style="display:flex;gap:10px;align-items:center">
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer">
                    <input type="checkbox" data-cfg="brandLogoHasBg" style="width:16px;height:16px;accent-color:#c8a94e;cursor:pointer">
                    <span style="font-size:11px;color:#6b7084">Show BG</span>
                </label>
                <input type="color" data-cfg="brandLogoBg" style="width:28px;height:22px;padding:1px;border:1px solid #e5e7eb;border-radius:4px;cursor:pointer">
                <input type="number" min="0" max="30" data-cfg="brandLogoBgRadius" style="width:50px" placeholder="6"> <span style="font-size:10px;color:#9ca0b0">px radius</span>
            </div></td></tr>
        </tbody></table>
    </div>

    <!-- Shortcodes -->
    <div class="qq-section-title">
        <span class="dashicons dashicons-shortcode"></span>
        Embed Shortcodes
    </div>
    <div class="qq-grid-2" style="margin-bottom:12px">
        <div class="qq-card" style="margin:0">
            <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>Widget</h3>
            <div class="qq-shortcode-box">
                <span class="qq-shortcode-code">[qq_chatbot]</span>
                <button class="qq-shortcode-copy" id="qq-copy-btn" onclick="qqCopyShortcode()">Copy</button>
            </div>
        </div>
        <div class="qq-card" style="margin:0">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Button
                <span style="font-size:8px;background:linear-gradient(135deg,#c8a94e,#b89a3e);color:#fff;padding:1px 6px;border-radius:3px;font-weight:700;letter-spacing:.5px">NEW</span>
            </h3>
            <div class="qq-shortcode-box">
                <span class="qq-shortcode-code">[qq_button text="Get a Quote"]</span>
                <button class="qq-shortcode-copy" onclick="qqCopyText('[qq_button text=&quot;Get a Quote&quot;]')">Copy</button>
            </div>
            <details style="margin-top:8px">
                <summary style="font-size:10px;font-weight:600;color:var(--qq-text-secondary);cursor:pointer">Attributes Reference</summary>
                <table style="width:100%;font-size:10px;color:var(--qq-text-secondary);margin-top:4px">
                    <tr><td style="font-weight:600;padding:2px 6px 2px 0">text</td><td><code style="font-size:9px;background:rgba(0,0,0,.06);padding:1px 4px;border-radius:3px">"Get a Quote"</code></td></tr>
                    <tr><td style="font-weight:600;padding:2px 6px 2px 0">color</td><td><code style="font-size:9px;background:rgba(0,0,0,.06);padding:1px 4px;border-radius:3px">"#c8a94e"</code></td></tr>
                    <tr><td style="font-weight:600;padding:2px 6px 2px 0">size</td><td><code style="font-size:9px;background:rgba(0,0,0,.06);padding:1px 4px;border-radius:3px">small</code> | <code style="font-size:9px;background:rgba(0,0,0,.06);padding:1px 4px;border-radius:3px">medium</code> | <code style="font-size:9px;background:rgba(0,0,0,.06);padding:1px 4px;border-radius:3px">large</code></td></tr>
                </table>
            </details>
        </div>
    </div>

    <!-- Bottom Save -->
    <div class="qq-save"><button onclick="qqSave()">Save All Changes</button></div>
</div>

<div class="qq-toast" id="qq-toast">Settings saved successfully</div>
