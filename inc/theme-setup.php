<?php

function fold_wrap_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('responsive-embeds');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
        'custom-logo', [
            'height'               => 200,
            'width'                => 200,
            'flex-height'          => true,
            'flex-width'           => true,
            'unlink-homepage-logo' => false,
        ],
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'fold-and-wrap'),
        'footer'  => __('Footer Menu', 'fold-and-wrap'),
    ));

}

add_action(
    'after_setup_theme',
    'fold_wrap_theme_setup'
);
