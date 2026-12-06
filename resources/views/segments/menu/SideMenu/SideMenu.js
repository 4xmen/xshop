document.addEventListener('DOMContentLoaded', function () {
    const nav = document.querySelector('#SideMenu');
    if (!nav) {
        return;
    }
    const toggle = nav.querySelector('.sm-toggle');
    const icon = toggle?.querySelector('i');

    /* Mark the link of the current page */
    const clean = function (url) {
        return new URL(url, window.location.origin).pathname.replace(/\/+$/, '');
    };
    const here = clean(window.location.href);
    nav.querySelectorAll('.sm-links li').forEach(function (li) {
        const link = li.querySelector('a');
        if (link && clean(link.getAttribute('href')) === here) {
            li.classList.add('current-page');
            link.setAttribute('aria-current', 'page');
        }
    });

    /* Drop down on small screens */
    const setOpen = function (open) {
        nav.classList.toggle('is-open', open);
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
});
