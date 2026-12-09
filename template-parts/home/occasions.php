
<?php
/**
 * Homepage occasions section.
 */

$occasions = array(
    array(
        'number' => '01',
        'icon'   => '✿',
        'title'  => 'Birthdays',
        'text'   => 'Creative decorations and personalised birthday gifts.',
        'color'  => 'pink',
    ),
    array(
        'number' => '02',
        'icon'   => '♡',
        'title'  => 'Weddings',
        'text'   => 'Beautiful packaging and memorable wedding favours.',
        'color'  => 'teal',
    ),
    array(
        'number' => '03',
        'icon'   => '✧',
        'title'  => 'Festivals',
        'text'   => 'Festive decorations and thoughtful gifting ideas.',
        'color'  => 'gold',
    ),
    array(
        'number' => '04',
        'icon'   => '🎁',
        'title'  => 'Special Moments',
        'text'   => 'Personalised creations for memorable celebrations.',
        'color'  => 'lavender',
    ),
);
?>

<section id="special-occasions"
    class="home-section home-section--occasions">

    <div class="container">

        <div class="occasions-heading">
            <div>
                <span class="eyebrow">CELEBRATE BEAUTIFULLY</span>
                <h2>Every Occasion Deserves
                    <span>Something Special.</span>
                </h2>
            </div>

            <p>
                From little celebrations to grand occasions,
                discover thoughtful handmade creations
                designed to make memories more meaningful.
            </p>
        </div>

        <div class="occasion-grid">

            <?php foreach ( $occasions as $occasion ) : ?>

                <article class="occasion-card occasion-card--<?php
                    echo esc_attr( $occasion['color'] );
                ?>">

                    <div class="occasion-card__top">
                        <span class="occasion-card__icon">
                            <?php echo esc_html( $occasion['icon'] ); ?>
                        </span>

                        <span class="occasion-card__number">
                            <?php echo esc_html( $occasion['number'] ); ?>
                        </span>
                    </div>

                    <h3>
                        <?php echo esc_html( $occasion['title'] ); ?>
                    </h3>

                    <p>
                        <?php echo esc_html( $occasion['text'] ); ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>
