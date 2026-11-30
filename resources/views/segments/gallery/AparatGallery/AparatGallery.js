const aparatReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const aparatFinePointer = () => window.matchMedia('(hover: hover) and (pointer: fine)').matches;

const mountAparatGallery = (root) => {
    const list = root.querySelector('.aparat-list');
    const mainImage = root.querySelector('#aparat-main-image, .aparat-main-image');
    if (!list || root.dataset.aparatMounted === '1') {
        return;
    }
    root.dataset.aparatMounted = '1';

    list.querySelectorAll('.aparat-link').forEach((link) => {
        link.addEventListener('click', (e) => {
            if (!mainImage) {
                return;
            }
            e.preventDefault();
            mainImage.setAttribute('src', link.getAttribute('href'));
            const alt = link.querySelector('img')?.getAttribute('alt');
            if (alt) {
                mainImage.setAttribute('alt', alt);
            }
            list.querySelectorAll('.aparat-link').forEach((other) => other.removeAttribute('aria-current'));
            link.setAttribute('aria-current', 'true');
        });
    });

    let dragging = false;
    let moved = false;
    let startX = 0;
    let startScroll = 0;
    let pointerX = null;
    let timer = null;

    list.addEventListener('mousedown', (e) => {
        dragging = true;
        moved = false;
        startX = e.pageX;
        startScroll = list.scrollLeft;
    });

    list.addEventListener('mousemove', (e) => {
        pointerX = e.clientX;
        if (!dragging) {
            return;
        }
        const walk = (e.pageX - startX) * 2;
        if (Math.abs(walk) > 6) {
            moved = true;
            e.preventDefault();
            list.scrollLeft = startScroll - walk;
        }
    });

    list.addEventListener('click', (e) => {
        if (moved) {
            e.preventDefault();
            e.stopPropagation();
            moved = false;
        }
    }, true);

    window.addEventListener('mouseup', () => {
        dragging = false;
    });

    list.addEventListener('mouseenter', () => {
        if (aparatReducedMotion() || !aparatFinePointer()) {
            return;
        }
        clearInterval(timer);
        timer = setInterval(() => {
            if (dragging || pointerX === null) {
                return;
            }
            const rect = list.getBoundingClientRect();
            const step = Math.max(150, rect.width / 4);
            if (pointerX - rect.left < rect.width / 5) {
                list.scrollBy({left: -step, behavior: 'smooth'});
            } else if (pointerX > rect.right - rect.width / 5) {
                list.scrollBy({left: step, behavior: 'smooth'});
            }
        }, 1100);
    });

    list.addEventListener('mouseleave', () => {
        dragging = false;
        pointerX = null;
        clearInterval(timer);
    });
};

const mountAllAparatGalleries = () => document.querySelectorAll('.AparatGallery').forEach(mountAparatGallery);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountAllAparatGalleries);
} else {
    mountAllAparatGalleries();
}
