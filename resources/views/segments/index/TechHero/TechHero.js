document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.TechHero').forEach(function (root) {
        const rail = root.querySelector('.thr-rail');
        const thumbs = root.querySelectorAll('.thr-thumb');
        if (!rail || thumbs.length < 2) {
            return;
        }
        const count = thumbs.length;
        const rtl = getComputedStyle(rail).direction === 'rtl';
        let current = 0;

        const go = function (index) {
            current = (index + count) % count;
            rail.scrollTo({left: rail.clientWidth * current * (rtl ? -1 : 1)});
        };

        /* Highlight the thumbnail of the slide in view */
        const sync = function () {
            current = Math.round(Math.abs(rail.scrollLeft) / rail.clientWidth);
            thumbs.forEach(function (thumb, i) {
                thumb.toggleAttribute('aria-current', i === current);
            });
        };
        rail.addEventListener('scroll', sync, {passive: true});

        thumbs.forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                go(parseInt(thumb.dataset.index, 10));
            });
        });

        /* Autoplay every 5s, paused on hover, focus or hidden tab */
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        let paused = false;
        root.addEventListener('mouseenter', function () {
            paused = true;
        });
        root.addEventListener('mouseleave', function () {
            paused = false;
        });
        root.addEventListener('focusin', function () {
            paused = true;
        });
        root.addEventListener('focusout', function () {
            paused = false;
        });
        setInterval(function () {
            if (!paused && !document.hidden) {
                go(current + 1);
            }
        }, 5000);
    });
});
