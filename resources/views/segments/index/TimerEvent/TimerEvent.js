/* Count down to the event's unix timestamp */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.TimerEvent').forEach(function (root) {
        const input = root.querySelector('.tev-time');
        const end = input ? parseInt(input.value, 10) : NaN;
        const box = root.querySelector('.tev-countdown');
        if (!box) {
            return;
        }
        if (Number.isNaN(end)) {
            box.remove();
            return;
        }

        const nums = {};
        root.querySelectorAll('.tev-num').forEach(function (el) {
            nums[el.dataset.unit] = el;
        });
        const pad = function (n) {
            return String(n).padStart(2, '0');
        };

        let timer;
        const tick = function () {
            const left = Math.max(end - Math.floor(Date.now() / 1000), 0);
            nums.d.textContent = pad(Math.floor(left / 86400));
            nums.h.textContent = pad(Math.floor(left / 3600) % 24);
            nums.m.textContent = pad(Math.floor(left / 60) % 60);
            nums.s.textContent = pad(left % 60);
            if (left === 0) {
                root.classList.add('is-over');
                clearInterval(timer);
            }
        };
        tick();
        timer = setInterval(tick, 1000);
    });
});
