const circleWrap = document.querySelector('#website-preloader');

if (circleWrap && circleWrap.querySelector('#PreloaderCircle')) {
    let hidden = false;
    const hide = () => {
        if (hidden) {
            return;
        }
        hidden = true;
        circleWrap.style.opacity = '0';
        circleWrap.style.pointerEvents = 'none';
        setTimeout(() => circleWrap.remove(), 520);
    };

    if (document.readyState === 'complete') {
        hide();
    } else {
        window.addEventListener('load', hide);
        setTimeout(hide, 10000);
    }
}
