(() => {
    const lesson = document.querySelector('[data-pwa-lesson]');
    if (!lesson) return;
    const entries = [...lesson.querySelectorAll('[data-pwa-lesson-entry]')];
    const controls = document.createElement('div');
    controls.className = 'mb-4';
    controls.innerHTML = `<label for="pwa-lesson-search" class="form-label">ابحث في الدرس</label>
        <input id="pwa-lesson-search" type="search" class="form-control">
        <p class="small mt-2" role="status" data-pwa-lesson-status></p>`;
    const heading = lesson.querySelector(':scope > h1');
    if (heading) heading.after(controls);
    else lesson.prepend(controls);
    const search = controls.querySelector('input');
    const status = controls.querySelector('[role="status"]');
    const normalize = value => value.normalize('NFKD').replace(/[\u064b-\u065f\u0670]/g, '').toLocaleLowerCase('ar');
    function filter() {
        const query = normalize(search.value.trim());
        for (const entry of entries) {
            entry.hidden = !normalize(entry.textContent).includes(query);
            if (query && entry.tagName === 'DETAILS') entry.open = !entry.hidden;
            if (query && !entry.hidden) {
                for (let parent = entry.parentElement.closest('details'); parent; parent = parent.parentElement.closest('details')) {
                    parent.open = true;
                }
            }
        }
        status.textContent = query ? `${entries.filter(entry => !entry.hidden).length} نتيجة` : '';
    }
    search.addEventListener('input', filter);

    const map = lesson.querySelector('#pwa-apostles-map');
    if (map && typeof jsVectorMap === 'function') {
        // The versioned map library and geometry are required cache assets.
        // The full table also supports reading with a keyboard or screen reader.
        new jsVectorMap({
            selector: '#pwa-apostles-map',
            map: 'world',
            regionsSelectable: true,
            regionsSelectableOne: true,
            focusOn: { regions: ['MA', 'IN', 'ET', 'GB'] },
            visualizeData: {
                scale: ['#5C6BC0', '#5C6BC0'],
                // Match the original map's nonzero numeric range. Equal values
                // make this library's color normalization divide by zero.
                values: Object.fromEntries(entries.map(entry => {
                    const code = entry.id.replace('pwa-country-', '');
                    return [code, code === 'FR' ? 20 : 200];
                }))
            },
            onRegionClick(event, code) {
                const row = document.getElementById(`pwa-country-${code}`);
                if (!row) return;
                search.value = '';
                filter();
                row.scrollIntoView({ block: 'center' });
                row.tabIndex = -1;
                row.focus({ preventScroll: true });
            }
        });
    }
})();
