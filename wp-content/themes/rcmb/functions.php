<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// Include shortcodes
require_once get_stylesheet_directory() . '/shortcodes/program-shortcode.php';
require_once get_stylesheet_directory() . '/shortcodes/blog-list-shortcode.php';
require_once get_stylesheet_directory() . '/shortcodes/blog-shortcode.php';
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

add_action('wp_head', function () {
?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RLM8WFT8T4"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-RLM8WFT8T4');
</script>
<!-- End Google tag (gtag.js) -->

<!-- Google Tag Manager -->
<script>
    (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-N8WP557T');
</script>
<!-- End Google Tag Manager -->
<?php
});

add_action('wp_body_open', function () {
?>
<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N8WP557T"
    height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->
<?php
});