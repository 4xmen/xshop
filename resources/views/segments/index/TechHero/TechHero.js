const mount = (root) => {
    const slider = root.querySelector('.SliderHero');
    const previews = Array.from(root.querySelectorAll('.prevw-item[data-index]'));
    if (!slider || previews.length === 0) {
        return;
    }
    if (!slider.xSlider) {
        window.xMountSliders?.(root);
    }
    const instance = slider.xSlider;

    const setActive = (index) => {
        previews.forEach((item, i) => {
            const active = i === index;
            item.classList.toggle('active', active);
            if (active) {
                item.setAttribute('aria-current', 'true');
            } else {
                item.removeAttribute('aria-current');
            }
        });
    };

    previews.forEach((item) => {
        item.addEventListener('click', () => {
            const index = parseInt(item.dataset.index, 10) || 0;
            instance?.goTo(index);
            setActive(index);
        });
    });

    if (instance) {
        setActive(instance.getInfo().displayIndex - 1);
        instance.events.on('indexChanged', (info) => setActive(info.displayIndex - 1));
    }
};

const init = () => document.querySelectorAll('.TechHero').forEach(mount);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
