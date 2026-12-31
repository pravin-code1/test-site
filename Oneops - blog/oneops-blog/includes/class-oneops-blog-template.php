<?php
/**
 * Template Loader.
 *
 * Intercepts WordPress template loading to serve a blank HTML shell
 * (no theme header/footer) when the page contains the [oneops_blog] shortcode.
 *
 * @package OneOps_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Oneops_Blog_Template
 *
 * Hooks into the `template_include` filter to override the active theme's
 * template with a minimal blank page when the current post contains the
 * [oneops_blog] shortcode.
 */
class Oneops_Blog_Template {

    /**
     * Register WordPress hooks.
     *
     * @return void
     */
    public function register_hooks(): void {
        add_filter( 'template_include', array( $this, 'maybe_override_template' ), 99 );
    }

    /**
     * Conditionally override the page template with the blank template.
     *
     * Previously overrode the template to suppress theme header/footer.
     * Now disabled — allows the theme (and UAE header/footer) to render
     * normally around the shortcode content.
     *
     * @param string $template The path to the current theme template.
     * @return string The path to the template file to use.
     */
    public function maybe_override_template( string $template ): string {
        // No longer override — let theme template render with header/footer.
        return $template;
    }
}
