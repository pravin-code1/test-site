<?php
/**
 * Property-Based Test: Post Data Formatting Completeness
 *
 * Property 11: For any WordPress post, the formatted array contains
 * all required keys and sub-keys.
 *
 * **Validates: Requirements 12.1, 12.5**
 *
 * Run: php tests/test-format-post.php
 *
 * @package OneOps_Blog
 */

// ─── Minimal WordPress Mock Layer ────────────────────────────────────────────

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/../' );
}

// Mock WP_Post class
if ( ! class_exists( 'WP_Post' ) ) {
    class WP_Post {
        public $ID;
        public $post_author;
        public $post_name;
        public $post_title;
        public $post_content;
        public $post_excerpt;
        public $post_date;

        public function __construct( $props = array() ) {
            foreach ( $props as $key => $value ) {
                $this->$key = $value;
            }
        }
    }
}

// Global state for controlling mock behavior
$GLOBALS['_test_mock_state'] = array(
    'has_thumbnail' => false,
    'thumbnail_data' => null,
    'categories' => array(),
    'author_name' => 'Test Author',
);

// WordPress function mocks
function wp_strip_all_tags( $string ) {
    return strip_tags( $string );
}

function get_the_author_meta( $field, $user_id ) {
    if ( $field === 'display_name' ) {
        return $GLOBALS['_test_mock_state']['author_name'];
    }
    return '';
}

function get_post_thumbnail_id( $post_id ) {
    return $GLOBALS['_test_mock_state']['has_thumbnail'] ? 999 : 0;
}

function wp_get_attachment_image_src( $attachment_id, $size = 'thumbnail' ) {
    if ( $GLOBALS['_test_mock_state']['thumbnail_data'] ) {
        return $GLOBALS['_test_mock_state']['thumbnail_data'];
    }
    return array( 'https://example.com/image.jpg', 800, 600 );
}

function get_the_title( $post ) {
    return $post->post_title ?? 'Untitled';
}

function get_the_excerpt( $post ) {
    return $post->post_excerpt ?? '';
}

function wp_trim_words( $text, $num_words = 55, $more = '&hellip;' ) {
    $words = explode( ' ', $text );
    if ( count( $words ) > $num_words ) {
        $words = array_slice( $words, 0, $num_words );
        return implode( ' ', $words ) . $more;
    }
    return $text;
}

function get_the_date( $format, $post ) {
    $time = strtotime( $post->post_date ?? 'now' );
    if ( $format === 'c' ) {
        return date( 'c', $time );
    }
    return date( $format, $time );
}

function get_avatar_url( $user_id, $args = array() ) {
    return 'https://secure.gravatar.com/avatar/' . md5( (string) $user_id ) . '?s=' . ( $args['size'] ?? 96 );
}

function esc_url_raw( $url ) {
    return filter_var( $url, FILTER_SANITIZE_URL ) ?: '';
}

function get_post_meta( $post_id, $key, $single = false ) {
    if ( $key === '_wp_attachment_image_alt' ) {
        return 'Alt text';
    }
    return '';
}

function wp_get_post_categories( $post_id, $args = array() ) {
    return $GLOBALS['_test_mock_state']['categories'];
}

function get_permalink( $post ) {
    return 'https://example.com/' . ( $post->post_name ?? 'test-post' ) . '/';
}

function apply_filters( $tag, $value ) {
    return $value;
}

// Polyfill mbstring functions if extension not loaded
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

// ─── Load the helpers file ───────────────────────────────────────────────────

require_once __DIR__ . '/../includes/helpers.php';

// ─── Property-Based Test Framework (minimal) ─────────────────────────────────

/**
 * Generate a random string of given length.
 */
function random_string( int $min_length = 0, int $max_length = 100 ): string {
    $length = mt_rand( $min_length, $max_length );
    $chars  = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 -_.,!?';
    $result = '';
    for ( $i = 0; $i < $length; $i++ ) {
        $result .= $chars[ mt_rand( 0, strlen( $chars ) - 1 ) ];
    }
    return $result;
}

/**
 * Generate a random word-based string (for content).
 */
function random_content( int $min_words = 0, int $max_words = 500 ): string {
    $word_count = mt_rand( $min_words, $max_words );
    $words = array();
    for ( $i = 0; $i < $word_count; $i++ ) {
        $words[] = random_string( 2, 10 );
    }
    $plain = implode( ' ', $words );
    // Occasionally wrap in HTML tags
    if ( mt_rand( 0, 1 ) ) {
        return '<p>' . $plain . '</p>';
    }
    return $plain;
}

/**
 * Generate a random author display name.
 */
function random_author_name(): string {
    $styles = mt_rand( 0, 4 );
    switch ( $styles ) {
        case 0: return ''; // empty
        case 1: return random_string( 1, 1 ); // single char
        case 2: return random_string( 3, 10 ); // single word
        case 3: return random_string( 3, 10 ) . ' ' . random_string( 3, 10 ); // two words
        case 4: return random_string( 2, 8 ) . ' ' . random_string( 1, 3 ) . '. ' . random_string( 3, 10 ); // three parts
        default: return 'Test Author';
    }
}

/**
 * Generate a random mock WP_Post.
 */
function random_post(): WP_Post {
    return new WP_Post( array(
        'ID'           => mt_rand( 1, 99999 ),
        'post_author'  => mt_rand( 1, 100 ),
        'post_name'    => 'post-' . mt_rand( 1, 99999 ),
        'post_title'   => random_string( 1, 80 ),
        'post_content' => random_content( 0, 500 ),
        'post_excerpt' => random_string( 0, 160 ),
        'post_date'    => date( 'Y-m-d H:i:s', mt_rand( 946684800, time() ) ),
    ) );
}

/**
 * Generate random categories.
 */
function random_categories(): array {
    $count = mt_rand( 0, 5 );
    $cats  = array();
    for ( $i = 0; $i < $count; $i++ ) {
        $cat = new stdClass();
        $cat->term_id = mt_rand( 1, 500 );
        $cat->name    = random_string( 3, 20 );
        $cat->slug    = 'cat-' . mt_rand( 1, 500 );
        $cats[] = $cat;
    }
    return $cats;
}

// ─── Test Execution ──────────────────────────────────────────────────────────

$NUM_ITERATIONS = 100;
$passed         = 0;
$failed         = 0;
$failures       = array();

$required_top_keys = array(
    'id', 'slug', 'title', 'excerpt', 'date', 'date_human',
    'reading_time', 'author', 'image', 'categories', 'link',
);

$required_author_keys = array( 'id', 'name', 'avatar', 'initials' );
$required_category_keys = array( 'id', 'name', 'slug' );

echo "=== Property Test: Post Data Formatting Completeness ===\n";
echo "Iterations: {$NUM_ITERATIONS}\n";
echo "Validates: Requirements 12.1, 12.5\n\n";

for ( $i = 0; $i < $NUM_ITERATIONS; $i++ ) {
    // Randomize mock state
    $has_thumb = (bool) mt_rand( 0, 1 );
    $GLOBALS['_test_mock_state']['has_thumbnail'] = $has_thumb;
    if ( $has_thumb ) {
        $GLOBALS['_test_mock_state']['thumbnail_data'] = array(
            'https://example.com/img-' . mt_rand( 1, 999 ) . '.jpg',
            mt_rand( 100, 2000 ),
            mt_rand( 100, 2000 ),
        );
    } else {
        $GLOBALS['_test_mock_state']['thumbnail_data'] = null;
    }

    $author_name = random_author_name();
    $GLOBALS['_test_mock_state']['author_name'] = $author_name;
    $GLOBALS['_test_mock_state']['categories']  = random_categories();

    $post         = random_post();
    $with_content = (bool) mt_rand( 0, 1 );

    $result = oneops_blog_format_post( $post, $with_content );

    $error_msgs = array();

    // ── Check 1: All required top-level keys exist ──
    foreach ( $required_top_keys as $key ) {
        if ( ! array_key_exists( $key, $result ) ) {
            $error_msgs[] = "Missing top-level key: '{$key}'";
        }
    }

    // ── Check 2: Author sub-keys ──
    if ( array_key_exists( 'author', $result ) ) {
        if ( ! is_array( $result['author'] ) ) {
            $error_msgs[] = "'author' is not an array";
        } else {
            foreach ( $required_author_keys as $key ) {
                if ( ! array_key_exists( $key, $result['author'] ) ) {
                    $error_msgs[] = "Missing author sub-key: '{$key}'";
                }
            }
        }
    }

    // ── Check 3: Content key when $with_content=true ──
    if ( $with_content ) {
        if ( ! array_key_exists( 'content', $result ) ) {
            $error_msgs[] = "'content' key missing when \$with_content=true";
        }
    }

    // ── Check 4: Content key absent when $with_content=false ──
    if ( ! $with_content ) {
        if ( array_key_exists( 'content', $result ) ) {
            $error_msgs[] = "'content' key present when \$with_content=false";
        }
    }

    // ── Check 5: Category sub-keys when categories exist ──
    if ( array_key_exists( 'categories', $result ) && is_array( $result['categories'] ) ) {
        foreach ( $result['categories'] as $idx => $cat ) {
            if ( ! is_array( $cat ) ) {
                $error_msgs[] = "Category at index {$idx} is not an array";
                continue;
            }
            foreach ( $required_category_keys as $key ) {
                if ( ! array_key_exists( $key, $cat ) ) {
                    $error_msgs[] = "Missing category[{$idx}] sub-key: '{$key}'";
                }
            }
        }
    }

    // ── Check 6: Image sub-keys when image is not null ──
    if ( array_key_exists( 'image', $result ) && $result['image'] !== null ) {
        $required_image_keys = array( 'url', 'width', 'height', 'alt' );
        if ( ! is_array( $result['image'] ) ) {
            $error_msgs[] = "'image' is not null and not an array";
        } else {
            foreach ( $required_image_keys as $key ) {
                if ( ! array_key_exists( $key, $result['image'] ) ) {
                    $error_msgs[] = "Missing image sub-key: '{$key}'";
                }
            }
        }
    }

    if ( empty( $error_msgs ) ) {
        $passed++;
    } else {
        $failed++;
        if ( count( $failures ) < 5 ) { // Keep first 5 failures for reporting
            $failures[] = array(
                'iteration'    => $i + 1,
                'post_id'      => $post->ID,
                'with_content' => $with_content,
                'has_thumbnail'=> $has_thumb,
                'author_name'  => $author_name,
                'cat_count'    => count( $GLOBALS['_test_mock_state']['categories'] ),
                'errors'       => $error_msgs,
            );
        }
    }
}

// ─── Results ─────────────────────────────────────────────────────────────────

echo "Results: {$passed}/{$NUM_ITERATIONS} passed, {$failed} failed\n\n";

if ( $failed > 0 ) {
    echo "FAILED — Counterexamples:\n";
    foreach ( $failures as $f ) {
        echo "  Iteration #{$f['iteration']}:\n";
        echo "    Post ID: {$f['post_id']}, with_content: " . ( $f['with_content'] ? 'true' : 'false' ) . "\n";
        echo "    has_thumbnail: " . ( $f['has_thumbnail'] ? 'true' : 'false' ) . "\n";
        echo "    author_name: \"{$f['author_name']}\"\n";
        echo "    categories_count: {$f['cat_count']}\n";
        foreach ( $f['errors'] as $err ) {
            echo "    ✗ {$err}\n";
        }
        echo "\n";
    }
    exit( 1 );
} else {
    echo "PASSED — Property 11 holds: All required keys and sub-keys present for all generated posts.\n";
    exit( 0 );
}
