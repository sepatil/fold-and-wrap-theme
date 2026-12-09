<section id="featured-creations"
    class="home-section home-section--featured home-featured-products">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-eyebrow">Our Special Creations</span>
            <h2>Featured Creations</h2>
            <p>Thoughtfully handcrafted products for your special moments.</p>
        </div>

        <?php
        $featured_products = new WP_Query([
            'post_type'      => 'fw_product',
            'posts_per_page' => 3,
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'     => '_fw_product_featured',
                    'value'   => '1',
                    'compare' => '=',
                ],
            ],
        ]);
        ?>

        <?php if ($featured_products->have_posts()) : ?>
            <div class="featured-products-grid">

                <?php while ($featured_products->have_posts()) :
                    $featured_products->the_post();

                    $price = get_post_meta(
                        get_the_ID(),
                        '_fw_product_price',
                        true
                    );

                    $gallery = get_post_meta(
                        get_the_ID(),
                        '_fw_product_gallery',
                        true
                    );

                    $image_id = !empty($gallery)
                        ? absint($gallery[0])
                        : get_post_thumbnail_id();
                ?>

                    <article class="featured-product-card">

                        <a href="<?php the_permalink(); ?>"
                           class="featured-product-card__image">

                            <?php if ($image_id) : ?>
                                <?php echo wp_get_attachment_image(
                                    $image_id,
                                    'large',
                                    false,
                                    ['loading' => 'lazy']
                                ); ?>
                            <?php endif; ?>

                            <span class="featured-product-card__view">
                                View Creation <span>↗</span>
                            </span>
                        </a>

                        <div class="featured-product-card__content">

                            <h3>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <?php if ($price !== '') : ?>
                                <div class="featured-product-card__price">
                                    <span>&#8377;</span>
                                    <?php echo esc_html($price); ?>
                                </div>
                            <?php endif; ?>

                            <a href="<?php the_permalink(); ?>"
                               class="featured-product-card__link">
                                Explore Creation <span>↗</span>
                            </a>

                        </div>
                    </article>

                <?php endwhile; ?>

            </div>
        <?php else : ?>
            <p class="text-center">
                No featured creations are available yet.
            </p>
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

        <div class="featured-products-footer">
            <a href="<?php echo esc_url(get_post_type_archive_link('fw_product')); ?>"
               class="btn btn-primary-custom">
                Explore All Creations <span>↗</span>
            </a>
        </div>

    </div>
</section>
