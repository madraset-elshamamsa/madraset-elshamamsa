import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const workflowPath = '.github/workflows/deploy.yml';
const productionPaths = new Set([workflowPath, `${workflowPath}@main`, `${workflowPath}@refs/heads/main`]);
const rollbackRuns = 12;
const recentWindowMs = 7 * 24 * 60 * 60 * 1000;

function releaseNames(sha) {
  return [`site-release-${sha}`, `vite-build-${sha}`];
}

export function selectProductionArtifacts(runs, artifacts, { now = Date.now(), currentRunId } = {}) {
  const productionRuns = runs.filter(run => productionPaths.has(run.path) && run.head_branch === 'main' &&
    run.event === 'push' && /^[a-f0-9]{40}$/.test(run.head_sha));
  const artifactsByRun = new Map(productionRuns.map(run => [run.id, []]));
  for (const artifact of artifacts) {
    const candidates = artifactsByRun.get(artifact.workflow_run?.id);
    if (candidates && artifact.expired === false && Number.isSafeInteger(artifact.id) && artifact.id > 0) {
      candidates.push(artifact);
    }
  }
  for (const run of productionRuns) {
    const names = releaseNames(run.head_sha);
    artifactsByRun.set(run.id, artifactsByRun.get(run.id).filter(artifact => names.includes(artifact.name)));
  }

  const hasPair = run => new Set(artifactsByRun.get(run.id).map(artifact => artifact.name)).size === 2;
  const currentRun = productionRuns.find(run => run.id === currentRunId);
  if (currentRunId !== undefined && (!currentRun || !hasPair(currentRun))) {
    throw new Error('Current production run does not have its complete artifact pair');
  }

  const priorRuns = productionRuns
    .filter(run => run.id !== currentRunId && run.status === 'completed' && run.conclusion === 'success' && hasPair(run))
    .sort((a, b) => Date.parse(b.created_at) - Date.parse(a.created_at) || b.id - a.id);
  const retainedIds = new Set(priorRuns.slice(0, rollbackRuns - Number(Boolean(currentRun))).map(run => run.id));
  if (currentRun) retainedIds.add(currentRun.id);

  const cutoff = now - recentWindowMs;
  return productionRuns
    .filter(run => run.status === 'completed' && !retainedIds.has(run.id))
    .flatMap(run => {
      const candidates = artifactsByRun.get(run.id);
      return candidates.every(artifact => Date.parse(artifact.created_at) < cutoff) ? candidates : [];
    });
}

function github(args) {
  return execFileSync('gh', ['api', ...args], { encoding: 'utf8', maxBuffer: 32 * 1024 * 1024 });
}

function listPages(url, field) {
  return JSON.parse(github([url, '--paginate', '--slurp'])).flatMap(page => page[field]);
}

function main(args) {
  const [repo, operation] = args;
  if (!/^[\w.-]+\/[\w.-]+$/.test(repo ?? '') || args.length > 2 || (operation && operation !== '--apply')) {
    throw new Error('Usage: node scripts/ci/prune-production-artifacts.mjs <owner/repo> [--apply]');
  }

  const applying = operation === '--apply';
  const currentRunId = applying ? Number(process.env.GITHUB_RUN_ID) : undefined;
  if (applying && (process.env.GITHUB_ACTIONS !== 'true' || process.env.GITHUB_REPOSITORY !== repo ||
      process.env.GITHUB_RUN_ATTEMPT !== '1' ||
      !Number.isSafeInteger(currentRunId) || currentRunId < 1)) {
    throw new Error('Apply requires the first attempt of the current protected production workflow');
  }

  const base = `repos/${repo}/actions`;
  const runs = listPages(`${base}/workflows/deploy.yml/runs?branch=main&per_page=100`, 'workflow_runs');
  const artifacts = listPages(`${base}/artifacts?per_page=100`, 'artifacts');
  const candidates = selectProductionArtifacts(runs, artifacts, { currentRunId });
  console.log(`${applying ? 'Applying' : 'Dry run'}: ${candidates.length} production artifacts eligible for cleanup.`);
  for (const artifact of candidates) {
    if (applying) github(['-X', 'DELETE', `${base}/artifacts/${artifact.id}`]);
    console.log(`${applying ? 'Deleted' : 'Would delete'} ${artifact.id} ${artifact.name} (run ${artifact.workflow_run.id})`);
  }
}

if (process.argv[1] && fileURLToPath(import.meta.url) === process.argv[1]) {
  main(process.argv.slice(2));
}
