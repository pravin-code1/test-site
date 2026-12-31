# Implementation Plan: OneOps Blog Plugin

## Overview

Build the `oneops-blog` WordPress plugin from scratch, following the modular architecture defined in the design. The plugin renders a standalone branded blog page (warm dark palette, terracotta accents, hexagon motifs, Fraunces + Inter typography) that suppresses the active theme's header/footer. Implementation progresses from foundational files and utilities through rendering, AJAX/REST endpoints, frontend JS, CSS, and finally SEO and template integration.

## Tasks

- [x] 1. Set up plugin structure and core utilities
  - [x] 1.1 Create main plugin file with constants and hook registration
    - Create `oneops-blog/oneops-blog.php` with plugin header, constants (`ONEOPS_BLOG_VERSION`, `ONEOPS_BLOG_PATH`, `ONEOPS_BLOG_URL`, `ONEOPS_BLOG_PREFIX`), and require statements for all includes
    - Register activation/deactivation hooks for `flush_rewrite_rules()`
    - _Requirements: 2.5, 2.6, 15.1, 15.4_

  - [x] 1.2 Create helpers file with utility functions
    - Create `oneops-blog/includes/helpers.php`
    - Implement `oneops_blog_reading_time(WP_Post $post): int` — strip tags, count words, ceil(count/200), min 1
    - Implement `oneops_blog_get_initials(string $name): string` — return exactly 2 uppercase chars from display name
    - Implement `oneops_blog_format_post($post, bool $with_content = false): array` — return structured post data array with id, slug, title, excerpt, date, date_human, reading_time, author (with initials), image (or null), categories, link, and optionally content
    - Implement `oneops_blog_is_blog_page(): bool` — check if current page has `[oneops_blog]` shortcode
    - _Requirements: 12.1, 12.2, 12.3, 12.4, 12.5_

  - [x] 1.3 Write property tests for utility functions
    - **Property 5: Reading time is always positive** — for any post content (empty, short, long), result is int ≥ 1
    - **Property 12: Author initials format** — for any display name, initials are exactly 2 uppercase alphabetic characters
    - **Property 13: Image field null for missing thumbnails** — for any post without featured image, image field is null
    - **Validates: Requirements 12.2, 12.4, 12.3**

  - [x] 1.4 Write property test for post data formatting completeness
    - **Property 11: Post data formatting completeness** — for any WordPress post, the formatted array contains all required keys and sub-keys
    - **Validates: Requirements 12.1, 12.5**

- [x] 2. Implement template override system
  - [x] 2.1 Create Template Loader class
    - Create `oneops-blog/includes/class-oneops-blog-template.php`
    - Implement `Oneops_Blog_Template` class with `register_hooks()` and `maybe_override_template(string $template): string`
    - Hook to `template_include` filter at priority 99
    - Detect shortcode via `has_shortcode()` on global `$post->post_content`
    - Return `templates/blank-page.php` path if shortcode present and file exists; otherwise return original template
    - _Requirements: 1.1, 1.2, 1.3, 14.4_

  - [x] 2.2 Create blank page template
    - Create `oneops-blog/templates/blank-page.php`
    - Minimal HTML shell: doctype, `<html>` with `language_attributes()`, `<head>` with charset + viewport + `wp_head()`, `<body>` with `body_class('oneops-blog-page')`, the loop calling `the_content()`, and `wp_footer()`
    - No calls to `get_header()` or `get_footer()`
    - _Requirements: 1.4, 1.5_

  - [x] 2.3 Write property test for template override
    - **Property 1: Template override is bidirectional and safe** — pages with shortcode get blank template, pages without get original theme template unchanged
    - **Validates: Requirements 1.1, 1.2**

- [x] 3. Implement the Renderer (HTML generation)
  - [x] 3.1 Create Renderer class with shortcode handler
    - Create `oneops-blog/includes/class-oneops-blog-renderer.php`
    - Implement `Oneops_Blog_Renderer::shortcode(array $atts): string` — parse per_page (default 6, clamp 1-24), enqueue assets, assemble full page HTML
    - Shortcode output: `<div id="oneops-blog-root" class="oneops-blog-app" data-per-page="...">` containing preloader (visible) + main content (hidden)
    - Register shortcode via `add_shortcode('oneops_blog', ...)`
    - _Requirements: 2.1, 2.2, 2.3, 2.4_

  - [x] 3.2 Implement nav, hero, and featured post rendering
    - Implement `render_nav()` — header with hexagon logo, nav links (filterable), CTA buttons (filterable)
    - Implement `render_hero()` — eyebrow, h1 with Fraunces, subtitle, search input bar
    - Implement `render_featured()` — query most recent sticky post (or most recent if no sticky), render 2-column card with hexagon decorations, title, excerpt, author initials, name, date, reading time; return empty string if no posts
    - All output escaped with `esc_html()`, `esc_url()`, `esc_attr()`
    - _Requirements: 5.1, 5.2, 5.3, 5.4, 11.4, 13.1_

  - [x] 3.3 Implement grid, card, and load-more rendering
    - Implement `render_initial_grid(int $per_page): string` — WP_Query for latest posts, render grid
    - Implement `render_grid(array $posts): string` — iterate posts and produce grid HTML; empty-state if no posts
    - Implement `render_card(array $post): string` — `<article class="oob-card">` with hexagon SVG, title (h3, link), excerpt, author + date + reading time footer
    - Implement `render_load_more_btn(): string` — centered button with id `oob-load-more-btn`
    - Implement `render_section_divider(string $label): string` — "Latest posts" divider with line
    - _Requirements: 10.4, 11.4, 13.1_

  - [x] 3.4 Implement newsletter section and preloader rendering
    - Implement `render_newsletter(): string` — section with title, subtitle, email input (type="email", required, aria-label), subscribe button
    - Implement `render_preloader(): string` — skeleton cards with shimmer, count matching per_page
    - _Requirements: 6.1, 6.2, 9.1, 9.3_

  - [x] 3.5 Write property tests for renderer
    - **Property 2: Per-page clamping** — any integer per_page value is clamped to [1, 24]
    - **Property 6: Featured post selection determinism** — sticky post selected first, fallback to most recent, empty string if no posts
    - **Property 14: Preloader skeleton count matches per_page** — skeleton count equals clamped per_page
    - **Validates: Requirements 2.3, 5.1, 5.2, 5.3, 9.3, 13.4**

- [x] 4. Checkpoint - Ensure core rendering works
  - Ensure all tests pass, ask the user if questions arise.

- [x] 5. Implement AJAX handler
  - [x] 5.1 Create AJAX Handler class
    - Create `oneops-blog/includes/class-oneops-blog-ajax.php`
    - Implement `Oneops_Blog_Ajax` class with `register_hooks()` and `handle_filter(): void`
    - Register both `wp_ajax_oneops_blog_filter` and `wp_ajax_nopriv_oneops_blog_filter` hooks
    - Verify nonce via `check_ajax_referer('oneops_blog_nonce', 'nonce')`
    - Sanitize: per_page clamped 1-24, page min 1, search via `sanitize_text_field()`
    - Execute WP_Query, format posts, render grid HTML
    - Return `wp_send_json_success()` with `html`, `has_more`, `total_pages`, `page`
    - Set `has_more = page < total_pages`
    - Return empty-state markup when no posts found
    - _Requirements: 3.3, 3.4, 3.6, 4.6, 13.2, 13.3, 13.4, 14.2, 14.5_

  - [x] 5.2 Write property tests for AJAX handler
    - **Property 3: AJAX response structure and pagination consistency** — response always has correct shape and `has_more === (page < total_pages)`
    - **Property 4: Nonce rejection** — invalid nonce always results in rejection without query execution
    - **Validates: Requirements 3.3, 3.4, 4.6, 13.2, 14.2**

- [x] 6. Implement REST Controller
  - [x] 6.1 Create REST Controller class
    - Create `oneops-blog/includes/class-oneops-blog-rest.php`
    - Implement `Oneops_Blog_Rest` class with `register_routes()` and `get_post(WP_REST_Request $request): WP_REST_Response|WP_Error`
    - Register route `GET /oneops/v1/posts/(?P<slug>[a-zA-Z0-9-_]+)` with `permission_callback => '__return_true'`
    - Sanitize slug via `sanitize_title`
    - Return full post data (with content) for valid slug, or `WP_Error` 404 with code `oneops_post_not_found`
    - _Requirements: 7.1, 7.2, 7.3, 7.4, 13.5, 14.3_

  - [x] 6.2 Write property test for REST API slug handling
    - **Property 9: REST API slug handling** — slug is sanitized, valid slug returns data, invalid slug returns 404 with correct error code
    - **Validates: Requirements 7.2, 7.3, 7.4, 14.3**

- [x] 7. Implement SEO module
  - [x] 7.1 Create SEO class
    - Create `oneops-blog/includes/class-oneops-blog-seo.php`
    - Implement `Oneops_Blog_Seo` class with `register_hooks()`, `output_og_meta(): void`, `output_json_ld(): void`
    - Hook `output_og_meta` to `wp_head` at priority 5; `output_json_ld` to `wp_head` at priority 10
    - OG tags: og:type, og:title, og:description, og:url, twitter:card, twitter:title, twitter:description
    - JSON-LD: Blog schema with name, url, description, publisher (Organization)
    - Skip output if Yoast (`WPSEO_VERSION`) or RankMath (`RANK_MATH_VERSION`) is active
    - Skip output if not on a shortcode page
    - _Requirements: 8.1, 8.2, 8.3, 8.4_

  - [x] 7.2 Write property test for SEO conditional output
    - **Property 16: SEO conditional output** — non-shortcode pages produce no output; Yoast/RankMath active produces no output even on shortcode pages
    - **Validates: Requirements 8.3, 8.4**

- [x] 8. Checkpoint - Ensure server-side components work
  - Ensure all tests pass, ask the user if questions arise.

- [x] 9. Implement frontend JavaScript module
  - [x] 9.1 Create the JS IIFE module
    - Create `oneops-blog/assets/js/oneops-blog.js`
    - IIFE pattern with `'use strict'`, reading `window.OneOpsBlogConfig`
    - Internal state: `{ page: 1, search: '', loading: false, hasMore: true }`
    - Implement `init()` — cache DOM refs, bind events, call `revealContent()`
    - Implement `revealContent()` — hide preloader, show main content
    - Entry point: `DOMContentLoaded` listener (or immediate if already loaded)
    - _Requirements: 9.2, 15.3_

  - [x] 9.2 Implement search with debounce
    - Implement `onSearchInput()` — debounce 300ms, reset page to 1, call `fetchAndReplaceGrid()`
    - Implement `onSearchClear()` — clear input, reset search state, reload default grid
    - Implement `fetchAndReplaceGrid(opts)` — POST to AJAX, replace grid innerHTML on success, update `has_more` state, show/hide load-more button
    - Handle network errors: revert state, re-enable controls
    - _Requirements: 3.1, 3.2, 3.5, 3.7, 14.1_

  - [x] 9.3 Implement load-more pagination
    - Implement `onLoadMore()` — guard against loading/no more, increment page, POST to AJAX
    - Append new cards to existing grid (not replace)
    - Hide load-more button when `has_more` is false
    - Ignore clicks while request in progress
    - On failure: revert page counter, re-enable button
    - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_

  - [x] 9.4 Implement newsletter form submission and card animations
    - Newsletter: prevent default submit, POST to AJAX with email, show success/error message
    - Card animations: staggered fade-up effect on new cards
    - _Requirements: 6.3_

- [x] 10. Implement CSS stylesheet
  - [x] 10.1 Create the main CSS file with design tokens and base styles
    - Create `oneops-blog/assets/css/oneops-blog.css`
    - Define all CSS custom properties on `.oneops-blog-app` (palette, typography, radius, shadows, animation)
    - Scoped box-sizing reset within `.oneops-blog-app`
    - Base styles: font-family, color, background, line-height, min-height
    - _Requirements: 11.1, 11.2, 11.5_

  - [x] 10.2 Implement component styles (nav, hero, featured, grid, cards)
    - Nav: flex layout, logo, links, CTA buttons
    - Hero: eyebrow, h1 (Fraunces), subtitle, search bar styling
    - Featured: 2-column grid, hexagon decorations, content area
    - Grid: CSS Grid with responsive columns (3 → 2 → 1)
    - Cards: border-radius 12px, hexagon icon, hover transitions
    - _Requirements: 10.1, 10.2, 10.3, 10.4, 11.3, 11.4_

  - [x] 10.3 Implement newsletter, preloader, pagination, and responsive styles
    - Newsletter strip: background surface-dark, flex layout, form styling
    - Preloader: skeleton shimmer keyframe animation
    - Load-more button: centered, border style
    - Responsive breakpoints: ≥1024px (3 cols), 641-1023px (2 cols), ≤640px (1 col)
    - _Requirements: 10.1, 10.2, 10.3_

  - [x] 10.4 Write property test for CSS scoping
    - **Property 10: CSS scoping prevents bleed** — every CSS rule selector in the stylesheet is scoped to `.oneops-blog-app`
    - **Validates: Requirements 11.1**

- [x] 11. Implement asset enqueue logic
  - [x] 11.1 Create asset enqueue function and wire into shortcode
    - Implement `oneops_blog_enqueue_assets(int $per_page = 6): void` in main plugin file
    - Enqueue Google Fonts (Fraunces + Inter) with null version
    - Enqueue CSS with fonts as dependency
    - Enqueue JS with no dependencies, in footer (`true`)
    - `wp_localize_script()` to pass `OneOpsBlogConfig` object (ajaxUrl, restUrl, nonce, restNonce, perPage, siteName)
    - Assets enqueued only when shortcode processes (conditional loading)
    - _Requirements: 15.1, 15.2, 15.3, 15.4, 2.5, 2.6_

  - [x] 11.2 Write property test for conditional asset loading
    - **Property 15: Conditional asset loading** — pages without `[oneops_blog]` shortcode must not have plugin assets enqueued
    - **Validates: Requirements 15.1**

- [x] 12. Implement newsletter AJAX handler
  - [x] 12.1 Add newsletter subscription AJAX endpoint
    - Register `wp_ajax_oneops_blog_subscribe` and `wp_ajax_nopriv_oneops_blog_subscribe` actions
    - Verify nonce, validate email via `is_email()`, return success or error response
    - _Requirements: 6.4, 6.5, 13.2_

  - [x] 12.2 Write property test for email validation
    - **Property 8: Email validation round-trip** — valid emails return success, invalid emails return error, no other outcome
    - **Validates: Requirements 6.4, 6.5**

- [x] 13. Wire all components together in main plugin file
  - [x] 13.1 Register all hooks and include all class files
    - Require all include files in `oneops-blog.php`
    - Instantiate `Oneops_Blog_Template`, `Oneops_Blog_Ajax`, `Oneops_Blog_Rest`, `Oneops_Blog_Seo`
    - Call `register_hooks()` on each class instance
    - Register the shortcode via `add_shortcode('oneops_blog', [Oneops_Blog_Renderer::class, 'shortcode'])`
    - _Requirements: 2.5, 2.6_

- [x] 14. Create plugin support files
  - [x] 14.1 Create uninstall.php and readme.txt
    - `oneops-blog/uninstall.php` — check `WP_UNINSTALL_PLUGIN`, clean up any stored options
    - `oneops-blog/readme.txt` — standard WordPress plugin readme with description, installation, FAQ, changelog
    - _Requirements: (plugin best practices)_

- [x] 15. Final checkpoint - Full integration verification
  - Ensure all tests pass, ask the user if questions arise.

  - [x] 15.1 Write property test for HTML output escaping
    - **Property 7: HTML output escaping** — for post data with special HTML characters, all rendered output properly escapes them in the correct context
    - **Validates: Requirements 13.1**

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties from the design document
- Unit tests validate specific examples and edge cases
- The plugin uses PHP exclusively (WordPress plugin); all code is PHP except the frontend JS IIFE and CSS
- The existing `hireone-blog` plugin in the workspace serves as a reference but the new plugin (`oneops-blog`) is built from scratch with a different architecture

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1.1", "1.2"] },
    { "id": 1, "tasks": ["1.3", "1.4", "2.1", "2.2"] },
    { "id": 2, "tasks": ["2.3", "3.1"] },
    { "id": 3, "tasks": ["3.2", "3.3", "3.4"] },
    { "id": 4, "tasks": ["3.5", "5.1", "6.1", "7.1"] },
    { "id": 5, "tasks": ["5.2", "6.2", "7.2", "9.1", "10.1"] },
    { "id": 6, "tasks": ["9.2", "9.3", "9.4", "10.2", "10.3"] },
    { "id": 7, "tasks": ["10.4", "11.1", "12.1"] },
    { "id": 8, "tasks": ["11.2", "12.2", "13.1", "14.1"] },
    { "id": 9, "tasks": ["15.1"] }
  ]
}
```
