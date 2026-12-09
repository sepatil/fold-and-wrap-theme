<?php get_header(); ?>
<section class="section content-section">
	<div class="container">
		<header class="section-heading"><p class="eyebrow"><?php esc_html_e( 'From our creative corner', 'fold-and-wrap' ); ?></p><h1><?php single_post_title(); ?></h1></header>
		<div class="post-grid">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'post-card' ); ?>>
					<a class="post-card__image" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { echo '<span class="post-card__placeholder">✿</span>'; } ?></a>
					<div class="post-card__content"><p class="post-card__meta"><?php echo esc_html( get_the_date() ); ?></p><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; the_posts_pagination(); else : ?>
				<p><?php esc_html_e( 'No posts found yet.', 'fold-and-wrap' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
