<?php
/**
 * Plugin Name: OneOps V2 (React)
 * Description: OneOps landing page and AI cost feature powered by React.
 * Version: 2.0.0
 * Author: OneOps Team
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the shortcode [oneops_v2]
 */
function oneops_v2_shortcode( $atts ) {
    // Enqueue React JS and CSS
    wp_enqueue_style(
        'oneops-v2-style',
        plugins_url( 'assets/oneops-v2.css', __FILE__ ),
        array(),
        '2.0.0'
    );

    wp_enqueue_script(
        'oneops-v2-script',
        plugins_url( 'assets/oneops-v2.js', __FILE__ ),
        array(),
        '2.0.0',
        true // Load in footer
    );

    // This is the mounting point for the React app
    return '<div id="root"></div>';
}
add_shortcode( 'oneops_v2', 'oneops_v2_shortcode' );
