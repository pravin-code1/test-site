<?php
/**
 * Property-based tests for OneOps Blog utility functions.
 *
 * Standalone test file — run with: php test-helpers.php
 * No framework required. Uses simple assertions and randomized inputs.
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

// Mock WordPress functions used by helpers.php
function wp_strip_all_tags( $string ) {
    return strip_tags( $string );
}

function get_the_author_meta( $field, $user_id ) {
    return 'Test Author';
}

function get_post_thumbnail_id( $post_id ) {
    // Default: no thumbnail. Override via global for specific tests.
    global $_test_thumbnail_id;
    return isset( $_test_thumbnail_id ) ? $_test_thumbnail_id : 0;
}

function wp_get_attachment_image_src( $thumb_id, $size ) {
    return array( 'https://example.com/image.jpg', 800, 600 );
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

function apply_filters( $hook, $value ) {
    return $value;
}

// ─── Load the helpers file ──────────────────────────────────────────────────────

require_once __DIR__ . '/../includes/helpers.php';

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

function random_string( $min_length = 0, $max_length = 500 ) {
    $length = rand( $min_length, $max_length );
    $chars  = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 .,!?;:\'-"';
    $str    = '';
    for ( $i = 0; $i < $length; $i++ ) {
        $str .= $chars[ rand( 0, strlen( $chars ) - 1 ) ];
    }
    return $str;
}

function random_words( $count ) {
    $words = array();
    for ( $i = 0; $i < $count; $i++ ) {
        $word_len = rand( 1, 12 );
        $word     = '';
        for ( $j = 0; $j < $word_len; $j++ ) {
            $word .= chr( rand( 97, 122 ) );
        }
        $words[] = $word;
    }
    return implode( ' ', $words );
}

function random_name() {
    $strategies = array( 'empty', 'single_char', 'single_word', 'two_words', 'three_words', 'with_middle_initial' );
    $strategy   = $strategies[ rand( 0, count( $strategies ) - 1 ) ];

    switch ( $strategy ) {
        case 'empty':
            return '';
        case 'single_char':
            return chr( rand( 65, 90 ) );
        case 'single_word':
            $len  = rand( 2, 10 );
            $word = '';
            for ( $i = 0; $i < $len; $i++ ) {
                $word .= chr( rand( 97, 122 ) );
            }
            return ucfirst( $word );
        case 'two_words':
            return ucfirst( random_words( 1 ) ) . ' ' . ucfirst( random_words( 1 ) );
        case 'three_words':
            return ucfirst( random_words( 1 ) ) . ' ' . ucfirst( random_words( 1 ) ) . ' ' . ucfirst( random_words( 1 ) );
        case 'with_middle_initial':
            return ucfirst( random_words( 1 ) ) . ' ' . strtoupper( chr( rand( 65, 90 ) ) ) . '. ' . ucfirst( random_words( 1 ) );
        default:
            return 'Default Name';
    }
}

// ─── Property 5: Reading time is always positive ────────────────────────────────
// **Validates: Requirements 12.2**
// For any post content (empty, short, long), result is int >= 1.

echo "=== Property 5: Reading time is always positive ===\n";
echo "    Validates: Requirements 12.2\n\n";

// Test with empty content
$post = new WP_Post( array( 'post_content' => '' ) );
$time = oneops_blog_reading_time( $post );
assert_true( is_int( $time ), 'Empty content: reading time should be int' );
assert_true( $time >= 1, 'Empty content: reading time should be >= 1 (got ' . $time . ')' );

// Test with short content (fewer than 200 words)
$post = new WP_Post( array( 'post_content' => 'Hello world.' ) );
$time = oneops_blog_reading_time( $post );
assert_true( is_int( $time ), 'Short content: reading time should be int' );
assert_true( $time >= 1, 'Short content: reading time should be >= 1 (got ' . $time . ')' );

// Test with exactly 200 words (should be 1 minute)
$post = new WP_Post( array( 'post_content' => random_words( 200 ) ) );
$time = oneops_blog_reading_time( $post );
assert_true( is_int( $time ), '200 words: reading time should be int' );
assert_true( $time >= 1, '200 words: reading time should be >= 1 (got ' . $time . ')' );

// Test with 201 words (should be 2 minutes due to ceil)
$post = new WP_Post( array( 'post_content' => random_words( 201 ) ) );
$time = oneops_blog_reading_time( $post );
assert_true( is_int( $time ), '201 words: reading time should be int' );
assert_true( $time >= 1, '201 words: reading time should be >= 1 (got ' . $time . ')' );

// Test with HTML content (tags should be stripped before counting)
$post = new WP_Post( array( 'post_content' => '<p><strong>Hello</strong> <em>world</em></p>' ) );
$time = oneops_blog_reading_time( $post );
assert_true( is_int( $time ), 'HTML content: reading time should be int' );
assert_true( $time >= 1, 'HTML content: reading time should be >= 1 (got ' . $time . ')' );

// Property-based: randomized inputs (100 iterations)
for ( $i = 0; $i < 100; $i++ ) {
    $word_count = rand( 0, 5000 );
    $content    = random_words( $word_count );

    // Randomly wrap in HTML tags
    if ( rand( 0, 1 ) ) {
        $content = '<p>' . $content . '</p>';
    }
    if ( rand( 0, 1 ) ) {
        $content = '<div class="content"><h2>Title</h2>' . $content . '</div>';
    }

    $post = new WP_Post( array( 'post_content' => $content ) );
    $time = oneops_blog_reading_time( $post );

    assert_true( is_int( $time ), "Random input #$i: reading time should be int" );
    assert_true( $time >= 1, "Random input #$i ($word_count words): reading time should be >= 1 (got $time)" );
}

echo "  Property 5 tests complete.\n\n";

// ─── Property 12: Author initials format ────────────────────────────────────────
// **Validates: Requirements 12.4**
// For any display name, initials are exactly 2 uppercase alphabetic characters.

echo "=== Property 12: Author initials format ===\n";
echo "    Validates: Requirements 12.4\n\n";

// Specific edge cases
$edge_cases = array(
    ''              => 'empty string',
    ' '             => 'whitespace only',
    'A'             => 'single char',
    'Jo'            => 'two chars',
    'John'          => 'single word',
    'John Doe'      => 'two words',
    'Jane Q. Doe'   => 'three words',
    'Jean-Pierre'   => 'hyphenated single word',
    'Dr. Smith'     => 'title and surname',
    '  spaces  around  ' => 'extra spaces',
);

foreach ( $edge_cases as $name => $description ) {
    $initials = oneops_blog_get_initials( $name );
    assert_true(
        strlen( $initials ) === 2,
        "Edge case ($description): initials should be exactly 2 chars, got '$initials' (len=" . strlen( $initials ) . ")"
    );
    assert_true(
        preg_match( '/^[A-Z]{2}$/', $initials ) === 1,
        "Edge case ($description): initials should be 2 uppercase A-Z chars, got '$initials'"
    );
}

// Property-based: randomized names (100 iterations)
for ( $i = 0; $i < 100; $i++ ) {
    $name     = random_name();
    $initials = oneops_blog_get_initials( $name );

    assert_true(
        strlen( $initials ) === 2,
        "Random name #$i ('$name'): initials should be exactly 2 chars, got '$initials'"
    );
    assert_true(
        preg_match( '/^[A-Z]{2}$/', $initials ) === 1,
        "Random name #$i ('$name'): initials should be 2 uppercase A-Z chars, got '$initials'"
    );
}

echo "  Property 12 tests complete.\n\n";

// ─── Property 13: Image field null for missing thumbnails ───────────────────────
// **Validates: Requirements 12.3**
// For any post without featured image, image field is null.

echo "=== Property 13: Image field null for missing thumbnails ===\n";
echo "    Validates: Requirements 12.3\n\n";

// Ensure no thumbnail is set (global mock returns 0)
global $_test_thumbnail_id;
$_test_thumbnail_id = 0;

// Test multiple posts without thumbnails
for ( $i = 0; $i < 50; $i++ ) {
    $post = new WP_Post( array(
        'ID'           => $i + 1,
        'post_content' => random_words( rand( 10, 500 ) ),
        'post_title'   => 'Post ' . ( $i + 1 ),
        'post_name'    => 'post-' . ( $i + 1 ),
        'post_author'  => rand( 1, 10 ),
        'post_excerpt' => random_words( rand( 5, 30 ) ),
    ) );

    $formatted = oneops_blog_format_post( $post );

    assert_true(
        $formatted['image'] === null,
        "Post without thumbnail #$i: image field should be null, got " . var_export( $formatted['image'], true )
    );
}

// Now test that a post WITH a thumbnail has a non-null image
$_test_thumbnail_id = 42;

$post_with_image = new WP_Post( array(
    'ID'           => 999,
    'post_content' => 'Post with image content.',
    'post_title'   => 'Post With Image',
    'post_name'    => 'post-with-image',
    'post_author'  => 1,
    'post_excerpt' => 'Excerpt here.',
) );

$formatted = oneops_blog_format_post( $post_with_image );
assert_true(
    $formatted['image'] !== null,
    'Post with thumbnail: image field should NOT be null'
);
assert_true(
    is_array( $formatted['image'] ),
    'Post with thumbnail: image field should be an array'
);
assert_true(
    isset( $formatted['image']['url'] ) && isset( $formatted['image']['width'] ) && isset( $formatted['image']['height'] ) && isset( $formatted['image']['alt'] ),
    'Post with thumbnail: image array should contain url, width, height, alt keys'
);

// Reset global
$_test_thumbnail_id = 0;

echo "  Property 13 tests complete.\n\n";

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
