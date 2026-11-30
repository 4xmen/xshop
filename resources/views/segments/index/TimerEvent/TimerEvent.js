const pad = (value) => String(value).padStart(2, '0');

const mount = (root) => {
    const input = root.querySelector('#count-down-time-timestamp');
    const target = parseInt(input?.value, 10);
    if (Number.isNaN(target)) {
        return;
    }
    const fields = {
        days: root.querySelector('#dcd'),
        hours: root.querySelector('#hcd'),
        minutes: root.querySelector('#mcd'),
        seconds: root.querySelector('#scd'),
    };
    let timer = null;

    const update = () => {
        const left = Math.max(0, target - Math.floor(Date.now() / 1000));
        const values = {
            days: Math.floor(left / 86400),
            hours: Math.floor((left % 86400) / 3600),
            minutes: Math.floor((left % 3600) / 60),
            seconds: left % 60,
        };
        Object.keys(fields).forEach((key) => {
            if (fields[key]) {
                fields[key].textContent = pad(values[key]);
            }
        });
        if (left === 0 && timer !== null) {
            clearInterval(timer);
        }
        return left;
    };

    if (update() > 0) {
        timer = setInterval(update, 1000);
    }
};

const init = () => document.querySelectorAll('.TimerEvent').forEach(mount);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
