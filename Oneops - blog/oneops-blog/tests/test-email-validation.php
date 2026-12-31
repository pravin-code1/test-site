<?php
/**
 * Property-based tests for OneOps Blog Email Validation.
 *
 * Standalone test file — run with: php test-email-validation.php
 * No framework required. Uses simple assertions and randomized inputs.
 *
 * Property 8: Email validation round-trip — valid emails return success,
 * invalid emails return error, no other outcome.
 *
 * **Validates: Requirements 6.4, 6.5**
 *
 * @package OneOps_Blog
 */

// ─── Minimal WordPress Mocks ───────────────────────────────────────────────────

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/../' );
}

// Track the last JSON response sent and its type
$_test_last_json_response = null;
$_test_response_type      = null; // 'success' or 'error'

// Track do_action calls
$_test_do_action_calls = array();

// Custom exception to catch wp_send_json_* termination
class Oneops_Json_Sent_Exception extends Exception {}

/**
 * Mock check_ajax_referer — always passes in these tests (nonce is not what we're testing).
 */
function check_ajax_referer( $action, $query_arg ) {
    return true;
}

/**
 * Mock sanitize_email — mimics WordPress behavior: returns sanitized email or empty string.
 */
function sanitize_email( $email ) {
    $email = trim( (string) $email );
    // Strip illegal chars (basic WordPress-like sanitization)
    $email = filter_var( $email, FILTER_SANITIZE_EMAIL );
    if ( $email === false ) {
        return '';
    }
    return $email;
}

/**
 * Mock is_email — validates email address similar to WordPress behavior.
 * Returns the email if valid, false if invalid.
 */
function is_email( $email ) {
    if ( empty( $email ) || ! is_string( $email ) ) {
        return false;
    }

    // Must have exactly one @
    $parts = explode( '@', $email );
    if ( count( $parts ) !== 2 ) {
        return false;
    }

    list( $local, $domain ) = $parts;

    // Local part checks
    if ( empty( $local ) || strlen( $local ) > 64 ) {
        return false;
    }

    // Domain must have at least one dot
    if ( empty( $domain ) || strpos( $domain, '.' ) === false ) {
        return false;
    }

    // Domain parts check
    $domain_parts = explode( '.', $domain );
    foreach ( $domain_parts as $part ) {
        if ( empty( $part ) || strlen( $part ) > 63 ) {
            return false;
        }
        if ( ! preg_match( '/^[a-zA-Z0-9-]+$/', $part ) ) {
            return false;
        }
        if ( $part[0] === '-' || $part[ strlen( $part ) - 1 ] === '-' ) {
            return false;
        }
    }

    // TLD must be at least 2 chars
    $tld = end( $domain_parts );
    if ( strlen( $tld ) < 2 ) {
        return false;
    }

    return $email;
}

/**
 * Mock wp_send_json_success — captures the response and throws.
 */
function wp_send_json_success( $data = null ) {
    global $_test_last_json_response, $_test_response_type;
    $_test_response_type      = 'success';
    $_test_last_json_response = array(
        'success' => true,
        'data'    => $data,
    );
    throw new Oneops_Json_Sent_Exception( 'JSON success sent' );
}

/**
 * Mock wp_send_json_error — captures the response and throws.
 */
function wp_send_json_error( $data = null ) {
    global $_test_last_json_response, $_test_response_type;
    $_test_response_type      = 'error';
    $_test_last_json_response = array(
        'success' => false,
        'data'    => $data,
    );
    throw new Oneops_Json_Sent_Exception( 'JSON error sent' );
}

/**
 * Mock do_action — records calls for verification.
 */
function do_action( $hook, ...$args ) {
    global $_test_do_action_calls;
    $_test_do_action_calls[] = array(
        'hook' => $hook,
        'args' => $args,
    );
}

/**
 * Mock __() — returns the string as-is.
 */
function __( $text, $domain = 'default' ) {
    return $text;
}

/**
 * Mock add_action — no-op for hook registration.
 */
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
 * Helper: invoke the subscribe handler with a given email.
 *
 * @param string $email The email to submit.
 * @return array Response containing 'type' ('success'|'error') and 'response' (full response array).
 */
function invoke_subscribe_handler( $email ) {
    global $_test_last_json_response, $_test_response_type, $_test_do_action_calls;

    // Reset state
    $_test_last_json_response = null;
    $_test_response_type      = null;
    $_test_do_action_calls    = array();

    // Set up $_POST
    $_POST = array(
        'nonce' => 'valid_nonce',
        'email' => $email,
    );

    $handler = new Oneops_Blog_Ajax();

    try {
        $handler->handle_subscribe();
    } catch ( Oneops_Json_Sent_Exception $e ) {
        // Normal completion — JSON was sent
        return array(
            'type'     => $_test_response_type,
            'response' => $_test_last_json_response,
            'actions'  => $_test_do_action_calls,
        );
    }

    // Should not reach here — handler always sends JSON
    return array(
        'type'     => null,
        'response' => null,
        'actions'  => $_test_do_action_calls,
    );
}

// ─── Random Email Generators ────────────────────────────────────────────────────

/**
 * Generate a random valid email address.
 */
function generate_valid_email() {
    $local_chars  = 'abcdefghijklmnopqrstuvwxyz0123456789._';
    $domain_chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
    $tlds         = array( 'com', 'org', 'net', 'io', 'dev', 'co', 'info', 'edu', 'uk', 'de' );

    // Generate local part (1-20 chars)
    $local_len = rand( 1, 20 );
    $local     = '';
    // Start with alphanumeric
    $local .= $domain_chars[ rand( 0, strlen( $domain_chars ) - 1 ) ];
    for ( $i = 1; $i < $local_len; $i++ ) {
        $local .= $local_chars[ rand( 0, strlen( $local_chars ) - 1 ) ];
    }
    // Ensure doesn't end with a dot
    $local = rtrim( $local, '.' );
    if ( empty( $local ) ) {
        $local = 'user';
    }

    // Generate domain (3-12 chars)
    $domain_len = rand( 3, 12 );
    $domain     = '';
    for ( $i = 0; $i < $domain_len; $i++ ) {
        $domain .= $domain_chars[ rand( 0, strlen( $domain_chars ) - 1 ) ];
    }

    // Pick a TLD
    $tld = $tlds[ rand( 0, count( $tlds ) - 1 ) ];

    return $local . '@' . $domain . '.' . $tld;
}

/**
 * Generate a random invalid email address.
 */
function generate_invalid_email() {
    $strategies = array(
        // No @ sign
        function() {
            return 'user.example.com';
        },
        // Empty string
        function() {
            return '';
        },
        // Just @
        function() {
            return '@';
        },
        // No domain
        function() {
            return 'user@';
        },
        // No local part
        function() {
            return '@domain.com';
        },
        // No TLD (no dot in domain)
        function() {
            return 'user@domainonly';
        },
        // Double @
        function() {
            return 'user@@domain.com';
        },
        // Multiple @ signs (non-adjacent)
        function() {
            return 'user@name@domain.com';
        },
        // Domain starts with hyphen
        function() {
            return 'user@-domain.com';
        },
        // Domain ends with hyphen
        function() {
            return 'user@domain-.com';
        },
        // Empty TLD (trailing dot)
        function() {
            return 'user@domain.';
        },
        // Single char TLD
        function() {
            return 'user@domain.x';
        },
        // Random garbage
        function() {
            $chars  = '!#$%^&*()[]{}|\\/<>~`';
            $result = '';
            for ( $i = 0; $i < rand( 1, 15 ); $i++ ) {
                $result .= $chars[ rand( 0, strlen( $chars ) - 1 ) ];
            }
            return $result;
        },
        // Just whitespace
        function() {
            return '   ';
        },
        // Numeric only
        function() {
            return (string) rand( 100000, 999999 );
        },
    );

    $strategy = $strategies[ rand( 0, count( $strategies ) - 1 ) ];
    return $strategy();
}

// ─── Property 8: Email validation round-trip ────────────────────────────────────
// **Validates: Requirements 6.4, 6.5**
// Valid emails return success, invalid emails return error, no other outcome.

echo "=== Property 8: Email validation round-trip ===\n";
echo "    Validates: Requirements 6.4, 6.5\n\n";

// ── Part A: Known valid emails always return success ──

echo "  Part A: Known valid emails → success\n";

$known_valid_emails = array(
    'user@example.com',
    'test.user@domain.org',
    'admin@sub.domain.co.uk',
    'john.doe123@company.io',
    'a@b.co',
    'long.email.address@very-long-domain-name.example.com',
    'user_name@example.net',
    'user123@test456.dev',
);

foreach ( $known_valid_emails as $email ) {
    $result = invoke_subscribe_handler( $email );

    assert_true(
        $result['type'] === 'success',
        "Known valid email '$email': should return success, got '{$result['type']}'"
    );

    assert_true(
        $result['response']['success'] === true,
        "Known valid email '$email': response.success should be true"
    );

    assert_true(
        isset( $result['response']['data']['message'] ),
        "Known valid email '$email': response should have a message"
    );

    // Verify do_action was called with the email
    assert_true(
        count( $result['actions'] ) > 0,
        "Known valid email '$email': do_action should have been called"
    );

    assert_true(
        $result['actions'][0]['hook'] === 'oneops_blog_subscribe',
        "Known valid email '$email': do_action hook should be 'oneops_blog_subscribe'"
    );

    assert_true(
        $result['actions'][0]['args'][0] === $email,
        "Known valid email '$email': do_action should receive the email"
    );
}

// ── Part B: Known invalid emails always return error ──

echo "  Part B: Known invalid emails → error\n";

$known_invalid_emails = array(
    '',
    'not-an-email',
    '@missing-local.com',
    'missing-domain@',
    'user@no-tld',
    'user@@double-at.com',
    'user@-starts-with-hyphen.com',
    'user@ends-with-hyphen-.com',
    'user@domain.',
    '   ',
    'just-text',
);

foreach ( $known_invalid_emails as $email ) {
    $result = invoke_subscribe_handler( $email );

    assert_true(
        $result['type'] === 'error',
        "Known invalid email '$email': should return error, got '{$result['type']}'"
    );

    assert_true(
        $result['response']['success'] === false,
        "Known invalid email '$email': response.success should be false"
    );

    assert_true(
        isset( $result['response']['data']['message'] ),
        "Known invalid email '$email': response should have an error message"
    );

    // Verify do_action was NOT called (subscription should not process)
    assert_true(
        count( $result['actions'] ) === 0,
        "Known invalid email '$email': do_action should NOT have been called"
    );
}

// ── Part C: Randomized valid emails → always success ──

echo "  Part C: Randomized valid emails (100 iterations)\n";

for ( $i = 0; $i < 100; $i++ ) {
    $email  = generate_valid_email();
    $result = invoke_subscribe_handler( $email );

    assert_true(
        $result['type'] === 'success',
        "Random valid #$i ('$email'): should return success, got '{$result['type']}'"
    );

    assert_true(
        $result['response']['success'] === true,
        "Random valid #$i ('$email'): response.success should be true"
    );

    // Verify subscription action fires
    assert_true(
        count( $result['actions'] ) > 0,
        "Random valid #$i ('$email'): do_action should have been called"
    );
}

// ── Part D: Randomized invalid emails → always error ──

echo "  Part D: Randomized invalid emails (100 iterations)\n";

for ( $i = 0; $i < 100; $i++ ) {
    $email  = generate_invalid_email();
    $result = invoke_subscribe_handler( $email );

    assert_true(
        $result['type'] === 'error',
        "Random invalid #$i ('$email'): should return error, got '{$result['type']}'"
    );

    assert_true(
        $result['response']['success'] === false,
        "Random invalid #$i ('$email'): response.success should be false"
    );

    // Verify do_action was NOT called
    assert_true(
        count( $result['actions'] ) === 0,
        "Random invalid #$i ('$email'): do_action should NOT have been called"
    );
}

// ── Part E: Binary outcome property — response is ALWAYS either success or error, never null ──

echo "  Part E: Binary outcome property (50 mixed random inputs)\n";

for ( $i = 0; $i < 50; $i++ ) {
    // Randomly pick valid or invalid
    $email = rand( 0, 1 ) ? generate_valid_email() : generate_invalid_email();

    $result = invoke_subscribe_handler( $email );

    // The handler MUST always produce a response (never null)
    assert_true(
        $result['type'] !== null,
        "Mixed #$i ('$email'): handler must always send a JSON response"
    );

    // The response type must be exactly 'success' or 'error'
    assert_true(
        in_array( $result['type'], array( 'success', 'error' ), true ),
        "Mixed #$i ('$email'): response type must be 'success' or 'error', got '{$result['type']}'"
    );

    // If success → response.success === true; if error → response.success === false
    if ( $result['type'] === 'success' ) {
        assert_true(
            $result['response']['success'] === true,
            "Mixed #$i ('$email'): success response should have success=true"
        );
        // do_action should have been called
        assert_true(
            count( $result['actions'] ) > 0,
            "Mixed #$i ('$email'): success response should fire do_action"
        );
    } else {
        assert_true(
            $result['response']['success'] === false,
            "Mixed #$i ('$email'): error response should have success=false"
        );
        // do_action should NOT have been called
        assert_true(
            count( $result['actions'] ) === 0,
            "Mixed #$i ('$email'): error response should NOT fire do_action"
        );
    }
}

echo "\n  Property 8 tests complete.\n\n";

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
