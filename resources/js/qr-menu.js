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

/* ---------- Categories and search --------------------------------------- */
function initFilters() {
    const bar = $('[data-qm-bar]');
    if (!bar) return;

    const chips = $$('[data-qm-cat]', bar);
    const sections = $$('[data-qm-section]');
    const featured = $('[data-qm-featured]');
    const input = $('[data-qm-search]');
    const clears = $$('[data-qm-clear]');
    const noResults = $('[data-qm-noresults]');
    const term = $('[data-qm-term]');
    const status = $('[data-qm-status]');
    const main = $('#menu');

    let category = 'all';
    let query = '';

    const render = () => {
        let shown = 0;

        sections.forEach((section) => {
            const inCategory = category === 'all' || section.dataset.qmSection === category;
            let matches = 0;
            $$('[data-qm-item]', section).forEach((card) => {
                const match = inCategory && (!query || card.dataset.qmText.includes(query));
                card.hidden = !match;
                if (match) {
                    matches++;
                    // After filtering, show results at once rather than waiting to scroll into view.
                    if (query || category !== 'all') card.classList.add('is-in');
                }
            });
            section.hidden = matches === 0;
            shown += matches;
        });

        if (featured) featured.hidden = category !== 'all' || !!query;
        noResults.hidden = shown > 0;
        if (term) term.textContent = input.value.trim();
        clears.forEach((button) => { button.hidden = !query; });

        chips.forEach((chip) => {
            const active = chip.dataset.qmCat === category;
            chip.classList.toggle('is-active', active);
            if (active) chip.setAttribute('aria-current', 'true');
            else chip.removeAttribute('aria-current');
        });

        const label = category === 'all' ? 'the whole menu' : chips.find((chip) => chip.dataset.qmCat === category)?.textContent.trim();
        status.textContent = query ? `${shown} ${shown === 1 ? 'dish' : 'dishes'} found` : `Showing ${label}`;
    };

    // Bring the top of the menu just under the sticky bar.
    const toMenuTop = () => {
        const top = main.getBoundingClientRect().top + window.scrollY - bar.offsetHeight + 1;
        if (window.scrollY > top || category !== 'all') {
            window.scrollTo({ top: Math.max(0, top), behavior: reduceMotion ? 'auto' : 'smooth' });
        }
    };

    const centreChip = (chip) => {
        const list = chip.closest('[data-qm-cats]');
        const left = chip.offsetLeft - (list.clientWidth - chip.offsetWidth) / 2;
        list.scrollTo({ left, behavior: reduceMotion ? 'auto' : 'smooth' });
    };

    const select = (value, { scroll = true } = {}) => {
        category = value;
        if (query) {
            query = '';
            input.value = '';
        }
        render();
        const chip = chips.find((item) => item.dataset.qmCat === value);
        if (chip) centreChip(chip);
        history.replaceState(null, '', value === 'all' ? location.pathname + location.search : `#cat-${value}`);
        if (scroll) toMenuTop();
    };

    chips.forEach((chip) => chip.addEventListener('click', (event) => {
        event.preventDefault();
        select(chip.dataset.qmCat);
    }));

    let typing;
    input.addEventListener('input', () => {
        clearTimeout(typing);
        typing = setTimeout(() => {
            query = normalise(input.value);
            if (query) category = 'all';
            render();
        }, 120);
    });
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && input.value) {
            input.value = '';
            query = '';
            render();
        }
    });
    input.addEventListener('search', () => { if (!input.value) { query = ''; render(); } });

    clears.forEach((button) => button.addEventListener('click', () => {
        input.value = '';
        query = '';
        render();
        input.focus();
    }));

    // Opened with a category in the address (#cat-3): start there.
    const fromHash = location.hash.match(/^#cat-(\d+)$/)?.[1];
    if (fromHash && chips.some((chip) => chip.dataset.qmCat === fromHash)) {
        select(fromHash, { scroll: false });
        requestAnimationFrame(() => toMenuTop());
    } else {
        render();
    }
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

/* ---------- Item dialog -------------------------------------------------- */
function initDialog() {
    const dialog = $('[data-qm-dialog]');
    const data = $('#qm-items');
    if (!dialog || !data || typeof dialog.showModal !== 'function') return;

    const items = JSON.parse(data.textContent);
    const media = $('[data-qm-d-media]', dialog);
    const image = $('[data-qm-d-image]', dialog);
    const empty = $('[data-qm-d-empty]', dialog);
    let opener = null;

    const open = (id, trigger) => {
        const item = items[id];
        if (!item) return;
        opener = trigger;

        $('[data-qm-d-name]', dialog).textContent = item.name;
        $('[data-qm-d-category]', dialog).textContent = item.featured ? `${item.category} · House favourite` : item.category;
        $('[data-qm-d-price]', dialog).textContent = item.price;
        $('[data-qm-d-text]', dialog).textContent = item.description || '';
        empty.hidden = !!item.image;
        if (item.image) {
            media.classList.remove('is-loaded');
            image.hidden = false;
            image.onload = () => media.classList.add('is-loaded');
            image.src = item.image;
            if (image.complete && image.naturalWidth) media.classList.add('is-loaded');
        } else {
            image.hidden = true;
            image.removeAttribute('src');
            media.classList.add('is-loaded');
        }

        dialog.showModal();
        document.body.classList.add('qm-locked');
        $('[data-qm-close]', dialog).focus();
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-qm-open]');
        if (trigger) open(trigger.dataset.qmOpen, trigger);
    });

    $('[data-qm-close]', dialog).addEventListener('click', () => dialog.close());
    // A tap on the backdrop (outside the panel) closes it.
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', () => {
        document.body.classList.remove('qm-locked');
        opener?.focus({ preventScroll: true });
    });
}

initImages();
initStickyBar();
initFilters();
initPlaces();
initReveal();
initDialog();
