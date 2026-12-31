<?php
/**
 * Property-based test for CSS scoping.
 *
 * Property 10: CSS scoping prevents bleed — every CSS rule selector in the
 * stylesheet is scoped to `.oneops-blog-app`.
 *
 * **Validates: Requirements 11.1**
 *
 * Standalone test file — run with: php test-css-scoping.php
 * No framework required.
 *
 * @package OneOps_Blog
 */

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

// ─── CSS Parser ─────────────────────────────────────────────────────────────────

/**
 * Parse CSS content and extract all rule selectors, skipping:
 * - @keyframes block contents (internal selectors like from, to, 0%, 100%)
 * - @media wrappers (but checking rules inside them)
 * - Comments
 *
 * Returns an array of selectors found in the CSS.
 */
function parse_css_selectors( $css ) {
    // Remove all CSS comments
    $css = preg_replace( '/\/\*.*?\*\//s', '', $css );

    $selectors       = array();
    $length          = strlen( $css );
    $i               = 0;
    $in_keyframes    = 0; // nesting depth inside @keyframes

    while ( $i < $length ) {
        // Skip whitespace
        if ( ctype_space( $css[ $i ] ) ) {
            $i++;
            continue;
        }

        // Detect @ rules
        if ( $css[ $i ] === '@' ) {
            // Read the at-rule identifier
            $at_start = $i;
            $i++;
            $at_name = '';
            while ( $i < $length && ! ctype_space( $css[ $i ] ) && $css[ $i ] !== '{' && $css[ $i ] !== '(' ) {
                $at_name .= $css[ $i ];
                $i++;
            }

            if ( strtolower( $at_name ) === 'keyframes' ) {
                // Skip to the opening brace of @keyframes
                while ( $i < $length && $css[ $i ] !== '{' ) {
                    $i++;
                }
                if ( $i < $length ) {
                    $i++; // skip '{'
                    $in_keyframes++;
                    // Skip entire @keyframes block content (nested braces)
                    $brace_depth = 1;
                    while ( $i < $length && $brace_depth > 0 ) {
                        if ( $css[ $i ] === '{' ) {
                            $brace_depth++;
                        } elseif ( $css[ $i ] === '}' ) {
                            $brace_depth--;
                        }
                        $i++;
                    }
                    $in_keyframes--;
                }
                continue;
            }

            if ( strtolower( $at_name ) === 'media' ) {
                // Skip the media query condition to the opening brace
                while ( $i < $length && $css[ $i ] !== '{' ) {
                    $i++;
                }
                if ( $i < $length ) {
                    $i++; // skip '{', continue parsing rules inside
                }
                continue;
            }

            // Other @ rules (e.g., @import, @charset) — skip to semicolon or block
            while ( $i < $length && $css[ $i ] !== ';' && $css[ $i ] !== '{' ) {
                $i++;
            }
            if ( $i < $length ) {
                if ( $css[ $i ] === '{' ) {
                    // Skip block
                    $i++;
                    $brace_depth = 1;
                    while ( $i < $length && $brace_depth > 0 ) {
                        if ( $css[ $i ] === '{' ) {
                            $brace_depth++;
                        } elseif ( $css[ $i ] === '}' ) {
                            $brace_depth--;
                        }
                        $i++;
                    }
                } else {
                    $i++; // skip ';'
                }
            }
            continue;
        }

        // Closing brace (end of @media block)
        if ( $css[ $i ] === '}' ) {
            $i++;
            continue;
        }

        // Read selector(s) until opening brace
        $selector_start = $i;
        while ( $i < $length && $css[ $i ] !== '{' ) {
            $i++;
        }

        if ( $i >= $length ) {
            break;
        }

        $selector_text = trim( substr( $css, $selector_start, $i - $selector_start ) );

        // Skip the declaration block
        $i++; // skip '{'
        $brace_depth = 1;
        while ( $i < $length && $brace_depth > 0 ) {
            if ( $css[ $i ] === '{' ) {
                $brace_depth++;
            } elseif ( $css[ $i ] === '}' ) {
                $brace_depth--;
            }
            $i++;
        }

        // Store the selector if it's not empty
        if ( $selector_text !== '' ) {
            // A selector group may have multiple selectors separated by commas
            $individual_selectors = explode( ',', $selector_text );
            foreach ( $individual_selectors as $sel ) {
                $sel = trim( $sel );
                if ( $sel !== '' ) {
                    $selectors[] = $sel;
                }
            }
        }
    }

    return $selectors;
}

/**
 * Check if a selector is properly scoped to .oneops-blog-app.
 * A selector is scoped if it starts with `.oneops-blog-app`.
 */
function is_scoped( $selector ) {
    // The selector should start with .oneops-blog-app
    // It can be exactly `.oneops-blog-app` or `.oneops-blog-app ` followed by more
    // or `.oneops-blog-app.` (compound), `.oneops-blog-app:` (pseudo), etc.
    return strpos( $selector, '.oneops-blog-app' ) === 0;
}

// ─── Property 10: CSS scoping prevents bleed ────────────────────────────────────
// **Validates: Requirements 11.1**
// Every CSS rule selector in the stylesheet is scoped to `.oneops-blog-app`.

echo "=== Property 10: CSS scoping prevents bleed ===\n";
echo "    Validates: Requirements 11.1\n\n";

// Read the CSS file
$css_path = __DIR__ . '/../assets/css/oneops-blog.css';

assert_true(
    file_exists( $css_path ),
    "CSS file exists at expected path: $css_path"
);

$css_content = file_get_contents( $css_path );
assert_true(
    ! empty( $css_content ),
    'CSS file is not empty'
);

// Parse all selectors
$selectors = parse_css_selectors( $css_content );
assert_true(
    count( $selectors ) > 0,
    'CSS file contains at least one selector (found ' . count( $selectors ) . ')'
);

echo "  Found " . count( $selectors ) . " selectors to check.\n\n";

// Check each selector is scoped to .oneops-blog-app
$unscoped = array();
foreach ( $selectors as $selector ) {
    if ( ! is_scoped( $selector ) ) {
        $unscoped[] = $selector;
    }
}

// Report unscoped selectors
if ( ! empty( $unscoped ) ) {
    echo "  UNSCOPED SELECTORS FOUND:\n";
    foreach ( $unscoped as $sel ) {
        echo "    • $sel\n";
    }
    echo "\n";
}

assert_true(
    empty( $unscoped ),
    'All selectors should be scoped to .oneops-blog-app. Found ' . count( $unscoped ) . ' unscoped selector(s): ' . implode( ', ', array_slice( $unscoped, 0, 5 ) )
);

// Additional property checks

// Every selector that contains .oob- classes should also be scoped
$oob_selectors = array_filter( $selectors, function( $s ) {
    return strpos( $s, '.oob-' ) !== false;
} );

echo "  Found " . count( $oob_selectors ) . " selectors with .oob- classes.\n";

$unscoped_oob = array();
foreach ( $oob_selectors as $sel ) {
    if ( ! is_scoped( $sel ) ) {
        $unscoped_oob[] = $sel;
    }
}

assert_true(
    empty( $unscoped_oob ),
    'All .oob- selectors should be scoped to .oneops-blog-app. Found ' . count( $unscoped_oob ) . ' unscoped.'
);

// The root .oneops-blog-app selector itself should exist (design tokens + base styles)
$root_selectors = array_filter( $selectors, function( $s ) {
    return $s === '.oneops-blog-app';
} );

assert_true(
    count( $root_selectors ) > 0,
    'Root .oneops-blog-app selector should exist for design tokens and base styles'
);

// Verify no selectors use bare element names without scoping (e.g., bare "body", "div", "a")
$bare_elements = array( 'html', 'body', 'div', 'span', 'a', 'p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'img', 'input', 'button', 'form', 'article', 'section', 'header', 'footer', 'nav', 'main' );
$bare_found    = array();

foreach ( $selectors as $sel ) {
    $trimmed = trim( $sel );
    // Check if it's a bare element selector (no class/id prefix)
    foreach ( $bare_elements as $elem ) {
        if ( $trimmed === $elem || preg_match( '/^' . preg_quote( $elem, '/' ) . '[\s,:{>\[+~]/', $trimmed ) ) {
            $bare_found[] = $trimmed;
            break;
        }
    }
}

assert_true(
    empty( $bare_found ),
    'No bare element selectors without .oneops-blog-app scoping. Found: ' . implode( ', ', array_slice( $bare_found, 0, 5 ) )
);

// Verify pseudo-element/class selectors on .oneops-blog-app are still scoped
$pseudo_selectors = array_filter( $selectors, function( $s ) {
    return strpos( $s, '::' ) !== false || strpos( $s, ':' ) !== false;
} );

$unscoped_pseudo = array();
foreach ( $pseudo_selectors as $sel ) {
    if ( ! is_scoped( $sel ) ) {
        $unscoped_pseudo[] = $sel;
    }
}

assert_true(
    empty( $unscoped_pseudo ),
    'All pseudo-element/class selectors should be scoped. Found ' . count( $unscoped_pseudo ) . ' unscoped.'
);

echo "\n  Property 10 tests complete.\n\n";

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
