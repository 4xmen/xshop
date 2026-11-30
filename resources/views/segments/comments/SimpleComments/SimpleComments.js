document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.comment-reply').forEach((button) => {
        button.addEventListener('click', () => {
            const parent = document.querySelector('#parent_id');
            if (parent) {
                parent.value = button.dataset.id ?? '';
            }
            document.querySelectorAll('.simple-single-comment.on-reply').forEach((item) => {
                item.classList.remove('on-reply');
            });
            button.closest('.simple-single-comment')?.classList.add('on-reply');
            document.querySelector('#comment-form [name="message"]')?.focus();
        });
    });
});
