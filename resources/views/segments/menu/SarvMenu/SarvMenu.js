document.addEventListener('DOMContentLoaded', function () {
    const menu = document.querySelector('.SarvMenu');
    if (!menu) {
        return;
    }
    const toggle = menu.querySelector('.sv-toggle');

    /* Fixed bar after scrolling */
    const onScroll = function () {
        menu.classList.toggle('fixed', window.scrollY > 100);
    };
    window.addEventListener('scroll', onScroll, {passive: true});
    onScroll();

    /* Drawer open and close */
    const setOpen = function (open) {
        menu.classList.toggle('is-open', open);
        document.documentElement.classList.toggle('sv-locked', open);
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            menu.querySelector('.sv-close')?.focus();
        }
    };

    toggle?.addEventListener('click', function () {
        setOpen(true);
    });
    menu.querySelector('.sv-close')?.addEventListener('click', function () {
        setOpen(false);
        toggle?.focus();
    });
    menu.querySelector('.sv-backdrop')?.addEventListener('click', function () {
        setOpen(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu.classList.contains('is-open')) {
            setOpen(false);
            toggle?.focus();
        }
    });

    window.matchMedia('(min-width: 992px)').addEventListener('change', function (e) {
        if (e.matches) {
            setOpen(false);
        }
    });

    /* Accordion sub menus in the drawer */
    menu.querySelectorAll('.sv-expand').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const item = btn.closest('.sv-item');
            const open = !item.classList.contains('is-expanded');
            item.classList.toggle('is-expanded', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
});
