import GLightbox from 'glightbox';

document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('.ProductFaraz');
    if (!root) {
        return;
    }

    // Lightbox
    const lightbox = GLightbox({
        selector: '.ProductFaraz .fz-lb',
        loop: true,
        zoomable: true,
    });
    const main = root.querySelector('#preview a');
    const sources = [...root.querySelectorAll('.fz-lb')];
    main?.addEventListener('click', function (e) {
        e.preventDefault();
        const index = sources.findIndex(a => a.getAttribute('href') === main.getAttribute('href'));
        lightbox.openAt(Math.max(index, 0));
    });

    // Read more
    root.querySelector('.fz-more-btn')?.addEventListener('click', function () {
        root.querySelector('#faraz-more').hidden = false;
        this.setAttribute('aria-expanded', 'true');
        this.hidden = true;
    });

    // Comment reply
    root.querySelectorAll('.comment-reply').forEach(function (btn) {
        btn.addEventListener('click', function () {
            root.querySelector('#parent_id').value = btn.dataset.id;
            root.querySelectorAll('.simple-single-comment').forEach(c => c.classList.remove('on-reply'));
            btn.closest('.simple-single-comment').classList.add('on-reply');
            root.querySelector('#faraz-message').focus();
        });
    });
});
