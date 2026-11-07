import assert from 'node:assert/strict';
import { appendFileSync, mkdirSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import {
  api, apiRows, automationIdentity, canonical, checkRun, destinationFingerprint, downloadArtifact,
  fetchSource, prepareReleasePlan, readJson, repositoryName, runId, selectArtifact, sha256, writeJson,
} from './prepare-release-plan.mjs';

export function approvedPlan(approvedBytes, expectedHash) {
  assert(/^[0-9a-f]{64}$/.test(expectedHash || ''), 'A full approved plan hash is required');
  assert(sha256(approvedBytes) === expectedHash, 'Approved plan hash mismatch');
  const plan = JSON.parse(approvedBytes.toString('utf8'));
  assert(canonical(plan) === approvedBytes.toString('utf8'), 'Plan must use canonical serialization');
  assert(plan.version === 1 && plan.environment === 'production', 'Unsupported approval plan');
  return plan;
}

export function verifyReleasePlan({ approvedBytes, expectedHash, repoRoot, workDir, metadata, markerSha, destinations = process.env, expectedIntent }) {
  const plan = approvedPlan(approvedBytes, expectedHash);
  assert(['release', 'rollback'].includes(expectedIntent) && plan.source.intent === expectedIntent, 'Approved release intent differs');
  assert(canonical(plan.automation) === canonical(automationIdentity(repoRoot)), 'Deployment script revision differs from the approved plan');
  assert(destinationFingerprint(destinations) === plan.destinationSha256, 'Destination settings differ from the approved plan');
  assert(markerSha === plan.markerSha, 'Hosted deployment marker changed; prepare a new plan');
  assert(canonical(metadata) === canonical(plan.source), 'Artifact identity or source workflow changed; prepare a new plan');
  assert([metadata.siteArtifact, metadata.buildArtifact].every(artifact => Date.parse(artifact.expiresAt) > Date.now()), 'Approved source artifact has expired');
  const actual = prepareReleasePlan({ repoRoot, workDir, metadata, markerSha, destinations });
  assert(canonical(actual) === approvedBytes.toString('utf8'), 'Recomputed payload or delta differs from the approved plan');
  return actual;
}

function fetchApproved({ planRunId, expectedHash, workDir, expectedIntent }) {
  const repository = repositoryName();
  runId(planRunId);
  const base = `repos/${repository}/actions/runs/${planRunId}`;
  const run = api(base);
  checkRun(run, repository, ['.github/workflows/release.yml']);
  assert(run.event === 'workflow_dispatch', 'Approval must reference a manually prepared plan');
  const artifact = selectArtifact(apiRows(`${base}/artifacts?per_page=100`, 'artifacts'), run, `release-plan-${run.id}-${run.run_attempt}`);
  mkdirSync(workDir, { recursive: true });
  const approval = path.join(workDir, 'approval');
  downloadArtifact(repository, artifact, workDir, approval);
  assert.deepEqual(readdirSync(approval).sort(), ['plan.json', 'plan.sha256', 'review.md'], 'Unexpected approval artifact contents');
  const bytes = readFileSync(path.join(approval, 'plan.json'));
  const plan = approvedPlan(bytes, expectedHash);
  assert(plan.source.repository === repository && run.head_sha === plan.automation.commit, 'Approval workflow revision or repository mismatch');
  assert(plan.source.intent === expectedIntent, 'Approval intent mismatch');
  assert(canonical(plan.automation) === canonical(automationIdentity(process.cwd())), 'Scripts changed since plan preparation');
  const priorDeploymentRunId = plan.source.priorDeployment?.kind === 'promotion' ? plan.source.priorDeployment.runId : '0';
  const metadata = fetchSource({ repository, sourceRunId: plan.source.sourceRunId, targetSha: plan.source.targetSha,
    intent: plan.source.intent, priorDeploymentRunId, workDir });
  assert(canonical(metadata) === canonical(plan.source), 'Source metadata changed since approval');
  return plan;
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
  const [command, ...args] = process.argv.slice(2);
  const expectedIntent = process.env.EXPECTED_RELEASE_INTENT;
  assert(['release', 'rollback'].includes(expectedIntent), 'EXPECTED_RELEASE_INTENT must be release or rollback');
  if (command === 'fetch' && args.length === 3) {
    const [planRunId, expectedHash, workDir] = args;
    fetchApproved({ planRunId, expectedHash, workDir, expectedIntent });
  } else if (command === 'verify' && args.length === 3) {
    const [expectedHash, workDir, markerFile] = args;
    const plan = verifyReleasePlan({ approvedBytes: readFileSync(path.join(workDir, 'approval/plan.json')), expectedHash,
      repoRoot: process.cwd(), workDir, metadata: readJson(path.join(workDir, 'source.json')),
      markerSha: readFileSync(markerFile, 'utf8').trim(), expectedIntent });
    // Upload this only after smoke checks and successful marker update.
    mkdirSync(path.join(workDir, 'record'));
    writeJson(path.join(workDir, 'record/deployment-record.json'), {
      version: 1, repository: plan.source.repository, sourceRunId: plan.source.sourceRunId,
      sourceAttempt: plan.source.sourceAttempt, targetSha: plan.source.targetSha,
      siteArtifact: { id: plan.source.siteArtifact.id, digest: plan.source.siteArtifact.digest },
      buildArtifact: { id: plan.source.buildArtifact.id, digest: plan.source.buildArtifact.digest },
      approvedPlanSha256: expectedHash, intent: plan.source.intent,
    });
    if (process.env.GITHUB_OUTPUT) appendFileSync(process.env.GITHUB_OUTPUT, `target_sha=${plan.source.targetSha}\n`);
    console.log(`Verified approved plan ${expectedHash}; external writes may now use only this prepared payload.`);
  } else throw new Error('Usage: verify-release-plan.mjs fetch <plan-run> <approved-hash> <work-dir> | verify <approved-hash> <work-dir> <marker-file>');
}
