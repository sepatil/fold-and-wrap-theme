<?php
/**
 * All Creations – Creative Gallery Archive
 */

get_header();

$paged = max(1, get_query_var('paged'));

$products = new WP_Query([
    'post_type'      => 'fw_product',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'paged'          => $paged,
]);

$categories = get_terms([
    'taxonomy'   => 'fw_product_category',
    'hide_empty' => true,
]);

$artwork_labels = [
    'Thoughtfully Handcrafted',
    'Made with Love',
    'Creative Expressions',
    'Specially for You',
];

$total_products = (int) $products->found_posts;
?>

<main class="creative-category-page creative-all-page">

    <!-- All Creations Hero -->
    <section class="creative-category-hero">
        <div class="container">

            <div class="creative-category-hero__top">
                <div class="creative-breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                    <span>✳</span>
                    <span>All Creations</span>
                </div>

                <span class="creative-hero-number">
                    FOLD &amp; WRAP / OUR COLLECTION
                </span>
            </div>

            <div class="creative-category-hero__body">

                <div class="creative-category-hero__text">

                    <span class="creative-eyebrow">
                        <span class="creative-eyebrow__dot"></span>
                        Handmade with imagination
                    </span>

                    <h1>
                        All Our<br>
                        Creations<span>.</span>
                    </h1>

                    <div class="creative-category-description">
                        <p>
                            A collection of little details, thoughtful designs
                            and handmade creations. Explore our world of
                            creative gifts, beautiful packaging and
                            handcrafted celebrations.
                        </p>
                    </div>

                    <div class="creative-category-hero__meta">
                        <span><?php echo esc_html($total_products); ?> Creations</span>
                        <span class="creative-meta-divider"></span>
                        <span>Every piece tells a story</span>
                    </div>

                </div>

                <div class="creative-category-hero__art">
                    <div class="creative-art-circle creative-art-circle--one"></div>
                    <div class="creative-art-circle creative-art-circle--two"></div>
                    <span class="creative-art-star">✳</span>
                    <span class="creative-art-caption">MADE<br>WITH LOVE</span>
                    <span class="creative-art-scribble">✦</span>
                </div>

            </div>
        </div>
    </section>


    <!-- Category Navigation -->
    <section class="creative-category-navigation">
        <div class="container">

            <div class="creative-category-navigation__inner">

                <span class="creative-nav-title">EXPLORE OUR WORLD</span>

                <div class="creative-category-pills">

                    <a href="<?php echo esc_url(get_post_type_archive_link('fw_product')); ?>"
                       class="creative-category-pill is-active"
                       aria-current="page">
                        All Creations <span>✳</span>
                    </a>

                    <?php if (!is_wp_error($categories) && !empty($categories)) : ?>

                        <?php foreach ($categories as $category) : ?>

                            <a href="<?php echo esc_url(get_term_link($category)); ?>"
                               class="creative-category-pill">

                                <?php echo esc_html($category->name); ?>
                                <span>↗</span>

                            </a>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </div>
        </div>
    </section>


    <!-- Artwork Gallery -->
    <section class="creative-artwork-section">
        <div class="container">

            <div class="creative-gallery-heading">

                <div>
                    <span class="creative-eyebrow">THE ARTWORK COLLECTION</span>
                    <h2>Made with care. <em>Created to delight.</em></h2>
                </div>

                <span class="creative-gallery-count">
                    <?php echo esc_html(str_pad((string) $total_products, 2, '0', STR_PAD_LEFT)); ?>
                    / CREATIONS
                </span>

            </div>


            <?php if ($products->have_posts()) : ?>

                <div class="creative-artwork-grid">

                    <?php
                    $index = 0;

                    while ($products->have_posts()) :
                        $products->the_post();

                        $product_id = get_the_ID();

                        $price = get_post_meta(
                            $product_id,
                            '_fw_product_price',
                            true
                        );

                        $gallery = get_post_meta(
                            $product_id,
                            '_fw_product_gallery',
                            true
                        );

                        $gallery = is_array($gallery)
                            ? array_filter(array_map('absint', $gallery))
                            : [];

                        $image_id = !empty($gallery)
                            ? reset($gallery)
                            : get_post_thumbnail_id();

                        $has_video = get_post_meta(
                            $product_id,
                            '_fw_product_video',
                            true
                        );

                        $gallery_images = !empty($gallery)
                            ? $gallery
                            : ($image_id ? [$image_id] : []);

                        $image_urls = [];

                        foreach ($gallery_images as $gallery_image_id) {
                            $image_url = wp_get_attachment_image_url(
                                $gallery_image_id,
                                'large'
                            );

                            if ($image_url) {
                                $image_urls[] = $image_url;
                            }
                        }

                        $product_terms = get_the_terms(
                            $product_id,
                            'fw_product_category'
                        );

                        $product_category = (
                            !is_wp_error($product_terms) &&
                            !empty($product_terms)
                        )
                            ? $product_terms[0]->name
                            : 'Handcrafted Creation';

                        $card_label = $artwork_labels[$index % count($artwork_labels)];
                    ?>

                        <article class="creative-artwork-card">

                            <div class="creative-artwork-card__visual">

                                <a href="<?php the_permalink(); ?>"
                                   class="creative-artwork-card__image">

                                    <?php if ($image_id) : ?>

                                        <?php echo wp_get_attachment_image(
                                            $image_id,
                                            'large',
                                            false,
                                            [
                                                'loading' => 'lazy',
                                                'alt' => get_the_title(),
                                            ]
                                        ); ?>

                                    <?php else : ?>

                                        <div class="creative-artwork-placeholder">
                                            <span>F&amp;W</span>
                                        </div>

                                    <?php endif; ?>

                                </a>

                                <span class="creative-artwork-card__number">
                                    <?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?>
                                </span>

                                <span class="creative-artwork-card__label">
                                    <?php echo esc_html($card_label); ?>
                                </span>

                                <?php if ($has_video) : ?>
                                    <span class="creative-artwork-card__video">
                                        ▶ Video
                                    </span>
                                <?php endif; ?>

                                <?php if (count($image_urls) > 1) : ?>
                                    <span class="creative-artwork-card__gallery-count">
                                        ✧ <?php echo esc_html(count($image_urls)); ?> Photos
                                    </span>
                                <?php endif; ?>

                                <button
                                    type="button"
                                    class="creative-artwork-card__quick-view quick-view-btn"
                                    data-images="<?php echo esc_attr(wp_json_encode($image_urls)); ?>"
                                    data-product-id="<?php echo esc_attr($product_id); ?>"
                                    aria-label="<?php echo esc_attr('Quick view ' . get_the_title()); ?>">
                                    Quick View <span>↗</span>
                                </button>

                            </div>


                            <div class="creative-artwork-card__details">

                                <div class="creative-artwork-card__title">

                                    <span class="creative-artwork-card__category">
                                        <?php echo esc_html($product_category); ?>
                                    </span>

                                    <h3>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>

                                </div>


                                <div class="creative-artwork-card__bottom">

                                    <?php if ($price !== '') : ?>

                                        <span class="creative-artwork-card__price">
                                            &#8377;<?php echo esc_html($price); ?>
                                        </span>

                                    <?php else : ?>

                                        <span class="creative-artwork-card__price is-custom">
                                            Custom Enquiry
                                        </span>

                                    <?php endif; ?>

                                    <a href="<?php the_permalink(); ?>"
                                       class="creative-artwork-card__arrow"
                                       aria-label="<?php echo esc_attr('Explore ' . get_the_title()); ?>">
                                        ↗
                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php
                        $index++;
                    endwhile;
                    ?>

                </div>


                <!-- Pagination -->
                <?php if ($products->max_num_pages > 1) : ?>

                    <nav class="creative-gallery-pagination"
                         aria-label="Creations pagination">

                        <?php
                        echo wp_kses_post(paginate_links([
                            'total'     => $products->max_num_pages,
                            'current'   => $paged,
                            'mid_size'  => 2,
                            'prev_text' => '← Previous',
                            'next_text' => 'Next →',
                            'type'      => 'list',
                        ]));
                        ?>

                    </nav>

                <?php endif; ?>

            <?php else : ?>

                <div class="creative-gallery-empty">
                    <span>✳</span>
                    <h3>Something beautiful is in the making.</h3>
                    <p>Our creative collection will be updated soon.</p>
                </div>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </section>


    <!-- Custom Order CTA -->
    <section class="creative-category-cta">
        <div class="container">

            <div class="creative-category-cta__inner">

                <div>
                    <span>HAVE SOMETHING SPECIAL IN MIND?</span>

                    <h2>
                        Your idea. Our creativity.
                        <em>One beautiful creation.</em>
                    </h2>

                    <p>
                        Have a special occasion or a unique idea?
                        Let's create something just for you.
                    </p>
                </div>

                <a href="<?php echo esc_url(home_url('/contact/')); ?>">
                    Request Custom Creation <span>↗</span>
                </a>

            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>
