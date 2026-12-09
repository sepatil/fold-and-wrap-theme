<?php
/**
 * Fold and Wrap theme setup and assets. fold-and-wrap-theme
 *
 * @package Fold_And_Wrap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FOLD_WRAP_VERSION', '1.0.0' );
define( 'FOLD_WRAP_DIR', get_template_directory() );
define( 'FOLD_WRAP_URI', get_template_directory_uri() );

require_once get_template_directory() . '/inc/theme-setup.php';
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/template-functions.php';
require_once get_template_directory() . '/inc/contact-form.php';


/**
 * Theme supports and navigation.
 */
function fold_wrap_setup() {
	load_theme_textdomain( 'fold-and-wrap', FOLD_WRAP_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 300,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'fold-and-wrap' ),
		'footer'  => __( 'Footer Menu', 'fold-and-wrap' ),
	) );
}
add_action( 'after_setup_theme', 'fold_wrap_setup' );

/**
 * Content width.
 */
function fold_wrap_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'fold_wrap_content_width', 1200 );
}
add_action( 'after_setup_theme', 'fold_wrap_content_width', 0 );



/**
 * Add type="module" to Vite's JavaScript entry.
 */
function fold_wrap_vite_module_script( $tag, $handle, $src ) {
	if ( in_array( $handle, array( 'fold-wrap-app', 'fold-wrap-vite-client' ), true ) ) {
		return '<script type="module" src="' . esc_url( $src ) . '"></script>';
	}
	return $tag;
}

/**
 * Add a lightweight body class for styling hooks.
 */
function fold_wrap_body_classes( $classes ) {
	$classes[] = 'fold-wrap-theme';
	return $classes;
}
add_filter( 'body_class', 'fold_wrap_body_classes' );

/**
 * Hide WordPress admin bar on the frontend.
 */
add_filter('show_admin_bar', '__return_false');
