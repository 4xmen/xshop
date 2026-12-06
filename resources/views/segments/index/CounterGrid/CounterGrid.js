/* Count each number up from data-min to data-max once it scrolls into view */
document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('.CounterGrid .grid-counter');
    if (counters.length === 0) {
        return;
    }

    const format = new Intl.NumberFormat('en-US');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const duration = 1800;

    const run = function (el) {
        const max = parseInt(el.getAttribute('data-max'), 10) || 0;
        const min = parseInt(el.getAttribute('data-min'), 10) || 0;
        if (reduce) {
            el.textContent = format.format(max);
            return;
        }
        const start = performance.now();
        const tick = function (now) {
            const t = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = format.format(Math.round(min + (max - min) * eased));
            if (t < 1) {
                requestAnimationFrame(tick);
            }
        };
        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target);
                run(entry.target);
            }
        });
    }, {threshold: .4});
    counters.forEach(function (el) {
        observer.observe(el);
    });
});
