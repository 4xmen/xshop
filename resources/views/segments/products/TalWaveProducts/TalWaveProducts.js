document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.TalWaveProducts').forEach(function (root) {
        const tabs = Array.from(root.querySelectorAll('.tw-tab'));

        /* Show one category at a time */
        const select = function (tab, focus) {
            tabs.forEach(function (item) {
                const on = item === tab;
                item.setAttribute('aria-selected', on ? 'true' : 'false');
                item.tabIndex = on ? 0 : -1;
                const pane = document.getElementById(item.getAttribute('aria-controls'));
                if (pane) {
                    pane.hidden = !on;
                }
            });
            if (focus) {
                tab.focus();
            }
        };

        /* Click and arrow keys, mirrored in RTL */
        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () {
                select(tab, false);
            });
            tab.addEventListener('keydown', function (e) {
                const rtl = getComputedStyle(tab).direction === 'rtl';
                let move = 0;
                if (e.key === 'ArrowRight') {
                    move = rtl ? -1 : 1;
                } else if (e.key === 'ArrowLeft') {
                    move = rtl ? 1 : -1;
                }
                if (move === 0) {
                    return;
                }
                e.preventDefault();
                select(tabs[(i + move + tabs.length) % tabs.length], true);
            });
        });
    });
});
