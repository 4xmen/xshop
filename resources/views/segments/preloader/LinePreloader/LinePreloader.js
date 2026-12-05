const linePreloader = document.querySelector('#LinePreloader');

if (linePreloader) {
    let progress = 0;
    let done = false;
    const set = value => linePreloader.style.setProperty('--lp-progress', value.toFixed(3));

    // Trickle towards 90% until the page loads
    const trickle = setInterval(() => {
        progress += (.9 - progress) * .06;
        set(progress);
    }, 120);

    const finish = () => {
        if (done) {
            return;
        }
        done = true;
        clearInterval(trickle);
        set(1);
        setTimeout(() => linePreloader.classList.add('is-done'), 260);
        setTimeout(() => linePreloader.remove(), 640);
    };

    if (document.readyState === 'complete') {
        finish();
    } else {
        window.addEventListener('load', finish);
        setTimeout(finish, 10000);
    }
}
