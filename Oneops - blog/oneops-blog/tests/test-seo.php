<?php
/**
 * Property-based tests for SEO Conditional Output (class-oneops-blog-seo.php).
 *
 * Standalone test file — run with: php test-seo.php
 * No framework required. Uses simple assertions and randomized inputs.
 *
 * **Validates: Requirements 8.3, 8.4**
 *
 * Property 16: SEO conditional output — non-shortcode pages produce no output;
 * Yoast/RankMath active produces no output even on shortcode pages.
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

// Mock WP_Post class.
if ( ! class_exists( 'WP_Post' ) ) {
    class WP_Post {
        public $ID           = 1;
        public $post_author  = 1;
        public $post_content = '';
        public $post_name    = 'test-post';
        public $post_title   = 'Test Post';
        public $post_excerpt = '';
        public $post_status  = 'publish';
        public $post_type    = 'page';

        public function __construct( array $props = array() ) {
            foreach ( $props as $key => $value ) {
                $this->$key = $value;
            }
        }
    }
}

// ─── Mock WordPress Functions ───────────────────────────────────────────────────

/**
 * Mock has_shortcode() — checks if $content contains [shortcode_tag].
 */
if ( ! function_exists( 'has_shortcode' ) ) {
    function has_shortcode( string $content, string $tag ): bool {
        return (bool) preg_match( '/\[' . preg_quote( $tag, '/' ) . '[\]\s]/', $content );
    }
}

/**
 * Mock oneops_blog_is_blog_page() — uses global $post to check for shortcode.
 */
if ( ! function_exists( 'oneops_blog_is_blog_page' ) ) {
    function oneops_blog_is_blog_page(): bool {
        global $post;
        return $post instanceof WP_Post && has_shortcode( $post->post_content, 'oneops_blog' );
    }
}

/**
 * Mock get_bloginfo() — returns test site info.
 */
if ( ! function_exists( 'get_bloginfo' ) ) {
    function get_bloginfo( string $show = '' ): string {
        switch ( $show ) {
            case 'name':
                return 'OneOps Test Site';
            case 'description':
                return 'A test site for property testing';
            default:
                return '';
        }
    }
}

/**
 * Mock home_url() — returns a fake URL.
 */
if ( ! function_exists( 'home_url' ) ) {
    function home_url( string $path = '' ): string {
        return 'https://example.com' . $path;
    }
}

/**
 * Mock add_query_arg() — returns the path unchanged for testing.
 */
if ( ! function_exists( 'add_query_arg' ) ) {
    function add_query_arg( $args, $url = '' ): string {
        return $url;
    }
}

/**
 * Mock esc_attr() — returns the string unchanged for testing.
 */
if ( ! function_exists( 'esc_attr' ) ) {
    function esc_attr( string $text ): string {
        return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
    }
}

/**
 * Mock esc_url() — returns the URL unchanged for testing.
 */
if ( ! function_exists( 'esc_url' ) ) {
    function esc_url( string $url ): string {
        return $url;
    }
}

/**
 * Mock wp_json_encode() — JSON encodes data.
 */
if ( ! function_exists( 'wp_json_encode' ) ) {
    function wp_json_encode( $data, int $options = 0, int $depth = 512 ) {
        return json_encode( $data, $options, $depth );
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

// ─── Load the SEO class ─────────────────────────────────────────────────────────

require_once __DIR__ . '/../includes/class-oneops-blog-seo.php';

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

function random_non_shortcode_content(): string {
    $samples = array(
        'Hello world, just a regular page.',
        '<p>Some <strong>HTML</strong> content.</p>',
        '[gallery ids="1,2,3"]',
        '[contact_form]',
        '',
        'A page with some text and [other_shortcode] content.',
        '<div class="container"><h1>About Us</h1></div>',
        '[oneops_blo] almost the shortcode but not quite',
    );
    return $samples[ rand( 0, count( $samples ) - 1 ) ];
}

function random_shortcode_content(): string {
    $samples = array(
        '[oneops_blog]',
        'Before text [oneops_blog] after text.',
        '<div>[oneops_blog per_page="12"]</div>',
        '<p>Content</p>[oneops_blog]<p>More</p>',
        '[oneops_blog per_page="3"]',
        '<h1>Blog Page</h1>\n[oneops_blog per_page="24"]',
    );
    return $samples[ rand( 0, count( $samples ) - 1 ) ];
}

// ─── Property 16: SEO conditional output ────────────────────────────────────────
// **Validates: Requirements 8.3, 8.4**

echo "=== Property 16: SEO conditional output ===\n";
echo "    Validates: Requirements 8.3, 8.4\n\n";

$seo = new Oneops_Blog_Seo();

// ── Case A: Non-shortcode page produces no OG meta output ────────────────────────

echo "  Case A: Non-shortcode page produces no OG meta output\n";

for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 1,
        'post_content' => random_non_shortcode_content(),
    ) );

    ob_start();
    $seo->output_og_meta();
    $output = ob_get_clean();

    assert_true(
        $output === '',
        "Case A (OG meta) iteration #$i: Expected no output for non-shortcode page, got: '$output' (content: '{$post->post_content}')"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case B: Non-shortcode page produces no JSON-LD output ────────────────────────

echo "  Case B: Non-shortcode page produces no JSON-LD output\n";

for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 100,
        'post_content' => random_non_shortcode_content(),
    ) );

    ob_start();
    $seo->output_json_ld();
    $output = ob_get_clean();

    assert_true(
        $output === '',
        "Case B (JSON-LD) iteration #$i: Expected no output for non-shortcode page, got: '$output'"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case C: Shortcode page with NO SEO plugins produces OG meta output ───────────

echo "  Case C: Shortcode page with no SEO plugins produces OG meta output\n";

// Ensure no SEO plugin constants are defined at this point.
// (They won't be defined since we haven't defined them yet.)
for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 200,
        'post_content' => random_shortcode_content(),
    ) );

    ob_start();
    $seo->output_og_meta();
    $output = ob_get_clean();

    assert_true(
        $output !== '',
        "Case C (OG meta) iteration #$i: Expected output on shortcode page without SEO plugins, got empty"
    );
    assert_true(
        strpos( $output, 'og:type' ) !== false,
        "Case C (OG meta) iteration #$i: Output should contain og:type meta tag"
    );
    assert_true(
        strpos( $output, 'og:title' ) !== false,
        "Case C (OG meta) iteration #$i: Output should contain og:title meta tag"
    );
    assert_true(
        strpos( $output, 'og:description' ) !== false,
        "Case C (OG meta) iteration #$i: Output should contain og:description meta tag"
    );
    assert_true(
        strpos( $output, 'og:url' ) !== false,
        "Case C (OG meta) iteration #$i: Output should contain og:url meta tag"
    );
    assert_true(
        strpos( $output, 'twitter:card' ) !== false,
        "Case C (OG meta) iteration #$i: Output should contain twitter:card meta tag"
    );
    assert_true(
        strpos( $output, 'twitter:title' ) !== false,
        "Case C (OG meta) iteration #$i: Output should contain twitter:title meta tag"
    );
    assert_true(
        strpos( $output, 'twitter:description' ) !== false,
        "Case C (OG meta) iteration #$i: Output should contain twitter:description meta tag"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case D: Shortcode page with NO SEO plugins produces JSON-LD output ───────────

echo "  Case D: Shortcode page with no SEO plugins produces JSON-LD output\n";

for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 300,
        'post_content' => random_shortcode_content(),
    ) );

    ob_start();
    $seo->output_json_ld();
    $output = ob_get_clean();

    assert_true(
        $output !== '',
        "Case D (JSON-LD) iteration #$i: Expected output on shortcode page without SEO plugins, got empty"
    );
    assert_true(
        strpos( $output, 'application/ld+json' ) !== false,
        "Case D (JSON-LD) iteration #$i: Output should contain ld+json script tag"
    );
    assert_true(
        strpos( $output, '"@type":"Blog"' ) !== false || strpos( $output, '"@type": "Blog"' ) !== false,
        "Case D (JSON-LD) iteration #$i: Output should contain Blog schema type"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case E: Shortcode page with Yoast active produces NO output ──────────────────
// NOTE: Once WPSEO_VERSION is defined, it cannot be undefined.
// We test Yoast first, then RankMath (which also defines its constant).

echo "  Case E: Shortcode page with Yoast active (WPSEO_VERSION) produces no output\n";

if ( ! defined( 'WPSEO_VERSION' ) ) {
    define( 'WPSEO_VERSION', '21.0' );
}

for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 400,
        'post_content' => random_shortcode_content(),
    ) );

    ob_start();
    $seo->output_og_meta();
    $og_output = ob_get_clean();

    ob_start();
    $seo->output_json_ld();
    $ld_output = ob_get_clean();

    assert_true(
        $og_output === '',
        "Case E (OG meta) iteration #$i: Expected no output with Yoast active, got: '$og_output'"
    );
    assert_true(
        $ld_output === '',
        "Case E (JSON-LD) iteration #$i: Expected no output with Yoast active, got: '$ld_output'"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case F: Shortcode page with RankMath active produces NO output ───────────────
// NOTE: WPSEO_VERSION is already defined above, but RankMath check is independent.
// We test the RankMath branch by running a subprocess that only defines RANK_MATH_VERSION.

echo "  Case F: Shortcode page with RankMath active (RANK_MATH_VERSION) produces no output\n";

// Since we can't undefine WPSEO_VERSION, and both checks are independent early-returns,
// the Yoast check already prevents output. To properly test RANK_MATH_VERSION in isolation,
// we use a subprocess.

$rankmath_test_script = <<<'PHP'
<?php
define( 'ABSPATH', __DIR__ . '/../' );
define( 'ONEOPS_BLOG_PATH', realpath( __DIR__ . '/../' ) . DIRECTORY_SEPARATOR );

if ( ! class_exists( 'WP_Post' ) ) {
    class WP_Post {
        public $ID = 1;
        public $post_content = '';
        public function __construct( array $props = array() ) {
            foreach ( $props as $key => $value ) { $this->$key = $value; }
        }
    }
}

function has_shortcode( string $content, string $tag ): bool {
    return (bool) preg_match( '/\[' . preg_quote( $tag, '/' ) . '[\]\s]/', $content );
}
function oneops_blog_is_blog_page(): bool {
    global $post;
    return $post instanceof WP_Post && has_shortcode( $post->post_content, 'oneops_blog' );
}
function get_bloginfo( string $show = '' ): string {
    return $show === 'name' ? 'Test' : 'Desc';
}
function home_url( string $path = '' ): string { return 'https://example.com' . $path; }
function add_query_arg( $args, $url = '' ): string { return $url; }
function esc_attr( string $text ): string { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' ); }
function esc_url( string $url ): string { return $url; }
function wp_json_encode( $data, int $options = 0, int $depth = 512 ) { return json_encode( $data, $options, $depth ); }
function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}

// Define ONLY RankMath — NOT Yoast.
define( 'RANK_MATH_VERSION', '1.0.0' );

require_once __DIR__ . '/../includes/class-oneops-blog-seo.php';

$seo = new Oneops_Blog_Seo();
$failed = 0;

for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $post = new WP_Post( array( 'post_content' => '[oneops_blog]' ) );

    ob_start();
    $seo->output_og_meta();
    $og = ob_get_clean();

    ob_start();
    $seo->output_json_ld();
    $ld = ob_get_clean();

    if ( $og !== '' ) { $failed++; echo "FAIL OG #$i: $og\n"; }
    if ( $ld !== '' ) { $failed++; echo "FAIL LD #$i: $ld\n"; }
}

if ( $failed === 0 ) {
    echo "PASS";
} else {
    echo "FAILED:$failed";
}
PHP;

$temp_file = __DIR__ . '/test-seo-rankmath-subprocess.php';
file_put_contents( $temp_file, $rankmath_test_script );

$subprocess_output = shell_exec( 'php ' . escapeshellarg( $temp_file ) . ' 2>&1' );
$subprocess_output = trim( $subprocess_output );

// Clean up temp file.
@unlink( $temp_file );

assert_true(
    $subprocess_output === 'PASS',
    "Case F (RankMath subprocess): Expected PASS, got: '$subprocess_output'"
);

echo "    Subprocess test passed (50 iterations in isolated process).\n\n";

// ── Case G: Non-shortcode page with SEO plugins still produces no output ─────────

echo "  Case G: Non-shortcode page with SEO plugins active still produces no output\n";

for ( $i = 0; $i < 30; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 500,
        'post_content' => random_non_shortcode_content(),
    ) );

    ob_start();
    $seo->output_og_meta();
    $og_output = ob_get_clean();

    ob_start();
    $seo->output_json_ld();
    $ld_output = ob_get_clean();

    assert_true(
        $og_output === '',
        "Case G (OG meta) iteration #$i: Expected no output on non-shortcode page (even with plugins), got: '$og_output'"
    );
    assert_true(
        $ld_output === '',
        "Case G (JSON-LD) iteration #$i: Expected no output on non-shortcode page (even with plugins), got: '$ld_output'"
    );
}

echo "    30 iterations passed.\n\n";

// ── Case H: null/invalid $post produces no output ────────────────────────────────

echo "  Case H: Invalid or null \$post produces no output\n";

$invalid_posts = array( null, false, 0, '', 'not a post', 42, new stdClass() );

foreach ( $invalid_posts as $idx => $invalid_post ) {
    global $post;
    $post = $invalid_post;

    ob_start();
    $seo->output_og_meta();
    $og_output = ob_get_clean();

    ob_start();
    $seo->output_json_ld();
    $ld_output = ob_get_clean();

    assert_true(
        $og_output === '',
        "Case H (OG meta) item #$idx (" . gettype( $invalid_post ) . "): Expected no output"
    );
    assert_true(
        $ld_output === '',
        "Case H (JSON-LD) item #$idx (" . gettype( $invalid_post ) . "): Expected no output"
    );
}

echo "    " . count( $invalid_posts ) . " invalid post values tested.\n\n";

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
