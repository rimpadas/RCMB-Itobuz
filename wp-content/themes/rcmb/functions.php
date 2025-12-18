<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// Include shortcodes
require_once get_stylesheet_directory() . '/shortcodes/program-shortcode.php';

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
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_separate', trailingslashit( get_stylesheet_directory_uri() ) . 'ctc-style.css', array( 'astra-theme-css' ) );
        wp_enqueue_style( 'rcmb', trailingslashit( get_stylesheet_directory_uri() ) . 'rcmb.min.css', array( 'astra-theme-css' ) );
        wp_enqueue_script( 'rcmb-lightbox-script', trailingslashit( get_stylesheet_directory_uri() ) . 'scripts/lightbox/js/lightbox.min.js', array( 'jquery' ) );
        wp_enqueue_script( 'rcmb-main-script', trailingslashit( get_stylesheet_directory_uri() ) . 'scripts/main.js', array( 'jquery' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// END ENQUEUE PARENT ACTION





