/*
 * KOBA — QR digital menu: one branch's menu (site/qr-menu.blade.php) and the
 * branch picker (site/qr-menu-branches.blade.php).
 * Category filter, search, the item dialog and image loading. Dependency-free.
 * Display only: nothing here adds to a cart or places an order.
 */

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

const normalise = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();

/* ---------- Photographs: fade in once loaded ---------------------------- */
function initImages() {
    $$('.qm-media img').forEach((img) => {
        const media = img.closest('.qm-media');
        const done = () => media.classList.add('is-loaded');
        if (img.complete && img.naturalWidth) done();
        else {
            img.addEventListener('load', done, { once: true });
            img.addEventListener('error', () => { media.classList.add('is-loaded'); img.remove(); }, { once: true });
        }
    });
}

/* ---------- Cards rise in as they arrive -------------------------------- */
function initReveal() {
    const cards = $$('[data-qm-item]');
    if (reduceMotion || !('IntersectionObserver' in window)) {
        cards.forEach((card) => card.classList.add('is-in'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            io.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -6% 0px' });
    cards.forEach((card) => io.observe(card));
}

/* ---------- Sticky bar shadow ------------------------------------------- */
function initStickyBar() {
    const bar = $('[data-qm-bar]');
    const sentinel = $('[data-qm-sentinel]');
    if (!bar || !sentinel || !('IntersectionObserver' in window)) return;
    new IntersectionObserver(([entry]) => bar.classList.toggle('is-stuck', !entry.isIntersecting)).observe(sentinel);
}

/* ---------- Categories and search ---------------------------------------
 * The branch menu opens on a grid of category cards (the same cards as the
 * locations). A card shows that category's dishes, with a sticky bar back to
 * the grid; the phone's back button does the same (each category is a history
 * entry, #cat-3). Searching looks through every dish. Without JavaScript the
 * cards are plain links to the sections below, which all stay visible.
 */
function initFilters() {
    const main = $('[data-qm-main]');
    const pick = $('[data-qm-pick]');
    if (!main || !pick) return;

    const bar = $('[data-qm-bar]');
    const cards = $$('[data-qm-cat]', pick);
    const grid = $('[data-qm-picks]', pick);
    const sections = $$('[data-qm-section]');
    const featured = $('[data-qm-featured]');
    const input = $('[data-qm-search]');
    const clears = $$('[data-qm-clear]');
    const noResults = $('[data-qm-noresults]');
    const term = $('[data-qm-term]');
    const status = $('[data-qm-status]');
    const current = $('[data-qm-current]');
    const currentCount = $('[data-qm-current-count]');
    const back = $('[data-qm-back]');

    const nameOf = (id) => $(`#cat-${id}-title`)?.textContent.trim() ?? '';
    let category = null; // null: the grid of categories
    let query = '';
    let pushed = false; // did we add the history entry we're on?

    const render = () => {
        const searching = !!query;
        const inCategory = !searching && category !== null;
        let shown = 0;

        sections.forEach((section) => {
            const mine = section.dataset.qmSection === category;
            let matches = 0;
            $$('[data-qm-item]', section).forEach((card) => {
                const match = searching ? card.dataset.qmText.includes(query) : inCategory && mine;
                card.hidden = !match;
                if (match) {
                    matches++;
                    card.classList.add('is-in'); // show results at once, not on scroll
                }
            });
            section.hidden = matches === 0;
            shown += matches;
        });

        pick.hidden = inCategory;
        grid.hidden = searching;
        if (featured) featured.hidden = searching || inCategory;
        if (bar) bar.hidden = !inCategory;
        noResults.hidden = !searching || shown > 0;
        if (term) term.textContent = input.value.trim();
        clears.forEach((button) => { button.hidden = !searching; });

        if (inCategory) {
            current.textContent = nameOf(category);
            currentCount.textContent = `${shown} ${shown === 1 ? 'item' : 'items'}`;
        }
        status.textContent = searching
            ? `${shown} ${shown === 1 ? 'dish' : 'dishes'} found`
            : inCategory ? `Showing ${nameOf(category)}` : 'Choose a category';
    };

    // The top of the menu, just under the sticky bar when it shows.
    const toTop = () => {
        const under = bar && !bar.hidden ? bar.offsetHeight : 0;
        const top = main.getBoundingClientRect().top + window.scrollY - under - 1;
        if (window.scrollY > top || category !== null) window.scrollTo({ top: Math.max(0, top), behavior: 'auto' });
    };

    // Open a category (or the grid, with null).
    const show = (value, { history: record = 'push' } = {}) => {
        category = value;
        if (query) { query = ''; input.value = ''; }
        render();
        const url = value === null ? location.pathname + location.search : `#cat-${value}`;
        if (record === 'push' && value !== null) { history.pushState({ qmCat: value }, '', url); pushed = true; }
        else if (record === 'replace') history.replaceState(value === null ? null : { qmCat: value }, '', url);
        toTop();
        if (value !== null) back?.focus({ preventScroll: true });
    };

    cards.forEach((card) => card.addEventListener('click', (event) => {
        event.preventDefault();
        show(card.dataset.qmCat);
    }));

    // Back to the categories: undo our own history entry, so the phone's back button stays in step.
    back?.addEventListener('click', () => {
        if (pushed && history.state?.qmCat === category) history.back();
        else show(null, { history: 'replace' });
    });
    window.addEventListener('popstate', () => {
        const id = location.hash.match(/^#cat-(\d+)$/)?.[1] ?? null;
        pushed = false;
        category = id && sections.some((s) => s.dataset.qmSection === id) ? id : null;
        if (query) { query = ''; input.value = ''; }
        render();
        toTop();
    });

    let typing;
    input.addEventListener('input', () => {
        clearTimeout(typing);
        typing = setTimeout(() => {
            query = normalise(input.value);
            if (query) category = null;
            render();
        }, 120);
    });
    const clear = () => { input.value = ''; query = ''; render(); };
    input.addEventListener('keydown', (event) => { if (event.key === 'Escape' && input.value) clear(); });
    input.addEventListener('search', () => { if (!input.value) clear(); });
    clears.forEach((button) => button.addEventListener('click', () => { clear(); input.focus(); }));

    // Opened with a category in the address (#cat-3): start there.
    const fromHash = location.hash.match(/^#cat-(\d+)$/)?.[1];
    if (fromHash && sections.some((s) => s.dataset.qmSection === fromHash)) {
        category = fromHash;
        render();
        requestAnimationFrame(toTop);
    } else {
        render();
    }
    main.classList.add('is-ready');
}

/* ---------- Choose a location: search by name or area ------------------- */
function initPlaces() {
    const input = $('[data-qm-place-search]');
    if (!input) return;

    const places = $$('[data-qm-place]');
    const clears = $$('[data-qm-place-clear]');
    const none = $('[data-qm-place-none]');
    const term = $('[data-qm-place-term]');
    const status = $('[data-qm-place-status]');

    const render = () => {
        const query = normalise(input.value);
        let shown = 0;
        places.forEach((place) => {
            const match = !query || place.dataset.qmText.includes(query);
            place.hidden = !match;
            if (match) {
                shown++;
                if (query) place.classList.add('is-in');
            }
        });
        none.hidden = shown > 0;
        term.textContent = input.value.trim();
        clears.forEach((button) => { button.hidden = !query; });
        status.textContent = query ? `${shown} ${shown === 1 ? 'location' : 'locations'} found` : '';
    };

    let typing;
    input.addEventListener('input', () => { clearTimeout(typing); typing = setTimeout(render, 100); });
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && input.value) { input.value = ''; render(); }
    });
    input.addEventListener('search', render);
    clears.forEach((button) => button.addEventListener('click', () => { input.value = ''; render(); input.focus(); }));
    render();
}

/* ---------- Picker: the location nearest to the guest -------------------- */
/*
 * On arrival the browser asks for the guest's location (it remembers the
 * answer). The café locator (/find-a-cafe/nearest, the same ranking as the
 * Locations page) orders the branches by driving time; if it can't be reached,
 * straight-line distance from the cards' coordinates does. The nearest branch
 * moves to the front with a badge. The location is never stored.
 */
const kilometres = (m) => (m < 950 ? `${Math.max(10, Math.round(m / 10) * 10)} m` : `${(m / 1000).toFixed(1)} km`);
const driveTime = (s) => `${Math.max(1, Math.round(s / 60))} min`;

function straightLine(lat1, lng1, lat2, lng2) {
    const rad = (d) => (d * Math.PI) / 180;
    const a = Math.sin(rad(lat2 - lat1) / 2) ** 2 + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lng2 - lng1) / 2) ** 2;
    return 2 * 6371000 * Math.asin(Math.sqrt(a));
}

function initNearby() {
    const bar = $('[data-qm-nearby]');
    if (!bar) return;

    const list = $('.qm-places__list');
    const places = $$('[data-qm-place]').filter((place) => place.dataset.lat);
    const text = $('[data-qm-nearby-text]', bar);
    const go = $('[data-qm-nearby-go]', bar);
    const retry = $('[data-qm-nearby-retry]', bar);
    // Geolocation only works over https:// (or on localhost).
    if (!places.length || !window.isSecureContext || !('geolocation' in navigator)) return;

    const show = (message, { state, link = null, canRetry = false }) => {
        bar.hidden = false;
        bar.dataset.state = state;
        text.textContent = message;
        go.hidden = !link;
        if (link) go.href = link;
        retry.hidden = !canRetry;
    };

    // Server ranking (roads and traffic) when it answers; straight lines otherwise.
    const rank = async ({ latitude: lat, longitude: lng, accuracy }) => {
        const token = $('meta[name="csrf-token"]')?.content ?? '';
        // Don't keep the guest waiting on a slow routing service.
        const slow = new AbortController();
        const timer = setTimeout(() => slow.abort(), 6000);
        try {
            const response = await fetch(bar.dataset.url, {
                method: 'POST',
                signal: slow.signal,
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ lat, lng, accuracy: Math.round(accuracy) }),
            });
            if (!response.ok) throw new Error(String(response.status));
            const data = await response.json();
            const order = data.branches.map((b) => b.key);
            const byKey = new Map(data.branches.map((b) => [b.key, b]));
            const ranked = places.filter((p) => byKey.has(p.dataset.key))
                .sort((a, b) => order.indexOf(a.dataset.key) - order.indexOf(b.dataset.key))
                .map((place) => {
                    const b = byKey.get(place.dataset.key);
                    return { place, metres: b.road_m, seconds: data.in_area ? b.drive_s : null, estimated: b.estimated };
                });
            if (ranked.length) return { ranked, inArea: data.in_area };
        } catch { /* offline, slow or busy: measure here instead */ } finally { clearTimeout(timer); }

        const ranked = places.map((place) => ({ place, metres: straightLine(lat, lng, +place.dataset.lat, +place.dataset.lng), seconds: null, estimated: true }))
            .sort((a, b) => a.metres - b.metres);
        return { ranked, inArea: ranked[0].metres <= 60000 };
    };

    const apply = ({ ranked, inArea }) => {
        ranked.forEach(({ place, metres }, i) => {
            $('[data-qm-place-away-text]', place).textContent = `${kilometres(metres)} away`;
            $('[data-qm-place-away]', place).hidden = !inArea;
            $('[data-qm-place-nearest]', place).hidden = i !== 0 || !inArea;
            place.classList.toggle('is-nearest', i === 0 && inArea);
            if (inArea) list.append(place); // nearest first
        });
        if (inArea) $$('[data-qm-place]').filter((p) => !p.dataset.lat).forEach((p) => list.append(p));

        const best = ranked[0];
        const name = `KOBA ${best.place.dataset.short}`;
        if (!inArea) {
            show(`You seem to be far from our cafés: the nearest is ${name}, ${kilometres(best.metres)} away. Choose your location below.`, { state: 'far', canRetry: true });
            return;
        }
        const how = best.seconds && !best.estimated ? `about ${driveTime(best.seconds)} by car (${kilometres(best.metres)})` : `about ${kilometres(best.metres)} away`;
        show(`Nearest to you: ${name}, ${how}.`, { state: 'found', link: $('a', best.place).href });
    };

    const locate = () => {
        show('Finding the location nearest to you…', { state: 'locating' });
        navigator.geolocation.getCurrentPosition(
            async (position) => apply(await rank(position.coords)),
            (error) => show(error.code === 1
                ? 'Location is off for this page. Allow it in your browser to see the nearest location, or choose one below.'
                : 'We couldn’t find where you are. Try again, or choose your location below.', { state: 'error', canRetry: true }),
            { enableHighAccuracy: true, timeout: 12000, maximumAge: 5 * 60 * 1000 },
        );
    };

    retry.addEventListener('click', locate);

    // Ask straight away, unless the guest already said no (then just offer the button).
    const ask = () => {
        if (navigator.permissions?.query) {
            navigator.permissions.query({ name: 'geolocation' })
                .then((status) => (status.state === 'denied'
                    ? show('Turn on location in your browser to see the nearest location, or choose one below.', { state: 'error', canRetry: true })
                    : locate()))
                .catch(locate);
        } else {
            locate();
        }
    };

    // On the homepage (data-ask="in-view"), wait until the cards are on screen.
    if (bar.dataset.ask === 'in-view' && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            if (!entries.some((entry) => entry.isIntersecting)) return;
            io.disconnect();
            ask();
        }, { threshold: 0.25 });
        io.observe(list);
    } else {
        ask();
    }
}

/* ---------- Item dialog --------------------------------------------------
 * Opens with the dish's details, closes with a short exit animation (the close
 * button, a tap on the backdrop, Escape), and on phones the sheet can be
 * swiped down to close.
 */
function initDialog() {
    const dialog = $('[data-qm-dialog]');
    const data = $('#qm-items');
    if (!dialog || !data || typeof dialog.showModal !== 'function') return;

    const items = JSON.parse(data.textContent);
    const shell = $('[data-qm-d-shell]', dialog);
    const panel = $('[data-qm-d-panel]', dialog);
    const media = $('[data-qm-d-media]', dialog);
    const image = $('[data-qm-d-image]', dialog);
    const empty = $('[data-qm-d-empty]', dialog);
    const price = $('[data-qm-d-price]', dialog);
    const sheet = window.matchMedia('(max-width: 719px)');
    const still = window.matchMedia('(prefers-reduced-motion: reduce)');
    let opener = null;
    let closing = false;

    const open = (id, trigger) => {
        const item = items[id];
        if (!item) return;
        opener = trigger;

        $('[data-qm-d-name]', dialog).textContent = item.name;
        $('[data-qm-d-category]', dialog).textContent = item.category || '';
        $('[data-qm-d-badge]', dialog).hidden = !item.featured;
        price.textContent = item.price;
        price.classList.toggle('is-ask', !!item.ask);
        $('[data-qm-d-text]', dialog).textContent = item.description || '';
        const marks = $('[data-qm-d-marks]', dialog);
        marks.replaceChildren(...(item.dietary || []).map((label) => {
            const mark = document.createElement('span');
            mark.className = `qm-mark qm-mark--${label.toLowerCase()}`;
            mark.textContent = label;
            return mark;
        }));
        marks.hidden = !marks.childElementCount;
        empty.hidden = !!item.image;
        if (item.image) {
            // Reuse the card's photo when it has already loaded; if the photo can't be
            // loaded at all, show the KOBA mark rather than an empty frame.
            const shown = trigger?.querySelector('.qm-media img');
            const src = shown?.complete && shown.naturalWidth ? (shown.currentSrc || shown.src) : item.image;
            media.classList.remove('is-loaded');
            image.hidden = false;
            image.alt = item.name;
            image.onload = () => media.classList.add('is-loaded');
            image.onerror = () => {
                image.hidden = true;
                empty.hidden = false;
                media.classList.add('is-loaded');
            };
            if (image.getAttribute('src') !== src) image.src = src;
            else if (image.complete && !image.naturalWidth) image.onerror(); // same photo, already failed
            if (image.complete && image.naturalWidth) media.classList.add('is-loaded');
        } else {
            image.hidden = true;
            image.removeAttribute('src');
            media.classList.add('is-loaded');
        }

        closing = false;
        dialog.classList.remove('is-closing', 'is-dragging');
        shell.style.transform = '';
        dialog.showModal();
        panel.scrollTop = 0;
        $('.qm-dialog__body', dialog).scrollTop = 0;
        document.body.classList.add('qm-locked');
        $('[data-qm-close]', dialog).focus();
    };

    // Plays the exit animation, then closes. Without motion it closes at once.
    const dismiss = () => {
        if (!dialog.open || closing) return;
        if (still.matches) return dialog.close();
        closing = true;
        dialog.classList.add('is-closing');
        let done = false;
        const finish = () => {
            if (done) return;
            done = true;
            dialog.close();
        };
        shell.addEventListener('animationend', finish, { once: true });
        setTimeout(finish, 450);
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-qm-open]');
        if (trigger) open(trigger.dataset.qmOpen, trigger);
    });

    $('[data-qm-close]', dialog).addEventListener('click', dismiss);
    // A tap on the backdrop (outside the card) closes it.
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dismiss();
    });
    // Escape: animate out instead of vanishing.
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        dismiss();
    });
    dialog.addEventListener('close', () => {
        closing = false;
        dialog.classList.remove('is-closing', 'is-dragging');
        shell.style.transform = '';
        document.body.classList.remove('qm-locked');
        opener?.focus({ preventScroll: true });
    });

    // Phones: drag the sheet down from the top of its content to close it.
    let startY = null;
    let lastY = 0;
    let lastT = 0;
    let speed = 0;
    shell.addEventListener('touchstart', (event) => {
        if (!sheet.matches || closing || panel.scrollTop > 0 || event.touches.length > 1) return;
        startY = lastY = event.touches[0].clientY;
        lastT = event.timeStamp;
        speed = 0;
    }, { passive: true });
    shell.addEventListener('touchmove', (event) => {
        if (startY === null) return;
        const y = event.touches[0].clientY;
        const pulled = y - startY;
        if (pulled <= 0) {
            dialog.classList.remove('is-dragging');
            shell.style.transform = '';
            return;
        }
        if (panel.scrollTop > 0) return;
        if (event.cancelable) event.preventDefault();
        dialog.classList.add('is-dragging');
        shell.style.transform = `translateY(${pulled}px)`;
        speed = (y - lastY) / Math.max(1, event.timeStamp - lastT);
        lastY = y;
        lastT = event.timeStamp;
    }, { passive: false });
    const release = () => {
        if (startY === null) return;
        const pulled = lastY - startY;
        startY = null;
        if (!dialog.classList.contains('is-dragging')) return;
        if (pulled > 120 || speed > 0.6) {
            // Carry on from where the finger let go.
            shell.style.transition = 'transform 0.3s cubic-bezier(0.32, 0.72, 0, 1)';
            shell.style.transform = 'translateY(100%)';
            setTimeout(() => {
                shell.style.transition = '';
                dialog.close();
            }, 300);
        } else {
            shell.style.transition = 'transform 0.45s cubic-bezier(0.32, 0.72, 0, 1)';
            shell.style.transform = '';
            setTimeout(() => {
                shell.style.transition = '';
                dialog.classList.remove('is-dragging');
            }, 450);
        }
    };
    shell.addEventListener('touchend', release);
    shell.addEventListener('touchcancel', release);
}

initImages();
initStickyBar();
initFilters();
initPlaces();
initNearby();
initReveal();
initDialog();
