#!/usr/bin/env node
import { readFileSync } from 'node:fs';

const manifestPath = process.argv[2];
if (!manifestPath) throw new Error('Usage: list-vite-manifest-assets.mjs <manifest-json>');
const manifest = JSON.parse(readFileSync(manifestPath, 'utf8'));
const assets = [...new Set(
  Object.values(manifest)
    .flatMap((entry) => [entry.file, ...(entry.css ?? []), ...(entry.assets ?? [])])
    .filter(Boolean),
)].sort();
if (!assets.length) throw new Error('The deployed Vite manifest has no assets.');
for (const asset of assets) {
  if (typeof asset !== 'string' || asset.startsWith('/') || asset.includes('..')) {
    throw new Error(`Unsafe asset path in deployed manifest: ${asset}`);
  }
  process.stdout.write(`${asset}\n`);
}
