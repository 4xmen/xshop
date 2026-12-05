/* Clip cards preview on hover or keyboard focus */
document.addEventListener('DOMContentLoaded', function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    document.querySelectorAll('.AutoPlayAttachment .autoplay-clip-item-group').forEach(function (el) {
        const video = el.querySelector('video');
        if (!video) {
            return;
        }
        const play = function () {
            el.classList.add('is-playing');
            video.play().catch(function () {
            });
        };
        const pause = function () {
            el.classList.remove('is-playing');
            video.pause();
        };
        el.addEventListener('mouseenter', play);
        el.addEventListener('mouseleave', pause);
        el.addEventListener('focusin', play);
        el.addEventListener('focusout', pause);
    });
});
