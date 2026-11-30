const goTopButtons = document.querySelectorAll('.SimpleGoTop');

if (goTopButtons.length) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let ticking = false;

    const update = () => {
        const visible = window.scrollY > window.innerHeight * 0.2;
        goTopButtons.forEach((button) => button.classList.toggle('show', visible));
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(update);
        }
    }, {passive: true});

    goTopButtons.forEach((button) => {
        button.addEventListener('click', () => {
            window.scrollTo({top: 0, behavior: reduceMotion.matches ? 'auto' : 'smooth'});
        });
    });

    update();
}
