import { execFileSync, spawnSync } from 'node:child_process';
import { appendFileSync, existsSync, lstatSync, readFileSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { validateSiteRelease } from './validate-site-release.mjs';
import { preparePushOnlyWorker, validatePwaRelease, workerPath } from './pwa-release.mjs';

// Last confirmed deployment produced before hidden-file artifact packaging was fixed.
// Only ancestors of this immutable commit qualify for historical reconstruction.
const LAST_LEGACY_COMMIT = '1c7d16ea0574bb4fb3aa171f93622fc24332e268';
const CONFIG_PATH = 'madraset-elshamamsa.com/.htaccess';

export function prepareRetainedSiteRelease({ repoRoot, targetSha, releaseDir, prepareWorker = false, pushOnly = false }) {
  if (!/^[0-9a-f]{40}$/i.test(targetSha)) throw new Error('Release target must be a full commit SHA');
  if (!lstatSync(releaseDir).isDirectory()) throw new Error('Release must be a directory');
  const configPath = path.join(releaseDir, '.htaccess');
  let missing = false;
  try { lstatSync(configPath); }
  catch (error) { if (error.code !== 'ENOENT') throw error; missing = true; }
  if (missing) {
    const ancestry = spawnSync('git', ['merge-base', '--is-ancestor', targetSha, LAST_LEGACY_COMMIT], { cwd: repoRoot });
    if (ancestry.error) throw ancestry.error;
    if (ancestry.status !== 0) throw new Error('Missing .htaccess in a post-legacy release or unavailable Git history');
    const entry = execFileSync('git', ['ls-tree', targetSha, '--', CONFIG_PATH], { cwd: repoRoot, encoding: 'utf8' });
    if (!/^100(644|755) blob [0-9a-f]+\tmadraset-elshamamsa\.com\/\.htaccess\r?\n?$/.test(entry)) {
      throw new Error('Historical .htaccess must be a regular tracked file');
    }
    const config = execFileSync('git', ['show', `${targetSha}:${CONFIG_PATH}`], { cwd: repoRoot });
    // Never replace artifact contents or follow an existing link.
    writeFileSync(configPath, config, { flag: 'wx' });
  }
  validateSiteRelease(releaseDir);
  if (prepareWorker) {
    const tracked = gitPath => execFileSync('git', ['ls-tree', targetSha, '--', gitPath], { cwd: repoRoot, encoding: 'utf8' });
    const expectsPwa = Boolean(tracked('madraset-elshamamsa.com/scripts/build-pwa.mjs').trim());
    const inventory = validatePwaRelease(releaseDir, expectsPwa);
    if (!inventory || pushOnly) {
      let bootstrap;
      if (!inventory) {
        const gitPath = `madraset-elshamamsa.com/${workerPath}`;
        if (!/^100(644|755) blob [0-9a-f]+\t/.test(tracked(gitPath))) throw new Error('Legacy push bootstrap is unavailable');
        bootstrap = execFileSync('git', ['show', `${targetSha}:${gitPath}`], { cwd: repoRoot, encoding: 'utf8' });
        const archivedPath = path.join(releaseDir, workerPath);
        if (existsSync(archivedPath) && readFileSync(archivedPath, 'utf8').trim() !== bootstrap.trim()) {
          throw new Error('Legacy push bootstrap does not match Git');
        }
      }
      preparePushOnlyWorker(releaseDir, inventory, bootstrap);
      if (!inventory) {
        const currentConfig = readFileSync(path.join(repoRoot, CONFIG_PATH), 'utf8');
        const workerHeaders = /^<Files "OneSignalSDKWorker\.js">[\s\S]+?^<\/Files>$/m.exec(currentConfig)?.[0];
        if (!workerHeaders) throw new Error('Missing worker response headers for legacy rollback');
        appendFileSync(configPath, `\n${workerHeaders}\n`);
      }
      validatePwaRelease(releaseDir, true);
    }
  }
  return { reconstructed: missing };
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  const [targetSha, releaseDir, mode = 'combined'] = process.argv.slice(2);
  if (!targetSha || !releaseDir || !['combined', 'push-only'].includes(mode)) {
    throw new Error('Usage: prepare-retained-site-release.mjs <target-sha> <release-dir> [combined|push-only]');
  }
  const result = prepareRetainedSiteRelease({
    repoRoot: process.cwd(), targetSha, releaseDir, prepareWorker: true, pushOnly: mode === 'push-only'
  });
  process.stdout.write(`${JSON.stringify(result)}\n`);
}
