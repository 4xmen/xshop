document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('#AvisaCustomer');
    if (!root) {
        return;
    }
    const nav = root.querySelector('#avisa-tabs');

    // Keep the active tab in view on the mobile strip
    function reveal() {
        const active = nav.querySelector('a.active');
        if (active && nav.scrollWidth > nav.clientWidth) {
            active.scrollIntoView({block: 'nearest', inline: 'center', behavior: 'smooth'});
        }
    }

    nav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            history.replaceState(null, '', link.getAttribute('href'));
            requestAnimationFrame(reveal);
        });
    });

    // In-page links open their tab
    root.querySelectorAll('#tabs-content a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const tab = nav.querySelector(`a[href="${link.getAttribute('href')}"]`);
            if (!tab) {
                return;
            }
            e.preventDefault();
            tab.click();
            root.querySelector('#tabs-content').scrollIntoView({block: 'start', behavior: 'smooth'});
        });
    });

    reveal();
});
