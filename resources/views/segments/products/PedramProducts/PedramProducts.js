const pediTabs = (root) => {
    const tabs = [...root.querySelectorAll('.pedi-tab-control [role="tab"]')];
    if (tabs.length === 0) {
        return;
    }
    const select = (tab, focus = false) => {
        tabs.forEach((item) => {
            const active = item === tab;
            item.classList.toggle('active', active);
            item.setAttribute('aria-selected', active ? 'true' : 'false');
            item.tabIndex = active ? 0 : -1;
            const panel = document.getElementById(item.getAttribute('aria-controls'));
            if (panel) {
                panel.hidden = !active;
                panel.classList.toggle('active', active);
            }
        });
        if (focus) {
            tab.focus();
        }
    };
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', (event) => {
            const rtl = getComputedStyle(root).direction === 'rtl';
            const step = {ArrowRight: rtl ? -1 : 1, ArrowLeft: rtl ? 1 : -1}[event.key];
            if (step) {
                event.preventDefault();
                select(tabs[(index + step + tabs.length) % tabs.length], true);
            } else if (event.key === 'Home' || event.key === 'End') {
                event.preventDefault();
                select(tabs[event.key === 'Home' ? 0 : tabs.length - 1], true);
            }
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.PedramProducts').forEach(pediTabs);
});
