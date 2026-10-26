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
    let completeCourses = null;
    const normalize = value => String(value || '').replace(/[ؐ-ًؚ-ٰٟۖ-ۭـ]/g, '').replace(/[أإآٱ]/g, 'ا').replace(/[ىی]/g, 'ي').replace(/ک/g, 'ك').replace(/\s+/g, ' ').trim().toLowerCase();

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
        if (query && page > 1) url.searchParams.set('page', String(page)); else url.searchParams.delete('page');
        window.history.replaceState(null, '', url);
    }

    async function search(targetPage = 1, focus = false) {
        invalidate();
        page = targetPage;
        const query = input.value.trim();
        updateUrl(query);
        const courses = kind?.value === 'courses';
        results.dataset.layout = courses ? 'courses' : 'lessons';
        results.setAttribute('aria-label', courses ? 'المناهج المتاحة' : 'نتائج البحث عن الدروس');
        if (reset) reset.hidden = !query && !school?.value && !level?.value;
        if (!query && !courses) {
            results.replaceChildren();
            status.textContent = 'اكتب اسم الدرس أو كلمات من ملخصه.';
            showEmpty('إيه اللي حابب تتعلّمه؟', 'اكتب اسم درس، زي البخور أو الحروف، وهنساعدك تلاقيه.');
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
            if (courses && completeCourses) {
                const tokens = normalize(query).split(' ').filter(Boolean);
                const items = completeCourses.filter(item => (!school.value || item.school_key === school.value) && (!level.value || item.stage_key === level.value) && tokens.every(token => normalize(item.name + ' ' + item.summary + ' ' + item.school_name).includes(token)));
                data = { items: items.slice((page - 1) * 20, page * 20), total: items.length, page, has_more: page * 20 < items.length };
            }
            if (!data) {
            const response = await fetch('/api/index.php/elearning/' + (courses ? 'courses' : 'lessons') + '?' + params, {
                credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal,
            });
            if (!response.ok) throw new Error(String(response.status));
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
            results.replaceChildren();
            status.textContent = 'تعذّر البحث دلوقتي. حاول تاني.';
            showEmpty('البحث مش متاح دلوقتي', 'جرّب مرة تانية من الزر اللي فوق.');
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
    if (window.ElearningEnrollment) window.ElearningEnrollment.catalog().then(items => {
        completeCourses = items;
        if (kind?.value === 'courses') search(page);
    }).catch(() => { /* Individual public search responses remain available. */ });
    const initial = new URLSearchParams(window.location.search);
    input.value = (initial.get('q') || '').slice(0, 100);
    if (kind) { kind.value = initial.get('search_type') === 'courses' || !initial.get('q') ? 'courses' : 'lessons'; if (initial.get('search_type') === 'lessons') kind.value = 'lessons'; school.value = subjects[initial.get('school')] ? initial.get('school') : ''; level.value = initial.get('level') || ''; if (!level.value) level.value = ''; [kind, school, level].forEach(el => el.addEventListener('change', () => search())); syncChoices(); }
    if (input.value.trim() || kind?.value === 'courses') {
        const requestedPage = Number(initial.get('page') || 1);
        search(Number.isInteger(requestedPage) && requestedPage > 0 && requestedPage <= 100000 ? requestedPage : 1);
    } else search();
})();
