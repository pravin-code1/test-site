<?php
/**
 * Property-based tests for OneOps Blog AJAX Handler.
 *
 * Standalone test file — run with: php test-ajax.php
 * No framework required. Uses simple assertions and randomized inputs.
 *
 * Property 3: AJAX response structure and pagination consistency
 * Property 4: Nonce rejection — invalid nonce always results in rejection without query execution
 *
 * **Validates: Requirements 3.3, 3.4, 4.6, 13.2, 14.2**
 *
 * @package OneOps_Blog
 */

// ─── Minimal WordPress Mocks ───────────────────────────────────────────────────

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/../' );
}

// Track whether WP_Query was instantiated (used by Property 4)
$_test_wp_query_called = false;

// Track the last JSON response sent
$_test_last_json_response = null;

// Track whether nonce check should pass or fail
$_test_nonce_should_pass = true;

// Track nonce rejection
$_test_nonce_rejected = false;

// Custom exception to catch wp_die/nonce failure
class Oneops_Nonce_Failure_Exception extends Exception {}

// Custom exception to catch wp_send_json_success termination
class Oneops_Json_Sent_Exception extends Exception {}

/**
 * Mock check_ajax_referer — either passes or throws to simulate die().
 */
function check_ajax_referer( $action, $query_arg ) {
    global $_test_nonce_should_pass, $_test_nonce_rejected;
    if ( ! $_test_nonce_should_pass ) {
        $_test_nonce_rejected = true;
        throw new Oneops_Nonce_Failure_Exception( 'Nonce verification failed (403)' );
    }
    return true;
}

/**
 * Mock sanitize_text_field.
 */
function sanitize_text_field( $str ) {
    return trim( strip_tags( (string) $str ) );
}

/**
 * Mock wp_send_json_success — captures the response data and throws to stop execution.
 */
function wp_send_json_success( $data = null ) {
    global $_test_last_json_response;
    $_test_last_json_response = array(
        'success' => true,
        'data'    => $data,
    );
    throw new Oneops_Json_Sent_Exception( 'JSON response sent' );
}

/**
 * Mock wp_reset_postdata.
 */
function wp_reset_postdata() {
    // No-op in test context.
}

/**
 * Mock get_post — returns a minimal WP_Post.
 */
function get_post() {
    return new WP_Post( array(
        'ID'           => rand( 1, 9999 ),
        'post_title'   => 'Mock Post',
        'post_content' => 'Mock content for testing.',
        'post_name'    => 'mock-post',
        'post_author'  => 1,
        'post_excerpt' => 'Mock excerpt.',
    ) );
}

// ─── WP_Post class mock ─────────────────────────────────────────────────────────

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

// ─── WP_Query mock ──────────────────────────────────────────────────────────────

// Configurable: how many total posts and max_num_pages to simulate
$_test_wq_total_pages = 1;
$_test_wq_post_count  = 0;

class WP_Query {
    public $max_num_pages = 0;
    private $posts        = array();
    private $index        = 0;

    public function __construct( $args ) {
        global $_test_wp_query_called, $_test_wq_total_pages, $_test_wq_post_count;
        $_test_wp_query_called = true;

        $this->max_num_pages = $_test_wq_total_pages;

        // Generate mock posts based on configured count
        $count = $_test_wq_post_count;
        for ( $i = 0; $i < $count; $i++ ) {
            $this->posts[] = new WP_Post( array(
                'ID'           => $i + 1,
                'post_title'   => 'Post ' . ( $i + 1 ),
                'post_content' => 'Content for post ' . ( $i + 1 ),
                'post_name'    => 'post-' . ( $i + 1 ),
                'post_author'  => 1,
                'post_excerpt' => 'Excerpt ' . ( $i + 1 ),
            ) );
        }
    }

    public function have_posts(): bool {
        return $this->index < count( $this->posts );
    }

    public function the_post(): void {
        $this->index++;
    }
}

// ─── Mock oneops_blog_format_post ───────────────────────────────────────────────

function oneops_blog_format_post( $post, $with_content = false ) {
    return array(
        'id'           => $post->ID,
        'slug'         => $post->post_name,
        'title'        => $post->post_title,
        'excerpt'      => $post->post_excerpt,
        'date'         => '2025-01-15T10:00:00+00:00',
        'date_human'   => 'Jan 15, 2025',
        'reading_time' => 3,
        'author'       => array(
            'id'       => 1,
            'name'     => 'Test Author',
            'avatar'   => 'https://example.com/avatar.jpg',
            'initials' => 'TA',
        ),
        'image'        => null,
        'categories'   => array(),
        'link'         => 'https://example.com/' . $post->post_name,
    );
}

// ─── Mock Oneops_Blog_Renderer::render_grid ─────────────────────────────────────

class Oneops_Blog_Renderer {
    public static function render_grid( array $posts ): string {
        if ( empty( $posts ) ) {
            return '<div id="oob-grid" class="oob-grid"><p class="oob-empty">No posts found.</p></div>';
        }
        $html = '<div id="oob-grid" class="oob-grid">';
        foreach ( $posts as $post ) {
            $html .= '<article class="oob-card"><h3>' . htmlspecialchars( $post['title'] ) . '</h3></article>';
        }
        $html .= '</div>';
        return $html;
    }
}

// ─── Mock add_action (required when loading the class file) ─────────────────────

function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
    // No-op in test context.
}

// ─── Load the AJAX handler class ────────────────────────────────────────────────

require_once __DIR__ . '/../includes/class-oneops-blog-ajax.php';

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

/**
 * Helper: invoke the AJAX handler with given POST params and mock settings.
 *
 * @param array $post_data     Simulated $_POST data.
 * @param int   $total_pages   Mock total pages from WP_Query.
 * @param int   $post_count    Mock post count returned by WP_Query.
 * @param bool  $nonce_pass    Whether nonce verification should pass.
 * @return array|null          The captured JSON response, or null if nonce failed.
 */
function invoke_ajax_handler( $post_data, $total_pages = 1, $post_count = 0, $nonce_pass = true ) {
    global $_test_nonce_should_pass, $_test_nonce_rejected, $_test_wp_query_called,
           $_test_last_json_response, $_test_wq_total_pages, $_test_wq_post_count;

    // Reset state
    $_test_nonce_should_pass  = $nonce_pass;
    $_test_nonce_rejected     = false;
    $_test_wp_query_called    = false;
    $_test_last_json_response = null;
    $_test_wq_total_pages     = $total_pages;
    $_test_wq_post_count      = $post_count;

    // Set up $_POST
    $_POST = $post_data;

    $handler = new Oneops_Blog_Ajax();

    try {
        $handler->handle_filter();
    } catch ( Oneops_Nonce_Failure_Exception $e ) {
        // Nonce failed — expected for Property 4
        return null;
    } catch ( Oneops_Json_Sent_Exception $e ) {
        // Normal completion — JSON was sent
        return $_test_last_json_response;
    }

    return $_test_last_json_response;
}

// ─── Property 3: AJAX response structure and pagination consistency ─────────────
// **Validates: Requirements 3.3, 3.4, 4.6**
// Response always has correct shape and has_more === (page < total_pages).

echo "=== Property 3: AJAX response structure and pagination consistency ===\n";
echo "    Validates: Requirements 3.3, 3.4, 4.6\n\n";

// Specific boundary cases
$boundary_cases = array(
    // [page, total_pages, post_count, description]
    array( 1, 1, 3, 'page 1 of 1 (single page)' ),
    array( 1, 5, 6, 'page 1 of 5 (first page, more exist)' ),
    array( 5, 5, 2, 'page 5 of 5 (last page)' ),
    array( 3, 10, 6, 'page 3 of 10 (middle page)' ),
    array( 1, 0, 0, 'page 1 of 0 (no posts at all)' ),
    array( 2, 3, 6, 'page 2 of 3 (has more)' ),
    array( 3, 3, 1, 'page 3 of 3 (last page, 1 post)' ),
);

foreach ( $boundary_cases as $case ) {
    list( $page, $total_pages, $post_count, $description ) = $case;

    $response = invoke_ajax_handler(
        array(
            'nonce'    => 'valid_nonce',
            'per_page' => '6',
            'page'     => (string) $page,
            'search'   => '',
        ),
        $total_pages,
        $post_count
    );

    // Verify response is not null (nonce passed)
    assert_true( $response !== null, "Boundary ($description): response should not be null" );

    // Verify top-level structure
    assert_true( isset( $response['success'] ), "Boundary ($description): response should have 'success' key" );
    assert_true( $response['success'] === true, "Boundary ($description): success should be true" );
    assert_true( isset( $response['data'] ), "Boundary ($description): response should have 'data' key" );

    $data = $response['data'];

    // Verify data contains all required keys
    assert_true( array_key_exists( 'html', $data ), "Boundary ($description): data should have 'html' key" );
    assert_true( array_key_exists( 'has_more', $data ), "Boundary ($description): data should have 'has_more' key" );
    assert_true( array_key_exists( 'total_pages', $data ), "Boundary ($description): data should have 'total_pages' key" );
    assert_true( array_key_exists( 'page', $data ), "Boundary ($description): data should have 'page' key" );

    // Verify types
    assert_true( is_string( $data['html'] ), "Boundary ($description): html should be a string" );
    assert_true( is_bool( $data['has_more'] ), "Boundary ($description): has_more should be a boolean" );
    assert_true( is_int( $data['total_pages'] ), "Boundary ($description): total_pages should be an int" );
    assert_true( is_int( $data['page'] ), "Boundary ($description): page should be an int" );

    // Verify pagination consistency: has_more === (page < total_pages)
    $expected_has_more = $page < $total_pages;
    assert_true(
        $data['has_more'] === $expected_has_more,
        "Boundary ($description): has_more should be " . var_export( $expected_has_more, true ) .
        ", got " . var_export( $data['has_more'], true )
    );

    // Verify page matches input
    assert_true( $data['page'] === $page, "Boundary ($description): page should be $page, got " . $data['page'] );

    // Verify total_pages matches mock
    assert_true(
        $data['total_pages'] === $total_pages,
        "Boundary ($description): total_pages should be $total_pages, got " . $data['total_pages']
    );
}

// Property-based: randomized page/total_pages combinations (100 iterations)
for ( $i = 0; $i < 100; $i++ ) {
    $total_pages = rand( 0, 50 );
    $page        = rand( 1, max( 1, $total_pages + 5 ) ); // Allow page > total_pages
    $per_page    = rand( 1, 24 );
    $post_count  = rand( 0, $per_page );
    $search      = rand( 0, 1 ) ? 'search_term_' . $i : '';

    $response = invoke_ajax_handler(
        array(
            'nonce'    => 'valid_nonce',
            'per_page' => (string) $per_page,
            'page'     => (string) $page,
            'search'   => $search,
        ),
        $total_pages,
        $post_count
    );

    assert_true( $response !== null, "Random #$i: response should not be null" );
    assert_true( $response['success'] === true, "Random #$i: success should be true" );

    $data = $response['data'];

    // Structure check
    assert_true( array_key_exists( 'html', $data ), "Random #$i: data should have 'html'" );
    assert_true( array_key_exists( 'has_more', $data ), "Random #$i: data should have 'has_more'" );
    assert_true( array_key_exists( 'total_pages', $data ), "Random #$i: data should have 'total_pages'" );
    assert_true( array_key_exists( 'page', $data ), "Random #$i: data should have 'page'" );

    // Type check
    assert_true( is_string( $data['html'] ), "Random #$i: html should be string" );
    assert_true( is_bool( $data['has_more'] ), "Random #$i: has_more should be bool" );
    assert_true( is_int( $data['total_pages'] ), "Random #$i: total_pages should be int" );
    assert_true( is_int( $data['page'] ), "Random #$i: page should be int" );

    // Pagination consistency: has_more === (page < total_pages)
    $expected_has_more = $data['page'] < $data['total_pages'];
    assert_true(
        $data['has_more'] === $expected_has_more,
        "Random #$i (page={$data['page']}, total={$data['total_pages']}): " .
        "has_more should be " . var_export( $expected_has_more, true ) .
        ", got " . var_export( $data['has_more'], true )
    );
}

echo "  Property 3 tests complete.\n\n";

// ─── Property 4: Nonce rejection ────────────────────────────────────────────────
// **Validates: Requirements 13.2, 14.2**
// Invalid nonce always results in rejection without query execution.

echo "=== Property 4: Nonce rejection ===\n";
echo "    Validates: Requirements 13.2, 14.2\n\n";

// Specific cases: various POST data that should never reach WP_Query
$nonce_rejection_cases = array(
    array(
        'post_data'   => array( 'nonce' => 'invalid', 'per_page' => '6', 'page' => '1', 'search' => '' ),
        'description' => 'standard request with invalid nonce',
    ),
    array(
        'post_data'   => array( 'nonce' => '', 'per_page' => '6', 'page' => '1', 'search' => 'test' ),
        'description' => 'empty nonce with search query',
    ),
    array(
        'post_data'   => array( 'per_page' => '6', 'page' => '1', 'search' => '' ),
        'description' => 'missing nonce entirely',
    ),
    array(
        'post_data'   => array( 'nonce' => 'wrong_token', 'per_page' => '24', 'page' => '100', 'search' => 'hack attempt' ),
        'description' => 'wrong nonce with extreme params',
    ),
);

foreach ( $nonce_rejection_cases as $case ) {
    global $_test_wp_query_called, $_test_nonce_rejected;

    $response = invoke_ajax_handler(
        $case['post_data'],
        5,   // Would return 5 pages if query ran
        6,   // Would return 6 posts if query ran
        false // Nonce SHOULD FAIL
    );

    // Response should be null (nonce exception caught)
    assert_true(
        $response === null,
        "Nonce rejection ({$case['description']}): response should be null (nonce failed)"
    );

    // WP_Query should never have been called
    assert_true(
        $_test_wp_query_called === false,
        "Nonce rejection ({$case['description']}): WP_Query should NOT have been instantiated"
    );

    // Nonce rejected flag should be set
    assert_true(
        $_test_nonce_rejected === true,
        "Nonce rejection ({$case['description']}): nonce rejection should have been triggered"
    );
}

// Property-based: randomized POST payloads with bad nonce (50 iterations)
for ( $i = 0; $i < 50; $i++ ) {
    global $_test_wp_query_called, $_test_nonce_rejected;

    $post_data = array(
        'nonce'    => 'bad_nonce_' . rand( 0, 99999 ),
        'per_page' => (string) rand( -10, 100 ),
        'page'     => (string) rand( -10, 1000 ),
        'search'   => str_repeat( 'x', rand( 0, 200 ) ),
    );

    $response = invoke_ajax_handler(
        $post_data,
        rand( 1, 20 ),  // total_pages (should never matter)
        rand( 0, 10 ),  // post_count (should never matter)
        false            // Nonce FAILS
    );

    assert_true(
        $response === null,
        "Random nonce rejection #$i: response should be null"
    );

    assert_true(
        $_test_wp_query_called === false,
        "Random nonce rejection #$i: WP_Query should NOT be called when nonce fails"
    );

    assert_true(
        $_test_nonce_rejected === true,
        "Random nonce rejection #$i: nonce rejection flag should be set"
    );
}

echo "  Property 4 tests complete.\n\n";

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
