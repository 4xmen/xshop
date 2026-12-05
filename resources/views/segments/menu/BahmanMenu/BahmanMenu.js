document.addEventListener('DOMContentLoaded', function () {
    const menu = document.querySelector('.BahmanMenu');
    if (!menu) {
        return;
    }
    const toggle = menu.querySelector('.bm-toggle');

    /* Drawer open and close */
    const setOpen = function (open) {
        menu.classList.toggle('is-open', open);
        document.documentElement.classList.toggle('bm-locked', open);
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            menu.querySelector('.bm-close')?.focus();
        }
    };

    toggle?.addEventListener('click', function () {
        setOpen(true);
    });
    menu.querySelector('.bm-close')?.addEventListener('click', function () {
        setOpen(false);
        toggle?.focus();
    });
    menu.querySelector('.bm-backdrop')?.addEventListener('click', function () {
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
    menu.querySelectorAll('.bm-expand').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const item = btn.closest('.bm-item');
            const open = !item.classList.contains('is-expanded');
            item.classList.toggle('is-expanded', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
});
