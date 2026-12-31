<?php
/**
 * Plugin Name:       OneOps Feature: AI Cost Management
 * Plugin URI:        https://oneops.pro
 * Description:       Renders the OneOps AI Cost Management feature page via the [oneops_feature_ai_cost] shortcode.
 * Version:           1.0.0
 * Author:            OneData Technologies
 * License:           GPL-2.0-or-later
 * Text Domain:       oneops-feature-ai-cost
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ONEOPS_FEATURE_COST_URL',  plugin_dir_url( __FILE__ ) );
define( 'ONEOPS_FEATURE_COST_PATH', plugin_dir_path( __FILE__ ) );

/* ─────────────────────────────────────────────
   1. Register assets
───────────────────────────────────────────── */
add_action( 'wp_enqueue_scripts', 'oneops_feature_cost_register_assets' );
function oneops_feature_cost_register_assets() {
    wp_register_style(
        'oneops-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;500;600;700;800&family=Outfit:wght@300;400;500;600&display=swap',
        [],
        null
    );
    wp_register_style(
        'oneops-feature-cost',
        ONEOPS_FEATURE_COST_URL . 'assets/oneops-feature-v5.css',
        [ 'oneops-fonts' ],
        time()
    );
    wp_register_script(
        'oneops-feature-cost',
        ONEOPS_FEATURE_COST_URL . 'assets/oneops-feature-v2.js',
        [],
        time(),
        true
    );
}

/* ─────────────────────────────────────────────
   2. Shortcode [oneops_feature_ai_cost]
───────────────────────────────────────────── */
add_shortcode( 'oneops_feature_ai_cost', 'oneops_feature_cost_shortcode' );
function oneops_feature_cost_shortcode( $atts ) {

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
        'oneops_feature_ai_cost'
    );

    wp_enqueue_style( 'oneops-feature-cost' );
    wp_enqueue_script( 'oneops-feature-cost' );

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

    $popup_id      = absint( $atts['popup_template'] );
    $settings      = base64_encode( json_encode( [ 'id' => (string) $popup_id, 'toggle' => false ] ) );
    $action_url    = '#elementor-action%3Aaction%3Dpopup%3Aopen%26settings%3D' . urlencode( $settings );

    wp_localize_script( 'oneops-feature-cost', 'oneopsData', [
        'actionUrl' => $action_url,
    ] );

    ob_start();
    include ONEOPS_FEATURE_COST_PATH . 'templates/feature-page.php';
    $output = ob_get_clean();

    return $chatbot_html . $output;
}
