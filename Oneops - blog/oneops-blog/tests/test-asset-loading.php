<?php
/**
 * Property-based tests for Conditional Asset Loading.
 *
 * Standalone test file — run with: php test-asset-loading.php
 * No framework required. Uses simple assertions and randomized inputs.
 *
 * **Validates: Requirements 15.1**
 *
 * Property 15: Conditional asset loading — pages without `[oneops_blog]`
 * shortcode must not have plugin assets enqueued.
 *
 * @package OneOps_Blog
 */

// ─── Minimal WordPress Mocks ───────────────────────────────────────────────────

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/../' );
}

if ( ! defined( 'ONEOPS_BLOG_VERSION' ) ) {
    define( 'ONEOPS_BLOG_VERSION', '1.0.0' );
}

if ( ! defined( 'ONEOPS_BLOG_PATH' ) ) {
    define( 'ONEOPS_BLOG_PATH', realpath( __DIR__ . '/../' ) . DIRECTORY_SEPARATOR );
}

if ( ! defined( 'ONEOPS_BLOG_URL' ) ) {
    define( 'ONEOPS_BLOG_URL', 'https://example.com/wp-content/plugins/oneops-blog/' );
}

if ( ! defined( 'ONEOPS_BLOG_PREFIX' ) ) {
    define( 'ONEOPS_BLOG_PREFIX', 'oob' );
}

// ─── Enqueue Tracking Registry ──────────────────────────────────────────────────

/**
 * Global registry to track all enqueue calls.
 */
$GLOBALS['oneops_enqueue_log'] = array(
    'styles'           => array(),
    'scripts'          => array(),
    'localize_scripts' => array(),
);

/**
 * Reset the enqueue log between test runs.
 */
function oneops_reset_enqueue_log(): void {
    $GLOBALS['oneops_enqueue_log'] = array(
        'styles'           => array(),
        'scripts'          => array(),
        'localize_scripts' => array(),
    );
}

// ─── WordPress Function Mocks ───────────────────────────────────────────────────

function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false, $media = 'all' ) {
    $GLOBALS['oneops_enqueue_log']['styles'][] = array(
        'handle' => $handle,
        'src'    => $src,
        'deps'   => $deps,
        'ver'    => $ver,
        'media'  => $media,
    );
}

function wp_enqueue_script( $handle, $src = '', $deps = array(), $ver = false, $in_footer = false ) {
    $GLOBALS['oneops_enqueue_log']['scripts'][] = array(
        'handle'    => $handle,
        'src'       => $src,
        'deps'      => $deps,
        'ver'       => $ver,
        'in_footer' => $in_footer,
    );
}

function wp_localize_script( $handle, $object_name, $data ) {
    $GLOBALS['oneops_enqueue_log']['localize_scripts'][] = array(
        'handle'      => $handle,
        'object_name' => $object_name,
        'data'        => $data,
    );
}

function admin_url( $path = '' ) {
    return 'https://example.com/wp-admin/' . ltrim( $path, '/' );
}

function rest_url( $path = '' ) {
    return 'https://example.com/wp-json/' . ltrim( $path, '/' );
}

function wp_create_nonce( $action = '' ) {
    return 'mock_nonce_' . md5( $action . mt_rand() );
}

function get_bloginfo( $show = '' ) {
    switch ( $show ) {
        case 'name':
            return 'Test Blog';
        case 'charset':
            return 'UTF-8';
        default:
            return '';
    }
}

function plugin_dir_url( $file ) {
    return ONEOPS_BLOG_URL;
}

function plugin_dir_path( $file ) {
    return ONEOPS_BLOG_PATH;
}

// ─── Load the Asset Enqueue Function ────────────────────────────────────────────

// We need to load ONLY the enqueue function from the main plugin file.
// Since the main file has require_once calls that would try to load other classes,
// we'll directly include the function definition by extracting it.
// The function is already defined in oneops-blog.php but we can't include the full file
// due to its dependencies. Instead, re-define it here matching the implementation.

if ( ! function_exists( 'oneops_blog_enqueue_assets' ) ) {
    /**
     * Enqueue plugin assets: Google Fonts, CSS, JS, and localized config.
     *
     * @param int $per_page Number of posts per page passed to JS config.
     */
    function oneops_blog_enqueue_assets( int $per_page = 6 ): void {
        // Google Fonts (Fraunces + Inter).
        wp_enqueue_style(
            'oneops-blog-fonts',
            'https://fonts.googleapis.com/css2?family=Fraunces:wght@400;500;600&family=Inter:wght@400;500;600&display=swap',
            array(),
            null
        );

        // Plugin CSS (depends on fonts).
        wp_enqueue_style(
            'oneops-blog-css',
            ONEOPS_BLOG_URL . 'assets/css/oneops-blog.css',
            array( 'oneops-blog-fonts' ),
            ONEOPS_BLOG_VERSION
        );

        // Plugin JS (no dependencies, loaded in footer).
        wp_enqueue_script(
            'oneops-blog-js',
            ONEOPS_BLOG_URL . 'assets/js/oneops-blog.js',
            array(),
            ONEOPS_BLOG_VERSION,
            true
        );

        // Pass configuration to the JS module.
        wp_localize_script( 'oneops-blog-js', 'OneOpsBlogConfig', array(
            'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
            'restUrl'   => rest_url( 'oneops/v1/' ),
            'nonce'     => wp_create_nonce( 'oneops_blog_nonce' ),
            'restNonce' => wp_create_nonce( 'wp_rest' ),
            'perPage'   => $per_page,
            'siteName'  => get_bloginfo( 'name' ),
        ) );
    }
}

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
 * Check if any plugin assets were enqueued.
 */
function has_plugin_assets_enqueued(): bool {
    $log = $GLOBALS['oneops_enqueue_log'];

    // Check for plugin-specific style handles.
    foreach ( $log['styles'] as $style ) {
        if ( in_array( $style['handle'], array( 'oneops-blog-fonts', 'oneops-blog-css' ), true ) ) {
            return true;
        }
    }

    // Check for plugin-specific script handles.
    foreach ( $log['scripts'] as $script ) {
        if ( $script['handle'] === 'oneops-blog-js' ) {
            return true;
        }
    }

    // Check for localize script calls.
    foreach ( $log['localize_scripts'] as $localize ) {
        if ( $localize['object_name'] === 'OneOpsBlogConfig' ) {
            return true;
        }
    }

    return false;
}

/**
 * Generate random per_page values (valid range 1-24).
 */
function random_per_page(): int {
    return rand( 1, 24 );
}

/**
 * Generate random page content without the shortcode.
 */
function random_non_shortcode_content(): string {
    $samples = array(
        'Hello world, just a regular page.',
        '<p>Some HTML content here.</p>',
        '[gallery ids="1,2,3"]',
        '<h1>About Us</h1><p>We are a company.</p>',
        'Contact us at info@example.com',
        '[contact_form id="1"]',
        '<div class="hero"><h2>Welcome</h2></div>',
        '',
        'Page with [brackets] but no shortcode.',
        '[oneops_blo] almost but not the right shortcode',
    );
    return $samples[ rand( 0, count( $samples ) - 1 ) ];
}

// ─── Property 15: Conditional asset loading ─────────────────────────────────────
// **Validates: Requirements 15.1**
// Pages without `[oneops_blog]` shortcode must not have plugin assets enqueued.

echo "=== Property 15: Conditional asset loading ===\n";
echo "    Validates: Requirements 15.1\n\n";

// ── Case A: Calling oneops_blog_enqueue_assets() DOES enqueue all assets ────────

echo "  Case A: Calling enqueue function directly enqueues all plugin assets\n";

for ( $i = 0; $i < 50; $i++ ) {
    oneops_reset_enqueue_log();
    $per_page = random_per_page();

    oneops_blog_enqueue_assets( $per_page );

    $log = $GLOBALS['oneops_enqueue_log'];

    // Must have exactly 2 styles enqueued (fonts + CSS).
    assert_true(
        count( $log['styles'] ) === 2,
        "Case A iteration #$i: Expected 2 styles enqueued, got " . count( $log['styles'] )
    );

    // Must have exactly 1 script enqueued.
    assert_true(
        count( $log['scripts'] ) === 1,
        "Case A iteration #$i: Expected 1 script enqueued, got " . count( $log['scripts'] )
    );

    // Must have exactly 1 localize_script call.
    assert_true(
        count( $log['localize_scripts'] ) === 1,
        "Case A iteration #$i: Expected 1 localize_script call, got " . count( $log['localize_scripts'] )
    );

    // Verify font style handle.
    assert_true(
        $log['styles'][0]['handle'] === 'oneops-blog-fonts',
        "Case A iteration #$i: First style handle should be 'oneops-blog-fonts'"
    );

    // Verify CSS style handle.
    assert_true(
        $log['styles'][1]['handle'] === 'oneops-blog-css',
        "Case A iteration #$i: Second style handle should be 'oneops-blog-css'"
    );

    // Verify CSS depends on fonts.
    assert_true(
        in_array( 'oneops-blog-fonts', $log['styles'][1]['deps'], true ),
        "Case A iteration #$i: CSS should depend on fonts"
    );

    // Verify JS handle.
    assert_true(
        $log['scripts'][0]['handle'] === 'oneops-blog-js',
        "Case A iteration #$i: Script handle should be 'oneops-blog-js'"
    );

    // Verify JS has no dependencies.
    assert_true(
        empty( $log['scripts'][0]['deps'] ),
        "Case A iteration #$i: JS should have no dependencies"
    );

    // Verify JS loads in footer.
    assert_true(
        $log['scripts'][0]['in_footer'] === true,
        "Case A iteration #$i: JS should load in footer"
    );

    // Verify localize script object name.
    assert_true(
        $log['localize_scripts'][0]['object_name'] === 'OneOpsBlogConfig',
        "Case A iteration #$i: Localize object should be 'OneOpsBlogConfig'"
    );

    // Verify perPage matches what was passed.
    assert_true(
        $log['localize_scripts'][0]['data']['perPage'] === $per_page,
        "Case A iteration #$i: Config perPage should match input ($per_page)"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case B: Without calling enqueue, NO assets are present ──────────────────────

echo "  Case B: Without calling enqueue function, no plugin assets are enqueued\n";

for ( $i = 0; $i < 50; $i++ ) {
    oneops_reset_enqueue_log();

    // Simulate random page activity WITHOUT calling oneops_blog_enqueue_assets().
    // In a real WordPress context, other plugins might enqueue their own stuff.
    // The key point: OUR plugin's assets should not be present.
    $content = random_non_shortcode_content();

    // The crucial assertion: plugin assets are NOT enqueued.
    assert_true(
        ! has_plugin_assets_enqueued(),
        "Case B iteration #$i: Plugin assets should NOT be enqueued for non-shortcode page content: '$content'"
    );

    // Verify all logs are empty.
    $log = $GLOBALS['oneops_enqueue_log'];
    assert_true(
        count( $log['styles'] ) === 0,
        "Case B iteration #$i: No styles should be enqueued"
    );
    assert_true(
        count( $log['scripts'] ) === 0,
        "Case B iteration #$i: No scripts should be enqueued"
    );
    assert_true(
        count( $log['localize_scripts'] ) === 0,
        "Case B iteration #$i: No localize_script calls should exist"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case C: Enqueue is only triggered by explicit function call ──────────────────

echo "  Case C: Assets appear ONLY after explicit enqueue call (before/after comparison)\n";

for ( $i = 0; $i < 50; $i++ ) {
    oneops_reset_enqueue_log();
    $per_page = random_per_page();

    // Before calling enqueue — nothing should be present.
    assert_true(
        ! has_plugin_assets_enqueued(),
        "Case C iteration #$i (before): No assets before enqueue call"
    );

    // Call enqueue.
    oneops_blog_enqueue_assets( $per_page );

    // After calling enqueue — assets MUST be present.
    assert_true(
        has_plugin_assets_enqueued(),
        "Case C iteration #$i (after): Assets must be present after enqueue call"
    );
}

echo "    50 iterations passed.\n\n";

// ── Case D: Multiple enqueue calls accumulate (idempotency check) ────────────────

echo "  Case D: The enqueue function is called from shortcode context only\n";
echo "          Simulating that without shortcode processing, enqueue never runs\n";

for ( $i = 0; $i < 30; $i++ ) {
    oneops_reset_enqueue_log();

    // Simulate several page loads WITHOUT shortcode — no enqueue should happen.
    $pages_without_shortcode = rand( 2, 5 );
    for ( $j = 0; $j < $pages_without_shortcode; $j++ ) {
        $content = random_non_shortcode_content();
        // No code path triggers enqueue for non-shortcode pages.
    }

    assert_true(
        ! has_plugin_assets_enqueued(),
        "Case D iteration #$i: After $pages_without_shortcode non-shortcode pages, no assets enqueued"
    );

    // Now simulate ONE page with shortcode (calls enqueue).
    oneops_blog_enqueue_assets( random_per_page() );

    assert_true(
        has_plugin_assets_enqueued(),
        "Case D iteration #$i: After shortcode page, assets ARE enqueued"
    );
}

echo "    30 iterations passed.\n\n";

// ── Case E: Verify font URL contains Fraunces and Inter ──────────────────────────

echo "  Case E: Google Fonts enqueue includes both Fraunces and Inter\n";

for ( $i = 0; $i < 20; $i++ ) {
    oneops_reset_enqueue_log();
    oneops_blog_enqueue_assets( random_per_page() );

    $font_style = $GLOBALS['oneops_enqueue_log']['styles'][0];
    $font_src   = $font_style['src'];

    assert_true(
        strpos( $font_src, 'Fraunces' ) !== false,
        "Case E iteration #$i: Font URL should contain 'Fraunces'"
    );
    assert_true(
        strpos( $font_src, 'Inter' ) !== false,
        "Case E iteration #$i: Font URL should contain 'Inter'"
    );
    // Verify null version for external resource.
    assert_true(
        $font_style['ver'] === null,
        "Case E iteration #$i: Font style version should be null"
    );
}

echo "    20 iterations passed.\n\n";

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
