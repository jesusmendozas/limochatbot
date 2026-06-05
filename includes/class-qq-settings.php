<?php
/**
 * Limochatbot settings API — prefijo lcb_ en hooks para no chocar con quickcodeV2.
 * Las opciones wp_options siguen usando qq_chatbot_* (datos compartidos).
 */
if (!defined('ABSPATH')) exit;

class LCB_Settings {

    const AJAX_NONCE_ACTION = 'lcb_admin_nonce';

    const OPT_CFG = 'qq_chatbot_config';
    const OPT_VEH = 'qq_chatbot_vehicles';
    const OPT_EQS = 'qq_chatbot_extra_qs';
    const OPT_SVC = 'qq_chatbot_services';

    /** Get config with defaults */
    public static function get_config() {
        $defaults = [
            'company'=>'Limo Luxury','phone'=>'(571) 775-1632','website'=>'https://limoluxury.com','email'=>'info@limoluxury.com',
            'gmaps'=>'AIzaSyArdNu3mN7_HMYEBEaBuP5VCi2j1eObfNo','gmapsCountry'=>'us',
            'welcome'=>'Hi, I\'m Amy, I\'m here to help you to get an online quote, please choose from the options below',
            'airportQ'=>'Which airport?','airports'=>'Reagan (DCA),Dulles (IAD),BWI,Other',
            'dirQ'=>'Are you going to or from the airport?','dirOpts'=>'To Airport,From Airport',
            'pickupTo'=>'Where should we pick you up?','pickupFrom'=>'Where are we taking you?',
            'tripQ'=>'One way or round trip?','tripOpts'=>'One Way,Round Trip',
            'dateQ'=>'When is your trip?','timeQ'=>'What time?',
            'returnDateQ'=>'When is your return?','returnTimeQ'=>'Return time?',
            'paxQ'=>'How many passengers?',
            'vehQ'=>"Pick your ride. You can always change this later — we'll help you choose if unsure.",
            'p2pPickup'=>'Where should we pick you up?','p2pDest'=>'Where are you heading?',
            'hourlyPickup'=>'Where should we pick you up?','hourlyDateQ'=>'When do you need service?',
            'hourlyHoursQ'=>'How many hours do you need?',
            'eventTypeQ'=>'What type of event?',
            'events'=>'Wedding:Ceremony reception & more,Prom:Arrive in style,Graduation:Cap gown & a great ride,Concert:Venue drop-off & pickup,Wine / Brewery Tour:Full-day as-directed,Night Out:Safe stylish stress-free,Corporate Event:Conferences galas meetings,Other:Tell us what you need',
            'eventPickup'=>'Where should we pick you up?','eventDest'=>'Where is the event / destination?',
            'eventDateQ'=>'When is the event?',
            'nameQ'=>'Almost done! Your custom quote is being prepared. What name should we put on it?',
            'emailQ'=>'Thanks {name}! Where should we send your quote?',
            'phoneQ'=>'Last step! A phone number so we can confirm any trip details — your quote is on the way.',
            'confirmMsg'=>"Quote request received! We'll get back to you shortly with confirmed pricing. Thank you, {name}!",
            'badgePhone'=>"Used <strong>only for your booking</strong>. We never call/text you with promotions and never share your number.",
            'callMsg'=>"We'd love to hear from you!",
            'cfTitle'=>'We will contact you shortly',
            'cfLine1'=>'Check your email (and your spam just in case)',
            'cfLine2'=>'Click on the link to call us back if you have any questions',
            'cfRating'=>'5.0 on Google · 229 verified reviews · Licensed & Insured',
            'wWidth'=>560,'wHeight'=>780,'wRadius'=>20,'wTyping'=>500,'wPause'=>150,'vehImgH'=>180,
            'trust1'=>'60-Second Quote','trust2'=>'No Obligation','trustRev'=>'5.0',
            'notifyEmail'=>'',
            'fabLabel'=>'Online Quote',
            'googleRating'=>'5.0',
            'googleReviewCount'=>'229',
            // Appearance settings
            'colorAccent'=>'#c8a94e',
            'colorBg'=>'#ffffff',
            'colorBgCard'=>'#f9f6f1',
            'colorText'=>'#2c2a25',
            'colorTextSecondary'=>'#7a7568',
            'colorBubbleBot'=>'#f5f2ec',
            'colorBubbleUser'=>'#2c2a25',
            'colorButton'=>'#c8a94e',
            'fontFamily'=>'Outfit',
            'fontSizeBase'=>'13',
            'fontSizeTitle'=>'14',
            // Auto-open
            'autoOpenEnabled'=>'0',
            'autoOpenSeconds'=>'10',
            'autoOpenPages'=>'all',
            'autoOpenMax'=>'0',
            'autoOpenStopOnClose'=>'1',

            // Brand logo in chat header
            'brandLogoUrl'=>'',
            'brandLogoWidth'=>'120',
            'brandLogoHeight'=>'34',
            'brandLogoHasBg'=>'0',
            'brandLogoBg'=>'#2c2a25',
            'brandLogoBgRadius'=>'10',
            // Vehicle filtering
            'vehMaxSeatsSmallGroup'=>'14',

            // Redirect after booking
            'redirectUrl'=>'',
            // Vehicle prices
            'showVehiclePrices'=>'0',
            // Dynamic pricing
            'pricingEnabled'=>'1',
            'pricingQ'=>'Calculating your personalized quote...',
        ];
        $saved = get_option(self::OPT_CFG, []);
        return wp_parse_args($saved, $defaults);
    }

    /** Get vehicles */
    public static function get_vehicles() {
        $defaults = [
            ['name'=>'Executive Sedan','cat'=>'LUXURY SEDAN','badge'=>'Best for Executive Trips','feat'=>'Luxury Leather · WiFi · Professional Driver','seats'=>3,'bags'=>3,'img'=>'sedan_100.jpeg','color'=>'Black','year'=>'2024',
             'price'=>85,'base_price'=>85,'base_miles'=>20,'extra_mile'=>2.50,'hourly_rate'=>65,'extra_hour_rate'=>55,'minimum_hours'=>2,'tip_pct'=>20,'tax_pct'=>0,'distance_tiers'=>[]],
            ['name'=>'Limousine','cat'=>'STRETCH LIMO','badge'=>'Best for Special Events','feat'=>'Premium Bar · LED Lights · Privacy Partition','seats'=>8,'bags'=>4,'img'=>'limosina.jpeg','color'=>'Black','year'=>'2024',
             'price'=>250,'base_price'=>250,'base_miles'=>20,'extra_mile'=>4.00,'hourly_rate'=>150,'extra_hour_rate'=>130,'minimum_hours'=>3,'tip_pct'=>20,'tax_pct'=>0,'distance_tiers'=>[]],
            ['name'=>'Executive SUV','cat'=>'LUXURY SUV','badge'=>'Best for Groups','feat'=>'Spacious · Leather · Premium Sound','seats'=>6,'bags'=>5,'img'=>'camioneta.jpeg','color'=>'Black','year'=>'2024',
             'price'=>120,'base_price'=>120,'base_miles'=>20,'extra_mile'=>3.00,'hourly_rate'=>85,'extra_hour_rate'=>75,'minimum_hours'=>2,'tip_pct'=>20,'tax_pct'=>0,'distance_tiers'=>[]],
            ['name'=>'Sprinter Van','cat'=>'PREMIUM VAN','badge'=>'Best for Large Groups','feat'=>'WiFi · USB · Standing Room','seats'=>14,'bags'=>14,'img'=>'splinter.jpeg','color'=>'Black','year'=>'2024',
             'price'=>195,'base_price'=>195,'base_miles'=>20,'extra_mile'=>3.50,'hourly_rate'=>125,'extra_hour_rate'=>110,'minimum_hours'=>3,'tip_pct'=>20,'tax_pct'=>0,'distance_tiers'=>[]],
            ['name'=>'Party Bus','cat'=>'PARTY BUS','badge'=>'Best for Celebrations','feat'=>'Sound System · LED · Dance Floor','seats'=>20,'bags'=>0,'img'=>'ban.jpeg','color'=>'Black','year'=>'2024',
             'price'=>350,'base_price'=>350,'base_miles'=>20,'extra_mile'=>5.00,'hourly_rate'=>200,'extra_hour_rate'=>175,'minimum_hours'=>4,'tip_pct'=>20,'tax_pct'=>0,'distance_tiers'=>[]],
        ];
        return get_option(self::OPT_VEH, $defaults);
    }

    /** Get extra questions */
    public static function get_extra_qs() {
        return get_option(self::OPT_EQS, []);
    }

    /** Get services */
    public static function get_services() {
        $defaults = [
            ['id'=>'airport','name'=>'Airport Transfer','sub'=>'DCA · IAD · BWI','visible'=>true,'flow'=>'airport'],
            ['id'=>'p2p','name'=>'Point-to-Point','sub'=>'Door to door, any distance','visible'=>true,'flow'=>'p2p'],
            ['id'=>'hourly','name'=>'Hourly / As-Directed','sub'=>'Minimum 2 hrs · full flexibility','visible'=>true,'flow'=>'hourly'],
            ['id'=>'event','name'=>'Other Service','sub'=>'Weddings, galas, corporate events','visible'=>true,'flow'=>'event'],
            ['id'=>'call','name'=>'Call Us','sub'=>'Speak directly with our team','visible'=>true,'flow'=>'call'],
        ];
        return get_option(self::OPT_SVC, $defaults);
    }

    const OPT_LEADS = 'qq_chatbot_leads';

    /** Register AJAX endpoints (prefijo lcb_ — no comparte hooks con Quick Quote legacy) */
    public static function register_ajax() {
        add_action('wp_ajax_lcb_save_config', [__CLASS__, 'ajax_save_config']);
        add_action('wp_ajax_lcb_send_booking', [__CLASS__, 'ajax_send_booking']);
        add_action('wp_ajax_nopriv_lcb_send_booking', [__CLASS__, 'ajax_send_booking']);
        add_action('wp_ajax_lcb_get_leads', [__CLASS__, 'ajax_get_leads']);
        add_action('wp_ajax_lcb_delete_lead', [__CLASS__, 'ajax_delete_lead']);
        add_action('wp_ajax_lcb_update_lead', [__CLASS__, 'ajax_update_lead']);
        add_action('init', [__CLASS__, 'run_migrations'], 20);
    }

    private static function migration_done($key) {
        return (bool) get_option('lcb_' . $key, false) || (bool) get_option($key, false);
    }

    private static function migration_mark_done($key) {
        update_option('lcb_' . $key, true);
        update_option($key, true);
    }

    /** Run one-time DB migrations after WordPress rewrite API is available */
    public static function run_migrations() {
        self::maybe_migrate_v6();
        self::maybe_migrate_v7_pricing();
    }

    /** One-time migration: add dynamic pricing defaults to vehicles */
    private static function maybe_migrate_v7_pricing() {
        if (self::migration_done('migrated_v7_pricing')) return;

        $pricing_defaults = [
            'Executive Sedan'   => ['base_price'=>85,  'base_miles'=>20, 'extra_mile'=>2.50, 'hourly_rate'=>65,  'extra_hour_rate'=>55,  'minimum_hours'=>2, 'tip_pct'=>20, 'tax_pct'=>0],
            'Limousine'         => ['base_price'=>250, 'base_miles'=>20, 'extra_mile'=>4.00, 'hourly_rate'=>150, 'extra_hour_rate'=>130, 'minimum_hours'=>3, 'tip_pct'=>20, 'tax_pct'=>0],
            'Executive SUV'     => ['base_price'=>120, 'base_miles'=>20, 'extra_mile'=>3.00, 'hourly_rate'=>85,  'extra_hour_rate'=>75,  'minimum_hours'=>2, 'tip_pct'=>20, 'tax_pct'=>0],
            'Sprinter Van'      => ['base_price'=>195, 'base_miles'=>20, 'extra_mile'=>3.50, 'hourly_rate'=>125, 'extra_hour_rate'=>110, 'minimum_hours'=>3, 'tip_pct'=>20, 'tax_pct'=>0],
            'Party Bus'         => ['base_price'=>350, 'base_miles'=>20, 'extra_mile'=>5.00, 'hourly_rate'=>200, 'extra_hour_rate'=>175, 'minimum_hours'=>4, 'tip_pct'=>20, 'tax_pct'=>0],
        ];

        // Generic defaults for vehicles not in the known list
        $generic = ['base_miles'=>20, 'extra_mile'=>2.50, 'hourly_rate'=>65, 'extra_hour_rate'=>55, 'minimum_hours'=>2, 'tip_pct'=>20, 'tax_pct'=>0];

        $vehs = get_option(self::OPT_VEH, []);
        $changed = false;
        foreach ($vehs as &$v) {
            if (!empty($v['base_price']) && !empty($v['extra_mile'])) continue; // already has pricing
            $name = $v['name'] ?? '';
            $defaults = $pricing_defaults[$name] ?? $generic;
            // Set base_price from existing price if not in known list
            if (!isset($pricing_defaults[$name]) && !empty($v['price'])) {
                $defaults['base_price'] = floatval($v['price']);
            }
            foreach ($defaults as $key => $val) {
                if (!isset($v[$key]) || $v[$key] === '' || $v[$key] === null) {
                    $v[$key] = $val;
                    $changed = true;
                }
            }
            if (!isset($v['distance_tiers'])) {
                $v['distance_tiers'] = [];
                $changed = true;
            }
        }
        unset($v);

        if ($changed) {
            update_option(self::OPT_VEH, $vehs);
        }

        // Enable pricing in config
        $cfg = get_option(self::OPT_CFG, []);
        if (!isset($cfg['pricingEnabled'])) {
            $cfg['pricingEnabled'] = '1';
            update_option(self::OPT_CFG, $cfg);
        }

        self::migration_mark_done('migrated_v7_pricing');
    }

    /** One-time migration to V6 defaults (Amy welcome, 2s typing, prices, redirect) */
    private static function maybe_migrate_v6() {
        if (self::migration_done('migrated_v6')) return;
        $cfg = get_option(self::OPT_CFG, []);
        // Update welcome message if it's still the old default
        $old_welcome = 'Welcome to <strong>Limo Luxury</strong>. Please choose your trip below.';
        if (empty($cfg['welcome']) || $cfg['welcome'] === $old_welcome) {
            $cfg['welcome'] = "Hi, I'm Amy, I'm here to help you to get an online quote, please choose from the options below";
        }
        // Update typing speed to 2 seconds
        if (empty($cfg['wTyping']) || $cfg['wTyping'] == 500) {
            $cfg['wTyping'] = 2000;
        }
        // Enable vehicle prices by default
        $cfg['showVehiclePrices'] = '1';
        // Create thank-you page if it doesn't exist and set redirect URL
        if (empty($cfg['redirectUrl'])) {
            $thank_you_page = get_page_by_path('thank-you');
            if (!$thank_you_page) {
                $page_id = wp_insert_post([
                    'post_title'   => 'Thank You',
                    'post_name'    => 'thank-you',
                    'post_content' => '<!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center">Quote Request Received!</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">We will contact you shortly with your personalized quote.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list">
<li>Check your email (and your spam folder, just in case)</li>
<li>We typically respond within 15 minutes during business hours</li>
<li>Feel free to call us if you have any questions</li>
</ul>
<!-- /wp:list -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Thank you for choosing Limo Luxury!</strong></p>
<!-- /wp:paragraph -->',
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                ]);
                if ($page_id && !is_wp_error($page_id)) {
                    $cfg['redirectUrl'] = get_permalink($page_id);
                } else {
                    $cfg['redirectUrl'] = home_url('/thank-you/');
                }
            } else {
                $permalink = get_permalink($thank_you_page->ID);
                $cfg['redirectUrl'] = $permalink ?: home_url('/thank-you/');
            }
        }
        update_option(self::OPT_CFG, $cfg);

        // Add default prices to existing vehicles
        $vehs = get_option(self::OPT_VEH, []);
        $default_prices = [
            'Executive Sedan' => 85,
            'Limousine' => 250,
            'Executive SUV' => 120,
            'Sprinter Van' => 195,
            'Party Bus' => 350,
        ];
        foreach ($vehs as &$v) {
            if (empty($v['price']) && isset($default_prices[$v['name']])) {
                $v['price'] = $default_prices[$v['name']];
            }
        }
        update_option(self::OPT_VEH, $vehs);

        self::migration_mark_done('migrated_v6');
    }

    /** AJAX: Save all settings */
    public static function ajax_save_config() {
        check_ajax_referer(self::AJAX_NONCE_ACTION, 'nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');

        $cfg = json_decode(stripslashes($_POST['config'] ?? '{}'), true);
        $vehs = json_decode(stripslashes($_POST['vehicles'] ?? '[]'), true);
        $eqs = json_decode(stripslashes($_POST['extraQs'] ?? '[]'), true);
        $svcs = json_decode(stripslashes($_POST['services'] ?? '[]'), true);

        update_option(self::OPT_CFG, $cfg);
        update_option(self::OPT_VEH, $vehs);
        update_option(self::OPT_EQS, $eqs);
        if (!empty($svcs)) update_option(self::OPT_SVC, $svcs);

        wp_send_json_success('Saved');
    }

    /** AJAX: Send booking email via wp_mail + save lead */
    public static function ajax_send_booking() {
        $data = json_decode(stripslashes($_POST['booking'] ?? '{}'), true);
        if (empty($data)) wp_send_json_error('No data');

        // Save lead to database
        self::save_lead($data);

        // PRO: Analytics saving removed

        $cfg = self::get_config();
        $to = !empty($cfg['notifyEmail']) ? $cfg['notifyEmail'] : $cfg['email'];
        if (empty($to)) $to = get_option('admin_email');

        $name = sanitize_text_field($data['name'] ?? 'Unknown');
        $email = sanitize_email($data['email'] ?? '');
        $phone = sanitize_text_field($data['phone'] ?? '');
        $type = sanitize_text_field($data['type'] ?? '');

        $subject = "New Booking Request: {$type} — {$name}";

        $body = "New booking request from {$cfg['company']}:\n\n";
        $body .= "Type: {$type}\n";
        $body .= "Name: {$name}\n";
        $body .= "Email: {$email}\n";
        $body .= "Phone: {$phone}\n";
        if (!empty($data['trip'])) $body .= "Trip: {$data['trip']}\n";
        if (!empty($data['date'])) $body .= "Date: {$data['date']}\n";
        if (!empty($data['time'])) $body .= "Time: {$data['time']}\n";
        if (!empty($data['vehicle'])) $body .= "Vehicle: {$data['vehicle']}\n";
        if (!empty($data['pax'])) $body .= "Passengers: {$data['pax']}\n";
        if (!empty($data['pickup'])) $body .= "Pickup: {$data['pickup']}\n";
        if (!empty($data['dropoff'])) $body .= "Destination: {$data['dropoff']}\n";
        if (!empty($data['dest'])) $body .= "Destination: {$data['dest']}\n";
        if (!empty($data['airport'])) $body .= "Airport: {$data['airport']}\n";
        if (!empty($data['returnDate'])) $body .= "Return: {$data['returnDate']} {$data['returnTime']}\n";
        if (!empty($data['hours'])) $body .= "Hours: {$data['hours']}\n";
        if (!empty($data['extra'])) {
            $body .= "\nAdditional Info:\n";
            foreach ($data['extra'] as $q => $a) {
                $body .= "  {$q}: {$a}\n";
            }
        }

        $headers = ['Content-Type: text/plain; charset=UTF-8'];
        if ($email) $headers[] = "Reply-To: {$name} <{$email}>";

        $sent = wp_mail($to, $subject, $body, $headers);

        // PRO: SMS, Webhook, Google Calendar features removed

        wp_send_json_success(['sent' => $sent]);
    }

    /** Save a lead to wp_options */
    private static function save_lead($data) {
        $leads = get_option(self::OPT_LEADS, []);
        $lead = [
            'id'        => uniqid('lead_'),
            'ts'        => current_time('c'),
            'name'      => sanitize_text_field($data['name'] ?? ''),
            'email'     => sanitize_email($data['email'] ?? ''),
            'phone'     => sanitize_text_field($data['phone'] ?? ''),
            'type'      => sanitize_text_field($data['type'] ?? ''),
            'trip'      => sanitize_text_field($data['trip'] ?? ''),
            'vehicle'   => sanitize_text_field($data['vehicle'] ?? ''),
            'pickup'    => sanitize_text_field($data['pickup'] ?? ''),
            'dropoff'   => sanitize_text_field($data['dropoff'] ?? $data['dest'] ?? ''),
            'date'      => sanitize_text_field($data['date'] ?? ''),
            'time'      => sanitize_text_field($data['time'] ?? ''),
            'pax'       => intval($data['pax'] ?? 0),
            'hours'     => intval($data['hours'] ?? 0),
            'returnDate'=> sanitize_text_field($data['returnDate'] ?? ''),
            'returnTime'=> sanitize_text_field($data['returnTime'] ?? ''),
            'extra'     => $data['extra'] ?? [],
            'eventType' => sanitize_text_field($data['eventType'] ?? ''),
            'tripStatus'=> 'not confirmed',
            'notes'     => '',
        ];
        array_unshift($leads, $lead); // newest first
        $leads = array_slice($leads, 0, 200); // cap at 200
        update_option(self::OPT_LEADS, $leads);
    }

    /** AJAX: Get leads for admin display */
    public static function ajax_get_leads() {
        check_ajax_referer(self::AJAX_NONCE_ACTION, 'nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');
        $leads = get_option(self::OPT_LEADS, []);
        wp_send_json_success($leads);
    }

    /** AJAX: Delete a single lead */
    public static function ajax_delete_lead() {
        check_ajax_referer(self::AJAX_NONCE_ACTION, 'nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');
        $id = sanitize_text_field($_POST['lead_id'] ?? '');
        $leads = get_option(self::OPT_LEADS, []);
        $leads = array_values(array_filter($leads, function($l) use ($id) { return ($l['id'] ?? '') !== $id; }));
        update_option(self::OPT_LEADS, $leads);
        wp_send_json_success('Deleted');
    }

    /** AJAX: Update lead trip status and notes */
    public static function ajax_update_lead() {
        check_ajax_referer(self::AJAX_NONCE_ACTION, 'nonce');
        if (!current_user_can('manage_options')) wp_send_json_error('Unauthorized');

        $id = sanitize_text_field($_POST['lead_id'] ?? '');
        if (empty($id)) wp_send_json_error('Missing lead id');

        $trip_status = sanitize_text_field($_POST['trip_status'] ?? '');
        if (!in_array($trip_status, ['confirmed', 'not confirmed'], true)) {
            $trip_status = 'not confirmed';
        }
        $notes = sanitize_textarea_field($_POST['notes'] ?? '');

        $leads = get_option(self::OPT_LEADS, []);
        foreach ($leads as &$lead) {
            if (($lead['id'] ?? '') !== $id) continue;
            if (isset($_POST['trip_status'])) $lead['tripStatus'] = $trip_status;
            if (isset($_POST['notes'])) $lead['notes'] = $notes;
            update_option(self::OPT_LEADS, $leads);
            wp_send_json_success('Updated');
        }
        unset($lead);

        wp_send_json_error('Lead not found');
    }

    /* ═══ PRO FEATURES REMOVED ═══ */
}

// Alias interno por compatibilidad con vistas que aún mencionan QQ_Settings
if (!class_exists('QQ_Settings', false)) {
    class_alias('LCB_Settings', 'QQ_Settings');
}
