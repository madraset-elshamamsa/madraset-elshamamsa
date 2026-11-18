import { PrecacheController } from 'workbox-precaching';
import { acceptsCopy, canUseOfflineShell, canonicalKey } from './public-copy.js';
import { createStorage } from './storage.js';

const origin = self.location.origin;
const shell = '/pwa/offline.html';
const endpoint = '/pwa/public-page.php';
const storage = createStorage(origin);
const precache = new PrecacheController({ cacheName: 'shamamsa-pwa-shell' });
precache.addToCacheList(self.__WB_MANIFEST);
const shellURLs = [
    shell, '/pwa/client.js', '/js/recent-history.js', '/pwa/reader.css', '/favicon-32x32.png', '/apple-touch-icon.webp',
    '/css/mdb.rtl.min.css', '/js/2025/mdb.umd.min.js', '/pwa/fonts/cairo-arabic-400.woff2',
    '/pwa/fonts/cairo-arabic-700.woff2'
];
if (shellURLs.some(url => !precache.getCacheKeyForURL(url))) throw new Error('Incomplete offline shell manifest');
self.addEventListener('install', event => precache.install(event));
self.addEventListener('activate', event => precache.activate(event));

const assetTypes = {
    image: /^image\/(?:png|jpeg|webp|gif|avif|svg\+xml|x-icon|vnd.microsoft.icon)/i,
    font: /^(?:font\/|application\/(?:font-woff|x-font-ttf|octet-stream))/i,
    style: /^text\/css/i,
    script: /^(?:text|application)\/(?:javascript|ecmascript)(?:;|$)/i
};
const cdn = 'https://assets.madraset-elshamamsa.com';
const mapRoot = 'https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/';
const mapDependencies = new Map([
    [mapRoot + 'jsvectormap.min.js', 'script'],
    [mapRoot + 'maps/world.js', 'script'],
    [mapRoot + 'jsvectormap.min.css', 'style']
]);
// MDB creates inline component style rules as well as style attributes.
// Source lesson styles and scripts are removed by the public projection.
const readerPolicy = `default-src 'none'; script-src 'self' ${mapRoot}jsvectormap.min.js ${mapRoot}maps/world.js; style-src 'self' 'unsafe-inline' ${mapRoot}jsvectormap.min.css; img-src 'self' ${cdn} data:; font-src 'self' ${cdn}; connect-src 'self'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'`;
const immutable = /\/(?:build\/[^/]+-[\w-]{8,}\.[\w]+|[\da-f]{64}\.(?:ttf|woff2?|webp|png|jpe?g))$/i;
const inFlight = new Map();
const localScripts = new Set(['/pwa/lesson.js', '/pwa/client.js', '/js/recent-history.js']);

function isImmutableAsset(url) {
    return mapDependencies.has(url.href) || immutable.test(url.pathname) ||
        (url.origin === origin && localScripts.has(url.pathname) && /^[a-f0-9]{64}$/.test(url.searchParams.get('v') ?? ''));
}

function copyURL(key) {
    return new URL(`${endpoint}?${new URLSearchParams({ page: key })}`, origin);
}

async function readerHTML(response) {
    const html = await response.text();
    if (response.headers.get('x-pwa-embedded-reader') !== '1') return html;
    const payload = /<script type="application\/json" id="pwa-embedded-reader">([^<]+)<\/script>/.exec(html);
    return payload && JSON.parse(payload[1]);
}

async function dependency({ path, type, required = true }) {
    const url = new URL(path, origin);
    const mapDependency = mapDependencies.get(url.href) === type;
    const versionedScript = type === 'script' && url.origin === origin && localScripts.has(url.pathname)
        && /^[a-f0-9]{64}$/.test(url.searchParams.get('v') ?? '');
    if (!assetTypes[type] || (url.origin !== origin && url.origin !== cdn && !mapDependency) ||
        (type === 'script' && !mapDependency && !versionedScript) ||
        url.username || url.password || url.hash) throw new Error('Invalid offline dependency');
    const cached = await precache.matchPrecache(url.href);
    if (cached) return null;
    const existing = isImmutableAsset(url) && await storage.asset(url.href);
    if (existing) return { url: url.href, response: existing, required };
    const response = await fetch(url.href, { credentials: 'omit', cache: 'no-cache', redirect: 'error' });
    const policy = response.headers.get('cache-control') ?? '';
    if (!response.ok || !assetTypes[type].test(response.headers.get('content-type') ?? '') ||
        /\b(?:private|no-store)\b/i.test(policy) || response.headers.has('set-cookie') ||
        /\bcookie\b|\bauthorization\b|\*/i.test(response.headers.get('vary') ?? '')) {
        throw new Error('Offline dependency rejected');
    }
    if (versionedScript) {
        const digest = await crypto.subtle.digest('SHA-256', await response.clone().arrayBuffer());
        const hash = [...new Uint8Array(digest)].map(byte => byte.toString(16).padStart(2, '0')).join('');
        if (hash !== url.searchParams.get('v')) throw new Error('Offline script changed during publication');
    }
    return { url: url.href, response, required };
}

async function notify() {
    const clients = await self.clients.matchAll({ includeUncontrolled: true, type: 'window' });
    for (const client of clients) client.postMessage({ type: 'pwa:changed' });
}

function queueUpdate(key, operation) {
    const work = Promise.resolve(inFlight.get(key)).catch(() => {}).then(operation);
    inFlight.set(key, work);
    return work.finally(() => {
        if (inFlight.get(key) === work) inFlight.delete(key);
    });
}

async function update(key, direct, opened, recheck = false) {
    if (!recheck && inFlight.has(key)) {
        await inFlight.get(key);
        if (opened) await storage.read(key);
        return;
    }
    return queueUpdate(key, async () => {
        const url = copyURL(key);
        const saved = (await storage.list()).find(item => item.key === key);
        const headers = new Headers();
        if (saved?.etag) headers.set('If-None-Match', saved.etag);
        else if (saved?.modified) headers.set('If-Modified-Since', saved.modified);
        const response = direct ?? await fetch(url.href, { credentials: 'omit', cache: 'no-cache', headers, redirect: 'error' });
        if (!direct && response.url !== url.href) return;
        if (response.status === 304 && response.headers.get('x-pwa-public-copy') === key) {
            if (await storage.confirm(key, opened)) await notify();
            return;
        }
        if ([404, 410].includes(response.status) && response.headers.get('x-pwa-public-missing') === key) {
            await storage.remove(key);
            await notify();
            return;
        }
        if (!acceptsCopy(response, key)) return;
        const html = await readerHTML(response.clone());
        if (typeof html !== 'string') return;
        const metadata = /<script type="application\/json" id="pwa-copy">([^<]+)<\/script>/.exec(html);
        if (!metadata) return;
        const { title, group, assets } = JSON.parse(metadata[1]);
        if (typeof title !== 'string' || !['landings', 'reading'].includes(group) ||
            !Array.isArray(assets) || assets.length > 256) return;
        const dependencies = [];
        for (let cursor = 0; cursor < assets.length; cursor += 4) {
            const batch = await Promise.all(assets.slice(cursor, cursor + 4).map(async asset => {
                try {
                    return await dependency(asset);
                } catch (error) {
                    if (asset.type !== 'image' || asset.required !== false) throw error;
                    return null;
                }
            }));
            dependencies.push(...batch.filter(Boolean));
        }
        const stored = await storage.save(key, group, response, dependencies, {
            title, opened, etag: response.headers.get('etag'), modified: response.headers.get('last-modified')
        });
        if (stored) await notify();
    });
}

let warming;
let warmingForced;
function warm(force) {
    if (warming) return force && !warmingForced ? warming.then(() => warm(true)) : warming;
    warmingForced = force;
    warming = (async () => {
        const response = await fetch('/pwa/public-routes.php', { credentials: 'omit', cache: 'no-cache', redirect: 'error' });
        if (!response.ok) return;
        const landings = await response.json();
        const saved = await storage.list();
        const candidates = new Set([...landings, ...saved.map(item => item.key)]);
        const keys = [...candidates].filter(key => canonicalKey(key, origin) === key &&
            (force || !saved.some(item => item.key === key && Date.now() - item.checked < 60_000)));
        for (let cursor = 0; cursor < keys.length; cursor += 3) {
            await Promise.allSettled(keys.slice(cursor, cursor + 3).map(key => update(key, null, false)));
        }
    })().finally(() => { warming = undefined; });
    return warming;
}

async function shellAvailable() {
    return (await Promise.all(shellURLs.map(url => precache.matchPrecache(url)))).every(Boolean);
}

async function offline(key) {
    const saved = key && await shellAvailable() ? await storage.read(key).catch(() => null) : null;
    const response = saved?.response ?? await precache.matchPrecache(shell);
    if (!response) return Response.error();
    if (!saved) {
        return new Response((await response.text()).replace('<body', '<body data-pwa-offline-view'),
            { headers: { 'Content-Type': 'text/html; charset=utf-8', 'Content-Security-Policy': readerPolicy } });
    }
    const html = (await readerHTML(response)).replace('<body', '<body data-pwa-offline-view').replace('<!--pwa-checked-->',
        `<time datetime="${new Date(saved.entry.checked).toISOString()}"></time>`);
    const headers = new Headers(response.headers);
    for (const name of ['content-encoding', 'content-length', 'etag', 'last-modified']) headers.delete(name);
    headers.set('Content-Security-Policy', readerPolicy);
    return new Response(html, { headers });
}

self.addEventListener('fetch', event => {
    const request = event.request;
    if (request.method !== 'GET' || request.headers.has('range')) return;
    const cacheKey = precache.getCacheKeyForURL(request.url);
    if (cacheKey) {
        event.respondWith(precache.matchPrecache(request.url).then(response => response ?? fetch(request)));
        return;
    }
    if (request.mode === 'navigate' && canUseOfflineShell(request.url, origin)) {
        const key = canonicalKey(request.url, origin);
        if (!key) {
            event.respondWith(fetch(request).catch(() => offline(null)));
            return;
        }
        const headers = new Headers(request.headers);
        if (key === '/') headers.set('X-PWA-Navigation', '1');
        const network = fetch(request, { headers, cache: 'no-cache' });
        event.respondWith(network.catch(() => offline(key)));
        event.waitUntil(network.then(response => {
            if (!response.ok || response.redirected || response.url !== request.url) {
                if ([404, 410].includes(response.status) && response.headers.get('x-pwa-public-missing') === key) {
                    return queueUpdate(key, () => storage.remove(key).then(notify));
                }
                if ([404, 410].includes(response.status) || response.type === 'opaqueredirect') {
                    // An older fetch may still be saving the last published
                    // copy. Check publication again after that write settles.
                    return update(key, null, false, true);
                }
                return;
            }
            const direct = acceptsCopy(response, key);
            return update(key, direct ? response.clone() : null, true);
        }).catch(() => {}));
        return;
    }
    if ((['image', 'font', 'style'].includes(request.destination) && [origin, cdn].includes(new URL(request.url).origin)) ||
        (request.destination === 'script' && new URL(request.url).origin === origin && localScripts.has(new URL(request.url).pathname)) ||
        mapDependencies.get(request.url) === request.destination) {
        const path = new URL(request.url).pathname;
        const cachedResponse = storage.asset(request.url).catch(() => null);
        const optionalArtwork = request.destination === 'image' && path.startsWith('/images/') && !immutable.test(path)
            ? cachedResponse.then(cached => cached && storage.isOptionalAsset(request.url)).catch(() => false)
            : Promise.resolve(false);
        event.waitUntil(optionalArtwork.then(async optional => {
            if (optional) {
                const fresh = await dependency({ path: request.url, type: 'image' });
                if (fresh) await storage.refreshImage(fresh.url, fresh.response);
            }
        }).catch(() => {}));
        event.respondWith((async () => {
            const cached = await cachedResponse;
            if (cached && (isImmutableAsset(new URL(request.url)) || await optionalArtwork)) return cached;
            return fetch(request).catch(error => {
                if (cached) return cached;
                throw error;
            });
        })());
    }
});

self.addEventListener('message', event => {
    if (!event.source?.url || new URL(event.source.url).origin !== origin) return;
    const { type, url } = event.data ?? {};
    if (type === 'pwa:list') {
        event.waitUntil(shellAvailable().then(available => available ? storage.list() : []).then(entries => {
            event.ports[0]?.postMessage(entries.map(({ key, title, group, checked, opened }) => ({ key, title, group, checked, opened })));
        }).catch(() => event.ports[0]?.postMessage([])));
    }
    if (type === 'pwa:warm' || type === 'pwa:reconnect') {
        const actual = canonicalKey(event.source.url, origin);
        const key = typeof url === 'string' && canonicalKey(url, origin);
        const firstPage = key && key === actual ? update(key, null, true) : Promise.resolve();
        event.waitUntil(Promise.allSettled([firstPage, warm(type === 'pwa:reconnect')]));
    }
});
