document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('.SimpleComments');
    if (!root) {
        return;
    }
    const form = root.querySelector('#comment-form');
    const parent = root.querySelector('#parent_id');
    const chip = root.querySelector('.sc-replying');
    const chipName = root.querySelector('.sc-replying-name');

    function clear() {
        parent.value = '';
        chip.hidden = true;
        root.querySelectorAll('.simple-single-comment.on-reply').forEach(function (el) {
            el.classList.remove('on-reply');
        });
    }

    // Reply to a comment
    root.querySelectorAll('.comment-reply').forEach(function (btn) {
        btn.addEventListener('click', function () {
            clear();
            parent.value = btn.getAttribute('data-id');
            chipName.textContent = btn.getAttribute('data-name');
            chip.hidden = false;
            btn.closest('.simple-single-comment').classList.add('on-reply');
            form.scrollIntoView({block: 'start', behavior: 'smooth'});
            form.querySelector('textarea').focus({preventScroll: true});
        });
    });

    root.querySelector('.sc-replying-close').addEventListener('click', clear);
});
