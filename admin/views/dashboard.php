<?php if (!defined('ABSPATH')) exit; ?>
<?php include LCB_PLUGIN_DIR . 'admin/views/wp-styles.php'; ?>
<style>
/* Dashboard-specific: Layout + Tabs + Preview */
.qq-wp-wrap { font-family: var(--qq-font, 'Inter', sans-serif); }
.qq-wp-wrap * { box-sizing: border-box; }
.qq-layout { display: flex; gap: 28px; margin-top: 20px; }
.qq-preview-col { width: 380px; flex-shrink: 0; position: sticky; top: 40px; align-self: flex-start; }
.qq-config-col { flex: 1; min-width: 0; }
.qq-preview-box {
    background: linear-gradient(145deg, #ebedf2, #e2e5ea); border: 1px solid var(--qq-border, #e2e5ea);
    border-radius: 14px; padding: 18px; position: relative; overflow: hidden;
}
.qq-preview-box .qq-widget { position:relative!important; bottom:auto!important; right:auto!important; display:flex!important; opacity:1!important; transform:none!important; pointer-events:auto!important; width:100%!important; max-height:600px; border-radius:12px; box-shadow:0 12px 36px rgba(0,0,0,.1); }
.qq-preview-box .qq-widget.is-hidden { display:flex!important; opacity:1!important; transform:none!important; }
.qq-preview-box .qq-fab { display:none!important; }
.qq-preview-box .qq-body { min-height:300px; }
.qq-preview-title { font-size: 13px; font-weight: 700; margin-bottom: 12px; color: var(--qq-text, #1a1d27); display: flex; align-items: center; gap: 8px; }
.qq-preview-title span { background: linear-gradient(135deg, #10b981, #059669); color: #fff; font-size: 9px; padding: 3px 10px; border-radius: 12px; font-weight: 700; letter-spacing: .3px; text-transform: uppercase; }
/* Tabs */
.qq-tabs { display: flex; gap: 0; border-bottom: 2px solid var(--qq-border-light, #eef0f4); margin-bottom: 24px; }
.qq-tab {
    padding: 12px 20px; font-size: 13px; font-weight: 600;
    color: var(--qq-text-muted, #9ca0b0); cursor: pointer;
    border-bottom: 2px solid transparent; margin-bottom: -2px;
    transition: all .2s; background: none; border-top: none; border-left: none; border-right: none;
    font-family: var(--qq-font, 'Inter', sans-serif); letter-spacing: -.01em;
}
.qq-tab:hover { color: var(--qq-text, #1a1d27); }
.qq-tab.active { color: var(--qq-gold, #c8a94e); border-bottom-color: var(--qq-gold, #c8a94e); }
.qq-section { display: none; }
.qq-section.active { display: block; }
/* Vehicle cards in dashboard */
.qq-vgrid { display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:14px; }
.qq-vcard { background:var(--qq-surface,#fff); border:1px solid var(--qq-border,#e2e5ea); border-radius:var(--qq-radius,12px); overflow:hidden; transition:all .2s; }
.qq-vcard:hover { box-shadow:0 4px 12px rgba(0,0,0,.06); transform:translateY(-1px); }
.qq-vcard-img { position:relative; cursor:pointer; background:#f0f2f7; }
.qq-vcard-img img { width:100%; height:130px; object-fit:cover; display:block; }
.qq-vcard-img input[type=file] { display:none; }
.qq-vcard-img:hover::after { content:'📷 Change'; position:absolute; inset:0; background:rgba(0,0,0,.5); color:#fff; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:600; }
.qq-vcard-body { padding:12px; }
.qq-vcard-body input { width:100%; padding:3px 0; font-size:11px; border:none; background:transparent; outline:none; font-family:inherit; }
.qq-vcard-name { font-size:14px!important; font-weight:700!important; margin-bottom:6px; }
.qq-vr { display:flex; gap:6px; margin-bottom:4px; }
.qq-vf { flex:1; }
.qq-vf label { display:block; font-size:8px; font-weight:700; color:var(--qq-text-muted,#9ca0b0); text-transform:uppercase; letter-spacing:.4px; }
.qq-vcard-actions { display:flex; gap:8px; padding:8px 12px; border-top:1px solid var(--qq-border-light,#eef0f4); align-items:center; justify-content:space-between; }
.qq-vbtn { padding:6px 10px; font-size:10px; font-weight:600; border:1px solid var(--qq-border,#e2e5ea); border-radius:6px; background:var(--qq-surface,#fff); cursor:pointer; text-align:center; font-family:inherit; transition:all .15s; }
.qq-vbtn:hover { background:var(--qq-bg,#f4f5f7); }
.qq-vbtn-del { color:var(--qq-red,#ef4444); border-color:var(--qq-red-border,rgba(239,68,68,.15)); }
.qq-vcard-grip { font-size:16px; cursor:grab; color:#c8cad0; transition:color .2s; user-select:none; }
.qq-vcard-grip:hover { color:var(--qq-gold,#c8a94e); }
.qq-vcard-grip:active { cursor:grabbing; }
.qq-vcard-ghost { opacity:.35; border:2px dashed var(--qq-gold,#c8a94e)!important; box-shadow:none!important; transform:none!important; }
</style>

<div class="wrap qq-wp-wrap qq-wrap">
    <div class="qq-page-header">
        <div>
            <h1>
                <span class="dashicons dashicons-format-chat"></span>
                Quick Quote Chatbot
                <span class="qq-page-header-badge">Dashboard</span>
            </h1>
            <div class="qq-page-subtitle">Manage all chatbot settings from one place.</div>
        </div>
        <div class="qq-save" style="margin:0;padding:0;border:none">
            <button onclick="qqSave()">Save All Changes</button>
        </div>
    </div>

    <div class="qq-layout">
        <!-- LEFT: Preview -->
        <div class="qq-preview-col">
            <div class="qq-preview-title">Live Preview <span>Active</span></div>
            <div class="qq-preview-box" id="qq-preview-container">
                <?php include LCB_PLUGIN_DIR . 'public/views/chatbot-widget.php'; ?>
            </div>
            <p style="text-align:center;font-size:11px;color:#9ca0b0;margin-top:8px">This is a working preview of your chatbot</p>
        </div>

        <!-- RIGHT: Config -->
        <div class="qq-config-col">
            <div class="qq-tabs">
                <button class="qq-tab active" onclick="qqTab(this,'general')">General</button>
                <button class="qq-tab" onclick="qqTab(this,'flows')">Chat Flows</button>
                <button class="qq-tab" onclick="qqTab(this,'lead')">Lead Capture</button>
                <button class="qq-tab" onclick="qqTab(this,'vehicles')">Vehicles</button>
                <button class="qq-tab" onclick="qqTab(this,'appearance')">Appearance</button>
                <button class="qq-tab" onclick="qqTab(this,'gmaps')">Google Maps</button>
            </div>

            <div class="qq-section active" id="qs-general">
                <div class="qq-card">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9"/></svg>Company Settings</h3>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Company Name</td><td><input data-cfg="company"></td><td class="ql">Phone</td><td><input data-cfg="phone"></td></tr>
                        <tr><td class="ql">Website</td><td><input data-cfg="website"></td><td class="ql">Email</td><td><input data-cfg="email"></td></tr>
                        <tr><td class="ql">Welcome Message</td><td colspan="3"><textarea data-cfg="welcome"></textarea></td></tr>
                        <tr><td class="ql">Call Us Message</td><td><input data-cfg="callMsg"></td><td class="ql">FAB Button Label</td><td><input data-cfg="fabLabel"></td></tr>
                        <tr><td class="ql">Google Rating</td><td><input data-cfg="googleRating" style="width:60px"></td><td class="ql">Review Count</td><td><input data-cfg="googleReviewCount" style="width:60px"></td></tr>
                        <tr><td class="ql">Notify Email</td><td colspan="3"><input data-cfg="notifyEmail" placeholder="Leave empty to use company email"></td></tr>
                    </tbody></table>
                </div>
                <div class="qq-save"><button onclick="qqSave()">Save Changes</button></div>
            </div>

            <!-- CHAT FLOWS -->
            <div class="qq-section" id="qs-flows">
                <div class="qq-card" style="margin-bottom:16px">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>Services (drag to reorder)</h3>
                    <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">Use ▲▼ arrows to reorder services. Check/uncheck to show/hide.</p>
                    <div id="svc-list"></div>
                    <button class="qq-btn-add" onclick="addService()" style="margin-top:8px">+ Add Service</button>
                </div>

                <div class="qq-acc open"><div class="qq-acc-head" onclick="this.parentElement.classList.toggle('open')">Airport Transfer <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></div><div class="qq-acc-body">
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Airport Question</td><td><input data-cfg="airportQ"></td></tr>
                        <tr><td class="ql">Airport Options</td><td><div id="chips-airports"></div></td></tr>
                        <tr><td class="ql">Direction Question</td><td><input data-cfg="dirQ"></td></tr>
                        <tr><td class="ql">Direction Options</td><td><div id="chips-dir"></div></td></tr>
                        <tr><td class="ql">Pickup (To Airport)</td><td><input data-cfg="pickupTo"></td></tr>
                        <tr><td class="ql">Dest (From Airport)</td><td><input data-cfg="pickupFrom"></td></tr>
                    </tbody></table>
                </div></div>

                <div class="qq-acc"><div class="qq-acc-head" onclick="this.parentElement.classList.toggle('open')">Point-to-Point <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></div><div class="qq-acc-body">
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Pickup Question</td><td><input data-cfg="p2pPickup"></td></tr>
                        <tr><td class="ql">Destination Question</td><td><input data-cfg="p2pDest"></td></tr>
                    </tbody></table>
                </div></div>

                <div class="qq-acc"><div class="qq-acc-head" onclick="this.parentElement.classList.toggle('open')">Hourly / As-Directed <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></div><div class="qq-acc-body">
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Pickup Question</td><td><input data-cfg="hourlyPickup"></td></tr>
                        <tr><td class="ql">Date Question</td><td><input data-cfg="hourlyDateQ"></td></tr>
                        <tr><td class="ql">Hours Question</td><td><input data-cfg="hourlyHoursQ"></td></tr>
                    </tbody></table>
                </div></div>

                <div class="qq-acc"><div class="qq-acc-head" onclick="this.parentElement.classList.toggle('open')">Other Service <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></div><div class="qq-acc-body">
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Event Type Question</td><td><input data-cfg="eventTypeQ"></td></tr>
                        <tr><td class="ql">Pickup Question</td><td><input data-cfg="eventPickup"></td></tr>
                        <tr><td class="ql">Destination</td><td><input data-cfg="eventDest"></td></tr>
                        <tr><td class="ql">Date Question</td><td><input data-cfg="eventDateQ"></td></tr>
                    </tbody></table>
                    <p style="font-size:12px;font-weight:600;margin:10px 0 4px;color:#6b7084">Event Types</p>
                    <div id="evt-list"></div>
                </div></div>

                <div class="qq-acc"><div class="qq-acc-head" onclick="this.parentElement.classList.toggle('open')">Shared Steps <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></div><div class="qq-acc-body">
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Trip Type Question</td><td><input data-cfg="tripQ"></td></tr>
                        <tr><td class="ql">Trip Options</td><td><div id="chips-trip"></div></td></tr>
                        <tr><td class="ql">Date Question</td><td><input data-cfg="dateQ"></td></tr>
                        <tr><td class="ql">Time Question</td><td><input data-cfg="timeQ"></td></tr>
                        <tr><td class="ql">Return Date</td><td><input data-cfg="returnDateQ"></td></tr>
                        <tr><td class="ql">Return Time</td><td><input data-cfg="returnTimeQ"></td></tr>
                        <tr><td class="ql">Passengers</td><td><input data-cfg="paxQ"></td></tr>
                        <tr><td class="ql">Vehicle Prompt</td><td><textarea data-cfg="vehQ"></textarea></td></tr>
                    </tbody></table>
                </div></div>

                <div class="qq-acc"><div class="qq-acc-head" onclick="this.parentElement.classList.toggle('open')">Extra Questions <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg></div><div class="qq-acc-body">
                    <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">Custom questions asked before vehicle selection.</p>
                    <div id="extra-q-list"></div>
                    <button class="qq-btn-add" onclick="addExtraQ()">+ Add Question</button>
                </div></div>

                <div class="qq-save"><button onclick="qqSave()">Save Changes</button></div>
            </div>
            <!-- LEAD CAPTURE -->
            <div class="qq-section" id="qs-lead">

                <!-- Section 1: Conversation Prompts -->
                <div class="qq-card">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>Conversation Prompts</h3>
                    <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">Messages the chatbot sends when collecting visitor information.</p>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Ask for Name</td><td><textarea data-cfg="nameQ"></textarea></td></tr>
                        <tr><td class="ql">Ask for Email</td><td><input data-cfg="emailQ"></td></tr>
                        <tr><td class="ql">Ask for Phone</td><td><textarea data-cfg="phoneQ"></textarea></td></tr>
                        <tr><td class="ql">Quote Sent Message</td><td><textarea data-cfg="confirmMsg"></textarea></td></tr>
                    </tbody></table>
                </div>

                <!-- Section 2: Phone Privacy Notice -->
                <div class="qq-card">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Phone Privacy Notice</h3>
                    <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">Green badge shown above the phone input to reassure visitors. Leave empty to hide.</p>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Privacy Text</td><td><textarea data-cfg="badgePhone"></textarea></td></tr>
                    </tbody></table>
                </div>

                <!-- Section 3: SMS Consent -->
                <div class="qq-card">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>SMS Consent Checkbox</h3>
                    <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">Display a terms-style checkbox next to the phone input so visitors can opt-in to receive text messages. Required for TCPA compliance.</p>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Show Checkbox</td><td>
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                                <input type="checkbox" data-cfg="smsOptinEnabled" style="width:18px;height:18px;accent-color:#c8a94e;cursor:pointer">
                                <span style="font-size:12px;color:#6b7084">Enable SMS opt-in checkbox on phone step</span>
                            </label>
                        </td></tr>
                        <tr><td class="ql">Consent Text</td><td><textarea data-cfg="smsOptinText" placeholder="Opt-in to receive texts with pictures and pricing. Standard messaging and data rates may apply."></textarea></td></tr>
                    </tbody></table>
                </div>

                <!-- Section 4: Success Screen -->
                <div class="qq-card">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>Success Screen</h3>
                    <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">What the visitor sees after submitting the quote request. Keep it simple and clear.</p>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Heading</td><td><input data-cfg="cfTitle" placeholder="We will contact you shortly"></td></tr>
                        <tr><td class="ql">Step 1</td><td><input data-cfg="cfLine1" placeholder="Check your email (and your spam just in case)"></td></tr>
                        <tr><td class="ql">Step 2</td><td><input data-cfg="cfLine2" placeholder="Click on the link to call us back if you have any questions"></td></tr>
                    </tbody></table>
                </div>

                <!-- Section 5: Widget Behavior -->
                <div class="qq-card">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Widget Behavior</h3>
                    <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">Control when the chatbot opens automatically after a visitor lands on the page.</p>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Auto-Open</td><td>
                            <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                                <input type="checkbox" data-cfg="autoOpenEnabled" style="width:18px;height:18px;accent-color:#c8a94e;cursor:pointer">
                                <span style="font-size:12px;color:#6b7084">Open the chatbot automatically after a delay</span>
                            </label>
                        </td></tr>
                        <tr><td class="ql">Delay</td><td><input type="number" data-cfg="autoOpenSeconds" min="1" max="120" style="width:80px"> seconds after page load</td></tr>
                    </tbody></table>
                </div>

                <!-- Section 6: Social Proof -->
                <div class="qq-card">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>Social Proof</h3>
                    <p style="font-size:11px;color:#9ca0b0;margin-bottom:8px">Trust indicators displayed in the chatbot header area.</p>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Badge 1</td><td><input data-cfg="trust1"></td><td class="ql">Badge 2</td><td><input data-cfg="trust2"></td></tr>
                        <tr><td class="ql">Reviews Text</td><td colspan="3"><input data-cfg="trustRev"></td></tr>
                    </tbody></table>
                </div>

                <div class="qq-save"><button onclick="qqSave()">Save Changes</button></div>
            </div>

            <!-- VEHICLES -->
            <div class="qq-section" id="qs-vehicles">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
                    <span style="font-size:13px;color:#6b7084">Click an image to change it</span>
                    <button class="qq-save" style="margin:0" onclick="addV()"><button style="padding:8px 16px;font-size:12px;font-weight:600;background:#3b82f6;color:#fff;border:none;border-radius:6px;cursor:pointer;font-family:inherit">+ Add Vehicle</button></button>
                </div>
                <div id="vlist" class="qq-vgrid"></div>
                <div class="qq-save"><button onclick="qqSave()">Save Changes</button></div>
            </div>

            <!-- APPEARANCE -->
            <div class="qq-section" id="qs-appearance">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                    <div class="qq-card" style="margin:0">
                        <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/></svg>Dimensions & Timing</h3>
                        <table class="qq-tbl"><tbody>
                            <tr><td class="ql">Width</td><td><input type="number" data-cfg="wWidth" style="width:70px"> px</td></tr>
                            <tr><td class="ql">Height</td><td><input type="number" data-cfg="wHeight" style="width:70px"> px</td></tr>
                            <tr><td class="ql">Radius</td><td><input type="number" data-cfg="wRadius" style="width:70px"> px</td></tr>
                            <tr><td class="ql">Typing</td><td><input type="number" data-cfg="wTyping" style="width:70px"> ms</td></tr>
                            <tr><td class="ql">Pause</td><td><input type="number" data-cfg="wPause" style="width:70px"> ms</td></tr>
                        </tbody></table>
                    </div>
                    <div class="qq-card" style="margin:0">
                        <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/></svg>Colors <span style="font-size:9px;color:#10b981;font-weight:400;margin-left:4px">● Live</span></h3>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px">
                            <label style="display:flex;align-items:center;gap:6px;font-size:11px;color:#6b7084"><input type="color" data-cfg="colorAccent" style="width:28px;height:28px;padding:1px;cursor:pointer;border:1px solid #e5e7eb;border-radius:4px"> Accent</label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:11px;color:#6b7084"><input type="color" data-cfg="colorButton" style="width:28px;height:28px;padding:1px;cursor:pointer;border:1px solid #e5e7eb;border-radius:4px"> Button</label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:11px;color:#6b7084"><input type="color" data-cfg="colorBg" style="width:28px;height:28px;padding:1px;cursor:pointer;border:1px solid #e5e7eb;border-radius:4px"> Background</label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:11px;color:#6b7084"><input type="color" data-cfg="colorBgCard" style="width:28px;height:28px;padding:1px;cursor:pointer;border:1px solid #e5e7eb;border-radius:4px"> Card BG</label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:11px;color:#6b7084"><input type="color" data-cfg="colorText" style="width:28px;height:28px;padding:1px;cursor:pointer;border:1px solid #e5e7eb;border-radius:4px"> Text</label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:11px;color:#6b7084"><input type="color" data-cfg="colorTextSecondary" style="width:28px;height:28px;padding:1px;cursor:pointer;border:1px solid #e5e7eb;border-radius:4px"> Text 2nd</label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:11px;color:#6b7084"><input type="color" data-cfg="colorBubbleBot" style="width:28px;height:28px;padding:1px;cursor:pointer;border:1px solid #e5e7eb;border-radius:4px"> Bot Bubble</label>
                            <label style="display:flex;align-items:center;gap:6px;font-size:11px;color:#6b7084"><input type="color" data-cfg="colorBubbleUser" style="width:28px;height:28px;padding:1px;cursor:pointer;border:1px solid #e5e7eb;border-radius:4px"> User Bubble</label>
                        </div>
                    </div>
                </div>
                <div class="qq-card" style="margin-top:14px">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/></svg>Typography</h3>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">Font</td><td>
                            <select data-cfg="fontFamily" style="width:100%;padding:7px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px;font-family:inherit">
                                <option value="Outfit">Outfit</option><option value="Inter">Inter</option><option value="Roboto">Roboto</option><option value="Poppins">Poppins</option><option value="DM Sans">DM Sans</option><option value="Montserrat">Montserrat</option><option value="Playfair Display">Playfair Display</option>
                            </select>
                        </td><td class="ql">Body Size</td><td><input type="number" data-cfg="fontSizeBase" min="10" max="20" style="width:60px"> px</td><td class="ql">Title Size</td><td><input type="number" data-cfg="fontSizeTitle" min="12" max="24" style="width:60px"> px</td></tr>
                    </tbody></table>
                </div>
                <div class="qq-save"><button onclick="qqSave()">Save Changes</button></div>
            </div>

            <!-- GOOGLE MAPS -->
            <div class="qq-section" id="qs-gmaps">
                <div class="qq-card">
                    <h3><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>Google Maps Configuration</h3>
                    <table class="qq-tbl"><tbody>
                        <tr><td class="ql">API Key</td><td><input data-cfg="gmaps" placeholder="AIzaSy..."></td></tr>
                        <tr><td class="ql">Default Country</td><td>
                            <select data-cfg="gmapsCountry" style="width:100%;padding:8px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;font-family:inherit">
                                <option value="us">United States (US)</option>
                                <option value="ca">Canada (CA)</option>
                                <option value="mx">Mexico (MX)</option>
                                <option value="gb">United Kingdom (GB)</option>
                                <option value="es">Spain (ES)</option>
                                <option value="fr">France (FR)</option>
                                <option value="de">Germany (DE)</option>
                                <option value="au">Australia (AU)</option>
                                <option value="">All Countries</option>
                            </select>
                        </td></tr>
                    </tbody></table>
                    <p style="font-size:11px;color:#9ca0b0;margin-top:8px">The API key is used for address autocomplete in the chatbot. Default country restricts suggestions to the selected country.</p>
                </div>
                <div class="qq-save"><button onclick="qqSave()">Save Changes</button></div>
            </div>
        </div>
    </div>
</div>

<div class="qq-toast" id="qq-toast">Settings saved successfully</div>

<script>
// Tab system
function qqTab(btn, id){
    document.querySelectorAll('.qq-tab').forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.qq-section').forEach(s=>s.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('qs-'+id).classList.add('active');
}

// Override admin.js save/render for WP context
document.addEventListener('DOMContentLoaded', function(){
    // Force preview widget to show
    const w=document.querySelector('.qq-preview-box .qq-widget');
    if(w){w.classList.remove('is-hidden');w.classList.add('is-visible');}
    // Start chatbot in preview
    const fab=document.getElementById('qq-fab');
    if(fab)fab.click();
});
</script>
