import { createHash } from 'node:crypto';
import { existsSync, lstatSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { readerScripts, shellCache, storageNames, storagePrefix, versionedReaderScript } from '../../madraset-elshamamsa.com/frontend/pwa/release-assets.js';
import { enablePushOnlyRecovery } from '../../madraset-elshamamsa.com/frontend/pwa/push-only-worker.js';

export const workerPath = 'OneSignalSDKWorker.js';
export const pwaIndexPath = 'build/pwa-release.json';
const oneSignalImport = 'importScripts("https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.sw.js");';
const sha256 = bytes => createHash('sha256').update(bytes).digest('hex');

export function validatePwaRelease(releaseDir, required = false) {
  const indexPath = path.join(releaseDir, pwaIndexPath);
  if (!existsSync(indexPath) && !required) return null;
  const inventory = JSON.parse(readFileSync(indexPath, 'utf8'));
  const { worker, dependencies, retained, mode = 'combined' } = inventory;
  if (worker?.path !== workerPath || !Array.isArray(dependencies) || !Array.isArray(retained) ||
      !['combined', 'push-only'].includes(mode) || (mode === 'combined' && !dependencies.length)) {
    throw new Error('Invalid PWA release inventory');
  }
  const seen = new Set();
  for (const entry of [worker, ...dependencies, ...retained]) {
    if (!/^(?:[a-zA-Z0-9_-]+\/)*[a-zA-Z0-9_.-]+\.(?:css|html|js|png|webp|woff2)$/.test(entry?.path) ||
        !/^[a-f0-9]{64}$/.test(entry.sha256) || seen.has(entry.path)) {
      throw new Error(`Invalid or duplicate PWA release path: ${entry?.path}`);
    }
    seen.add(entry.path);
    const file = path.join(releaseDir, entry.path);
    if (!lstatSync(file).isFile() || sha256(readFileSync(file)) !== entry.sha256) {
      throw new Error(`PWA release bytes do not match: ${entry.path}`);
    }
  }
  for (const entry of retained) {
    if (versionedReaderScript.exec(`/${entry.path}`)?.[1] !== entry.sha256) {
      throw new Error(`Invalid content-addressed reader asset: ${entry.path}`);
    }
  }
  if (mode === 'combined' || dependencies.length || retained.length) {
    const retainedPaths = new Set(retained.map(entry => entry.path));
    if (retainedPaths.size !== readerScripts.length || !readerScripts.every(url => {
      const hash = sha256(readFileSync(path.join(releaseDir, url)));
      return retainedPaths.has(`pwa/versioned/${path.posix.basename(url, '.js')}.${hash}.js`);
    })) {
      throw new Error('PWA release inventory does not match the versioned reader scripts');
    }
  }
  const source = readFileSync(path.join(releaseDir, workerPath), 'utf8');
  if (!source.includes(oneSignalImport) || (mode === 'combined' && source.includes('self.__WB_MANIFEST'))) {
    throw new Error('PWA worker is missing its push import or precache injection');
  }
  if (mode === 'combined') {
    const embedded = /^self\.__SHAMAMSA_PRECACHE__ = (\[.*\]);$/m.exec(source)?.[1];
    const precache = new Map(JSON.parse(embedded ?? '[]').map(entry => [entry.url, entry.integrity]));
    if (precache.size !== dependencies.length || !dependencies.every(entry =>
      precache.get(`/${entry.path}`) === `sha256-${Buffer.from(entry.sha256, 'hex').toString('base64')}`)) {
      throw new Error('PWA release inventory does not match the worker precache');
    }
  }
  return inventory;
}

export function preparePushOnlyWorker(releaseDir, inventory, legacyBootstrap) {
  if (!inventory && legacyBootstrap.trim() !== oneSignalImport) {
    throw new Error('Legacy release does not use the approved OneSignal push bootstrap');
  }
  const offlineCaches = [shellCache, ...storageNames.map(name => storagePrefix + name)];
  const worker = `${oneSignalImport}\n(${enablePushOnlyRecovery.toString()})(${JSON.stringify(offlineCaches)});\n`;
  writeFileSync(path.join(releaseDir, workerPath), worker);
  writeFileSync(path.join(releaseDir, pwaIndexPath), `${JSON.stringify({
    mode: 'push-only',
    worker: { path: workerPath, sha256: sha256(worker) },
    dependencies: inventory?.dependencies ?? [],
    retained: inventory?.retained ?? []
  }, null, 2)}\n`);
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  const [releaseDir, selection] = process.argv.slice(2);
  if (!releaseDir || !['worker', 'dependencies', 'all'].includes(selection)) {
    throw new Error('Usage: pwa-release.mjs <release-dir> <worker|dependencies|all>');
  }
  const inventory = validatePwaRelease(releaseDir);
  if (inventory) {
    if (selection !== 'worker') {
      for (const entry of [...inventory.dependencies, ...inventory.retained]) console.log(entry.path);
    }
    if (selection !== 'dependencies') console.log(workerPath);
  }
}
