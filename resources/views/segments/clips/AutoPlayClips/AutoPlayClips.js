const clipsReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const clipsFinePointer = () => window.matchMedia('(hover: hover) and (pointer: fine)').matches;

const mountAutoPlayClips = (root) => {
    if (root.dataset.clipsMounted === '1') {
        return;
    }
    root.dataset.clipsMounted = '1';

    root.querySelectorAll('.autoplay-clip-item').forEach((item) => {
        const video = item.querySelector('video');
        if (!video) {
            return;
        }
        video.muted = true;

        const play = () => {
            if (clipsReducedMotion() || !clipsFinePointer()) {
                return;
            }
            item.classList.add('is-playing');
            video.play().catch(() => item.classList.remove('is-playing'));
        };

        const stop = () => {
            item.classList.remove('is-playing');
            video.pause();
        };

        item.addEventListener('mouseenter', play);
        item.addEventListener('mouseleave', stop);
        item.addEventListener('focusin', play);
        item.addEventListener('focusout', stop);
    });
};

const mountAllAutoPlayClips = () => document.querySelectorAll('.AutoPlayClips').forEach(mountAutoPlayClips);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountAllAutoPlayClips);
} else {
    mountAllAutoPlayClips();
}
