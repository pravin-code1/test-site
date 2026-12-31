<?php
/**
 * Blank Page Template
 *
 * Minimal HTML shell that renders page content without theme header/footer.
 * Used by Oneops_Blog_Template to serve the [oneops_blog] shortcode page.
 *
 * @package OneOps_Blog
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'oneops-blog-page' ); ?>>
    <?php
    while ( have_posts() ) :
        the_post();
        the_content();
    endwhile;
    ?>
    <?php wp_footer(); ?>
</body>
</html>
