#!/usr/bin/env node
import { readFileSync } from 'node:fs';

function quote(value) {
  if (/[\0\r\n]/.test(value)) throw new Error('SFTP paths cannot contain control characters.');
  return `"${value.replaceAll('\\', '\\\\').replaceAll('"', '\\"').replaceAll('$', '\\$').replaceAll('`', '\\`')}"`;
}

function safeRelativePath(value) {
  if (typeof value !== 'string' || !value || value.startsWith('/') || value.includes('\\')) return false;
  return !value.split('/').some((part) => !part || part === '.' || part === '..');
}

export function renderDeployScript(sourceDir, remoteDir, deletions, transferAll = false) {
  const normalizedRemote = remoteDir.replace(/\/+$/, '');
  if (!normalizedRemote.startsWith('/')) throw new Error('SFTP_REMOTE_DIR must be absolute.');
  const lines = [
    'set cmd:fail-exit yes',
    'set sftp:auto-confirm yes',
    `mirror --reverse --verbose${transferAll ? ' --transfer-all' : ''} ${quote(`${sourceDir.replace(/\/+$/, '')}/`)} ${quote(`${normalizedRemote}/`)}`,
  ];
  for (const relativePath of deletions) {
    if (!safeRelativePath(relativePath)) throw new Error(`Unsafe deletion path: ${relativePath}`);
    lines.push(`rm -f ${quote(`${normalizedRemote}/${relativePath}`)}`);
  }
  lines.push('bye');
  return lines.join('; ');
}

const [sourceDir, deletionsPath, mode] = process.argv.slice(2);
const remoteDir = process.env.SFTP_REMOTE_DIR;
if (!sourceDir || !remoteDir || !deletionsPath) {
  throw new Error('Usage: SFTP_REMOTE_DIR=/path render-lftp-deploy-script.mjs <source-dir> <deletions-json>');
}
const deletions = JSON.parse(readFileSync(deletionsPath, 'utf8'));
if (!Array.isArray(deletions)) throw new Error('Deletion manifest must be a JSON array.');
if (mode && mode !== 'transfer-all') throw new Error('Unknown FTP transfer mode');
process.stdout.write(renderDeployScript(sourceDir, remoteDir, deletions, mode === 'transfer-all'));
