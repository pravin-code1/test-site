<?php
/**
 * Tests for OneOps Blog Renderer — grid, card, load-more, and divider methods.
 *
 * Standalone test file — run with: php test-renderer-grid.php
 * No framework required. Uses simple assertions.
 *
 * @package OneOps_Blog
 */

// ─── Minimal WordPress Mocks ───────────────────────────────────────────────────

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/../' );
}

if ( ! class_exists( 'WP_Post' ) ) {
    class WP_Post {
        public $ID           = 1;
        public $post_author  = 1;
        public $post_content = '';
        public $post_name    = 'test-post';
        public $post_title   = 'Test Post';
        public $post_excerpt = '';
        public $post_status  = 'publish';
        public $post_type    = 'post';

        public function __construct( array $props = array() ) {
            foreach ( $props as $key => $value ) {
                $this->$key = $value;
            }
        }
    }
}

// Mock WordPress functions
function esc_html( $text ) {
    return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function esc_url( $url ) {
    return filter_var( $url, FILTER_SANITIZE_URL );
}

function esc_attr( $text ) {
    return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function esc_html__( $text, $domain = '' ) {
    return esc_html( $text );
}

function esc_attr__( $text, $domain = '' ) {
    return esc_attr( $text );
}

function shortcode_atts( $defaults, $atts, $shortcode ) {
    if ( ! is_array( $atts ) ) {
        $atts = array();
    }
    return array_merge( $defaults, $atts );
}

function add_shortcode( $tag, $callback ) {
    // no-op in tests
}

function home_url( $path = '' ) {
    return 'https://example.com' . $path;
}

function apply_filters( $hook, $value ) {
    return $value;
}

function get_option( $key, $default = false ) {
    return $default;
}

function get_posts( $args ) {
    return array();
}

// ─── Load the renderer ──────────────────────────────────────────────────────────

require_once __DIR__ . '/../includes/class-oneops-blog-renderer.php';

// ─── Test Utilities ─────────────────────────────────────────────────────────────

$test_count   = 0;
$test_passed  = 0;
$test_failed  = 0;
$test_errors  = array();

function assert_true( $condition, $message ) {
    global $test_count, $test_passed, $test_failed, $test_errors;
    $test_count++;
    if ( $condition ) {
        $test_passed++;
    } else {
        $test_failed++;
        $test_errors[] = "FAIL: $message";
    }
}

function assert_contains( $haystack, $needle, $message ) {
    assert_true( strpos( $haystack, $needle ) !== false, "$message (expected to contain '$needle')" );
}

function assert_not_contains( $haystack, $needle, $message ) {
    assert_true( strpos( $haystack, $needle ) === false, "$message (expected NOT to contain '$needle')" );
}

// ─── Helper: Create a formatted post array ──────────────────────────────────────

function make_post( $overrides = array() ) {
    $defaults = array(
        'id'           => 1,
        'slug'         => 'test-post',
        'title'        => 'Test Post Title',
        'excerpt'      => 'This is a test excerpt for the post.',
        'date'         => '2025-01-15T10:00:00+00:00',
        'date_human'   => 'Jan 15, 2025',
        'reading_time' => 4,
        'author'       => array(
            'id'       => 1,
            'name'     => 'John Doe',
            'avatar'   => 'https://example.com/avatar.jpg',
            'initials' => 'JD',
        ),
        'image'        => null,
        'categories'   => array(),
        'link'         => 'https://example.com/test-post',
    );

    return array_merge( $defaults, $overrides );
}

// ─── Test: render_card ──────────────────────────────────────────────────────────

echo "=== Test: render_card ===\n";

$post = make_post();
$html = Oneops_Blog_Renderer::render_card( $post );

// Must be an article with oob-card class
assert_contains( $html, '<article class="oob-card"', 'Card should be an article with oob-card class' );
assert_contains( $html, '</article>', 'Card should close the article tag' );

// Must contain hexagon SVG
assert_contains( $html, '<svg', 'Card should contain hexagon SVG' );
assert_contains( $html, 'polygon', 'Card should contain SVG polygon (hexagon)' );
assert_contains( $html, '#D2603F', 'Card hexagon should use terracotta stroke color' );

// Must contain title in h3 with link
assert_contains( $html, '<h3 class="oob-card__title">', 'Card should have h3 title' );
assert_contains( $html, '<a href="https://example.com/test-post">', 'Card title should link to post' );
assert_contains( $html, 'Test Post Title', 'Card should display post title' );

// Must contain excerpt
assert_contains( $html, '<p class="oob-card__excerpt">', 'Card should have excerpt paragraph' );
assert_contains( $html, 'This is a test excerpt for the post.', 'Card should display excerpt text' );

// Must contain footer with author + date + reading time
assert_contains( $html, '<div class="oob-card__footer">', 'Card should have footer' );
assert_contains( $html, 'JD', 'Card should display author initials' );
assert_contains( $html, 'John Doe', 'Card should display author name' );
assert_contains( $html, 'Jan 15, 2025', 'Card should display date' );
assert_contains( $html, '4 min', 'Card should display reading time' );

// Must escape dynamic values
$post_xss = make_post( array(
    'title' => '<script>alert("xss")</script>',
    'link'  => 'https://example.com/safe-post',
) );
$html_xss = Oneops_Blog_Renderer::render_card( $post_xss );
assert_not_contains( $html_xss, '<script>', 'Card should escape XSS in title' );
assert_contains( $html_xss, '&lt;script&gt;', 'Card should HTML-encode script tags' );

echo "  render_card tests complete.\n\n";

// ─── Test: render_grid (with posts) ─────────────────────────────────────────────

echo "=== Test: render_grid (with posts) ===\n";

$posts = array(
    make_post( array( 'id' => 1, 'title' => 'Post One' ) ),
    make_post( array( 'id' => 2, 'title' => 'Post Two' ) ),
    make_post( array( 'id' => 3, 'title' => 'Post Three' ) ),
);

$html = Oneops_Blog_Renderer::render_grid( $posts );

// Grid container
assert_contains( $html, '<div id="oob-grid" class="oob-grid">', 'Grid should have id and class' );
assert_contains( $html, '</div>', 'Grid should close div' );

// All cards rendered
assert_contains( $html, 'Post One', 'Grid should contain first post' );
assert_contains( $html, 'Post Two', 'Grid should contain second post' );
assert_contains( $html, 'Post Three', 'Grid should contain third post' );

// Check card count
$card_count = substr_count( $html, '<article class="oob-card"' );
assert_true( $card_count === 3, "Grid should contain 3 cards, got $card_count" );

echo "  render_grid (with posts) tests complete.\n\n";

// ─── Test: render_grid (empty posts — empty state) ──────────────────────────────

echo "=== Test: render_grid (empty posts) ===\n";

$html = Oneops_Blog_Renderer::render_grid( array() );

// Should still have grid container
assert_contains( $html, '<div id="oob-grid" class="oob-grid">', 'Empty grid should have id and class' );

// Should show empty-state
assert_contains( $html, 'oob-empty-state', 'Empty grid should show empty-state' );
assert_contains( $html, 'No posts found.', 'Empty grid should display no posts message' );

// Should NOT contain any article cards
assert_not_contains( $html, '<article', 'Empty grid should not have article cards' );

echo "  render_grid (empty posts) tests complete.\n\n";

// ─── Test: render_load_more_btn ─────────────────────────────────────────────────

echo "=== Test: render_load_more_btn ===\n";

$html = Oneops_Blog_Renderer::render_load_more_btn();

// Wrapper div
assert_contains( $html, '<div class="oob-load-more">', 'Load-more should have wrapper div' );

// Button with correct id and class
assert_contains( $html, '<button id="oob-load-more-btn" class="oob-load-more-btn">', 'Load-more button should have correct id and class' );
assert_contains( $html, 'Load more posts', 'Load-more button should have correct text' );
assert_contains( $html, '</button>', 'Load-more button should close' );

echo "  render_load_more_btn tests complete.\n\n";

// ─── Test: render_section_divider ───────────────────────────────────────────────

echo "=== Test: render_section_divider ===\n";

$html = Oneops_Blog_Renderer::render_section_divider( 'Latest posts' );

// Wrapper div
assert_contains( $html, '<div class="oob-divider">', 'Divider should have correct class' );

// Label
assert_contains( $html, '<span class="oob-divider__label">', 'Divider should have label span' );
assert_contains( $html, 'Latest posts', 'Divider should display label text' );

// Line
assert_contains( $html, '<span class="oob-divider__line"></span>', 'Divider should have line span' );

// Test with special characters (escaping)
$html_special = Oneops_Blog_Renderer::render_section_divider( '<b>Bold</b> & "quoted"' );
assert_not_contains( $html_special, '<b>', 'Divider should escape HTML in label' );
assert_contains( $html_special, '&lt;b&gt;', 'Divider should HTML-encode label' );
assert_contains( $html_special, '&amp;', 'Divider should HTML-encode ampersand' );

echo "  render_section_divider tests complete.\n\n";

// ─── Results ────────────────────────────────────────────────────────────────────

echo "═══════════════════════════════════════════\n";
echo "  RESULTS: $test_passed passed, $test_failed failed (total: $test_count)\n";
echo "═══════════════════════════════════════════\n";

if ( $test_failed > 0 ) {
    echo "\nFailures:\n";
    foreach ( $test_errors as $error ) {
        echo "  • $error\n";
    }
    exit( 1 );
}

echo "\n✓ All renderer grid tests passed!\n";
exit( 0 );
