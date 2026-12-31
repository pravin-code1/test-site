<?php
/**
 * Plugin Name:       OneOps Landing Page
 * Plugin URI:        https://oneops.pro
 * Description:       Renders the OneOps enterprise AI operations landing page via the [oneops_landing] shortcode.
 * Version:           1.1.0
 * Author:            OneData Technologies
 * License:           GPL-2.0-or-later
 * Text Domain:       oneops-landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ONEOPS_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );
define( 'ONEOPS_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

/* ─────────────────────────────────────────────
   1. Register assets
───────────────────────────────────────────── */
add_action( 'wp_enqueue_scripts', 'oneops_register_assets' );
function oneops_register_assets() {
    wp_register_style(
        'oneops-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;500;600;700;800&family=Outfit:wght@300;400;500;600&display=swap',
        [],
        null
    );
    wp_register_style(
        'oneops-landing',
        ONEOPS_PLUGIN_URL . 'assets/oneops-landing.css',
        [ 'oneops-fonts' ],
        '1.1.0'
    );
    wp_register_script(
        'oneops-landing',
        ONEOPS_PLUGIN_URL . 'assets/oneops-landing.js',
        [],
        '1.1.0',
        true
    );
}

/* ─────────────────────────────────────────────
   2. Shortcode [oneops_landing]
   Attributes:
     popup_template="87"   — Elementor template ID rendered inside the modal
     chatbot="false"       — enable chatbot widget
───────────────────────────────────────────── */
add_shortcode( 'oneops_landing', 'oneops_landing_shortcode' );
function oneops_landing_shortcode( $atts ) {

    $atts = shortcode_atts(
        [
            'popup_template' => '87',   // Elementor template / form shortcode id
            'chatbot'        => 'false',
            'chatbot_url'    => 'http://localhost:9200/widget/chatbot-widget.js',
            'bot_id'         => '18fd2bfa-f21a-4fe2-927d-12264dc9694f',
            'api_key'        => 'pGea-weU',
            'bot_name'       => 'My Bot',
            'greeting'       => 'Hi! How can I help you today?',
        ],
        $atts,
        'oneops_landing'
    );

    wp_enqueue_style( 'oneops-landing' );
    wp_enqueue_script( 'oneops-landing' );

    // Chatbot
    $chatbot_html = '';
    if ( filter_var( $atts['chatbot'], FILTER_VALIDATE_BOOLEAN ) ) {
        $chatbot_html = sprintf(
            '<script src="%s" data-bot-id="%s" data-api-key="%s" data-bot-name="%s" data-greeting="%s"></script>',
            esc_url( $atts['chatbot_url'] ),
            esc_attr( $atts['bot_id'] ),
            esc_attr( $atts['api_key'] ),
            esc_attr( $atts['bot_name'] ),
            esc_attr( $atts['greeting'] )
        );
    }

    // The Elementor popup action URL — decoded: action=popup:open, settings={id:"87",toggle:false}
    // This is the same URL format Elementor uses for its own button widgets.
    $popup_id      = absint( $atts['popup_template'] );
    $settings      = base64_encode( json_encode( [ 'id' => (string) $popup_id, 'toggle' => false ] ) );
    $action_url    = '#elementor-action%3Aaction%3Dpopup%3Aopen%26settings%3D' . urlencode( $settings );

    // Pass the action URL to JS so buttons can trigger it
    wp_localize_script( 'oneops-landing', 'oneopsData', [
        'actionUrl' => $action_url,
    ] );

    // Landing page content
    ob_start();
    include ONEOPS_PLUGIN_PATH . 'templates/landing-page.php';
    $output = ob_get_clean();

    return $chatbot_html . $output;
}
