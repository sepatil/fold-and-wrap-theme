
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function fold_wrap_enqueue_assets() {

    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();

    $hot_file = $theme_dir . '/hot';

    // Development mode
    if ( file_exists( $hot_file ) ) {

        $dev_server = trim(
            file_get_contents( $hot_file )
        );

        wp_enqueue_script(
            'fold-wrap-vite-client',
            $dev_server . '/@vite/client',
            array(),
            null,
            false
        );

        wp_enqueue_script(
            'fold-wrap-main',
            $dev_server . '/assets/js/main.js',
            array(),
            null,
            true
        );

        add_filter(
            'script_loader_tag',
            'fold_wrap_vite_module',
            10,
            3
        );

        return;
    }

    // Production mode
    $manifest_file = $theme_dir . '/dist/.vite/manifest.json';

    if ( ! file_exists( $manifest_file ) ) {
        return;
    }

    $manifest = json_decode(
        file_get_contents( $manifest_file ),
        true
    );

    $entry = $manifest['assets/js/main.js'] ?? null;

    if ( ! $entry ) {
        return;
    }

    foreach ( $entry['css'] ?? array() as $index => $css ) {

        wp_enqueue_style(
            'fold-wrap-style-' . $index,
            $theme_uri . '/dist/' . $css,
            array(),
            '1.0.0'
        );

    }

    wp_enqueue_script(
        'fold-wrap-main',
        $theme_uri . '/dist/' . $entry['file'],
        array(),
        '1.0.0',
        true
    );

    add_filter(
        'script_loader_tag',
        'fold_wrap_vite_module',
        10,
        3
    );

}

add_action(
    'wp_enqueue_scripts',
    'fold_wrap_enqueue_assets'
);

function fold_wrap_vite_module(
    $tag,
    $handle,
    $src
) {

    if (
        in_array(
            $handle,
            array(
                'fold-wrap-main',
                'fold-wrap-vite-client'
            ),
            true
        )
    ) {

        return '<script type="module" src="' .
            esc_url( $src ) .
            '"></script>';
    }

    return $tag;
}
/**
 * Product admin media uploader.
 */
function fw_product_admin_scripts($hook) {

    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'fw_product') {
        return;
    }

    wp_enqueue_media();

    wp_enqueue_script(
        'fw-product-admin',
        get_template_directory_uri() . '/assets/js/product-admin.js',
        array('jquery', 'media-editor'),
        wp_get_theme()->get('Version'),
        true
    );
}

add_action(
    'admin_enqueue_scripts',
    'fw_product_admin_scripts'
);
