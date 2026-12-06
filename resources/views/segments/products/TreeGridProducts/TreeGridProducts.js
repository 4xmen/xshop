import {tns} from "tiny-slider/src/tiny-slider";

document.addEventListener('DOMContentLoaded', function () {
    const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('.TreeGridProducts').forEach(function (root) {

        /* Main row: scroll one card at a time, mirrored in RTL */
        const rail = root.querySelector('.tg-rail');
        const arrows = root.querySelector('.tg-arrows');
        const prev = root.querySelector('.tg-prev');
        const next = root.querySelector('.tg-next');
        if (rail && prev && next) {
            const step = function (dir) {
                const item = rail.querySelector('.tg-item');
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
            const sync = function () {
                const max = rail.scrollWidth - rail.clientWidth;
                const pos = Math.abs(rail.scrollLeft);
                arrows.classList.toggle('is-hidden', max < 2);
                prev.disabled = pos < 2;
                next.disabled = pos > max - 2;
            };
            rail.addEventListener('scroll', sync, {passive: true});
            window.addEventListener('resize', sync);
            sync();
        }

        /* Promo boxes: fade between products */
        root.querySelectorAll('.tg-promo').forEach(function (promo, n) {
            const track = promo.querySelector('.tg-track');
            if (!track || track.classList.contains('tns-slider') || track.children.length < 2) {
                return;
            }
            const slider = tns({
                container: track,
                items: 1,
                mode: 'gallery',
                speed: 500,
                controls: false,
                nav: false,
                autoplay: !still,
                autoplayTimeout: 5000 + n * 1500,
                autoplayHoverPause: true,
                autoplayButtonOutput: false,
                mouseDrag: true,
            });
            const dots = Array.from(promo.querySelectorAll('.tg-dot'));
            const sync = function () {
                const index = slider.getInfo().displayIndex - 1;
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('is-active', i === index);
                    dot.setAttribute('aria-current', i === index ? 'true' : 'false');
                });
            };
            slider.events.on('indexChanged', sync);
            sync();
            dots.forEach(function (dot, i) {
                dot.addEventListener('click', function () {
                    slider.goTo(i);
                });
            });
        });
    });
});
