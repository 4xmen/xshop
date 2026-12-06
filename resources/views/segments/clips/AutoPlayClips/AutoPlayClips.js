// Play the muted preview on hover or keyboard focus
const apcToggle = (item, play) => {
    const video = item.querySelector('video');
    if (!video) {
        return;
    }
    item.classList.toggle('is-playing', play);
    if (play) {
        video.play().catch(() => item.classList.remove('is-playing'));
    } else {
        video.pause();
    }
};

document.addEventListener('DOMContentLoaded', () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    document.querySelectorAll('.AutoPlayClips .apc-item').forEach((item) => {
        item.addEventListener('mouseenter', () => apcToggle(item, true));
        item.addEventListener('mouseleave', () => apcToggle(item, false));
        item.addEventListener('focusin', () => apcToggle(item, true));
        item.addEventListener('focusout', () => apcToggle(item, false));
    });
});
