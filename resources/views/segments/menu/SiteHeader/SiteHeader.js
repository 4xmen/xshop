const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

const ready = function (fn) {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fn);
    } else {
        fn();
    }
};

const visible = function (el) {
    return el.offsetParent !== null || el.getClientRects().length > 0;
};

const setupSubmenus = function (root) {
    const desktopItems = [];
    root.querySelectorAll('[data-sub-toggle]').forEach(function (button) {
        const item = button.closest('li');
        if (!item) {
            return;
        }
        const inDrawer = button.closest('[data-drawer]') !== null;
        const set = function (open) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            item.classList.toggle('is-open', open);
        };
        item.siteHeaderSet = set;
        if (!inDrawer) {
            desktopItems.push(item);
        }
        button.addEventListener('click', function () {
            const open = button.getAttribute('aria-expanded') !== 'true';
            if (open && !inDrawer) {
                desktopItems.forEach(function (other) {
                    if (other !== item) {
                        other.siteHeaderSet(false);
                    }
                });
            }
            set(open);
        });
        item.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && item.classList.contains('is-open')) {
                e.stopPropagation();
                set(false);
                button.focus();
            }
        });
        if (!inDrawer) {
            item.addEventListener('focusout', function (e) {
                if (!item.contains(e.relatedTarget)) {
                    set(false);
                }
            });
        }
    });
    document.addEventListener('click', function (e) {
        desktopItems.forEach(function (item) {
            if (item.classList.contains('is-open') && !item.contains(e.target)) {
                item.siteHeaderSet(false);
            }
        });
    });
};

const setupSearch = function (root) {
    const toggle = root.querySelector('[data-search-toggle]');
    const panel = toggle ? document.getElementById(toggle.getAttribute('aria-controls')) : null;
    if (!toggle || !panel) {
        return;
    }
    const set = function (open, restoreFocus) {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            panel.querySelector('input')?.focus();
        } else if (restoreFocus) {
            toggle.focus();
        }
    };
    toggle.addEventListener('click', function () {
        set(panel.hidden, true);
    });
    panel.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            e.preventDefault();
            set(false, true);
        }
    });
    document.addEventListener('click', function (e) {
        if (!panel.hidden && !panel.contains(e.target) && !toggle.contains(e.target)) {
            set(false, false);
        }
    });
};

const setupDrawer = function (root) {
    const toggle = root.querySelector('[data-drawer-toggle]');
    const drawer = toggle ? document.getElementById(toggle.getAttribute('aria-controls')) : null;
    if (!toggle || !drawer) {
        return;
    }
    const panel = drawer.querySelector('[data-drawer-panel]');
    let lastFocus = null;
    const isOpen = function () {
        return drawer.classList.contains('is-open');
    };
    const close = function (restoreFocus) {
        if (!isOpen()) {
            return;
        }
        drawer.classList.remove('is-open');
        root.classList.remove('has-drawer');
        toggle.setAttribute('aria-expanded', 'false');
        panel?.removeAttribute('role');
        panel?.removeAttribute('aria-modal');
        document.body.style.overflow = '';
        if (restoreFocus) {
            (lastFocus && lastFocus !== document.body && visible(lastFocus) ? lastFocus : toggle).focus();
        }
    };
    const open = function () {
        lastFocus = document.activeElement;
        drawer.classList.add('is-open');
        root.classList.add('has-drawer');
        toggle.setAttribute('aria-expanded', 'true');
        panel?.setAttribute('role', 'dialog');
        panel?.setAttribute('aria-modal', 'true');
        document.body.style.overflow = 'hidden';
        window.requestAnimationFrame(function () {
            const first = Array.from(panel?.querySelectorAll(FOCUSABLE) || []).find(visible);
            (first || panel)?.focus();
        });
    };

    toggle.addEventListener('click', function () {
        isOpen() ? close(true) : open();
    });
    drawer.querySelectorAll('[data-drawer-close]').forEach(function (el) {
        el.addEventListener('click', function () {
            close(true);
        });
    });
    document.addEventListener('keydown', function (e) {
        if (!isOpen()) {
            return;
        }
        if (e.key === 'Escape') {
            e.preventDefault();
            close(true);
            return;
        }
        if (e.key !== 'Tab' || !panel) {
            return;
        }
        const items = Array.from(panel.querySelectorAll(FOCUSABLE)).filter(visible);
        if (items.length === 0) {
            e.preventDefault();
            panel.focus();
            return;
        }
        const first = items[0];
        const last = items[items.length - 1];
        if (!panel.contains(document.activeElement)) {
            e.preventDefault();
            first.focus();
        } else if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    });
    window.matchMedia('(min-width: 992px)').addEventListener('change', function () {
        if (isOpen() && window.getComputedStyle(toggle).display === 'none') {
            close(false);
        }
    });
};

const setupSticky = function (root) {
    if (!root.classList.contains('is-sticky')) {
        return;
    }
    let ticking = false;
    const update = function () {
        ticking = false;
        const top = parseFloat(window.getComputedStyle(root).top) || 0;
        const stuck = window.scrollY > 0 && Math.abs(root.getBoundingClientRect().top - top) < 1;
        root.classList.toggle('is-stuck', stuck);
    };
    window.addEventListener('scroll', function () {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(update);
        }
    }, { passive: true });
    update();
};

ready(function () {
    document.querySelectorAll('.SiteHeader').forEach(function (root) {
        setupSticky(root);
        setupSubmenus(root);
        setupSearch(root);
        setupDrawer(root);
    });
});
