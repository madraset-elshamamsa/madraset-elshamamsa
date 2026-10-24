import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { existsSync, mkdirSync, mkdtempSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import test from 'node:test';

import { prepareSiteDelta } from './prepare-site-delta.mjs';

function git(repo, ...args) {
  return execFileSync('git', args, { cwd: repo, encoding: 'utf8' }).trim();
}

function write(repo, relativePath, content) {
  const target = path.join(repo, relativePath);
  mkdirSync(path.dirname(target), { recursive: true });
  writeFileSync(target, content);
}

function createFixture() {
  const root = mkdtempSync(path.join(tmpdir(), 'site-delta-'));
  git(root, 'init');
  git(root, 'config', 'user.email', 'ci@example.test');
  git(root, 'config', 'user.name', 'CI Test');

  write(root, 'madraset-elshamamsa.com/unchanged.php', 'unchanged');
  write(root, 'madraset-elshamamsa.com/modified.php', 'before');
  write(root, 'madraset-elshamamsa.com/removed.php', 'remove me');
  write(root, 'madraset-elshamamsa.com/old-name.php', 'rename me');
  write(root, 'madraset-elshamamsa.com/removed-image.jpg', 'not deployed');
  git(root, 'add', '.');
  git(root, 'commit', '-m', 'base');
  const baseSha = git(root, 'rev-parse', 'HEAD');

  write(root, 'madraset-elshamamsa.com/modified.php', 'after');
  rmSync(path.join(root, 'madraset-elshamamsa.com/removed.php'));
  rmSync(path.join(root, 'madraset-elshamamsa.com/removed-image.jpg'));
  git(root, 'mv', 'madraset-elshamamsa.com/old-name.php', 'madraset-elshamamsa.com/new-name.php');
  write(root, 'madraset-elshamamsa.com/added.php', 'added');
  write(root, 'madraset-elshamamsa.com/elearning/assets/avatars/egyptian-children-v1.webp', 'learner portraits');
  write(root, 'madraset-elshamamsa.com/elearning/assets/avatars/unrelated.webp', 'excluded portraits');
  write(root, 'madraset-elshamamsa.com/elearning/assets/journeys/coptic-primary-1-2/world-day-v2.webp', 'pilot art');
  write(root, 'madraset-elshamamsa.com/elearning/assets/journeys/other/world.webp', 'excluded art');
  write(root, 'docs/operations.md', 'workflow-only change');
  git(root, 'add', '-A');
  git(root, 'commit', '-m', 'target');
  const targetSha = git(root, 'rev-parse', 'HEAD');

  const releaseDir = path.join(root, 'release', 'site');
  write(releaseDir, 'unchanged.php', 'unchanged');
  write(releaseDir, 'modified.php', 'after');
  write(releaseDir, 'new-name.php', 'rename me');
  write(releaseDir, 'added.php', 'added');
  write(releaseDir, 'elearning/assets/avatars/egyptian-children-v1.webp', 'learner portraits');
  write(releaseDir, 'elearning/assets/avatars/unrelated.webp', 'excluded portraits');
  write(releaseDir, 'elearning/assets/journeys/coptic-primary-1-2/world-day-v2.webp', 'pilot art');
  write(releaseDir, 'elearning/assets/journeys/other/world.webp', 'excluded art');
  write(releaseDir, 'build/manifest.json', '{}');

  return { root, baseSha, targetSha, releaseDir };
}

test('prepares only changed deployable files and explicit tracked deletions', () => {
  const fixture = createFixture();
  const deltaDir = path.join(fixture.root, 'release', 'delta');
  const deletionsPath = path.join(fixture.root, 'release', 'deletions.json');

  const result = prepareSiteDelta({
    repoRoot: fixture.root,
    baseSha: fixture.baseSha,
    targetSha: fixture.targetSha,
    releaseDir: fixture.releaseDir,
    deltaDir,
    deletionsPath,
  });

  assert.equal(result.mode, 'incremental');
  assert.equal(readFileSync(path.join(deltaDir, 'modified.php'), 'utf8'), 'after');
  assert.equal(readFileSync(path.join(deltaDir, 'new-name.php'), 'utf8'), 'rename me');
  assert.equal(readFileSync(path.join(deltaDir, 'added.php'), 'utf8'), 'added');
  assert.equal(readFileSync(path.join(deltaDir, 'elearning/assets/avatars/egyptian-children-v1.webp'), 'utf8'), 'learner portraits');
  assert.equal(existsSync(path.join(deltaDir, 'elearning/assets/avatars/unrelated.webp')), false);
  assert.ok(existsSync(path.join(deltaDir, 'build', 'manifest.json')));
  assert.equal(existsSync(path.join(deltaDir, 'unchanged.php')), false);
  assert.equal(readFileSync(path.join(deltaDir, 'elearning/assets/journeys/coptic-primary-1-2/world-day-v2.webp'), 'utf8'), 'pilot art');
  assert.equal(existsSync(path.join(deltaDir, 'elearning/assets/journeys/other/world.webp')), false);
  assert.deepEqual(JSON.parse(readFileSync(deletionsPath, 'utf8')), [
    'old-name.php',
    'removed.php',
  ]);
});

test('falls back to a full release when the remote marker is unavailable', () => {
  const fixture = createFixture();
  const deltaDir = path.join(fixture.root, 'release', 'full-fallback');
  const deletionsPath = path.join(fixture.root, 'release', 'fallback-deletions.json');

  const result = prepareSiteDelta({
    repoRoot: fixture.root,
    baseSha: '',
    targetSha: fixture.targetSha,
    releaseDir: fixture.releaseDir,
    deltaDir,
    deletionsPath,
  });

  assert.equal(result.mode, 'full');
  assert.ok(existsSync(path.join(deltaDir, 'unchanged.php')));
  assert.ok(existsSync(path.join(deltaDir, 'modified.php')));
  assert.deepEqual(JSON.parse(readFileSync(deletionsPath, 'utf8')), []);
});
