import {tns} from "tiny-slider/src/tiny-slider";

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.SamiraProductSlider').forEach(function (root) {
        const track = root.querySelector('.sm-track');
        if (!track || track.classList.contains('tns-slider') || track.children.length === 0) {
            return;
        }
        const many = track.children.length > 1;
        const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const slider = tns({
            container: track,
            items: 1,
            mode: 'gallery',
            speed: 500,
            controls: false,
            nav: false,
            autoHeight: false,
            autoplay: many && !still,
            autoplayTimeout: 7000,
            autoplayHoverPause: true,
            autoplayButtonOutput: false,
            mouseDrag: many,
            touch: many,
        });

        /* Thumbnails and counter follow the active slide */
        const thumbs = Array.from(root.querySelectorAll('.sm-thumb'));
        const current = root.querySelector('.sm-current');
        const sync = function () {
            const index = slider.getInfo().displayIndex - 1;
            thumbs.forEach(function (thumb, i) {
                thumb.classList.toggle('is-active', i === index);
                thumb.setAttribute('aria-current', i === index ? 'true' : 'false');
            });
            if (current) {
                current.textContent = String(index + 1).padStart(2, '0');
            }
        };
        slider.events.on('indexChanged', sync);
        sync();

        thumbs.forEach(function (thumb, i) {
            thumb.addEventListener('click', function () {
                slider.goTo(i);
            });
        });
        root.querySelector('.sm-prev')?.addEventListener('click', function () {
            slider.goTo('prev');
        });
        root.querySelector('.sm-next')?.addEventListener('click', function () {
            slider.goTo('next');
        });
    });
});
