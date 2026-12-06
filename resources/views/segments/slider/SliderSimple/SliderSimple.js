import {tns} from "tiny-slider/src/tiny-slider";

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.SliderSimple').forEach(function (root) {
        const track = root.querySelector('.ss-track');
        if (!track || track.classList.contains('tns-slider') || track.children.length === 0) {
            return;
        }
        const many = track.children.length > 1;
        const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const slider = tns({
            container: track,
            items: 1,
            mode: 'gallery',
            speed: 600,
            controls: false,
            nav: false,
            autoplay: many && !still,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            autoplayButtonOutput: false,
            mouseDrag: many,
            touch: many,
        });

        /* Dots follow the active slide */
        const dots = Array.from(root.querySelectorAll('.ss-dot'));
        const sync = function () {
            const current = slider.getInfo().displayIndex - 1;
            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === current);
                dot.setAttribute('aria-current', i === current ? 'true' : 'false');
            });
        };
        slider.events.on('indexChanged', sync);
        sync();

        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                slider.goTo(i);
            });
        });
        root.querySelector('.ss-prev')?.addEventListener('click', function () {
            slider.goTo('prev');
        });
        root.querySelector('.ss-next')?.addEventListener('click', function () {
            slider.goTo('next');
        });
    });
});
