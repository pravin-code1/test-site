<?php
/**
 * OneOps Blog — SEO Meta Output
 *
 * Outputs Open Graph meta tags and JSON-LD structured data
 * for the blog page. Skips output if Yoast or RankMath is active.
 *
 * @package OneOps_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Oneops_Blog_Seo
 *
 * Handles SEO meta output including Open Graph tags and JSON-LD
 * structured data for shortcode pages.
 */
class Oneops_Blog_Seo {

    /**
     * Register WordPress hooks for SEO output.
     *
     * @return void
     */
    public function register_hooks(): void {
        add_action( 'wp_head', array( $this, 'output_og_meta' ), 5 );
        add_action( 'wp_head', array( $this, 'output_json_ld' ), 10 );
    }

    /**
     * Output Open Graph and Twitter Card meta tags.
     *
     * Skips output if:
     * - Current page is not a shortcode page
     * - Yoast SEO is active (WPSEO_VERSION defined)
     * - RankMath is active (RANK_MATH_VERSION defined)
     *
     * @return void
     */
    public function output_og_meta(): void {
        if ( ! oneops_blog_is_blog_page() ) {
            return;
        }

        if ( defined( 'WPSEO_VERSION' ) ) {
            return;
        }

        if ( defined( 'RANK_MATH_VERSION' ) ) {
            return;
        }

        $blog_name        = get_bloginfo( 'name' );
        $blog_description = get_bloginfo( 'description' );
        $current_url      = home_url( add_query_arg( array(), '' ) );

        $og_title       = esc_attr( $blog_name . ' Blog' );
        $og_description = esc_attr( $blog_description );
        $og_url         = esc_url( $current_url );

        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta property="og:title" content="' . $og_title . '">' . "\n";
        echo '<meta property="og:description" content="' . $og_description . '">' . "\n";
        echo '<meta property="og:url" content="' . $og_url . '">' . "\n";
        echo '<meta name="twitter:card" content="summary">' . "\n";
        echo '<meta name="twitter:title" content="' . $og_title . '">' . "\n";
        echo '<meta name="twitter:description" content="' . $og_description . '">' . "\n";
    }

    /**
     * Output JSON-LD structured data for Blog schema.
     *
     * Skips output if:
     * - Current page is not a shortcode page
     * - Yoast SEO is active (WPSEO_VERSION defined)
     * - RankMath is active (RANK_MATH_VERSION defined)
     *
     * @return void
     */
    public function output_json_ld(): void {
        if ( ! oneops_blog_is_blog_page() ) {
            return;
        }

        if ( defined( 'WPSEO_VERSION' ) ) {
            return;
        }

        if ( defined( 'RANK_MATH_VERSION' ) ) {
            return;
        }

        $blog_name        = get_bloginfo( 'name' );
        $blog_description = get_bloginfo( 'description' );
        $current_url      = home_url( add_query_arg( array(), '' ) );

        $schema = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'Blog',
            'name'        => $blog_name . ' Blog',
            'url'         => $current_url,
            'description' => $blog_description,
            'publisher'   => array(
                '@type' => 'Organization',
                'name'  => $blog_name,
            ),
        );

        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
    }
}
