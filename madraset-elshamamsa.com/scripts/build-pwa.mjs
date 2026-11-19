import { createHash } from 'node:crypto';
import { mkdir, readFile, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { rolldown } from 'rolldown';
import { injectManifest } from 'workbox-build';
import { readerScripts, shellURLs } from '../frontend/pwa/release-assets.js';

const site = fileURLToPath(new URL('../', import.meta.url));
const output = path.join(site, 'build', '.pwa');
const worker = 'OneSignalSDKWorker.js';
const sha256 = bytes => createHash('sha256').update(bytes).digest('hex');

async function readRequired(url) {
    try {
        const bytes = await readFile(path.join(site, url));
        if (!bytes.length) throw new Error('empty file');
        return bytes;
    } catch (error) {
        throw new Error(`Required PWA dependency ${url}: ${error.message}`, { cause: error });
    }
}

const shellAssets = new Map(await Promise.all(shellURLs.map(async url => [url, await readRequired(url)])));
const versioned = await Promise.all(readerScripts.map(async url => {
    const bytes = shellAssets.get(url) ?? await readRequired(url);
    const file = `/pwa/versioned/${path.posix.basename(url, '.js')}.${sha256(bytes)}.js`;
    return [file, bytes];
}));
const bootstrap = await readRequired(`/${worker}`);
const bundlePath = path.join(output, 'worker.bundle.js');
const workerPath = path.join(output, worker);
await mkdir(path.join(output, 'pwa', 'versioned'), { recursive: true });
const bundle = await rolldown({
    input: path.join(site, 'frontend', 'pwa', 'service-worker.js'),
    transform: { define: { 'process.env.NODE_ENV': JSON.stringify('production') } }
});
try {
    await bundle.write({ file: bundlePath, format: 'iife', minify: true });
} finally {
    await bundle.close();
}
// Keep the injected manifest readable so retained artifacts can be checked
// against the exact dependency set that their own worker will fetch.
const manifestSlot = '\nself.__SHAMAMSA_PRECACHE__ = self.__WB_MANIFEST;\n';
await writeFile(bundlePath, Buffer.concat([bootstrap, Buffer.from(manifestSlot), await readFile(bundlePath)]));
const { count, warnings } = await injectManifest({
    globDirectory: site,
    globPatterns: shellURLs.map(url => url.slice(1)),
    modifyURLPrefix: { '': '/' },
    swSrc: bundlePath,
    swDest: workerPath,
    manifestTransforms: [async entries => ({
        manifest: entries.map(entry => ({
            ...entry,
            integrity: `sha256-${createHash('sha256').update(shellAssets.get(entry.url)).digest('base64')}`
        })),
        warnings: []
    })]
});
if (warnings.length || count !== shellAssets.size) {
    throw new Error(`Incomplete PWA precache (${count}/${shellAssets.size}): ${warnings.join('; ')}`);
}
for (const [url, bytes] of versioned) await writeFile(path.join(output, url), bytes);

const describe = ([url, bytes]) => ({ path: url.slice(1), sha256: sha256(bytes) });
const inventory = {
    worker: describe([`/${worker}`, await readFile(workerPath)]),
    dependencies: [...shellAssets].map(describe),
    retained: versioned.map(describe)
};
await writeFile(path.join(output, 'pwa-release.json'), `${JSON.stringify(inventory, null, 2)}\n`);
console.log(`Built /${worker} with ${count} required precache dependencies`);
