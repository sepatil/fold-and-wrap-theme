
<?php
/**
 * Front Page Template of the Fold and Wrap theme.
 * Fold & Wrap
 */

get_header();

$home_sections = array(
    'hero',
    'categories',
    'featured-products',
    'about',
    'occasions',
    'video-posts',
    'latest-posts',
    'custom-order',
);
?>

<main id="primary" class="site-main homepage">

    <?php foreach ( $home_sections as $section ) : ?>

        <?php
        get_template_part(
            'template-parts/home/' . $section
        );
        ?>

    <?php endforeach; ?>

</main>

<?php get_footer(); ?>
