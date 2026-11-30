let preloaderHidden = false;

const hidePreloader = () => {
    if (preloaderHidden) {
        return;
    }
    preloaderHidden = true;
    const preloader = document.querySelector('#website-preloader');
    if (!preloader) {
        return;
    }
    preloader.classList.add('is-done');
    preloader.style.opacity = '0';
    preloader.style.pointerEvents = 'none';
    setTimeout(() => {
        document.querySelector('#website-preloader')?.remove();
    }, 510);
};

if (document.readyState === 'complete') {
    hidePreloader();
} else {
    window.addEventListener('load', hidePreloader, {once: true});
}

setTimeout(hidePreloader, 10000);
