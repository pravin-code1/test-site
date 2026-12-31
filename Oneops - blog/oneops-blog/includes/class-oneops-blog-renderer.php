<?php
/**
 * Renderer — generates all HTML markup for the OneOps Blog page sections.
 *
 * @package OneOps_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Oneops_Blog_Renderer
 *
 * Renders all page sections as escaped HTML strings and assembles
 * the shortcode output (preloader + hidden main content).
 */
class Oneops_Blog_Renderer {

    /**
     * Shortcode handler for [oneops_blog].
     *
     * Parses per_page attribute (default 6, clamped 1–24), enqueues assets,
     * and assembles the full page HTML with preloader and hidden main content.
     *
     * @param array|string $atts Shortcode attributes.
     * @return string Complete HTML output for the blog page.
     */
    public static function shortcode( $atts ): string {
        $atts     = shortcode_atts( array( 'per_page' => 12 ), $atts, 'oneops_blog' );
        $per_page = max( 1, min( 24, (int) $atts['per_page'] ) );

        // Enqueue CSS, JS, and Google Fonts (implemented in Task 11.1).
        if ( function_exists( 'oneops_blog_enqueue_assets' ) ) {
            oneops_blog_enqueue_assets( $per_page );
        }

        // Build page sections.
        $hero       = self::render_hero();
        $featured   = self::render_featured();
        $divider    = self::render_section_divider( 'Latest posts' );
        $grid       = self::render_initial_grid( $per_page );
        $load_more  = self::render_load_more_btn();
        $preloader  = self::render_preloader( $per_page );

        $main_content = $hero . $featured . $divider . $grid . $load_more;

        return '<div id="oneops-blog-root" class="oneops-blog-app" data-per-page="' . esc_attr( $per_page ) . '">'
            . '<div class="oob-container">'
            . $preloader
            . '<div id="oob-main-content" style="display:none">' . $main_content . '</div>'
            . '</div>'
            . '</div>';
    }

    /**
     * Render the top navigation bar.
     *
     * @return string Nav HTML.
     */
    public static function render_nav(): string {
        $home_url = esc_url( home_url( '/' ) );

        // Default nav links (filterable)
        $default_links = '<ul class="oob-nav__list">'
            . '<li><a href="' . $home_url . '">Features</a></li>'
            . '<li><a href="' . $home_url . '">Compare</a></li>'
            . '<li><a href="' . $home_url . '">Pricing</a></li>'
            . '<li><a href="' . $home_url . '" class="oob-nav__link--active">Blog</a></li>'
            . '</ul>';
        $nav_links = apply_filters( 'oneops_blog_nav_links', $default_links );

        // Default CTA buttons (filterable)
        $default_cta = '<a href="' . $home_url . '" class="oob-btn oob-btn--outline">Log in</a>'
            . '<a href="' . $home_url . '" class="oob-btn oob-btn--accent">Get early access</a>';
        $cta_buttons = apply_filters( 'oneops_blog_cta_buttons', $default_cta );

        return '<header class="oob-nav">'
            . '<div class="oob-nav__inner">'
                . '<a href="' . $home_url . '" class="oob-nav__logo">'
                    . '<svg class="oob-hexagon" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">'
                        . '<polygon points="12,2 21,7 21,17 12,22 3,17 3,7" fill="none" stroke="#D2603F" stroke-width="1.6"/>'
                    . '</svg>'
                    . '<span>ONE<span class="oob-accent">OPS</span></span>'
                . '</a>'
                . '<nav class="oob-nav__links">' . $nav_links . '</nav>'
                . '<div class="oob-nav__cta">' . $cta_buttons . '</div>'
            . '</div>'
        . '</header>';
    }

    /**
     * Render the hero section (eyebrow, heading, subtitle, search bar).
     *
     * @return string Hero HTML.
     */
    public static function render_hero(): string {
        return '<section class="oob-hero">'
            . '<span class="oob-hero__eyebrow">INSIGHTS</span>'
            . '<h1 class="oob-hero__title">The <span class="oob-hero__highlight">OneOps</span> Blog</h1>'
            . '<p class="oob-hero__subtitle">Discover strategies, frameworks, and practical solutions for governing AI, securing API keys, controlling spend, and scaling enterprise AI.</p>'
            . '<div class="oob-hero__search">'
                . '<svg id="oob-search-icon" class="oob-hero__search-icon" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">'
                    . '<circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/>'
                    . '<line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>'
                . '</svg>'
                . '<input type="text" id="oob-search-input" class="oob-hero__search-input" placeholder="' . esc_attr__( 'Search articles', 'oneops-blog' ) . '" aria-label="' . esc_attr__( 'Search articles', 'oneops-blog' ) . '">'
                . '<button type="button" id="oob-search-clear" class="oob-hero__search-clear" aria-label="' . esc_attr__( 'Clear search', 'oneops-blog' ) . '" style="display:none;">&times;</button>'
            . '</div>'
        . '</section>';
    }

    /**
     * Render the featured post section.
     *
     * @return string Featured post HTML or empty string if no posts.
     */
    public static function render_featured(): string {
        $featured_post = array();

        // Try sticky posts first.
        $sticky_ids = get_option( 'sticky_posts', array() );
        if ( ! empty( $sticky_ids ) ) {
            $featured_post = get_posts( array(
                'post__in'    => array_slice( $sticky_ids, 0, 1 ),
                'post_type'   => 'post',
                'post_status' => 'publish',
                'numberposts' => 1,
            ) );
        }

        // Fallback to most recent post.
        if ( empty( $featured_post ) ) {
            $featured_post = get_posts( array(
                'post_type'   => 'post',
                'post_status' => 'publish',
                'numberposts' => 1,
                'orderby'     => 'date',
                'order'       => 'DESC',
            ) );
        }

        if ( empty( $featured_post ) ) {
            return '';
        }

        $post = oneops_blog_format_post( $featured_post[0], false );

        $initials     = esc_html( $post['author']['initials'] );
        $author_name  = esc_html( $post['author']['name'] );
        $title        = esc_html( $post['title'] );
        $excerpt      = esc_html( $post['excerpt'] );
        $date_human   = esc_html( $post['date_human'] );
        $reading_time = (int) $post['reading_time'];
        $link         = esc_url( $post['link'] );

        return '<section class="oob-featured">'
            . '<div class="oob-featured__image">'
                . ( $post['image'] ? '<img src="' . esc_url( $post['image']['url'] ) . '" alt="' . esc_attr( $post['image']['alt'] ) . '" width="' . esc_attr( $post['image']['width'] ) . '" height="' . esc_attr( $post['image']['height'] ) . '">' : '' )
                . '<svg class="oob-featured__hex-lg" width="34" height="34" viewBox="0 0 24 24" aria-hidden="true">'
                    . '<polygon points="12,2 21,7 21,17 12,22 3,17 3,7" fill="none" stroke="#D2603F" stroke-width="1" opacity="0.5"/>'
                . '</svg>'
                . '<svg class="oob-featured__hex-sm" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">'
                    . '<polygon points="12,2 21,7 21,17 12,22 3,17 3,7" fill="none" stroke="#D2603F" stroke-width="1" opacity="0.35"/>'
                . '</svg>'
            . '</div>'
            . '<div class="oob-featured__content">'
                . '<span class="oob-featured__label">' . esc_html__( 'Featured', 'oneops-blog' ) . '</span>'
                . '<h2 class="oob-featured__title"><a href="' . $link . '">' . $title . '</a></h2>'
                . '<p class="oob-featured__excerpt">' . $excerpt . '</p>'
                . '<div class="oob-featured__meta">'
                    . '<span class="oob-featured__date">' . $date_human . '</span>'
                    . '<span class="oob-featured__sep">&middot;</span>'
                    . '<span class="oob-featured__time">' . $reading_time . ' min read</span>'
                . '</div>'
            . '</div>'
        . '</section>';
    }

    /**
     * Render the initial post grid.
     *
     * @param int $per_page Number of posts to display.
     * @return string Grid HTML.
     */
    public static function render_initial_grid( int $per_page ): string {
        $query = new WP_Query( array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $per_page,
            'ignore_sticky_posts' => true,
        ) );

        $posts = array();
        while ( $query->have_posts() ) {
            $query->the_post();
            $posts[] = oneops_blog_format_post( get_post(), false );
        }
        wp_reset_postdata();

        return self::render_grid( $posts );
    }

    /**
     * Render a grid of post cards from formatted post data.
     *
     * @param array $posts Array of formatted post data arrays.
     * @return string Grid HTML.
     */
    public static function render_grid( array $posts ): string {
        if ( empty( $posts ) ) {
            return '<div id="oob-grid" class="oob-grid">'
                . '<div class="oob-empty-state">'
                . '<p>' . esc_html__( 'No posts found.', 'oneops-blog' ) . '</p>'
                . '</div>'
                . '</div>';
        }

        $cards = '';
        foreach ( $posts as $post ) {
            $cards .= self::render_card( $post );
        }

        return '<div id="oob-grid" class="oob-grid">' . $cards . '</div>';
    }

    /**
     * Render grid cards without the outer wrapper (for AJAX responses).
     *
     * @param array $posts Array of formatted post data arrays.
     * @return string Cards HTML or empty-state markup (no outer grid div).
     */
    public static function render_grid_cards( array $posts ): string {
        if ( empty( $posts ) ) {
            return '<div class="oob-empty-state">'
                . '<p>' . esc_html__( 'No posts found.', 'oneops-blog' ) . '</p>'
                . '</div>';
        }

        $cards = '';
        foreach ( $posts as $post ) {
            $cards .= self::render_card( $post );
        }

        return $cards;
    }

    /**
     * Render a single post card.
     *
     * @param array $post Formatted post data array.
     * @return string Card HTML.
     */
    public static function render_card( array $post ): string {
        $title        = esc_html( $post['title'] );
        $link         = esc_url( $post['link'] );
        $excerpt      = esc_html( $post['excerpt'] );
        $author_name  = esc_html( $post['author']['name'] );
        $initials     = esc_html( $post['author']['initials'] );
        $date_human   = esc_html( $post['date_human'] );
        $reading_time = (int) $post['reading_time'];
        $post_id      = (int) $post['id'];

        $hexagon_svg = '<svg class="oob-card__hexagon" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">'
            . '<polygon points="12,2 21,7 21,17 12,22 3,17 3,7" fill="none" stroke="#D2603F" stroke-width="1.4"/>'
            . '</svg>';

        return '<article class="oob-card" data-post-id="' . esc_attr( $post_id ) . '">'
            . $hexagon_svg
            . '<h3 class="oob-card__title"><a href="' . $link . '">' . $title . '</a></h3>'
            . '<p class="oob-card__excerpt">' . $excerpt . '</p>'
            . '<div class="oob-card__footer">'
            . '<span class="oob-card__date">' . $date_human . '</span>'
            . '<span class="oob-card__separator">&middot;</span>'
            . '<span class="oob-card__reading-time">' . esc_html( $reading_time . ' min' ) . '</span>'
            . '</div>'
            . '</article>';
    }

    /**
     * Render the newsletter subscription section.
     *
     * @return string CTA HTML.
     */
    public static function render_cta(): string {
        $contact_url = esc_url( apply_filters( 'oneops_blog_cta_url', home_url( '/contact/' ) ) );

        $html  = '<section class="oob-cta">';
        $html .= '<h2 class="oob-cta__title">Ready to get started?</h2>';
        $html .= '<p class="oob-cta__desc">See how OneOps helps enterprises govern AI, manage API keys, and Scale AI tools with confidence.</p>';
        $html .= '<a href="' . $contact_url . '" class="oob-cta__btn">Request a Demo</a>';
        $html .= '</section>';

        return $html;
    }

    /**
     * Render the skeleton preloader with shimmer animation.
     *
     * @param int $per_page Number of skeleton cards to render (matches grid per_page).
     * @return string Preloader HTML.
     */
    public static function render_preloader( int $per_page = 6 ): string {
        $html  = '<div id="oob-preloader" class="oob-preloader">';
        $html .= '<div class="oob-grid">';

        for ( $i = 0; $i < $per_page; $i++ ) {
            $html .= '<div class="oob-skeleton-card">';
            $html .= '<div class="oob-skeleton-card__image oob-shimmer"></div>';
            $html .= '<div class="oob-skeleton-card__title oob-shimmer"></div>';
            $html .= '<div class="oob-skeleton-card__text oob-shimmer"></div>';
            $html .= '<div class="oob-skeleton-card__text oob-shimmer" style="width: 60%"></div>';
            $html .= '</div>';
        }

        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Render the "Load more" button.
     *
     * @return string Load-more button HTML.
     */
    public static function render_load_more_btn(): string {
        return '<div class="oob-load-more">'
            . '<button id="oob-load-more-btn" class="oob-load-more-btn">'
            . esc_html__( 'Load more posts', 'oneops-blog' )
            . '</button>'
            . '</div>';
    }

    /**
     * Render a section divider with a label.
     *
     * @param string $label The divider label text.
     * @return string Divider HTML.
     */
    public static function render_section_divider( string $label ): string {
        return '<div class="oob-divider">'
            . '<span class="oob-divider__label">' . esc_html( $label ) . '</span>'
            . '<span class="oob-divider__line"></span>'
            . '</div>';
    }
}

// Register the shortcode.
add_shortcode( 'oneops_blog', array( 'Oneops_Blog_Renderer', 'shortcode' ) );
