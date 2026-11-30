const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const mount = (root) => {
    const tabs = Array.from(root.querySelectorAll('.v-main-category[data-id]'));
    if (tabs.length === 0) {
        return;
    }

    const panelOf = (tab) => root.querySelector(tab.getAttribute('data-id'));

    const select = (tab, scroll) => {
        tabs.forEach((item) => {
            const active = item === tab;
            item.setAttribute('aria-selected', active ? 'true' : 'false');
            item.tabIndex = active ? 0 : -1;
            const panel = panelOf(item);
            if (panel) {
                panel.hidden = !active;
            }
        });
        if (scroll) {
            panelOf(tab)?.scrollIntoView({behavior: reducedMotion() ? 'auto' : 'smooth', block: 'nearest'});
        }
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => select(tab, true));
        tab.addEventListener('keydown', (event) => {
            const keys = {ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1};
            let next = null;
            if (event.key in keys) {
                const rtl = getComputedStyle(root).direction === 'rtl';
                const step = (event.key === 'ArrowRight' || event.key === 'ArrowLeft') && rtl ? -keys[event.key] : keys[event.key];
                next = tabs[(index + step + tabs.length) % tabs.length];
            } else if (event.key === 'Home') {
                next = tabs[0];
            } else if (event.key === 'End') {
                next = tabs[tabs.length - 1];
            }
            if (next) {
                event.preventDefault();
                select(next, false);
                next.focus();
            }
        });
    });
};

const init = () => document.querySelectorAll('.VickushkaMainCategoriesSlider').forEach(mount);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
