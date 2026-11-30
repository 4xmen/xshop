const finishLinePreloader = () => {
    const line = document.querySelector('#LinePreloader');
    if (!line) {
        return;
    }
    line.classList.add('is-done');
    setTimeout(() => {
        line.classList.add('is-hidden');
    }, 500);
};

if (document.readyState === 'complete') {
    finishLinePreloader();
} else {
    window.addEventListener('load', finishLinePreloader, {once: true});
}
