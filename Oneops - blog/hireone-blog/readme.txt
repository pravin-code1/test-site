=== HIRE ONE Blog ===
Contributors: hireone
Tags: blog, react, rest-api, posts
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

React-powered blog listing and detail views for HIRE ONE, styled in the brand's white + orange design language.

== Description ==

* Custom REST endpoints at `/wp-json/hireone/v1/posts`, `/posts/{slug}` and `/categories`.
* React (via WordPress-bundled `wp-element`) frontend — no build step required.
* Search, category filter, pagination, and single-post detail view.
* Nonce-secured API calls, capability-safe queries, responsive layout.

== Installation ==

1. Upload the `hireone-blog` folder to `/wp-content/plugins/` (or upload the ZIP through Plugins → Add New).
2. Activate the plugin through the WordPress "Plugins" menu.
3. Create a new page (e.g. "Blog") and add the shortcode: `[hireone_blog]`
4. Optional: control posts per page with `[hireone_blog per_page="12"]`.

== Frequently Asked Questions ==

= Does it work with Elementor? =
Yes. Add the shortcode inside an Elementor "Shortcode" widget.

= Where is the design defined? =
All styles are scoped to `.hireone-blog-app` in `assets/css/blog.css`. Override the CSS variables (`--ho-accent`, `--ho-bg`, etc.) to retheme.

== Changelog ==

= 1.0.0 =
* Initial release.
