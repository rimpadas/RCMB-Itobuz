<?php
/**
 * Program List Shortcodes
 * Get Programs from CPT 'programs'
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

// AJAX hooks
add_action('wp_ajax_rcmb_event_search', 'rcmb_event_search');
add_action('wp_ajax_nopriv_rcmb_event_search', 'rcmb_event_search');

function rcmb_event_search() {

    // Get search keyword from AJAX
    $search = isset($_POST['keyword']) ? sanitize_text_field($_POST['keyword']) : '';

    // IMPORTANT: set $_GET so your shortcode can read it
    $_GET['event_search'] = $search;

    // Run your existing shortcode again
    echo do_shortcode('[rcmb_events]');

    wp_die(); // Always required in AJAX
}



