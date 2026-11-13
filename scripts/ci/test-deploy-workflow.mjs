import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';

test('release includes only approved artwork and iPhone startup images', () => {
  const script = readFileSync('scripts/ci/prepare-site-release.sh', 'utf8');
  const pilotInclude = "--include '/elearning/assets/journeys/coptic-primary-1-2/*.webp'";
  assert.ok(script.includes(pilotInclude), 'pilot artwork must be packaged');
  assert.ok(script.indexOf(pilotInclude) < script.indexOf("--exclude '**/*.webp'"));
  assert.match(script, /--exclude '\*\*\/\*\.png'/);
  const avatarInclude = "--include '/elearning/assets/avatars/egyptian-children-v1.webp'";
  assert.ok(script.includes(avatarInclude), 'learner portraits must be packaged');
  assert.ok(script.indexOf(avatarInclude) < script.indexOf("--exclude '**/*.webp'"));
  const startupInclude = "--include '/pwa/startup/iphone-*-v*.png'";
  assert.ok(script.includes(startupInclude), 'startup images must be packaged for the CDN');
  assert.ok(script.indexOf(startupInclude) < script.indexOf("--exclude '**/*.png'"));
  const priesthoodIncludes = ['mystery', 'ordination', 'patriarchs', 'tabernacle']
    .map(name => `--include '/elearning/assets/priesthood-intro/${name}.webp'`);
  for (const include of priesthoodIncludes) {
    assert.ok(script.includes(include), `${include} must be packaged`);
    assert.ok(script.indexOf(include) < script.indexOf("--exclude '**/*.webp'"));
  }
  assert.equal((script.match(/--include /g) || []).length, 3 + priesthoodIncludes.length, 'do not broaden media inclusion');
});

test('reusable deployment reads state, uploads a delta, smokes, then advances state', () => {
  const workflow = readFileSync('.github/workflows/deploy-release.yml', 'utf8');
  const checkout = workflow.indexOf('actions/checkout@');
  const fullHistory = workflow.indexOf('fetch-depth: 0', checkout);
  const dryRunPageAssets = workflow.indexOf('upload-site-cdn-assets.sh release/site --dry-run');
  const uploadPageAssets = workflow.indexOf('upload-site-cdn-assets.sh release/site', dryRunPageAssets + 1);
  const readMarker = workflow.indexOf('read-site-deployment-marker.sh');
  const prepareDelta = workflow.indexOf('prepare-site-delta.mjs');
  const deployDelta = workflow.indexOf('deploy-site-sftp.sh release/site-delta release/deletions.json');
  const verifyManifest = workflow.indexOf('verify-site-manifest-sftp.sh release/site/build/manifest.json');
  const smoke = workflow.indexOf('smoke-check.sh');
  const markSuccessful = workflow.indexOf('mark-site-deployed-sftp.sh');

  for (const [name, position] of Object.entries({
    checkout,
    fullHistory,
    dryRunPageAssets,
    uploadPageAssets,
    readMarker,
    prepareDelta,
    deployDelta,
    verifyManifest,
    smoke,
    markSuccessful,
  })) {
    assert.notEqual(position, -1, `Missing workflow operation: ${name}`);
  }
  assert.ok(checkout < fullHistory);
  assert.ok(fullHistory < dryRunPageAssets);
  assert.ok(dryRunPageAssets < uploadPageAssets);
  assert.ok(fullHistory < uploadPageAssets);
  assert.ok(uploadPageAssets < readMarker);
  assert.ok(fullHistory < readMarker);
  assert.ok(readMarker < prepareDelta);
  assert.ok(prepareDelta < deployDelta);
  assert.ok(deployDelta < verifyManifest);
  assert.ok(verifyManifest < smoke);
  assert.ok(smoke < markSuccessful);
  assert.match(workflow, /smoke-check\.sh release\/site\/build\/manifest\.json release\/site/);
});

test('rollback uses current deployment scripts while targeting retained old artifacts', () => {
  const workflow = readFileSync('.github/workflows/deploy-release.yml', 'utf8');
  assert.doesNotMatch(workflow, /ref:\s*\$\{\{\s*inputs\.commit_sha\s*\}\}/);
  assert.match(workflow, /prepare-site-delta\.mjs[\s\S]*inputs\.commit_sha/);
});

test('pull request CI runs deployment script regression tests', () => {
  const workflow = readFileSync('.github/workflows/ci.yml', 'utf8');
  assert.match(workflow, /deployment:\s*\$\{\{\s*steps\.classify\.outputs\.deployment/);
  assert.match(workflow, /node --test scripts\/ci\/test-\*\.mjs/);
  assert.match(workflow, /for test_file in scripts\/ci\/test-\*\.sh/);
  assert.match(workflow, /bash -n/);
});
