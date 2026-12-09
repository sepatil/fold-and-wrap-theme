
<section class="home-section home-section--videos video-section" id="creative-videos">
    <div class="container">

        <div class="home-section-heading home-section-heading--split">
            <div>
                <span class="home-section-eyebrow">A little inspiration</span>
                <h2>Watch, learn and <span>create with us.</span></h2>
            </div>

            <p>
                Discover craft ideas, handmade details and creative
                inspiration for your next celebration.
            </p>
        </div>

        <?php
        $videos = new WP_Query([
            'post_type'           => 'post',
            'posts_per_page'      => 3,
            'post_status'         => 'publish',
            'category_name'       => 'video-tutorials',
            'ignore_sticky_posts' => true,
        ]);
        ?>

        <?php if ($videos->have_posts()) : ?>
            <div class="video-showcase-grid">

                <?php
                $video_index = 0;

                while ($videos->have_posts()) :
                    $videos->the_post();

                    $video_index++;
                    $video_url = get_permalink();
                    $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'large');
                ?>

                    <?php if (1 === $video_index) : ?>
                        <article class="video-showcase-featured">

                            <a href="<?php echo esc_url($video_url); ?>"
                               class="video-showcase-featured__image"
                               aria-label="<?php echo esc_attr('Watch ' . get_the_title()); ?>">

                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large', [
                                        'loading' => 'lazy',
                                    ]); ?>
                                <?php else : ?>
                                    <span class="video-showcase-placeholder">
                                        <span class="video-showcase-placeholder__icon">✿</span>
                                        <span>Fold &amp; Wrap</span>
                                    </span>
                                <?php endif; ?>

                                <span class="video-showcase-play">
                                    <span aria-hidden="true">▶</span>
                                </span>

                                <span class="video-showcase-featured__label">
                                    Featured Video
                                </span>
                            </a>

                            <div class="video-showcase-featured__content">
                                <span class="video-showcase-meta">
                                    <span>Creative Tutorial</span>
                                    <span>·</span>
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                        <?php echo esc_html(get_the_date('M j, Y')); ?>
                                    </time>
                                </span>

                                <h3>
                                    <a href="<?php echo esc_url($video_url); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <p>
                                    <?php
                                    echo esc_html(
                                        wp_trim_words(
                                            get_the_excerpt() ?: get_the_content(),
                                            24,
                                            '...'
                                        )
                                    );
                                    ?>
                                </p>

                                <a href="<?php echo esc_url($video_url); ?>"
                                   class="video-showcase-link">
                                    Watch this video <span>↗</span>
                                </a>
                            </div>
                        </article>

                    <?php else : ?>

                        <article class="video-showcase-card">

                            <a href="<?php echo esc_url($video_url); ?>"
                               class="video-showcase-card__image"
                               aria-label="<?php echo esc_attr('Watch ' . get_the_title()); ?>">

                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large', [
                                        'loading' => 'lazy',
                                    ]); ?>
                                <?php else : ?>
                                    <span class="video-showcase-placeholder">
                                        <span class="video-showcase-placeholder__icon">✿</span>
                                        <span>Fold &amp; Wrap</span>
                                    </span>
                                <?php endif; ?>

                                <span class="video-showcase-play video-showcase-play--small">
                                    <span aria-hidden="true">▶</span>
                                </span>
                            </a>

                            <div class="video-showcase-card__content">
                                <span class="video-showcase-meta">
                                    <?php echo esc_html(get_the_date('M j, Y')); ?>
                                </span>

                                <h3>
                                    <a href="<?php echo esc_url($video_url); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <a href="<?php echo esc_url($video_url); ?>"
                                   class="video-showcase-link">
                                    Watch Video <span>↗</span>
                                </a>
                            </div>

                        </article>

                    <?php endif; ?>

                <?php endwhile; ?>

            </div>

        <?php else : ?>

            <div class="video-showcase-empty">
                <span>✿</span>
                <h3>Something creative is coming soon.</h3>
                <p>Our latest craft videos will appear here.</p>
            </div>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>
</section>
