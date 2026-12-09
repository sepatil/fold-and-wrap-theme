
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function fold_wrap_register_products() {

    register_post_type('fw_product', array(

        'labels' => array(
            'name'          => 'Craft Products',
            'singular_name' => 'Craft Product',
            'add_new_item'  => 'Add New Creation',
            'edit_item'     => 'Edit Creation',
        ),

        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,

        'menu_icon' => 'dashicons-art',

        'rewrite' => array(
            'slug' => 'creations'
        ),

        'supports' => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt'
        )

    ));

    register_taxonomy(
        'fw_product_category',
        'fw_product',
        array(

            'label'        => 'Product Categories',
            'hierarchical' => true,
            'show_in_rest' => true,

            'rewrite' => array(
                'slug' => 'creation-category'
            )

        )
    );

}

add_action(
    'init',
    'fold_wrap_register_products'
);
/**
 * Product details meta box.
 */
function fw_add_product_meta_box() {

    add_meta_box(
        'fw_product_details',
        'Product Details',
        'fw_render_product_meta_box',
        'fw_product',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fw_add_product_meta_box');


/**
 * Render product details.
 */
function fw_render_product_meta_box($post) {

    wp_nonce_field(
        'fw_save_product_details',
        'fw_product_nonce'
    );

    $price = get_post_meta(
        $post->ID,
        '_fw_product_price',
        true
    );

    $featured = get_post_meta(
        $post->ID,
        '_fw_product_featured',
        true
    );

    $gallery = get_post_meta(
        $post->ID,
        '_fw_product_gallery',
        true
    );

    $video = get_post_meta(
        $post->ID,
        '_fw_product_video',
        true
    );

    $gallery = is_array($gallery) ? $gallery : array();
    ?>

    <div class="fw-product-fields">

        <!-- Product Price -->
        <p>
            <label for="fw_product_price">
                <strong>Product Price (₹)</strong>
            </label>
        </p>

        <input
            type="text"
            id="fw_product_price"
            name="fw_product_price"
            value="<?php echo esc_attr($price); ?>"
            placeholder="Example: 499"
            class="widefat"
        />

        <hr>

        <!-- Featured Product -->
        <p>
            <label>
                <input
                    type="checkbox"
                    name="fw_product_featured"
                    value="1"
                    <?php checked($featured, '1'); ?>
                >
                <strong>Display as Featured Product</strong>
            </label>
        </p>

        <hr>

        <!-- Product Gallery -->
        <p>
            <strong>Product Gallery</strong>
        </p>

        <p>
            Upload multiple product images.
            The first selected image can be used as the main gallery image.
        </p>

        <input
            type="hidden"
            id="fw_product_gallery"
            name="fw_product_gallery"
            value="<?php echo esc_attr(implode(',', $gallery)); ?>"
        >

        <div id="fw-product-gallery-preview">

            <?php foreach ($gallery as $image_id) :

                $image_url = wp_get_attachment_image_url(
                    $image_id,
                    'thumbnail'
                );

                if (!$image_url) {
                    continue;
                }
            ?>

                <div class="fw-gallery-item">
                    <img
                        src="<?php echo esc_url($image_url); ?>"
                        alt=""
                    >
                </div>

            <?php endforeach; ?>

        </div>

        <button
            type="button"
            class="button button-primary"
            id="fw-upload-gallery"
        >
            Select Product Images
        </button>

        <button
            type="button"
            class="button"
            id="fw-clear-gallery"
        >
            Clear Gallery
        </button>

        <hr>

        <!-- Product Video -->
        <p>
            <label for="fw_product_video">
                <strong>Product Video URL</strong>
            </label>
        </p>

        <input
            type="url"
            id="fw_product_video"
            name="fw_product_video"
            value="<?php echo esc_url($video); ?>"
            placeholder="https://www.youtube.com/watch?v=..."
            class="widefat"
        >

        <p class="description">
            Add one YouTube or Vimeo video URL to showcase this product.
        </p>

    </div>

    <?php
}


/**
 * Save product details.
 */
function fw_save_product_details($post_id) {

    if (!isset($_POST['fw_product_nonce'])) {
        return;
    }

    if (!wp_verify_nonce(
        sanitize_text_field(
            wp_unslash($_POST['fw_product_nonce'])
        ),
        'fw_save_product_details'
    )) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Price
    $price = isset($_POST['fw_product_price'])
        ? sanitize_text_field(wp_unslash($_POST['fw_product_price']))
        : '';

    update_post_meta(
        $post_id,
        '_fw_product_price',
        $price
    );

    // Featured status
    if (isset($_POST['fw_product_featured'])) {

        update_post_meta(
            $post_id,
            '_fw_product_featured',
            '1'
        );

    } else {

        delete_post_meta(
            $post_id,
            '_fw_product_featured'
        );
    }

    // Product gallery
    $gallery = isset($_POST['fw_product_gallery'])
        ? explode(',', sanitize_text_field(
            wp_unslash($_POST['fw_product_gallery'])
        ))
        : array();

    $gallery = array_filter(
        array_unique(
            array_map('absint', $gallery)
        )
    );

    update_post_meta(
        $post_id,
        '_fw_product_gallery',
        $gallery
    );

    // Product video URL
    $video = isset($_POST['fw_product_video'])
        ? esc_url_raw(wp_unslash($_POST['fw_product_video']))
        : '';

    update_post_meta(
        $post_id,
        '_fw_product_video',
        $video
    );
}

add_action(
    'save_post_fw_product',
    'fw_save_product_details'
);
