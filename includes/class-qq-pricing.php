<?php
/**
 * QQ Pricing Engine — calculates route prices per vehicle
 * Adapted from QuickCode V2 pricing logic.
 */
if (!defined('ABSPATH')) exit;

class LCB_Pricing {

    /**
     * Register AJAX endpoints for price calculation
     */
    public static function register_ajax() {
        add_action('wp_ajax_lcb_calculate_prices', [__CLASS__, 'ajax_calculate_prices']);
        add_action('wp_ajax_nopriv_lcb_calculate_prices', [__CLASS__, 'ajax_calculate_prices']);
    }

    /**
     * AJAX: Calculate prices for all vehicles based on route/hours
     */
    public static function ajax_calculate_prices() {
        $pickup     = sanitize_text_field($_POST['pickup'] ?? '');
        $dropoff    = sanitize_text_field($_POST['dropoff'] ?? '');
        $type       = sanitize_text_field($_POST['service_type'] ?? 'p2p'); // p2p, hourly, airport
        $hours      = intval($_POST['hours'] ?? 0);
        $pax        = intval($_POST['pax'] ?? 1);
        $round_trip = ($_POST['round_trip'] ?? '0') === '1';

        $cfg  = LCB_Settings::get_config();
        $vehs = LCB_Settings::get_vehicles();

        // For p2p/airport: calculate distance via Google Maps Distance Matrix API
        $distance_miles = 0;
        $duration_min   = 0;

        if (in_array($type, ['p2p', 'airport']) && $pickup && $dropoff && !empty($cfg['gmaps'])) {
            $route = self::get_route_distance($pickup, $dropoff, $cfg['gmaps']);
            if ($route) {
                $distance_miles = $route['miles'];
                $duration_min   = $route['duration_min'];
            }
        }

        // Smart filter: show vehicles that fit the group but aren't massively oversized
        $max_small_group = intval($cfg['vehMaxSeatsSmallGroup'] ?? 14);
        $max_cap = max(4, $pax * 3);

        // Tier 1: tight fit (pax <= seats <= pax*3, min cap 4)
        $pool = array_filter($vehs, function($v) use ($pax, $max_cap) {
            $s = intval($v['seats'] ?? 0);
            return $s >= $pax && $s <= $max_cap;
        });

        // Tier 2: widen to pax*5
        if (empty($pool)) {
            $pool = array_filter($vehs, function($v) use ($pax) {
                $s = intval($v['seats'] ?? 0);
                return $s >= $pax && $s <= $pax * 5;
            });
        }

        // Tier 3: any vehicle that fits
        if (empty($pool)) {
            $pool = array_filter($vehs, function($v) use ($pax) {
                return (intval($v['seats'] ?? 0)) >= $pax;
            });
        }

        // Tier 4: fallback — all vehicles
        if (empty($pool)) {
            $pool = $vehs;
        }

        // Sort by closest seat count to pax
        usort($pool, function($a, $b) use ($pax) {
            return abs(intval($a['seats'] ?? 0) - $pax) - abs(intval($b['seats'] ?? 0) - $pax);
        });

        // Calculate price for each filtered vehicle
        $results = [];
        foreach ($pool as $v) {
            $seats = intval($v['seats'] ?? 0);

            $pricing = self::calculate_vehicle_price($v, $type, $distance_miles, $hours, $round_trip);

            $results[] = [
                'name'       => $v['name'],
                'cat'        => $v['cat'] ?? '',
                'seats'      => $seats,
                'bags'       => intval($v['bags'] ?? 0),
                'img'        => $v['img'] ?? '',
                'imgData'    => $v['imgData'] ?? '',
                'price'      => $pricing['total'],
                'subtotal'   => $pricing['subtotal'],
                'tip'        => $pricing['tip'],
                'tax'        => $pricing['tax'],
                'breakdown'  => $pricing['breakdown'],
                'distance'   => round($distance_miles, 2),
                'duration'   => $duration_min,
            ];
        }

        // Sort by price ascending
        usort($results, function ($a, $b) {
            return $a['price'] <=> $b['price'];
        });

        wp_send_json_success([
            'vehicles'      => $results,
            'distance_miles'=> round($distance_miles, 2),
            'duration_min'  => $duration_min,
        ]);
    }

    /**
     * Calculate price for a single vehicle
     *
     * @param array  $vehicle    Vehicle data with pricing fields
     * @param string $type       Service type: p2p, airport, hourly, event
     * @param float  $distance   Distance in miles (for p2p/airport)
     * @param int    $hours      Hours requested (for hourly)
     * @param bool   $round_trip Whether this is a round trip (doubles the fare)
     * @return array ['total', 'subtotal', 'tip', 'tax', 'breakdown']
     */
    public static function calculate_vehicle_price($vehicle, $type, $distance = 0, $hours = 0, $round_trip = false) {
        $base_price     = floatval($vehicle['base_price'] ?? $vehicle['price'] ?? 0);
        $base_miles     = intval($vehicle['base_miles'] ?? 20);
        $extra_mile     = floatval($vehicle['extra_mile'] ?? 0);
        $hourly_rate    = floatval($vehicle['hourly_rate'] ?? 0);
        $extra_hour_rate= floatval($vehicle['extra_hour_rate'] ?? 0);
        $minimum_hours  = intval($vehicle['minimum_hours'] ?? 2);
        $tip_pct        = floatval($vehicle['tip_pct'] ?? 0);
        $tax_pct        = floatval($vehicle['tax_pct'] ?? 0);
        $distance_tiers = $vehicle['distance_tiers'] ?? [];

        $subtotal  = 0;
        $breakdown = [];

        if (in_array($type, ['p2p', 'airport'])) {
            // ═══ POINT-TO-POINT / AIRPORT: Distance-based pricing ═══
            if ($distance <= $base_miles) {
                // Distance within base miles → flat base price
                $subtotal = $base_price;
                $breakdown[] = [
                    'desc'   => "Base price (up to {$base_miles} mi)",
                    'amount' => $base_price,
                ];
            } else {
                // Distance exceeds base miles
                $subtotal = $base_price;
                $breakdown[] = [
                    'desc'   => "Base price (first {$base_miles} mi)",
                    'amount' => $base_price,
                ];

                $remaining = $distance - $base_miles;
                $current   = $base_miles;

                // Check for distance tiers
                $has_tiers = false;
                $first_tier_start = PHP_INT_MAX;
                if (!empty($distance_tiers) && is_array($distance_tiers)) {
                    usort($distance_tiers, function ($a, $b) {
                        return ($a['start_miles'] ?? 0) <=> ($b['start_miles'] ?? 0);
                    });
                    $first_tier_start = intval($distance_tiers[0]['start_miles'] ?? PHP_INT_MAX);
                    $has_tiers = ($distance > $first_tier_start);
                }

                if ($has_tiers) {
                    // Miles before first tier: use extra_mile rate
                    if ($current < $first_tier_start && $remaining > 0) {
                        $miles_before = min($first_tier_start - $current, $remaining);
                        $cost = round($miles_before * $extra_mile, 2);
                        $subtotal += $cost;
                        $breakdown[] = [
                            'desc'   => "Miles {$current}–" . ($current + $miles_before) . " @ \${$extra_mile}/mi",
                            'amount' => $cost,
                        ];
                        $remaining -= $miles_before;
                        $current   += $miles_before;
                    }

                    // Apply each tier
                    for ($i = 0; $i < count($distance_tiers) && $remaining > 0; $i++) {
                        $tier_start = intval($distance_tiers[$i]['start_miles'] ?? 0);
                        $tier_rate  = floatval($distance_tiers[$i]['rate_per_mile'] ?? 0);
                        $tier_end   = isset($distance_tiers[$i + 1])
                            ? intval($distance_tiers[$i + 1]['start_miles'])
                            : PHP_INT_MAX;

                        if ($current < $tier_start) continue;

                        $miles_in_tier = min($tier_end - $current, $remaining);
                        if ($miles_in_tier > 0) {
                            $cost = round($miles_in_tier * $tier_rate, 2);
                            $subtotal += $cost;
                            $end = $current + $miles_in_tier;
                            $breakdown[] = [
                                'desc'   => "Miles {$current}–{$end} @ \${$tier_rate}/mi (tier)",
                                'amount' => $cost,
                            ];
                            $remaining -= $miles_in_tier;
                            $current   += $miles_in_tier;
                        }
                    }
                } else {
                    // No tiers → simple extra mile rate
                    $cost = round($remaining * $extra_mile, 2);
                    $subtotal += $cost;
                    if ($cost > 0) {
                        $breakdown[] = [
                            'desc'   => round($remaining, 1) . " extra miles @ \${$extra_mile}/mi",
                            'amount' => $cost,
                        ];
                    }
                }
            }
        } elseif (in_array($type, ['hourly', 'event'])) {
            // ═══ HOURLY / EVENT: Time-based pricing ═══
            if ($hourly_rate <= 0) {
                // Fallback: use base_price as flat rate
                $subtotal = $base_price;
                $breakdown[] = ['desc' => 'Flat rate', 'amount' => $base_price];
            } else {
                if ($hours <= $minimum_hours) {
                    $subtotal = $hourly_rate * max($hours, $minimum_hours);
                    $breakdown[] = [
                        'desc'   => max($hours, $minimum_hours) . " hrs @ \${$hourly_rate}/hr" . ($hours < $minimum_hours ? " (min {$minimum_hours})" : ""),
                        'amount' => $subtotal,
                    ];
                } else {
                    $base_cost = $hourly_rate * $minimum_hours;
                    $extra_hrs = $hours - $minimum_hours;
                    $extra_cost = $extra_hrs * ($extra_hour_rate ?: $hourly_rate);
                    $subtotal = $base_cost + $extra_cost;
                    $breakdown[] = [
                        'desc'   => "{$minimum_hours} hrs @ \${$hourly_rate}/hr",
                        'amount' => $base_cost,
                    ];
                    $rate_used = $extra_hour_rate ?: $hourly_rate;
                    $breakdown[] = [
                        'desc'   => "{$extra_hrs} extra hrs @ \${$rate_used}/hr",
                        'amount' => $extra_cost,
                    ];
                }
            }
        }

        // Round trip: double the fare
        if ($round_trip && in_array($type, ['p2p', 'airport'])) {
            $one_way = $subtotal;
            $subtotal = round($subtotal * 2, 2);
            $breakdown[] = [
                'desc'   => 'Round trip (×2)',
                'amount' => $one_way,
            ];
        }

        // Calculate tip and tax
        $tip = round($subtotal * ($tip_pct / 100), 2);
        $tax = round($subtotal * ($tax_pct / 100), 2);
        $total = round($subtotal + $tip + $tax, 2);

        if ($tip > 0) {
            $breakdown[] = ['desc' => "Gratuity ({$tip_pct}%)", 'amount' => $tip];
        }
        if ($tax > 0) {
            $breakdown[] = ['desc' => "Tax ({$tax_pct}%)", 'amount' => $tax];
        }

        return [
            'subtotal'  => round($subtotal, 2),
            'tip'       => $tip,
            'tax'       => $tax,
            'total'     => $total,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Get route distance using Google Maps Distance Matrix API
     *
     * @param string $origin      Origin address
     * @param string $destination Destination address
     * @param string $api_key     Google Maps API key
     * @return array|null ['miles', 'km', 'duration_min', 'duration_text']
     */
    private static function get_route_distance($origin, $destination, $api_key) {
        $url = 'https://maps.googleapis.com/maps/api/distancematrix/json?' . http_build_query([
            'origins'      => $origin,
            'destinations' => $destination,
            'units'        => 'imperial',
            'key'          => $api_key,
        ]);

        $response = wp_remote_get($url, ['timeout' => 10]);
        if (is_wp_error($response)) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('QQ Pricing — Distance Matrix error: ' . $response->get_error_message());
            }
            return null;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        if (empty($body['rows'][0]['elements'][0]['status']) || $body['rows'][0]['elements'][0]['status'] !== 'OK') {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('QQ Pricing — Distance Matrix status: ' . ($body['rows'][0]['elements'][0]['status'] ?? 'UNKNOWN'));
            }
            return null;
        }

        $element = $body['rows'][0]['elements'][0];
        $meters  = $element['distance']['value'] ?? 0;
        $seconds = $element['duration']['value'] ?? 0;

        return [
            'miles'         => round($meters / 1609.344, 2),
            'km'            => round($meters / 1000, 2),
            'duration_min'  => round($seconds / 60),
            'duration_text' => $element['duration']['text'] ?? '',
        ];
    }
}
