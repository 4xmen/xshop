const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const format = (value) => Math.round(value).toLocaleString('en-US');

const animate = (el) => {
    const min = parseInt(el.dataset.min, 10) || 0;
    const max = parseInt(el.dataset.max, 10) || 0;
    const duration = 2000;
    const start = performance.now();
    const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = format(min + (max - min) * eased);
        if (progress < 1) {
            requestAnimationFrame(step);
        }
    };
    requestAnimationFrame(step);
};

const mount = (root) => {
    const counters = root.querySelectorAll('.plus-counter[data-max]');
    if (counters.length === 0 || reducedMotion() || !('IntersectionObserver' in window)) {
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target);
                animate(entry.target);
            }
        });
    }, {threshold: 0.4});
    counters.forEach((el) => {
        el.textContent = format(parseInt(el.dataset.min, 10) || 0);
        observer.observe(el);
    });
};

const init = () => document.querySelectorAll('.CounterPlus').forEach(mount);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
