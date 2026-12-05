document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.AuthorSlider').forEach(function (root) {
        const rail = root.querySelector('.aus-rail');
        const prev = root.querySelector('.aus-prev');
        const next = root.querySelector('.aus-next');
        if (!rail || !prev || !next) {
            return;
        }

        /* Scroll one slide at a time, mirrored in RTL */
        const step = function (dir) {
            const rtl = getComputedStyle(rail).direction === 'rtl';
            rail.scrollBy({left: rail.clientWidth * dir * (rtl ? -1 : 1)});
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
            root.querySelector('.aus-arrows').classList.toggle('is-hidden', max < 2);
            prev.disabled = pos < 2;
            next.disabled = pos > max - 2;
        };
        rail.addEventListener('scroll', sync, {passive: true});
        new ResizeObserver(sync).observe(rail);
        sync();
    });
});
