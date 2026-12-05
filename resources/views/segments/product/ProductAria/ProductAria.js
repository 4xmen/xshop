import GLightbox from 'glightbox';

document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('#ProductAria');
    if (!root) {
        return;
    }

    // Lightbox
    const lightbox = GLightbox({
        selector: '#ProductAria .ar-lb',
        loop: true,
        zoomable: true,
    });
    const main = root.querySelector('#aria-main-img');
    const sources = [...root.querySelectorAll('.ar-lb')];
    main?.addEventListener('click', function (e) {
        e.preventDefault();
        const index = sources.findIndex(a => a.getAttribute('href') === main.getAttribute('href'));
        lightbox.openAt(Math.max(index, 0));
    });

    // Thumbnails
    const thumbs = root.querySelectorAll('.ar-thumb');
    thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            main.setAttribute('href', thumb.dataset.href);
            main.querySelector('img').setAttribute('src', thumb.dataset.href);
            thumbs.forEach(t => t.classList.toggle('is-active', t === thumb));
        });
    });

    // Related rail
    const rail = root.querySelector('.ar-rail');
    root.querySelectorAll('.ar-nav button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const rtl = getComputedStyle(rail).direction === 'rtl' ? -1 : 1;
            rail.scrollBy({left: rail.clientWidth * .8 * btn.dataset.dir * rtl});
        });
    });
});
