<?php
/**
 * Property-based tests for REST API slug handling (class-oneops-blog-rest.php).
 *
 * Standalone test file — run with: php test-rest.php
 * No framework required. Uses simple assertions and randomized inputs.
 *
 * **Validates: Requirements 7.2, 7.3, 7.4, 14.3**
 *
 * @package OneOps_Blog
 */

// ─── Minimal WordPress Mocks ───────────────────────────────────────────────────

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/../' );
}

if ( ! defined( 'ONEOPS_BLOG_PATH' ) ) {
    define( 'ONEOPS_BLOG_PATH', realpath( __DIR__ . '/../' ) . DIRECTORY_SEPARATOR );
}

// ─── Mock WordPress Classes ─────────────────────────────────────────────────────

/**
 * Mock WP_REST_Request class.
 */
if ( ! class_exists( 'WP_REST_Request' ) ) {
    class WP_REST_Request {
        private $params = array();

        public function __construct( array $params = array() ) {
            $this->params = $params;
        }

        public function get_param( string $key ) {
            return $this->params[ $key ] ?? null;
        }

        public function set_param( string $key, $value ): void {
            $this->params[ $key ] = $value;
        }
    }
}

/**
 * Mock WP_REST_Response class.
 */
if ( ! class_exists( 'WP_REST_Response' ) ) {
    class WP_REST_Response {
        public $data;
        public $status;

        public function __construct( $data = null, int $status = 200 ) {
            $this->data   = $data;
            $this->status = $status;
        }

        public function get_data() {
            return $this->data;
        }

        public function get_status(): int {
            return $this->status;
        }
    }
}

/**
 * Mock WP_Error class.
 */
if ( ! class_exists( 'WP_Error' ) ) {
    class WP_Error {
        private $code;
        private $message;
        private $data;

        public function __construct( string $code = '', string $message = '', $data = '' ) {
            $this->code    = $code;
            $this->message = $message;
            $this->data    = $data;
        }

        public function get_error_code(): string {
            return $this->code;
        }

        public function get_error_message(): string {
            return $this->message;
        }

        public function get_error_data( $code = '' ) {
            return $this->data;
        }
    }
}

/**
 * Mock WP_Post class.
 */
if ( ! class_exists( 'WP_Post' ) ) {
    class WP_Post {
        public $ID            = 1;
        public $post_author   = 1;
        public $post_content  = '<p>Test content</p>';
        public $post_name     = 'test-post';
        public $post_title    = 'Test Post';
        public $post_excerpt  = 'Test excerpt';
        public $post_status   = 'publish';
        public $post_type     = 'post';
        public $post_date     = '2024-01-15 10:00:00';
        public $post_date_gmt = '2024-01-15 10:00:00';

        public function __construct( array $props = array() ) {
            foreach ( $props as $key => $value ) {
                $this->$key = $value;
            }
        }
    }
}

// ─── Mock WordPress Functions ───────────────────────────────────────────────────

/**
 * Track what slugs will have posts available.
 */
$mock_posts_by_slug = array();

/**
 * Mock sanitize_title() — mimics WordPress slug sanitization.
 * Lowercases, replaces spaces/special chars with hyphens, strips non-alphanumeric except hyphens.
 */
if ( ! function_exists( 'sanitize_title' ) ) {
    function sanitize_title( string $title ): string {
        $title = strtolower( $title );
        $title = preg_replace( '/[^a-z0-9\-]/', '-', $title );
        $title = preg_replace( '/-+/', '-', $title );
        $title = trim( $title, '-' );
        return $title;
    }
}

/**
 * Mock get_posts() — returns posts from our mock store based on the 'name' arg.
 */
if ( ! function_exists( 'get_posts' ) ) {
    function get_posts( array $args = array() ): array {
        global $mock_posts_by_slug;
        $slug = $args['name'] ?? '';
        if ( isset( $mock_posts_by_slug[ $slug ] ) ) {
            return array( $mock_posts_by_slug[ $slug ] );
        }
        return array();
    }
}

/**
 * Mock oneops_blog_format_post() — returns a structured array for a given post.
 */
if ( ! function_exists( 'oneops_blog_format_post' ) ) {
    function oneops_blog_format_post( WP_Post $post, bool $with_content = false ): array {
        $data = array(
            'id'           => $post->ID,
            'slug'         => $post->post_name,
            'title'        => $post->post_title,
            'excerpt'      => $post->post_excerpt,
            'date'         => '2024-01-15T10:00:00+00:00',
            'date_human'   => 'Jan 15, 2024',
            'reading_time' => 3,
            'author'       => array(
                'id'       => $post->post_author,
                'name'     => 'Test Author',
                'avatar'   => 'https://example.com/avatar.jpg',
                'initials' => 'TA',
            ),
            'image'        => null,
            'categories'   => array(),
            'link'         => 'https://example.com/' . $post->post_name,
        );
        if ( $with_content ) {
            $data['content'] = $post->post_content;
        }
        return $data;
    }
}

/**
 * Mock add_action() — no-op for testing.
 */
if ( ! function_exists( 'add_action' ) ) {
    function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
        // No-op.
    }
}

/**
 * Mock register_rest_route() — no-op for testing.
 */
if ( ! function_exists( 'register_rest_route' ) ) {
    function register_rest_route( $namespace, $route, $args ) {
        // No-op.
    }
}

// ─── Load the REST Controller class ─────────────────────────────────────────────

require_once __DIR__ . '/../includes/class-oneops-blog-rest.php';

// ─── Test Utilities ─────────────────────────────────────────────────────────────

$test_count  = 0;
$test_passed = 0;
$test_failed = 0;
$test_errors = array();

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

/**
 * Generate a random valid slug string.
 */
function random_valid_slug(): string {
    $words  = array( 'hello', 'world', 'test', 'blog', 'post', 'article', 'news', 'update', 'feature', 'release' );
    $count  = rand( 1, 4 );
    $parts  = array();
    for ( $i = 0; $i < $count; $i++ ) {
        $parts[] = $words[ array_rand( $words ) ];
    }
    return implode( '-', $parts );
}

/**
 * Generate a random slug with special characters (uppercase, spaces, specials).
 */
function random_unsanitized_slug(): string {
    $samples = array(
        'Hello World Post',
        'MY-UPPERCASE-SLUG',
        'slug with spaces',
        'slug@with#special!chars',
        'MiXeD-CaSe_Slug',
        'post--with--double--dashes',
        '  leading-trailing-spaces  ',
        'ALLCAPS',
        'slug/with/slashes',
        'slug.with.dots',
        'under_score_slug',
        'camelCaseSlug',
        '123-numeric-start',
        'émojis-and-ünicode',
        'slug&with&ampersands',
    );
    return $samples[ array_rand( $samples ) ];
}

/**
 * Generate a random slug that will NOT match any post.
 */
function random_nonexistent_slug(): string {
    return 'nonexistent-' . rand( 10000, 99999 ) . '-' . rand( 10000, 99999 );
}

// ─── Property 9: REST API slug handling ─────────────────────────────────────────
// **Validates: Requirements 7.2, 7.3, 7.4, 14.3**
// - Slug is sanitized via sanitize_title
// - Valid slug (post exists) returns WP_REST_Response with 200 status
// - Invalid slug (no matching post) returns WP_Error with code 'oneops_post_not_found' and 404 status

echo "=== Property 9: REST API slug handling ===\n";
echo "    Validates: Requirements 7.2, 7.3, 7.4, 14.3\n\n";

$rest_controller = new Oneops_Blog_Rest();

// ── Case A: Valid slug (post exists) → returns WP_REST_Response with 200 ────────

echo "  Case A: Valid slug returns WP_REST_Response with 200 status\n";

for ( $i = 0; $i < 50; $i++ ) {
    $slug = random_valid_slug();

    // Register a mock post for this slug.
    $mock_posts_by_slug[ $slug ] = new WP_Post( array(
        'ID'           => $i + 1,
        'post_name'    => $slug,
        'post_title'   => 'Post ' . ucfirst( str_replace( '-', ' ', $slug ) ),
        'post_content' => '<p>Content for ' . $slug . '</p>',
        'post_excerpt' => 'Excerpt for ' . $slug,
        'post_status'  => 'publish',
    ) );

    $request = new WP_REST_Request( array( 'slug' => $slug ) );
    $result  = $rest_controller->get_post( $request );

    assert_true(
        $result instanceof WP_REST_Response,
        "Case A iteration #$i: Expected WP_REST_Response, got " . get_class( $result ) . " for slug '$slug'"
    );

    if ( $result instanceof WP_REST_Response ) {
        assert_true(
            $result->get_status() === 200,
            "Case A iteration #$i: Expected status 200, got " . $result->get_status() . " for slug '$slug'"
        );

        $data = $result->get_data();
        assert_true(
            is_array( $data ) && isset( $data['id'] ) && isset( $data['slug'] ) && isset( $data['title'] ) && isset( $data['content'] ),
            "Case A iteration #$i: Response data missing required keys for slug '$slug'"
        );

        assert_true(
            $data['slug'] === $slug,
            "Case A iteration #$i: Expected slug '$slug' in response data, got '" . ( $data['slug'] ?? 'null' ) . "'"
        );
    }

    // Clean up.
    unset( $mock_posts_by_slug[ $slug ] );
}

echo "    50 iterations passed.\n\n";

// ── Case B: Invalid slug (no matching post) → returns WP_Error with 404 ────────

echo "  Case B: Invalid slug returns WP_Error with code 'oneops_post_not_found' and 404\n";

for ( $i = 0; $i < 50; $i++ ) {
    $slug = random_nonexistent_slug();

    $request = new WP_REST_Request( array( 'slug' => $slug ) );
    $result  = $rest_controller->get_post( $request );

    assert_true(
        $result instanceof WP_Error,
        "Case B iteration #$i: Expected WP_Error, got " . get_class( $result ) . " for slug '$slug'"
    );

    if ( $result instanceof WP_Error ) {
        assert_true(
            $result->get_error_code() === 'oneops_post_not_found',
            "Case B iteration #$i: Expected error code 'oneops_post_not_found', got '" . $result->get_error_code() . "' for slug '$slug'"
        );

        $error_data = $result->get_error_data();
        assert_true(
            is_array( $error_data ) && isset( $error_data['status'] ) && $error_data['status'] === 404,
            "Case B iteration #$i: Expected 404 status in error data for slug '$slug'"
        );
    }
}

echo "    50 iterations passed.\n\n";

// ── Case C: Slug sanitization — various formats are sanitized via sanitize_title ─

echo "  Case C: Various slug formats are sanitized via sanitize_title\n";

for ( $i = 0; $i < 50; $i++ ) {
    $raw_slug       = random_unsanitized_slug();
    $sanitized_slug = sanitize_title( $raw_slug );

    // Register a post under the sanitized slug.
    $mock_posts_by_slug[ $sanitized_slug ] = new WP_Post( array(
        'ID'           => $i + 500,
        'post_name'    => $sanitized_slug,
        'post_title'   => 'Sanitized Post ' . $i,
        'post_content' => '<p>Content for sanitized slug</p>',
        'post_excerpt' => 'Excerpt',
        'post_status'  => 'publish',
    ) );

    // Pass the raw (unsanitized) slug to the request.
    $request = new WP_REST_Request( array( 'slug' => $raw_slug ) );
    $result  = $rest_controller->get_post( $request );

    // The controller sanitizes the slug internally, so it should find the post
    // registered under the sanitized version.
    assert_true(
        $result instanceof WP_REST_Response,
        "Case C iteration #$i: Expected WP_REST_Response for raw slug '$raw_slug' (sanitized: '$sanitized_slug'), got " . get_class( $result )
    );

    if ( $result instanceof WP_REST_Response ) {
        assert_true(
            $result->get_status() === 200,
            "Case C iteration #$i: Expected status 200 for raw slug '$raw_slug'"
        );

        $data = $result->get_data();
        assert_true(
            isset( $data['slug'] ) && $data['slug'] === $sanitized_slug,
            "Case C iteration #$i: Expected sanitized slug '$sanitized_slug' in response, got '" . ( $data['slug'] ?? 'null' ) . "'"
        );
    }

    // Clean up.
    unset( $mock_posts_by_slug[ $sanitized_slug ] );
}

echo "    50 iterations passed.\n\n";

// ── Case D: Unsanitized slug with no matching sanitized post → 404 ──────────────

echo "  Case D: Unsanitized slug with no post at sanitized version returns 404\n";

for ( $i = 0; $i < 30; $i++ ) {
    $raw_slug = random_unsanitized_slug();
    // Ensure no post exists for the sanitized version.
    $sanitized_slug = sanitize_title( $raw_slug );
    unset( $mock_posts_by_slug[ $sanitized_slug ] );

    $request = new WP_REST_Request( array( 'slug' => $raw_slug ) );
    $result  = $rest_controller->get_post( $request );

    assert_true(
        $result instanceof WP_Error,
        "Case D iteration #$i: Expected WP_Error for raw slug '$raw_slug' (sanitized: '$sanitized_slug'), got " . get_class( $result )
    );

    if ( $result instanceof WP_Error ) {
        assert_true(
            $result->get_error_code() === 'oneops_post_not_found',
            "Case D iteration #$i: Expected code 'oneops_post_not_found', got '" . $result->get_error_code() . "'"
        );

        $error_data = $result->get_error_data();
        assert_true(
            is_array( $error_data ) && isset( $error_data['status'] ) && $error_data['status'] === 404,
            "Case D iteration #$i: Expected 404 status in error data"
        );
    }
}

echo "    30 iterations passed.\n\n";

// ── Case E: Sanitize_title idempotency — sanitizing twice yields same result ────

echo "  Case E: sanitize_title is idempotent (sanitizing twice yields same result)\n";

for ( $i = 0; $i < 30; $i++ ) {
    $raw_slug    = random_unsanitized_slug();
    $sanitized_1 = sanitize_title( $raw_slug );
    $sanitized_2 = sanitize_title( $sanitized_1 );

    assert_true(
        $sanitized_1 === $sanitized_2,
        "Case E iteration #$i: sanitize_title not idempotent for '$raw_slug' — first: '$sanitized_1', second: '$sanitized_2'"
    );
}

echo "    30 iterations passed.\n\n";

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
