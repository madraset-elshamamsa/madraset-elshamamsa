import { execFileSync, spawnSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { constants, copyFileSync, existsSync, lstatSync, mkdirSync, readFileSync, readdirSync, realpathSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { validateSiteRelease } from './validate-site-release.mjs';

// Last confirmed deployment produced before hidden-file artifact packaging was fixed.
// Only ancestors of this immutable commit qualify for historical reconstruction.
const LAST_LEGACY_COMMIT = '1c7d16ea0574bb4fb3aa171f93622fc24332e268';
const CONFIG_PATH = 'madraset-elshamamsa.com/.htaccess';
// Reviewed extracted site/build inventories. Keep each exception tied to an exact pair.
const TEST_COMPATIBILITY_INVENTORIES = new Map([
  // Production run 40916830550.
  ['201ac9ff9c4764f14ef8bd7e86360cc287ba3390', 'b8d8d8ef5677e160d1010dab31fdfb7d93ab4198a7e0e8ba6f6be617399a8175'],
  // Production run 42074647308.
  ['4e9d96c14f577d4d6cbdc4ede5c819badb0df804', 'f3d03d48702daf1ef6a4f22ab4f5fac06d6c0e7288f9fa4f94549e04631a030d'],
  // Production run 42385280872.
  ['2687c637e07e891c7b4ad6aaad59fac342e2dc79', '160be7996196ccd68c48d879e97b0e4d28c51286f01c689ad50f30a7d4e5d2ed'],
]);
const hash = bytes => createHash('sha256').update(bytes).digest('hex');
const inventoryHash = value => hash(`${JSON.stringify(value, null, 2)}\n`);
const isRootTest = relative => relative === 'tests' || relative.startsWith('tests/');

function inventory(root) {
  const rootStat = lstatSync(root);
  if (rootStat.isSymbolicLink() || !rootStat.isDirectory()) throw new Error('Release input must be a regular directory, not a link');
  const directories = [];
  const files = [];
  function visit(prefix = '') {
    for (const name of readdirSync(path.join(root, prefix)).sort()) {
      const relative = prefix ? `${prefix}/${name}` : name;
      const stat = lstatSync(path.join(root, relative));
      if (stat.isSymbolicLink()) throw new Error(`Unsupported release link: ${relative}`);
      if (stat.isDirectory()) { directories.push(relative); visit(relative); }
      else if (stat.isFile()) files.push({ path: relative, bytes: stat.size, sha256: hash(readFileSync(path.join(root, relative))) });
      else throw new Error(`Unsupported release entry: ${relative}`);
    }
  }
  visit();
  return { directories: directories.sort(), files: files.sort((a, b) => a.path < b.path ? -1 : a.path > b.path ? 1 : 0) };
}

// Resolve existing ancestors too: a parent junction must not hide input/output overlap.
function canonicalPath(target) {
  const absolute = path.resolve(target);
  if (existsSync(absolute)) return realpathSync(absolute);
  const parent = path.dirname(absolute);
  if (parent === absolute) throw new Error('Cannot resolve output directory');
  return path.join(canonicalPath(parent), path.basename(absolute));
}

function overlaps(left, right) {
  if (process.platform === 'win32') { left = left.toLowerCase(); right = right.toLowerCase(); }
  const relative = path.relative(left, right);
  return relative === '' || (!relative.startsWith(`..${path.sep}`) && relative !== '..' && !path.isAbsolute(relative));
}

export function prepareRetainedSiteRelease({ repoRoot, targetSha, releaseDir, buildDir, outputDir }) {
  if (!/^[0-9a-f]{40}$/i.test(targetSha)) throw new Error('Release target must be a full commit SHA');
  if (!releaseDir || !buildDir || !outputDir) throw new Error('Separate site input, paired build and output directories are required');
  const originals = { site: inventory(releaseDir), build: inventory(buildDir) };
  const roots = [releaseDir, buildDir, outputDir].map(canonicalPath);
  for (let i = 0; i < roots.length; i += 1) {
    for (let j = i + 1; j < roots.length; j += 1) {
      if (overlaps(roots[i], roots[j]) || overlaps(roots[j], roots[i])) throw new Error('Release directories must be separate and must not overlap');
    }
  }
  // lstat also rejects a dangling output symlink, unlike existsSync.
  try { lstatSync(outputDir); throw new Error('Output directory already exists'); }
  catch (error) { if (error.code !== 'ENOENT') throw error; }

  const originalInventorySha256 = inventoryHash(originals);
  const hasTests = [...originals.site.directories, ...originals.site.files.map(file => file.path)].some(isRootTest);
  if (hasTests) {
    const reviewedInventory = TEST_COMPATIBILITY_INVENTORIES.get(targetSha);
    if (!reviewedInventory) throw new Error('Root tests require an explicitly reviewed historical target');
    if (originalInventorySha256 !== reviewedInventory) throw new Error('Historical paired artifact inventory does not match the reviewed recovery release');
  }
  const expected = {
    directories: originals.site.directories.filter(relative => !isRootTest(relative)),
    files: originals.site.files.filter(file => !isRootTest(file.path)),
  };
  const manifest = readFileSync(path.join(releaseDir, 'build/manifest.json'));
  if (!manifest.equals(readFileSync(path.join(buildDir, 'manifest.json')))) throw new Error('Paired site/build manifests differ');

  const missing = !originals.site.files.some(file => file.path === '.htaccess');
  let config;
  if (missing) {
    const ancestry = spawnSync('git', ['merge-base', '--is-ancestor', targetSha, LAST_LEGACY_COMMIT], { cwd: repoRoot });
    if (ancestry.error) throw ancestry.error;
    if (ancestry.status !== 0) throw new Error('Missing .htaccess in a post-legacy release or unavailable Git history');
    const entry = execFileSync('git', ['ls-tree', targetSha, '--', CONFIG_PATH], { cwd: repoRoot, encoding: 'utf8' });
    if (!/^100(644|755) blob [0-9a-f]+\tmadraset-elshamamsa\.com\/\.htaccess\r?\n?$/.test(entry)) {
      throw new Error('Historical .htaccess must be a regular tracked file');
    }
    config = execFileSync('git', ['show', `${targetSha}:${CONFIG_PATH}`], { cwd: repoRoot });
    expected.files.push({ path: '.htaccess', bytes: config.length, sha256: hash(config) });
    expected.files.sort((a, b) => a.path < b.path ? -1 : a.path > b.path ? 1 : 0);
  }

  mkdirSync(path.dirname(outputDir), { recursive: true });
  mkdirSync(outputDir); // Never merge into or overwrite an earlier preparation.
  for (const directory of expected.directories) mkdirSync(path.join(outputDir, directory), { recursive: true });
  for (const file of expected.files) {
    if (missing && file.path === '.htaccess') continue;
    mkdirSync(path.dirname(path.join(outputDir, file.path)), { recursive: true });
    copyFileSync(path.join(releaseDir, file.path), path.join(outputDir, file.path), constants.COPYFILE_EXCL);
  }
  if (missing) {
    const configPath = path.join(outputDir, '.htaccess');
    writeFileSync(configPath, config, { flag: 'wx' });
  }
  validateSiteRelease(outputDir);
  const derived = inventory(outputDir);
  if (inventoryHash(derived) !== inventoryHash(expected)) throw new Error('Derived release differs from expected source bytes');
  if (inventoryHash({ site: inventory(releaseDir), build: inventory(buildDir) }) !== originalInventorySha256) {
    throw new Error('Original artifacts changed during preparation');
  }
  return {
    reconstructed: missing,
    omittedTestFiles: originals.site.files.length - expected.files.length + (missing ? 1 : 0),
    originalInventorySha256,
    derivedInventorySha256: inventoryHash(derived),
  };
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  const [targetSha, releaseDir, buildDir, outputDir] = process.argv.slice(2);
  if (process.argv.length !== 6) throw new Error('Usage: prepare-retained-site-release.mjs <target-sha> <original-site-dir> <build-dir> <output-site-dir>');
  const result = prepareRetainedSiteRelease({ repoRoot: process.cwd(), targetSha, releaseDir, buildDir, outputDir });
  process.stdout.write(`${JSON.stringify(result)}\n`);
}
