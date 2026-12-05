document.addEventListener('DOMContentLoaded', function () {
    const menu = document.querySelector('.HomayonMenu');
    if (!menu) {
        return;
    }
    const toggle = menu.querySelector('.hm-toggle');

    /* Fixed bar after scrolling */
    const onScroll = function () {
        menu.classList.toggle('fix', window.scrollY > window.innerHeight * 0.2);
    };
    window.addEventListener('scroll', onScroll, {passive: true});
    onScroll();

    /* Drawer open and close */
    const setOpen = function (open) {
        menu.classList.toggle('is-open', open);
        document.documentElement.classList.toggle('hm-locked', open);
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            menu.querySelector('.hm-close')?.focus();
        }
    };

    toggle?.addEventListener('click', function () {
        setOpen(true);
    });
    menu.querySelector('.hm-close')?.addEventListener('click', function () {
        setOpen(false);
        toggle?.focus();
    });
    menu.querySelector('.hm-backdrop')?.addEventListener('click', function () {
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

    /* Focus the search field when the modal opens */
    document.querySelector('#homa-search')?.addEventListener('shown.bs.modal', function () {
        this.querySelector('input')?.focus();
    });

    /* Accordion sub menus in the drawer */
    menu.querySelectorAll('.hm-drawer .hm-expand').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const item = btn.closest('.hm-item');
            const open = !item.classList.contains('is-expanded');
            item.classList.toggle('is-expanded', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
});
