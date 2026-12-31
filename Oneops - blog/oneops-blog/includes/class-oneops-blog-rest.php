<?php
/**
 * OneOps Blog — REST Controller
 *
 * Provides a public REST API endpoint for retrieving single post detail by slug.
 *
 * @package OneOps_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Oneops_Blog_Rest
 *
 * Registers and handles the GET /oneops/v1/posts/{slug} route.
 */
class Oneops_Blog_Rest {

    /**
     * REST API namespace.
     *
     * @var string
     */
    private const NAMESPACE = 'oneops/v1';

    /**
     * Register REST API routes via the rest_api_init hook.
     *
     * @return void
     */
    public function register_routes(): void {
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
    }

    /**
     * Callback for rest_api_init — registers the posts/{slug} route.
     *
     * @return void
     */
    public function register_rest_routes(): void {
        register_rest_route(
            self::NAMESPACE,
            '/posts/(?P<slug>[a-zA-Z0-9-_]+)',
            array(
                'methods'             => 'GET',
                'callback'            => array( $this, 'get_post' ),
                'permission_callback' => '__return_true',
                'args'                => array(
                    'slug' => array(
                        'required'          => true,
                        'sanitize_callback' => 'sanitize_title',
                    ),
                ),
            )
        );
    }

    /**
     * Handle GET request for a single post by slug.
     *
     * Sanitizes the slug, queries for a matching published post,
     * and returns full post data (including content) or a 404 error.
     *
     * @param WP_REST_Request $request The REST request object.
     * @return WP_REST_Response|WP_Error Post data on success, or 404 error.
     */
    public function get_post( WP_REST_Request $request ): WP_REST_Response|WP_Error {
        $slug = sanitize_title( $request->get_param( 'slug' ) );

        $posts = get_posts(
            array(
                'name'        => $slug,
                'post_type'   => 'post',
                'post_status' => 'publish',
                'numberposts' => 1,
            )
        );

        if ( empty( $posts ) ) {
            return new WP_Error(
                'oneops_post_not_found',
                'Post not found.',
                array( 'status' => 404 )
            );
        }

        $post_data = oneops_blog_format_post( $posts[0], true );

        return new WP_REST_Response( $post_data, 200 );
    }
}
