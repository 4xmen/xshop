// Open and close the contact stack (tap on touch screens)
document.addEventListener('click', (e) => {
    const root = document.querySelector('#FarhadSocial');
    if (!root) {
        return;
    }
    const btn = e.target.closest('#fari-btn');
    const open = btn ? !root.classList.contains('is-open') : false;
    if (!btn && root.contains(e.target)) {
        return;
    }
    root.classList.toggle('is-open', open);
    root.querySelector('#fari-btn').setAttribute('aria-expanded', open ? 'true' : 'false');
});
