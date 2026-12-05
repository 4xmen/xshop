/* Filter drawer: opens from the toggle, closes on backdrop, close button or Escape */
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('#filter-btn-show');
    const drawer = document.querySelector('#hidden-sidebar');
    if (!toggle || !drawer) {
        return;
    }

    const open = function () {
        drawer.hidden = false;
        requestAnimationFrame(function () {
            drawer.classList.add('is-open');
        });
        toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        drawer.querySelector('.pgh-close').focus();
    };

    const close = function () {
        drawer.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        const done = function () {
            drawer.hidden = true;
        };
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            done();
        } else {
            setTimeout(done, 320);
        }
        toggle.focus();
    };

    toggle.addEventListener('click', open);
    drawer.querySelector('.pgh-close').addEventListener('click', close);
    drawer.addEventListener('click', function (e) {
        if (e.target === drawer) {
            close();
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !drawer.hidden) {
            close();
        }
    });
});
