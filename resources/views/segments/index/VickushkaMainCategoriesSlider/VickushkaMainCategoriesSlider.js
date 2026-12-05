/* Tabs: one panel of sub-categories per main category */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.VickushkaMainCategoriesSlider').forEach(function (root) {
        const tabs = Array.from(root.querySelectorAll('.vik-tab'));
        if (tabs.length === 0) {
            return;
        }

        const select = function (tab, focus) {
            tabs.forEach(function (t) {
                const on = t === tab;
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                t.tabIndex = on ? 0 : -1;
                const panel = root.querySelector('#' + t.getAttribute('aria-controls'));
                if (panel) {
                    panel.hidden = !on;
                }
            });
            if (focus) {
                tab.focus();
            }
        };

        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () {
                select(tab, false);
            });

            /* Arrow keys move between tabs, mirrored in RTL */
            tab.addEventListener('keydown', function (e) {
                const rtl = getComputedStyle(root).direction === 'rtl';
                let next = null;
                if (e.key === 'ArrowRight') {
                    next = rtl ? i - 1 : i + 1;
                } else if (e.key === 'ArrowLeft') {
                    next = rtl ? i + 1 : i - 1;
                } else if (e.key === 'Home') {
                    next = 0;
                } else if (e.key === 'End') {
                    next = tabs.length - 1;
                }
                if (next !== null) {
                    e.preventDefault();
                    select(tabs[(next + tabs.length) % tabs.length], true);
                }
            });
        });
    });
});
