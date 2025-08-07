<?php
/**
 * Plugin Name: Allin Elementor Addons
 * Description: Custom Elementor widgets for WooCommerce.
 * Version: 1.0
 * Author: Bonny Elangbam
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Load Elementor Widget Class
function register_allin_elementor_widgets( $widgets_manager ) {

    // Include existing widgets
    // require_once( __DIR__ . '/widgets/woocommerce-product-meta.php' );
    // $widgets_manager->register( new \Elementor_WooCommerce_Product_Meta() );

    require_once( __DIR__ . '/widgets/acf-repeater-widget.php' );
    $widgets_manager->register( new \Elementor\ACF_Repeater_Widget() );


    require_once( __DIR__ . '/widgets/acf-faq.php' );
    $widgets_manager->register( new \Elementor\Allin_FAQ_Widget() );

    // require_once( __DIR__ . '/widgets/slick-slider-widget.php' );
    // $widgets_manager->register( new \Elementor\Slick_Slider_Widget() );

    // require_once( __DIR__ . '/widgets/acf-link-widget.php' );
    // $widgets_manager->register( new \Elementor\ACF_Link_Widget() );

    // require_once( __DIR__ . '/widgets/acf-gallery-widget.php' );
    // $widgets_manager->register( new \Elementor\ACF_Gallery_Widget() );
    
    require_once( __DIR__ . '/widgets/acf-image-box-repeater-widget.php' );
    $widgets_manager->register( new \Elementor\ACF_Image_Box_Repeater_Widget() );


}
add_action( 'elementor/widgets/register', 'register_allin_elementor_widgets' );



// Enqueue Slick Slider assets
function allin_enqueue_slick_slider_assets() {
    if ( is_admin() ) {
        return;
    }

    // Slick slider CSS and JS
    // wp_enqueue_style( 'slick-slider-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css' );
    // wp_enqueue_style( 'slick-slider-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css' );
    // wp_enqueue_script( 'slick-slider-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', [ 'jquery' ], null, true );
    wp_enqueue_style( 'allin-elementor-addons-style', plugin_dir_url( __FILE__ ) . 'style.css' );
    wp_enqueue_script( 'allin-custom-js', plugin_dir_url( __FILE__ ) . 'custom.js', [ 'jquery' ], null, true );

    // Initialize Slick slider
    // wp_add_inline_script( 'slick-slider-js', '
    //     jQuery(document).ready(function($){
    //         $(".slick-slider").slick({
    //             dots: true,
    //             arrows: true,
    //             infinite: true,
    //             speed: 500,
    //             slidesToShow: 1,
    //             slidesToScroll: 1
    //         });
    //     });
    // ' );
}
add_action( 'wp_enqueue_scripts', 'allin_enqueue_slick_slider_assets' );
