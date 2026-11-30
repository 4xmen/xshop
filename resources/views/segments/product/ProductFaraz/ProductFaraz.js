import GLightbox from 'glightbox';

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.ProductFaraz .glightbox')) {
        GLightbox({
            selector: '.ProductFaraz .glightbox',
            loop: false,
            zoomable: true,
        });
    }

    document.querySelectorAll('.ProductFaraz').forEach((root) => {
        const parent = root.querySelector('#parent_id');

        root.addEventListener('click', (e) => {
            const reply = e.target.closest('.comment-reply');
            if (!reply || !root.contains(reply)) {
                return;
            }
            if (parent) {
                parent.value = reply.dataset.id;
            }
            root.querySelectorAll('.faraz-single-comment.on-reply').forEach((item) => item.classList.remove('on-reply'));
            reply.closest('.faraz-single-comment')?.classList.add('on-reply');
            root.querySelector('#comment-form textarea')?.focus();
        });

        const more = root.querySelector('#faraz-more');
        const panel = root.querySelector('.read-more');
        more?.addEventListener('click', () => {
            if (!panel) {
                return;
            }
            panel.hidden = false;
            more.setAttribute('aria-expanded', 'true');
            more.hidden = true;
        });
    });
});
