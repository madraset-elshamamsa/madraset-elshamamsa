import { copyFile, cp, mkdir, mkdtemp, writeFile } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { spawn } from 'node:child_process';

const site = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');

export async function startJourneyPhpPreview() {
  const php = process.env.PHP_BINARY || 'php';
  const root = await mkdtemp(path.join(tmpdir(), 'journey-php-'));
  for (const dir of ['elearning/_templates', 'elearning/journeys', 'elearning/Lessons', 'common', 'js']) {
    await mkdir(path.join(root, dir), { recursive: true });
  }
  for (const relative of ['elearning/_templates/course.php', 'elearning/lesson-routing.php', 'elearning/journeys/course-journeys.php',
    'js/recent-history.js']) {
    await copyFile(path.join(site, relative), path.join(root, relative));
  }
  await copyFile(path.join(site, 'tests/helpers/journey-php-fixture.php'), path.join(root, 'elearning/elearning-start.php'));
  await writeFile(path.join(root, 'elearning/Lessons/index.php'), "<?php require __DIR__ . '/../_templates/course.php';");
  for (const name of ['top-navbar', 'breadcrumb', 'announcement', 'contact-us-form', 'footer', 'script-includes']) {
    await writeFile(path.join(root, `common/${name}.php`), '<?php /* preview chrome stub */ ?>');
  }
  await writeFile(path.join(root, 'common/head-includes.php'), '<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">');
  for (const dir of ['css', 'js', 'assets/journeys/coptic-primary-1-2']) {
    await cp(path.join(site, 'elearning', dir), path.join(root, 'elearning', dir), { recursive: true });
  }
  // Replace only session/API transport in the isolated fixture, not journey code.
  await writeFile(path.join(root, 'elearning/js/elearning-api.js'), 'window.ElearningApi={loadSession:()=>Promise.resolve({authenticated:false})};');
  const server = spawn(php, ['-d', 'display_errors=1', '-S', '127.0.0.1:8094', '-t', root], {
    stdio: ['ignore', 'pipe', 'pipe'],
    env: { ...process.env, ELEARNING_JOURNEY_PREVIEW: '1' },
  });
  let log = '';
  server.stderr.on('data', (chunk) => { log += chunk; });
  server.on('error', (error) => { log += error.message; });
  const url = 'http://127.0.0.1:8094/elearning/Lessons/';
  for (let i = 0; i < 50; i++) {
    try {
      const response = await fetch(`${url}?course_id=104`);
      if (response.ok) return { url, root, close: () => server.kill(), logs: () => log };
    } catch {}
    await new Promise((resolve) => setTimeout(resolve, 100));
  }
  server.kill();
  throw new Error(`PHP preview did not start: ${log}`);
}
