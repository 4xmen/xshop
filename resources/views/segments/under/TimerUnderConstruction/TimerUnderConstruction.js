const underTarget = document.querySelector('#under-count-down-time-timestamp');

if (underTarget) {
    const end = parseInt(underTarget.value, 10);
    const box = document.querySelector('#under-countdown');
    const cells = ['#udcd', '#uhcd', '#umcd', '#uscd'].map(id => document.querySelector(id));
    const pad = n => String(n).padStart(2, '0');

    if (Number.isNaN(end)) {
        box?.setAttribute('hidden', '');
    } else {
        let timer;
        const tick = () => {
            const left = Math.max(0, end - Math.floor(Date.now() / 1000));
            const parts = [Math.floor(left / 86400), Math.floor(left / 3600) % 24, Math.floor(left / 60) % 60, left % 60];
            cells.forEach((cell, i) => {
                if (cell) {
                    cell.textContent = pad(parts[i]);
                }
            });
            if (left === 0) {
                clearInterval(timer);
                box?.classList.add('is-over');
            }
        };
        tick();
        timer = setInterval(tick, 1000);
    }
}
