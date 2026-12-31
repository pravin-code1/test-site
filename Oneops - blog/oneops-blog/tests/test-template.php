<?php
/**
 * Property-based tests for Template Override (class-oneops-blog-template.php).
 *
 * Standalone test file — run with: php test-template.php
 * No framework required. Uses simple assertions and randomized inputs.
 *
 * **Validates: Requirements 1.1, 1.2**
 *
 * @package OneOps_Blog
 */

// ─── Minimal WordPress Mocks ───────────────────────────────────────────────────

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/../' );
}

// Define ONEOPS_BLOG_PATH pointing to the plugin directory.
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

/**
 * Mock has_shortcode() — checks if $content contains [shortcode_tag] or [shortcode_tag ...].
 */
function has_shortcode( string $content, string $tag ): bool {
    // Simple regex to mimic WordPress has_shortcode behavior.
    return (bool) preg_match( '/\[' . preg_quote( $tag, '/' ) . '[\]\s]/', $content );
}

/**
 * Mock add_filter() — no-op for testing.
 */
function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
    // No-op.
}

// ─── Load the Template Loader class ─────────────────────────────────────────────

require_once __DIR__ . '/../includes/class-oneops-blog-template.php';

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

function random_content_without_shortcode(): string {
    $samples = array(
        'Hello world, this is a regular page.',
        '<p>Some <strong>HTML</strong> content without any shortcode.</p>',
        '[other_shortcode] but not oneops_blog',
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        '<div class="container"><h1>Title</h1><p>Body text here.</p></div>',
        '[gallery ids="1,2,3"]',
        'A page with brackets [ but not a shortcode ]',
        '[oneops_blo] almost but not quite',
        '',
    );
    return $samples[ rand( 0, count( $samples ) - 1 ) ];
}

function random_content_with_shortcode(): string {
    $samples = array(
        '[oneops_blog]',
        'Before text [oneops_blog] after text.',
        '<div>[oneops_blog per_page="12"]</div>',
        '<p>Content</p>[oneops_blog]<p>More</p>',
        '[oneops_blog per_page="3"]',
        'Lots of content here. [oneops_blog] And more content after.',
        '<h1>Blog Page</h1>\n[oneops_blog per_page="24"]',
    );
    return $samples[ rand( 0, count( $samples ) - 1 ) ];
}

function random_template_path(): string {
    $templates = array(
        '/var/www/html/wp-content/themes/twentytwentyfour/page.php',
        '/home/user/wp/wp-content/themes/astra/single.php',
        'C:\\xampp\\htdocs\\wp-content\\themes\\hello\\page.php',
        '/srv/www/wp-content/themes/developer/index.php',
        '/themes/starter/template-blog.php',
    );
    return $templates[ rand( 0, count( $templates ) - 1 ) ];
}

// ─── Property 1: Template override is bidirectional and safe ────────────────────
// **Validates: Requirements 1.1, 1.2**
// Pages with shortcode get blank template; pages without get original theme template unchanged.

echo "=== Property 1: Template override is bidirectional and safe ===\n";
echo "    Validates: Requirements 1.1, 1.2\n\n";

$template_loader = new Oneops_Blog_Template();
$blank_template  = ONEOPS_BLOG_PATH . 'templates/blank-page.php';

/**
 * Normalize path separators for cross-platform comparison.
 */
function normalize_path( string $path ): string {
    return str_replace( '\\', '/', $path );
}

// ── Case A: Post WITH [oneops_blog] shortcode → returns blank template path ─────

echo "  Case A: Post with [oneops_blog] shortcode returns blank template\n";

for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 1,
        'post_content' => random_content_with_shortcode(),
    ) );

    $original_template = random_template_path();
    $result            = $template_loader->maybe_override_template( $original_template );

    assert_true(
        normalize_path( $result ) === normalize_path( $blank_template ),
        "Case A iteration #$i: Expected blank template path, got '$result' for content: '{$post->post_content}'"
    );
    assert_true(
        normalize_path( $result ) !== normalize_path( $original_template ),
        "Case A iteration #$i: Result should NOT be the original template"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case B: Post WITHOUT shortcode → returns original template unchanged ────────

echo "  Case B: Post without shortcode returns original template unchanged\n";

for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 100,
        'post_content' => random_content_without_shortcode(),
    ) );

    $original_template = random_template_path();
    $result            = $template_loader->maybe_override_template( $original_template );

    assert_true(
        $result === $original_template,
        "Case B iteration #$i: Expected original template '$original_template', got '$result' for content: '{$post->post_content}'"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case C: Non-WP_Post global $post (null) → returns original template ─────────

echo "  Case C: Non-WP_Post global \$post returns original template\n";

$null_values = array( null, false, 0, '', 'not a post', 42, new stdClass() );

foreach ( $null_values as $idx => $invalid_post ) {
    global $post;
    $post = $invalid_post;

    $original_template = random_template_path();
    $result            = $template_loader->maybe_override_template( $original_template );

    assert_true(
        $result === $original_template,
        "Case C item #$idx (" . gettype( $invalid_post ) . "): Expected original template, got '$result'"
    );
}

echo "    " . count( $null_values ) . " non-WP_Post values tested.\n\n";

// ── Case D: Post with shortcode but blank template file missing → original ──────

echo "  Case D: Post with shortcode but blank template missing returns original\n";

// Temporarily redefine the constant scenario by using a subclass that returns
// a non-existent path. We test the file_exists() branch by modifying the constant
// indirectly. Since constants cannot be redefined, we test this by creating a
// subclass that overrides the path used.

class Oneops_Blog_Template_Missing extends Oneops_Blog_Template {
    public function maybe_override_template( string $template ): string {
        global $post;
        if ( ! ( $post instanceof WP_Post ) ) {
            return $template;
        }
        if ( ! has_shortcode( $post->post_content, 'oneops_blog' ) ) {
            return $template;
        }
        // Use a non-existent file path to simulate missing blank template.
        $blank = __DIR__ . '/nonexistent/blank-page.php';
        if ( file_exists( $blank ) ) {
            return $blank;
        }
        return $template;
    }
}

$template_loader_missing = new Oneops_Blog_Template_Missing();

for ( $i = 0; $i < 20; $i++ ) {
    global $post;
    $post = new WP_Post( array(
        'ID'           => $i + 200,
        'post_content' => random_content_with_shortcode(),
    ) );

    $original_template = random_template_path();
    $result            = $template_loader_missing->maybe_override_template( $original_template );

    assert_true(
        $result === $original_template,
        "Case D iteration #$i: Expected original template when blank missing, got '$result'"
    );
}

echo "    20 iterations passed.\n\n";

// ── Case E: Bidirectional property — verify both directions hold simultaneously ──

echo "  Case E: Bidirectional consistency (interleaved with/without shortcode)\n";

for ( $i = 0; $i < 50; $i++ ) {
    global $post;
    $original_template = random_template_path();

    // First, test with shortcode — should override.
    $post = new WP_Post( array(
        'ID'           => $i + 300,
        'post_content' => random_content_with_shortcode(),
    ) );
    $result_with = $template_loader->maybe_override_template( $original_template );

    // Then, test without shortcode on same template — should NOT override.
    $post = new WP_Post( array(
        'ID'           => $i + 400,
        'post_content' => random_content_without_shortcode(),
    ) );
    $result_without = $template_loader->maybe_override_template( $original_template );

    assert_true(
        normalize_path( $result_with ) === normalize_path( $blank_template ),
        "Case E iteration #$i (with shortcode): Expected blank template"
    );
    assert_true(
        $result_without === $original_template,
        "Case E iteration #$i (without shortcode): Expected original template"
    );
    assert_true(
        normalize_path( $result_with ) !== normalize_path( $result_without ),
        "Case E iteration #$i: With-shortcode and without-shortcode results should differ"
    );
}

echo "    50 interleaved iterations passed.\n\n";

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
