#!/usr/bin/env node
// Fetch every page in the sitemap from a running site (Docker by default) and
// report PHP errors, warnings, SQL errors and failed responses.
//
//   node scripts/local-preview/crawl-pages.mjs [--base http://localhost:8080] [--only al7an,articles/Coptic]
//
// Exit code 1 when any page has a problem. Used before merging risky PRs
// (see "Risky PRs: review and crawl before merge" in AGENTS.md).
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const args = process.argv.slice(2);
const option = (name, fallback) => {
  const index = args.indexOf(name);
  return index >= 0 && args[index + 1] ? args[index + 1] : fallback;
};
const base = option('--base', 'http://localhost:8080').replace(/\/$/, '');
const only = option('--only', '').split(',').map((part) => part.trim()).filter(Boolean);
const concurrency = Number(option('--concurrency', '4'));

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const sitemap = readFileSync(path.join(repoRoot, 'madraset-elshamamsa.com', 'sitemap.xml'), 'utf8');
const paths = [...sitemap.matchAll(/<loc>\s*([^<\s]+)\s*<\/loc>/g)]
  .map((match) => { const url = new URL(match[1].replace(/&amp;/g, "&")); return url.pathname + url.search; })
  .filter((pathname) => only.length === 0 || only.some((prefix) => pathname.replace(/^\//, '').startsWith(prefix)));

const problemPattern = /(Fatal error|Parse error|Uncaught|<b>Warning<\/b>|<b>Notice<\/b>|<b>Deprecated<\/b>|SQL syntax|mysqli_sql_exception)/i;

async function check(pathname) {
  const url = base + pathname;
  try {
    const response = await fetch(url, { redirect: 'follow' });
    const body = await response.text();
    const match = body.match(problemPattern);
    if (response.status >= 400) return { url, problem: `HTTP ${response.status}` };
    if (match) {
      const start = Math.max(0, match.index - 20);
      const snippet = body.slice(start, start + 220).replace(/<[^>]+>/g, '').replace(/\s+/g, ' ').trim();
      return { url, problem: snippet };
    }
    if (/text\/html/i.test(response.headers.get('content-type') || '') && !/<\/(html|body)>/i.test(body)) return { url, problem: 'page has no closing </body> or </html> (cut off?)' };
    return null;
  } catch (error) {
    return { url, problem: `request failed: ${error.message}` };
  }
}

const problems = [];
let next = 0;
async function worker() {
  while (next < paths.length) {
    const result = await check(paths[next++]);
    if (result) problems.push(result);
  }
}
await Promise.all(Array.from({ length: Math.max(1, concurrency) }, worker));

console.log(`Checked ${paths.length} pages on ${base}: ${problems.length} with problems.`);
for (const { url, problem } of problems) console.log(`- ${url}\n    ${problem}`);
process.exit(problems.length > 0 ? 1 : 0);
