const tracking = new Set(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term',
    'utm_id', 'fbclid', 'gclid', 'msclkid']);

const articlePath = /^\/(?:al7an\/php|articles\/(?:Al7an|AqwalAba2|Cartoon|Coptic|Ketab|Ma3lomat|Taqs|Tari5Kenisa|wa3zat))(?:\/[\w-]+)*\/[\w.-]+\.php$/u;
const landingPath = /^\/(?:Aboutus\.php|verseOfTheDay\.php|Seneksar\.php|manhag\/Books\.php|al7an\/|elearning\/|articles\/html\/(?:Al7an|Taqs|Coptic|Tari5Kenisa|bibleSummary|Cartoon|Wa3zat|Mola5asat|General|AqwalAba2|Maktabty)\.php)?$/u;
const idPath = new Map([
    ['/generateVerse.php', 'id'],
    ['/elearning/Lessons/reader.php', 'id'],
    ['/elearning/Lessons/', 'course_id']
]);
const hymnCataloguePath = /^\/al7an\/(?:[1-9]\d{0,9}|Learn|Osbo3ElAlam|Tasbe7a|5amasin|ElSomElKebir|Odas|Monasbat|MiladGhotas|Raf3B5or|SomElRosol|SomEl3adra|Nayroz|Keyahk)\.php$/u;
const otherPublicPages = [
    /^\/(?:index|landing-page|page-of-the-day|search|contactus)\.php$/u,
    /^\/(?:al7an|A3iad)(?:\/(?:[\w-]+\.php)?)?$/u,
    /^\/(?:manhag|BibleBook)(?:\/(?:index\.php)?)?$/u,
    /^\/elearning(?:\/(?:index\.php|Lessons(?:\/index\.php)?|(?:al7an|coptic|taqs)(?:\/index\.php|\/)?)?)?$/u
];

export function canUseOfflineShell(input, origin) {
    const url = new URL(input, origin);
    if (url.origin !== origin || url.username || url.password) return false;
    const path = url.pathname;
    if (/generation\/|\/SefrSummary\/(?:generate-|sefr-summary-)|^\/al7an\/php\/(?:library-search-record|al7an-library-start|monasbat-look-up)\.php$/i.test(path)) return false;
    return landingPath.test(path) || articlePath.test(path) || idPath.has(path) ||
        otherPublicPages.some(pattern => pattern.test(path));
}

export function canonicalKey(input, origin) {
    const url = new URL(input, origin);
    const path = url.pathname;
    if (url.origin !== origin || url.username || url.password) return null;
    if (!landingPath.test(path) && !articlePath.test(path) && !idPath.has(path) && !hymnCataloguePath.test(path) && path !== '/page-of-the-day.php') return null;

    const params = new URLSearchParams();
    const identifier = idPath.get(path);
    for (const [name, value] of url.searchParams) {
        if (tracking.has(name)) continue;
        if (params.has(name)) return null;
        const valid = (path === '/' && name === 'pwa_launch' && value === '1') ||
            (name === identifier && /^[1-9]\d{0,9}$/.test(value)) ||
            (path === '/Seneksar.php' && /^(?:q|m|d|y)$/.test(name) && /^\d{1,4}$/.test(value)) ||
            (path === '/page-of-the-day.php' && /^(?:m|d)$/.test(name) && /^\d{1,2}$/.test(value));
        if (!valid) return null;
        params.set(name, value);
    }
    if (identifier) return params.has(identifier) ? `${path}?${identifier}=${params.get(identifier)}` : null;
    if (path === '/page-of-the-day.php' && params.size) {
        if (params.size !== 2 || !params.has('m') || !params.has('d')) return null;
        const month = Number(params.get('m')), day = Number(params.get('d'));
        const date = new Date(Date.UTC(new Date().getFullYear(), month - 1, day));
        if (date.getUTCMonth() !== month - 1 || date.getUTCDate() !== day) return null;
        return `${path}?m=${month}&d=${day}`;
    }
    if (path === '/Seneksar.php' && params.size) {
        const q = Number(params.get('q'));
        if (params.size === 1 && q >= 1 && q <= 366) return `${path}?q=${q}`;
        if (!params.has('m') || !params.has('d') || params.has('q')) return null;
        const month = Number(params.get('m'));
        const day = Number(params.get('d'));
        const year = params.has('y') ? Number(params.get('y')) : 2000;
        const date = new Date(Date.UTC(year, month - 1, day));
        if (year < 1900 || year > 3000 || date.getUTCMonth() !== month - 1 || date.getUTCDate() !== day) return null;
        return `${path}?m=${month}&d=${day}${params.has('y') ? `&y=${year}` : ''}`;
    }
    return path;
}

export function acceptsCopy(response, key) {
    const policy = (response.headers.get('cache-control') ?? '').toLowerCase().split(',').map(value => value.trim());
    const denied = policy.some(value => /^(?:private|no-store|immutable)(?:\s*=|$)/.test(value));
    return response.status === 200 && !response.redirected &&
        response.headers.get('x-pwa-public-copy') === key &&
        /^text\/html(?:\s*;|$)/i.test(response.headers.get('content-type') ?? '') &&
        policy.includes('public') && policy.includes('no-cache') && !denied &&
        !response.headers.has('set-cookie') &&
        !/\b(?:cookie|authorization)\b|\*/i.test(response.headers.get('vary') ?? '');
}
