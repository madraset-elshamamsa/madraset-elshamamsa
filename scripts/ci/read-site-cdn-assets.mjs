#!/usr/bin/env node
import { readFile } from 'node:fs/promises';

const manifestPath = process.argv[2];
if (!manifestPath) throw new Error('Site CDN manifest path is required');

const document = JSON.parse(await readFile(manifestPath, 'utf8'));
if (document.schemaVersion !== 1) throw new Error('Unsupported site CDN manifest schemaVersion');
if (!Array.isArray(document.assets) || document.assets.length === 0) {
  throw new Error('Site CDN manifest must contain a non-empty assets array');
}

const allowedTypes = new Map([
  ['.css', 'text/css; charset=utf-8'],
  ['.js', 'text/javascript; charset=utf-8'],
]);
const safePath = /^[A-Za-z0-9._/-]+$/;
const safeCache = /^public, max-age=\d+(?:, immutable)?$/;
const seenSources = new Set();
const seenKeys = new Set();

function validateRelative(value, label) {
  if (typeof value !== 'string' || !value || !safePath.test(value) || value.startsWith('/') || value.includes('\\')) {
    throw new Error(`Unsafe ${label}: ${JSON.stringify(value)}`);
  }
  if (value.split('/').some((part) => !part || part === '.' || part === '..')) {
    throw new Error(`Unsafe ${label}: ${JSON.stringify(value)}`);
  }
  return value;
}

for (const entry of document.assets) {
  if (!entry || typeof entry !== 'object' || Array.isArray(entry)) {
    throw new Error('Every site CDN asset entry must be an object');
  }
  const source = validateRelative(entry.source, 'source path');
  const r2Key = validateRelative(entry.r2Key, 'R2 key');
  if (/^pwa\/startup\/iphone-\d+x\d+-v\d+\.png$/.test(source)) {
    if (r2Key !== `images/${source}` || entry.contentType !== 'image/png') {
      throw new Error(`Invalid startup image mapping: ${source} -> ${r2Key}`);
    }
  } else {
    if (!r2Key.startsWith('static-js-css/')) {
      throw new Error(`Site code asset must stay under static-js-css/: ${r2Key}`);
    }
    const extension = [...allowedTypes.keys()].find((suffix) => source.endsWith(suffix));
    if (!extension || entry.contentType !== allowedTypes.get(extension)) {
      throw new Error(`Content type does not match code asset: ${source}`);
    }
  }
  if (typeof entry.cacheControl !== 'string' || !safeCache.test(entry.cacheControl)) {
    throw new Error(`Unsafe cache control for ${source}: ${JSON.stringify(entry.cacheControl)}`);
  }
  if (seenSources.has(source) || seenKeys.has(r2Key)) {
    throw new Error(`Duplicate site CDN asset mapping: ${source} -> ${r2Key}`);
  }
  seenSources.add(source);
  seenKeys.add(r2Key);
  process.stdout.write(`${source}\t${r2Key}\t${entry.contentType}\t${entry.cacheControl}\n`);
}
