import GLightbox from 'glightbox';

document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('#AparatGallery');
    const main = root?.querySelector('#aparat-main-image');
    if (!main) {
        return;
    }

    const links = [...root.querySelectorAll('.aparat-link')];
    const current = root.querySelector('.ap-current');
    const caption = root.querySelector('.ap-caption');
    let index = 0;

    // Stage
    function show(i) {
        index = (i + links.length) % links.length;
        const link = links[index];
        main.style.animation = 'none';
        main.offsetWidth;
        main.style.animation = '';
        main.setAttribute('src', link.getAttribute('href'));
        main.setAttribute('alt', link.dataset.title);
        current.textContent = index + 1;
        caption.textContent = link.dataset.title;
        links.forEach(function (l, k) {
            l.classList.toggle('is-active', k === index);
            k === index ? l.setAttribute('aria-current', 'true') : l.removeAttribute('aria-current');
        });
        link.scrollIntoView({block: 'nearest', inline: 'center', behavior: 'smooth'});
    }

    links.forEach(function (link, i) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            show(i);
        });
    });

    root.querySelectorAll('.ap-arrow').forEach(function (btn) {
        btn.addEventListener('click', () => show(index + Number(btn.dataset.step)));
    });

    root.querySelector('.ap-stage').addEventListener('keydown', function (e) {
        const rtl = getComputedStyle(root).direction === 'rtl' ? -1 : 1;
        const step = {ArrowRight: rtl, ArrowLeft: -rtl}[e.key];
        if (step) {
            show(index + step);
        }
    });

    // Lightbox
    const lightbox = GLightbox({
        elements: links.map(l => ({href: l.getAttribute('href'), type: 'image', title: l.dataset.title})),
        loop: true,
        zoomable: true,
    });
    lightbox.on('slide_before_change', ({current}) => show(current.index));
    root.querySelector('.ap-zoom').addEventListener('click', () => lightbox.openAt(index));
    main.addEventListener('click', () => lightbox.openAt(index));
});
