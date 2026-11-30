import GLightbox from 'glightbox';

const selectTab = (tabs, tab, focus = false) => {
    tabs.forEach((item) => {
        const active = item === tab;
        item.classList.toggle('active', active);
        item.setAttribute('aria-selected', active ? 'true' : 'false');
        item.tabIndex = active ? 0 : -1;
        const panel = document.getElementById(item.dataset.target);
        if (panel) {
            panel.hidden = !active;
            panel.classList.toggle('active', active);
        }
    });
    if (focus) {
        tab.focus();
    }
};

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.ProductKaren .glightbox')) {
        GLightbox({
            selector: '.ProductKaren .glightbox',
            loop: false,
            zoomable: true,
        });
    }

    document.querySelectorAll('.ProductKaren').forEach((root) => {
        const main = root.querySelector('#karen-main-img');
        const mainImg = main?.querySelector('img');

        root.querySelector('.karen-thumbs')?.addEventListener('click', (e) => {
            const thumb = e.target.closest('.karen-thumb');
            if (!thumb || !main) {
                return;
            }
            e.preventDefault();
            main.setAttribute('href', thumb.dataset.full || thumb.getAttribute('href'));
            mainImg?.setAttribute('src', thumb.getAttribute('href'));
            root.querySelectorAll('.karen-thumb[aria-current]').forEach((item) => item.removeAttribute('aria-current'));
            thumb.setAttribute('aria-current', 'true');
        });

        const tabs = [...root.querySelectorAll('.navtabs .navtab')];
        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => selectTab(tabs, tab));
            tab.addEventListener('keydown', (e) => {
                const rtl = getComputedStyle(tab).direction === 'rtl';
                const step = {ArrowRight: rtl ? -1 : 1, ArrowLeft: rtl ? 1 : -1}[e.key];
                if (step !== undefined) {
                    e.preventDefault();
                    selectTab(tabs, tabs[(index + step + tabs.length) % tabs.length], true);
                }
            });
        });
    });
});
