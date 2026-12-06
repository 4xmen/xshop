import {tns} from "tiny-slider/src/tiny-slider";

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ParallaxSlider').forEach(function (root) {
        const track = root.querySelector('.ps-track');
        if (!track || track.classList.contains('tns-slider') || track.children.length === 0) {
            return;
        }
        const many = track.children.length > 1;
        const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const slider = tns({
            container: track,
            items: 1,
            mode: 'gallery',
            speed: 700,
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
        const dots = Array.from(root.querySelectorAll('.ps-dot'));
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

        if (still) {
            return;
        }

        /* Parallax: background moves slower than the page */
        const layers = Array.from(root.querySelectorAll('.ps-bg'));
        let ticking = false;
        const move = function () {
            ticking = false;
            const rect = root.getBoundingClientRect();
            if (rect.bottom < 0 || rect.top > window.innerHeight) {
                return;
            }
            const shift = (rect.top + rect.height / 2 - window.innerHeight / 2) * -0.15;
            layers.forEach(function (layer) {
                layer.style.transform = 'translate3d(0,' + shift.toFixed(1) + 'px,0)';
            });
        };
        const request = function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(move);
            }
        };
        window.addEventListener('scroll', request, {passive: true});
        window.addEventListener('resize', request);
        move();
    });
});
