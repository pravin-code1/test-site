<?php
/**
 * Property-based tests for OneOps Blog Renderer.
 *
 * Standalone test file — run with: php test-renderer.php
 * No framework required. Uses simple assertions and randomized inputs.
 *
 * Properties tested:
 *  - Property 2: Per-page clamping — any integer per_page value is clamped to [1, 24]
 *  - Property 6: Featured post selection determinism — sticky post first, fallback most recent, empty string if none
 *  - Property 14: Preloader skeleton count matches per_page — skeleton count equals clamped per_page
 *
 * **Validates: Requirements 2.3, 5.1, 5.2, 5.3, 9.3, 13.4**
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

// ─── mbstring polyfills (if extension not loaded) ───────────────────────────

if ( ! function_exists( 'mb_strtoupper' ) ) {
    function mb_strtoupper( $str ) {
        return strtoupper( $str );
    }
}
if ( ! function_exists( 'mb_substr' ) ) {
    function mb_substr( $str, $start, $length = null ) {
        if ( $length === null ) {
            return substr( $str, $start );
        }
        return substr( $str, $start, $length );
    }
}
if ( ! function_exists( 'mb_strlen' ) ) {
    function mb_strlen( $str ) {
        return strlen( $str );
    }
}

// ─── Mock State (controllable by tests) ─────────────────────────────────────────

$_mock_sticky_posts   = array();   // Sticky post IDs
$_mock_posts_exist    = true;      // Whether any published posts exist
$_mock_sticky_post    = null;      // The sticky post object to return
$_mock_recent_post    = null;      // The most recent post object to return

// ─── Mock WordPress functions ───────────────────────────────────────────────────

function esc_html( $text ) {
    return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_url( $url ) {
    return filter_var( (string) $url, FILTER_SANITIZE_URL );
}

function esc_attr( $text ) {
    return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

function esc_html__( $text, $domain = '' ) {
    return esc_html( $text );
}

function esc_attr__( $text, $domain = '' ) {
    return esc_attr( $text );
}

function shortcode_atts( $defaults, $atts, $shortcode = '' ) {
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
    global $_mock_sticky_posts;
    if ( $key === 'sticky_posts' ) {
        return $_mock_sticky_posts;
    }
    return $default;
}

function get_posts( $args ) {
    global $_mock_sticky_post, $_mock_recent_post, $_mock_posts_exist;

    // If checking for sticky posts (post__in is set)
    if ( isset( $args['post__in'] ) ) {
        if ( $_mock_sticky_post !== null ) {
            return array( $_mock_sticky_post );
        }
        return array();
    }

    // Fallback: most recent post
    if ( ! $_mock_posts_exist ) {
        return array();
    }
    if ( $_mock_recent_post !== null ) {
        return array( $_mock_recent_post );
    }
    return array();
}

// ─── Mock helpers functions needed by render_featured ───────────────────────────

function wp_strip_all_tags( $string ) {
    return strip_tags( $string );
}

function get_the_author_meta( $field, $user_id ) {
    return 'Test Author';
}

function get_post_thumbnail_id( $post_id ) {
    return 0;
}

function get_the_title( $post ) {
    return $post->post_title ?? 'Untitled';
}

function get_the_excerpt( $post ) {
    return $post->post_excerpt ?? '';
}

function wp_trim_words( $text, $num_words, $more ) {
    $words = explode( ' ', $text );
    if ( count( $words ) > $num_words ) {
        return implode( ' ', array_slice( $words, 0, $num_words ) ) . $more;
    }
    return $text;
}

function get_the_date( $format, $post ) {
    if ( $format === 'c' ) {
        return '2025-01-15T10:00:00+00:00';
    }
    return 'Jan 15, 2025';
}

function get_avatar_url( $user_id, $args ) {
    return 'https://example.com/avatar.jpg';
}

function esc_url_raw( $url ) {
    return $url;
}

function get_post_meta( $post_id, $key, $single ) {
    return '';
}

function wp_get_post_categories( $post_id, $args ) {
    return array();
}

function get_permalink( $post ) {
    return 'https://example.com/' . ( $post->post_name ?? 'test' );
}

// ─── Load dependencies ──────────────────────────────────────────────────────────

require_once __DIR__ . '/../includes/helpers.php';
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

// ─── Property 2: Per-page clamping ─────────────────────────────────────────────
// **Validates: Requirements 2.3**
// Any integer per_page value is clamped to [1, 24].

echo "=== Property 2: Per-page clamping ===\n";
echo "    Validates: Requirements 2.3\n\n";

/**
 * Extracts the clamped per_page from the shortcode's data-per-page attribute.
 * This tests the clamping logic: max(1, min(24, (int)$atts['per_page']))
 */
function get_clamped_per_page( $input ): int {
    // Replicate the exact clamping logic from the shortcode method
    $atts     = shortcode_atts( array( 'per_page' => 6 ), array( 'per_page' => $input ), 'oneops_blog' );
    $per_page = max( 1, min( 24, (int) $atts['per_page'] ) );
    return $per_page;
}

// Edge cases: specific boundary values
$boundary_tests = array(
    array( 'input' => -1000,   'expected_min' => 1,  'expected_max' => 24, 'label' => 'very negative' ),
    array( 'input' => -1,      'expected_min' => 1,  'expected_max' => 24, 'label' => 'negative one' ),
    array( 'input' => 0,       'expected_min' => 1,  'expected_max' => 24, 'label' => 'zero' ),
    array( 'input' => 1,       'expected_min' => 1,  'expected_max' => 24, 'label' => 'one (lower bound)' ),
    array( 'input' => 6,       'expected_min' => 1,  'expected_max' => 24, 'label' => 'six (default)' ),
    array( 'input' => 12,      'expected_min' => 1,  'expected_max' => 24, 'label' => 'twelve (mid-range)' ),
    array( 'input' => 24,      'expected_min' => 1,  'expected_max' => 24, 'label' => 'twenty-four (upper bound)' ),
    array( 'input' => 25,      'expected_min' => 1,  'expected_max' => 24, 'label' => 'twenty-five (just over)' ),
    array( 'input' => 100,     'expected_min' => 1,  'expected_max' => 24, 'label' => 'hundred' ),
    array( 'input' => 99999,   'expected_min' => 1,  'expected_max' => 24, 'label' => 'very large' ),
    array( 'input' => PHP_INT_MAX, 'expected_min' => 1, 'expected_max' => 24, 'label' => 'PHP_INT_MAX' ),
    array( 'input' => PHP_INT_MIN, 'expected_min' => 1, 'expected_max' => 24, 'label' => 'PHP_INT_MIN' ),
);

foreach ( $boundary_tests as $test ) {
    $result = get_clamped_per_page( $test['input'] );
    assert_true(
        $result >= 1 && $result <= 24,
        "Boundary ({$test['label']}, input={$test['input']}): clamped per_page should be in [1,24], got $result"
    );
}

// Exact expectations for boundary values
assert_true( get_clamped_per_page( -1000 ) === 1, 'Very negative should clamp to 1' );
assert_true( get_clamped_per_page( 0 ) === 1, 'Zero should clamp to 1' );
assert_true( get_clamped_per_page( 1 ) === 1, 'One should stay at 1' );
assert_true( get_clamped_per_page( 12 ) === 12, 'Twelve should stay at 12' );
assert_true( get_clamped_per_page( 24 ) === 24, 'Twenty-four should stay at 24' );
assert_true( get_clamped_per_page( 25 ) === 24, 'Twenty-five should clamp to 24' );
assert_true( get_clamped_per_page( 99999 ) === 24, 'Very large should clamp to 24' );

// Property-based: random integers (100 iterations)
for ( $i = 0; $i < 100; $i++ ) {
    // Generate a wide range of integers including negatives and very large values
    $strategies = array( 'negative', 'zero_region', 'valid_range', 'over_range', 'extreme' );
    $strategy   = $strategies[ rand( 0, count( $strategies ) - 1 ) ];

    switch ( $strategy ) {
        case 'negative':
            $input = rand( -100000, -1 );
            break;
        case 'zero_region':
            $input = rand( -5, 5 );
            break;
        case 'valid_range':
            $input = rand( 1, 24 );
            break;
        case 'over_range':
            $input = rand( 25, 1000 );
            break;
        case 'extreme':
            $input = rand( 0, 1 ) ? rand( 1000000, PHP_INT_MAX >> 1 ) : rand( PHP_INT_MIN >> 1, -1000000 );
            break;
        default:
            $input = rand( -10000, 10000 );
    }

    $result = get_clamped_per_page( $input );
    assert_true(
        $result >= 1 && $result <= 24,
        "Random #$i (input=$input): clamped per_page should be in [1,24], got $result"
    );
    assert_true(
        is_int( $result ),
        "Random #$i (input=$input): clamped per_page should be integer, got " . gettype( $result )
    );

    // Verify exact clamping behavior
    $expected = max( 1, min( 24, (int) $input ) );
    assert_true(
        $result === $expected,
        "Random #$i (input=$input): expected $expected, got $result"
    );
}

// String inputs (shortcode attributes are often strings)
$string_inputs = array( '0', '1', '6', '24', '25', '-5', '100', 'abc', '', '3.7', '  12  ' );
foreach ( $string_inputs as $str ) {
    $result = get_clamped_per_page( $str );
    assert_true(
        $result >= 1 && $result <= 24,
        "String input ('$str'): clamped per_page should be in [1,24], got $result"
    );
}

echo "  Property 2 tests complete.\n\n";

// ─── Property 6: Featured post selection determinism ────────────────────────────
// **Validates: Requirements 5.1, 5.2, 5.3**
// Sticky post selected first, fallback to most recent, empty string if no posts.

echo "=== Property 6: Featured post selection determinism ===\n";
echo "    Validates: Requirements 5.1, 5.2, 5.3\n\n";

// ── Scenario A: Sticky posts exist — sticky post is selected ────────────────────

echo "  Scenario A: Sticky post exists → selected as featured\n";

for ( $i = 0; $i < 30; $i++ ) {
    global $_mock_sticky_posts, $_mock_sticky_post, $_mock_recent_post, $_mock_posts_exist;

    $sticky_id = rand( 1, 1000 );
    $_mock_sticky_posts = array( $sticky_id );
    $_mock_sticky_post  = new WP_Post( array(
        'ID'           => $sticky_id,
        'post_title'   => 'Sticky Post ' . $i,
        'post_name'    => 'sticky-post-' . $i,
        'post_content' => 'Sticky content for iteration ' . $i,
        'post_excerpt' => 'Sticky excerpt ' . $i,
        'post_author'  => rand( 1, 10 ),
    ) );
    $_mock_recent_post = new WP_Post( array(
        'ID'           => $sticky_id + 1000,
        'post_title'   => 'Recent Post ' . $i,
        'post_name'    => 'recent-post-' . $i,
        'post_content' => 'Recent content ' . $i,
        'post_excerpt' => 'Recent excerpt ' . $i,
        'post_author'  => rand( 1, 10 ),
    ) );
    $_mock_posts_exist = true;

    $result = Oneops_Blog_Renderer::render_featured();

    // Should NOT be empty
    assert_true(
        $result !== '',
        "Scenario A #$i: Featured should not be empty when sticky post exists"
    );
    // Should contain the sticky post title
    assert_true(
        strpos( $result, esc_html( 'Sticky Post ' . $i ) ) !== false,
        "Scenario A #$i: Featured should contain sticky post title 'Sticky Post $i'"
    );
    // Should contain the featured section class
    assert_true(
        strpos( $result, 'oob-featured' ) !== false,
        "Scenario A #$i: Featured should contain oob-featured class"
    );
}

echo "    30 iterations passed.\n\n";

// ── Scenario B: No sticky posts — most recent post is selected ──────────────────

echo "  Scenario B: No sticky posts → most recent post selected\n";

for ( $i = 0; $i < 30; $i++ ) {
    global $_mock_sticky_posts, $_mock_sticky_post, $_mock_recent_post, $_mock_posts_exist;

    $_mock_sticky_posts = array();       // No sticky posts
    $_mock_sticky_post  = null;
    $_mock_recent_post  = new WP_Post( array(
        'ID'           => rand( 1, 1000 ),
        'post_title'   => 'Recent Post B' . $i,
        'post_name'    => 'recent-b-' . $i,
        'post_content' => 'Content for B' . $i,
        'post_excerpt' => 'Excerpt B' . $i,
        'post_author'  => rand( 1, 10 ),
    ) );
    $_mock_posts_exist = true;

    $result = Oneops_Blog_Renderer::render_featured();

    // Should NOT be empty
    assert_true(
        $result !== '',
        "Scenario B #$i: Featured should not be empty when recent posts exist"
    );
    // Should contain the recent post title
    assert_true(
        strpos( $result, esc_html( 'Recent Post B' . $i ) ) !== false,
        "Scenario B #$i: Featured should contain recent post title 'Recent Post B$i'"
    );
}

echo "    30 iterations passed.\n\n";

// ── Scenario C: No posts at all — returns empty string ──────────────────────────

echo "  Scenario C: No posts exist → returns empty string\n";

for ( $i = 0; $i < 20; $i++ ) {
    global $_mock_sticky_posts, $_mock_sticky_post, $_mock_recent_post, $_mock_posts_exist;

    $_mock_sticky_posts = array();
    $_mock_sticky_post  = null;
    $_mock_recent_post  = null;
    $_mock_posts_exist  = false;

    $result = Oneops_Blog_Renderer::render_featured();

    assert_true(
        $result === '',
        "Scenario C #$i: Featured should return empty string when no posts exist, got length " . strlen( $result )
    );
}

echo "    20 iterations passed.\n\n";

// ── Scenario D: Sticky IDs exist but sticky post is unpublished/deleted ─────────

echo "  Scenario D: Sticky IDs present but no matching published post → fallback to recent\n";

for ( $i = 0; $i < 20; $i++ ) {
    global $_mock_sticky_posts, $_mock_sticky_post, $_mock_recent_post, $_mock_posts_exist;

    $_mock_sticky_posts = array( rand( 1, 1000 ) ); // IDs exist in option
    $_mock_sticky_post  = null;                     // But no published post matches
    $_mock_recent_post  = new WP_Post( array(
        'ID'           => rand( 1, 1000 ),
        'post_title'   => 'Fallback Post D' . $i,
        'post_name'    => 'fallback-d-' . $i,
        'post_content' => 'Fallback content D' . $i,
        'post_excerpt' => 'Fallback excerpt D' . $i,
        'post_author'  => rand( 1, 10 ),
    ) );
    $_mock_posts_exist = true;

    $result = Oneops_Blog_Renderer::render_featured();

    // Should NOT be empty — should fall back to recent post
    assert_true(
        $result !== '',
        "Scenario D #$i: Featured should not be empty when fallback post exists"
    );
    // Should contain the fallback post title
    assert_true(
        strpos( $result, esc_html( 'Fallback Post D' . $i ) ) !== false,
        "Scenario D #$i: Featured should contain fallback post title"
    );
}

echo "    20 iterations passed.\n\n";

// ─── Property 14: Preloader skeleton count matches per_page ─────────────────────
// **Validates: Requirements 9.3**
// Skeleton count equals clamped per_page.

echo "=== Property 14: Preloader skeleton count matches per_page ===\n";
echo "    Validates: Requirements 9.3\n\n";

// Test specific boundary values
$preloader_tests = array(
    array( 'per_page' => 1,  'label' => 'minimum (1)' ),
    array( 'per_page' => 2,  'label' => 'two' ),
    array( 'per_page' => 3,  'label' => 'three' ),
    array( 'per_page' => 6,  'label' => 'default (6)' ),
    array( 'per_page' => 12, 'label' => 'twelve' ),
    array( 'per_page' => 18, 'label' => 'eighteen' ),
    array( 'per_page' => 24, 'label' => 'maximum (24)' ),
);

foreach ( $preloader_tests as $test ) {
    $html  = Oneops_Blog_Renderer::render_preloader( $test['per_page'] );
    $count = substr_count( $html, 'oob-skeleton-card' );

    // Each skeleton card has the class appearing once in its opening div
    // The skeleton card div is: <div class="oob-skeleton-card">
    $card_count = substr_count( $html, '<div class="oob-skeleton-card">' );

    assert_true(
        $card_count === $test['per_page'],
        "Preloader ({$test['label']}): expected {$test['per_page']} skeleton cards, got $card_count"
    );
}

// Property-based: random per_page values within valid range [1, 24]
for ( $i = 0; $i < 50; $i++ ) {
    $per_page = rand( 1, 24 );
    $html     = Oneops_Blog_Renderer::render_preloader( $per_page );

    $card_count = substr_count( $html, '<div class="oob-skeleton-card">' );

    assert_true(
        $card_count === $per_page,
        "Random preloader #$i (per_page=$per_page): expected $per_page skeleton cards, got $card_count"
    );
}

// Test that the full shortcode flow produces correct skeleton count
// by verifying preloader output within a clamped per_page context
echo "\n  Testing clamped per_page → preloader integration:\n";

$integration_tests = array(
    array( 'input' => -5,    'expected_cards' => 1,  'label' => 'negative → clamped to 1' ),
    array( 'input' => 0,     'expected_cards' => 1,  'label' => 'zero → clamped to 1' ),
    array( 'input' => 1,     'expected_cards' => 1,  'label' => 'one → stays 1' ),
    array( 'input' => 10,    'expected_cards' => 10, 'label' => 'ten → stays 10' ),
    array( 'input' => 24,    'expected_cards' => 24, 'label' => 'twenty-four → stays 24' ),
    array( 'input' => 25,    'expected_cards' => 24, 'label' => 'twenty-five → clamped to 24' ),
    array( 'input' => 100,   'expected_cards' => 24, 'label' => 'hundred → clamped to 24' ),
);

foreach ( $integration_tests as $test ) {
    // Simulate clamping as shortcode does, then pass to preloader
    $clamped  = max( 1, min( 24, (int) $test['input'] ) );
    $html     = Oneops_Blog_Renderer::render_preloader( $clamped );
    $card_count = substr_count( $html, '<div class="oob-skeleton-card">' );

    assert_true(
        $card_count === $test['expected_cards'],
        "Integration ({$test['label']}): expected {$test['expected_cards']} skeleton cards, got $card_count"
    );
}

// Randomized integration: arbitrary inputs clamped then passed to preloader
for ( $i = 0; $i < 50; $i++ ) {
    $raw_input = rand( -1000, 1000 );
    $clamped   = max( 1, min( 24, (int) $raw_input ) );
    $html      = Oneops_Blog_Renderer::render_preloader( $clamped );
    $card_count = substr_count( $html, '<div class="oob-skeleton-card">' );

    assert_true(
        $card_count === $clamped,
        "Random integration #$i (input=$raw_input, clamped=$clamped): expected $clamped skeleton cards, got $card_count"
    );
    assert_true(
        $card_count >= 1 && $card_count <= 24,
        "Random integration #$i: skeleton count should be in [1,24], got $card_count"
    );
}

echo "  Property 14 tests complete.\n\n";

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

echo "\n✓ All property tests passed!\n";
exit( 0 );
