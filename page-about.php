
<?php
/**
 * Template Name: About Fold & Wrap
 */

get_header();

$creations_url = get_post_type_archive_link('fw_product');
$contact_url   = home_url('/contact/');

if (!$creations_url) {
    $creations_url = home_url('/');
}

$about_image = static function ($filename) {
    return get_theme_file_uri('/assets/images/about/' . $filename);
};
?>

<main id="primary" class="site-main about-page">

    <!-- HERO -->
    <section class="about-hero">
        <div class="container">
            <div class="about-hero__grid">

                <div class="about-hero__content">
                    <span class="about-eyebrow">
                        <span></span>
                        THE STORY BEHIND FOLD & WRAP
                    </span>

                    <h1>
                        Thoughtfully Created.
                        <span>Beautifully Wrapped.</span>
                    </h1>

                    <p>
                        We believe every little detail makes a celebration
                        special. From handmade gift hampers to creative
                        packaging and decorations, we bring thoughtful ideas
                        to life with creativity and care.
                    </p>

                    <div class="about-hero__actions">
                        <a href="<?php echo esc_url($creations_url); ?>"
                           class="about-btn about-btn--primary">
                            Explore Our Creations
                            <span aria-hidden="true">↗</span>
                        </a>

                        <a href="<?php echo esc_url($contact_url); ?>"
                           class="about-btn about-btn--outline">
                            Let's Create Together
                        </a>
                    </div>

                    <div class="about-hero__note">
                        <span class="about-hero__note-icon">✦</span>
                        <span>Made with creativity, care and a personal touch.</span>
                    </div>
                </div>

                <div class="about-hero__visual">
                    <div class="about-hero__image-main">
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('/assets/images/about-hero.png')) ?>"
                            alt="Beautiful handmade gift hamper with creative wrapping"
                            fetchpriority="high"
                        >
                    </div>

                    <div class="about-hero__floating-card">
                        <span class="about-hero__floating-icon">✿</span>
                        <div>
                            <strong>Made with care</strong>
                            <small>Special in every detail</small>
                        </div>
                    </div>

                    <span class="about-hero__decoration about-hero__decoration--one">✳</span>
                    <span class="about-hero__decoration about-hero__decoration--two">✦</span>
                </div>

            </div>
        </div>
    </section>


    <!-- INTRODUCTION -->
    <section class="about-intro section-space">
        <div class="container">
            <div class="about-intro__inner">

                <span class="about-eyebrow">
                    A LITTLE ABOUT US
                </span>

                <h2>
                    More Than Just a Gift.
                    <span>It's a Thoughtful Experience.</span>
                </h2>

                <p>
                    Fold & Wrap is a creative handmade gifting and decoration
                    brand focused on making ordinary moments feel special.
                    We bring together creative ideas, thoughtful presentation
                    and attention to detail to create gifts and decorative
                    pieces for different occasions.
                </p>

                <p>
                    Whether you are looking for a personalised gift hamper,
                    handmade paper envelopes, beautiful packaging, festive
                    decorations or birthday return gifts, our aim is to help
                    you celebrate in your own unique way.
                </p>

                <a href="<?php echo esc_url($creations_url); ?>"
                   class="about-text-link">
                    Discover what we create <span>↗</span>
                </a>

            </div>
        </div>
    </section>


    <!-- WHAT WE CREATE -->
    <section class="about-creations section-space">
        <div class="container">

            <div class="about-section-heading">
                <div>
                    <span class="about-eyebrow">OUR CREATIVE WORLD</span>
                    <h2>Little Details. <span>Beautiful Creations.</span></h2>
                </div>

                <p>
                    Explore our handmade gifting, packaging and decoration
                    ideas, created for meaningful moments.
                </p>
            </div>

            <div class="about-creation-grid">

                <a href="<?php echo esc_url($creations_url); ?>"
                   class="about-creation-card about-creation-card--pink">
                    <div class="about-creation-card__image">
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('/assets/images/about-hero.png')) ?>"
                            alt="Handmade gift hampers"
                            loading="lazy"
                        >
                        <span class="about-creation-card__number">01</span>
                    </div>
                    <div class="about-creation-card__content">
                        <span>Thoughtful gifting</span>
                        <h3>Gift Hampers</h3>
                        <span class="about-card-arrow">↗</span>
                    </div>
                </a>

                <a href="<?php echo esc_url($creations_url); ?>"
                   class="about-creation-card about-creation-card--yellow">
                    <div class="about-creation-card__image">
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('/assets/images/paper-craft.png')) ?>"
                            alt="Handmade paper crafts and envelopes"
                            loading="lazy"
                        >
                        <span class="about-creation-card__number">02</span>
                    </div>
                    <div class="about-creation-card__content">
                        <span>Creative paper art</span>
                        <h3>Paper Crafts</h3>
                        <span class="about-card-arrow">↗</span>
                    </div>
                </a>

                <a href="<?php echo esc_url($creations_url); ?>"
                   class="about-creation-card about-creation-card--teal">
                    <div class="about-creation-card__image">
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('/assets/images/packaging.png')) ?>"
                            alt="Creative handmade gift packaging"
                            loading="lazy"
                        >
                        <span class="about-creation-card__number">03</span>
                    </div>
                    <div class="about-creation-card__content">
                        <span>Beautiful presentation</span>
                        <h3>Gift Packaging</h3>
                        <span class="about-card-arrow">↗</span>
                    </div>
                </a>

                <a href="<?php echo esc_url($creations_url); ?>"
                   class="about-creation-card about-creation-card--lavender">
                    <div class="about-creation-card__image">
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('/assets/images/decoration.png')) ?>"
                            alt="Handmade festive and birthday decorations"
                            loading="lazy"
                        >
                        <span class="about-creation-card__number">04</span>`
                    </div>
                    <div class="about-creation-card__content">
                        <span>Celebrate creatively</span>
                        <h3>Decorations & Gifts</h3>
                        <span class="about-card-arrow">↗</span>
                    </div>
                </a>

            </div>
        </div>
    </section>


    <!-- BRAND STORY -->
    <section class="about-story section-space">
        <div class="container">
            <div class="about-story__grid">

                <div class="about-story__visual">
                    <img
                        src="<?php echo esc_url(get_theme_file_uri('/assets/images/paper-craft.png')) ?>"
                        alt="Creative handmade paper craft workspace"
                        loading="lazy"
                    >

                    <div class="about-story__stamp">
                        <span>CREATED</span>
                        <strong>WITH</strong>
                        <span>LOVE & CARE</span>
                        <b>✿</b>
                    </div>
                </div>

                <div class="about-story__content">
                    <span class="about-eyebrow">OUR APPROACH</span>

                    <h2>
                        Creativity is in
                        <span>Every Little Detail.</span>
                    </h2>

                    <p>
                        We believe handmade creations carry a special charm.
                        A thoughtful colour combination, a carefully selected
                        ribbon or a personalised detail can make a gift feel
                        truly memorable.
                    </p>

                    <p>
                        That's why we focus on the little things that make
                        every creation feel personal and meaningful.
                    </p>

                    <div class="about-values">

                        <div class="about-value">
                            <span>✦</span>
                            <div>
                                <h3>Creative Ideas</h3>
                                <p>Unique concepts for different occasions.</p>
                            </div>
                        </div>

                        <div class="about-value">
                            <span>♡</span>
                            <div>
                                <h3>Personal Touch</h3>
                                <p>Thoughtful details and customisation.</p>
                            </div>
                        </div>

                        <div class="about-value">
                            <span>✿</span>
                            <div>
                                <h3>Attention to Detail</h3>
                                <p>Careful presentation in every creation.</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- OCCASIONS -->
    <section class="about-occasions section-space">
        <div class="container">

            <div class="about-occasions__heading">
                <span class="about-eyebrow">MADE FOR YOUR MOMENTS</span>
                <h2>Every Occasion Deserves <span>Something Special.</span></h2>
                <p>
                    Add a creative and personal touch to the moments
                    that matter.
                </p>
            </div>

            <div class="about-occasion-list">
                <div class="about-occasion">
                    <span>01</span>
                    <h3>Birthdays</h3>
                    <p>Decorations, return gifts and special surprises.</p>
                    <b>✳</b>
                </div>

                <div class="about-occasion">
                    <span>02</span>
                    <h3>Festivals</h3>
                    <p>Festive gifting, diyas and decorative creations.</p>
                    <b>✦</b>
                </div>

                <div class="about-occasion">
                    <span>03</span>
                    <h3>Weddings</h3>
                    <p>Thoughtful gifting and creative packaging ideas.</p>
                    <b>❀</b>
                </div>

                <div class="about-occasion">
                    <span>04</span>
                    <h3>Special Moments</h3>
                    <p>Personalised gifts for meaningful celebrations.</p>
                    <b>♡</b>
                </div>
            </div>

        </div>
    </section>


    <!-- PROCESS -->
    <section class="about-process section-space">
        <div class="container">
            <div class="about-process__grid">

                <div class="about-process__content">
                    <span class="about-eyebrow">FROM IDEA TO CREATION</span>

                    <h2>
                        Your Idea.
                        <span>Our Creative Touch.</span>
                    </h2>

                    <p>
                        Every special creation begins with an idea.
                        Share what you have in mind and let's explore
                        a creative way to bring it to life.
                    </p>

                    <a href="<?php echo esc_url($contact_url); ?>"
                       class="about-btn about-btn--primary">
                        Discuss Your Idea <span>↗</span>
                    </a>
                </div>

                <div class="about-process__image">
                    <img
                        src="<?php echo esc_url(get_theme_file_uri('/assets/images/decoration.png')) ?>"
                        alt="Handmade gift being carefully prepared"
                        loading="lazy"
                    >
                </div>

            </div>
        </div>
    </section>


    <!-- FINAL CTA -->
    <section class="about-cta">
        <div class="container">
            <div class="about-cta__inner">

                <span class="about-cta__flower">✿</span>

                <span class="about-eyebrow">LET'S MAKE SOMETHING SPECIAL</span>

                <h2>
                    Have an Idea in Mind?
                    <span>Let's Create It Together.</span>
                </h2>

                <p>
                    From thoughtful gifts to creative decorations,
                    let's add a personal touch to your next celebration.
                </p>

                <div class="about-cta__actions">
                    <a href="<?php echo esc_url($contact_url); ?>"
                       class="about-btn about-btn--white">
                        Start Your Custom Order <span>↗</span>
                    </a>

                    <a href="<?php echo esc_url($creations_url); ?>"
                       class="about-cta__link">
                        Browse All Creations
                    </a>
                </div>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
