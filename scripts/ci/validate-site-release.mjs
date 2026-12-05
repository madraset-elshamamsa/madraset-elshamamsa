import { existsSync, lstatSync, readdirSync, readFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { isLocalPlaygroundPath } from './site-release-playground-excludes.mjs';
import { validatePwaRelease } from './pwa-release.mjs';

function validateInstallScreenshots(releaseDir) {
  const manifestPath = path.join(releaseDir, 'manifest.json');
  const installDir = path.join(releaseDir, 'pwa', 'install');
  const manifest = existsSync(manifestPath) ? JSON.parse(readFileSync(manifestPath, 'utf8')) : {};
  // Retained releases from before the install experience lack these assets and metadata.
  if (manifest.screenshots === undefined && !existsSync(installDir)) return;
  if (typeof manifest.description !== 'string' || !manifest.description.trim() ||
      !Array.isArray(manifest.screenshots) || manifest.screenshots.length !== 4) {
    throw new Error('Install manifest must include a description and four screenshots');
  }

  const slots = new Set();
  const sizesByForm = new Map();
  for (const screenshot of manifest.screenshots) {
    const match = /^\/pwa\/install\/(home|learn)-(narrow|wide)-v[0-9]+\.png$/.exec(screenshot?.src);
    if (!match || screenshot.form_factor !== match[2] || screenshot.type !== 'image/png' ||
        typeof screenshot.label !== 'string' || !screenshot.label.trim()) {
      throw new Error('Invalid install screenshot metadata');
    }
    const [, subject, form] = match;
    const slot = `${subject}-${form}`;
    if (slots.has(slot)) throw new Error(`Duplicate install screenshot: ${slot}`);
    slots.add(slot);

    const filename = path.basename(screenshot.src);
    const file = path.join(installDir, filename);
    if (!existsSync(file)) throw new Error(`Missing install screenshot: ${filename}`);
    const bytes = readFileSync(file);
    if (bytes.length < 24 || bytes.subarray(0, 8).toString('hex') !== '89504e470d0a1a0a' ||
        bytes.toString('ascii', 12, 16) !== 'IHDR') {
      throw new Error(`Invalid install screenshot PNG: ${filename}`);
    }
    const width = bytes.readUInt32BE(16);
    const height = bytes.readUInt32BE(20);
    const size = `${width}x${height}`;
    if (screenshot.sizes !== size || (form === 'narrow' ? width >= height : width <= height) ||
        (sizesByForm.has(form) && sizesByForm.get(form) !== size)) {
      throw new Error(`Invalid install screenshot dimensions: ${filename}`);
    }
    sizesByForm.set(form, size);
  }
}

function validateMaskableIcons(releaseDir) {
  const manifestPath = path.join(releaseDir, 'manifest.json');
  if (!existsSync(manifestPath)) return;
  const manifest = JSON.parse(readFileSync(manifestPath, 'utf8'));
  const icons = Array.isArray(manifest.icons) ? manifest.icons : [];
  for (const icon of icons.filter((entry) => entry?.purpose === 'maskable')) {
    const match = /^\/pwa\/icons\/icon-maskable-(192|512)\.png$/.exec(icon.src);
    if (!match || icon.type !== 'image/png' || icon.sizes !== `${match[1]}x${match[1]}`) {
      throw new Error(`Invalid maskable icon metadata: ${icon.src}`);
    }
    const file = path.join(releaseDir, icon.src.slice(1));
    if (!existsSync(file)) throw new Error(`Missing maskable icon: ${icon.src}`);
    const bytes = readFileSync(file);
    if (bytes.length < 24 || bytes.subarray(0, 8).toString('hex') !== '89504e470d0a1a0a' ||
        bytes.readUInt32BE(16) !== Number(match[1]) || bytes.readUInt32BE(20) !== Number(match[1])) {
      throw new Error(`Invalid maskable icon PNG: ${icon.src}`);
    }
  }
}

function validateAssociationDirectory(directory) {
  const [file, ...otherEntries] = readdirSync(directory, { withFileTypes: true });
  if (file?.name !== 'assetlinks.json' || !file.isFile() || otherEntries.length) {
    throw new Error('Unexpected hidden release path in .well-known (expected only assetlinks.json)');
  }
}

// Hidden-file artifact uploads are enabled only after this allowlist check.
export function validateSiteRelease(releaseDir) {
  if (!lstatSync(releaseDir).isDirectory()) throw new Error('Release must be a directory');
  function visit(directory, prefix = '') {
    for (const entry of readdirSync(directory, { withFileTypes: true })) {
      const relativePath = prefix ? `${prefix}/${entry.name}` : entry.name;
      if (isLocalPlaygroundPath(relativePath)) {
        throw new Error(`Local playground path in production release: ${relativePath}`);
      }
      if (relativePath === '.well-known' && entry.isDirectory()) {
        validateAssociationDirectory(path.join(directory, entry.name));
        continue;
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
  validateInstallScreenshots(releaseDir);
  validateMaskableIcons(releaseDir);
  validatePwaRelease(releaseDir, existsSync(path.join(releaseDir, 'scripts/build-pwa.mjs')));
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  if (process.argv.length !== 3) throw new Error('Usage: validate-site-release.mjs <release-dir>');
  validateSiteRelease(process.argv[2]);
  process.stdout.write('Site release validated (only .htaccess and optional .well-known/assetlinks.json allowed as hidden paths).\n');
}
