document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.MainCategoriesSlider').forEach(function (root) {
        const rail = root.querySelector('.mcs-rail');
        const prev = root.querySelector('.mcs-prev');
        const next = root.querySelector('.mcs-next');
        if (!rail || !prev || !next) {
            return;
        }

        /* Scroll one tile at a time, mirrored in RTL */
        const step = function (dir) {
            const item = rail.querySelector('.mcs-item');
            const gap = parseFloat(getComputedStyle(rail).columnGap) || 0;
            const size = item ? item.getBoundingClientRect().width + gap : rail.clientWidth;
            const rtl = getComputedStyle(rail).direction === 'rtl';
            rail.scrollBy({left: size * dir * (rtl ? -1 : 1)});
        };
        prev.addEventListener('click', function () {
            step(-1);
        });
        next.addEventListener('click', function () {
            step(1);
        });

        /* Disable arrows at the ends, hide them when nothing overflows */
        const sync = function () {
            const max = rail.scrollWidth - rail.clientWidth;
            const pos = Math.abs(rail.scrollLeft);
            root.querySelector('.mcs-arrows').classList.toggle('is-hidden', max < 2);
            prev.disabled = pos < 2;
            next.disabled = pos > max - 2;
        };
        rail.addEventListener('scroll', sync, {passive: true});
        new ResizeObserver(sync).observe(rail);
        sync();
    });
});
