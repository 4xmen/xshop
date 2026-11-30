const storyReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const storyToast = (ok, message) => {
    if (!message) {
        return;
    }
    if (ok) {
        window.$toast?.success(message);
    } else {
        window.$toast?.error(message);
    }
};

const storyErrorMessage = (e) => {
    const response = e?.response;
    if (!response) {
        return e?.request ? 'No response from server' : 'Error in request setup';
    }
    const errors = response.data?.errors;
    if (response.status === 422 && errors) {
        return Object.values(errors)[0]?.[0] ?? 'Validation failed';
    }
    return response.data?.message || 'An error occurred';
};

const mountStories = (root) => {
    const modal = root.querySelector('.story-modal');
    if (!modal || root.dataset.storiesMounted === '1') {
        return;
    }
    root.dataset.storiesMounted = '1';

    const triggers = root.querySelectorAll('.story-default-trigger');
    const slides = modal.querySelectorAll('.slides > .slide');
    const fills = modal.querySelectorAll('.progress-bar .fill');
    const soundBtn = modal.querySelector('.story-sound');
    const duration = Math.max(3, parseInt(root.dataset.timeout || '10', 10) || 10) * 1000;

    let current = 0;
    let timer = null;
    let startedAt = 0;
    let elapsed = 0;
    let muted = true;
    let opener = null;

    const stop = () => {
        if (timer) {
            cancelAnimationFrame(timer);
            timer = null;
        }
    };

    const tick = (now) => {
        const done = Math.min(1, (elapsed + now - startedAt) / duration);
        if (fills[current]) {
            fills[current].style.width = (done * 100) + '%';
        }
        if (done >= 1) {
            next();
            return;
        }
        timer = requestAnimationFrame(tick);
    };

    const start = () => {
        stop();
        if (storyReducedMotion() || !modal.classList.contains('active')) {
            return;
        }
        startedAt = performance.now();
        timer = requestAnimationFrame(tick);
    };

    const pause = () => {
        if (timer) {
            elapsed += performance.now() - startedAt;
        }
        stop();
    };

    const pauseVideos = () => {
        slides.forEach((slide) => {
            const video = slide.querySelector('video');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
        });
    };

    const playVideo = () => {
        pauseVideos();
        const video = slides[current]?.querySelector('video');
        if (soundBtn) {
            soundBtn.hidden = !video;
        }
        if (!video) {
            return;
        }
        video.muted = muted;
        if (storyReducedMotion()) {
            video.controls = true;
            return;
        }
        video.play().catch(() => {
        });
    };

    const show = (index) => {
        current = index;
        elapsed = 0;
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
            slide.setAttribute('aria-hidden', i === index ? 'false' : 'true');
        });
        fills.forEach((fill, i) => {
            fill.style.width = i < index ? '100%' : '0%';
        });
        playVideo();
        start();
    };

    const open = (index) => {
        opener = document.activeElement;
        modal.hidden = false;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        show(index);
        modal.querySelector('.close-btn')?.focus();
    };

    const close = () => {
        stop();
        pauseVideos();
        modal.classList.remove('active');
        modal.hidden = true;
        document.body.style.overflow = '';
        fills.forEach((fill) => {
            fill.style.width = '0%';
        });
        opener?.focus?.();
    };

    const next = () => {
        stop();
        if (current < slides.length - 1) {
            show(current + 1);
        } else {
            close();
        }
    };

    const prev = () => {
        stop();
        if (current > 0) {
            show(current - 1);
        } else {
            show(0);
        }
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => open(parseInt(trigger.dataset.index || '0', 10)));
    });

    modal.querySelector('.nav-zone.prev')?.addEventListener('click', prev);
    modal.querySelector('.nav-zone.next')?.addEventListener('click', next);
    modal.querySelector('.close-btn')?.addEventListener('click', close);

    soundBtn?.addEventListener('click', () => {
        muted = !muted;
        const video = slides[current]?.querySelector('video');
        if (video) {
            video.muted = muted;
        }
        soundBtn.setAttribute('aria-label', muted ? soundBtn.dataset.labelUnmute : soundBtn.dataset.labelMute);
        soundBtn.querySelector('i')?.classList.toggle('ri-volume-mute-line', muted);
        soundBtn.querySelector('i')?.classList.toggle('ri-volume-up-line', !muted);
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            close();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('active') || e.target.closest?.('input')) {
            return;
        }
        if (e.key === 'Escape') {
            close();
        } else if (e.key === 'ArrowRight') {
            next();
        } else if (e.key === 'ArrowLeft') {
            prev();
        }
    });

    modal.querySelectorAll('.story-comment-input').forEach((input) => {
        input.addEventListener('focus', pause);
        input.addEventListener('blur', start);
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                input.blur();
                close();
            }
        });
    });

    modal.querySelectorAll('form.comment').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const input = form.querySelector('input');
            if (!input || !window.axios) {
                return;
            }
            try {
                const resp = await window.axios.post(root.dataset.commentUrl, {
                    commentable_type: 'App\\Models\\Story',
                    commentable_id: form.dataset.id,
                    message: input.value,
                    parent_id: null,
                });
                storyToast(resp.data?.OK, resp.data?.message);
                if (resp.data?.OK) {
                    input.value = '';
                }
            } catch (err) {
                storyToast(false, storyErrorMessage(err));
            }
        });
    });

    modal.querySelectorAll('.like').forEach((button) => {
        const icon = button.querySelector('i');
        const fill = (on) => {
            icon?.classList.toggle('ri-heart-fill', on);
            icon?.classList.toggle('ri-heart-line', !on);
        };
        button.addEventListener('mouseenter', () => fill(true));
        button.addEventListener('mouseleave', () => fill(button.classList.contains('liked')));
        button.addEventListener('click', async () => {
            if (!window.axios) {
                return;
            }
            try {
                const resp = await window.axios.post(root.dataset.likeUrl, {id: button.dataset.id});
                storyToast(resp.data?.OK, resp.data?.message);
                if (resp.data?.OK) {
                    const count = button.querySelector('b');
                    if (count) {
                        count.textContent = String((parseInt(count.textContent, 10) || 0) + 1);
                    }
                    button.classList.add('liked');
                    fill(true);
                }
            } catch (err) {
                storyToast(false, storyErrorMessage(err));
            }
        });
    });
};

const mountAllStories = () => document.querySelectorAll('.StoriesDefault').forEach(mountStories);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountAllStories);
} else {
    mountAllStories();
}
