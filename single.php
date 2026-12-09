
<?php
/**
 * Single blog post template.
 */

get_header();

while (have_posts()) :
    the_post();

    $categories = get_the_category();
    $primary_category = !empty($categories) ? $categories[0] : null;

    $word_count = str_word_count(
        wp_strip_all_tags(get_the_content())
    );

    $reading_time = max(1, (int) ceil($word_count / 200));
?>

<main id="primary" class="site-main single-blog-page">

    <!-- Article Header -->

<!-- SINGLE POST HERO -->
<section class="single-blog-hero">

    <div class="container">

        <nav class="blog-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span>/</span>
            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/blog/')); ?>">
                Journal
            </a>
            <span>/</span>
            <?php
            $categories = get_the_category();

            if (!empty($categories)) :
            ?>
                <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>">
                    <?php echo esc_html($categories[0]->name); ?>
                </a>
                <span>/</span>
            <?php endif; ?>
            <span><?php the_title(); ?></span>
        </nav>

        <div class="single-blog-hero__inner">

            <div class="single-blog-hero__category">
                <?php
                if (!empty($categories)) :
                    foreach ($categories as $category) :
                ?>
                    <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                        <?php echo esc_html($category->name); ?>
                    </a>
                <?php
                    endforeach;
                endif;
                ?>
            </div>

            <h1><?php the_title(); ?></h1>

            <?php if (has_excerpt()) : ?>
                <p class="single-blog-hero__excerpt">
                    <?php echo esc_html(get_the_excerpt()); ?>
                </p>
            <?php endif; ?>

            <!-- POST META -->
            <div class="single-blog-meta">

                <div class="single-blog-meta__item single-blog-meta__author">

                    <span class="single-blog-meta__icon" aria-hidden="true">
                        <i class="bi bi-person"></i>
                    </span>

                    <span class="single-blog-meta__text">
                        <small>Written by</small>
                        <strong><?php echo esc_html(get_the_author()); ?></strong>
                    </span>

                </div>

                <span class="single-blog-meta__divider"></span>

                <div class="single-blog-meta__item">

                    <span class="single-blog-meta__icon" aria-hidden="true">
                        <i class="bi bi-calendar3"></i>
                    </span>

                    <span class="single-blog-meta__text">
                        <small>Published on</small>
                        <strong>
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date('M j, Y')); ?>
                            </time>
                        </strong>
                    </span>

                </div>

                <span class="single-blog-meta__divider"></span>

                <div class="single-blog-meta__item">

                    <span class="single-blog-meta__icon" aria-hidden="true">
                        <i class="bi bi-clock"></i>
                    </span>

                    <span class="single-blog-meta__text">
                        <small>Reading time</small>
                        <strong>
                            <?php
                            $reading_time = max(
                                1,
                                (int) ceil(
                                    str_word_count(
                                        wp_strip_all_tags(
                                            strip_shortcodes(get_the_content())
                                        )
                                    ) / 200
                                )
                            );

                            printf(
                                esc_html__('%s min read', 'fold-and-wrap'),
                                esc_html($reading_time)
                            );
                            ?>
                        </strong>
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- FEATURED IMAGE -->
<?php if (has_post_thumbnail()) : ?>

    <section class="single-blog-featured-section">

        <div class="container">

            <div class="single-blog-featured">

                <div class="single-blog-featured__image">

                    <?php
                    the_post_thumbnail(
                        'full',
                        array(
                            'class'         => 'single-blog-featured__img',
                            'loading'       => 'eager',
                            'fetchpriority' => 'high',
                            'alt'           => the_title_attribute(array('echo' => false)),
                        )
                    );
                    ?>

                </div>

                <div class="single-blog-featured__caption">
                    <span class="single-blog-featured__caption-icon" aria-hidden="true">
                        ✦
                    </span>

                    <span>
                        A little inspiration from Fold &amp; Wrap
                    </span>
                </div>

                <span class="single-blog-featured__decoration single-blog-featured__decoration--one" aria-hidden="true">✿</span>
                <span class="single-blog-featured__decoration single-blog-featured__decoration--two" aria-hidden="true">✦</span>

            </div>

        </div>

    </section>

<?php endif; ?>


    <!-- Article Layout -->
    <section class="single-blog-content section-space">
        <div class="container">

            <div class="single-blog-layout">

                <article class="single-blog-article">

                    <div class="single-blog-article__body entry-content">
                        <?php the_content(); ?>

                        <?php
                        wp_link_pages([
                            'before' => '<div class="single-blog-pages"><span>Pages:</span>',
                            'after'  => '</div>',
                        ]);
                        ?>
                    </div>


                    <!-- Tags -->
                    <?php
                    $post_tags = get_the_tags();

                    if ($post_tags) :
                    ?>
                        <div class="single-blog-tags">
                            <strong>Explore Tags:</strong>

                            <?php foreach ($post_tags as $tag) : ?>
                                <a href="<?php echo esc_url(
                                    get_tag_link($tag->term_id)
                                ); ?>">
                                    <?php echo esc_html($tag->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>


                    <!-- Share Links -->
                    <div class="single-blog-share">
                        <span class="single-blog-share__label">Share this post</span>

                        <div class="single-blog-share__links">

                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode(get_permalink()); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Share on Facebook">
                                <i class="bi bi-facebook" aria-hidden="true"></i>
                            </a>

                            <a href="https://wa.me/?text=<?php echo rawurlencode(get_the_title() . ' ' . get_permalink()); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Share on WhatsApp">
                                <i class="bi bi-whatsapp" aria-hidden="true"></i>
                            </a>

                            <a href="https://twitter.com/intent/tweet?url=<?php echo rawurlencode(get_permalink()); ?>&text=<?php echo rawurlencode(get_the_title()); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Share on X">
                                <i class="bi bi-twitter-x" aria-hidden="true"></i>
                            </a>

                            <a href="mailto:?subject=<?php echo rawurlencode(get_the_title()); ?>&body=<?php echo rawurlencode(get_permalink()); ?>"
                            aria-label="Share through email">
                                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                            </a>

                        </div>
                    </div>


                    <!-- Author Box -->
                    <div class="single-blog-author">
                        <div class="single-blog-author__avatar">
                            <?php echo get_avatar(
                                get_the_author_meta('ID'),
                                90
                            ); ?>
                        </div>

                        <div>
                            <span>ABOUT THE AUTHOR</span>
                            <h3><?php the_author(); ?></h3>
                            <p>
                                <?php
                                $author_description = get_the_author_meta(
                                    'description'
                                );

                                echo $author_description
                                    ? esc_html($author_description)
                                    : esc_html(
                                        'Sharing creative ideas and inspiration from Fold & Wrap.'
                                    );
                                ?>
                            </p>
                        </div>
                    </div>


                    <!-- Previous / Next -->
                    <div class="single-blog-navigation">

                        <div class="single-blog-navigation__item">
                            <?php previous_post_link(
                                '%link',
                                '<span>← Previous Article</span><strong>%title</strong>'
                            ); ?>
                        </div>

                        <div class="single-blog-navigation__item single-blog-navigation__item--next">
                            <?php next_post_link(
                                '%link',
                                '<span>Next Article →</span><strong>%title</strong>'
                            ); ?>
                        </div>

                    </div>


                    <!-- Comments -->
                    <?php if (comments_open() || get_comments_number()) : ?>
                        <div class="single-blog-comments">
                            <?php comments_template(); ?>
                        </div>
                    <?php endif; ?>

                </article>


                <!-- Sidebar -->
                <aside class="single-blog-sidebar">

                    <div class="blog-sidebar-card">
                        <span class="blog-eyebrow">EXPLORE FOLD & WRAP</span>
                        <h3>Love Creative Ideas?</h3>
                        <p>
                            Discover handmade gifts, creative packaging,
                            paper crafts and festive decorations.
                        </p>

                        <a href="<?php echo esc_url(
                            get_post_type_archive_link('fw_product') ?: home_url('/')
                        ); ?>" class="blog-btn">
                            View Creations <span>↗</span>
                        </a>
                    </div>


                    <div class="blog-sidebar-card blog-sidebar-card--categories">
                        <h3>Browse Categories</h3>

                        <ul>
                            <?php
                            $sidebar_categories = get_categories([
                                'hide_empty' => true,
                                'number' => 8,
                            ]);

                            foreach ($sidebar_categories as $category) :
                            ?>
                                <li>
                                    <a href="<?php echo esc_url(
                                        get_category_link($category->term_id)
                                    ); ?>">
                                        <?php echo esc_html($category->name); ?>
                                        <span><?php echo esc_html(
                                            $category->count
                                        ); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                </aside>

            </div>


            <!-- Related Articles -->
            <?php
            if ($primary_category) :

                $related_query = new WP_Query([
                    'post_type' => 'post',
                    'posts_per_page' => 3,
                    'post__not_in' => [get_the_ID()],
                    'cat' => $primary_category->term_id,
                    'ignore_sticky_posts' => true,
                ]);

                if ($related_query->have_posts()) :
            ?>

                <section class="related-articles">
                    <div class="blog-section-heading">
                        <div>
                            <span class="blog-eyebrow">KEEP EXPLORING</span>
                            <h2>More Creative <span>Reads.</span></h2>
                        </div>
                    </div>

                    <div class="blog-grid">
                        <?php while ($related_query->have_posts()) :
                            $related_query->the_post();
                        ?>

                            <article class="blog-card">
                                <a href="<?php the_permalink(); ?>"
                                   class="blog-card__image">

                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('large', [
                                            'loading' => 'lazy',
                                        ]); ?>
                                    <?php else : ?>
                                        <div class="blog-card__placeholder">
                                            <span>Fold & Wrap</span>
                                            <b>✿</b>
                                        </div>
                                    <?php endif; ?>

                                </a>

                                <div class="blog-card__content">
                                    <div class="blog-card__meta">
                                        <?php echo esc_html(
                                            get_the_date('M j, Y')
                                        ); ?>
                                    </div>

                                    <h3>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>

                                    <p>
                                        <?php echo esc_html(
                                            wp_trim_words(
                                                get_the_excerpt(),
                                                18
                                            )
                                        ); ?>
                                    </p>

                                    <a href="<?php the_permalink(); ?>"
                                       class="blog-card__read-more">
                                        Read Article <span>↗</span>
                                    </a>
                                </div>
                            </article>

                        <?php endwhile; ?>
                    </div>
                </section>

            <?php
                endif;
                wp_reset_postdata();
            endif;
            ?>

        </div>
    </section>

</main>

<?php
endwhile;

get_footer();
