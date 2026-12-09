<?php
/**
 * Creative Product Category Gallery
 */

get_header();

$term = get_queried_object();

if (!$term || is_wp_error($term)) {
    get_footer();
    return;
}

$paged = max(1, get_query_var('paged'));

$products = new WP_Query([
    'post_type'      => 'fw_product',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'paged'          => $paged,
    'tax_query'      => [
        [
            'taxonomy' => 'fw_product_category',
            'field'    => 'term_id',
            'terms'    => $term->term_id,
        ],
    ],
]);

$categories = get_terms([
    'taxonomy'   => 'fw_product_category',
    'hide_empty' => true,
]);

$term_index = absint($term->term_id) % 4;
$artwork_labels = [
    'Thoughtfully Handcrafted',
    'Made with Love',
    'Creative Expressions',
    'Specially for You',
];

$archive_url = get_post_type_archive_link('fw_product');
?>

<main class="creative-category-page">

    <!-- Creative Hero -->
    <section class="creative-category-hero">
        <div class="container">

            <div class="creative-category-hero__top">
                <div class="creative-breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                    <span>✳</span>
                    <a href="<?php echo esc_url($archive_url); ?>">Creations</a>
                    <span>✳</span>
                    <span><?php echo esc_html($term->name); ?></span>
                </div>

                <span class="creative-hero-number">
                    COLLECTION / <?php echo esc_html(str_pad((string) $term_index, 2, '0', STR_PAD_LEFT)); ?>
                </span>
            </div>

            <div class="creative-category-hero__body">
                <div class="creative-category-hero__text">
                    <span class="creative-eyebrow">
                        <span class="creative-eyebrow__dot"></span>
                        A little creativity goes a long way
                    </span>

                    <h1>
                        <?php echo esc_html($term->name); ?><span>.</span>
                    </h1>

                    <div class="creative-category-description">
                        <?php if ($term->description) : ?>
                            <?php echo wp_kses_post(wpautop($term->description)); ?>
                        <?php else : ?>
                            <p>
                                Discover thoughtful handmade creations,
                                crafted with imagination, care and a love
                                for beautiful details.
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="creative-category-hero__meta">
                        <span><?php echo esc_html($products->found_posts); ?> Creations</span>
                        <span class="creative-meta-divider"></span>
                        <span>Made to make moments special</span>
                    </div>
                </div>

                <div class="creative-category-hero__art">
                    <div class="creative-art-circle creative-art-circle--one"></div>
                    <div class="creative-art-circle creative-art-circle--two"></div>
                    <span class="creative-art-star">✳</span>
                    <span class="creative-art-caption">CREATE<br>WITH LOVE</span>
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
                    <a href="<?php echo esc_url($archive_url); ?>"
                       class="creative-category-pill">
                        All Creations <span>↗</span>
                    </a>

                    <?php if (!is_wp_error($categories)) : ?>
                        <?php foreach ($categories as $category) : ?>
                            <a href="<?php echo esc_url(get_term_link($category)); ?>"
                               class="creative-category-pill <?php echo $category->term_id === $term->term_id ? 'is-active' : ''; ?>"
                               <?php echo $category->term_id === $term->term_id ? 'aria-current="page"' : ''; ?>>
                                <?php echo esc_html($category->name); ?>
                                <?php if ($category->term_id === $term->term_id) : ?>
                                    <span>✳</span>
                                <?php endif; ?>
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
                    <span class="creative-eyebrow">THE COLLECTION</span>
                    <h2>Little things. <em>Big impressions.</em></h2>
                </div>

                <span class="creative-gallery-count">
                    <?php echo esc_html(str_pad((string) $products->found_posts, 2, '0', STR_PAD_LEFT)); ?>
                    / CREATIONS
                </span>
            </div>


            <?php if ($products->have_posts()) : ?>

                <div class="creative-artwork-grid">

                    <?php
                    $index = 0;

                    while ($products->have_posts()) :
                        $products->the_post();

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

                        $gallery = is_array($gallery) ? array_filter(array_map('absint', $gallery)) : [];

                        $image_id = !empty($gallery)
                            ? reset($gallery)
                            : get_post_thumbnail_id();

                        $has_video = get_post_meta(
                            get_the_ID(),
                            '_fw_product_video',
                            true
                        );

                        $gallery_images = !empty($gallery)
                            ? $gallery
                            : ($image_id ? [$image_id] : []);

                        $image_urls = [];

                        foreach ($gallery_images as $gallery_image_id) {
                            $gallery_image_url = wp_get_attachment_image_url(
                                $gallery_image_id,
                                'large'
                            );

                            if ($gallery_image_url) {
                                $image_urls[] = $gallery_image_url;
                            }
                        }

                        $card_label = $artwork_labels[$index % count($artwork_labels)];
                        $card_class = ($index % 5 === 0) ? 'is-featured-artwork' : '';
                    ?>

                        <article class="creative-artwork-card <?php echo esc_attr($card_class); ?>">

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
                                    data-product-id="<?php echo esc_attr(get_the_ID()); ?>"
                                    aria-label="<?php echo esc_attr('Quick view ' . get_the_title()); ?>">
                                    Quick View <span>↗</span>
                                </button>

                            </div>


                            <div class="creative-artwork-card__details">

                                <div class="creative-artwork-card__title">
                                    <span class="creative-artwork-card__category">
                                        <?php echo esc_html($term->name); ?>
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
                    <nav class="creative-gallery-pagination" aria-label="Gallery pagination">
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
                    <p>There are no creations in this collection just yet.</p>
                    <a href="<?php echo esc_url($archive_url); ?>">
                        Explore all creations ↗
                    </a>
                </div>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </section>


    <!-- Closing CTA -->
    <section class="creative-category-cta">
        <div class="container">
            <div class="creative-category-cta__inner">
                <div>
                    <span>HAVE AN IDEA IN MIND?</span>
                    <h2>Let's make something <em>beautiful.</em></h2>
                    <p>Tell us about your occasion and let's create something special together.</p>
                </div>

                <a href="<?php echo esc_url(home_url('/contact/')); ?>">
                    Let's Create Together <span>↗</span>
                </a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
