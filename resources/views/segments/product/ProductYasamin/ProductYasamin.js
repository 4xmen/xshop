import GLightbox from 'glightbox';

document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('#ProductYasamin');
    if (!root) {
        return;
    }

    // Lightbox
    const lightbox = GLightbox({
        selector: '#ProductYasamin .ys-lb',
        loop: true,
        zoomable: true,
    });
    const sources = [...root.querySelectorAll('.ys-lb')];
    root.querySelectorAll('.ys-shot').forEach(function (shot) {
        shot.addEventListener('click', function (e) {
            e.preventDefault();
            const index = sources.findIndex(a => a.getAttribute('href') === shot.getAttribute('href'));
            lightbox.openAt(Math.max(index, 0));
        });
    });

    // Related rail
    const rail = root.querySelector('.ys-rail');
    root.querySelectorAll('.ys-nav button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const rtl = getComputedStyle(rail).direction === 'rtl' ? -1 : 1;
            rail.scrollBy({left: rail.clientWidth * .8 * btn.dataset.dir * rtl});
        });
    });
});
