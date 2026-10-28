(() => {
    'use strict';
    const root = document.documentElement;
    const themeButton = document.querySelector('[data-theme-toggle]');
    const applyTheme = theme => {
        root.dataset.mdbTheme = theme;
        root.dataset.bsTheme = theme;
        if (themeButton) {
            themeButton.setAttribute('aria-pressed', String(theme === 'dark'));
            themeButton.textContent = theme === 'dark' ? 'الوضع الفاتح' : 'الوضع الداكن';
        }
    };
    let theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    try { const saved = sessionStorage.getItem('el-pattern-preview-theme'); if (['light', 'dark'].includes(saved)) theme = saved; } catch { /* Theme remains usable without storage. */ }
    applyTheme(theme);
    themeButton?.addEventListener('click', () => {
        const next = root.dataset.mdbTheme === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        try { sessionStorage.setItem('el-pattern-preview-theme', next); } catch { /* Optional preview preference. */ }
    });

    const form = document.querySelector('[data-pattern-filters]');
    if (!form) return;
    const cards = [...document.querySelectorAll('[data-pattern-card]')];
    const result = document.querySelector('[data-result-count]');
    const empty = document.querySelector('[data-empty-state]');
    const fields = ['q', 'objective', 'kind', 'subjects', 'audiences'];
    let timer;
    const values = () => Object.fromEntries(fields.map(key => [key, form.elements.namedItem(key).value.trim()]));
    const filter = (updateUrl = true) => {
        const selected = values();
        const query = selected.q.toLocaleLowerCase();
        let visible = 0;
        for (const card of cards) {
            const matches = (!query || card.dataset.search.toLocaleLowerCase().includes(query))
                && ['objective', 'kind', 'subjects', 'audiences'].every(key => !selected[key] || card.dataset[key].split(' ').includes(selected[key]));
            card.hidden = !matches;
            if (matches) visible++;
        }
        result.textContent = `${visible} من ${cards.length} فكرة`;
        empty.hidden = visible !== 0;
        if (updateUrl) {
            const url = new URL(window.location.href);
            for (const key of fields) {
                if (selected[key]) url.searchParams.set(key, selected[key]);
                else url.searchParams.delete(key);
            }
            try { history.replaceState(null, '', url); } catch { /* Filtering does not depend on history availability. */ }
        }
    };
    form.addEventListener('submit', event => { event.preventDefault(); clearTimeout(timer); filter(); });
    form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(filter, 120); });
    form.addEventListener('change', () => { clearTimeout(timer); filter(); });
    document.querySelector('[data-reset-filters]').addEventListener('click', event => {
        event.preventDefault();
        clearTimeout(timer);
        for (const key of fields) form.elements.namedItem(key).value = '';
        filter();
        form.elements.namedItem('q').focus();
    });
    window.addEventListener('pageshow', () => filter(false));
    window.addEventListener('popstate', () => {
        const params = new URL(window.location.href).searchParams;
        for (const key of fields) form.elements.namedItem(key).value = params.get(key) || '';
        filter(false);
    });
    filter(false);
})();
