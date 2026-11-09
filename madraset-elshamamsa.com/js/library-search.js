function normalize(text = '') {
    return text.normalize('NFKC').toLowerCase()
        .replace(/\p{M}+(?=[\u2c80-\u2cff\u03e2-\u03ef])/gu, '')
        .replace(/([\u2c80-\u2cff\u03e2-\u03ef])\p{M}+/gu, '$1')
        .replace(/[\u0610-\u061a\u064b-\u065f\u0670\u06d6-\u06edـ]/gu, '')
        .replace(/[أإآٱ]/gu, 'ا')
        .replace(/ى/gu, 'ي')
        .replace(/[^\p{L}\p{N}\p{M}]+/gu, ' ')
        .trim();
}

function convertLegacyQuery(query, translateCopticKey) {
    if (!translateCopticKey) return '';
    const keys = query.normalize('NFKC');
    if (/[^\x00-\x7f\u0300]/u.test(keys)) return '';
    const converted = Array.from(keys, key => translateCopticKey(key) ?? key).join('');
    return /[\u2c80-\u2cff\u03e2-\u03ef]/u.test(converted) ? normalize(converted) : '';
}

export function indexRecord(record, fallback) {
    const aliases = (record.aliases ?? []).map(normalize).filter(Boolean);
    const body = (record.body ?? []).filter(Boolean).map(text => ({
        text,
        normalized: normalize(text),
    }));
    const keywords = [record.keywords, record.metadata].filter(Boolean).join(' ');
    return {
        ...record,
        names: [normalize(record.title), ...aliases].filter(Boolean),
        keywords: normalize(keywords),
        body,
        fallback: fallback?.prepare([record.title, ...(record.aliases ?? []), keywords, ...body.map(line => line.text)].join(' ')),
    };
}

export function rankRecords(records, query, filters = {}, fallback, translateCopticKey) {
    const normalized = normalize(query);
    const converted = convertLegacyQuery(query, translateCopticKey);
    const tokens = normalized ? normalized.split(' ') : [];
    const fallbackQuery = normalized ? fallback?.prepare(query) : null;
    const matches = [];
    const activeFilters = Object.entries(filters).filter(([, value]) => value);
    const containsTokens = text => {
        const words = text.split(' ');
        return tokens.every(token => words.includes(token));
    };

    for (const record of records) {
        if (activeFilters.some(([key, value]) => record[key] !== value)) continue;
        if (!query.trim()) {
            matches.push({ record });
            continue;
        }
        if (!normalized && !converted) continue;

        if (normalized && record.names.includes(normalized)) matches.push({ record, score: 5 });
        else if (normalized && record.names.some(name => name.startsWith(normalized) || containsTokens(name))) {
            matches.push({ record, score: 4 });
        } else if (normalized && (record.keywords.includes(normalized) || containsTokens(record.keywords))) {
            matches.push({ record, score: 3 });
        } else {
            const line = normalized && (record.body.find(line => line.normalized.includes(normalized))
                ?? record.body.find(line => containsTokens(line.normalized)));
            const convertedLine = !line && converted && record.body.find(line => line.normalized.includes(converted));
            if (line) {
                matches.push({ record, score: 2, excerpt: textExcerpt(line.text, normalized) });
            } else if (convertedLine) {
                matches.push({ record, score: 1.5, excerpt: textExcerpt(convertedLine.text, converted) });
            } else if (converted && (record.names.some(name => name.includes(converted)) || record.keywords.includes(converted))) {
                matches.push({ record, score: 1.5 });
            } else if (fallbackQuery?.text) {
                const fallbackScore = fallback.scorePrepared(record.fallback, fallbackQuery);
                if (fallbackScore !== null) matches.push({ record, score: 1, fallbackScore });
            }
        }
    }

    if (normalized || converted) {
        matches.sort((a, b) => b.score - a.score
            || (a.fallbackScore ?? 0) - (b.fallbackScore ?? 0)
            || a.record.title.localeCompare(b.record.title, 'ar')
            || a.record.id.localeCompare(b.record.id, 'en', { numeric: true }));
    }
    return matches;
}

function textExcerpt(text, query = '') {
    const words = text.trim().split(/\s+/u);
    const firstToken = query.split(' ')[0];
    const match = firstToken ? words.findIndex(word => normalize(word).includes(firstToken)) : -1;
    const start = Math.max(0, match - 4);
    const end = start + 16;
    return (start ? '… ' : '') + words.slice(start, end).join(' ') + (words.length > end ? ' …' : '');
}

function resultRow({ record, excerpt }) {
    const row = document.createElement('li');
    row.className = 'list-group-item p-0';
    const link = document.createElement('a');
    link.className = 'd-block px-3 py-2 text-break';
    link.href = record.url;
    const title = document.createElement('span');
    title.className = 'd-block fw-bold';
    title.dir = 'auto';
    title.textContent = record.title;
    link.append(title);
    if (record.metadata) {
        const metadata = document.createElement('span');
        metadata.className = 'd-block small text-body-secondary';
        metadata.dir = 'auto';
        metadata.textContent = record.metadata;
        link.append(metadata);
    }
    const previewText = excerpt ?? (record.preview ? textExcerpt(record.preview) : '');
    if (previewText) {
        const preview = document.createElement('span');
        preview.className = 'd-block small text-body-secondary';
        preview.dir = 'auto';
        preview.textContent = previewText;
        link.append(preview);
    }
    row.append(link);
    return row;
}

function mountSearchKeyboard(root, field, copticKeyboard) {
    const toggle = root.querySelector('[data-search-keyboard-toggle]');
    const host = root.querySelector('[data-search-keyboard]');
    if (!toggle || !host || !copticKeyboard?.mount) return;

    const genkem = '̀';
    let keyboard;
    let pendingMark = false;

    function setPendingMark(pending) {
        pendingMark = pending;
        keyboard?.setPending(pending);
    }

    function replaceText(text, start = field.selectionStart, end = field.selectionEnd) {
        setPendingMark(false);
        field.setRangeText(text, start, end, 'end');
        field.dispatchEvent(new Event('input', { bubbles: true }));
    }

    function insertCharacter(character) {
        const text = pendingMark ? character.replace(/[\u2c80-\u2cff\u03e2-\u03ef]/u, '$&' + genkem) : character;
        replaceText(text);
    }

    function toggleMark() {
        const end = field.selectionEnd;
        const previous = field.value.slice(0, end).match(/[\u2c80-\u2cff\u03e2-\u03ef]\p{M}*$/u)?.[0];
        if (previous) {
            const marked = previous.includes(genkem) ? previous.replace(genkem, '') : previous + genkem;
            replaceText(marked, end - previous.length, end);
        } else {
            setPendingMark(!pendingMark);
        }
    }

    const copticInputAttributes = { autocapitalize: 'off', autocorrect: 'off', spellcheck: 'false' };

    function close() {
        setPendingMark(false);
        host.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        for (const attribute of Object.keys(copticInputAttributes)) field.removeAttribute(attribute);
        toggle.focus({ preventScroll: true });
    }

    toggle.classList.remove('d-none');
    toggle.addEventListener('click', () => {
        if (!host.hidden) {
            close();
            return;
        }
        if (!keyboard) {
            keyboard = copticKeyboard.mount(host, {
                onCharacter: insertCharacter,
                onMark: toggleMark,
                onDelete: () => {
                    if (pendingMark) {
                        setPendingMark(false);
                        return;
                    }
                    const { selectionStart, selectionEnd, value } = field;
                    const previous = value.slice(0, selectionStart).match(/\P{M}\p{M}*$|\p{M}+$/u)?.[0];
                    const start = selectionStart === selectionEnd && previous
                        ? selectionStart - previous.length
                        : selectionStart;
                    if (start < selectionEnd) replaceText('', start, selectionEnd);
                },
                onClose: close,
            });
            const space = document.createElement('button');
            space.type = 'button';
            space.className = 'btn btn-secondary flex-grow-1';
            space.textContent = 'مسافة';
            space.addEventListener('click', () => replaceText(' '));
            host.querySelector('.el-writing__keyboard-tools').append(space);
        }
        host.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        for (const [attribute, value] of Object.entries(copticInputAttributes)) field.setAttribute(attribute, value);
        field.focus({ preventScroll: true });
        field.scrollIntoView({ block: 'nearest' });
    });
    host.addEventListener('pointerdown', event => {
        if (document.activeElement === field && event.target.closest('button')) event.preventDefault();
    });
    field.addEventListener('beforeinput', event => {
        if (host.hidden || !event.cancelable || event.isComposing || event.inputType !== 'insertText' || !event.data) return;
        const converted = Array.from(event.data, key => copticKeyboard.translate(key) ?? key).join('');
        if (converted === event.data) return;
        event.preventDefault();
        if (converted === genkem) toggleMark();
        else insertCharacter(converted);
    });
    root.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !host.hidden) {
            event.preventDefault();
            close();
        }
    });
    field.addEventListener('input', () => setPendingMark(false));
}

export function mountLibrarySearch({ root, results, browse, featured, records, shortcut, fallback, renderBrowse, copticKeyboard }) {
    const field = root.querySelector('textarea');
    const status = root.querySelector('[data-search-status]');
    const clear = root.querySelector('[data-search-clear]');
    const filterPanel = root.querySelector('details');
    const filterCount = root.querySelector('[data-search-filter-count]');
    const selects = Array.from(root.querySelectorAll('[data-search-filter]'));
    const indexed = records.map(record => indexRecord(record, fallback));

    function render() {
        const query = field.value.trim();
        const filters = Object.fromEntries(selects.map(select => [select.dataset.searchFilter, select.value]));
        const activeFilters = Object.values(filters).filter(Boolean).length;
        const matches = rankRecords(indexed, query, filters, fallback, copticKeyboard?.translate);
        const searching = query !== '';

        clear.classList.toggle('d-none', !searching);
        if (filterCount) {
            filterCount.textContent = activeFilters.toLocaleString('ar');
            filterCount.classList.toggle('d-none', !activeFilters);
        }
        browse.classList.toggle('d-none', searching);
        featured?.classList.toggle('d-none', searching || activeFilters > 0);
        if (!searching) {
            if (renderBrowse) {
                renderBrowse(filters);
            } else {
                const matched = new Set(matches.map(({ record }) => record.id));
                for (const record of indexed) record.element.classList.toggle('d-none', !matched.has(record.id));
            }
        }
        results.replaceChildren(...(searching ? matches.map(resultRow) : []));
        results.classList.toggle('d-none', !searching || !matches.length);
        const message = matches.length
            ? `عدد النتائج: ${matches.length.toLocaleString('ar')}`
            : 'مافيش نتائج. جرّب كلمات تانية أو غيّر التصفية.';
        if (status.textContent !== message) status.textContent = message;
    }

    function syncUrl() {
        const url = new URL(location.href);
        if (field.value.trim()) url.searchParams.set('q', field.value);
        else url.searchParams.delete('q');
        for (const select of selects) {
            const key = select.dataset.searchFilter;
            if (select.value) url.searchParams.set(key, select.value);
            else url.searchParams.delete(key);
        }
        if (url.href !== location.href) history.replaceState({ ...history.state, librarySearchScroll: null }, '', url);
    }

    let pendingUrl;
    function update() {
        clearTimeout(pendingUrl);
        syncUrl();
        render();
    }

    function restore() {
        const params = new URLSearchParams(location.search);
        field.value = params.get('q') ?? '';
        for (const select of selects) {
            const value = params.get(select.dataset.searchFilter);
            select.value = Array.from(select.options).some(option => option.value === value) ? value : '';
        }
        render();
    }

    function focusSearch() {
        field.focus({ preventScroll: true });
        root.scrollIntoView({ block: 'center' });
    }

    // Batch live input so ranking and URL state update at most once per frame.
    let pendingInput;
    field.addEventListener('input', event => {
        if (event.isComposing) return;
        cancelAnimationFrame(pendingInput);
        pendingInput = requestAnimationFrame(render);
        clearTimeout(pendingUrl);
        pendingUrl = setTimeout(syncUrl, 350);
    });
    mountSearchKeyboard(root, field, copticKeyboard);
    for (const select of selects) select.addEventListener('change', update);
    clear.addEventListener('click', () => {
        field.value = '';
        update();
        focusSearch();
    });
    shortcut?.addEventListener('click', event => {
        event.preventDefault();
        focusSearch();
    });
    results.addEventListener('click', event => {
        if (event.target.closest('a')) {
            clearTimeout(pendingUrl);
            syncUrl();
            history.replaceState({
                ...history.state,
                librarySearchScroll: window.scrollY,
                librarySearchFiltersOpen: filterPanel?.open,
            }, '');
        }
    });
    window.addEventListener('pagehide', () => {
        clearTimeout(pendingUrl);
        syncUrl();
    });
    window.addEventListener('popstate', () => {
        clearTimeout(pendingUrl);
        cancelAnimationFrame(pendingInput);
        restore();
    });
    restore();
    if (performance.getEntriesByType('navigation')[0]?.type === 'back_forward') {
        const scroll = history.state?.librarySearchScroll;
        if (filterPanel) filterPanel.open = Boolean(history.state?.librarySearchFiltersOpen);
        if (Number.isFinite(scroll)) requestAnimationFrame(() => window.scrollTo({ top: scroll, behavior: 'instant' }));
    } else if (field.value.trim() || selects.some(select => select.value) || location.hash === '#library-search-query') {
        root.scrollIntoView({ block: 'center' });
    }

    function search(query) {
        field.value = query;
        update();
        root.scrollIntoView({ block: 'center' });
    }

    return {
        search,
        setFilter(name, value) {
            const select = selects.find(select => select.dataset.searchFilter === name);
            if (!select || !Array.from(select.options).some(option => option.value === value)) return false;
            select.value = value;
            search('');
            return true;
        },
    };
}
