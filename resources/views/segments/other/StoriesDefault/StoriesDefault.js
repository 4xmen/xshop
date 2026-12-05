/* Story viewer: rings open a full screen player with progress, like and comment */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.StoriesDefault').forEach(function (root) {
        const modal = root.querySelector('#story-modal');
        const items = Array.from(root.querySelectorAll('.story-default-item'));
        if (!modal || items.length === 0) {
            return;
        }

        const slides = Array.from(modal.querySelectorAll('.slide'));
        const fills = Array.from(modal.querySelectorAll('.sty-fill'));
        const timeout = parseInt(root.querySelector('#def-story-timeout')?.value, 10);
        const duration = Math.max(Number.isNaN(timeout) ? 10 : timeout, 3) * 1000;

        let index = 0;
        let elapsed = 0;
        let last = 0;
        let frame = null;
        let paused = false;
        let opener = null;

        const videoOf = function (i) {
            return slides[i].querySelector('video');
        };

        /* Progress: video time for clips, the timeout for images */
        const tick = function (now) {
            if (!paused) {
                elapsed += now - last;
            }
            last = now;
            const video = videoOf(index);
            const ratio = video && video.duration
                ? video.currentTime / video.duration
                : elapsed / duration;
            fills[index].style.inlineSize = Math.min(ratio, 1) * 100 + '%';
            if (ratio >= 1) {
                next();
                return;
            }
            frame = requestAnimationFrame(tick);
        };

        const stop = function () {
            cancelAnimationFrame(frame);
            slides.forEach(function (s, i) {
                const v = videoOf(i);
                if (v) {
                    v.pause();
                }
            });
        };

        const show = function (i) {
            stop();
            index = i;
            elapsed = 0;
            slides.forEach(function (s, k) {
                s.classList.toggle('active', k === i);
            });
            fills.forEach(function (f, k) {
                f.style.inlineSize = k < i ? '100%' : '0%';
            });
            const video = videoOf(i);
            if (video) {
                video.currentTime = 0;
                video.play().catch(function () {
                });
            }
            last = performance.now();
            frame = requestAnimationFrame(tick);
        };

        const open = function (i, trigger) {
            opener = trigger;
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            show(i);
            modal.querySelector('.sty-close').focus();
        };

        const close = function () {
            stop();
            modal.hidden = true;
            document.body.style.overflow = '';
            if (opener) {
                opener.focus();
            }
        };

        const next = function () {
            if (index < slides.length - 1) {
                show(index + 1);
            } else {
                close();
            }
        };

        const prev = function () {
            show(Math.max(index - 1, 0));
        };

        const setPaused = function (on) {
            paused = on;
            const video = videoOf(index);
            if (video) {
                on ? video.pause() : video.play().catch(function () {
                });
            }
        };

        items.forEach(function (item, i) {
            item.addEventListener('click', function () {
                open(i, item);
            });
        });

        modal.querySelector('.sty-close').addEventListener('click', close);
        modal.querySelector('.nav-zone.prev').addEventListener('click', prev);
        modal.querySelector('.nav-zone.next').addEventListener('click', next);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                close();
            }
        });

        /* Hold on the story to pause it */
        modal.querySelector('.modal-content').addEventListener('pointerdown', function () {
            setPaused(true);
        });
        ['pointerup', 'pointercancel', 'pointerleave'].forEach(function (type) {
            modal.querySelector('.modal-content').addEventListener(type, function () {
                if (!modal.contains(document.activeElement) || document.activeElement.tagName !== 'INPUT') {
                    setPaused(false);
                }
            });
        });

        /* Keyboard: Escape closes, arrows move (mirrored in RTL) */
        document.addEventListener('keydown', function (e) {
            if (modal.hidden || e.target.tagName === 'INPUT') {
                if (!modal.hidden && e.key === 'Escape') {
                    e.target.blur();
                }
                return;
            }
            const rtl = getComputedStyle(root).direction === 'rtl';
            if (e.key === 'Escape') {
                close();
            } else if (e.key === 'ArrowRight') {
                rtl ? prev() : next();
            } else if (e.key === 'ArrowLeft') {
                rtl ? next() : prev();
            }
        });

        /* Typing a comment pauses the story */
        modal.querySelectorAll('.comment input').forEach(function (input) {
            input.addEventListener('focus', function () {
                setPaused(true);
            });
            input.addEventListener('blur', function () {
                setPaused(false);
            });
        });

        document.addEventListener('visibilitychange', function () {
            if (!modal.hidden) {
                setPaused(document.hidden);
            }
        });

        const toastError = function (err) {
            const res = err.response;
            if (res && res.status === 422 && res.data.errors) {
                window.$toast.error(Object.values(res.data.errors)[0][0]);
            } else if (res) {
                window.$toast.error(res.data.message || 'An error occurred');
            } else {
                window.$toast.error('No response from server');
            }
        };

        /* Comment */
        modal.querySelectorAll('.comment').forEach(function (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const input = form.querySelector('input');
                const button = form.querySelector('.send-story-comment');
                if (input.value.trim() === '') {
                    return;
                }
                button.disabled = true;
                try {
                    const resp = await axios.post(root.querySelector('#story-comment-url').value, {
                        commentable_type: 'App\\Models\\Story',
                        commentable_id: button.dataset.id,
                        message: input.value,
                        parent_id: null,
                    });
                    if (resp.data.OK) {
                        window.$toast.success(resp.data.message);
                        input.value = '';
                    } else {
                        window.$toast.error(resp.data.message);
                    }
                } catch (err) {
                    toastError(err);
                }
                button.disabled = false;
            });
        });

        /* Like, once per story */
        modal.querySelectorAll('.like').forEach(function (btn) {
            btn.addEventListener('click', async function () {
                if (btn.classList.contains('is-liked')) {
                    return;
                }
                btn.disabled = true;
                try {
                    const resp = await axios.post(root.querySelector('#like-url').value, {id: btn.dataset.id});
                    if (resp.data.OK) {
                        window.$toast.success(resp.data.message);
                        const count = btn.querySelector('b');
                        count.textContent = (parseInt(count.textContent, 10) + 1).toString();
                        btn.classList.add('is-liked');
                        btn.querySelector('i').className = 'ri-heart-fill';
                    } else {
                        window.$toast.error(resp.data.message);
                    }
                } catch (err) {
                    toastError(err);
                }
                btn.disabled = false;
            });
        });
    });
});
