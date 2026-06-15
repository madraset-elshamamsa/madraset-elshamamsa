import assert from "node:assert/strict";
import { execFile } from "node:child_process";
import fs from "node:fs";
import os from "node:os";
import path from "node:path";
import { promisify } from "node:util";
import test from "node:test";

const execFileAsync = promisify(execFile);
const repoRoot = path.resolve(import.meta.dirname, "..");
const scriptPath = path.join(repoRoot, "scripts", "run-rag-retrieval-eval.mjs");

test("routeDomains filters local retrieval by semantic domain", async () => {
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), "rag-eval-"));
  const corpusPath = path.join(tmp, "combined.jsonl");
  const evalPath = path.join(tmp, "eval.jsonl");
  const outPath = path.join(tmp, "report.md");

  fs.writeFileSync(
    corpusPath,
    [
      JSON.stringify({
        chunk_id: "ta3lim:noisy:0",
        source_ref: "Noisy.md",
        title: "Noisy teaching",
        section: "Bible terms",
        semanticDomain: "ta3lim",
        search_text: "genesis genesis genesis covenant covenant creation fall",
      }),
      JSON.stringify({
        chunk_id: "bible:Genesis:0",
        source_ref: "Genesis.mdx",
        title: "Genesis",
        section: "Summary",
        semanticDomain: "bible",
        search_text: "genesis covenant creation",
      }),
    ].join("\n"),
    "utf8",
  );
  fs.writeFileSync(
    evalPath,
    `${JSON.stringify({
      id: "route-001",
      tier: "core",
      query: "genesis covenant",
      expected_title: "Genesis",
      expected_source_ref: "Genesis.mdx",
    })}\n`,
    "utf8",
  );

  const { stdout } = await execFileAsync("node", [
    scriptPath,
    "--corpus",
    corpusPath,
    "--eval",
    evalPath,
    "--out",
    outPath,
    "--tier",
    "core",
    "--top",
    "1",
    "--routeDomains",
    "true",
  ]);

  assert.match(stdout, /Status: PASS/);
  assert.match(fs.readFileSync(outPath, "utf8"), /Domain routing: enabled/);
});
