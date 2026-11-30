const pad = (n) => (n < 10 ? '0' + n : String(n));

function runCountdown(box) {
    const target = parseInt(box.dataset.underTs, 10);
    if (!target) {
        return;
    }
    const units = {};
    box.querySelectorAll('[data-unit]').forEach((el) => {
        units[el.dataset.unit] = el;
    });
    let timer = null;
    const tick = () => {
        const left = Math.max(0, target - Math.floor(Date.now() / 1000));
        const values = {
            d: Math.floor(left / 86400),
            h: Math.floor((left / 3600) % 24),
            m: Math.floor((left / 60) % 60),
            s: left % 60,
        };
        Object.keys(values).forEach((key) => {
            if (units[key]) {
                units[key].textContent = pad(values[key]);
            }
        });
        if (left === 0 && timer !== null) {
            clearInterval(timer);
        }
    };
    tick();
    timer = setInterval(tick, 1000);
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.SimpleUnderConstruction [data-under-ts]').forEach(runCountdown);
});
