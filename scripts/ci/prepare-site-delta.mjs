#!/usr/bin/env node
import { execFileSync } from 'node:child_process';
import {
  copyFileSync,
  cpSync,
  existsSync,
  mkdirSync,
  readFileSync,
  writeFileSync,
} from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { isLocalPlaygroundPath } from './site-release-playground-excludes.mjs';
import { pwaIndexPath, validatePwaRelease, workerPath } from './pwa-release.mjs';

const SITE_PREFIX = 'madraset-elshamamsa.com/';
const EXCLUDED_EXTENSIONS = new Set([
  '.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg', '.mp4', '.mp3',
  '.pdf', '.zip', '.docx', '.xlsx', '.pptx', '.rar',
]);

function git(repoRoot, args) {
  return execFileSync('git', args, { cwd: repoRoot, encoding: 'utf8' });
}

function commitExists(repoRoot, sha) {
  if (!/^[0-9a-f]{40}$/i.test(sha)) return false;
  try {
    execFileSync('git', ['cat-file', '-e', `${sha}^{commit}`], {
      cwd: repoRoot,
      stdio: 'ignore',
    });
    return true;
  } catch {
    return false;
  }
}

function siteRelativePath(repoPath) {
  return repoPath.startsWith(SITE_PREFIX) ? repoPath.slice(SITE_PREFIX.length) : null;
}

function isDeployable(relativePath) {
  const normalized = relativePath.replaceAll('\\', '/');
  const parts = normalized.split('/');
  if (!normalized || normalized.startsWith('/') || parts.includes('..')) return false;
  if (isLocalPlaygroundPath(normalized)) return false;
  if (parts.some((part) => ['.git', '.github', 'node_modules', '__OLD__'].includes(part))) return false;
  if (parts[0] === 'build') return false;
  if (/^pwa\/versioned\//.test(normalized)) return false;
  if (['apple-touch-icon.webp', 'favicon-32x32.png'].includes(normalized)) return true;
  if (/^pwa\/install\/(home|learn)-(narrow|wide)-v[0-9]+\.png$/.test(normalized)) return true;
  if (/^pwa\/icons\/icon-maskable-(192|512)\.png$/.test(normalized)) return true;
  if (normalized === 'elearning/assets/avatars/egyptian-children-v1.webp') return true;
  if (/^elearning\/assets\/journeys\/coptic-primary-1-2\/[^/]+\.webp$/.test(normalized)) return true;
  if (/^elearning\/assets\/priesthood-intro\/(mystery|ordination|patriarchs|tabernacle)\.webp$/.test(normalized)) return true;
  return !EXCLUDED_EXTENSIONS.has(path.posix.extname(normalized).toLowerCase());
}

function parseDiff(repoRoot, baseSha, targetSha) {
  const fields = git(repoRoot, [
    'diff', '--name-status', '-z', '--find-renames', baseSha, targetSha, '--', SITE_PREFIX,
  ]).split('\0');
  fields.pop();

  const uploads = new Set();
  const deletions = new Set();
  for (let index = 0; index < fields.length;) {
    const status = fields[index++];
    if (/^[RC]/.test(status)) {
      const oldPath = siteRelativePath(fields[index++]);
      const newPath = siteRelativePath(fields[index++]);
      if (status.startsWith('R') && oldPath && isDeployable(oldPath)) deletions.add(oldPath);
      if (newPath && isDeployable(newPath)) uploads.add(newPath);
      continue;
    }

    const relativePath = siteRelativePath(fields[index++]);
    if (!relativePath || !isDeployable(relativePath)) continue;
    if (status === 'D') deletions.add(relativePath);
    else if (/^[AMT]/.test(status)) uploads.add(relativePath);
  }
  return { uploads, deletions };
}

function copyReleaseFile(releaseDir, deltaDir, relativePath) {
  const source = path.join(releaseDir, ...relativePath.split('/'));
  if (!existsSync(source)) throw new Error(`Missing required release file: ${relativePath}`);
  const target = path.join(deltaDir, ...relativePath.split('/'));
  mkdirSync(path.dirname(target), { recursive: true });
  copyFileSync(source, target);
  return true;
}

export function prepareSiteDelta({
  repoRoot,
  baseSha,
  targetSha,
  releaseDir,
  deltaDir,
  deletionsPath,
  pendingShas = [],
}) {
  if (!commitExists(repoRoot, targetSha)) {
    throw new Error(`Target commit is unavailable: ${targetSha}`);
  }
  mkdirSync(path.dirname(deletionsPath), { recursive: true });
  const pwa = validatePwaRelease(releaseDir);
  const knownBase = commitExists(repoRoot, baseSha);
  const uploads = new Set();
  const deletions = new Set();
  const possibleBases = new Set([...(knownBase ? [baseSha] : []), ...pendingShas]);
  for (const possibleBase of possibleBases) {
    if (!commitExists(repoRoot, possibleBase)) throw new Error(`Pending deployment commit is unavailable: ${possibleBase}`);
    const diff = parseDiff(repoRoot, possibleBase, targetSha);
    for (const file of diff.uploads) uploads.add(file);
    for (const file of diff.deletions) if (!existsSync(path.join(releaseDir, file))) deletions.add(file);
  }

  if (!knownBase) {
    cpSync(releaseDir, deltaDir, {
      recursive: true,
      filter: source => path.relative(releaseDir, source).split(path.sep).join('/') !== pwaIndexPath
    });
    writeFileSync(deletionsPath, `${JSON.stringify([...deletions].sort(), null, 2)}\n`);
    return { mode: 'full', uploadCount: null, deleteCount: deletions.size };
  }

  mkdirSync(deltaDir, { recursive: true });
  uploads.add('build/manifest.json');
  if (pwa) {
    uploads.add('.htaccess');
    for (const entry of [pwa.worker, ...pwa.dependencies, ...pwa.retained]) {
      uploads.add(entry.path);
      deletions.delete(entry.path);
    }
    deletions.delete(workerPath);
  }
  let uploadCount = 0;
  for (const relativePath of [...uploads].sort()) {
    if (copyReleaseFile(releaseDir, deltaDir, relativePath)) uploadCount += 1;
  }
  const sortedDeletions = [...deletions].sort();
  writeFileSync(deletionsPath, `${JSON.stringify(sortedDeletions, null, 2)}\n`);
  return { mode: 'incremental', uploadCount, deleteCount: sortedDeletions.length };
}

const isMain = process.argv[1]
  && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url);

if (isMain) {
  const [markerPath, targetSha, releaseDir, deltaDir, deletionsPath, pendingPath] = process.argv.slice(2);
  if (!markerPath || !targetSha || !releaseDir || !deltaDir || !deletionsPath) {
    throw new Error('Usage: prepare-site-delta.mjs <marker-file> <target-sha> <release-dir> <delta-dir> <deletions-json>');
  }
  const baseSha = existsSync(markerPath) ? readFileSync(markerPath, 'utf8').trim() : '';
  const pendingShas = pendingPath ? readFileSync(pendingPath, 'utf8').split(/\r?\n/).filter(Boolean) : [];
  const result = prepareSiteDelta({
    repoRoot: process.cwd(),
    baseSha,
    targetSha,
    releaseDir,
    deltaDir,
    deletionsPath,
    pendingShas,
  });
  process.stdout.write(`${JSON.stringify(result)}\n`);
}
