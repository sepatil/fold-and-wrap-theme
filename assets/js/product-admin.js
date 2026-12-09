jQuery(document).ready(function ($) {

    let galleryFrame;

    const galleryInput = $('#fw_product_gallery');
    const galleryPreview = $('#fw-product-gallery-preview');

    // Upload multiple images
    $('#fw-upload-gallery').on('click', function (e) {

        e.preventDefault();

        if (galleryFrame) {
            galleryFrame.open();
            return;
        }

        galleryFrame = wp.media({
            title: 'Select Product Images',
            button: {
                text: 'Add Images'
            },
            library: {
                type: 'image'
            },
            multiple: true
        });

        galleryFrame.on('select', function () {

            const selection = galleryFrame.state().get('selection');

            const imageIds = [];
            let previewHTML = '';

            selection.each(function (attachment) {

                const image = attachment.toJSON();

                imageIds.push(image.id);

                const thumbnail =
                    image.sizes?.thumbnail?.url || image.url;

                previewHTML += `
                    <div class="fw-gallery-item">
                        <img src="${thumbnail}" alt="">
                    </div>
                `;

            });

            galleryInput.val(imageIds.join(','));
            galleryPreview.html(previewHTML);

        });

        galleryFrame.open();

    });

    // Clear gallery
    $('#fw-clear-gallery').on('click', function (e) {

        e.preventDefault();

        galleryInput.val('');
        galleryPreview.empty();

    });

});
