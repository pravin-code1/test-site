<?php
/**
 * Plugin Name:       OneOps Blog
 * Plugin URI:        https://oneops.ai
 * Description:       Standalone branded blog page with warm dark palette, terracotta accents, hexagon motifs, and Fraunces + Inter typography. Suppresses active theme header/footer. Drop the [oneops_blog] shortcode on any page.
 * Version:           1.0.0
 * Author:            OneOps
 * Author URI:        https://oneops.ai
 * License:           GPL-2.0-or-later
 * Text Domain:       oneops-blog
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Plugin version.
 */
define( 'ONEOPS_BLOG_VERSION', '1.0.0' );

/**
 * Plugin directory path (with trailing slash).
 */
define( 'ONEOPS_BLOG_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL (with trailing slash).
 */
define( 'ONEOPS_BLOG_URL', plugin_dir_url( __FILE__ ) );

/**
 * CSS/JS class prefix.
 */
define( 'ONEOPS_BLOG_PREFIX', 'oob' );

// ─── Include files ────────────────────────────────────────────────────────────

require_once ONEOPS_BLOG_PATH . 'includes/helpers.php';
require_once ONEOPS_BLOG_PATH . 'includes/class-oneops-blog-template.php';
require_once ONEOPS_BLOG_PATH . 'includes/class-oneops-blog-renderer.php';
require_once ONEOPS_BLOG_PATH . 'includes/class-oneops-blog-ajax.php';
require_once ONEOPS_BLOG_PATH . 'includes/class-oneops-blog-rest.php';
require_once ONEOPS_BLOG_PATH . 'includes/class-oneops-blog-seo.php';

// ─── Activation / Deactivation ────────────────────────────────────────────────

register_activation_hook( __FILE__, function () {
    flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, function () {
    flush_rewrite_rules();
} );

// ─── Asset Enqueue (conditional — only when shortcode renders) ────────────────

/**
 * Enqueue plugin assets: Google Fonts, CSS, JS, and localized config.
 *
 * Called by the shortcode handler so assets load only on pages that use the
 * [oneops_blog] shortcode.
 *
 * @param int $per_page Number of posts per page passed to JS config.
 */
function oneops_blog_enqueue_assets( int $per_page = 6 ): void {
    // Google Fonts (Montserrat + Outfit).
    wp_enqueue_style(
        'oneops-blog-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Outfit:wght@300;400;500;600&display=swap',
        array(),
        null
    );

    // Plugin CSS (depends on fonts).
    wp_enqueue_style(
        'oneops-blog-css',
        ONEOPS_BLOG_URL . 'assets/css/oneops-blog.css',
        array( 'oneops-blog-fonts' ),
        ONEOPS_BLOG_VERSION
    );

    // Plugin JS (no dependencies, loaded in footer).
    wp_enqueue_script(
        'oneops-blog-js',
        ONEOPS_BLOG_URL . 'assets/js/oneops-blog.js',
        array(),
        ONEOPS_BLOG_VERSION,
        true
    );

    // Pass configuration to the JS module.
    wp_localize_script( 'oneops-blog-js', 'OneOpsBlogConfig', array(
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'restUrl'   => rest_url( 'oneops/v1/' ),
        'nonce'     => wp_create_nonce( 'oneops_blog_nonce' ),
        'restNonce' => wp_create_nonce( 'wp_rest' ),
        'perPage'   => $per_page,
        'siteName'  => get_bloginfo( 'name' ),
    ) );
}

// ─── Hook Registration ────────────────────────────────────────────────────────

( new Oneops_Blog_Template() )->register_hooks();
( new Oneops_Blog_Ajax() )->register_hooks();
( new Oneops_Blog_Rest() )->register_routes();
( new Oneops_Blog_Seo() )->register_hooks();
