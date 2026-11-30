const mountShelfTabs = (list) => {
    if (list.dataset.shelfTabs === '1') {
        return;
    }
    list.dataset.shelfTabs = '1';
    const tabs = Array.from(list.querySelectorAll('[role="tab"]'));

    const select = (tab, focus) => {
        tabs.forEach((item) => {
            const active = item === tab;
            item.setAttribute('aria-selected', active ? 'true' : 'false');
            item.tabIndex = active ? 0 : -1;
            const panel = document.getElementById(item.getAttribute('aria-controls'));
            if (panel) {
                panel.hidden = !active;
            }
        });
        if (focus) {
            tab.focus({preventScroll: true});
        }
        tab.scrollIntoView({block: 'nearest', inline: 'nearest'});
    };

    list.addEventListener('click', (event) => {
        const tab = event.target.closest('[role="tab"]');
        if (tab && list.contains(tab)) {
            select(tab, false);
        }
    });

    list.addEventListener('keydown', (event) => {
        const index = tabs.indexOf(document.activeElement);
        if (index < 0) {
            return;
        }
        const rtl = getComputedStyle(list).direction === 'rtl';
        let next = null;
        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
            const step = (event.key === 'ArrowRight') !== rtl ? 1 : -1;
            next = tabs[(index + step + tabs.length) % tabs.length];
        } else if (event.key === 'Home') {
            next = tabs[0];
        } else if (event.key === 'End') {
            next = tabs[tabs.length - 1];
        }
        if (next) {
            event.preventDefault();
            select(next, true);
        }
    });
};

const mountShelves = (root = document) => {
    root.querySelectorAll('.ProductShelf [role="tablist"]').forEach(mountShelfTabs);
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => mountShelves());
} else {
    mountShelves();
}
