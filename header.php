<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>


<header class="site-header" id="site-header">
    <div class="container">
        <div class="header-inner">

            <!-- Original Logo top branding before menu -->
            <div class="site-branding">
                <?php fw_site_branding(); ?>
            </div>

            <!-- Top menu Navigation -->
            <nav class="primary-navigation" id="primary-navigation">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'primary-navigation__list',
                    'fallback_cb'    => false,
                ]);
                ?>
            </nav>

            <!-- Enquiry Button -->
            <div class="header-action">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>"
                   class="btn btn-header-enquiry">
                    Let's Connect <span>↗</span>
                </a>
            </div>

            <!-- Mobile Toggle -->
            <button class="menu-toggle"
                    type="button"
                    aria-label="Open navigation"
                    aria-expanded="false"
                    aria-controls="primary-navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>
    </div>
</header>

<main id="main-content">
