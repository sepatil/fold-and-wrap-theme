
<?php
$posts_page_id = (int) get_option('page_for_posts');

$blog_url = $posts_page_id
    ? get_permalink($posts_page_id)
    : home_url('/blog/');

$latest_posts = new WP_Query([
    'post_type'           => 'post',
    'posts_per_page'      => 3,
    'post_status'         => 'publish',
    'ignore_sticky_posts' => true,
]);
?>

<section class="home-section home-section--blog latest-posts-section" id="latest-journal">
    <div class="container">

        <div class="home-section-heading home-section-heading--split">
            <div>
                <span class="home-section-eyebrow">Fresh from our journal</span>
                <h2>Ideas worth <span>sharing.</span></h2>
            </div>

            <p>
                Helpful ideas, creative inspiration and thoughtful tips
                to make your celebrations even more memorable.
            </p>
        </div>

        <?php if ($latest_posts->have_posts()) : ?>

            <div class="journal-showcase-grid">

                <?php
                $post_index = 0;

                while ($latest_posts->have_posts()) :
                    $latest_posts->the_post();
                    $post_index++;

                    $categories = get_the_category();
                    $reading_words = str_word_count(
                        wp_strip_all_tags(get_the_content())
                    );

                    $reading_time = max(
                        1,
                        (int) ceil($reading_words / 200)
                    );
                ?>

                    <article <?php post_class('journal-showcase-card journal-showcase-card--' . $post_index); ?>>

                        <a href="<?php the_permalink(); ?>"
                           class="journal-showcase-card__image"
                           aria-label="<?php echo esc_attr('Read ' . get_the_title()); ?>">

                            <?php if (has_post_thumbnail()) : ?>

                                <?php the_post_thumbnail('large', [
                                    'loading' => 'lazy',
                                ]); ?>

                            <?php else : ?>

                                <span class="journal-showcase-placeholder">
                                    <span>Fold &amp; Wrap</span>
                                    <b>✿</b>
                                </span>

                            <?php endif; ?>

                            <?php if (!empty($categories)) : ?>
                                <span class="journal-showcase-category">
                                    <?php echo esc_html($categories[0]->name); ?>
                                </span>
                            <?php endif; ?>

                            <span class="journal-showcase-image-arrow" aria-hidden="true">
                                ↗
                            </span>

                        </a>

                        <div class="journal-showcase-card__content">

                            <div class="journal-showcase-meta">
                                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                    <?php echo esc_html(get_the_date('M j, Y')); ?>
                                </time>

                                <span>·</span>

                                <span>
                                    <?php echo esc_html($reading_time . ' min read'); ?>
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
                                        get_the_excerpt() ?: get_the_content(),
                                        22,
                                        '...'
                                    )
                                );
                                ?>
                            </p>

                            <a href="<?php the_permalink(); ?>"
                               class="journal-showcase-read">
                                Read Article <span>↗</span>
                            </a>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

            <div class="journal-showcase-footer">
                <a href="<?php echo esc_url($blog_url); ?>"
                   class="creative-outline-button">
                    Explore All Articles <span>↗</span>
                </a>
            </div>

        <?php else : ?>

            <div class="video-showcase-empty">
                <span>✿</span>
                <h3>Our journal is getting ready.</h3>
                <p>Creative ideas and helpful articles will be shared here soon.</p>
            </div>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>
</section>
