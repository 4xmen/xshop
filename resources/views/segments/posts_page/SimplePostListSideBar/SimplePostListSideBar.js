/* Posts list with sidebar: mark the current group */
document.addEventListener('DOMContentLoaded', function () {
    const here = location.origin + location.pathname;
    document.querySelectorAll('.SimplePostListSideBar .ps-groups a').forEach(function (a) {
        if (a.href === here) {
            a.classList.add('active');
            a.setAttribute('aria-current', 'page');
        }
    });
});
