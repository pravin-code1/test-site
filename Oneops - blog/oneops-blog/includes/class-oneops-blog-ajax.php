<?php
/**
 * AJAX Handler — processes search and load-more POST requests.
 *
 * @package OneOps_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Oneops_Blog_Ajax
 *
 * Handles AJAX requests for blog post filtering (search and load-more),
 * returning paginated post grid HTML as JSON.
 */
class Oneops_Blog_Ajax {

    /**
     * Register AJAX action hooks for both logged-in and guest users.
     *
     * @return void
     */
    public function register_hooks(): void {
        add_action( 'wp_ajax_oneops_blog_filter', array( $this, 'handle_filter' ) );
        add_action( 'wp_ajax_nopriv_oneops_blog_filter', array( $this, 'handle_filter' ) );
        add_action( 'wp_ajax_oneops_blog_subscribe', array( $this, 'handle_subscribe' ) );
        add_action( 'wp_ajax_nopriv_oneops_blog_subscribe', array( $this, 'handle_subscribe' ) );
    }

    /**
     * Handle the blog filter AJAX request.
     *
     * Verifies nonce, sanitizes inputs, queries posts, and returns
     * JSON response with rendered HTML and pagination data.
     *
     * @return void Terminates via wp_send_json_success().
     */
    public function handle_filter(): void {
        check_ajax_referer( 'oneops_blog_nonce', 'nonce' );

        $per_page = max( 1, min( 24, (int) ( $_POST['per_page'] ?? 6 ) ) );
        $page     = max( 1, (int) ( $_POST['page'] ?? 1 ) );
        $search   = sanitize_text_field( $_POST['search'] ?? '' );

        $args = array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $per_page,
            'paged'               => $page,
            'ignore_sticky_posts' => true,
        );

        if ( $search !== '' ) {
            $args['s'] = $search;
        }

        $query       = new WP_Query( $args );
        $total_pages = (int) $query->max_num_pages;
        $posts       = array();

        while ( $query->have_posts() ) {
            $query->the_post();
            $posts[] = oneops_blog_format_post( get_post(), false );
        }
        wp_reset_postdata();

        $html     = Oneops_Blog_Renderer::render_grid_cards( $posts );
        $has_more = $page < $total_pages;

        wp_send_json_success( array(
            'html'        => $html,
            'has_more'    => $has_more,
            'total_pages' => $total_pages,
            'page'        => $page,
        ) );
    }

    /**
     * Handle the newsletter subscription AJAX request.
     *
     * Verifies nonce, validates the submitted email address, and returns
     * a success or error JSON response. Fires 'oneops_blog_subscribe' action
     * on valid submissions to allow themes/plugins to process the subscription.
     *
     * @return void Terminates via wp_send_json_success() or wp_send_json_error().
     */
    public function handle_subscribe(): void {
        check_ajax_referer( 'oneops_blog_nonce', 'nonce' );

        $email = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';

        if ( ! is_email( $email ) ) {
            wp_send_json_error( array(
                'message' => __( 'Please enter a valid email address.', 'oneops-blog' ),
            ) );
        }

        /**
         * Fires when a valid newsletter subscription is submitted.
         *
         * Allows themes or plugins to handle the subscription
         * (e.g., store in database, send to external service).
         *
         * @param string $email The validated subscriber email address.
         */
        do_action( 'oneops_blog_subscribe', $email );

        wp_send_json_success( array(
            'message' => __( 'Thank you for subscribing!', 'oneops-blog' ),
        ) );
    }
}
