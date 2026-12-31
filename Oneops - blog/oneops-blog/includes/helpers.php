<?php
/**
 * OneOps Blog — Utility Functions
 *
 * @package OneOps_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Calculate estimated reading time for a post.
 *
 * Strips HTML tags, counts words, divides by 200 words per minute,
 * and rounds up. Always returns at least 1 minute.
 *
 * @param WP_Post $post The post object.
 * @return int Reading time in minutes (≥ 1).
 */
function oneops_blog_reading_time( WP_Post $post ): int {
    $text  = wp_strip_all_tags( $post->post_content );
    $words = str_word_count( $text );
    return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Generate exactly 2 uppercase initials from a display name.
 *
 * Examples:
 *  - "John Doe"    → "JD"
 *  - "alice"       → "AL"
 *  - "Jane Q. Doe" → "JD" (first and last word)
 *  - ""            → "NA"
 *
 * @param string $name The display name.
 * @return string Exactly 2 uppercase alphabetic characters.
 */
function oneops_blog_get_initials( string $name ): string {
    $name = trim( $name );

    if ( $name === '' ) {
        return 'NA';
    }

    // Split by whitespace
    $parts = preg_split( '/\s+/', $name );
    $parts = array_filter( $parts, function ( $part ) {
        return $part !== '';
    } );
    $parts = array_values( $parts );

    if ( count( $parts ) >= 2 ) {
        // Use first character of first word and first character of last word
        $first = mb_strtoupper( mb_substr( $parts[0], 0, 1 ) );
        $last  = mb_strtoupper( mb_substr( $parts[ count( $parts ) - 1 ], 0, 1 ) );
        return $first . $last;
    }

    // Single word: use first 2 characters
    $single = mb_strtoupper( $parts[0] );
    if ( mb_strlen( $single ) >= 2 ) {
        return mb_substr( $single, 0, 2 );
    }

    // Single character name: duplicate it
    return mb_substr( $single, 0, 1 ) . mb_substr( $single, 0, 1 );
}

/**
 * Format a WordPress post into a structured data array.
 *
 * Returns a consistent array shape used throughout the plugin for
 * rendering cards, AJAX responses, and REST API output.
 *
 * @param WP_Post|object $post         The post object.
 * @param bool           $with_content Whether to include rendered content.
 * @return array Structured post data array.
 */
function oneops_blog_format_post( $post, bool $with_content = false ): array {
    $author_id   = (int) $post->post_author;
    $author_name = get_the_author_meta( 'display_name', $author_id );
    $thumb_id    = get_post_thumbnail_id( $post->ID );
    $image       = $thumb_id ? wp_get_attachment_image_src( $thumb_id, 'large' ) : null;

    $data = array(
        'id'           => (int) $post->ID,
        'slug'         => $post->post_name,
        'title'        => get_the_title( $post ),
        'excerpt'      => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post ) ), 25, '…' ),
        'date'         => get_the_date( 'c', $post ),
        'date_human'   => get_the_date( 'M j, Y', $post ),
        'reading_time' => oneops_blog_reading_time( $post ),
        'author'       => array(
            'id'       => $author_id,
            'name'     => $author_name,
            'avatar'   => get_avatar_url( $author_id, array( 'size' => 64 ) ),
            'initials' => oneops_blog_get_initials( $author_name ),
        ),
        'image'        => $image ? array(
            'url'    => esc_url_raw( $image[0] ),
            'width'  => (int) $image[1],
            'height' => (int) $image[2],
            'alt'    => (string) get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ),
        ) : null,
        'categories'   => array_map( function ( $term ) {
            return array(
                'id'   => (int) $term->term_id,
                'name' => $term->name,
                'slug' => $term->slug,
            );
        }, wp_get_post_categories( $post->ID, array( 'fields' => 'all' ) ) ),
        'link'         => get_permalink( $post ),
    );

    if ( $with_content ) {
        $data['content'] = apply_filters( 'the_content', $post->post_content );
    }

    return $data;
}

/**
 * Check if the current page contains the [oneops_blog] shortcode.
 *
 * @return bool True if the current page has the shortcode.
 */
function oneops_blog_is_blog_page(): bool {
    global $post;
    return $post instanceof WP_Post && has_shortcode( $post->post_content, 'oneops_blog' );
}
