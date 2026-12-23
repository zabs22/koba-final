import { $, $$, clamp, pad, finePointer, reduceMotion } from './util';

/* ---------- Accessible tabs (horizontal or vertical) --------------------- */

export function initTabs() {
    $$('[data-tabs]').forEach((scope) => {
        const list = $('[role="tablist"]', scope);
        const tabs = $$('[role="tab"]', list);
        const indicator = $('.tabs__indicator', list);
        const vertical = list.getAttribute('aria-orientation') === 'vertical';

        const placeIndicator = (tab) => {
            if (!indicator) return;
            indicator.style.setProperty('--x', `${tab.offsetLeft}px`);
            indicator.style.setProperty('--w', `${tab.offsetWidth}px`);
        };

        const select = (tab, focus = false) => {
            tabs.forEach((other) => {
                const selected = other === tab;
                other.setAttribute('aria-selected', String(selected));
                other.tabIndex = selected ? 0 : -1;
                const panel = document.getElementById(other.getAttribute('aria-controls'));
                if (!panel) return;
                panel.hidden = !selected;
                panel.classList.remove('is-active');
                if (selected) {
                    void panel.offsetWidth; // restart the entrance animation
                    panel.classList.add('is-active');
                }
            });
            placeIndicator(tab);
            if (list.scrollWidth > list.clientWidth) {
                list.scrollTo({ left: tab.offsetLeft - list.clientWidth / 2 + tab.offsetWidth / 2, behavior: 'smooth' });
            }
            if (focus) tab.focus();
        };

        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => select(tab));
            tab.addEventListener('keydown', (event) => {
                const prev = vertical ? 'ArrowUp' : 'ArrowLeft';
                const next = vertical ? 'ArrowDown' : 'ArrowRight';
                let target = null;
                if (event.key === next) target = tabs[(i + 1) % tabs.length];
                if (event.key === prev) target = tabs[(i - 1 + tabs.length) % tabs.length];
                if (event.key === 'Home') target = tabs[0];
                if (event.key === 'End') target = tabs[tabs.length - 1];
                if (target) {
                    event.preventDefault();
                    select(target, true);
                }
            });
        });

        const initial = tabs.find((tab) => tab.getAttribute('aria-selected') === 'true') || tabs[0];
        placeIndicator(initial);
        window.addEventListener('resize', () => placeIndicator(tabs.find((t) => t.tabIndex === 0)));
        document.fonts?.ready.then(() => placeIndicator(tabs.find((t) => t.tabIndex === 0)));
    });
}

/* ---------- Generic "hover/focus to feature" lists ----------------------- */

function initFeatureList(scope, itemSelector, onActivate) {
    const items = $$(itemSelector, scope);
    const activate = (item) => {
        if (item.classList.contains('is-active')) return;
        items.forEach((other) => other.classList.toggle('is-active', other === item));
        onActivate(items.indexOf(item));
    };
    items.forEach((item) => {
        item.addEventListener('pointerenter', (event) => { if (event.pointerType === 'mouse') activate(item); });
        item.addEventListener('focusin', () => activate(item));
        item.addEventListener('click', () => activate(item));
    });
}

export function initPrinciples() {
    $$('[data-principles]').forEach((scope) => {
        const images = $$('[data-principle-image]', scope);
        const count = $('[data-principle-count]', scope);
        initFeatureList(scope, '[data-principle]', (index) => {
            images.forEach((img, i) => img.classList.toggle('is-active', i === index));
            if (count) count.textContent = pad(index + 1);
        });
    });
}

export function initLocations() {
    $$('[data-locations]').forEach((scope) => {
        const images = $$('[data-branch-image]', scope);
        const moods = $$('[data-branch-mood]', scope);
        initFeatureList(scope, '[data-branch]', (index) => {
            images.forEach((img, i) => img.classList.toggle('is-active', i === index));
            moods.forEach((mood, i) => mood.classList.toggle('is-active', i === index));
        });
    });
}

/** Cake index on the Cakes page: hovering a name shows its photograph. */
export function initFeatures() {
    $$('[data-feature]').forEach((scope) => {
        const images = $$('[data-feature-image]', scope);
        initFeatureList(scope, '[data-feature-item]', (index) => {
            images.forEach((img, i) => img.classList.toggle('is-active', i === index));
        });
    });
}

/* ---------- Draggable carousel with native scroll-snap ------------------- */

export function initCarousels() {
    $$('[data-carousel]').forEach((carousel) => {
        const track = $('[data-carousel-track]', carousel);
        const prev = $('[data-carousel-prev]', carousel);
        const next = $('[data-carousel-next]', carousel);
        const bar = $('[data-carousel-progress]', carousel);
        const slides = $$('.carousel__slide', track);

        const update = () => {
            const max = track.scrollWidth - track.clientWidth;
            const visible = track.clientWidth / track.scrollWidth;
            bar?.style.setProperty('--p', clamp(visible + (1 - visible) * (max ? track.scrollLeft / max : 1)).toFixed(3));
            if (prev) prev.disabled = track.scrollLeft <= 4;
            if (next) next.disabled = track.scrollLeft >= max - 4;
        };

        const step = (direction) => {
            const width = slides[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0);
            track.scrollBy({ left: direction * width, behavior: 'smooth' });
        };

        prev?.addEventListener('click', () => step(-1));
        next?.addEventListener('click', () => step(1));
        track.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        track.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowRight') { event.preventDefault(); step(1); }
            if (event.key === 'ArrowLeft') { event.preventDefault(); step(-1); }
        });
        update();

        if (!finePointer) return;

        // Mouse drag; touch keeps native momentum scrolling.
        let startX = 0, startLeft = 0, dragging = false, moved = false;
        track.addEventListener('pointerdown', (event) => {
            if (event.pointerType !== 'mouse' || event.button !== 0) return;
            dragging = true;
            moved = false;
            startX = event.clientX;
            startLeft = track.scrollLeft;
        });
        window.addEventListener('pointermove', (event) => {
            if (!dragging) return;
            const dx = event.clientX - startX;
            if (!moved && Math.abs(dx) > 6) {
                moved = true;
                track.classList.add('is-dragging');
            }
            if (moved) track.scrollLeft = startLeft - dx;
        });
        window.addEventListener('pointerup', () => {
            if (!dragging) return;
            dragging = false;
            if (moved) {
                const left = track.scrollLeft;
                track.classList.remove('is-dragging');
                track.scrollLeft = left;
                // Settle on the nearest slide.
                const width = slides[0].getBoundingClientRect().width;
                track.scrollTo({ left: Math.round(left / width) * width, behavior: 'smooth' });
            }
        });
        track.addEventListener('click', (event) => {
            if (moved) {
                event.preventDefault();
                moved = false;
            }
        }, true);
    });
}

/* ---------- Inner-page hero slideshow ------------------------------------ */

export function initHeroSliders() {
    $$('[data-hero-slider]').forEach((hero) => {
        const slides = $$('[data-slide]', hero);
        const dots = $$('[data-slide-to]', hero);
        const toggle = $('[data-slide-pause]', hero);
        if (slides.length < 2) return;

        const duration = Number(hero.dataset.interval) || 7000;
        hero.style.setProperty('--slide-ms', `${duration}ms`);
        let index = 0;
        let timer = null;
        let userPaused = false;
        const holds = new Set();

        const show = (next) => {
            index = (next + slides.length) % slides.length;
            slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
            dots.forEach((dot, i) => {
                const active = i === index;
                dot.classList.remove('is-active');
                if (active) {
                    void dot.offsetWidth; // restart the progress bar
                    dot.classList.add('is-active');
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
            // Warm the next image so the crossfade never shows a blank frame.
            const upcoming = $('img', slides[(index + 1) % slides.length]);
            if (upcoming && upcoming.loading === 'lazy') upcoming.loading = 'eager';
            schedule();
        };

        const running = () => !reduceMotion && !userPaused && holds.size === 0;

        const schedule = () => {
            clearTimeout(timer);
            hero.classList.toggle('is-paused', !running() && !reduceMotion);
            if (running()) timer = setTimeout(() => show(index + 1), duration);
        };

        const hold = (reason, on) => {
            if (on) holds.add(reason); else holds.delete(reason);
            // Resuming restarts the current slide's timer and progress bar.
            if (!on && running()) show(index); else schedule();
        };

        if (reduceMotion) hero.classList.add('is-static');

        dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
        $('[data-slide-prev]', hero)?.addEventListener('click', () => show(index - 1));
        $('[data-slide-next]', hero)?.addEventListener('click', () => show(index + 1));

        // Horizontal swipe on touch screens.
        let touchX = null;
        hero.addEventListener('touchstart', (event) => { touchX = event.touches[0].clientX; }, { passive: true });
        hero.addEventListener('touchend', (event) => {
            if (touchX === null) return;
            const dx = event.changedTouches[0].clientX - touchX;
            touchX = null;
            if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
        }, { passive: true });

        toggle?.addEventListener('click', () => {
            userPaused = !userPaused;
            toggle.setAttribute('aria-label', userPaused ? toggle.dataset.labelPlay : toggle.dataset.labelPause);
            if (userPaused) schedule(); else show(index);
        });

        hero.addEventListener('focusin', () => hold('focus', true));
        hero.addEventListener('focusout', (event) => { if (!hero.contains(event.relatedTarget)) hold('focus', false); });
        document.addEventListener('visibilitychange', () => hold('hidden', document.hidden));

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(([entry]) => hold('offscreen', !entry.isIntersecting)).observe(hero);
        }

        show(0);
    });
}
/* ---------- Signature creations: dish hover previews --------------------- */

export function initDishPreviews() {
    $$('[data-dishes]').forEach((panel) => {
        const links = $$('[data-dish]', panel);
        const images = $$('[data-dish-image]', panel);
        const caption = $('[data-dish-caption]', panel);
        const poster = $('.cpanel__poster', panel);
        const posterItems = $$('[data-dish-poster]', panel);
        const list = $('.cpanel__items', panel);
        const defaultCaption = caption?.textContent;

        const preview = (link) => {
            const slug = link ? link.dataset.dish : '';
            const hasImage = images.some((img) => img.dataset.dishImage === slug && slug);
            images.forEach((img) => img.classList.toggle('is-active', img.dataset.dishImage === (hasImage ? slug : '')));
            if (caption) caption.textContent = link ? link.dataset.dishName : defaultCaption;
            links.forEach((other) => other.classList.toggle('is-active', other === link));
            poster?.classList.toggle('has-focus', Boolean(link));
            posterItems.forEach((item) => item.classList.toggle('is-active', item.dataset.dishPoster === slug));
        };

        links.forEach((link) => {
            link.addEventListener('pointerenter', (event) => { if (event.pointerType === 'mouse') preview(link); });
            link.addEventListener('focus', () => preview(link));
        });
        list.addEventListener('pointerleave', () => preview(null));
        list.addEventListener('focusout', (event) => { if (!list.contains(event.relatedTarget)) preview(null); });

        // Warm the dish photographs once the list is first approached.
        const warm = () => images.forEach((img) => { img.loading = 'eager'; });
        list.addEventListener('pointerenter', warm, { once: true });
    });
}

/* ---------- Kitchen films (homepage hero and "From our kitchen") --------- */
/*
 * Muted, looping, decorative films ([data-video]). Each plays only while on
 * screen, has a pause button ([data-video-toggle aria-controls=id]) that the
 * visitor's choice sticks to, and stays on its poster with reduced motion.
 * [data-video-lazy] films load nothing until they are about to scroll into view.
 */
export function initVideos() {
    $$('[data-video]').forEach((video) => {
        const toggle = $(`[data-video-toggle][aria-controls="${video.id}"]`);
        let paused = reduceMotion; // the visitor's choice (or their motion setting)
        let visible = false;

        const label = () => {
            if (!toggle) return;
            toggle.classList.toggle('is-paused', paused);
            toggle.setAttribute('aria-label', paused ? toggle.dataset.labelPlay : toggle.dataset.labelPause);
        };
        const sync = () => {
            if (!paused && visible) {
                if (video.preload === 'none') video.preload = 'auto';
                video.play().catch(() => { /* autoplay blocked: the poster stays, the button can start it */ paused = true; label(); });
            } else {
                video.pause();
            }
        };

        // Wide screens play the 16:9 cut (<source media>); give them its matching poster too.
        if (video.dataset.posterWide && window.matchMedia('(min-width: 900px)').matches) video.poster = video.dataset.posterWide;
        if (reduceMotion) video.removeAttribute('autoplay');
        video.pause();
        label();

        toggle?.addEventListener('click', () => {
            paused = !paused;
            label();
            sync();
        });

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(([entry]) => {
                visible = entry.isIntersecting;
                sync();
            }, { rootMargin: video.hasAttribute('data-video-lazy') ? '200px 0px' : '0px' }).observe(video);
        } else {
            visible = true;
            sync();
        }
    });
}
