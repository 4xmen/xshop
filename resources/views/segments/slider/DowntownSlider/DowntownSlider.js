import {tns} from "tiny-slider/src/tiny-slider";

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.DowntownSlider').forEach(function (root) {
        const track = root.querySelector('.dt-track');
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
            autoHeight: true,
            autoplay: many && !still,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            autoplayButtonOutput: false,
            mouseDrag: many,
            touch: many,
        });

        /* Counter follows the active slide */
        const current = root.querySelector('.dt-current');
        const sync = function () {
            if (current) {
                current.textContent = String(slider.getInfo().displayIndex).padStart(2, '0');
            }
        };
        slider.events.on('indexChanged', sync);
        sync();

        root.querySelector('.dt-prev')?.addEventListener('click', function () {
            slider.goTo('prev');
        });
        root.querySelector('.dt-next')?.addEventListener('click', function () {
            slider.goTo('next');
        });
    });
});
