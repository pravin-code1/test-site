# Design Document: OneOps Blog Plugin

## Overview

A WordPress plugin (`oneops-blog`) that renders a standalone blog page matching the OneOps brand design — warm dark palette with terracotta accents, hexagon motifs, Fraunces + Inter typography. The plugin suppresses the theme's header/footer to deliver a fully self-contained page, and provides AJAX-powered search, "load more" pagination, a featured post section, newsletter subscription, REST API for post detail, and SEO meta output.

## Architecture

```mermaid
graph TD
    subgraph WordPress Core
        WP[WordPress Engine]
        AJAX[admin-ajax.php]
        REST[REST API]
        WPQ[WP_Query]
    end

    subgraph OneOps Blog Plugin
        MAIN[oneops-blog.php<br/>Plugin Entry]
        TPL[class-oneops-blog-template.php<br/>Template Override]
        REN[class-oneops-blog-renderer.php<br/>HTML Rendering]
        AJX[class-oneops-blog-ajax.php<br/>AJAX Handler]
        RESTC[class-oneops-blog-rest.php<br/>REST Controller]
        SEO[class-oneops-blog-seo.php<br/>SEO Meta]
        HELP[helpers.php<br/>Utilities]
    end

    subgraph Assets
        CSS[oneops-blog.css<br/>Scoped Styles]
        JS[oneops-blog.js<br/>IIFE Module]
    end

    subgraph Templates
        BLANK[blank-page.php<br/>No Header/Footer]
    end

    WP -->|template_include| TPL
    TPL -->|loads| BLANK
    BLANK -->|executes shortcode| REN
    REN -->|uses| HELP
    MAIN -->|registers| TPL
    MAIN -->|registers| AJX
    MAIN -->|registers| RESTC
    MAIN -->|registers| SEO
    MAIN -->|enqueues| CSS
    MAIN -->|enqueues| JS
    JS -->|POST| AJAX
    AJAX -->|routes to| AJX
    AJX -->|queries| WPQ
    JS -->|GET| REST
    REST -->|routes to| RESTC
    RESTC -->|queries| WPQ
    SEO -->|outputs to| WP
```

The plugin follows a modular architecture where the main file registers all hooks and delegates work to specialized classes. The template system overrides WordPress's default template loading to provide a blank shell. The frontend JS module communicates with the server exclusively through WordPress AJAX and REST API endpoints.

## Components and Interfaces

### Component 1: Template Loader (`class-oneops-blog-template.php`)

**Purpose**: Intercepts WordPress template loading to serve a blank HTML shell (no theme header/footer) when the page contains the `[oneops_blog]` shortcode.

**Interface**:
```php
class Oneops_Blog_Template {
    public function register_hooks(): void;
    public function maybe_override_template(string $template): string;
}
```

**Responsibilities**:
- Detect pages containing the `[oneops_blog]` shortcode
- Override the theme template with `templates/blank-page.php`
- Ensure no theme CSS/JS conflicts by suppressing header/footer

### Component 2: Renderer (`class-oneops-blog-renderer.php`)

**Purpose**: Generates all HTML markup for the blog page sections — nav, hero, featured post, grid, cards, newsletter, and preloader.

**Interface**:
```php
class Oneops_Blog_Renderer {
    public static function shortcode(array $atts): string;
    public static function render_nav(): string;
    public static function render_hero(): string;
    public static function render_featured(): string;
    public static function render_initial_grid(int $per_page): string;
    public static function render_grid(array $posts): string;
    public static function render_card(array $post): string;
    public static function render_newsletter(): string;
    public static function render_preloader(): string;
    public static function render_load_more_btn(): string;
    public static function render_section_divider(string $label): string;
}
```

**Responsibilities**:
- Render all page sections as escaped HTML strings
- Assemble the shortcode output (preloader + hidden main content)
- Enqueue assets and localize script configuration

### Component 3: AJAX Handler (`class-oneops-blog-ajax.php`)

**Purpose**: Handles search and load-more POST requests, returning paginated post grid HTML as JSON.

**Interface**:
```php
class Oneops_Blog_Ajax {
    public function register_hooks(): void;
    public function handle_filter(): void;
}
```

**Responsibilities**:
- Verify nonce for security
- Sanitize and validate input parameters (per_page, page, search)
- Execute WP_Query with appropriate arguments
- Return JSON response with rendered HTML, pagination state, and total pages

### Component 4: REST Controller (`class-oneops-blog-rest.php`)

**Purpose**: Provides a public REST API endpoint for retrieving single post detail by slug.

**Interface**:
```php
class Oneops_Blog_Rest {
    public function register_routes(): void;
    public function get_post(WP_REST_Request $request): WP_REST_Response|WP_Error;
}
```

**Responsibilities**:
- Register route `GET /oneops/v1/posts/{slug}`
- Sanitize slug parameter
- Return full post data (including rendered content) or 404 error

### Component 5: SEO (`class-oneops-blog-seo.php`)

**Purpose**: Outputs Open Graph meta tags and JSON-LD structured data for the blog page.

**Interface**:
```php
class Oneops_Blog_Seo {
    public function register_hooks(): void;
    public function output_og_meta(): void;
    public function output_json_ld(): void;
}
```

**Responsibilities**:
- Output OG meta tags (og:type, og:title, og:description, og:url, twitter:card)
- Output JSON-LD Blog schema
- Skip output if Yoast or RankMath is active (avoid duplicates)

### Component 6: Frontend JS Module (`oneops-blog.js`)

**Purpose**: Client-side IIFE that manages preloader reveal, search with debounce, load-more pagination, and card animations.

**Interface**:
```javascript
// Internal state
var state = { page: int, search: string, loading: boolean, hasMore: boolean }

// Key functions
function init(): void
function revealContent(): void
function onSearchInput(): void
function onSearchClear(): void
function onLoadMore(): void
function fetchAndReplaceGrid(opts: {search, page}): void
function appendToGrid(html: string): void
function animateCards(): void
```

**Responsibilities**:
- Reveal main content and hide preloader on DOMContentLoaded
- Debounce search input (300ms) and replace grid content
- Handle load-more button clicks and append new cards
- Animate new cards with staggered fade-up effect

## Data Models

### Model 1: Formatted Post

```php
$post_data = [
    'id'           => int,       // WordPress post ID
    'slug'         => string,    // URL-safe identifier
    'title'        => string,    // Sanitized post title
    'excerpt'      => string,    // Trimmed excerpt (max ~160 chars)
    'date'         => string,    // ISO 8601 format
    'date_human'   => string,    // Localized display date (e.g., "Jun 15, 2025")
    'reading_time' => int,       // Minutes (≥1), ceil(word_count / 200)
    'author'       => array,     // Author sub-model (see below)
    'image'        => array|null,// Featured image sub-model or null
    'categories'   => array,     // Array of category sub-models
    'link'         => string,    // Full permalink URL
    'content'      => string,    // Rendered HTML (only when $with_content = true)
];
```

**Validation Rules**:
- `id` must be a positive integer
- `slug` must be non-empty, URL-safe string
- `title` must be non-empty after sanitization
- `reading_time` is always ≥ 1
- `link` must be a valid URL

### Model 2: Author

```php
$author = [
    'id'       => int,    // WordPress user ID
    'name'     => string, // Display name
    'avatar'   => string, // Gravatar URL
    'initials' => string, // 2-character fallback (e.g., "JD")
];
```

**Validation Rules**:
- `id` must be a positive integer
- `name` must be non-empty
- `initials` is exactly 2 uppercase characters
- `avatar` must be a valid URL or empty string

### Model 3: Featured Image

```php
$image = [
    'url'    => string, // Full-size image URL
    'width'  => int,    // Pixel width
    'height' => int,    // Pixel height
    'alt'    => string, // Alt text (may be empty)
];
```

**Validation Rules**:
- `url` must be a valid URL
- `width` and `height` must be positive integers
- `alt` is a sanitized string (may be empty)

### Model 4: Category

```php
$category = [
    'id'   => int,    // WordPress term ID
    'name' => string, // Category display name
    'slug' => string, // URL-safe identifier
];
```

**Validation Rules**:
- `id` must be a positive integer
- `name` must be non-empty
- `slug` must be non-empty, URL-safe string

### Model 5: AJAX Response

```php
$response = [
    'success' => true,
    'data'    => [
        'html'        => string, // Rendered grid cards HTML
        'has_more'    => bool,   // Whether more pages exist
        'total_pages' => int,    // Total number of pages (≥0)
        'page'        => int,    // Current page number (≥1)
    ],
];
```

**Validation Rules**:
- `html` is a valid HTML string (may be empty-state markup)
- `total_pages` is a non-negative integer
- `page` is a positive integer ≤ `total_pages` (or 1 when total_pages is 0)
- `has_more` is true if and only if `page < total_pages`

### Model 6: JS Config Object (OneOpsBlogConfig)

```javascript
var OneOpsBlogConfig = {
    ajaxUrl:  string, // admin-ajax.php URL
    restUrl:  string, // REST API base URL (oneops/v1/)
    nonce:    string, // AJAX security nonce
    restNonce: string,// REST API nonce
    perPage:  int,    // Posts per page (1-24)
    siteName: string, // Blog name
};
```

**Validation Rules**:
- `ajaxUrl` and `restUrl` must be valid URLs
- `nonce` and `restNonce` must be non-empty strings
- `perPage` must be an integer between 1 and 24

## Main Algorithm/Workflow

```mermaid
sequenceDiagram
    participant Browser
    participant WP as WordPress
    participant Plugin as oneops-blog.php
    participant AJAX as admin-ajax.php
    participant REST as REST API

    Browser->>WP: Request page with [oneops_blog] shortcode
    WP->>Plugin: Fires template_redirect (detect shortcode page)
    Plugin->>Plugin: Load custom blank template (no header/footer)
    Plugin->>Plugin: Render shortcode: preloader + hero + featured + grid + newsletter
    Plugin-->>Browser: Full HTML (skeleton visible, main hidden)
    Browser->>Browser: JS init → reveal content, hide skeleton

    Browser->>AJAX: POST search/loadmore (action=oneops_blog_filter)
    AJAX->>Plugin: oneops_blog_ajax_filter()
    Plugin->>WP: WP_Query with search/page params
    Plugin-->>Browser: JSON {html, pagination, total_pages}

    Browser->>REST: GET /oneops/v1/posts/{slug}
    REST->>Plugin: oneops_blog_get_post()
    Plugin-->>Browser: JSON post object with full content
```

## File Organization

```
oneops-blog/
├── oneops-blog.php              # Main plugin file: constants, hooks, shortcode registration
├── includes/
│   ├── class-oneops-blog-template.php   # Custom page template loader (suppresses header/footer)
│   ├── class-oneops-blog-renderer.php   # HTML rendering: hero, featured, grid, cards, newsletter
│   ├── class-oneops-blog-ajax.php       # AJAX handler for search + load-more
│   ├── class-oneops-blog-rest.php       # REST API endpoint for single post detail
│   ├── class-oneops-blog-seo.php        # OG meta + JSON-LD output
│   └── helpers.php                      # Reading time, category color, post formatter
├── assets/
│   ├── css/
│   │   └── oneops-blog.css             # All styles, scoped to .oneops-blog-app
│   └── js/
│       └── oneops-blog.js              # IIFE: search, load-more, preloader, animations
├── templates/
│   └── blank-page.php                  # Minimal HTML shell (wp_head + shortcode + wp_footer, no get_header/get_footer)
├── uninstall.php
└── readme.txt
```

## Core Interfaces/Types

```php
// Constants (oneops-blog.php)
define('ONEOPS_BLOG_VERSION', '1.0.0');
define('ONEOPS_BLOG_PATH', plugin_dir_path(__FILE__));
define('ONEOPS_BLOG_URL', plugin_dir_url(__FILE__));
define('ONEOPS_BLOG_PREFIX', 'oob');  // CSS/JS prefix

// Post data array shape returned by helpers.php
$post_data = [
    'id'           => int,
    'slug'         => string,
    'title'        => string,
    'excerpt'      => string,
    'date'         => string,    // ISO 8601
    'date_human'   => string,    // Formatted display date
    'reading_time' => int,       // minutes
    'author'       => [
        'id'     => int,
        'name'   => string,
        'avatar' => string,      // URL
        'initials' => string,    // 2-char fallback
    ],
    'image'        => [
        'url'    => string,
        'width'  => int,
        'height' => int,
        'alt'    => string,
    ] | null,
    'categories'   => [
        ['id' => int, 'name' => string, 'slug' => string]
    ],
    'link'         => string,
    'content'      => string,    // Only when $with_content = true
];
```

## Key Functions with Formal Specifications

### Function 1: oneops_blog_shortcode($atts): string

```php
function oneops_blog_shortcode($atts): string
```

**Preconditions:**
- WordPress shortcode API invokes this with `[oneops_blog]` or `[oneops_blog per_page="6"]`
- `$atts` is array or empty string (WordPress behavior)

**Postconditions:**
- Returns complete HTML string wrapped in `<div id="oneops-blog-root" class="oneops-blog-app">`
- Contains skeleton preloader (visible) + main content (hidden via `style="display:none"`)
- Assets (CSS/JS) are enqueued via `wp_enqueue_*`
- `wp_localize_script` passes config object `OneOpsBlogConfig` to JS

**Side Effects:**
- Calls `oneops_blog_enqueue_assets()` (enqueues styles/scripts)

---

### Function 2: Oneops_Blog_Template::maybe_override_template($template): string

```php
public function maybe_override_template(string $template): string
```

**Preconditions:**
- Hooked to `template_include` filter (priority 99)
- Global `$post` is set and is a `WP_Post` instance

**Postconditions:**
- If current page contains `[oneops_blog]` shortcode → returns path to `templates/blank-page.php`
- Otherwise → returns original `$template` unchanged

**Loop Invariants:** N/A (single conditional check)

---

### Function 3: oneops_blog_ajax_filter(): void

```php
function oneops_blog_ajax_filter(): void
```

**Preconditions:**
- Request method is POST
- `$_POST['nonce']` passes `check_ajax_referer('oneops_blog_nonce', 'nonce')`
- `$_POST` contains: `per_page` (1-24), `page` (≥1), `search` (string)

**Postconditions:**
- Sends JSON response via `wp_send_json_success()`
- Response contains: `html` (grid cards HTML), `pagination` (load-more button HTML), `total_pages`, `page`
- If search yields no results: `html` contains empty-state markup
- Terminates execution via `wp_die()` (WordPress AJAX pattern)

---

### Function 4: oneops_blog_render_featured(): string

```php
function oneops_blog_render_featured(): string
```

**Preconditions:**
- At least one published post exists with `post_status = 'publish'`
- Called only on initial page render (not AJAX)

**Postconditions:**
- Returns HTML for featured post card (2-column grid layout with image placeholder + content)
- Uses the most recent sticky post, or most recent post if no sticky
- Returns empty string if no posts exist

---

### Function 5: oneops_blog_render_card(array $post): string

```php
function oneops_blog_render_card(array $post): string
```

**Preconditions:**
- `$post` is a formatted post array (from `oneops_blog_format_post()`)
- `$post['title']`, `$post['link']`, `$post['date_human']`, `$post['reading_time']` are set

**Postconditions:**
- Returns HTML `<article>` with class `oob-card`
- Contains: hexagon SVG icon, title (h3, Fraunces), excerpt, author initials + name + date + reading time
- All output is escaped via `esc_html()` / `esc_url()` / `esc_attr()`
- No side effects

---

### Function 6: oneops_blog_render_newsletter(): string

```php
function oneops_blog_render_newsletter(): string
```

**Preconditions:** None (static markup generation)

**Postconditions:**
- Returns newsletter subscription strip HTML
- Email input with `type="email"`, required attribute, `aria-label`
- Subscribe button
- Form submits via JS (no page reload) or can degrade to `admin-post.php` action

---

### Function 7: oneops_blog_reading_time(WP_Post $post): int

```php
function oneops_blog_reading_time(WP_Post $post): int
```

**Preconditions:**
- `$post` is a valid WP_Post with `post_content`

**Postconditions:**
- Returns integer ≥ 1 (minutes)
- Calculated as `ceil(word_count / 200)`
- HTML tags stripped before counting

---

### Function 8: oneops_blog_get_post(WP_REST_Request $request): WP_REST_Response|WP_Error

```php
function oneops_blog_get_post(WP_REST_Request $request): WP_REST_Response|WP_Error
```

**Preconditions:**
- Route: `GET /oneops/v1/posts/{slug}`
- `slug` param sanitized via `sanitize_title`

**Postconditions:**
- If post found: returns `WP_REST_Response` with full post data (including rendered content)
- If not found: returns `WP_Error` with status 404, code `oneops_post_not_found`

## Algorithmic Pseudocode

### Template Override Algorithm

```php
// Hooked to 'template_include' filter at priority 99
function maybe_override_template(string $template): string {
    global $post;

    // Only override if current page has our shortcode
    if (!($post instanceof WP_Post)) return $template;
    if (!has_shortcode($post->post_content, 'oneops_blog')) return $template;

    $blank = ONEOPS_BLOG_PATH . 'templates/blank-page.php';
    if (file_exists($blank)) return $blank;

    return $template;
}
```

### Blank Page Template (templates/blank-page.php)

```php
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('oneops-blog-page'); ?>>
    <?php
    // Render only the page content (shortcode executes here)
    while (have_posts()) : the_post();
        the_content();
    endwhile;
    ?>
    <?php wp_footer(); ?>
</body>
</html>
```

### Shortcode Render Algorithm

```php
function oneops_blog_shortcode($atts): string {
    $atts = shortcode_atts(['per_page' => 6], $atts, 'oneops_blog');
    $per_page = max(1, min(24, (int) $atts['per_page']));

    oneops_blog_enqueue_assets($per_page);

    // Build page sections
    $nav       = oneops_blog_render_nav();
    $hero      = oneops_blog_render_hero();
    $featured  = oneops_blog_render_featured();
    $divider   = oneops_blog_render_section_divider('Latest posts');
    $grid      = oneops_blog_render_initial_grid($per_page);
    $load_more = oneops_blog_render_load_more_btn();
    $newsletter = oneops_blog_render_newsletter();
    $preloader = oneops_blog_render_preloader();

    $main_content = $nav . $hero . $featured . $divider . $grid . $load_more . $newsletter;

    return '<div id="oneops-blog-root" class="oneops-blog-app" data-per-page="' . esc_attr($per_page) . '">'
        . $preloader
        . '<div id="oob-main-content" style="display:none">' . $main_content . '</div>'
        . '</div>';
}
```

### AJAX Filter Algorithm

```php
function oneops_blog_ajax_filter(): void {
    check_ajax_referer('oneops_blog_nonce', 'nonce');

    $per_page = max(1, min(24, (int) ($_POST['per_page'] ?? 6)));
    $page     = max(1, (int) ($_POST['page'] ?? 1));
    $search   = sanitize_text_field($_POST['search'] ?? '');

    $args = [
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => $per_page,
        'paged'               => $page,
        'ignore_sticky_posts' => true,
    ];

    if ($search !== '') {
        $args['s'] = $search;
    }

    $query       = new WP_Query($args);
    $total_pages = (int) $query->max_num_pages;
    $posts       = [];

    while ($query->have_posts()) {
        $query->the_post();
        $posts[] = oneops_blog_format_post(get_post(), false);
    }
    wp_reset_postdata();

    $html = oneops_blog_render_grid($posts);
    $has_more = $page < $total_pages;

    wp_send_json_success([
        'html'        => $html,
        'has_more'    => $has_more,
        'total_pages' => $total_pages,
        'page'        => $page,
    ]);
}
```

### Featured Post Selection Algorithm

```php
function oneops_blog_render_featured(): string {
    // Try sticky posts first
    $sticky_ids = get_option('sticky_posts', []);
    if (!empty($sticky_ids)) {
        $featured_post = get_posts([
            'post__in'    => array_slice($sticky_ids, 0, 1),
            'post_type'   => 'post',
            'post_status' => 'publish',
            'numberposts' => 1,
        ]);
    }

    // Fallback to most recent post
    if (empty($featured_post)) {
        $featured_post = get_posts([
            'post_type'   => 'post',
            'post_status' => 'publish',
            'numberposts' => 1,
            'orderby'     => 'date',
            'order'       => 'DESC',
        ]);
    }

    if (empty($featured_post)) return '';

    $post = oneops_blog_format_post($featured_post[0], false);
    // Render 2-column card: image left, content right
    // ... (HTML generation with hexagon decorative SVGs)
    return $html;
}
```

### Load More Algorithm (JavaScript)

```javascript
// Inside IIFE - handles "Load more posts" button click
function onLoadMore() {
    if (state.loading || !state.hasMore) return;
    state.loading = true;
    state.page++;

    showLoadMoreSpinner(true);

    var data = new FormData();
    data.append('action', 'oneops_blog_filter');
    data.append('nonce', cfg.nonce);
    data.append('per_page', cfg.perPage);
    data.append('page', state.page);
    data.append('search', state.search);

    fetch(cfg.ajaxUrl, { method: 'POST', body: data })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            state.loading = false;
            showLoadMoreSpinner(false);
            if (res && res.success) {
                // Append new cards to existing grid (not replace)
                appendToGrid(res.data.html);
                state.hasMore = res.data.has_more;
                if (!state.hasMore) hideLoadMoreBtn();
                animateNewCards();
            }
        })
        .catch(function() {
            state.loading = false;
            state.page--;  // Revert on failure
            showLoadMoreSpinner(false);
        });
}
```

### Search Debounce Algorithm (JavaScript)

```javascript
var searchTimer = null;

function onSearchInput() {
    var val = searchInput.value.trim();
    clearTimeout(searchTimer);
    updateClearBtn(val);

    searchTimer = setTimeout(function() {
        state.search = val;
        state.page = 1;
        state.hasMore = true;

        // Replace grid content (not append) for search
        fetchAndReplaceGrid({ search: val, page: 1 });
    }, 300);
}

function fetchAndReplaceGrid(opts) {
    if (state.loading) return;
    state.loading = true;
    showSearchSpinner(true);

    var data = new FormData();
    data.append('action', 'oneops_blog_filter');
    data.append('nonce', cfg.nonce);
    data.append('per_page', cfg.perPage);
    data.append('page', opts.page);
    data.append('search', opts.search);

    fetch(cfg.ajaxUrl, { method: 'POST', body: data })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            state.loading = false;
            showSearchSpinner(false);
            if (res && res.success) {
                replaceGrid(res.data.html);
                state.hasMore = res.data.has_more;
                state.hasMore ? showLoadMoreBtn() : hideLoadMoreBtn();
                animateCards();
            }
        })
        .catch(function() {
            state.loading = false;
            showSearchSpinner(false);
        });
}
```

## CSS Architecture

### Design Tokens (Custom Properties)

```css
.oneops-blog-app {
    /* ── Brand palette (from oneops_blog_page_design.html) ── */
    --oob-bg:              #160E0B;
    --oob-surface:         #221714;
    --oob-surface-dark:    #2B1E19;
    --oob-border:          rgba(245, 238, 230, 0.10);
    --oob-border-subtle:   rgba(245, 238, 230, 0.12);
    --oob-border-input:    rgba(245, 238, 230, 0.14);

    /* ── Text ── */
    --oob-text:            #F5EEE6;
    --oob-text-muted:      #B8A99C;
    --oob-text-dim:        #9A8C80;
    --oob-text-faint:      #8A7C70;
    --oob-text-subtle:     #7A6C60;

    /* ── Accent (terracotta) ── */
    --oob-accent:          #D2603F;
    --oob-accent-dark:     #C1432A;
    --oob-accent-glow:     rgba(210, 96, 63, 0.18);

    /* ── Typography ── */
    --oob-font-heading:    'Fraunces', serif;
    --oob-font-body:       'Inter', sans-serif;

    /* ── Radius ── */
    --oob-radius:          14px;
    --oob-radius-card:     12px;
    --oob-radius-sm:       8px;
    --oob-radius-btn:      7px;

    /* ── Shadows ── */
    --oob-shadow-card:     0 2px 8px rgba(0, 0, 0, 0.3);

    /* ── Animation ── */
    --oob-dur-fast:        150ms;
    --oob-dur-normal:      250ms;
    --oob-ease:            cubic-bezier(0.4, 0, 0.2, 1);
}
```

### Scoping Strategy

All styles scoped to `.oneops-blog-app` root class. Combined with the blank template (no theme header/footer), this prevents any theme CSS bleed-through.

```css
/* Box-sizing reset scoped to plugin */
.oneops-blog-app *,
.oneops-blog-app *::before,
.oneops-blog-app *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

.oneops-blog-app {
    font-family: var(--oob-font-body);
    color: var(--oob-text);
    background: var(--oob-bg);
    line-height: 1.55;
    min-height: 100vh;
}
```

### Responsive Breakpoints

| Breakpoint | Grid Columns | Container Padding |
|------------|-------------|-------------------|
| Desktop ≥1024px | 3 columns | 40px |
| Tablet 641-1023px | 2 columns | 24px |
| Mobile ≤640px | 1 column | 16px |

### Key CSS Classes

| Class | Element | Notes |
|-------|---------|-------|
| `.oob-nav` | Top nav bar | Flex, logo left, links center, CTA right |
| `.oob-hero` | Hero section | Eyebrow, h1 (Fraunces), subtitle, search |
| `.oob-featured` | Featured post card | 2-col grid, hexagon decorations |
| `.oob-divider` | "Latest posts" section label | Flex with line separator |
| `.oob-grid` | Post card grid | CSS Grid, responsive columns |
| `.oob-card` | Individual post card | Border-radius 12px, hexagon icon |
| `.oob-load-more` | Load more button | Centered, border style |
| `.oob-newsletter` | Newsletter strip | Background surface-dark, 2-col flex |
| `.oob-preloader` | Skeleton preloader | Shimmer animation |
| `.oob-hexagon` | Decorative hexagon SVG | Positioned absolutely |

## JavaScript Module Pattern

```javascript
/* global OneOpsBlogConfig */
(function() {
    'use strict';

    // ── Configuration from wp_localize_script ──
    var cfg = window.OneOpsBlogConfig || {};
    // cfg.ajaxUrl  - admin-ajax.php URL
    // cfg.nonce    - AJAX nonce
    // cfg.restUrl  - REST API base URL (oneops/v1/)
    // cfg.perPage  - posts per page (default 6)
    // cfg.siteName - blog name

    // ── State ──
    var state = {
        page: 1,
        search: '',
        loading: false,
        hasMore: true
    };

    // ── DOM References ──
    var root, grid, searchInput, searchIcon, searchClear,
        preloader, mainContent, loadMoreBtn;

    // ── Public Methods ──
    // init()            - Cache DOM refs, bind events, reveal content
    // revealContent()   - Hide preloader, show main content
    // onSearchInput()   - Debounced search handler (300ms)
    // onSearchClear()   - Reset search state
    // onLoadMore()      - Fetch next page, append to grid
    // fetchAndReplace() - Full grid replacement (search)
    // appendToGrid()    - Append new cards (load more)
    // animateCards()    - Apply fade-up animation with staggered delay
    // scrollToGrid()    - Smooth scroll to grid section

    function init() {
        root        = document.getElementById('oneops-blog-root');
        grid        = document.getElementById('oob-grid');
        searchInput = document.getElementById('oob-search-input');
        searchIcon  = document.getElementById('oob-search-icon');
        searchClear = document.getElementById('oob-search-clear');
        preloader   = document.getElementById('oob-preloader');
        mainContent = document.getElementById('oob-main-content');
        loadMoreBtn = document.getElementById('oob-load-more-btn');

        if (!root) return;

        revealContent();

        if (searchInput) searchInput.addEventListener('input', onSearchInput);
        if (searchClear) searchClear.addEventListener('click', onSearchClear);
        if (loadMoreBtn) loadMoreBtn.addEventListener('click', onLoadMore);
    }

    // ── Entry Point ──
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
```

## Hook Registration Map

| Hook | Type | Callback | Priority | Purpose |
|------|------|----------|----------|---------|
| `init` | action | Register shortcode | 10 | `add_shortcode('oneops_blog', ...)` |
| `template_include` | filter | `maybe_override_template` | 99 | Load blank template for shortcode pages |
| `wp_ajax_oneops_blog_filter` | action | `oneops_blog_ajax_filter` | 10 | Logged-in AJAX |
| `wp_ajax_nopriv_oneops_blog_filter` | action | `oneops_blog_ajax_filter` | 10 | Logged-out AJAX |
| `rest_api_init` | action | `oneops_blog_register_routes` | 10 | Register `/oneops/v1/posts/{slug}` |
| `wp_head` | action | `oneops_blog_output_seo_meta` | 5 | OG meta tags |
| `wp_head` | action | `oneops_blog_output_json_ld` | 10 | JSON-LD Blog schema |
| `wp_enqueue_scripts` | action | (conditional) | 10 | Only enqueue on shortcode page |

## Data Flow Diagram

```mermaid
graph TD
    A[Page Request] --> B{Has shortcode?}
    B -->|Yes| C[Load blank-page.php template]
    B -->|No| D[Normal theme template]
    C --> E[Execute shortcode]
    E --> F[Enqueue CSS + JS + Google Fonts]
    E --> G[Query featured post]
    E --> H[Query latest posts page 1]
    G --> I[Render featured card HTML]
    H --> J[Render grid cards HTML]
    F --> K[wp_localize_script: config object]
    I --> L[Assemble full page HTML]
    J --> L
    L --> M[Return to browser]
    M --> N[JS reveals content, hides preloader]

    N --> O{User action?}
    O -->|Search input| P[Debounce 300ms → AJAX POST]
    O -->|Load more click| Q[AJAX POST page+1]
    P --> R[Server: WP_Query + render grid HTML]
    Q --> R
    R --> S[JSON response: html + has_more]
    S -->|Search| T[Replace grid innerHTML]
    S -->|Load more| U[Append to grid innerHTML]
    T --> V[Animate cards fade-up]
    U --> V
```

## HTML Rendering: Key Components

### Nav Header

```php
function oneops_blog_render_nav(): string {
    return '<header class="oob-nav">'
        . '<div class="oob-nav__inner">'
            // Logo: hexagon SVG + "ONEOPS" text
            . '<a href="' . esc_url(home_url('/')) . '" class="oob-nav__logo">'
                . '<svg class="oob-hexagon" width="20" height="20" viewBox="0 0 24 24">'
                    . '<polygon points="12,2 21,7 21,17 12,22 3,17 3,7" fill="none" stroke="currentColor" stroke-width="1.6"/>'
                . '</svg>'
                . '<span>ONE<span class="oob-accent">OPS</span></span>'
            . '</a>'
            // Navigation links (optional, can be filtered)
            . '<nav class="oob-nav__links">' . apply_filters('oneops_blog_nav_links', '') . '</nav>'
            // CTA buttons
            . '<div class="oob-nav__cta">'
                . apply_filters('oneops_blog_nav_cta', '')
            . '</div>'
        . '</div>'
    . '</header>';
}
```

### Post Card (with hexagon motif)

```php
function oneops_blog_render_card(array $p): string {
    $author_initials = oneops_blog_get_initials($p['author']['name']);

    return '<article class="oob-card">'
        // Hexagon decorative icon
        . '<svg class="oob-card__hex" width="14" height="14" viewBox="0 0 24 24">'
            . '<polygon points="12,2 21,7 21,17 12,22 3,17 3,7" fill="none" stroke="var(--oob-accent)" stroke-width="1.4"/>'
        . '</svg>'
        // Title
        . '<h3 class="oob-card__title">'
            . '<a href="' . esc_url($p['link']) . '">' . esc_html($p['title']) . '</a>'
        . '</h3>'
        // Excerpt
        . '<p class="oob-card__excerpt">' . esc_html($p['excerpt']) . '</p>'
        // Footer: author + date + reading time
        . '<div class="oob-card__footer">'
            . '<span class="oob-card__author">' . esc_html($p['author']['name']) . '</span>'
            . '<span class="oob-card__sep">&middot;</span>'
            . '<span class="oob-card__date">' . esc_html($p['date_human']) . '</span>'
            . '<span class="oob-card__sep">&middot;</span>'
            . '<span class="oob-card__time">' . (int) $p['reading_time'] . ' min</span>'
        . '</div>'
    . '</article>';
}
```

### Newsletter Section

```php
function oneops_blog_render_newsletter(): string {
    return '<section class="oob-newsletter">'
        . '<div class="oob-newsletter__text">'
            . '<h2 class="oob-newsletter__title">Get new posts in your inbox</h2>'
            . '<p class="oob-newsletter__sub">One email a month. No pitch, just what we\'re learning.</p>'
        . '</div>'
        . '<form class="oob-newsletter__form" id="oob-newsletter-form">'
            . '<input type="email" name="email" placeholder="you@company.com" '
                . 'aria-label="Email address" required>'
            . '<button type="submit" class="oob-btn oob-btn--accent">Subscribe</button>'
        . '</form>'
    . '</section>';
}
```

## SEO Implementation

### OG Meta Output

```php
function oneops_blog_output_seo_meta(): void {
    if (!oneops_blog_is_blog_page()) return;
    // Skip if Yoast or RankMath active
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION')) return;

    $title       = get_the_title() . ' — ' . get_bloginfo('name');
    $description = get_bloginfo('description');
    $url         = get_permalink();

    printf('<meta property="og:type" content="website">' . "\n");
    printf('<meta property="og:title" content="%s">' . "\n", esc_attr($title));
    printf('<meta property="og:description" content="%s">' . "\n", esc_attr($description));
    printf('<meta property="og:url" content="%s">' . "\n", esc_url($url));
    printf('<meta name="twitter:card" content="summary_large_image">' . "\n");
    printf('<meta name="twitter:title" content="%s">' . "\n", esc_attr($title));
    printf('<meta name="twitter:description" content="%s">' . "\n", esc_attr($description));
}
```

### JSON-LD Blog Schema

```php
function oneops_blog_output_json_ld(): void {
    if (!oneops_blog_is_blog_page()) return;

    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Blog',
        'name'        => get_bloginfo('name') . ' Blog',
        'url'         => get_permalink(),
        'description' => get_bloginfo('description'),
        'publisher'   => [
            '@type' => 'Organization',
            'name'  => get_bloginfo('name'),
            'url'   => home_url(),
        ],
    ];

    echo '<script type="application/ld+json">'
        . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        . '</script>' . "\n";
}
```

## Asset Enqueue Strategy

```php
function oneops_blog_enqueue_assets(int $per_page = 6): void {
    // Google Fonts: Fraunces (headings) + Inter (body)
    wp_enqueue_style(
        'oneops-blog-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'oneops-blog',
        ONEOPS_BLOG_URL . 'assets/css/oneops-blog.css',
        ['oneops-blog-fonts'],
        ONEOPS_BLOG_VERSION
    );

    wp_enqueue_script(
        'oneops-blog',
        ONEOPS_BLOG_URL . 'assets/js/oneops-blog.js',
        [],  // No dependencies (vanilla JS)
        ONEOPS_BLOG_VERSION,
        true  // Load in footer
    );

    wp_localize_script('oneops-blog', 'OneOpsBlogConfig', [
        'ajaxUrl'  => admin_url('admin-ajax.php'),
        'restUrl'  => esc_url_raw(rest_url('oneops/v1/')),
        'nonce'    => wp_create_nonce('oneops_blog_nonce'),
        'restNonce'=> wp_create_nonce('wp_rest'),
        'perPage'  => $per_page,
        'siteName' => get_bloginfo('name'),
    ]);
}
```

## Example Usage

```php
// Usage in any WordPress page/post editor:
[oneops_blog]

// With custom posts-per-page:
[oneops_blog per_page="9"]

// Plugin auto-detects shortcode → loads blank template → renders full blog page
// No additional configuration needed.
```

```php
// REST API usage (for single post detail, e.g., from a modal or SPA):
// GET /wp-json/oneops/v1/posts/the-14000-invoice-nobody-could-explain
// Response: { id, slug, title, excerpt, content, date, author, image, categories, ... }
```

```javascript
// JavaScript: Newsletter form submission (client-side)
var form = document.getElementById('oob-newsletter-form');
form.addEventListener('submit', function(e) {
    e.preventDefault();
    var email = form.querySelector('input[type="email"]').value;

    var data = new FormData();
    data.append('action', 'oneops_blog_subscribe');
    data.append('nonce', cfg.nonce);
    data.append('email', email);

    fetch(cfg.ajaxUrl, { method: 'POST', body: data })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) showNewsletterSuccess();
            else showNewsletterError(res.data.message);
        });
});
```

## Error Handling

### Error Scenario 1: Invalid AJAX Nonce

**Condition**: AJAX request sent with expired or invalid nonce (e.g., user session timed out)
**Response**: WordPress `check_ajax_referer()` sends HTTP 403 response and terminates
**Recovery**: JS catch handler reverts page state (decrements page counter); user can retry

### Error Scenario 2: No Posts Found (Empty State)

**Condition**: WP_Query returns zero results for search term or initial load
**Response**: Server returns `success: true` with `html` containing empty-state markup ("No posts found")
**Recovery**: User can clear search input to return to default grid view

### Error Scenario 3: Network Failure During AJAX

**Condition**: Fetch request fails due to network timeout or connectivity loss
**Response**: JS `.catch()` handler fires — reverts `state.page`, hides spinner
**Recovery**: Load-more button remains visible; user can click again when connectivity restored

### Error Scenario 4: REST API Post Not Found

**Condition**: `GET /oneops/v1/posts/{slug}` with non-existent or unpublished slug
**Response**: Returns `WP_Error` with HTTP 404 status and code `oneops_post_not_found`
**Recovery**: Client displays appropriate not-found message

### Error Scenario 5: Blank Template File Missing

**Condition**: `templates/blank-page.php` deleted or renamed
**Response**: `maybe_override_template()` checks `file_exists()` — returns original theme template
**Recovery**: Blog page falls back to theme template (shortcode still renders inside theme chrome)

### Error Scenario 6: Newsletter Submission with Invalid Email

**Condition**: User submits newsletter form with malformed email address
**Response**: Client-side: HTML5 `required` + `type="email"` validation prevents submission; Server-side: `is_email()` returns false, sends `wp_send_json_error()` with message
**Recovery**: Form displays inline error; user corrects email and resubmits

## Testing Strategy

### Unit Testing Approach

- Test `oneops_blog_reading_time()` with various content lengths (empty, short, long posts)
- Test `oneops_blog_format_post()` output structure matches expected data model
- Test `oneops_blog_get_initials()` with single-word names, multi-word names, and edge cases
- Test template override logic: confirm shortcode detection returns correct template path
- Test AJAX parameter sanitization: verify `per_page` clamping (1-24), `page` minimum (1), `search` sanitization
- Use PHPUnit with WordPress test scaffolding (`WP_UnitTestCase`)

### Integration Testing Approach

- Test shortcode registration: verify `[oneops_blog]` shortcode produces expected HTML structure
- Test AJAX endpoint: simulate POST to `oneops_blog_filter` with valid nonce, verify JSON response shape
- Test REST endpoint: `GET /oneops/v1/posts/{slug}` returns correct post data or 404
- Test template override: visit page with shortcode, confirm blank template loads
- Test asset enqueue: verify CSS/JS handles registered on shortcode pages only

### Property-Based Testing Approach

**Property Test Library**: PHPUnit (with data providers for property-style tests)

- Reading time property: any post content yields reading_time ≥ 1
- Pagination consistency: total_pages matches actual post count / per_page
- Escaping property: all rendered HTML contains no raw user input in attributes
- Load-more idempotency: same page number always returns same posts (given no DB changes)

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Template override is bidirectional and safe

*For any* WordPress page, if it contains the `[oneops_blog]` shortcode then the template loaded must be `blank-page.php`, and if it does not contain the shortcode then the original theme template must be returned unchanged.

**Validates: Requirements 1.1, 1.2**

### Property 2: Per-page clamping

*For any* integer value supplied as `per_page` (via shortcode attribute or AJAX parameter), the effective value used in queries must be clamped to the range [1, 24], and the `page` parameter must always be at minimum 1.

**Validates: Requirements 2.3, 13.4**

### Property 3: AJAX response structure and pagination consistency

*For any* valid AJAX request (valid nonce, any search term, any page number), the response must contain `html` (string), `has_more` (boolean), `total_pages` (integer ≥ 0), and `page` (integer ≥ 1), and `has_more` must equal `true` if and only if `page < total_pages`.

**Validates: Requirements 3.4, 4.6**

### Property 4: Nonce rejection

*For any* AJAX request with an invalid or missing nonce, the AJAX_Handler must reject the request without executing any query logic.

**Validates: Requirements 3.3, 13.2, 14.2**

### Property 5: Reading time is always positive

*For any* post content (including empty content), `oneops_blog_reading_time()` must return an integer ≥ 1, computed as `max(1, ceil(strip_tags(content).word_count / 200))`.

**Validates: Requirements 12.2**

### Property 6: Featured post selection determinism

*For any* set of published posts, the featured post must be the most recent sticky post if sticky posts exist, otherwise the most recent published post. If no published posts exist, the result must be an empty string.

**Validates: Requirements 5.1, 5.2, 5.3**

### Property 7: HTML output escaping

*For any* post data containing special HTML characters (e.g., `<`, `>`, `"`, `&`, `'`), all rendered output must properly escape those characters in the appropriate context (attributes, URLs, text nodes) such that no raw user input appears unescaped.

**Validates: Requirements 13.1**

### Property 8: Email validation round-trip

*For any* string submitted to the newsletter endpoint, if the string passes `is_email()` validation then the system returns success, and if it does not pass then the system returns an error — with no other outcome possible.

**Validates: Requirements 6.4, 6.5**

### Property 9: REST API slug handling

*For any* slug parameter, the REST_Controller must sanitize it via `sanitize_title`. For any sanitized slug matching a published post, it must return the full post data. For any slug not matching a published post, it must return a 404 error with code `oneops_post_not_found`.

**Validates: Requirements 7.2, 7.3, 7.4, 14.3**

### Property 10: CSS scoping prevents bleed

*For any* CSS rule in the plugin stylesheet, the selector must be scoped to `.oneops-blog-app` (either starting with it or being a descendent selector of it), ensuring no global style pollution.

**Validates: Requirements 11.1**

### Property 11: Post data formatting completeness

*For any* WordPress post passed to the formatter, the resulting array must contain all required keys (id, slug, title, excerpt, date, date_human, reading_time, author, image, categories, link), author must contain (id, name, avatar, initials), and each category must contain (id, name, slug).

**Validates: Requirements 12.1, 12.5**

### Property 12: Author initials format

*For any* author display name, the generated initials must be exactly 2 uppercase alphabetic characters.

**Validates: Requirements 12.4**

### Property 13: Image field null for missing thumbnails

*For any* post without a featured image (no post thumbnail set), the `image` field in the formatted post data must be `null`.

**Validates: Requirements 12.3**

### Property 14: Preloader skeleton count matches per_page

*For any* value of per_page (after clamping), the rendered Preloader must contain exactly that many skeleton card placeholder elements.

**Validates: Requirements 9.3**

### Property 15: Conditional asset loading

*For any* page that does not contain the `[oneops_blog]` shortcode, the plugin must not enqueue its CSS, JS, or Google Fonts assets.

**Validates: Requirements 15.1**

### Property 16: SEO conditional output

*For any* page that is not a Shortcode_Page, the SEO_Module must produce no meta tag or JSON-LD output. Additionally, when Yoast or RankMath is active, the SEO_Module must produce no output even on Shortcode_Pages.

**Validates: Requirements 8.3, 8.4**
