# Requirements Document

## Introduction

The OneOps Blog plugin (`oneops-blog`) is a WordPress plugin that renders a standalone, fully branded blog page. It suppresses the active theme's header and footer, delivering a self-contained page with OneOps brand design — warm dark palette, terracotta accents, hexagon motifs, and Fraunces + Inter typography. The plugin provides AJAX-powered search with debounce, load-more pagination, a featured post section, a newsletter subscription form, a REST API endpoint for single post detail, SEO meta output, a skeleton preloader, and a responsive grid layout.

## Glossary

- **Plugin**: The `oneops-blog` WordPress plugin
- **Template_Loader**: The component that intercepts WordPress template loading to serve a blank HTML shell
- **Renderer**: The component responsible for generating HTML markup for all blog page sections
- **AJAX_Handler**: The component that processes search and load-more POST requests
- **REST_Controller**: The component that provides the public REST API endpoint for single post detail
- **SEO_Module**: The component that outputs Open Graph meta tags and JSON-LD structured data
- **JS_Module**: The client-side IIFE that manages preloader, search, load-more, and animations
- **Shortcode_Page**: A WordPress page containing the `[oneops_blog]` shortcode
- **Blank_Template**: The minimal HTML shell (`templates/blank-page.php`) that contains `wp_head`, page content, and `wp_footer` without theme header/footer
- **Post_Card**: An `<article>` element displaying a single blog post's summary (title, excerpt, author, date, reading time, hexagon icon)
- **Featured_Post**: The most recent sticky post (or most recent post if no sticky) displayed in a prominent 2-column card layout
- **Grid**: A CSS Grid container holding Post_Cards in a responsive column layout
- **Preloader**: A skeleton UI with shimmer animation shown while the page content loads
- **OneOpsBlogConfig**: The JavaScript configuration object passed via `wp_localize_script`
- **Nonce**: A WordPress security token used to validate AJAX requests

## Requirements

### Requirement 1: Template Override

**User Story:** As a site owner, I want the blog page to render without the theme's header and footer, so that the OneOps brand design is presented without visual conflicts from the active theme.

#### Acceptance Criteria

1. WHEN a page contains the `[oneops_blog]` shortcode, THE Template_Loader SHALL override the WordPress template with the Blank_Template
2. WHEN a page does not contain the `[oneops_blog]` shortcode, THE Template_Loader SHALL return the original theme template unchanged
3. IF the Blank_Template file does not exist, THEN THE Template_Loader SHALL fall back to the original theme template
4. THE Blank_Template SHALL include `wp_head()` and `wp_footer()` hooks to ensure scripts and styles load correctly
5. THE Blank_Template SHALL render only page content without calling `get_header()` or `get_footer()`

### Requirement 2: Shortcode Rendering

**User Story:** As a site owner, I want to place a shortcode on any page to activate the blog, so that I have flexibility in where the blog page appears.

#### Acceptance Criteria

1. WHEN the `[oneops_blog]` shortcode is processed, THE Renderer SHALL return a complete HTML structure wrapped in a root element with id `oneops-blog-root` and class `oneops-blog-app`
2. WHEN the shortcode is processed, THE Renderer SHALL output a visible Preloader and a hidden main content area
3. WHEN the shortcode includes a `per_page` attribute, THE Renderer SHALL clamp the value to the range 1–24
4. WHEN no `per_page` attribute is provided, THE Renderer SHALL default to 6 posts per page
5. WHEN the shortcode is processed, THE Plugin SHALL enqueue the CSS, JS, and Google Fonts assets
6. WHEN the shortcode is processed, THE Plugin SHALL pass the OneOpsBlogConfig object to the JS_Module via `wp_localize_script`

### Requirement 3: AJAX Search

**User Story:** As a reader, I want to search blog posts by keyword with real-time results, so that I can quickly find articles relevant to my interests.

#### Acceptance Criteria

1. WHEN a user types in the search input, THE JS_Module SHALL debounce the input by 300 milliseconds before sending a request
2. WHEN a debounced search request fires, THE JS_Module SHALL send a POST request to the AJAX_Handler with the search term, page number 1, and the configured per_page value
3. WHEN the AJAX_Handler receives a search request, THE AJAX_Handler SHALL verify the nonce before processing
4. WHEN the AJAX_Handler receives a valid search request, THE AJAX_Handler SHALL return a JSON response containing rendered HTML, has_more flag, total_pages, and current page number
5. WHEN search results are received, THE JS_Module SHALL replace the Grid content entirely (not append)
6. WHEN a search yields no results, THE AJAX_Handler SHALL return success with empty-state markup in the HTML field
7. WHEN the user clears the search input, THE JS_Module SHALL reset to page 1 and reload the default post grid

### Requirement 4: Load-More Pagination

**User Story:** As a reader, I want to load additional posts incrementally, so that I can browse more content without a full page reload.

#### Acceptance Criteria

1. WHEN a user clicks the load-more button, THE JS_Module SHALL send a POST request to the AJAX_Handler with the next page number
2. WHEN load-more results are received, THE JS_Module SHALL append the new Post_Cards to the existing Grid (not replace)
3. WHEN the AJAX response indicates `has_more` is false, THE JS_Module SHALL hide the load-more button
4. WHEN a load-more request is already in progress, THE JS_Module SHALL ignore additional load-more clicks
5. IF a load-more AJAX request fails, THEN THE JS_Module SHALL revert the page counter and re-enable the load-more button
6. THE AJAX_Handler SHALL set `has_more` to true if and only if the current page is less than total_pages

### Requirement 5: Featured Post Section

**User Story:** As a reader, I want to see a prominently displayed featured post, so that I can quickly identify the most important or recent content.

#### Acceptance Criteria

1. WHEN sticky posts exist, THE Renderer SHALL select the most recent sticky post as the Featured_Post
2. WHEN no sticky posts exist, THE Renderer SHALL select the most recent published post as the Featured_Post
3. WHEN no published posts exist, THE Renderer SHALL return an empty string for the featured section
4. THE Renderer SHALL display the Featured_Post in a 2-column layout with an image placeholder area and content area containing title, excerpt, author initials, author name, date, and reading time

### Requirement 6: Newsletter Subscription

**User Story:** As a reader, I want to subscribe to a newsletter via an email form, so that I can receive new posts in my inbox.

#### Acceptance Criteria

1. THE Renderer SHALL output a newsletter section containing an email input field with `type="email"`, `required` attribute, and `aria-label`
2. THE Renderer SHALL output a subscribe button within the newsletter form
3. WHEN a user submits the newsletter form, THE JS_Module SHALL submit the form via AJAX without a page reload
4. IF an invalid email is submitted server-side, THEN THE Plugin SHALL reject the submission and return an error message
5. WHEN a valid email is submitted, THE Plugin SHALL process the subscription and return a success response

### Requirement 7: REST API for Post Detail

**User Story:** As a frontend developer, I want a REST endpoint that returns full post data by slug, so that I can build single-post views or modals.

#### Acceptance Criteria

1. THE REST_Controller SHALL register a public GET route at `/oneops/v1/posts/{slug}`
2. WHEN a valid published post slug is requested, THE REST_Controller SHALL return the full post data including rendered content
3. WHEN a non-existent or unpublished slug is requested, THE REST_Controller SHALL return a 404 error with code `oneops_post_not_found`
4. THE REST_Controller SHALL sanitize the slug parameter via `sanitize_title`

### Requirement 8: SEO Meta Output

**User Story:** As a site owner, I want the blog page to output Open Graph and structured data tags, so that the page displays correctly when shared on social media and is understood by search engines.

#### Acceptance Criteria

1. WHEN the current page is a Shortcode_Page, THE SEO_Module SHALL output Open Graph meta tags including og:type, og:title, og:description, og:url, twitter:card, twitter:title, and twitter:description
2. WHEN the current page is a Shortcode_Page, THE SEO_Module SHALL output a JSON-LD script block with Blog schema including name, url, description, and publisher
3. WHEN Yoast SEO or RankMath is active, THE SEO_Module SHALL skip its meta output to avoid duplicate tags
4. WHEN the current page is not a Shortcode_Page, THE SEO_Module SHALL produce no output

### Requirement 9: Skeleton Preloader

**User Story:** As a reader, I want to see a loading skeleton while the page initializes, so that I perceive fast performance and understand content is loading.

#### Acceptance Criteria

1. WHEN the shortcode is rendered, THE Renderer SHALL output a Preloader containing skeleton card placeholders with shimmer animation
2. WHEN JavaScript initializes (DOMContentLoaded), THE JS_Module SHALL hide the Preloader and reveal the main content area
3. THE Preloader SHALL visually match the grid layout structure (same number of placeholder cards as per_page)

### Requirement 10: Responsive Grid Layout

**User Story:** As a reader on any device, I want the blog post grid to adapt to my screen size, so that I have a good reading experience on desktop, tablet, and mobile.

#### Acceptance Criteria

1. WHEN the viewport width is 1024 pixels or greater, THE Grid SHALL display in 3 columns
2. WHEN the viewport width is between 641 and 1023 pixels, THE Grid SHALL display in 2 columns
3. WHEN the viewport width is 640 pixels or less, THE Grid SHALL display in 1 column
4. THE Grid SHALL use CSS Grid for layout with responsive gap spacing

### Requirement 11: Visual Design and Branding

**User Story:** As a brand stakeholder, I want the blog page to reflect the OneOps brand identity with a warm dark palette, terracotta accents, hexagon motifs, and specific typography, so that the blog is visually consistent with the overall product.

#### Acceptance Criteria

1. THE Plugin SHALL scope all CSS styles to the `.oneops-blog-app` root class to prevent bleed into or from the theme
2. THE Plugin SHALL use CSS custom properties for brand palette colors, typography, radius values, and animation timings
3. THE Plugin SHALL use Fraunces as the heading typeface and Inter as the body typeface
4. THE Renderer SHALL include decorative hexagon SVG elements on Post_Cards and the Featured_Post section
5. THE Plugin SHALL define a background color of `#160E0B` and a primary accent color of `#D2603F`

### Requirement 12: Post Data Formatting

**User Story:** As a developer, I want a consistent post data structure used throughout the plugin, so that rendering and API responses are predictable and well-formed.

#### Acceptance Criteria

1. THE Plugin SHALL format each post into a structured array containing id, slug, title, excerpt, date (ISO 8601), date_human, reading_time, author, image, categories, and link
2. WHEN computing reading time, THE Plugin SHALL strip HTML tags, count words, divide by 200, and round up, with a minimum result of 1 minute
3. WHEN a post has no featured image, THE Plugin SHALL set the image field to null
4. THE Plugin SHALL generate author initials as exactly 2 uppercase characters derived from the display name
5. WHEN a post has categories, THE Plugin SHALL include each category's id, name, and slug in the categories array

### Requirement 13: Security

**User Story:** As a site owner, I want all user-facing output to be properly escaped and AJAX endpoints secured, so that the plugin is not vulnerable to XSS or CSRF attacks.

#### Acceptance Criteria

1. THE Renderer SHALL escape all dynamic values using `esc_html()`, `esc_url()`, or `esc_attr()` as appropriate for the output context
2. THE AJAX_Handler SHALL verify the nonce via `check_ajax_referer` before processing any request
3. THE AJAX_Handler SHALL sanitize the search parameter via `sanitize_text_field`
4. THE AJAX_Handler SHALL clamp per_page to range 1–24 and page to minimum 1
5. THE REST_Controller SHALL sanitize the slug parameter via `sanitize_title`

### Requirement 14: Error Handling

**User Story:** As a reader, I want the blog page to handle errors gracefully, so that I am never presented with broken or confusing states.

#### Acceptance Criteria

1. IF an AJAX request fails due to network error, THEN THE JS_Module SHALL revert internal state and re-enable the triggering control
2. IF an AJAX nonce verification fails, THEN THE AJAX_Handler SHALL return an HTTP 403 response
3. WHEN the REST endpoint receives a non-existent slug, THE REST_Controller SHALL return a 404 status with an error object
4. IF the Blank_Template file is missing, THEN THE Template_Loader SHALL fall back to the theme's template without producing a fatal error
5. WHEN search returns zero posts, THE AJAX_Handler SHALL return a success response with empty-state HTML markup

### Requirement 15: Asset Loading

**User Story:** As a site owner, I want the plugin to load its assets only on pages that need them, so that other pages are not slowed down by unnecessary resources.

#### Acceptance Criteria

1. THE Plugin SHALL enqueue CSS and JS assets only on pages where the `[oneops_blog]` shortcode is present
2. THE Plugin SHALL enqueue Google Fonts (Fraunces and Inter) as a style dependency
3. THE JS_Module SHALL have no JavaScript library dependencies (vanilla JS only)
4. THE Plugin SHALL load the JS file in the footer with the `in_footer` flag set to true
