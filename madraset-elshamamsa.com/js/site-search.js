// Suggestions for the search icon in the top bar. Titles are loaded once, when the box is first opened.
const LIMIT = 7;
const BADGES = {
    'مكتبة الألحان': 'bg-la7n-dark',
    'تأملات في الألحان': 'bg-la7n-dark',
    'طقس': 'bg-taqs-dark',
    'قبطي': 'bg-coptic-dark',
    'تاريخ كنيسة': 'bg-tari5',
    'ملخص الكتاب المقدس': 'bg-primary',
    'تأملات على الآيات': 'bg-verse-dark',
    'كارتون الكتاب المقدس': 'bg-cartoon-dark',
    'وعظات': 'bg-wa3za',
    'كتب و مقالات': 'bg-ketab-dark',
    'معلومات عامة': 'bg-ma3loma-dark',
    'السنكسار': 'bg-tari5',
    'أقوال آباء': 'bg-tari5',
    'eLearning': 'bg-general-complementary',
};

const opener = document.querySelector('[data-site-search-open]');
const panel = document.getElementById('site-search');
const field = panel?.querySelector('input');
const list = document.getElementById('site-search-list');
const all = document.getElementById('site-search-all');
let loading;
let pages = [];
let active = -1;

function loadMatcher() {
    if (window.LocalSearch) return Promise.resolve();
    return new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = '/js/search-engine.js?v=2';
        script.onload = resolve;
        script.onerror = reject;
        document.head.append(script);
    });
}

// Titles use 0-9 while many Arabic keyboards type ٠-٩.
// The site writes العدرا while many people type العذراء, so match it from the first letters.
function prepare(input) {
    const { text } = window.LocalSearch.prepare(input
        .replace(/[٠-٩]/gu, digit => digit.charCodeAt(0) - 0x660)
        .replace(/[۰-۹]/gu, digit => digit.charCodeAt(0) - 0x6f0));
    return window.LocalSearch.prepare(text.replace(/ع[ذد]ر(اء?)?(?= |$)/gu, (word, ending) => ending ? 'عدرا' : 'عدر'));
}

const withoutArticle = text => text.replace(/^ال(?=\S{2})/u, '');

async function load() {
    const [response] = await Promise.all([fetch('/api/endpoints/search-titles.php'), loadMatcher()]);
    if (!response.ok) throw new Error(`search-titles ${response.status}`);
    pages = (await response.json()).map(([title, url, library, detail, keywords]) => {
        const prepared = prepare(title);
        return {
            title, url, library, detail, prepared,
            titleWords: wordStarts(prepared),
            otherWords: wordStarts(prepare(`${detail} ${keywords}`)),
        };
    });
}

// Words with and without a leading ال, so either way of typing them matches.
function wordStarts({ text, words }) {
    return [...new Set([...text.split(' '), ...words])];
}

function rank(page, query, tokens) {
    const title = withoutArticle(page.prepared.text);
    const typed = withoutArticle(query.text);
    if (title === typed) return 0;
    if (title.startsWith(typed)) return 1;
    const startsIn = words => token => words.some(word => word.startsWith(token) || word.startsWith(withoutArticle(token)));
    if (tokens.every(startsIn(page.titleWords))) return 2;
    // Matches inside a word, in the unseen keywords or with a typo are noise until a real word is typed.
    if (query.text.length < 4) return null;
    if (tokens.every(token => startsIn(page.titleWords)(token) || startsIn(page.otherWords)(token))) return 3;
    const typo = window.LocalSearch.scorePrepared(page.prepared, query);
    return typo === null ? null : 4 + typo;
}

function suggest(text) {
    if (!pages.length) return [];
    const query = prepare(text);
    if (!query.text) return [];
    const tokens = query.text.split(' ');
    return pages
        .map((page, position) => ({ page, position, score: rank(page, query, tokens) }))
        .filter(({ score }) => score !== null)
        .sort((a, b) => a.score - b.score || a.position - b.position)
        .slice(0, LIMIT)
        .map(({ page }) => page);
}

function option(href, ...children) {
    const link = document.createElement('a');
    link.className = 'list-group-item list-group-item-action d-flex align-items-center justify-content-between gap-2 px-2 py-2';
    link.href = href;
    link.id = `site-search-option-${list.childElementCount}`;
    link.setAttribute('role', 'option');
    link.setAttribute('aria-selected', 'false');
    link.tabIndex = -1;
    link.append(...children);
    list.append(link);
}

function element(tag, className, text) {
    const node = document.createElement(tag);
    node.className = className;
    node.textContent = text;
    return node;
}

function render() {
    const text = field.value.trim();
    list.replaceChildren();
    select(-1);
    for (const page of text ? suggest(text) : []) {
        const name = element('span', 'text-break', page.title);
        if (page.detail) name.append(element('small', 'd-block text-muted', page.detail));
        option(page.url, name, element('span', `badge flex-shrink-0 ${BADGES[page.library] ?? 'bg-secondary'}`, page.library));
    }
    all.href = text ? `/search.php?q=${encodeURIComponent(text)}` : '/search.php';
    all.querySelector('span').textContent = text ? `كل نتايج "${text}"` : 'افتح صفحة البحث';
    const found = list.childElementCount > 0;
    list.hidden = !found;
    field.setAttribute('aria-expanded', String(found));
    fit();
}

// The phone keyboard covers the page without resizing it, so shrink the list to keep the button above it.
function fit() {
    const view = window.visualViewport;
    if (!view || panel.hidden || list.hidden) return;
    list.style.maxBlockSize = '';
    const overflow = panel.getBoundingClientRect().bottom + 8 - (view.offsetTop + view.height);
    if (overflow > 0) list.style.maxBlockSize = `${Math.max(88, list.offsetHeight - overflow)}px`;
}

function select(index) {
    list.children[active]?.setAttribute('aria-selected', 'false');
    active = index;
    const current = list.children[active];
    current?.setAttribute('aria-selected', 'true');
    current?.scrollIntoView({ block: 'nearest' });
    if (current) field.setAttribute('aria-activedescendant', current.id);
    else field.removeAttribute('aria-activedescendant');
}

function open() {
    panel.hidden = false;
    field.focus();
    fit();
    loading ??= load().then(render).catch(error => {
        loading = undefined; // The form and the button still work; retry on the next open.
        console.error(error);
    });
}

function close() {
    panel.hidden = true;
}

if (opener && panel) {
    opener.setAttribute('role', 'button');
    opener.setAttribute('aria-controls', 'site-search');
    opener.setAttribute('aria-label', 'بحث');
    opener.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.button) return;
        event.preventDefault();
        if (panel.hidden) open();
        else close();
    });
    field.addEventListener('input', render);
    window.visualViewport?.addEventListener('resize', fit);
    field.addEventListener('keydown', event => {
        const count = list.childElementCount;
        if (event.isComposing) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            close();
            opener.focus();
        } else if (count && (event.key === 'ArrowDown' || event.key === 'ArrowUp')) {
            event.preventDefault();
            const step = event.key === 'ArrowDown' ? 1 : -1;
            select(active < 0 && step < 0 ? count - 1 : (active + step + count) % count);
        } else if (event.key === 'Enter' && active >= 0) {
            event.preventDefault();
            list.children[active].click();
        }
    });
    document.addEventListener('pointerdown', event => {
        if (!panel.hidden && !panel.contains(event.target) && !opener.contains(event.target)) close();
    });
}
