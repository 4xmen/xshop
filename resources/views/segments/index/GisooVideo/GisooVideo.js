const init = () => {
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    document.querySelectorAll('.GisooVideo .gisoo-video').forEach((video) => {
        video.removeAttribute('autoplay');
        video.pause();
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
