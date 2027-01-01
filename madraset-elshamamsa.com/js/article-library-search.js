import { mountLibrarySearch } from './library-search.js?v=5';

const browse = document.querySelector('[data-article-library-browse]');
const articleTable = browse.querySelector('table');
const textTemplate = document.createElement('template');

function plainText(value) {
    textTemplate.innerHTML = String(value ?? '').replace(/<br\s*\/?>|<\/p>/giu, ' ');
    return textTemplate.content.textContent.replace(/<br\s*\/?>|<\/p>/giu, ' ').trim();
}

const records = Array.from(articleTable.querySelectorAll('[data-library-record]'), element => {
    const record = JSON.parse(element.dataset.libraryRecord);
    const preview = plainText(record.preview);
    return {
        ...record,
        title: plainText(record.title),
        keywords: plainText(record.keywords),
        metadata: plainText(record.metadata),
        preview,
        body: [preview, ...(record.body ?? []).map(plainText), ...(record.copticPassages ?? [])].filter(Boolean),
        element,
    };
});

// Some libraries shuffle their rows on every visit. Back must show the order the visitor left.
const returning = performance.getEntriesByType('navigation')[0]?.type === 'back_forward';
const savedOrder = returning && history.state?.libraryBrowseOrder;
if (savedOrder) {
    const positions = new Map(savedOrder.map((id, index) => [id, index]));
    const position = record => positions.get(record.id) ?? positions.size;
    records.sort((a, b) => position(a) - position(b));
    articleTable.tBodies[0].append(...records.map(record => record.element));
}

document.querySelectorAll('img[data-lazysrc]').forEach(img => {
    img.loading = 'lazy';
    img.src = img.dataset.lazysrc;
});

// Every row is already in the page. Show the first ones, then more as the visitor scrolls.
// Long libraries pause at a button every AUTO_ROWS rows, so the contact form and footer stay reachable.
const BATCH_SIZE = 12;
const AUTO_ROWS = 60;
const sentinel = document.createElement('div');
sentinel.className = 'text-center py-2';
const moreButton = document.createElement('button');
moreButton.type = 'button';
moreButton.className = 'btn lv-more';
moreButton.textContent = 'عرض المزيد';
moreButton.hidden = true;
sentinel.append(moreButton);
browse.append(sentinel);
let matched = records;
let activeCategory;
let limit = Math.max(BATCH_SIZE, Number(history.state?.libraryBrowseLimit) || 0);
let autoLimit = Math.ceil(limit / AUTO_ROWS) * AUTO_ROWS;

const observer = new IntersectionObserver(entries => {
    if (!entries.at(-1).isIntersecting) return;
    showNextBatch();
}, { rootMargin: '0px 0px 1000px' });

function showRows() {
    const visible = new Set(matched.slice(0, limit));
    for (const record of records) record.element.classList.toggle('d-none', !visible.has(record));
    // Observing again reports the new position, so short batches keep loading until the screen is full.
    observer.disconnect();
    const paused = limit >= autoLimit && limit < matched.length;
    moreButton.hidden = !paused;
    if (!paused && limit < matched.length) observer.observe(sentinel);
}

let holdingPlace = false;
function showNextBatch() {
    // Without this, the browser can hold the footer in place and push the new rows above the screen.
    document.documentElement.style.overflowAnchor = 'none';
    limit += BATCH_SIZE;
    showRows();
    requestAnimationFrame(() => requestAnimationFrame(() => {
        if (!holdingPlace) document.documentElement.style.overflowAnchor = '';
    }));
}

moreButton.addEventListener('click', () => {
    const next = matched[limit];
    autoLimit += AUTO_ROWS;
    showNextBatch();
    next.element.querySelector('a[href]')?.focus({ preventScroll: true });
});

const librarySearch = mountLibrarySearch({
    root: document.querySelector('[data-library-search]'),
    results: document.getElementById('library-search-results'),
    browse,
    featured: document.querySelector('[data-article-library-featured]'),
    records,
    shortcut: document.querySelector('[data-library-search-shortcut]'),
    fallback: window.LocalSearch,
    copticKeyboard: browse.hasAttribute('data-coptic-search') ? window.CopticKeyboard : undefined,
    renderBrowse: ({ category = '' }) => {
        if (category === activeCategory) return;
        if (activeCategory !== undefined) {
            limit = BATCH_SIZE;
            autoLimit = AUTO_ROWS;
        }
        activeCategory = category;
        matched = category ? records.filter(record => record.category === category) : records;
        showRows();
    },
});

// Coming back to the list returns to the card the visitor left, with the same rows open.
function restorePlace() {
    const { libraryBrowseRow: id, libraryBrowseTop: top } = history.state ?? {};
    const row = id && records.find(record => record.id === id)?.element;
    if (row?.offsetParent) window.scrollBy({ top: row.getBoundingClientRect().top - top, behavior: 'instant' });
}

window.addEventListener('pagehide', () => {
    const row = records.find(({ element }) => element.offsetParent && element.getBoundingClientRect().bottom > 0);
    const top = row?.element.getBoundingClientRect().top;
    const inList = row && top < window.innerHeight && browse.getBoundingClientRect().top < 0;
    history.replaceState({
        ...history.state,
        libraryBrowseLimit: limit,
        libraryBrowseOrder: records.map(record => record.id),
        libraryBrowseRow: inList ? row.id : null,
        libraryBrowseTop: inList ? top : null,
    }, '');
});

if (returning && history.state?.libraryBrowseRow) {
    // Lazy pictures and announcements change the height as they arrive. Hold the place until the visitor moves.
    // The browser's own scroll anchoring would correct the same change twice.
    holdingPlace = true;
    document.documentElement.style.overflowAnchor = 'none';
    const resize = new ResizeObserver(restorePlace);
    resize.observe(document.body);
    window.addEventListener('load', restorePlace, { once: true });
    const release = new AbortController();
    const stop = () => {
        release.abort();
        resize.disconnect();
        window.removeEventListener('load', restorePlace);
        holdingPlace = false;
        document.documentElement.style.overflowAnchor = '';
    };
    for (const type of ['wheel', 'touchstart', 'pointerdown', 'keydown']) {
        window.addEventListener(type, stop, { passive: true, signal: release.signal });
    }
    const timeout = setTimeout(stop, 5000);
    release.signal.addEventListener('abort', () => clearTimeout(timeout));
}

// Existing article cards call this when a category or speaker badge is selected.
window.searchTable = librarySearch.search;

for (const link of document.querySelectorAll('[data-article-search-shortcut]')) {
    link.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        const params = new URL(link.href).searchParams;
        const category = params.get('category');
        if (category && librarySearch.setFilter('category', category)) return;
        librarySearch.search(params.get('q') ?? category ?? '');
    });
}
