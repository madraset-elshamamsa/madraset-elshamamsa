import { readFileSync } from 'node:fs';

// The leading slash anchors these literal paths to the site root in rsync.
const playgroundPaths = new Set(
  readFileSync(new URL('./site-release-playground-excludes.txt', import.meta.url), 'utf8')
    .split(/\r?\n/)
    .filter(Boolean)
    .map((entry) => entry.slice(1)),
);

export function isLocalPlaygroundPath(relativePath) {
  return playgroundPaths.has(relativePath) ||
    /^(?:test-results|playwright-report)(?:\/|$)/.test(relativePath);
}
