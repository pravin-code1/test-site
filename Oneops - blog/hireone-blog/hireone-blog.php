<?php
/**
 * Plugin Name:       HIRE ONE Blog
 * Plugin URI:        https://hireone.ai
 * Description:       PHP-rendered blog with dark theme, hero section, search, category filter, and AJAX pagination. Drop the [hireone_blog] shortcode on any page.
 * Version:           2.0.0
 * Author:            HIRE ONE
 * Author URI:        https://hireone.ai
 * License:           GPL-2.0-or-later
 * Text Domain:       hireone-blog
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'HIREONE_BLOG_VERSION', '2.0.0' );
define( 'HIREONE_BLOG_PATH', plugin_dir_path( __FILE__ ) );
define( 'HIREONE_BLOG_URL',  plugin_dir_url( __FILE__ ) );

define( 'HIREONE_BLOG_CAT_PALETTE', array(
    '#FF5B1F', '#3B82F6', '#10B981', '#8B5CF6', '#F59E0B', '#EC4899',
) );

// ─── Helpers ──────────────────────────────────────────────────────────────────

function hireone_blog_reading_time( WP_Post $post ): int {
    $text  = wp_strip_all_tags( $post->post_content );
    $words = str_word_count( $text );
    return max( 1, (int) ceil( $words / 200 ) );
}

function hireone_blog_category_color( int $term_id ): string {
    $palette = HIREONE_BLOG_CAT_PALETTE;
    return $palette[ $term_id % count( $palette ) ];
}

function hireone_blog_format_post_count(): string {
    $count = wp_count_posts( 'post' );
    $n     = (int) ( $count->publish ?? 0 );
    if ( $n <= 0 ) return '0+';
    return $n >= 1000 ? number_format( $n / 1000, 1 ) . 'K+' : $n . '+';
}

function hireone_blog_is_blog_page(): bool {
    global $post;
    return $post instanceof WP_Post && has_shortcode( $post->post_content, 'hireone_blog' );
}

function hireone_blog_format_post( $post, bool $with_content = false ): array {
    $author_id = (int) $post->post_author;
    $thumb_id  = get_post_thumbnail_id( $post->ID );
    $image     = $thumb_id ? wp_get_attachment_image_src( $thumb_id, 'large' ) : null;
    $data = array(
        'id'           => (int) $post->ID,
        'slug'         => $post->post_name,
        'title'        => get_the_title( $post ),
        'excerpt'      => wp_strip_all_tags( get_the_excerpt( $post ) ),
        'date'         => get_the_date( 'c', $post ),
        'date_human'   => get_the_date( '', $post ),
        'reading_time' => hireone_blog_reading_time( $post ),
        'author'       => array(
            'id'     => $author_id,
            'name'   => get_the_author_meta( 'display_name', $author_id ),
            'avatar' => get_avatar_url( $author_id, array( 'size' => 64 ) ),
        ),
        'image'        => $image ? array(
            'url'    => esc_url_raw( $image[0] ),
            'width'  => (int) $image[1],
            'height' => (int) $image[2],
            'alt'    => (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ),
        ) : null,
        'categories'   => array_map( function ( $term ) {
            return array(
                'id'    => (int) $term->term_id,
                'name'  => $term->name,
                'slug'  => $term->slug,
                'color' => hireone_blog_category_color( (int) $term->term_id ),
            );
        }, wp_get_post_categories( $post->ID, array( 'fields' => 'all' ) ) ),
        'link' => get_permalink( $post ),
    );
    if ( $with_content ) {
        $data['content'] = apply_filters( 'the_content', $post->post_content );
    }
    return $data;
}

// ─── HTML Rendering helpers ───────────────────────────────────────────────────

function hireone_blog_render_card( array $p ): string {
    $cat      = ! empty( $p['categories'] ) ? $p['categories'][0] : null;
    $cat_html = ''; // Category removed from cards

    $img_html = $p['image'] ? sprintf(
        '<img src="%s" alt="%s" loading="lazy" width="%d" height="%d">',
        esc_url( $p['image']['url'] ),
        esc_attr( $p['image']['alt'] ),
        (int) $p['image']['width'],
        (int) $p['image']['height']
    ) : '';

    return sprintf(
        '<a class="ho-card" href="%s">'
          . '<div class="ho-card__media">%s</div>'
          . '<div class="ho-card__body">'
            . '<div class="ho-card__meta"><span>%s</span><span class="ho-card__read-time">%d min read</span></div>'
            . '<h3 class="ho-card__title">%s</h3>'
            . '<p class="ho-card__excerpt">%s</p>'
          . '</div>'
        . '</a>',
        esc_url( $p['link'] ),
        $img_html,
        esc_html( $p['date_human'] ),
        (int) $p['reading_time'],
        esc_html( $p['title'] ),
        esc_html( $p['excerpt'] )
    );
}

function hireone_blog_render_grid( array $posts ): string {
    if ( empty( $posts ) ) {
        return '<div class="ho-empty"><p>No posts found.</p></div>';
    }
    $html = '<div class="ho-grid" id="ho-post-grid">';
    foreach ( $posts as $p ) {
        $html .= hireone_blog_render_card( $p );
    }
    $html .= '</div>';
    return $html;
}

function hireone_blog_render_pagination( int $current, int $total, int $per_page, int $category, string $search ): string {
    if ( $total <= 1 ) return '';
    $html = '<nav class="ho-pagination" aria-label="Pagination" data-total="' . $total . '">';
    $html .= sprintf(
        '<button class="ho-page-prev" %s>← Previous</button>',
        $current <= 1 ? 'disabled' : ''
    );

    // Show page numbers with ellipsis for large sets
    for ( $i = 1; $i <= $total; $i++ ) {
        if ( $i === 1 || $i === $total || abs( $i - $current ) <= 2 ) {
            $html .= sprintf(
                '<button class="ho-page-btn%s" data-page="%d">%d</button>',
                $i === $current ? ' is-active' : '',
                $i, $i
            );
        } elseif ( abs( $i - $current ) === 3 ) {
            $html .= '<span class="ho-page-ellipsis">…</span>';
        }
    }

    $html .= sprintf(
        '<button class="ho-page-next" %s>Next →</button>',
        $current >= $total ? 'disabled' : ''
    );
    $html .= '</nav>';
    return $html;
}

/**
 * Render the complete blog page HTML (hero + toolbar + grid + pagination + newsletter).
 * Called on initial page load and via AJAX for filter/search/pagination updates.
 */
function hireone_blog_render_page( int $per_page, int $page = 1, int $category = 0, string $search = '' ): string {

    // ── Hero (only on initial render, not AJAX) ────────────────────────────
    $hero = '';
    if ( $page === 1 && $category === 0 && $search === '' ) {
        $blog_name = esc_html( get_bloginfo( 'name' ) );
        $hero = '<section class="ho-hero">'
            . '<div class="ho-hero__content">'
              . '<span class="ho-eyebrow">INSIGHTS</span>'
              . '<h1 class="ho-hero__title">The <span class="ho-accent-text">' . $blog_name . '</span> Blog</h1>'
              . '<p class="ho-hero__subtitle">Ideas, product updates, and playbooks for hiring teams that ship.</p>'
            . '</div>'
          . '</section>';
    }

    $toolbar = '<div class="ho-toolbar">'
        . '<div class="ho-search">'
          . '<span class="ho-search__icon" id="ho-search-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></span>'
          . '<input type="search" id="ho-search-input" placeholder="Search articles…" aria-label="Search articles" value="' . esc_attr( $search ) . '">'
          . ( $search ? '<button class="ho-search__clear" id="ho-search-clear" aria-label="Clear search">×</button>' : '' )
        . '</div>'
      . '</div>';

    // ── Post query ─────────────────────────────────────────────────────────
    $args = array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => $per_page,
        'paged'               => $page,
        'ignore_sticky_posts' => true,
    );
    if ( $search )   { $args['s']   = $search; }
    if ( $category ) { $args['cat'] = $category; }

    $query       = new WP_Query( $args );
    $total_pages = (int) $query->max_num_pages;
    $posts       = array();

    while ( $query->have_posts() ) {
        $query->the_post();
        $posts[] = hireone_blog_format_post( get_post(), false );
    }
    wp_reset_postdata();

    $grid       = hireone_blog_render_grid( $posts );
    $pagination = hireone_blog_render_pagination( $page, $total_pages, $per_page, $category, $search );

    return $hero
        . '<div class="ho-inner" id="ho-blog-inner">'
          . $toolbar
          . '<div id="ho-content-area">'
            . $grid
            . $pagination
          . '</div>'
        . '</div>';
}

// ─── AJAX handler for filter / search / pagination ────────────────────────────

add_action( 'wp_ajax_hireone_blog_filter',        'hireone_blog_ajax_filter' );
add_action( 'wp_ajax_nopriv_hireone_blog_filter', 'hireone_blog_ajax_filter' );
function hireone_blog_ajax_filter(): void {
    check_ajax_referer( 'hireone_blog_nonce', 'nonce' );

    $per_page = max( 1, min( 24, (int) ( $_POST['per_page'] ?? 10 ) ) );
    $page     = max( 1, (int) ( $_POST['page']     ?? 1 ) );
    $category = max( 0, (int) ( $_POST['category'] ?? 0 ) );
    $search   = sanitize_text_field( $_POST['search'] ?? '' );

    // Return grid + pagination only (hero stays on page)
    $args = array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => $per_page,
        'paged'               => $page,
        'ignore_sticky_posts' => true,
    );
    if ( $search )   { $args['s']   = $search; }
    if ( $category ) { $args['cat'] = $category; }

    $query       = new WP_Query( $args );
    $total_pages = (int) $query->max_num_pages;
    $posts       = array();

    while ( $query->have_posts() ) {
        $query->the_post();
        $posts[] = hireone_blog_format_post( get_post(), false );
    }
    wp_reset_postdata();

    wp_send_json_success( array(
        'html'        => hireone_blog_render_grid( $posts ),
        'pagination'  => hireone_blog_render_pagination( $page, $total_pages, $per_page, $category, $search ),
        'total_pages' => $total_pages,
        'page'        => $page,
    ) );
}

// ─── REST API (kept for post detail view) ────────────────────────────────────

add_action( 'rest_api_init', 'hireone_blog_register_routes' );
function hireone_blog_register_routes(): void {
    register_rest_route( 'hireone/v1', '/posts/(?P<slug>[a-zA-Z0-9-_]+)', array(
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'hireone_blog_get_post',
        'permission_callback' => '__return_true',
        'args'                => array(
            'slug' => array( 'sanitize_callback' => 'sanitize_title' ),
        ),
    ) );
}

function hireone_blog_get_post( WP_REST_Request $request ) {
    $slug  = sanitize_title( $request->get_param( 'slug' ) );
    $posts = get_posts( array(
        'name'           => $slug,
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
    ) );
    if ( empty( $posts ) ) {
        return new WP_Error( 'hireone_post_not_found', 'Post not found.', array( 'status' => 404 ) );
    }
    return rest_ensure_response( hireone_blog_format_post( $posts[0], true ) );
}

// ─── SEO hooks ───────────────────────────────────────────────────────────────

add_action( 'wp_head', 'hireone_blog_output_seo_meta', 5 );
function hireone_blog_output_seo_meta(): void {
    if ( ! hireone_blog_is_blog_page() ) return;
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) return;
    $title       = get_the_title() . ' — ' . get_bloginfo( 'name' );
    $description = get_bloginfo( 'description' );
    $url         = get_permalink();
    printf( '<meta property="og:type"         content="website">' . "\n" );
    printf( '<meta property="og:title"        content="%s">' . "\n", esc_attr( $title ) );
    printf( '<meta property="og:description"  content="%s">' . "\n", esc_attr( $description ) );
    printf( '<meta property="og:url"          content="%s">' . "\n", esc_url( $url ) );
    printf( '<meta name="twitter:card"        content="summary_large_image">' . "\n" );
    printf( '<meta name="twitter:title"       content="%s">' . "\n", esc_attr( $title ) );
    printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
}

add_action( 'wp_head', 'hireone_blog_output_json_ld' );
function hireone_blog_output_json_ld(): void {
    if ( ! hireone_blog_is_blog_page() ) return;
    $schema = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Blog',
        'name'        => get_bloginfo( 'name' ) . ' Blog',
        'url'         => get_permalink(),
        'description' => get_bloginfo( 'description' ),
        'publisher'   => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => home_url() ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    echo '<script type="application/ld+json" id="hireone-jsonld-post"></script>' . "\n";
}

// ─── Shortcode ────────────────────────────────────────────────────────────────

add_shortcode( 'hireone_blog', 'hireone_blog_shortcode' );
function hireone_blog_shortcode( $atts ): string {
    $atts    = shortcode_atts( array( 'per_page' => 10 ), $atts, 'hireone_blog' );
    $perPage = max( 1, min( 24, (int) $atts['per_page'] ) );
    hireone_blog_enqueue_assets( $perPage );

    $content = hireone_blog_render_page( $perPage );

    // Skeleton preloader — shown immediately, hidden by JS once content is ready
    $preloader = '<div class="ho-preloader" id="ho-preloader">'
        . '<div class="ho-inner">'
          . '<div class="ho-grid">'
            . str_repeat(
                '<div class="ho-card ho-card--skeleton">'
                  . '<div class="ho-card__media ho-skel ho-skel--dark"></div>'
                  . '<div class="ho-card__body">'
                    . '<div class="ho-skel ho-skel--dark" style="height:12px;width:40%;border-radius:6px;margin-bottom:10px"></div>'
                    . '<div class="ho-skel ho-skel--dark" style="height:18px;width:85%;border-radius:6px;margin-bottom:10px"></div>'
                    . '<div class="ho-skel ho-skel--dark" style="height:12px;width:70%;border-radius:6px"></div>'
                  . '</div>'
                . '</div>',
                6
              )
          . '</div>'
        . '</div>'
      . '</div>';

    return '<div id="hireone-blog-root" class="hireone-blog-app" data-per-page="' . esc_attr( $perPage ) . '">'
        . $preloader
        . '<div id="ho-main-content" style="display:none">'
          . $content
        . '</div>'
        . '</div>';
}

// ─── Assets ───────────────────────────────────────────────────────────────────

function hireone_blog_enqueue_assets( int $per_page = 9 ): void {
    // Google Fonts: Plus Jakarta Sans (headings) + DM Sans (body)
    wp_enqueue_style(
        'hireone-blog-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );
    wp_enqueue_style( 'hireone-blog', HIREONE_BLOG_URL . 'assets/css/blog.css', array( 'hireone-blog-fonts' ), HIREONE_BLOG_VERSION );
    wp_enqueue_script( 'hireone-blog', HIREONE_BLOG_URL . 'assets/js/blog.js', array( 'wp-api-fetch' ), HIREONE_BLOG_VERSION, true );
    wp_localize_script( 'hireone-blog', 'HireOneBlogConfig', array(
        'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
        'restUrl'  => esc_url_raw( rest_url( 'hireone/v1/' ) ),
        'nonce'    => wp_create_nonce( 'hireone_blog_nonce' ),
        'restNonce'=> wp_create_nonce( 'wp_rest' ),
        'perPage'  => $per_page,
        'siteName' => get_bloginfo( 'name' ),
    ) );
}

register_activation_hook( __FILE__, function () { flush_rewrite_rules(); } );
register_deactivation_hook( __FILE__, function () { flush_rewrite_rules(); } );
