#!/usr/bin/env node
// Keeps the site's PHP modules apart. Rules: architecture/modules.json, explained in docs/about/modules.md.
// Fails on an include or a table query that crosses a module line and is not in known-crossings.json.
//   node scripts/ci/check-module-boundaries.mjs            check
//   node scripts/ci/check-module-boundaries.mjs --prune    drop listed crossings that no longer exist
// It reads the code as text, so includes and table names built from variables are not seen.
import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync, statSync, writeFileSync } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const repo = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const baselineFile = path.join(repo, 'architecture/known-crossings.json');
const config = JSON.parse(readFileSync(path.join(repo, 'architecture/modules.json'), 'utf8'));
const site = path.join(repo, config.siteRoot);
const modules = Object.entries(config.modules);
const SHARED = 'platform'; // every module may use it
const problems = [];

for (const [name, module] of modules) {
    for (const used of module.mayUse) {
        if (!config.modules[used]) problems.push(`modules.json: ${name} may use "${used}", which is not a module`);
    }
    for (const entry of module.paths) {
        if (!existsSync(path.join(site, entry))) problems.push(`modules.json: ${name} lists ${entry}, which does not exist`);
    }
}

// The longest matching path wins, so one file can be carved out of a folder.
function ownerOfFile(file) {
    let best = null;
    for (const [name, { paths }] of modules) {
        for (const entry of paths) {
            const matches = entry.endsWith('/') ? file.startsWith(entry) : file === entry;
            if (matches && entry.length > (best?.length ?? 0)) best = { name, length: entry.length };
        }
    }
    return best?.name;
}

function ownerOfTable(table) {
    const lower = table.toLowerCase();
    return modules.find(([, { tables }]) => tables.some((entry) => (entry.endsWith('*')
        ? lower.startsWith(entry.slice(0, -1).toLowerCase())
        : lower === entry.toLowerCase())))?.[0];
}

const isFile = (file) => existsSync(path.join(site, file)) && statSync(path.join(site, file)).isFile();

function resolveInclude(from, expression, literal) {
    const relative = literal.replace(/^\/+/, '');
    const here = path.posix.dirname(from);
    const up = expression.match(/dirname\(\s*__DIR__\s*(?:,\s*(\d+)\s*)?\)/);
    const candidates = [relative, path.posix.join(here, relative)];
    if (up) candidates.unshift(path.posix.join(here, '../'.repeat(Number(up[1] ?? 1)), relative));
    else if (/__DIR__/.test(expression)) candidates.reverse();
    return candidates.map((file) => path.posix.normalize(file)).find((file) => !file.startsWith('..') && isFile(file));
}

const files = execFileSync('git', ['ls-files', '-z', '--cached', '--others', '--exclude-standard', '--', '*.php'], { cwd: site, encoding: 'utf8', maxBuffer: 1 << 26 })
    .split('\0')
    .filter((file) => file && isFile(file) && !config.ignore.some((prefix) => file.startsWith(prefix)));
const crossings = new Map();
let unresolved = 0;

function record(from, to, description) {
    const allowed = from === to || to === SHARED || config.modules[from].mayUse.includes(to);
    if (!allowed) crossings.set(description, `${from} may not use ${to}`);
}

for (const file of files) {
    const from = ownerOfFile(file);
    if (!from) {
        problems.push(`${file} belongs to no module; add it to architecture/modules.json`);
        continue;
    }
    const source = readFileSync(path.join(site, file), 'utf8');

    if (!config.frontDoors.includes(file)) {
        for (const [, expression] of source.matchAll(/(?<!function\s+|::|->|\$)\b(?:require|include)(?:_once)?\b((?:(?!\?>)[^;])*)/g)) {
            const literals = [...expression.matchAll(/['"]([^'"]+\.php)['"]/g)].map((match) => match[1]);
            for (const literal of literals) {
                const target = resolveInclude(file, expression, literal);
                const to = target && ownerOfFile(target);
                if (to) record(from, to, `${file} includes ${target}`);
                else unresolved += 1;
            }
        }
    }

    for (const [, verb, table] of source.matchAll(/\b(FROM|JOIN|INSERT\s+(?:IGNORE\s+)?INTO|REPLACE\s+INTO|DELETE\s+FROM|UPDATE)\s+`?([A-Za-z_]\w*)`?/g)) {
        const to = ownerOfTable(table);
        if (!to || to === from) continue;
        if (/^(FROM|JOIN)$/.test(verb)) record(from, to, `${file} reads ${table}`);
        else crossings.set(`${file} writes ${table}`, `only ${to} may write to ${table}`);
    }
}

const known = existsSync(baselineFile) ? JSON.parse(readFileSync(baselineFile, 'utf8')) : [];
const gone = known.filter((entry) => !crossings.has(entry));

if (process.argv.includes('--prune')) {
    writeFileSync(baselineFile, `${JSON.stringify(known.filter((entry) => crossings.has(entry)), null, 2)}\n`);
    console.log(`Removed ${gone.length} crossings that no longer exist.`);
} else if (gone.length) {
    problems.push(`These known crossings are gone. Run "node scripts/ci/check-module-boundaries.mjs --prune":\n    ${gone.join('\n    ')}`);
}

for (const [crossing, reason] of [...crossings].sort()) {
    if (!known.includes(crossing)) problems.push(`${crossing} (${reason})`);
}

if (problems.length) {
    console.error(`Module check failed. See docs/about/modules.md.\n${problems.map((problem) => `  - ${problem}`).join('\n')}`);
    process.exit(1);
}
console.log(`${files.length} PHP files in ${modules.length} modules: no new crossings, ${crossings.size} known. ${unresolved} includes could not be followed.`);
