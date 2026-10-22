(() => {
    'use strict';
    const root = document.getElementById('el-lesson-search');
    if (!root) return;
    const input = root.querySelector('input[type="search"]');
    const results = document.getElementById('el-lesson-search-results');
    const status = document.getElementById('el-lesson-search-status');
    const retry = root.querySelector('[data-search-retry]');
    const pagination = root.querySelector('[data-search-pagination]');
    const previous = root.querySelector('[data-search-prev]');
    const next = root.querySelector('[data-search-next]');
    const digits = new Intl.NumberFormat('ar-EG');
    let controller, revision = 0, page = 1;

    function node(tag, text, className) {
        const element = document.createElement(tag);
        if (text) element.textContent = text;
        if (className) element.className = className;
        return element;
    }

    function invalidate() {
        if (controller) controller.abort();
        revision++;
        results.replaceChildren();
        pagination.hidden = true;
        retry.hidden = true;
        results.setAttribute('aria-busy', 'false');
    }

    function updateUrl(query) {
        const url = new URL(window.location.href);
        if (query) url.searchParams.set('q', query); else url.searchParams.delete('q');
        if (query && page > 1) url.searchParams.set('page', String(page)); else url.searchParams.delete('page');
        window.history.replaceState(null, '', url);
    }

    async function search(targetPage = 1, focus = false) {
        invalidate();
        page = targetPage;
        const query = input.value.trim();
        updateUrl(query);
        if (!query) {
            status.textContent = 'اكتب اسم الدرس أو كلمات من ملخصه.';
            return;
        }
        const current = revision;
        controller = new AbortController();
        results.setAttribute('aria-busy', 'true');
        status.textContent = 'بنبحث عن الدروس…';
        try {
            const params = new URLSearchParams({ q: query, page: String(page) });
            const response = await fetch('/api/index.php/elearning/lessons?' + params, {
                credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal,
            });
            if (!response.ok) throw new Error(String(response.status));
            const data = await response.json();
            if (current !== revision) return;
            data.items.forEach(item => {
                const li = node('li', '', 'border-bottom py-3');
                const heading = node('h3', '', 'h5 mb-1');
                const link = node('a', item.name, 'link-primary');
                link.href = item.href;
                heading.append(link);
                li.append(heading, node('p', [item.school_name, item.course_name].filter(Boolean).join(' · '), 'small mb-1'));
                if (item.summary) li.append(node('p', item.summary, 'mb-0'));
                results.append(li);
            });
            status.textContent = data.items.length
                ? `لقينا ${digits.format(data.total)} درس. دي الصفحة ${digits.format(data.page)}.`
                : (page > 1 ? 'مفيش دروس في الصفحة دي. ارجع للصفحة السابقة.' : 'مفيش دروس مطابقة. جرّب اسم تاني أو كلمات أقل.');
            pagination.hidden = !(page > 1 || data.has_more);
            previous.disabled = page <= 1;
            next.disabled = !data.has_more;
            root.querySelector('[data-search-page]').textContent = 'صفحة ' + digits.format(page);
            if (focus) {
                const first = results.querySelector('a');
                if (first) first.focus();
            }
        } catch (error) {
            if (current !== revision || error.name === 'AbortError') return;
            status.textContent = 'تعذّر البحث دلوقتي. حاول تاني.';
            retry.hidden = false;
        } finally {
            if (current === revision) results.setAttribute('aria-busy', 'false');
        }
    }

    // Match library search: react to typing and the native search-field clear
    // control immediately. Cancellation/revision checks protect rapid input.
    input.addEventListener('input', event => { if (!event.isComposing) search(); });
    input.addEventListener('compositionend', () => search());
    input.addEventListener('search', () => search());
    retry.addEventListener('click', () => search(page, true));
    previous.addEventListener('click', () => search(page - 1, true));
    next.addEventListener('click', () => search(page + 1, true));
    const initial = new URLSearchParams(window.location.search);
    input.value = (initial.get('q') || '').slice(0, 100);
    if (input.value.trim()) {
        const requestedPage = Number(initial.get('page') || 1);
        search(Number.isInteger(requestedPage) && requestedPage > 0 && requestedPage <= 100000 ? requestedPage : 1);
    }
})();
