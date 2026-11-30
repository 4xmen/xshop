document.addEventListener('DOMContentLoaded', () => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    document.querySelectorAll('.AutoPlayAttachment .autoplay-clip-item-group').forEach((item) => {
        const video = item.querySelector('video');
        if (!video) {
            return;
        }

        const play = () => {
            if (reduceMotion.matches) {
                return;
            }
            video.play()?.then(() => item.classList.add('is-playing')).catch(() => {});
        };

        const stop = () => {
            video.pause();
            item.classList.remove('is-playing');
        };

        item.addEventListener('mouseenter', play);
        item.addEventListener('mouseleave', stop);
        item.addEventListener('focusin', play);
        item.addEventListener('focusout', stop);
    });
});
