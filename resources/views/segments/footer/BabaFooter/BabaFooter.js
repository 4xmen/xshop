// Accordion link columns on small screens
document.addEventListener('click', (e) => {
    const btn = e.target.closest('.BabaFooter .bf-toggle');
    if (!btn) {
        return;
    }
    const col = btn.closest('.bf-col');
    const open = !col.classList.contains('is-open');
    col.classList.toggle('is-open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
});
