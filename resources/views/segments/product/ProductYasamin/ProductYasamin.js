import GLightbox from 'glightbox';

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.ProductYasamin .glightbox')) {
        GLightbox({
            selector: '.ProductYasamin .glightbox',
            loop: false,
            zoomable: true,
        });
    }
});
