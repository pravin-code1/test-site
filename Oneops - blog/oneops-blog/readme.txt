=== OneOps Blog ===
Contributors: oneops
Tags: blog, oneops, branded page, ajax, shortcode
Requires at least: 5.8
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Standalone branded blog page with AJAX search, load-more, featured post, newsletter, and responsive grid.

== Description ==

OneOps Blog is a WordPress plugin that renders a standalone, fully branded blog page. It suppresses the active theme's header and footer, delivering a self-contained page with the OneOps brand design — warm dark palette, terracotta accents, hexagon motifs, and Fraunces + Inter typography.

Features:

* AJAX-powered search with 300ms debounce
* Load-more pagination (no full page reloads)
* Featured post section (sticky or most recent)
* Newsletter subscription form
* REST API endpoint for single post detail
* SEO meta output (Open Graph + JSON-LD)
* Skeleton preloader with shimmer animation
* Responsive 3/2/1 column grid layout
* Fully scoped CSS — no theme conflicts

== Installation ==

1. Upload the `oneops-blog` folder to `/wp-content/plugins/` or upload the ZIP through Plugins → Add New.
2. Activate the plugin through the WordPress "Plugins" menu.
3. Create a new page (e.g., "Blog") and add the shortcode: `[oneops_blog]`
4. Optional: control posts per page with `[oneops_blog per_page="9"]` (range 1–24, default 6).

== Frequently Asked Questions ==

= Does it work with any theme? =
Yes. The plugin overrides the theme template on the shortcode page, rendering its own blank shell with no theme header or footer.

= Does it work with Elementor or other page builders? =
Yes. Add the shortcode inside a "Shortcode" widget or text block.

= How do I customize colors or fonts? =
All styles are scoped to `.oneops-blog-app` and use CSS custom properties (e.g., `--oob-accent`, `--oob-bg`). Override them in your theme's custom CSS to retheme.

= Will it conflict with Yoast SEO or RankMath? =
No. The plugin detects these SEO plugins and skips its own meta output to avoid duplicate tags.

= Does it require any JavaScript libraries? =
No. The frontend module is vanilla JavaScript with no dependencies.

== Changelog ==

= 1.0.0 =
* Initial release
