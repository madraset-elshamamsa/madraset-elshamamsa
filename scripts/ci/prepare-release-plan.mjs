import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { execFileSync } from 'node:child_process';
import { existsSync, lstatSync, mkdirSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { prepareRetainedSiteRelease } from './prepare-retained-site-release.mjs';
import { prepareSiteDelta } from './prepare-site-delta.mjs';

export const sha256 = bytes => createHash('sha256').update(bytes).digest('hex');
export function canonical(value) {
  const sorted = item => Array.isArray(item) ? item.map(sorted) : item && typeof item === 'object'
    ? Object.fromEntries(Object.keys(item).sort().map(key => [key, sorted(item[key])])) : item;
  return `${JSON.stringify(sorted(value), null, 2)}\n`;
}
const fullSha = value => typeof value === 'string' && /^[0-9a-f]{40}$/.test(value);
export function runId(value) {
  assert(/^[1-9][0-9]*$/.test(String(value)) && Number.isSafeInteger(Number(value)), 'A positive numeric run/artifact ID is required');
  return String(value);
}
export function writeJson(file, value) { writeFileSync(file, canonical(value), { flag: 'wx' }); }
export const readJson = file => JSON.parse(readFileSync(file, 'utf8'));
export function repositoryName(value = process.env.GITHUB_REPOSITORY) {
  assert(typeof value === 'string' && /^[A-Za-z0-9_.-]+\/[A-Za-z0-9_.-]+$/.test(value), 'Invalid repository identity');
  return value;
}

export function checkRun(run, repository, workflowPaths) {
  assert(run.repository?.full_name === repository && run.head_repository?.full_name === repository, 'Foreign workflow repository');
  assert(run.status === 'completed' && run.conclusion === 'success', 'Workflow must have completed successfully');
  assert(run.head_branch === 'main' && fullSha(run.head_sha), 'Only trusted main workflow runs are eligible');
  assert(workflowPaths.includes(run.path), 'Unexpected source workflow');
  assert(Number.isSafeInteger(run.run_attempt) && run.run_attempt > 0, 'Invalid workflow attempt');
  runId(run.id);
}

export function artifactIdentity(artifact, run, name) {
  assert(artifact && artifact.name === name, 'Required artifact is missing');
  assert(artifact.expired === false && Date.parse(artifact.expires_at) > Date.now(), 'Artifact is expired');
  assert(/^sha256:[0-9a-f]{64}$/.test(artifact.digest || ''), 'Artifact digest is missing or invalid');
  assert(String(artifact.workflow_run?.id) === String(run.id) && artifact.workflow_run?.head_sha === run.head_sha, 'Artifact provenance differs from its workflow');
  return { id: runId(artifact.id), name, digest: artifact.digest, expiresAt: artifact.expires_at };
}
export function selectArtifact(artifacts, run, name) {
  const matching = artifacts.filter(artifact => artifact.name === name);
  assert(matching.length === 1, 'Missing or ambiguous artifact identity');
  return artifactIdentity(matching[0], run, name);
}

export function validateDeploymentRecord({ run, artifact, record, repository, source }) {
  checkRun(run, repository, ['.github/workflows/release.yml', '.github/workflows/rollback.yml']);
  assert(run.event === 'workflow_dispatch', 'Deployment record must come from manual promotion');
  assert(record.version === 1 && record.repository === repository && record.sourceRunId === source.sourceRunId
    && record.sourceAttempt === source.sourceAttempt && record.targetSha === source.targetSha
    && /^[0-9a-f]{64}$/.test(record.approvedPlanSha256), 'Deployment record does not prove the selected release');
  for (const name of ['siteArtifact', 'buildArtifact']) {
    assert(record[name]?.id === source[name].id && record[name]?.digest === source[name].digest, 'Deployment record proves different artifact bytes');
  }
  return { kind: 'promotion', runId: String(run.id), attempt: run.run_attempt, artifact, record };
}

export function validateSourceRun({ repository, run, artifacts, targetSha, intent, jobs = [], priorDeployment = null }) {
  repositoryName(repository);
  checkRun(run, repository, ['.github/workflows/deploy.yml']);
  assert(run.event === 'push' && run.head_sha === targetSha && fullSha(targetSha), 'Source must be a matching main push build');
  assert(['release', 'rollback'].includes(intent), 'Invalid release intent');
  if (intent === 'rollback') {
    const historical = jobs.some(job => /^(?:deploy \/ )?Deploy to protected production$/.test(job.name)
      && job.status === 'completed' && job.conclusion === 'success');
    if (historical) priorDeployment = { kind: 'historical', runId: String(run.id), attempt: run.run_attempt };
    assert(priorDeployment?.kind === 'historical' || priorDeployment?.kind === 'promotion', 'Rollback requires actual successful deployment evidence, not build success');
    if (priorDeployment.kind === 'promotion') {
      assert(priorDeployment.record?.sourceRunId === String(run.id) && priorDeployment.record?.targetSha === targetSha, 'Rollback deployment evidence targets a different release');
    }
  } else {
    assert(priorDeployment === null, 'Normal releases do not accept rollback evidence');
  }
  return {
    repository, sourceRunId: String(run.id), sourceAttempt: run.run_attempt, targetSha, intent, priorDeployment,
    siteArtifact: selectArtifact(artifacts, run, `site-release-${targetSha}`),
    buildArtifact: selectArtifact(artifacts, run, `vite-build-${targetSha}`),
  };
}

export function api(endpoint, paginate = false) {
  const args = ['api', endpoint];
  if (paginate) args.push('--paginate', '--slurp');
  return JSON.parse(execFileSync('gh', args, { encoding: 'utf8', maxBuffer: 32 * 1024 * 1024 }));
}
export const apiRows = (endpoint, key) => api(endpoint, true).flatMap(page => page[key]);
export function verifyArchiveDigest(bytes, digest) {
  assert(/^sha256:[0-9a-f]{64}$/.test(digest || ''), 'Invalid archive digest');
  assert(`sha256:${sha256(bytes)}` === digest, 'Artifact archive digest mismatch');
}

// Extract regular files/directories only, with exclusive writes and no traversal.
// Keep ZIP parsing in Python's standard library; never execute archive contents.
export function extractArchive(archive, outputDir) {
  const python = process.platform === 'win32' ? 'python' : 'python3';
  // Isolated mode ignores PYTHONOPTIMIZE/PYTHONPATH; archive checks cannot be disabled by the environment.
  execFileSync(python, ['-I', '-c', String.raw`
import os, pathlib, stat, sys, zipfile
archive, target = sys.argv[1:]
root = pathlib.Path(target)
assert not root.exists() and not root.is_symlink(), 'Archive output already exists'
with zipfile.ZipFile(archive) as z:
    seen = set()
    entries = z.infolist()
    assert sum(x.file_size for x in entries) <= 1024*1024*1024, 'Artifact expands beyond 1 GiB'
    for entry in entries:
        # On Windows ZipInfo normalizes backslashes and truncates NULs in filename.
        # Validate orig_filename before those transformations can hide unsafe input.
        name = entry.orig_filename.rstrip('/')
        parts = name.split('/')
        assert name and not name.startswith('/') and not any(c in name for c in '\\:\x00\r\n'), 'Unsafe archive path'
        assert all(p not in ('', '.', '..') for p in parts), 'Unsafe archive traversal'
        key = name.casefold() if os.name == 'nt' else name
        assert key not in seen, 'Duplicate archive entry'
        seen.add(key)
        mode = stat.S_IFMT(entry.external_attr >> 16)
        assert mode in (0, stat.S_IFREG, stat.S_IFDIR), 'Nonregular archive entry'
        assert not (entry.is_dir() and mode == stat.S_IFREG) and not (not entry.is_dir() and mode == stat.S_IFDIR), 'Inconsistent archive entry'
    root.mkdir(parents=True)
    for entry in entries:
        target = root.joinpath(*entry.filename.rstrip('/').split('/'))
        if entry.is_dir(): target.mkdir(parents=True, exist_ok=True)
        else:
            target.parent.mkdir(parents=True, exist_ok=True)
            with target.open('xb') as stream: stream.write(z.read(entry))
`, archive, outputDir], { stdio: ['ignore', 'pipe', 'pipe'] });
}

export function downloadArtifact(repository, artifact, workDir, outputDir) {
  const archive = path.join(workDir, `artifact-${runId(artifact.id)}.zip`);
  const bytes = execFileSync('gh', ['api', `repos/${repositoryName(repository)}/actions/artifacts/${artifact.id}/zip`], { maxBuffer: 128 * 1024 * 1024 });
  verifyArchiveDigest(bytes, artifact.digest);
  writeFileSync(archive, bytes, { flag: 'wx' });
  extractArchive(archive, outputDir);
}

export function fetchSource({ repository, sourceRunId, targetSha, intent, priorDeploymentRunId = '0', workDir }) {
  repositoryName(repository); runId(sourceRunId);
  const base = `repos/${repository}/actions/runs/${sourceRunId}`;
  const run = api(base), artifacts = apiRows(`${base}/artifacts?per_page=100`, 'artifacts');
  const source = validateSourceRun({ repository, run, artifacts, targetSha, intent: 'release' });
  const jobs = intent === 'rollback' ? apiRows(`${base}/jobs?filter=latest&per_page=100`, 'jobs') : [];
  let priorDeployment = null;
  mkdirSync(workDir, { recursive: true });
  if (priorDeploymentRunId !== '0') {
    assert(intent === 'rollback', 'Prior deployment is only valid for rollback');
    runId(priorDeploymentRunId);
    const recordBase = `repos/${repository}/actions/runs/${priorDeploymentRunId}`;
    const recordRun = api(recordBase);
    checkRun(recordRun, repository, ['.github/workflows/release.yml', '.github/workflows/rollback.yml']);
    const recordArtifacts = apiRows(`${recordBase}/artifacts?per_page=100`, 'artifacts');
    const artifact = selectArtifact(recordArtifacts, recordRun, `deployment-record-${recordRun.id}-${recordRun.run_attempt}`);
    const recordDir = path.join(workDir, 'prior-deployment');
    downloadArtifact(repository, artifact, workDir, recordDir);
    assert.deepEqual(readdirSync(recordDir), ['deployment-record.json'], 'Unexpected deployment record contents');
    priorDeployment = validateDeploymentRecord({ run: recordRun, artifact, record: readJson(path.join(recordDir, 'deployment-record.json')), repository, source });
  }
  const metadata = validateSourceRun({ repository, run, artifacts, targetSha, intent, jobs, priorDeployment });
  downloadArtifact(repository, metadata.siteArtifact, workDir, path.join(workDir, 'original-site'));
  downloadArtifact(repository, metadata.buildArtifact, workDir, path.join(workDir, 'build'));
  writeJson(path.join(workDir, 'source.json'), metadata);
  return metadata;
}

export function fileInventory(root) {
  assert(lstatSync(root).isDirectory() && !lstatSync(root).isSymbolicLink(), 'Inventory root must be a regular directory');
  const files = [];
  function visit(prefix = '') {
    for (const name of readdirSync(path.join(root, prefix)).sort()) {
      const relative = prefix ? `${prefix}/${name}` : name;
      assert(!/[\x00-\x1f\\:]/.test(relative), 'Unsafe release filename');
      const file = path.join(root, relative), stat = lstatSync(file);
      assert(!stat.isSymbolicLink(), 'Release links are forbidden');
      if (stat.isDirectory()) visit(relative);
      else { assert(stat.isFile(), 'Nonregular release file'); files.push({ path: relative, bytes: stat.size, sha256: sha256(readFileSync(file)) }); }
    }
  }
  visit();
  return files.sort((a, b) => a.path < b.path ? -1 : a.path > b.path ? 1 : 0);
}

const destinationNames = ['R2_ENDPOINT', 'R2_BUCKET', 'SFTP_HOST', 'SFTP_PORT', 'SFTP_REMOTE_DIR', 'PUBLIC_SITE_URL', 'ASSET_BASE_URL'];
export function destinationFingerprint(values = process.env) {
  const selected = Object.fromEntries(destinationNames.map(name => {
    assert(typeof values[name] === 'string' && values[name].trim(), `Missing destination setting ${name}`);
    return [name, values[name]];
  }));
  assert(/^\d+$/.test(selected.SFTP_PORT) && selected.SFTP_REMOTE_DIR.startsWith('/'), 'Invalid SFTP destination');
  return sha256(canonical(selected)); // Do not print raw infrastructure settings or credentials.
}
export function automationIdentity(repoRoot) {
  return {
    commit: execFileSync('git', ['rev-parse', 'HEAD'], { cwd: repoRoot, encoding: 'utf8' }).trim(),
    scriptsSha256: sha256(canonical({ scripts: fileInventory(path.join(repoRoot, 'scripts/ci')), workflows: fileInventory(path.join(repoRoot, '.github/workflows')) })),
  };
}

export function prepareReleasePlan({ repoRoot, workDir, metadata, markerSha, destinations = process.env }) {
  assert(fullSha(markerSha), 'A valid actual deployment marker is required; full-upload fallback is disabled');
  assert(markerSha !== metadata.targetSha, 'Target already matches marker; partial-write recovery requires separate host-state reconciliation');
  execFileSync('git', ['cat-file', '-e', `${markerSha}^{commit}`], { cwd: repoRoot, stdio: 'pipe' });
  const destinationSha256 = destinationFingerprint(destinations);
  const automation = automationIdentity(repoRoot);
  const site = path.join(workDir, 'site'), build = path.join(workDir, 'build');
  const preparation = prepareRetainedSiteRelease({ repoRoot, targetSha: metadata.targetSha, releaseDir: path.join(workDir, 'original-site'), buildDir: build, outputDir: site });
  execFileSync(process.execPath, [path.join(repoRoot, 'scripts/ci/validate-vite-manifest.mjs'), build], { stdio: 'pipe' });
  const delta = path.join(workDir, 'site-delta'), deletionsFile = path.join(workDir, 'deletions.json');
  const deltaResult = prepareSiteDelta({ repoRoot, baseSha: markerSha, targetSha: metadata.targetSha, releaseDir: site, deltaDir: delta, deletionsPath: deletionsFile });
  assert(deltaResult.mode === 'incremental', 'Unexpected full-upload fallback');
  execFileSync(process.execPath, [path.join(repoRoot, 'scripts/ci/render-lftp-deploy-script.mjs'), delta, deletionsFile],
    { env: { ...process.env, SFTP_REMOTE_DIR: destinations.SFTP_REMOTE_DIR }, stdio: 'pipe' });
  const siteFiles = fileInventory(site), buildFiles = fileInventory(build);
  const immutable = buildFiles.filter(file => file.path !== 'manifest.json').map(file => ({ ...file, source: 'build', key: `static-js-css/${file.path}`, contentType: 'automatic', cacheControl: 'public, max-age=31536000, immutable' }));
  const manifestFile = path.join(site, 'site-cdn-assets.json');
  const rows = existsSync(manifestFile)
    ? execFileSync(process.execPath, [path.join(repoRoot, 'scripts/ci/read-site-cdn-assets.mjs'), manifestFile], { encoding: 'utf8' }).trim().split('\n')
    : ['chatbot/ai-beta.css\tstatic-js-css/chatbot/ai-beta.css\ttext/css; charset=utf-8\tpublic, max-age=14400', 'chatbot/ai-beta.js\tstatic-js-css/chatbot/ai-beta.js\ttext/javascript; charset=utf-8\tpublic, max-age=14400'];
  const mutable = rows.map(row => {
    const [relative, key, contentType, cacheControl] = row.split('\t');
    const file = siteFiles.find(item => item.path === relative);
    assert(file, 'Missing page asset required by R2 uploader');
    return { ...file, source: 'site', key, contentType, cacheControl };
  });
  const uploads = [...immutable, ...mutable];
  assert(new Set(uploads.map(file => file.key)).size === uploads.length, 'Conflicting R2 keys');
  const plan = {
    version: 1, environment: 'production', automation, source: metadata, markerSha, destinationSha256, preparation,
    payload: { site: siteFiles, build: buildFiles },
    sftp: { uploads: fileInventory(delta), deletions: readJson(deletionsFile) },
    r2: { uploads, deletions: [] },
    limits: ['Marker equality does not prove unchanged host files', 'Host-only overrides and fresh recovery ownership/backup require separate review', 'Same-marker partial-write repair is outside this flow'],
  };
  const bytes = canonical(plan), hash = sha256(bytes);
  writeFileSync(path.join(workDir, 'plan.json'), bytes, { flag: 'wx' });
  writeFileSync(path.join(workDir, 'plan.sha256'), `${hash}\n`, { flag: 'wx' });
  const report = `# Production release plan — review required\n\nNo production write has occurred. Deployment requires a separate dispatch with this plan's run ID and SHA-256.\n\n- Intent: ${metadata.intent}\n- Target: ${metadata.targetSha}\n- Source run/attempt: ${metadata.sourceRunId}/${metadata.sourceAttempt}\n- Automation revision: ${automation.commit}\n- Observed marker: ${markerSha}\n- Plan SHA-256: ${hash}\n- SFTP uploads/deletions: ${plan.sftp.uploads.length}/${plan.sftp.deletions.length}\n- R2 uploads/deletions: ${uploads.length}/0\n\nExact paths, hashes, artifact IDs/digests, destination fingerprint and cache policies are in plan.json. Inspect the full lists before approval. This is not host-file alignment or backup proof.\n`;
  writeFileSync(path.join(workDir, 'review.md'), report, { flag: 'wx' });
  return plan;
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  const [command, ...args] = process.argv.slice(2);
  if (command === 'fetch' && args.length === 5) {
    const [sourceRunId, targetSha, intent, priorDeploymentRunId, workDir] = args;
    fetchSource({ repository: repositoryName(), sourceRunId, targetSha, intent, priorDeploymentRunId, workDir });
  } else if (command === 'plan' && args.length === 2) {
    const [workDir, markerFile] = args;
    prepareReleasePlan({ repoRoot: process.cwd(), workDir, metadata: readJson(path.join(workDir, 'source.json')), markerSha: readFileSync(markerFile, 'utf8').trim() });
    process.stdout.write(readFileSync(path.join(workDir, 'review.md')));
  } else throw new Error('Usage: prepare-release-plan.mjs fetch <source-run> <target-sha> <release|rollback> <prior-deployment-run|0> <work-dir> | plan <work-dir> <marker-file>');
}
