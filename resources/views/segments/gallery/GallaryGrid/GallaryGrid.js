import GLightbox from 'glightbox';

const mountGallaryGrid = () => {
    const roots = document.querySelectorAll('.GallaryGrid');
    if (!roots.length) {
        return;
    }

    const lightbox = document.querySelector('.GallaryGrid .glightbox')
        ? GLightbox({
            selector: '.GallaryGrid .glightbox',
            loop: false,
            zoomable: true,
        })
        : null;

    roots.forEach((root) => {
        const main = root.querySelector('.gallary-showcase-main');
        const mainImage = main?.querySelector('img');
        const thumbs = root.querySelectorAll('.gallary-showcase-thumb');
        if (!main || !mainImage || !thumbs.length) {
            return;
        }
        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const src = thumb.dataset.src;
                if (!src) {
                    return;
                }
                mainImage.src = src;
                mainImage.alt = thumb.dataset.alt || '';
                main.href = src;
                if (thumb.dataset.alt) {
                    main.setAttribute('aria-label', thumb.dataset.alt);
                }
                thumbs.forEach((other) => other.removeAttribute('aria-current'));
                thumb.setAttribute('aria-current', 'true');
                lightbox?.reload?.();
            });
        });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountGallaryGrid);
} else {
    mountGallaryGrid();
}
