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
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_script(
    'rcmb-ajax-js',
    get_stylesheet_directory_uri().'/js/rcmb-ajax.js',
    array('jquery'),
    null,
    true
  );
});

wp_localize_script('rcmb-ajax-js', 'rcmb_ajax_obj', array(
    'ajax_url' => admin_url('admin-ajax.php')
));
