import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';

test('reusable deployment reads state, uploads a delta, smokes, then advances state', () => {
  const workflow = readFileSync('.github/workflows/deploy-release.yml', 'utf8');
  const checkout = workflow.indexOf('actions/checkout@');
  const fullHistory = workflow.indexOf('fetch-depth: 0', checkout);
  const readMarker = workflow.indexOf('read-site-deployment-marker.sh');
  const prepareDelta = workflow.indexOf('prepare-site-delta.mjs');
  const deployDelta = workflow.indexOf('deploy-site-sftp.sh release/site-delta release/deletions.json');
  const verifyManifest = workflow.indexOf('verify-site-manifest-sftp.sh release/site/build/manifest.json');
  const smoke = workflow.indexOf('smoke-check.sh');
  const markSuccessful = workflow.indexOf('mark-site-deployed-sftp.sh');

  for (const [name, position] of Object.entries({
    checkout,
    fullHistory,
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
  assert.ok(fullHistory < readMarker);
  assert.ok(readMarker < prepareDelta);
  assert.ok(prepareDelta < deployDelta);
  assert.ok(deployDelta < verifyManifest);
  assert.ok(verifyManifest < smoke);
  assert.ok(smoke < markSuccessful);
  assert.match(workflow, /smoke-check\.sh release\/site\/build\/manifest\.json/);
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
