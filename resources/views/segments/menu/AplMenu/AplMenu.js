document.addEventListener('DOMContentLoaded', function () {
    const nav = document.querySelector('#AplMenu');
    if (!nav) {
        return;
    }
    const toggle = nav.querySelector('.apl-toggle');
    const icon = toggle?.querySelector('i');

    /* Drawer open and close */
    const setOpen = function (open) {
        nav.classList.toggle('is-open', open);
        document.documentElement.classList.toggle('apl-locked', open);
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

    /* Focus the search field when the modal opens */
    document.querySelector('#apl-search')?.addEventListener('shown.bs.modal', function () {
        this.querySelector('input')?.focus();
    });

    /* Accordion sub menus in the drawer */
    nav.querySelectorAll('.apl-expand').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const item = btn.closest('.apl-item');
            const open = !item.classList.contains('is-expanded');
            item.classList.toggle('is-expanded', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
});
