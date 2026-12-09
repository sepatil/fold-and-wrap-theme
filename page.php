<?php get_header(); ?>
<section class="section content-section"><div class="container content-container">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>><header class="section-heading"><p class="eyebrow"><?php esc_html_e( 'Fold and Wrap', 'fold-and-wrap' ); ?></p><h1><?php the_title(); ?></h1></header>
		<div class="entry-content"><?php the_content(); ?></div></article>
	<?php endwhile; ?>
</div></section>
<?php get_footer(); ?>
