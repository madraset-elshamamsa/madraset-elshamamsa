import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';

const dependabot = readFileSync('.github/dependabot.yml', 'utf8');
const ci = readFileSync('.github/workflows/ci.yml', 'utf8');
const dockerfile = readFileSync('Dockerfile', 'utf8');
const policy = readFileSync('docs/Platform/dependency-maintenance-policy.md', 'utf8');
const packageJson = JSON.parse(readFileSync('madraset-elshamamsa.com/package.json', 'utf8'));
const packageLock = JSON.parse(readFileSync('madraset-elshamamsa.com/package-lock.json', 'utf8'));

const occurrences = (text, pattern) => [...text.matchAll(pattern)].length;

test('Dependabot uses valid monthly schedules, update types, and cooldowns', () => {
  assert.equal(occurrences(dependabot, /package-ecosystem:/g), 4);
  assert.equal(occurrences(dependabot, /interval: monthly/g), 4);
  assert.equal(occurrences(dependabot, /time: "03:00"/g), 4);
  assert.equal(occurrences(dependabot, /timezone: Africa\/Cairo/g), 4);
  assert.doesNotMatch(dependabot, /^\s+day:/m);
  assert.doesNotMatch(dependabot, /semver:(?:patch|minor|major)/);
  assert.doesNotMatch(dependabot, /dependency-type: direct/);
  assert.equal(occurrences(dependabot, /dependency-name: "\*"/g), 4);
  assert.equal(occurrences(dependabot, /version-update:semver-patch/g), 4);
  assert.equal(occurrences(dependabot, /version-update:semver-minor/g), 4);
  assert.equal(occurrences(dependabot, /^\s+cooldown:/gm), 4);
  assert.equal(occurrences(dependabot, /default-days: 7/g), 2);
  assert.equal(occurrences(dependabot, /default-days: 14/g), 2);
  assert.equal(occurrences(dependabot, /semver-major-days: 30/g), 2);
  assert.equal(occurrences(dependabot, /semver-minor-days: 14/g), 2);
  assert.equal(occurrences(dependabot, /semver-patch-days: 7/g), 2);
});

test('npm exact pins match the root package-lock metadata', () => {
  const rootLock = packageLock.packages[''];

  for (const dependencyGroup of ['dependencies', 'devDependencies']) {
    assert.deepEqual(rootLock[dependencyGroup], packageJson[dependencyGroup]);
    for (const version of Object.values(packageJson[dependencyGroup])) {
      assert.match(version, /^\d+\.\d+\.\d+(?:[-+].+)?$/);
    }
  }
});

test('container and Python dependency checks validate immutable inputs', () => {
  assert.match(dockerfile, /^FROM php:\d+\.\d+\.\d+-apache@sha256:[a-f0-9]{64}$/m);
  assert.match(ci, /python -m pip install -r cdn\/scripts\/requirements\.txt/);
  assert.match(ci, /python -m pip check/);
  assert.doesNotMatch(ci, /--require-hashes[\s\S]*\|\|\s*pip install/);
  assert.match(ci, /docker compose pull vite ask-zico-contract-stub db phpmyadmin/);
  assert.match(ci, /docker compose build --pull web/);
});

test('policy describes the executable schedule and manual major discovery', () => {
  assert.match(policy, /\*\*first day of each month, at 03:00 Cairo time\*\*/);
  assert.doesNotMatch(policy, /first Tuesday/);
  assert.doesNotMatch(policy, /Dependabot may still open individual major PRs/);
  assert.match(policy, /npm outdated/);
  assert.match(policy, /Dependabot security updates.*repository setting/is);
});

test('Dependabot policy changes run the regression test job', () => {
  assert.ok(ci.includes('^\\.github/dependabot\\.yml$'));
  assert.match(ci, /node --test scripts\/ci\/test-\*\.mjs/);
});
