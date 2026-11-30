import {tns} from "tiny-slider/src/tiny-slider";

const BREAKPOINTS = {sm: 576, md: 768, lg: 992, xl: 1200};

const DEFAULTS = {
    items: {xs: 1},
    gutter: 16,
    autoplay: false,
    interval: 5000,
    nav: true,
    controls: false,
    loop: true,
    center: false,
    edge: 0,
};

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const readOptions = (el) => {
    try {
        return Object.assign({}, DEFAULTS, JSON.parse(el.dataset.xSlider || '{}'));
    } catch (e) {
        return Object.assign({}, DEFAULTS);
    }
};

const responsiveFrom = (items) => {
    const responsive = {};
    Object.keys(BREAKPOINTS).forEach((name) => {
        if (items[name] !== undefined) {
            responsive[BREAKPOINTS[name]] = {items: items[name]};
        }
    });
    return responsive;
};

const maxItems = (items) => Math.max(...Object.values(items).map(Number).filter(Boolean), 1);

export const mountSlider = (el) => {
    if (el.dataset.xSliderMounted === '1') {
        return null;
    }
    const track = el.querySelector('.x-slider__track') || el;
    const count = track.children.length;
    const options = readOptions(el);

    if (count === 0) {
        el.hidden = true;
        el.dataset.xSliderMounted = '1';
        return null;
    }

    el.dataset.xSliderMounted = '1';
    if (count <= 1 && maxItems(options.items) <= 1) {
        el.classList.add('x-slider--static');
        return null;
    }

    const enough = count > maxItems(options.items);
    const slider = tns({
        container: track,
        items: options.items.xs || 1,
        responsive: responsiveFrom(options.items),
        gutter: options.gutter,
        edgePadding: options.edge,
        center: options.center,
        loop: options.loop && enough,
        rewind: !options.loop && enough,
        autoplay: options.autoplay && enough && !reducedMotion(),
        autoplayTimeout: options.interval,
        autoplayButtonOutput: false,
        autoplayHoverPause: true,
        controls: options.controls && enough,
        controlsText: ['<i class="ri-arrow-left-s-line"></i>', '<i class="ri-arrow-right-s-line"></i>'],
        nav: options.nav && enough,
        navPosition: 'bottom',
        mouseDrag: true,
        preventScrollOnTouch: 'auto',
        speed: reducedMotion() ? 0 : 400,
    });

    track.querySelectorAll('.tns-slide-cloned h1').forEach((heading) => {
        const copy = document.createElement('h2');
        copy.className = heading.className;
        copy.innerHTML = heading.innerHTML;
        heading.replaceWith(copy);
    });

    if (options.autoplay && enough && !reducedMotion()) {
        el.addEventListener('focusin', () => slider.pause());
        el.addEventListener('focusout', (e) => {
            if (!el.contains(e.relatedTarget)) {
                slider.play();
            }
        });
    }

    el.xSlider = slider;
    return slider;
};

export const mountSliders = (root = document) => {
    root.querySelectorAll('[data-x-slider]').forEach((el) => {
        try {
            mountSlider(el);
        } catch (e) {
            el.classList.add('x-slider--static');
        }
    });
};

window.xMountSliders = mountSliders;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => mountSliders());
} else {
    mountSliders();
}
