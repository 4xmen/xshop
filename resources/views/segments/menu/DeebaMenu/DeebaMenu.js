document.addEventListener('DOMContentLoaded', function () {
    const nav = document.querySelector('#DeebaMenu');
    if (!nav) {
        return;
    }
    const toggle = nav.querySelector('.db-toggle');
    const icon = toggle?.querySelector('i');

    /* Solid bar after scrolling past most of the hero */
    const onScroll = function () {
        nav.classList.toggle('active', window.scrollY > window.innerHeight * 0.7);
    };
    window.addEventListener('scroll', onScroll, {passive: true});
    onScroll();

    /* Drawer open and close */
    const setOpen = function (open) {
        nav.classList.toggle('is-open', open);
        nav.classList.toggle('active', open || window.scrollY > window.innerHeight * 0.7);
        document.documentElement.classList.toggle('db-locked', open);
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        icon?.classList.toggle('ri-menu-line', !open);
        icon?.classList.toggle('ri-close-line', open);
    };

    toggle?.addEventListener('click', function () {
        setOpen(!nav.classList.contains('is-open'));
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && nav.classList.contains('is-open')) {
            setOpen(false);
            toggle?.focus();
        }
    });

    window.matchMedia('(min-width: 992px)').addEventListener('change', function (e) {
        if (e.matches) {
            setOpen(false);
        }
    });
});
