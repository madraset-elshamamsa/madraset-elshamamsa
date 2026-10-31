(() => {
    'use strict';
    const root = document.getElementById('el-lesson-search');
    if (!root) return;
    const input = root.querySelector('input[type="search"]');
    const kind = document.getElementById('el-search-kind'), school = document.getElementById('el-search-school'), level = document.getElementById('el-search-level');
    const results = document.getElementById('el-lesson-search-results');
    const status = document.getElementById('el-lesson-search-status');
    const retry = root.querySelector('[data-search-retry]');
    const pagination = root.querySelector('[data-search-pagination]');
    const previous = root.querySelector('[data-search-prev]');
    const next = root.querySelector('[data-search-next]');
    const reset = root.querySelector('[data-search-reset]');
    const empty = document.getElementById('catalog-empty');
    const subjects = { taqs: ['طقس', 'fas fa-church'], al7an: ['ألحان', 'fas fa-music'], coptic: ['قبطي', 'fas fa-book-open'] };
    const digits = new Intl.NumberFormat('ar-EG');
    let controller, revision = 0, page = 1;
    const responseCache = new Map(), cardCache = new Map();
    let inputTimer, retryTimer, retryAfter = 0;

    function node(tag, text, className) {
        const element = document.createElement(tag);
        if (text) element.textContent = text;
        if (className) element.className = className;
        return element;
    }

    function safeUrl(value) {
        if (typeof value !== 'string' || !value.trim()) return null;
        try {
            const url = new URL(value, window.location.origin);
            const trusted = url.origin === window.location.origin || (url.protocol === 'https:' && ['madraset-elshamamsa.com', 'www.madraset-elshamamsa.com', 'assets.madraset-elshamamsa.com'].includes(url.hostname));
            return trusted && !url.username && !url.password && ['http:', 'https:'].includes(url.protocol) ? url.href : null;
        } catch { return null; }
    }

    function showEmpty(title, copy) {
        if (!empty) return;
        empty.hidden = false;
        document.getElementById('catalog-empty-title').textContent = title;
        document.getElementById('catalog-empty-copy').textContent = copy;
    }

    function renderItem(item, courses) {
        const href = safeUrl(item.href);
        if (!href) return;
        const subject = subjects[item.school_key] || [item.school_name || 'درس', 'fas fa-book-open'];
        const cacheKey = (courses ? 'course:' : 'lesson:') + item.id;
        if (cardCache.has(cacheKey)) { results.append(cardCache.get(cacheKey)); return; }
        const li = node('li', '', 'catalog-result');
        const link = node('a', '', 'catalog-card card h-100 overflow-hidden text-decoration-none' + (courses ? '' : ' catalog-lesson'));
        link.href = href;
        link.dataset.subject = subjects[item.school_key] ? item.school_key : '';
        const media = node('span', '', 'catalog-card__media');
        const symbol = node('i', '', subject[1]); symbol.setAttribute('aria-hidden', 'true'); media.append(symbol);
        const imageUrl = safeUrl(item.image_url);
        if (imageUrl) {
            const image = document.createElement('img');
            image.alt = ''; image.loading = 'lazy'; image.decoding = 'async';
            image.addEventListener('error', () => { image.hidden = true; }, { once: true });
            image.src = imageUrl; media.append(image);
        }
        const body = node('div', '', 'catalog-card__body d-flex flex-column gap-2 p-3');
        const badge = node('span', subject[0], 'catalog-card__badge rounded-pill px-2 py-1 small align-self-start');
        const heading = node('h3', item.name, 'h5 fw-bold mb-0');
        body.append(badge, heading);
        if (!courses && (item.stage_label || item.course_name)) body.append(node('p', item.stage_label || item.course_name, 'small home-muted mb-0'));
        if (item.summary && item.summary !== item.name) body.append(node('p', item.summary, 'catalog-card__summary small home-muted mb-0'));
        if (courses) {
            body.append(node('p', digits.format(item.published_count) + ' درس', 'small home-muted mb-0'));
            body.append(node('span', 'استكشف المنهج ←', 'catalog-card__action rounded-3 text-center p-2 mt-auto fw-bold small'));
        } else {
            const arrow = node('span', '←', 'catalog-lesson__arrow'); arrow.setAttribute('aria-hidden', 'true');
            body.append(arrow);
        }
        link.append(media, body); li.append(link);
        if (courses && window.ElearningEnrollment) {
            const action = node('button', 'انضم للمنهج', 'btn btn-primary w-100 mt-2');
            action.type = 'button'; action.dataset.enrollmentCourse = item.id; action.dataset.courseName = item.name;
            li.append(action);
        }
        cardCache.set(cacheKey, li); results.append(li);
    }

    function invalidate() {
        if (controller) controller.abort();
        revision++;
        if (empty) empty.hidden = true;
        pagination.hidden = true;
        retry.hidden = true;
        results.setAttribute('aria-busy', 'false');
    }

    function updateUrl(query) {
        const url = new URL(window.location.href);
        if (kind) { url.searchParams.set('search_type', kind.value); if (school.value) url.searchParams.set('school', school.value); else url.searchParams.delete('school'); if (level.value) url.searchParams.set('level', level.value); else url.searchParams.delete('level'); }
        if (query) url.searchParams.set('q', query); else url.searchParams.delete('q');
        if (page > 1) url.searchParams.set('page', String(page)); else url.searchParams.delete('page');
        window.history.replaceState(null, '', url);
    }

    async function search(targetPage = 1, focus = false) {
        clearTimeout(inputTimer);
        invalidate();
        page = targetPage;
        const query = input.value.trim();
        updateUrl(query);
        const courses = kind?.value === 'courses';
        results.dataset.layout = courses ? 'courses' : 'lessons';
        results.setAttribute('aria-label', courses ? 'المناهج المتاحة' : 'نتائج البحث عن الدروس');
        if (reset) reset.hidden = !query && !school?.value && !level?.value;
        if (Date.now() < retryAfter) {
            status.textContent = 'الخدمة مشغولة شوية. استنى لحظة وحاول تاني.';
            retry.hidden = false; retry.disabled = true;
            return;
        }
        const current = revision;
        controller = new AbortController();
        results.setAttribute('aria-busy', 'true');
        status.textContent = courses ? 'بنحمّل المناهج…' : 'بنبحث عن الدروس…';
        try {
            const params = new URLSearchParams({ q: query, page: String(page) });
            if (school?.value) params.set('school', school.value); if (level?.value) params.set('level', level.value);
            const cacheKey = (courses ? 'courses?' : 'lessons?') + params;
            let data = responseCache.get(cacheKey);
            if (!data) {
            const response = await fetch('/api/index.php/elearning/' + (courses ? 'courses' : 'lessons') + '?' + params, {
                credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal,
            });
            if (!response.ok) {
                const error = new Error(String(response.status)); error.status = response.status;
                if (response.status === 429) {
                    const header = response.headers.get('Retry-After');
                    const delay = header && /^\d+$/.test(header) ? Number(header) * 1000 : Date.parse(header || '') - Date.now();
                    retryAfter = Date.now() + (Number.isFinite(delay) && delay > 0 ? delay : 30000);
                }
                throw error;
            }
            data = await response.json();
            responseCache.set(cacheKey, data);
            }
            if (current !== revision) return;
            results.replaceChildren();
            data.items.forEach(item => renderItem(item, courses));
            window.ElearningEnrollment?.render();
            if (!data.items.length) showEmpty('مفيش نتائج للاختيارات دي', 'جرّب كلمة أبسط، أو اختار مرحلة أو مادة تانية.');
            status.textContent = data.items.length
                ? `لقينا ${digits.format(data.total)} ${courses ? 'منهج' : 'درس'}. دي الصفحة ${digits.format(data.page)}.`
                : (page > 1 ? 'مفيش دروس في الصفحة دي. ارجع للصفحة السابقة.' : 'مفيش نتائج مطابقة. جرّب كلمة أو اختيارات تانية.');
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
            const limited = error.status === 429;
            status.textContent = limited ? 'الخدمة مشغولة شوية. جرّب تاني بعد لحظة.' : 'تعذّر تحميل الدروس. حاول تاني.';
            if (!results.children.length) showEmpty(limited ? 'ناخد لحظة ونكمّل' : 'الدروس مش متاحة دلوقتي', 'تقدر تعيد المحاولة من الزر اللي فوق.');
            retry.hidden = false; retry.disabled = limited;
            clearTimeout(retryTimer);
            if (limited) retryTimer = setTimeout(() => { retry.disabled = false; }, Math.max(0, retryAfter - Date.now()));
        } finally {
            if (current === revision) results.setAttribute('aria-busy', 'false');
        }
    }

    // Abort stale results immediately; debounce typing to avoid request bursts.
    function scheduleSearch(immediate = false) {
        clearTimeout(inputTimer); invalidate();
        inputTimer = setTimeout(() => search(), immediate ? 0 : 300);
    }
    input.addEventListener('input', event => { if (!event.isComposing) scheduleSearch(!input.value.trim()); });
    input.addEventListener('compositionend', () => scheduleSearch());
    input.addEventListener('search', () => scheduleSearch(true));
    retry.addEventListener('click', () => search(page, true));
    previous.addEventListener('click', () => search(page - 1, true));
    next.addEventListener('click', () => search(page + 1, true));
    function syncChoices() {
        root.querySelectorAll('[name="catalog-kind"]').forEach(el => { el.checked = el.value === kind.value; });
        root.querySelectorAll('[name="catalog-school"]').forEach(el => { el.checked = el.value === school.value; });
    }
    root.querySelectorAll('[name="catalog-kind"], [name="catalog-school"]').forEach(el => el.addEventListener('change', () => {
        if (!el.checked) return;
        (el.name === 'catalog-kind' ? kind : school).value = el.value;
        search();
    }));
    if (reset) reset.addEventListener('click', () => { input.value = ''; school.value = ''; level.value = ''; syncChoices(); search(); input.focus(); });
    const initial = new URLSearchParams(window.location.search);
    input.value = (initial.get('q') || '').slice(0, 100);
    if (kind) { kind.value = initial.get('search_type') === 'courses' ? 'courses' : 'lessons'; school.value = subjects[initial.get('school')] ? initial.get('school') : ''; level.value = initial.get('level') || ''; if (!level.value) level.value = ''; [kind, school, level].forEach(el => el.addEventListener('change', () => search())); syncChoices(); }
    const requestedPage = Number(initial.get('page') || 1);
    search(Number.isInteger(requestedPage) && requestedPage > 0 && requestedPage <= 100000 ? requestedPage : 1);
})();
