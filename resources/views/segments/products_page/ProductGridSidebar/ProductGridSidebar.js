window.addEventListener('load', () => {
    document.querySelectorAll('#product-list-view nav .pagination .page-link').forEach((el) => {
        const href = el.getAttribute('href');
        if (href && !href.includes('#')) {
            el.setAttribute('href', href + '#product-list-view');
        }
    });
});

document.addEventListener('click', (e) => {
    const drawer = document.getElementById('hidden-sidebar');
    if (!drawer || typeof drawer.showModal !== 'function') {
        return;
    }
    if (e.target.closest('#filter-btn-show')) {
        if (!drawer.open) {
            drawer.showModal();
        }
        return;
    }
    if (e.target.closest('.pg-drawer-close') || e.target === drawer) {
        drawer.close();
    }
});
