import assert from "node:assert/strict";
import { existsSync, readFileSync } from "node:fs";
import { test } from "node:test";

const root = new URL("../../", import.meta.url);
const pin = JSON.parse(readFileSync(new URL("scripts/ask-zico-pin.json", root), "utf8"));
const compose = readFileSync(new URL("docker-compose.yml", root), "utf8");
const proxy = readFileSync(new URL("madraset-elshamamsa.com/chatbot/ask-zico-message.php", root), "utf8");
const client = readFileSync(new URL("madraset-elshamamsa.com/php/ask_zico_worker_client.php", root), "utf8");
const securityHelper = readFileSync(new URL("madraset-elshamamsa.com/php/security_helpers/security.php", root));
const integrationDoc = readFileSync(new URL("docs/Platform/ask-zico-integration.md", root), "utf8");

test("Ask Zico is pinned by organization repository, immutable tag, and full SHA", () => {
  assert.equal(pin.repository, "https://github.com/madraset-elshamamsa/ask-zico.git");
  assert.equal(pin.tag, "v1.1.0-rc.1");
  assert.equal(pin.commit, "217c59f76723d3917b76feb21263fc460791d153");
  assert.equal(pin.contractVersion, "1.1.0");
  assert.equal(pin.checkout, ".local/ask-zico");
});

test("Compose runs the pinned standalone Worker checkout", () => {
  assert.match(compose, /context:\s+\.\/\.local\/ask-zico\/worker/);
  assert.match(compose, /\.\/\.local\/ask-zico\/worker:\/app/);
  assert.match(compose, /ASSISTANT_WORKER_BASE_URL=\$\{ASSISTANT_WORKER_BASE_URL:-http:\/\/assistant-worker:8787\}/);
  assert.doesNotMatch(compose, /\.\/workers\/assistant/);
});

test("PHP proxy enforces the v1 contract and has no legacy beta-token fallback", () => {
  assert.match(proxy, /ask_zico_worker_request/);
  assert.match(proxy, /ASK_ZICO_CONTRACT_VERSION/);
  assert.doesNotMatch(proxy, /ASSISTANT_BETA_ACCESS_TOKEN/);
  assert.match(client, /x-ask-zico-contract-version/i);
  assert.match(client, /contract_version_mismatch/);
  assert.match(client, /ASK_ZICO_CONTRACT_VERSION = '1\.1\.0'/);
});

test("PHP dependencies used by the JSON proxy do not emit a UTF-8 BOM", () => {
  assert.notDeepEqual([...securityHelper.subarray(0, 3)], [0xef, 0xbb, 0xbf]);
});

test("main-repository integration docs are executable and the duplicate Worker is removed", () => {
  assert.match(integrationDoc, /bootstrap-ask-zico\.ps1/);
  assert.match(integrationDoc, /ask-zico-contract-integration\.php/);
  assert.equal(existsSync(new URL("workers/assistant", root)), false);
});
