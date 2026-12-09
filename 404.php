<?php get_header(); ?>
<section class="section content-section"><div class="container content-container text-center"><p class="eyebrow">404</p><h1><?php esc_html_e( 'This page took a little detour.', 'fold-and-wrap' ); ?></h1><p><?php esc_html_e( 'Let’s help you find something lovely instead.', 'fold-and-wrap' ); ?></p><a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'fold-and-wrap' ); ?></a></div></section>
<?php get_footer(); ?>
