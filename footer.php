/**
Site footer template for the Fold and Wrap theme with logo and navigation menu.
*/
<footer class="site-footer">

    <div class="container">

        <div class="footer-main">

            <!-- Brand -->
            <div class="footer-brand">
                <div class="footer-brand__logo">
                    <?php fw_site_branding(); ?>
                </div>

                <p>
                    Creative gifting, thoughtful packaging and
                    handcrafted decorations made to make every
                    occasion special.
                </p>

                <span class="footer-brand__tagline">
                    Made with Love. Wrapped with Joy.
                </span>
            </div>


            <!-- Quick Links -->
            <div class="footer-column">
                <h3>Explore</h3>

                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container'      => 'nav',
                    'container_class'=> 'footer-menu',
                    'fallback_cb'    => false,
                    'depth'          => 1,
                ]);
                ?>
            </div>


            <!-- Product Categories -->
            <div class="footer-column">
                <h3>Our Creations</h3>

                <ul class="footer-links">

                    <?php
                    $footer_categories = get_terms([
                        'taxonomy'   => 'fw_product_category',
                        'hide_empty' => true,
                        'number'     => 5,
                    ]);

                    if (!empty($footer_categories) &&
                        !is_wp_error($footer_categories)) :

                        foreach ($footer_categories as $category) :
                    ?>

                        <li>
                            <a href="<?php echo esc_url(get_term_link($category)); ?>">
                                <?php echo esc_html($category->name); ?>
                            </a>
                        </li>

                    <?php
                        endforeach;
                    endif;
                    ?>

                    <li>
                        <a href="<?php echo esc_url(get_post_type_archive_link('fw_product')); ?>">
                            View All Creations
                        </a>
                    </li>

                </ul>
            </div>


            <!-- Contact -->
            <div class="footer-column footer-contact">
                <h3>Get in Touch</h3>

                <p>
                    Have a gifting idea or a special occasion coming up?
                    We would love to hear from you.
                </p>

                <a href="<?php echo esc_url(home_url('/contact/')); ?>"
                   class="footer-contact__button">
                    Let's Talk <span>↗</span>
                </a>
            </div>

        </div>


        <!-- Bottom Footer -->
        <div class="footer-bottom">

            <p>
                © <?php echo esc_html(wp_date('Y')); ?>
                <?php bloginfo('name'); ?>.
                All Rights Reserved.
            </p>

            <p>Designed with Creativity & Care.</p>

        </div>

    </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
