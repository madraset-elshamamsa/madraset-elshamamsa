/* Source for js/search-engine.js. Run npm run build:search after editing. */
(function (root) {
    'use strict';
    const rules = null /* LOCAL_SEARCH_RULES */;
    const marks = new RegExp(rules.marks, 'gu');
    function normalize(value) {
        return String(value ?? '').toLowerCase().replace(marks, '')
            .replace(/./gu, c => rules.replacements[c] ?? c)
            .replace(/[^\p{L}\p{N}]+/gu, ' ').trim();
    }
    function words(value) { const text = normalize(value); return text ? text.split(' ') : []; }
    function stem(word) { return word.startsWith('ال') && Array.from(word).length > 4 ? word.slice(2) : word; }
    // Optimal string alignment distance, counting Unicode characters, not UTF-8 bytes.
    function distance(left, right, limit) {
        const a = Array.from(left), b = Array.from(right);
        if (Math.abs(a.length - b.length) > limit) return limit + 1;
        let before = [], previous = Array.from({length: b.length + 1}, (_, i) => i);
        for (let i = 1; i <= a.length; i++) {
            const row = [i];
            for (let j = 1; j <= b.length; j++) {
                row[j] = Math.min(row[j - 1] + 1, previous[j] + 1, previous[j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
                if (i > 1 && j > 1 && a[i - 1] === b[j - 2] && a[i - 2] === b[j - 1]) row[j] = Math.min(row[j], before[j - 2] + 1);
            }
            before = previous; previous = row;
        }
        return previous[b.length];
    }
    function prepare(text) {
        const normalized = normalize(text);
        return {text: normalized, words: [...new Set(words(normalized).map(stem))]};
    }
    function scorePrepared(document, query, fuzzy = true) {
        if (!query.text) return 0;
        if (document.text === query.text) return 0;
        if (document.text.includes(query.text)) return 1;
        let edits = 0;
        for (const token of query.words) {
            if (document.text.includes(token)) continue;
            const size = Array.from(token).length;
            if (!fuzzy || size < rules.minimumFuzzyLength || size > rules.maximumFuzzyLength) return null;
            const limit = size >= rules.twoEditLength ? 2 : 1;
            let best = limit + 1;
            for (const word of document.words) {
                if (Math.abs(Array.from(word).length - size) <= limit) best = Math.min(best, distance(token, word, limit));
                if (best === 0) break;
            }
            if (best > limit) return null;
            edits += best;
        }
        return edits ? 4 + edits : 2;
    }
    function score(text, query, fuzzy = true) { return scorePrepared(prepare(text), prepare(query), fuzzy); }
    function matches(text, query, fuzzy = true) { return score(text, query, fuzzy) !== null; }

    // Explicit per-table adapter: no global search override, no change to curated ordering.
    const tables = new WeakMap();
    function searchTable(api, query) {
        const node = api.table().node();
        let state = tables.get(node);
        if (!state) {
            state = {query: prepare(''), rows: new Map()};
            const predicate = (settings, data, index) => {
                if (settings.nTable !== node) return true;
                let document = state.rows.get(index);
                if (!document) {
                    const cell = root.document.createElement('template');
                    cell.innerHTML = data.join(' ');
                    document = prepare(cell.content.textContent); state.rows.set(index, document);
                }
                return scorePrepared(document, state.query) !== null;
            };
            root.jQuery.fn.dataTable.ext.search.push(predicate);
            root.jQuery(node).one('destroy.dt.localSearch', () => {
                const filters = root.jQuery.fn.dataTable.ext.search;
                const index = filters.indexOf(predicate);
                if (index >= 0) filters.splice(index, 1);
                tables.delete(node);
            });
            tables.set(node, state);
        }
        state.query = prepare(query);
        const input = root.jQuery(api.table().container()).find('.dataTables_filter input');
        const display = input.is(':focus') ? input.val() : String(query ?? '');
        api.search('').draw();
        input.val(display);
        return api;
    }
    function bindTable(api) {
        const input = root.jQuery(api.table().container()).find('.dataTables_filter input');
        input.off('.DT').off('.localSearch').on('input.localSearch search.localSearch', function () {
            searchTable(api, this.value);
        });
    }
    root.LocalSearch = Object.freeze({normalize, prepare, scorePrepared, score, matches, searchTable, bindTable});
    root.normalizeString = normalize;
    root.prepareSearchString = normalize;
})(globalThis);
