
document.addEventListener('DOMContentLoaded', () => {

    const modal = document.querySelector('#product-quick-view');

    if (!modal) {
        console.error('Fold & Wrap: Quick View modal not found.');
        return;
    }

    const dialog = modal.querySelector('.quick-view__dialog');
    const mainImage = modal.querySelector('.quick-view__image');
    const thumbnails = modal.querySelector('.quick-view__thumbnails');
    const videoArea = modal.querySelector('.quick-view__video');

    const title = modal.querySelector('#quick-view-title');
    const price = modal.querySelector('.quick-view__price');
    const description = modal.querySelector('.quick-view__description');
    const detailsLink = modal.querySelector('.quick-view__details-link');

    if (
        !dialog ||
        !mainImage ||
        !thumbnails ||
        !title ||
        !price ||
        !description ||
        !detailsLink
    ) {
        console.error('Fold & Wrap: Quick View modal markup is incomplete.');
        return;
    }

    let previousFocus = null;

    // --------------------------------
    // Open Quick View
    // --------------------------------

    function openQuickView(button) {

        const card = button.closest('.product-card');

        if (!card) {
            console.error('Fold & Wrap: Product card not found.');
            return;
        }

        previousFocus = button;

        title.textContent = button.dataset.title || '';

        description.textContent =
            button.dataset.description || '';

        const productPrice = button.dataset.price || '';

        price.textContent = productPrice
            ? `₹${productPrice}`
            : 'Made to order';

        detailsLink.href = button.dataset.url || '#';

        // Load product images.
        let images = [];

        try {
            images = JSON.parse(button.dataset.images || '[]');
        } catch (error) {
            console.error('Invalid product gallery data:', error);
        }

        thumbnails.replaceChildren();

        if (images.length > 0) {

            mainImage.src = images[0];
            mainImage.alt = button.dataset.title || 'Product image';

            images.forEach((image, index) => {

                const thumbnail = document.createElement('button');

                thumbnail.type = 'button';
                thumbnail.className = 'quick-view__thumbnail';

                if (index === 0) {
                    thumbnail.classList.add('is-active');
                }

                thumbnail.setAttribute(
                    'aria-label',
                    `View product image ${index + 1}`
                );

                const img = document.createElement('img');

                img.src = image;
                img.alt = '';

                thumbnail.appendChild(img);

                thumbnail.addEventListener('click', () => {

                    mainImage.src = image;

                    thumbnails.querySelectorAll('button').forEach((item) => {
                        item.classList.remove('is-active');
                    });

                    thumbnail.classList.add('is-active');

                });

                thumbnails.appendChild(thumbnail);

            });

        } else {

            mainImage.removeAttribute('src');
            mainImage.alt = 'No product image available';

        }

        // Load product video.
        videoArea.replaceChildren();

        const videoTemplate = card.querySelector(
            '.product-video-template'
        );

        if (videoTemplate) {
            videoArea.appendChild(
                videoTemplate.content.cloneNode(true)
            );
        }

        // Show modal.
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('quick-view-open');

        dialog.focus();
    }


    // --------------------------------
    // Close Quick View
    // --------------------------------

    function closeQuickView() {

        if (!modal.classList.contains('is-open')) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('quick-view-open');

        videoArea.replaceChildren();

        if (previousFocus) {
            previousFocus.focus();
        }

    }


    // --------------------------------
    // Click Events
    // --------------------------------

    document.addEventListener('click', (event) => {

        const quickViewButton = event.target.closest(
            '.product-card__quick-view'
        );

        if (quickViewButton) {

            event.preventDefault();

            openQuickView(quickViewButton);

            return;
        }

        if (event.target.closest('[data-quick-close]')) {

            event.preventDefault();

            closeQuickView();

        }

    });


    // --------------------------------
    // Keyboard Events
    // --------------------------------

    document.addEventListener('keydown', (event) => {

        if (!modal.classList.contains('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeQuickView();
        }

    });


    // --------------------------------
    // Product Gallery Navigation
    // --------------------------------

    document.addEventListener('click', (event) => {

        const nextButton = event.target.closest(
            '.product-gallery__arrow--next'
        );

        const previousButton = event.target.closest(
            '.product-gallery__arrow--prev'
        );

        if (!nextButton && !previousButton) {
            return;
        }

        const gallery = event.target.closest('.product-gallery');

        if (!gallery) return;

        const image = gallery.querySelector('.product-gallery__main');
        const counter = gallery.querySelector('.product-gallery__counter');

        let images = [];

        try {
            images = JSON.parse(gallery.dataset.images || '[]');
        } catch {
            return;
        }

        if (!image || images.length < 2) return;

        let currentIndex = images.indexOf(image.src);

        if (currentIndex < 0) currentIndex = 0;

        if (nextButton) {
            currentIndex = (currentIndex + 1) % images.length;
        } else {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
        }

        image.src = images[currentIndex];

        if (counter) {
            counter.textContent =
                `${currentIndex + 1} / ${images.length}`;
        }

    });
    document.addEventListener('click', (event) => {

        const thumbnail = event.target.closest(
            '.single-product__thumbnail'
        );

        if (!thumbnail) return;

        const mainImage = document.querySelector(
            '#product-main-image'
        );

        if (!mainImage) return;

        mainImage.src = thumbnail.dataset.image;

        document.querySelectorAll('.single-product__thumbnail').forEach((item) => {
            item.classList.remove('is-active');
            item.setAttribute('aria-pressed', 'false');
        });

        thumbnail.classList.add('is-active');
        thumbnail.setAttribute('aria-pressed', 'true');

    });

});
