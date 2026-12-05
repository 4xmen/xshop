import GLightbox from 'glightbox';

document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('#ProductKaren');
    if (!root) {
        return;
    }

    // Lightbox
    const lightbox = GLightbox({
        selector: '#ProductKaren .kr-lb',
        loop: true,
        zoomable: true,
    });
    const main = root.querySelector('#karen-main-img');
    const sources = [...root.querySelectorAll('.kr-lb')];
    main?.addEventListener('click', function (e) {
        e.preventDefault();
        const index = sources.findIndex(a => a.getAttribute('href') === main.getAttribute('href'));
        lightbox.openAt(Math.max(index, 0));
    });

    // Thumbnails
    const thumbs = root.querySelectorAll('.kr-thumb');
    thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            main.setAttribute('href', thumb.dataset.href);
            main.querySelector('img').setAttribute('src', thumb.dataset.href);
            thumbs.forEach(t => t.classList.toggle('is-active', t === thumb));
        });
    });

    // Tabs
    const tabs = [...root.querySelectorAll('.kr-tab')];
    const ink = root.querySelector('.kr-ink');

    function moveInk() {
        const active = tabs.find(t => t.getAttribute('aria-selected') === 'true');
        if (!active || !ink) {
            return;
        }
        ink.style.width = active.offsetWidth + 'px';
        ink.style.transform = `translateX(${active.offsetLeft}px)`;
    }

    function select(tab) {
        tabs.forEach(function (t) {
            const on = t === tab;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            root.querySelector('#' + t.getAttribute('aria-controls')).hidden = !on;
        });
        moveInk();
    }

    tabs.forEach(function (tab, i) {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', function (e) {
            const rtl = getComputedStyle(tab).direction === 'rtl';
            const step = {ArrowRight: rtl ? -1 : 1, ArrowLeft: rtl ? 1 : -1}[e.key];
            if (step) {
                const next = tabs[(i + step + tabs.length) % tabs.length];
                select(next);
                next.focus();
            }
        });
    });
    window.addEventListener('resize', moveInk);
    moveInk();

    // Related rail
    const rail = root.querySelector('.kr-rail');
    root.querySelectorAll('.kr-nav button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const rtl = getComputedStyle(rail).direction === 'rtl' ? -1 : 1;
            rail.scrollBy({left: rail.clientWidth * .8 * btn.dataset.dir * rtl});
        });
    });
});
