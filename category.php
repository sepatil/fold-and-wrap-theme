
<?php
/**
 * Category Archive Template
 *
 * @package Fold_And_Wrap
 */

get_header();

$category          = get_queried_object();
$category_name     = single_cat_title('', false);
$category_desc     = category_description();
$category_link     = get_category_link($category->term_id);
$category_count    = (int) $category->count;
$current_page      = max(1, get_query_var('paged'));
?>

<main id="primary" class="site-main fw-category-page">

    <!-- Category Hero -->
    <section class="fw-category-hero">
        <div class="fw-category-hero__decor fw-category-hero__decor--circle"></div>
        <div class="fw-category-hero__decor fw-category-hero__decor--shape"></div>

        <div class="container">

            <nav class="fw-category-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <span>/</span>
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/blog/')); ?>">
                    Journal
                </a>
                <span>/</span>
                <span><?php echo esc_html($category_name); ?></span>
            </nav>

            <div class="fw-category-hero__content">

                <span class="fw-category-hero__eyebrow">
                    The Fold &amp; Wrap Journal
                </span>

                <span class="fw-category-hero__icon" aria-hidden="true">
                    ✿
                </span>

                <h1><?php echo esc_html($category_name); ?></h1>

                <?php if ($category_desc) : ?>
                    <div class="fw-category-hero__description">
                        <?php echo wp_kses_post($category_desc); ?>
                    </div>
                <?php else : ?>
                    <p class="fw-category-hero__description">
                        Explore creative ideas, thoughtful inspiration and
                        handmade details from our journal.
                    </p>
                <?php endif; ?>

                <div class="fw-category-hero__count">
                    <span class="fw-category-hero__count-number">
                        <?php echo esc_html($category_count); ?>
                    </span>
                    <span>
                        <?php echo esc_html(_n('Creative article', 'Creative articles', $category_count, 'fold-and-wrap')); ?>
                    </span>
                </div>

            </div>
        </div>
    </section>


    <!-- Category Posts -->
    <section class="fw-category-content">

        <div class="container">

            <div class="fw-category-toolbar">

                <div class="fw-category-toolbar__heading">
                    <span class="fw-category-toolbar__eyebrow">
                        Explore the collection
                    </span>

                    <h2>
                        Ideas in
                        <span><?php echo esc_html($category_name); ?></span>
                    </h2>
                </div>

                <a class="fw-category-toolbar__back"
                   href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/blog/')); ?>">
                    <span aria-hidden="true">←</span>
                    All Journal Articles
                </a>

            </div>


            <?php if (have_posts()) : ?>

                <div class="fw-category-grid">

                    <?php
                    $post_number = 0;

                    while (have_posts()) :
                        the_post();

                        $post_number++;

                        $categories = get_the_category();
                        $post_category = !empty($categories) ? $categories[0] : null;

                        $reading_time = max(
                            1,
                            (int) ceil(str_word_count(wp_strip_all_tags(get_the_content())) / 200)
                        );
                    ?>

                        <article <?php post_class('fw-category-card'); ?>>

                            <a href="<?php the_permalink(); ?>"
                               class="fw-category-card__image"
                               aria-label="<?php echo esc_attr(get_the_title()); ?>">

                                <?php if (has_post_thumbnail()) : ?>

                                    <?php
                                    the_post_thumbnail(
                                        'large',
                                        array(
                                            'loading' => 'lazy',
                                            'alt'     => the_title_attribute(array('echo' => false)),
                                        )
                                    );
                                    ?>

                                <?php else : ?>

                                    <div class="fw-category-card__placeholder">
                                        <span aria-hidden="true">✿</span>
                                        <small>Made with creativity</small>
                                    </div>

                                <?php endif; ?>

                                <span class="fw-category-card__number">
                                    <?php echo esc_html(str_pad((string) $post_number, 2, '0', STR_PAD_LEFT)); ?>
                                </span>

                                <?php if ($post_category) : ?>
                                    <span class="fw-category-card__category">
                                        <?php echo esc_html($post_category->name); ?>
                                    </span>
                                <?php endif; ?>

                            </a>


                            <div class="fw-category-card__content">

                                <div class="fw-category-card__meta">
                                    <span>
                                        <?php echo esc_html(get_the_date('M j, Y')); ?>
                                    </span>

                                    <span class="fw-category-card__meta-dot"></span>

                                    <span>
                                        <?php
                                        printf(
                                            esc_html__('%s min read', 'fold-and-wrap'),
                                            esc_html($reading_time)
                                        );
                                        ?>
                                    </span>
                                </div>


                                <h3>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>


                                <p>
                                    <?php
                                    echo esc_html(
                                        wp_trim_words(
                                            get_the_excerpt(),
                                            23,
                                            '...'
                                        )
                                    );
                                    ?>
                                </p>


                                <a href="<?php the_permalink(); ?>"
                                   class="fw-category-card__link">

                                    <span>Explore Article</span>
                                    <span class="fw-category-card__arrow" aria-hidden="true">↗</span>

                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>


                <!-- Pagination -->
                <nav class="fw-category-pagination" aria-label="Category pagination">

                    <?php
                    the_posts_pagination(
                        array(
                            'mid_size'           => 2,
                            'prev_text'          => '<span aria-hidden="true">←</span> Previous',
                            'next_text'          => 'Next <span aria-hidden="true">→</span>',
                            'screen_reader_text' => __('Browse articles', 'fold-and-wrap'),
                        )
                    );
                    ?>

                </nav>

            <?php else : ?>

                <div class="fw-category-empty">

                    <span aria-hidden="true">✿</span>

                    <h3>Something creative is coming soon!</h3>

                    <p>
                        We are preparing new ideas and inspiration for this category.
                        Please explore our other journal articles in the meantime.
                    </p>

                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/blog/')); ?>">
                        Explore the Journal
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- Closing CTA -->
    <section class="fw-category-cta">

        <div class="container">

            <div class="fw-category-cta__inner">

                <div class="fw-category-cta__art" aria-hidden="true">
                    <span>✿</span>
                    <span>✦</span>
                    <span>♡</span>
                </div>

                <div class="fw-category-cta__content">

                    <span>Inspired by something?</span>

                    <h2>
                        Let's create something
                        <em>beautiful together.</em>
                    </h2>

                    <p>
                        Have a special occasion or a creative idea in mind?
                        Let's turn your thoughts into a handmade creation.
                    </p>

                    <a href="<?php echo esc_url(home_url('/contact/')); ?>">
                        Start Your Custom Order
                        <span aria-hidden="true">↗</span>
                    </a>

                </div>

            </div>

        </div>

    </section>

</main>

<?php get_footer(); ?>
