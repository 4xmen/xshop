import GLightbox from 'glightbox';

const selectTab = (tabs, tab, focus = false) => {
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
        tab.focus();
    }
};

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.ProductAria .glightbox')) {
        GLightbox({
            selector: '.ProductAria .glightbox',
            loop: false,
            zoomable: true,
        });
    }

    document.querySelectorAll('.ProductAria').forEach((root) => {
        const main = root.querySelector('.aria-preview__link');
        const mainImg = main?.querySelector('img');

        root.querySelector('.aria-thumbs')?.addEventListener('click', (e) => {
            const thumb = e.target.closest('.aria-thumb');
            if (!thumb || !main) {
                return;
            }
            e.preventDefault();
            main.setAttribute('href', thumb.dataset.full || thumb.getAttribute('href'));
            mainImg?.setAttribute('src', thumb.getAttribute('href'));
            mainImg?.removeAttribute('srcset');
            root.querySelectorAll('.aria-thumb[aria-current]').forEach((item) => item.removeAttribute('aria-current'));
            thumb.setAttribute('aria-current', 'true');
        });

        const tabs = [...root.querySelectorAll('.aria-tabs [role="tab"]')];
        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => selectTab(tabs, tab));
            tab.addEventListener('keydown', (e) => {
                const rtl = getComputedStyle(tab).direction === 'rtl';
                const keys = {
                    ArrowRight: rtl ? -1 : 1,
                    ArrowLeft: rtl ? 1 : -1,
                };
                if (keys[e.key] !== undefined) {
                    e.preventDefault();
                    selectTab(tabs, tabs[(index + keys[e.key] + tabs.length) % tabs.length], true);
                } else if (e.key === 'Home') {
                    e.preventDefault();
                    selectTab(tabs, tabs[0], true);
                } else if (e.key === 'End') {
                    e.preventDefault();
                    selectTab(tabs, tabs[tabs.length - 1], true);
                }
            });
        });
    });
});
