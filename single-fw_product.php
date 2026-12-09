
<?php
/**
 * Single Product Template
 *
 * @package Fold_And_Wrap
 */

get_header();

while (have_posts()) :
    the_post();

    $product_id = get_the_ID();

    // Product metadata.
    $price = get_post_meta(
        $product_id,
        '_fw_product_price',
        true
    );

    $featured = get_post_meta(
        $product_id,
        '_fw_product_featured',
        true
    );

    $gallery = get_post_meta(
        $product_id,
        '_fw_product_gallery',
        true
    );

    $video = get_post_meta(
        $product_id,
        '_fw_product_video',
        true
    );

    // Validate gallery IDs.
    if (!is_array($gallery)) {
        $gallery = array();
    }

    $gallery_ids = array_values(
        array_unique(
            array_filter(
                array_map('absint', $gallery)
            )
        )
    );

    // Use featured image as fallback.
    if (empty($gallery_ids) && has_post_thumbnail()) {
        $gallery_ids[] = get_post_thumbnail_id();
    }

    // Get product categories.
    $categories = get_the_terms(
        $product_id,
        'fw_product_category'
    );

    // Video embed.
    $video_embed = '';

    if (!empty($video)) {
        $video_embed = wp_oembed_get(esc_url_raw($video));
    }

    // Enquiry link.
    $enquiry_url = add_query_arg(
        array(
            'product' => get_the_title(),
        ),
        home_url('/contact/')
    );

?>

<main id="primary" class="site-main single-product-page">

    <!-- ==================================
         BREADCRUMB
    =================================== -->

    <section class="product-breadcrumb">

        <div class="container">

            <nav aria-label="Breadcrumb">

                <a href="<?php echo esc_url(home_url('/')); ?>">
                    Home
                </a>

                <span aria-hidden="true">/</span>

                <a href="<?php echo esc_url(get_post_type_archive_link('fw_product')); ?>">
                    Creations
                </a>

                <?php if (!empty($categories) && !is_wp_error($categories)) : ?>

                    <span aria-hidden="true">/</span>

                    <?php
                    $first_category = reset($categories);
                    $category_link = get_term_link($first_category);
                    ?>

                    <?php if (!is_wp_error($category_link)) : ?>

                        <a href="<?php echo esc_url($category_link); ?>">
                            <?php echo esc_html($first_category->name); ?>
                        </a>

                    <?php endif; ?>

                <?php endif; ?>

                <span aria-hidden="true">/</span>

                <span class="current">
                    <?php the_title(); ?>
                </span>

            </nav>

        </div>

    </section>


    <!-- ==================================
         PRODUCT DETAILS
    =================================== -->

    <section class="single-product section-padding">

        <div class="container">

            <div class="single-product__layout">

                <!-- PRODUCT GALLERY -->

                <div class="single-product__gallery">

                    <div class="single-product__main-image">

                        <?php if (!empty($gallery_ids)) : ?>

                            <?php
                            $first_image = wp_get_attachment_image(
                                $gallery_ids[0],
                                'large',
                                false,
                                array(
                                    'class' => 'product-gallery-main-image',
                                    'id' => 'product-main-image',
                                    'alt' => get_the_title(),
                                    'fetchpriority' => 'high',
                                )
                            );
                            ?>

                            <?php echo $first_image; ?>

                        <?php else : ?>

                            <div class="single-product__placeholder">
                                <span aria-hidden="true">✿</span>
                                <p>Handcrafted Creation</p>
                            </div>

                        <?php endif; ?>


                        <?php if ($featured === '1' || $featured === 1) : ?>

                            <span class="single-product__badge">
                                ✦ Featured Creation
                            </span>

                        <?php endif; ?>

                    </div>


                    <!-- THUMBNAILS -->


                    <?php if (count($gallery_ids) > 1) : ?>

                        <div class="single-product__thumbnails"
                            aria-label="Product image thumbnails">

                            <?php foreach ($gallery_ids as $index => $image_id) :

                                if (!wp_attachment_is_image($image_id)) {
                                    continue;
                                }

                                $thumbnail_url = wp_get_attachment_image_url(
                                    $image_id,
                                    'large'
                                );

                                if (!$thumbnail_url) {
                                    continue;
                                }

                                $image_srcset = wp_get_attachment_image_srcset(
                                    $image_id,
                                    'large'
                                );

                                $image_sizes = wp_get_attachment_image_sizes(
                                    $image_id,
                                    'large'
                                );

                            ?>

                                <button
                                    type="button"
                                    class="single-product__thumbnail <?php echo $index === 0 ? 'is-active' : ''; ?>"
                                    data-image="<?php echo esc_url($thumbnail_url); ?>"
                                    data-srcset="<?php echo esc_attr($image_srcset ?: ''); ?>"
                                    data-sizes="<?php echo esc_attr($image_sizes ?: ''); ?>"
                                    aria-label="<?php echo esc_attr('View product image ' . ($index + 1)); ?>"
                                    aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>">

                                    <?php
                                    echo wp_get_attachment_image(
                                        $image_id,
                                        'thumbnail',
                                        false,
                                        array(
                                            'alt' => '',
                                            'loading' => 'lazy',
                                        )
                                    );
                                    ?>

                                </button>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>


                </div>


                <!-- PRODUCT INFORMATION -->

                <div class="single-product__content">

                    <span class="eyebrow">
                        Made with Love
                    </span>


                    <h1 class="single-product__title">
                        <?php the_title(); ?>
                    </h1>


                    <?php if (!empty($categories) && !is_wp_error($categories)) : ?>

                        <div class="single-product__categories">

                            <?php foreach ($categories as $category) : ?>

                                <?php
                                $category_link = get_term_link($category);

                                if (is_wp_error($category_link)) {
                                    continue;
                                }
                                ?>

                                <a href="<?php echo esc_url($category_link); ?>">
                                    <?php echo esc_html($category->name); ?>
                                </a>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>


                    <!-- PRICE -->

                    <div class="single-product__price">

                        <?php if ($price !== '') : ?>

                            <span class="single-product__price-label">
                                Price
                            </span>

                            <span class="single-product__price-value">
                                &#8377;<?php echo esc_html($price); ?>
                            </span>

                        <?php else : ?>

                            <span class="single-product__price-label">
                                Contact us for pricing
                            </span>

                        <?php endif; ?>

                    </div>


                    <!-- PRODUCT DESCRIPTION -->

                    <div class="single-product__description">

                        <?php if (has_excerpt()) : ?>

                            <div class="single-product__excerpt">
                                <?php the_excerpt(); ?>
                            </div>

                        <?php endif; ?>

                        <div class="single-product__full-description">

                            <?php the_content(); ?>

                        </div>

                    </div>


                    <!-- PRODUCT FEATURES -->

                    <div class="single-product__features">

                        <div class="single-product__feature">

                            <span aria-hidden="true">✿</span>

                            <div>
                                <strong>Handcrafted</strong>
                                <small>Made with care</small>
                            </div>

                        </div>

                        <div class="single-product__feature">

                            <span aria-hidden="true">♡</span>

                            <div>
                                <strong>Customizable</strong>
                                <small>Made for your occasion</small>
                            </div>

                        </div>

                    </div>


                    <!-- ENQUIRY BUTTON -->

                    <div class="single-product__actions">

                        <a
                            href="<?php echo esc_url(fw_get_whatsapp_enquiry_url(get_the_ID())); ?>"
                            class="whatsapp-enquiry-btn"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="<?php echo esc_attr('Enquire about ' . get_the_title()); ?>"
                        >
                            <span class="whatsapp-enquiry-btn__icon">
                                <i class="bi bi-whatsapp"></i>
                            </span>

                            <span class="whatsapp-enquiry-btn__content">
                                <strong>Enquire on WhatsApp</strong>
                                <small>Chat with us about this creation</small>
                            </span>

                            <span class="whatsapp-enquiry-btn__arrow">↗</span>
                        </a>

                    </div>


                    <p class="single-product__note">
                        Looking for something unique?
                        Contact us for custom orders.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ==================================
         PRODUCT VIDEO
    =================================== -->

    <?php if (!empty($video_embed)) : ?>

        <section class="product-video-section section-padding">

            <div class="container">

                <div class="section-heading text-center">

                    <span class="eyebrow">
                        See It in Action
                    </span>

                    <h2>
                        A Closer Look at This Creation
                    </h2>

                </div>

                <div class="product-video-section__wrapper">

                    <?php
                    // WordPress-generated oEmbed markup.
                    echo $video_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    ?>

                </div>

            </div>

        </section>

    <?php endif; ?>


    <!-- ==================================
         RELATED CREATIONS
    =================================== -->

    <?php

    $related_args = array(
        'post_type'      => 'fw_product',
        'post_status'    => 'publish',
        'posts_per_page' => 4,
        'post__not_in'   => array($product_id),
    );

    if (!empty($categories) && !is_wp_error($categories)) {

        $related_args['tax_query'] = array(
            array(
                'taxonomy' => 'fw_product_category',
                'field'    => 'term_id',
                'terms'    => wp_list_pluck($categories, 'term_id'),
            ),
        );

    }

    $related_products = new WP_Query($related_args);

    ?>

    <?php if ($related_products->have_posts()) : ?>

        <section class="related-products section-padding">

            <div class="container">

                <div class="section-heading">

                    <span class="eyebrow">
                        More to Explore
                    </span>

                    <h2>
                        You May Also Like
                    </h2>

                </div>


                <div class="product-grid">

                    <?php while ($related_products->have_posts()) : ?>

                        <?php
                        $related_products->the_post();

                        $related_price = get_post_meta(
                            get_the_ID(),
                            '_fw_product_price',
                            true
                        );
                        ?>

                        <article class="product-card">

                            <a href="<?php the_permalink(); ?>"
                               class="product-card__image">

                                <?php if (has_post_thumbnail()) : ?>

                                    <?php the_post_thumbnail('large'); ?>

                                <?php else : ?>

                                    <div class="product-card__placeholder">
                                        ✿
                                    </div>

                                <?php endif; ?>

                            </a>


                            <div class="product-card__content">

                                <h3 class="product-card__title">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>


                                <div class="product-card__bottom">

                                    <div class="product-card__price">

                                        <?php if ($related_price !== '') : ?>

                                            &#8377;<?php echo esc_html($related_price); ?>

                                        <?php else : ?>

                                            Made to order

                                        <?php endif; ?>

                                    </div>

                                    <a href="<?php the_permalink(); ?>"
                                       class="product-card__quick-view">

                                        View Details ↗

                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>

            </div>

        </section>

    <?php endif; ?>

    <?php wp_reset_postdata(); ?>

</main>

<?php endwhile; ?>

<?php get_footer(); ?>
