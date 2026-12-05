import GLightbox from 'glightbox';

document.addEventListener('DOMContentLoaded', function () {
    if (!document.querySelector('.GallaryGrid .gg-item')) {
        return;
    }

    // Lightbox
    GLightbox({
        selector: '.GallaryGrid .gg-item',
        loop: true,
        zoomable: true,
    });
});
