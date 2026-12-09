<?php
/**
 * Theme template helper functions.
 *
 * @package FoldAndWrap
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Display the site logo or site name.
 */
function fw_site_branding() {

    if (has_custom_logo()) {
        the_custom_logo();
    } else {
        ?>
        <a class="site-branding__title"
           href="<?php echo esc_url(home_url('/')); ?>">
            <?php bloginfo('name'); ?>
        </a>
        <?php
    }
}

/**
 * Get a product price.
 *
 * @param int $post_id Product post ID.
 * @return string
 */
function fw_get_product_price($post_id = 0) {

    $post_id = $post_id ?: get_the_ID();

    $price = get_post_meta(
        $post_id,
        '_fw_product_price',
        true
    );

    return $price ? $price : 'Made to order';
}

/**
 * Display product featured badge.
 *
 * @param int $post_id Product post ID.
 */
function fw_product_featured_badge($post_id = 0) {

    $post_id = $post_id ?: get_the_ID();

    $is_featured = get_post_meta(
        $post_id,
        '_fw_product_featured',
        true
    );

    if ($is_featured === '1') {
        echo '<span class="product-badge">Featured</span>';
    }
}

/**
 * Get a product category link.
 *
 * @param string $slug Category slug.
 * @return string
 */
function fw_get_product_category_link($slug) {

    $term = get_term_by(
        'slug',
        sanitize_title($slug),
        'fw_product_category'
    );

    if (!$term || is_wp_error($term)) {
        return get_post_type_archive_link('fw_product');
    }

    $link = get_term_link($term);

    return is_wp_error($link)
        ? get_post_type_archive_link('fw_product')
        : $link;
}

/**
 * Display post reading date.
 */
function fw_post_date() {
    echo '<time datetime="' . esc_attr(get_the_date('c')) . '">';
    echo esc_html(get_the_date());
    echo '</time>';
}

/**
 * Generate WhatsApp enquiry URL for a product.
 */
function fw_get_whatsapp_enquiry_url($product_id = 0) {

    // Replace with your WhatsApp number:
    // Country code + number, digits only.
    $whatsapp_number = '91XXXXXXXXXX';

    $product_id = $product_id ?: get_the_ID();

    $product_name = get_the_title($product_id);
    $product_url  = get_permalink($product_id);

    $message = sprintf(
        'Hello! I am interested in this creation: %s. Please share more details. Product link: %s',
        $product_name,
        $product_url
    );

    return 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode($message);
}
