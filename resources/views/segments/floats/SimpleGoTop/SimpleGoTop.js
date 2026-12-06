// Show after a short scroll, smooth scroll back to top
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.querySelector('#SimpleGoTop');
    if (!btn) {
        return;
    }
    const sync = () => btn.classList.toggle('show', window.scrollY > window.innerHeight * .2);
    window.addEventListener('scroll', sync, {passive: true});
    sync();
    btn.addEventListener('click', () => {
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({top: 0, behavior: reduce ? 'auto' : 'smooth'});
    });
});
