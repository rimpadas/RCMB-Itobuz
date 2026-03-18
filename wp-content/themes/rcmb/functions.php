<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// Include shortcodes
require_once get_stylesheet_directory() . '/shortcodes/program-shortcode.php';
require_once get_stylesheet_directory() . '/shortcodes/blog-list-shortcode.php';
require_once get_stylesheet_directory() . '/shortcodes/ajax-handler-blog.php';
require_once get_stylesheet_directory() . '/shortcodes/upcoming-event.php';
require_once get_stylesheet_directory() . '/shortcodes/ajax-handler-event.php';
require_once get_stylesheet_directory() . '/shortcodes/landing-page-shortcode.php';

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator' ) ):
    function child_theme_configurator() {
        wp_enqueue_style( 'chld_thm_cfg_separate', trailingslashit( get_stylesheet_directory_uri() ) . 'ctc-style.css', array( 'astra-theme-css' ) );
        wp_enqueue_style( 'rcmb', trailingslashit( get_stylesheet_directory_uri() ) . 'rcmb.min.css', array( 'astra-theme-css' ) );
         // Enqueue Swiper CSS from cdnjs
        wp_enqueue_style( 
            'uagb-swiper-css', 
            'https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.css',
            array(),
            '8.4.5'
        );
        wp_enqueue_script( 'rcmb-lightbox-script', trailingslashit( get_stylesheet_directory_uri() ) . 'scripts/lightbox/js/lightbox.min.js', array( 'jquery' ) );
        wp_enqueue_script( 'rcmb-main-script', trailingslashit( get_stylesheet_directory_uri() ) . 'scripts/main.js', array( 'jquery' ) );
        wp_enqueue_script( 'rcmb-search-script', trailingslashit( get_stylesheet_directory_uri() ) . 'js/live-search.js', array( 'jquery' ) );
        wp_enqueue_script( 
            'uagb-swiper-js', 
            'https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.js',
            array(),
            '8.4.5',
            true
        );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator', 10 );

//font-family: 'Inter', sans-serif;
function astra_child_enqueue_fonts() {
  wp_enqueue_style(
    'inter-fonts',
    get_stylesheet_directory_uri() . '/assets/css/fonts.css',
    array(),
    '1.0'
  );
}
add_action('wp_enqueue_scripts', 'astra_child_enqueue_fonts');

//event filter
wp_enqueue_script('rcmb-ajax-js', get_stylesheet_directory_uri().'/js/rcmb-ajax.js', array('jquery'), null, true);

wp_localize_script('rcmb-ajax-js', 'rcmb_ajax_obj', array(
    'ajax_url' => admin_url('admin-ajax.php')
));

/**
 * Direct Paperform API Integration for WP Forms
 * Sends form data directly to Paperform API when form is submitted
 */
// add_action('wpforms_process_complete', 'send_to_paperform_api', 10, 4);
function send_to_paperform_api($fields, $entry, $form_data, $entry_id) {
    
    // Only process for specific form ID
    // To find your form ID: Go to WP Forms > All Forms and check the ID column
    $allowed_form_ids = array(401);
    
    if (!in_array($form_data['id'], $allowed_form_ids)) {
        return; // Exit if not the correct form
    }
    
    error_log('=== PAPERFORM DIRECT API INTEGRATION ===');
    error_log('Form ID: ' . $form_data['id']);
    error_log('Entry ID: ' . $entry_id);
    error_log('Fields: ' . print_r($fields, true));
    
    // Prepare data for Paperform API
    // Map your form fields to Paperform fields
    $api_data = array();
    
    foreach ($fields as $field_id => $field) {
        $field_name = !empty($field['name']) ? sanitize_key($field['name']) : 'field_' . $field_id;
        $field_value = !empty($field['value']) ? $field['value'] : '';
        
        // Add field to API data
        $api_data[$field_name] = $field_value;
    }
    
    // Add search criteria (required by Paperform)
    $api_data['search_criteria'] = 'email';
    
    error_log('Prepared API Data: ' . print_r($api_data, true));
    
    // Paperform API credentials
    $api_url = 'https://api.nopaperforms.io/lead/v1/createOrUpdate';
    $access_key = '77284465a5dc44ae91516c3e9827f5c6';
    $secret_key = '5e365888b6324a3caf790fecb96b9728';
    
    // Send request to Paperform API
    $response = wp_remote_post($api_url, array(
        'method' => 'POST',
        'timeout' => 45,
        'headers' => array(
            'access-key' => $access_key,
            'secret-key' => $secret_key,
            'Content-Type' => 'application/json',
        ),
        'body' => json_encode($api_data),
    ));
    
    // Log the response
    if (is_wp_error($response)) {
        error_log('Paperform API Error: ' . $response->get_error_message());
    } else {
        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        
        error_log('Paperform API Response Code: ' . $response_code);
        error_log('Paperform API Response Body: ' . $response_body);
        
        if ($response_code == 200 || $response_code == 201) {
            error_log('SUCCESS: Data sent to Paperform successfully!');
        } else {
            error_log('ERROR: Paperform API returned error ' . $response_code);
        }
    }
    
    error_log('=== END PAPERFORM INTEGRATION ===');
}


