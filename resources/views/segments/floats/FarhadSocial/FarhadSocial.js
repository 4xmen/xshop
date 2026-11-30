document.querySelectorAll('.FarhadSocial').forEach((root) => {
    const toggle = root.querySelector('.FarhadSocial__toggle');
    if (!toggle) {
        return;
    }
    const setOpen = (open) => {
        root.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    root.classList.add('is-ready');
    toggle.addEventListener('click', () => setOpen(!root.classList.contains('is-open')));
    root.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && root.classList.contains('is-open')) {
            setOpen(false);
            toggle.focus();
        }
    });
    root.addEventListener('focusout', (event) => {
        if (!root.contains(event.relatedTarget)) {
            setOpen(false);
        }
    });
    document.addEventListener('click', (event) => {
        if (!root.contains(event.target)) {
            setOpen(false);
        }
    });
});
