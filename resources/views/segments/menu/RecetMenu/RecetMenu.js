document.addEventListener('DOMContentLoaded', function () {
    const nav = document.querySelector('#RecetMenu');
    if (!nav) {
        return;
    }
    const toggle = nav.querySelector('.rc-toggle');
    const icon = toggle?.querySelector('i');

    /* Drop down open and close */
    const setOpen = function (open) {
        nav.classList.toggle('show-menu', open);
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        icon?.classList.toggle('ri-menu-line', !open);
        icon?.classList.toggle('ri-close-line', open);
    };

    toggle?.addEventListener('click', function () {
        setOpen(!nav.classList.contains('show-menu'));
    });

    /* Close on outside click or Escape */
    document.addEventListener('click', function (e) {
        if (nav.classList.contains('show-menu') && !nav.contains(e.target)) {
            setOpen(false);
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && nav.classList.contains('show-menu')) {
            setOpen(false);
            toggle?.focus();
        }
    });
});
