/* Product list with sidebar: pagination anchors, active category, collapsed boxes on small screens */
window.addEventListener('load', function () {
    document.querySelectorAll('#product-list-view nav .pagination .page-link')?.forEach(function (el) {
        el.setAttribute('href', el.getAttribute('href') + '#product-list-view');
    });
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.ProductGridSidebar').forEach(function (root) {
        const here = location.origin + location.pathname;
        root.querySelectorAll('.pgs-tree a').forEach(function (a) {
            if (a.href === here) {
                a.closest('li').classList.add('active');
                a.setAttribute('aria-current', 'page');
            }
        });

        if (window.matchMedia('(max-width: 991.98px)').matches) {
            root.querySelectorAll('.pgs-box').forEach(function (box) {
                box.open = false;
            });
        }
    });
});
