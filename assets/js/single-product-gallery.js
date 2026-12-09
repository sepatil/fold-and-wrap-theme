
document.addEventListener('click', (event) => {

    const thumbnail = event.target.closest(
        '.single-product__thumbnail'
    );

    if (!thumbnail) return;

    const gallery = thumbnail.closest('.single-product__gallery');

    if (!gallery) return;

    const mainImage = gallery.querySelector(
        '#product-main-image'
    );

    if (!mainImage) return;

    const imageUrl = thumbnail.dataset.image;
    const imageSrcset = thumbnail.dataset.srcset || '';
    const imageSizes = thumbnail.dataset.sizes || '';

    if (!imageUrl) return;

    // Update the main image.
    mainImage.src = imageUrl;

    // Update responsive image sources.
    if (imageSrcset) {
        mainImage.srcset = imageSrcset;
    } else {
        mainImage.removeAttribute('srcset');
    }

    if (imageSizes) {
        mainImage.sizes = imageSizes;
    } else {
        mainImage.removeAttribute('sizes');
    }

    // Update active thumbnail.
    gallery.querySelectorAll('.single-product__thumbnail').forEach((item) => {

        item.classList.remove('is-active');
        item.setAttribute('aria-pressed', 'false');

    });

    thumbnail.classList.add('is-active');
    thumbnail.setAttribute('aria-pressed', 'true');

});
