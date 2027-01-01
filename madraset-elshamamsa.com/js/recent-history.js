(() => {
    const prefix = 'shamamsa-recent-reading-v1:';
    const importedKey = 'shamamsa-recent-reading-imported-v1';
    // Shares the prefix so that clearing from a cached page with an older script removes it too.
    const readsKey = prefix + 'reads';
    const limit = 100;
    const article = /^\/(?:al7an\/php|articles\/(?:Al7an|AqwalAba2|Cartoon|Coptic|Ketab|Ma3lomat|Taqs|Tari5Kenisa|wa3zat))(?:\/[\w-]+)*\/[\w.-]+\.php$/u;
    const suggested = /^\/(?:generateVerse|elearning\/Lessons\/reader)\.php\?id=\d+$/;
    const libraries = new Set([
        '/al7an/', '/elearning/', '/manhag/Books.php',
        '/articles/html/Al7an.php', '/articles/html/Taqs.php', '/articles/html/Coptic.php',
        '/articles/html/Tari5Kenisa.php', '/articles/html/bibleSummary.php',
        '/articles/html/Cartoon.php', '/articles/html/Wa3zat.php',
        '/articles/html/Mola5asat.php', '/articles/html/General.php', '/articles/html/AqwalAba2.php',
    ]);
    const memory = new Map();
    let persistent = true;
    let imported = false;

    function normalizeURL(input) {
        let url;
        try { url = new URL(input, location.origin); } catch { return null; }
        if (url.origin !== location.origin || url.username || url.password) return null;
        const path = url.pathname.replace(/^\/(al7an|elearning)\/index\.php$/, '/$1/');
        if (/generation\/|\/SefrSummary\/(?:generate-|sefr-summary-)/i.test(path)) return null;
        const catalogue = /^\/al7an\/(?:[1-9]\d{0,9}|Learn|Osbo3ElAlam|Tasbe7a|5amasin|ElSomElKebir|Odas|Monasbat|MiladGhotas|Raf3B5or|SomElRosol|SomEl3adra|Nayroz|Keyahk)\.php$/u;
        const ids = new Map([['/generateVerse.php', 'id'], ['/elearning/Lessons/reader.php', 'id'], ['/elearning/Lessons/', 'course_id']]);
        const dated = ['/Seneksar.php', '/page-of-the-day.php'].includes(path);
        if (!libraries.has(path) && !article.test(path) && !catalogue.test(path) && !ids.has(path) && !dated && path !== '/verseOfTheDay.php') return null;
        const params = new URLSearchParams();
        for (const [name, value] of url.searchParams) {
            if (/^(?:utm_(?:source|medium|campaign|content|term|id)|fbclid|gclid|msclkid)$/.test(name)) continue;
            if (params.has(name)) return null;
            if (name !== ids.get(path) && !(dated && ['m', 'd', 'y', 'q'].includes(name))) return null;
            if (!/^\d{1,10}$/.test(value)) return null;
            params.set(name, String(Number(value)));
        }
        if (ids.has(path)) {
            const name = ids.get(path);
            return params.size === 1 && Number(params.get(name)) > 0 ? path + '?' + name + '=' + params.get(name) : null;
        }
        if (!dated || !params.size) return path;
        if (path === '/Seneksar.php' && params.size === 1 && Number(params.get('q')) >= 1 && Number(params.get('q')) <= 366) {
            return path + '?q=' + params.get('q');
        }
        if (!params.has('m') || !params.has('d') || params.has('q')) return null;
        if (path === '/page-of-the-day.php' && params.size !== 2) return null;
        const year = Number(params.get('y') ?? (path === '/Seneksar.php' ? 2000 : new Date().getFullYear()));
        const month = Number(params.get('m')), day = Number(params.get('d'));
        const date = new Date(Date.UTC(year, month - 1, day));
        if (year < 1900 || year > 3000 || date.getUTCMonth() !== month - 1 || date.getUTCDate() !== day) return null;
        return path + '?m=' + month + '&d=' + day + (params.has('y') ? '&y=' + year : '');
    }

    function valid(row) {
        return row && typeof row.key === 'string' && normalizeURL(row.key) === row.key &&
            typeof row.title === 'string' && row.title.trim().length > 0 && row.title.length <= 240 &&
            Number.isSafeInteger(row.visited) && row.visited > 0 && row.visited <= 8640000000000000;
    }

    function read() {
        const rows = new Map(memory);
        try {
            for (let index = 0; index < localStorage.length; index++) {
                const key = localStorage.key(index);
                if (!key?.startsWith(prefix) || key === readsKey) continue;
                try {
                    const row = JSON.parse(localStorage.getItem(key));
                    if (valid(row)) rows.set(key, row);
                } catch { /* Ignore an incomplete or externally modified record. */ }
            }
        } catch { persistent = false; }
        return [...rows].map(([storageKey, row]) => ({ ...row, storageKey }))
            .sort((a, b) => b.visited - a.visited || a.storageKey.localeCompare(b.storageKey));
    }

    function list() {
        const newest = new Map();
        for (const row of read()) {
            if (!newest.has(row.key)) newest.set(row.key, { key: row.key, title: row.title, visited: row.visited });
        }
        return [...newest.values()].slice(0, limit);
    }

    function isContent(key) {
        return article.test(key) || suggested.test(key);
    }

    // The key a link has in lastReads(). Some stored links are http:// or www., so the host is ignored.
    function linkKey(href) {
        const url = new URL(href, location.origin);
        return normalizeURL(url.pathname + url.search) ?? url.pathname;
    }

    // Every article, hymn, verse and lesson ever opened, without the 100-page limit of the
    // visible list: page => last visit. Suggestions use it to leave out pages already read.
    function lastReads() {
        const reads = new Map();
        try {
            for (const [key, visited] of Object.entries(JSON.parse(localStorage.getItem(readsKey)) ?? {})) {
                if (isContent(key) && Number.isSafeInteger(visited)) reads.set(key, visited);
            }
        } catch { /* Unavailable or edited storage: fall back to the visible list. */ }
        for (const row of read()) {
            if (isContent(row.key)) reads.set(row.key, Math.max(row.visited, reads.get(row.key) ?? 0));
        }
        return reads;
    }

    function changed() {
        window.dispatchEvent(new Event('reading-history:changed'));
    }

    function record(input, title, visited = Date.now()) {
        if (typeof title !== 'string') return false;
        const key = normalizeURL(input);
        const row = { key, title: title.trim().slice(0, 240), visited };
        if (!valid(row)) return false;
        // Per-visit records let two tabs write without replacing a shared index.
        const storageKey = prefix + (globalThis.crypto?.randomUUID?.() ?? Date.now() + '-' + Math.random());
        try { localStorage.setItem(storageKey, JSON.stringify(row)); }
        catch { persistent = false; memory.set(storageKey, row); }
        // Holds this visit and the older ones that are about to leave the visible list.
        try { localStorage.setItem(readsKey, JSON.stringify(Object.fromEntries(lastReads()))); } catch { persistent = false; }
        const retained = new Set();
        for (const entry of read()) {
            if (!retained.has(entry.key) && retained.size < limit) {
                retained.add(entry.key);
                continue;
            }
            memory.delete(entry.storageKey);
            try { localStorage.removeItem(entry.storageKey); } catch { persistent = false; }
        }
        changed();
        return true;
    }

    function clear() {
        memory.clear();
        try {
            const keys = [];
            for (let index = 0; index < localStorage.length; index++) {
                const key = localStorage.key(index);
                if (key?.startsWith(prefix)) keys.push(key);
            }
            keys.forEach(key => localStorage.removeItem(key));
        } catch { persistent = false; }
        imported = true;
        try { localStorage.setItem(importedKey, '1'); } catch { persistent = false; }
        changed();
    }

    function importCached(entries) {
        try { imported ||= localStorage.getItem(importedKey) === '1'; } catch { persistent = false; }
        if (imported) return;
        // Older workers omit visit times. Wait for an upgraded response before
        // marking migration complete; an empty new-worker list is safe to retry.
        if (!entries.some(entry => entry.group === 'reading' && Number.isSafeInteger(entry.opened) && entry.opened > 0)) return;
        for (const entry of entries) {
            if (entry.group === 'reading' && Number.isSafeInteger(entry.opened) && entry.opened > 0) {
                record(entry.key, entry.title, entry.opened);
            }
        }
        imported = true;
        try { localStorage.setItem(importedKey, '1'); } catch { persistent = false; }
    }

    window.addEventListener('storage', event => {
        if (event.key === null || event.key?.startsWith(prefix)) changed();
    });
    window.RecentReadingHistory = { normalizeURL, linkKey, list, lastReads, record, clear, importCached, get persistent() { return persistent; } };
})();
