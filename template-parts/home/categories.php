<?php

$categories = array(
    array(
        'title' => 'Paper Crafts',
        'icon'  => '✿',
        'slug'  => 'paper-crafts',
        'class' => 'pink'
    ),
    array(
        'title' => 'Gift Hampers',
        'icon'  => '🎁',
        'slug'  => 'gift-hampers',
        'class' => 'yellow'
    ),
    array(
        'title' => 'Birthday Decor',
        'icon'  => '✧',
        'slug'  => 'birthday-decor',
        'class' => 'teal'
    ),
    array(
        'title' => 'Return Gifts',
        'icon'  => '♡',
        'slug'  => 'return-gifts',
        'class' => 'lavender'
    )
);

?>

<section id="explore-creations"
    class="home-section home-section--categories category-section">

    <div class="container">

        <div class="section-heading">

            <p class="eyebrow">
                Find your kind of lovely
            </p>

            <h2>
                Made for moments
                <span>that matter.</span>
            </h2>

            <p>
                Little handmade touches for gifting,
                decorating and celebrating.
            </p>

        </div>

        <div class="row g-4">

            <?php foreach ($categories as $category) :

                $term = get_term_by(
                    'slug',
                    $category['slug'],
                    'fw_product_category'
                );

                $link = $term
                    ? get_term_link($term)
                    : get_post_type_archive_link('fw_product');

                ?>

                <div class="col-6 col-lg-3">

                    <a href="<?php echo esc_url($link); ?>"
                       class="category-card category-card--<?php echo esc_attr($category['class']); ?>">

                        <span class="category-card__icon">
                            <?php echo esc_html($category['icon']); ?>
                        </span>

                        <h3>
                            <?php echo esc_html($category['title']); ?>
                        </h3>

                        <span class="category-card__link">
                            Explore collection →
                        </span>

                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>
