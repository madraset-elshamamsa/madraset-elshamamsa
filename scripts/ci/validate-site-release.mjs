import { existsSync, lstatSync, readdirSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { isLocalPlaygroundPath } from './site-release-playground-excludes.mjs';
import { validatePwaRelease } from './pwa-release.mjs';

// Hidden-file artifact uploads are enabled only after this allowlist check.
export function validateSiteRelease(releaseDir) {
  if (!lstatSync(releaseDir).isDirectory()) throw new Error('Release must be a directory');
  function visit(directory, prefix = '') {
    for (const entry of readdirSync(directory, { withFileTypes: true })) {
      const relativePath = prefix ? `${prefix}/${entry.name}` : entry.name;
      if (isLocalPlaygroundPath(relativePath)) {
        throw new Error(`Local playground path in production release: ${relativePath}`);
      }
      if (entry.name.startsWith('.') && relativePath !== '.htaccess') {
        throw new Error(`Unexpected hidden release path: ${relativePath}`);
      }
      if (entry.isDirectory()) visit(path.join(directory, entry.name), relativePath);
      else if (!entry.isFile()) throw new Error(`Unsupported release entry: ${relativePath}`);
    }
  }
  visit(releaseDir);
  for (const required of ['.htaccess', 'build/manifest.json']) {
    let regularFile = false;
    try { regularFile = lstatSync(path.join(releaseDir, required)).isFile(); }
    catch (error) { if (error.code !== 'ENOENT') throw error; }
    if (!regularFile) throw new Error(`Required release file is missing or not regular: ${required}`);
  }
  validatePwaRelease(releaseDir, existsSync(path.join(releaseDir, 'scripts/build-pwa.mjs')));
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  if (process.argv.length !== 3) throw new Error('Usage: validate-site-release.mjs <release-dir>');
  validateSiteRelease(process.argv[2]);
  process.stdout.write('Site release validated (.htaccess included; other hidden paths rejected).\n');
}
