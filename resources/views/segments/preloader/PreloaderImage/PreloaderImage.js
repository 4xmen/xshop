const imageWrap = document.querySelector('#website-preloader');

if (imageWrap && imageWrap.querySelector('#PreloaderImage')) {
    let hidden = false;
    const hide = () => {
        if (hidden) {
            return;
        }
        hidden = true;
        imageWrap.style.opacity = '0';
        imageWrap.style.pointerEvents = 'none';
        setTimeout(() => imageWrap.remove(), 520);
    };

    if (document.readyState === 'complete') {
        hide();
    } else {
        window.addEventListener('load', hide);
        setTimeout(hide, 10000);
    }
}
