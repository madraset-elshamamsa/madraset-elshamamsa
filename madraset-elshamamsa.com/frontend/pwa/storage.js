import { storageNames, storagePrefix } from './release-assets.js';

const MIB = 1024 * 1024;
const limits = { reading: { count: 50, bytes: 25 * MIB }, landings: { count: 16, bytes: 64 * MIB } };

export function createStorage(origin) {
    const indexKey = new URL('/pwa/.reading-index', origin).href;
    let pending = Promise.resolve();

    const transaction = operation => {
        const result = pending.then(operation);
        pending = result.catch(() => {});
        return result;
    };

    async function open() {
        const [index, reading, landings, assets] = await Promise.all(
            storageNames.map(name => caches.open(storagePrefix + name))
        );
        const entries = await (await index.match(indexKey))?.json() ?? [];
        return { index, reading, landings, assets, entries };
    }

    async function reconcile(state) {
        const keys = await Promise.all(['reading', 'landings', 'assets'].map(name => state[name].keys()));
        const [reading, landings, assets] = keys.map(items => new Set(items.map(item => item.url)));
        const available = { reading, landings };
        state.entries = state.entries.filter(entry => available[entry.group].has(new URL(entry.key, origin).href) &&
            entry.assets.every(asset => asset.required === false || assets.has(asset.url)))
            .map(entry => ({ ...entry, assets: entry.assets.filter(asset => assets.has(asset.url)) }));
    }

    async function commit(state) {
        await state.index.put(indexKey, new Response(JSON.stringify(state.entries)));
        const references = new Set(state.entries.flatMap(entry => entry.assets.map(asset => asset.url)));
        await Promise.allSettled(['reading', 'landings', 'assets'].map(async name => {
            const retain = name === 'assets' ? references : new Set(state.entries
                .filter(entry => entry.group === name).map(entry => new URL(entry.key, origin).href));
            for (const request of await state[name].keys()) {
                if (!retain.has(request.url)) await state[name].delete(request);
            }
        }));
    }

    function totalBytes(entries) {
        const shared = new Map();
        let bytes = 0;
        for (const entry of entries) {
            bytes += entry.bytes;
            for (const asset of entry.assets) shared.set(asset.url, asset.bytes);
        }
        for (const size of shared.values()) bytes += size;
        return bytes;
    }

    function updateAssetSizes(entries, sizes) {
        return entries.map(entry => ({ ...entry, assets: entry.assets.map(asset => (
            sizes.has(asset.url) ? { ...asset, bytes: sizes.get(asset.url) } : asset
        )) }));
    }

    return {
        save(key, group, document, dependencies, metadata) {
            return transaction(async () => {
                const state = await open();
                await reconcile(state);
                const bytes = (await document.clone().arrayBuffer()).byteLength;
                const assets = [];
                for (const { url, response, required } of dependencies) {
                    assets.push({ url, required, bytes: (await response.clone().arrayBuffer()).byteLength });
                }
                const existing = state.entries.find(entry => entry.key === key);
                const entry = { ...metadata, key, group, bytes, assets, checked: Date.now(), opened: metadata.opened ?
                    Date.now() : existing?.opened ?? Date.now() };
                if (totalBytes([entry]) > limits[group].bytes) return false;

                const updated = updateAssetSizes(state.entries, new Map(assets.map(asset => [asset.url, asset.bytes])));
                const other = updated.filter(item => item.group !== group && item.key !== key);
                if (Object.entries(limits).some(([name, limit]) => name !== group &&
                    totalBytes(other.filter(item => item.group === name)) > limit.bytes)) return false;
                const peers = updated.filter(item => item.group === group && item.key !== key)
                    .sort((a, b) => a.opened - b.opened);
                while (peers.length && (peers.length >= limits[group].count ||
                    totalBytes([...peers, entry]) > limits[group].bytes)) peers.shift();

                const pageURL = new URL(key, origin).href;
                const writes = [...dependencies.map(({ url, response }) => [state.assets, url, response]),
                    [state[group], pageURL, document]];
                const previous = [];
                try {
                    for (const [cache, url, response] of writes) {
                        previous.push([cache, url, await cache.match(url)]);
                        await cache.put(url, response);
                    }
                    state.entries = [...other, ...peers, entry];
                    await commit(state);
                } catch (error) {
                    for (const [cache, url, response] of previous.reverse()) {
                        await (response ? cache.put(url, response) : cache.delete(url)).catch(() => {});
                    }
                    throw error;
                }
                return true;
            });
        },
        list() {
            return transaction(async () => {
                const state = await open();
                const previous = state.entries.length;
                await reconcile(state);
                if (state.entries.length !== previous) await commit(state);
                return state.entries.sort((a, b) => b.opened - a.opened);
            });
        },
        read(key) {
            return transaction(async () => {
                const state = await open();
                await reconcile(state);
                const entry = state.entries.find(item => item.key === key);
                if (!entry) return null;
                const response = await state[entry.group].match(new URL(key, origin).href);
                if (!response) return null;
                entry.opened = Date.now();
                await state.index.put(indexKey, new Response(JSON.stringify(state.entries))).catch(() => {});
                return { entry, response };
            });
        },
        confirm(key, opened) {
            return transaction(async () => {
                const state = await open();
                await reconcile(state);
                const entry = state.entries.find(item => item.key === key);
                if (!entry) return false;
                entry.checked = Date.now();
                if (opened) entry.opened = Date.now();
                await state.index.put(indexKey, new Response(JSON.stringify(state.entries)));
                return true;
            });
        },
        remove(key) {
            return transaction(async () => {
                const state = await open();
                state.entries = state.entries.filter(entry => entry.key !== key);
                await commit(state);
            });
        },
        refreshImage(url, response) {
            return transaction(async () => {
                const state = await open();
                await reconcile(state);
                if (!state.entries.some(entry => entry.assets.some(asset => asset.url === url))) return;
                const bytes = (await response.clone().arrayBuffer()).byteLength;
                const updated = updateAssetSizes(state.entries, new Map([[url, bytes]]));
                if (Object.entries(limits).some(([group, limit]) =>
                    totalBytes(updated.filter(entry => entry.group === group)) > limit.bytes)) return;
                const previous = await state.assets.match(url);
                if (!previous) return;
                try {
                    await state.assets.put(url, response);
                    await state.index.put(indexKey, new Response(JSON.stringify(updated)));
                } catch {
                    await state.assets.put(url, previous).catch(() => {});
                }
            });
        },
        async asset(url) {
            return (await caches.open(storagePrefix + 'assets')).match(url);
        },
        async isOptionalAsset(url) {
            const { entries } = await open();
            let optional = false;
            for (const entry of entries) {
                const dependency = entry.assets.find(asset => asset.url === url);
                if (!dependency) continue;
                if (dependency.required !== false) return false;
                optional = true;
            }
            return optional;
        }
    };
}
