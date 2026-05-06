<?php
/*
Plugin Name: RCMB Webhook Handler
Description: Sends WPForms submission to NoPaperForms with proper phone parsing.
Requires Plugins: WPForms
*/

if (!defined('ABSPATH')) {
    exit;
}

// Load Composer autoload from plugin folder
$autoload = plugin_dir_path(__FILE__) . 'vendor/autoload.php';

if (file_exists($autoload)) {
    require_once $autoload;
} else {
    error_log('RCMB: autoload NOT found');
    return;
}

use libphonenumber\PhoneNumberUtil;

function rcmb_utm_keys() {
    return [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
    ];
}

add_action('init', function () {
    foreach (rcmb_utm_keys() as $key) {
        if (empty($_GET[$key])) {
            continue;
        }

        $value = sanitize_text_field(wp_unslash($_GET[$key]));

        setcookie(
            'rcmb_' . $key,
            $value,
            time() + (30 * DAY_IN_SECONDS),
            COOKIEPATH ?: '/',
            COOKIE_DOMAIN,
            is_ssl(),
            true
        );

        $_COOKIE['rcmb_' . $key] = $value;
    }
});

function rcmb_get_utm_value($key, $default = '') {
    $cookie_key = 'rcmb_' . $key;

    if (empty($_COOKIE[$cookie_key])) {
        return $default;
    }

    return sanitize_text_field(wp_unslash($_COOKIE[$cookie_key]));
}


// Hook for ALL forms first (safer)
add_action('wpforms_process', 'rcmb_nopaperforms_webhook', 20, 3);

function rcmb_nopaperforms_webhook($fields, $entry, $form_data) {

    error_log('RCMB: WPForms fired for form ID: ' . ($form_data['id'] ?? 'unknown'));

    // Restrict to your form
    if ((int)$form_data['id'] !== 401) {
        return;
    }

    $url = 'https://api.nopaperforms.io/lead/v1/createOrUpdate';

    $raw_phone = trim($fields[4]['value'] ?? '');

    $country_calling_code = '';
    $mobile = '';

    try {
        $phoneUtil = PhoneNumberUtil::getInstance();
        $phoneNumber = $phoneUtil->parse($raw_phone, 'IN');

        if (!$phoneUtil->isValidNumber($phoneNumber)) {
            error_log('RCMB invalid phone: ' . $raw_phone);
            return;
        }

        $country_calling_code = '+' . $phoneNumber->getCountryCode();
        $mobile = (string) $phoneNumber->getNationalNumber();

        error_log('RCMB parsed: ' . $country_calling_code . ' ' . $mobile);

    } catch (\Throwable $e) {
        error_log('RCMB parse error: ' . $e->getMessage());
        return;
    }

    $utm_source = rcmb_get_utm_value('utm_source', 'Direct');
    $utm_medium = rcmb_get_utm_value('utm_medium');
    $utm_campaign = rcmb_get_utm_value('utm_campaign');

    $candidate_urls = [];

    if (!empty($_POST['page_url'])) {
        $candidate_urls[] = wp_unslash($_POST['page_url']);
    }

    if (!empty($_SERVER['REQUEST_URI'])) {
        $scheme = is_ssl() ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? '';
        if ($host !== '') {
            $candidate_urls[] = $scheme . $host . wp_unslash($_SERVER['REQUEST_URI']);
        }
    }

    if (!empty($_SERVER['HTTP_REFERER'])) {
        $candidate_urls[] = wp_unslash($_SERVER['HTTP_REFERER']);
    }

    foreach ($candidate_urls as $candidate_url) {
        $query = parse_url($candidate_url, PHP_URL_QUERY);
        if (!$query) {
            continue;
        }

        parse_str($query, $query_params);

        if (!empty($query_params['utm_source'])) {
            $utm_source = sanitize_text_field($query_params['utm_source']);
        }

        if (!empty($query_params['utm_medium'])) {
            $utm_medium = sanitize_text_field($query_params['utm_medium']);
        }

        if (!empty($query_params['utm_campaign'])) {
            $utm_campaign = sanitize_text_field($query_params['utm_campaign']);
        }

        if ($utm_source !== '' || $utm_medium !== '' || $utm_campaign !== '') {
            break;
        }
    }

    error_log('RCMB page_url POST: ' . (!empty($_POST['page_url']) ? wp_unslash($_POST['page_url']) : ''));
    error_log('RCMB referer: ' . (!empty($_SERVER['HTTP_REFERER']) ? wp_unslash($_SERVER['HTTP_REFERER']) : ''));
    error_log('RCMB captured UTM: ' . wp_json_encode([
        'source' => $utm_source,
        'medium' => $utm_medium,
        'campaign' => $utm_campaign,
    ]));

    $payload = [
        'name'                 => $fields[1]['value'] ?? '',
        'email'                => $fields[2]['value'] ?? '',
        'search_criteria'      => 'email',
        'state'                => $fields[22]['value'] ?? '',
        'city'                 => $fields[23]['value'] ?? '',
        'campus'               => $fields[8]['value'] ?? '',
        'mobile'               => $mobile,
        'country_calling_code' => $country_calling_code,
        'source'   => $utm_source,
        'medium'   => $utm_medium,
        'campaign' => $utm_campaign,
    ];

    error_log('RCMB payload: ' . wp_json_encode($payload));

    $response = wp_remote_post($url, [
        'timeout' => 30,
        'headers' => [
            'Content-Type' => 'application/json',
            'access-key'   => '77284465a5dc44ae91516c3e9827f5c6',
            'secret-key'   => '5e365888b6324a3caf790fecb96b9728',
        ],
        'body' => wp_json_encode($payload),
    ]);

    if (is_wp_error($response)) {
        // WordPress HTTP layer failed (timeout, DNS, SSL, etc.) — never reached NoPaperForms
        error_log('RCMB [WP_Error] code='    . $response->get_error_code());
        error_log('RCMB [WP_Error] message=' . $response->get_error_message());
    } else {
        $resp_code = wp_remote_retrieve_response_code($response);
        $resp_body = wp_remote_retrieve_body($response);
        $decoded   = json_decode($resp_body, true);

        error_log('RCMB [API] HTTP code: '    . $resp_code);
        error_log('RCMB [API] raw body: '     . $resp_body);

        if (is_array($decoded)) {
            error_log('RCMB [API] status: '   . ($decoded['status']  ?? 'n/a'));
            error_log('RCMB [API] message: '  . ($decoded['message'] ?? 'n/a'));

            if (!empty($decoded['data']['lead_id'])) {
                error_log('RCMB [API] lead_id: ' . $decoded['data']['lead_id']);
            }

            if (!empty($decoded['data']['error_list'])) {
                foreach ($decoded['data']['error_list'] as $field => $errors) {
                    $detail = is_array($errors) ? implode(', ', $errors) : (string) $errors;
                    error_log('RCMB [API] error_list[' . $field . ']: ' . $detail);
                }
            }
        } else {
            error_log('RCMB [API] body could not be JSON-decoded');
        }
    }

    // --- Error detection & redirect blocking ---
    $api_failed   = false;
    $user_message = '';
    $console_data = [];

    if (is_wp_error($response)) {
        $api_failed   = true;
        $user_message = 'Could not reach the server. Please try again.';
        $console_data = [
            'wp_error_code'    => $response->get_error_code(),
            'wp_error_message' => $response->get_error_message(),
        ];
    } else {
        $r_code    = (int) wp_remote_retrieve_response_code($response);
        $r_decoded = json_decode(wp_remote_retrieve_body($response), true);

        if ($r_code >= 400 || (isset($r_decoded['status']) && !$r_decoded['status'])) {
            $api_failed   = true;
            $console_data = ['http_code' => $r_code, 'response' => $r_decoded];

            if (!empty($r_decoded['data']['error_list'])) {
                $parts = [];
                foreach ($r_decoded['data']['error_list'] as $field => $errors) {
                    $parts[] = is_array($errors) ? implode(', ', $errors) : (string) $errors;
                }
                $raw_message  = implode(' ', $parts);
                $user_message = (stripos($raw_message, 'course is required') !== false)
                    ? 'Your phone number or email address is already registered with us.'
                    : $raw_message;
            } else {
                $user_message = $r_decoded['message'] ?? 'Submission failed. Please try again.';
            }
        }
    }

    if ($api_failed) {
        // Output console.error on the same page (redirect is blocked, same PHP request)
        add_action('wp_footer', function () use ($console_data) {
            echo '<script>console.group("RCMB Webhook Error"); console.error(' . wp_json_encode($console_data) . '); console.groupEnd();</script>' . "\n";
        });

        // Inject WPForms header error — this blocks the thank-you redirect
        wpforms()->process->errors[$form_data['id']]['header'] = sanitize_text_field($user_message);

        // Log the failed attempt (no WPForms entry_id — entry was never saved)
        rcmb_save_webhook_log(0, $form_data['id'] ?? '', $payload, $response);
        return;
    }

    // Success: cache payload+response so the complete hook can log with the real entry_id
    rcmb_webhook_cache((int) $form_data['id'], ['payload' => $payload, 'response' => $response]);
}

/**
 * Shared in-process cache between the two hooks (same PHP request, static variable).
 */
function rcmb_webhook_cache($form_id, $data = null) {
    static $cache = [];
    if ($data !== null) {
        $cache[$form_id] = $data;
    }
    return $cache[$form_id] ?? null;
}

// Secondary hook: only fires on successful submissions (entry saved, no errors injected)
add_action('wpforms_process_complete', 'rcmb_nopaperforms_log_webhook', 10, 4);
function rcmb_nopaperforms_log_webhook($fields, $entry, $form_data, $entry_id) {
    if ((int) $form_data['id'] !== 401) {
        return;
    }
    $cached = rcmb_webhook_cache((int) $form_data['id']);
    if (!$cached) {
        return;
    }
    rcmb_save_webhook_log($entry_id, $form_data['id'], $cached['payload'], $cached['response']);
}

add_action('init', function () {
    register_post_type('rcmb_webhook_log', [
        'labels' => [
            'name' => 'RCMB Merito Logs',
            'singular_name' => 'RCMB Merito Log',
            'menu_name' => 'Merito Logs',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'capabilities' => [
            'create_posts' => 'do_not_allow',
        ],
        'map_meta_cap' => true,
        'menu_icon' => 'dashicons-list-view',
        'supports' => ['title'],
    ]);
});

function rcmb_save_webhook_log($entry_id, $form_id, $payload, $response) {
    $response_code = '';
    $response_body = '';
    $response_message = '';
    $error_message = '';
    $lead_id = '';
    $status_label = 'error';

    if (is_wp_error($response)) {
        $error_message = $response->get_error_message();
    } else {
        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        $decoded = json_decode($response_body, true);

        if (is_array($decoded)) {
            $response_message = $decoded['message'] ?? '';
            $lead_id = $decoded['data']['lead_id'] ?? '';

            if (!empty($decoded['status']) && $response_code >= 200 && $response_code < 300) {
                $status_label = 'success';
            }

            if (!empty($decoded['data']['error_list'])) {
                $parts = [];
                foreach ($decoded['data']['error_list'] as $key => $value) {
                    $parts[] = $key . ': ' . (is_array($value) ? implode(', ', $value) : $value);
                }
                $error_message = implode(' | ', $parts);
            }
        } else {
            $error_message = $response_body;
        }
    }

    $post_id = wp_insert_post([
        'post_type' => 'rcmb_webhook_log',
        'post_title' => 'Entry #' . $entry_id . ' - ' . strtoupper($status_label),
        'post_status' => 'publish',
    ]);

    if (!$post_id || is_wp_error($post_id)) {
        error_log('RCMB failed to create webhook log');
        return;
    }

    foreach ([
        'entry_id' => $entry_id,
        'form_id' => $form_id,
        'status_label' => $status_label,
        'name' => $payload['name'] ?? '',
        'email' => $payload['email'] ?? '',
        'state' => $payload['state'] ?? '',
        'city' => $payload['city'] ?? '',
        'campus' => $payload['campus'] ?? '',
        'country_calling_code' => $payload['country_calling_code'] ?? '',
        'mobile' => $payload['mobile'] ?? '',
        'source' => $payload['source'] ?? '',
        'medium' => $payload['medium'] ?? '',
        'campaign' => $payload['campaign'] ?? '',
        'response_code' => $response_code,
        'response_message' => $response_message,
        'error_message' => $error_message,
        'lead_id' => $lead_id,
        'request_payload' => wp_json_encode($payload, JSON_PRETTY_PRINT),
        'response_body' => $response_body,
    ] as $key => $value) {
        update_post_meta($post_id, $key, $value);
    }
}

add_filter('manage_rcmb_webhook_log_posts_columns', function () {
    return [
        'cb' => '<input type="checkbox" />',
        'log_ref' => 'Log',
        'status_label' => 'Status',
        'entry_id' => 'WPForms Entry',
        'name' => 'Name',
        'email' => 'Email',
        'country_calling_code' => 'Code',
        'mobile' => 'Mobile',
        'state' => 'State',
        'city' => 'City',
        'campus' => 'Program',
        'source' => 'Source',
        'medium' => 'Medium',
        'campaign' => 'Campaign',
        'response_code' => 'HTTP',
        'response_message' => 'Success Message',
        'error_message' => 'Error Message',
        'lead_id' => 'Lead ID',
        'date' => 'Date',
    ];
});

add_action('manage_rcmb_webhook_log_posts_custom_column', function ($column, $post_id) {
    if ($column === 'log_ref') {
        echo esc_html(get_the_title($post_id));
        return;
    }

    $value = get_post_meta($post_id, $column, true);

    if ($column === 'status_label') {
        $color = $value === 'success' ? '#008a20' : '#b32d2e';
        echo '<strong style="color:' . esc_attr($color) . ';">' . esc_html(strtoupper($value)) . '</strong>';
        return;
    }

    if ($column === 'entry_id' && $value !== '') {
        $form_id = get_post_meta($post_id, 'form_id', true);
        $entry_url = admin_url('admin.php?page=wpforms-entries&view=details&entry_id=' . urlencode($value));

        if ($form_id !== '') {
            $entry_url .= '&form_id=' . urlencode($form_id);
        }

        echo '<a href="' . esc_url($entry_url) . '">' . esc_html($value) . '</a>';
        return;
    }

    echo esc_html($value);
}, 10, 2);

add_filter('post_row_actions', function ($actions, $post) {
    if ($post->post_type !== 'rcmb_webhook_log') {
        return $actions;
    }

    unset($actions['edit']);
    unset($actions['inline hide-if-no-js']);
    unset($actions['view']);

    return $actions;
}, 10, 2);

add_filter('bulk_actions-edit-rcmb_webhook_log', function ($actions) {
    unset($actions['edit']);
    return $actions;
});


add_filter('get_edit_post_link', function ($link, $post_id) {
    if (get_post_type($post_id) === 'rcmb_webhook_log') {
        return '';
    }

    return $link;
}, 10, 2);

add_action('restrict_manage_posts', function ($post_type) {
    if ($post_type !== 'rcmb_webhook_log') {
        return;
    }

    $filters = [
        'rcmb_filter_name' => 'Name',
        'rcmb_filter_email' => 'Email',
        'rcmb_filter_mobile' => 'Phone',
        'rcmb_filter_lead_id' => 'Lead ID',
    ];

    foreach ($filters as $filter_key => $placeholder) {
        $value = isset($_GET[$filter_key]) ? sanitize_text_field(wp_unslash($_GET[$filter_key])) : '';
        echo '<input type="text" name="' . esc_attr($filter_key) . '" value="' . esc_attr($value) . '" placeholder="' . esc_attr($placeholder) . '" style="max-width: 140px;" />';
    }
});

add_action('pre_get_posts', function ($query) {
    global $pagenow;

    if (!is_admin() || $pagenow !== 'edit.php' || !$query->is_main_query()) {
        return;
    }

    if ($query->get('post_type') !== 'rcmb_webhook_log') {
        return;
    }

    $filter_map = [
        'rcmb_filter_name' => 'name',
        'rcmb_filter_email' => 'email',
        'rcmb_filter_mobile' => 'mobile',
        'rcmb_filter_lead_id' => 'lead_id',
    ];

    $meta_query = [];

    foreach ($filter_map as $request_key => $meta_key) {
        if (empty($_GET[$request_key])) {
            continue;
        }

        $meta_query[] = [
            'key' => $meta_key,
            'value' => sanitize_text_field(wp_unslash($_GET[$request_key])),
            'compare' => 'LIKE',
        ];
    }

    if (!empty($meta_query)) {
        if (count($meta_query) > 1) {
            $meta_query['relation'] = 'AND';
        }

        $query->set('meta_query', $meta_query);
    }
});

add_action('wp_ajax_rcmb_get_cities_by_state', 'rcmb_get_cities_by_state');
add_action('wp_ajax_nopriv_rcmb_get_cities_by_state', 'rcmb_get_cities_by_state');

function rcmb_get_cities_by_state() {
    check_ajax_referer('rcmb_city_nonce', 'nonce');

    $state = sanitize_text_field($_POST['state'] ?? '');

    $state_slug = sanitize_title($state);

    $data_file = plugin_dir_path(__FILE__) . 'includes/data/cities/' . $state_slug . '.php';

    if (!file_exists($data_file)) {
        wp_send_json_error('No cities found');
    }

    $cities = require $data_file;

    wp_send_json_success(is_array($cities) ? $cities : []);
}

add_action('wp_enqueue_scripts', function () {

    wp_enqueue_script(

        'rcmb-state-city',

        plugin_dir_url(__FILE__) . 'assets/js/state-city.js',

        [],

        '1.0.0',

        true

    );

    wp_add_inline_script(
        'rcmb-state-city',
        'window.RCMB_STATE_CITY = ' . wp_json_encode([
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('rcmb_city_nonce'),
        ]) . ';',
        'before'
    );

});

add_filter('script_loader_tag', function ($tag, $handle, $src) {
    if ($handle !== 'rcmb-state-city') {
        return $tag;
    }

    return str_replace('<script ', '<script data-no-optimize="1" ', $tag);
}, 10, 3);
