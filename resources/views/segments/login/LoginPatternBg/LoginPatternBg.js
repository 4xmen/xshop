document.addEventListener('DOMContentLoaded', function () {
    // Password visibility
    document.querySelectorAll('#LoginPatternBg .lpb-eye').forEach(function (btn) {
        const input = document.getElementById(btn.getAttribute('aria-controls'));
        btn.addEventListener('click', function () {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            input.focus();
        });
    });
});
