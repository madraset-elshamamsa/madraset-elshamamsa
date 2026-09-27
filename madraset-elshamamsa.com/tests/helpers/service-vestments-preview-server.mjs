// Test/review only: execute the real PHP view with fixture data; never connect to SQL or production APIs.
import http from 'node:http';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { execFileSync } from 'node:child_process';
import { readFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';
const site = fileURLToPath(new URL('../../', import.meta.url));
const workspace = path.dirname(site);
export const contentRoot = process.env.VESTMENTS_CONTENT_ROOT || (existsSync(path.resolve(workspace, '../service-vestments-content/content/elearning')) ? path.resolve(workspace, '../service-vestments-content') : path.resolve(workspace, '../madraset-elshamamsa-content'));
const content = contentRoot;
const php = process.env.PHP_BINARY || 'php';
const localize = text => text.replaceAll('https://madraset-elshamamsa.com/elearning/css/', '/elearning/css/').replaceAll('https://assets.madraset-elshamamsa.com/', '/__assets/');

export async function startPreview({ port = 0, authenticated = false } = {}) {
  const rendered = execFileSync(php, [path.join(site, 'tests/fixtures/service-vestments-reader.php')], { encoding: 'utf8' });
  if (/Warning:|Fatal error:|Parse error:/.test(rendered)) throw new Error('PHP reader rendering failed');
  const html = localize(rendered.replace(/<!-- Analytics -->[\s\S]*?<!--FB share-->/, ''));
  const marks = [];
  const server = http.createServer(async (request, response) => {
    const pathname = decodeURIComponent(new URL(request.url, 'http://localhost').pathname);
    const send = (type, data) => { response.setHeader('Content-Type', type); response.setHeader('Cache-Control', 'no-store'); response.end(data); };
    try {
      if (pathname.startsWith('/api/')) {
        let data = { ok: true, new_badges: [] };
        if (pathname.endsWith('/session')) data = { authenticated, csrf_token: 'local-fixture-only' };
        else if (pathname.endsWith('/progress')) data = { completed_lessons: [], in_progress_lessons: [], total_lessons: 1 };
        else if (pathname.endsWith('/quiz')) data = { quiz: null };
        else if (pathname.endsWith('/mark')) { let body = ''; for await (const chunk of request) body += chunk; marks.push(JSON.parse(body)); }
        send('application/json', JSON.stringify(data)); return;
      }
      if (pathname === '/' || pathname === '/elearning/Lessons/reader.php') { send('text/html; charset=utf-8', html); return; }
      let directory = site, relative;
      if (/^\/__assets\/static-js-css\/elearning\/elearning-service-vestments\.(css|js)$/.test(pathname)) {
        const ext = path.extname(pathname).slice(1); relative = `elearning/${ext}/${path.basename(pathname)}`;
      } else if (pathname.startsWith('/__assets/static-js-css/')) { directory = path.join(site, 'build'); relative = pathname.slice('/__assets/static-js-css/'.length); }
      else if (pathname.startsWith('/__assets/images/') || pathname.startsWith('/__assets/audio/')) { directory = path.join(workspace, 'cdn'); relative = pathname.slice('/__assets/'.length); }
      else if (pathname.startsWith('/__assets/content/elearning/')) { directory = path.join(content, 'public/elearning'); relative = pathname.slice('/__assets/content/elearning/'.length); }
      else if (/^\/elearning\/(css|js)\/[a-z-]+\.(css|js)$/.test(pathname)) { relative = pathname.slice(1); }
      else { response.writeHead(404); response.end(); return; }
      const file = path.resolve(directory, relative);
      if (!file.startsWith(path.resolve(directory) + path.sep)) { response.writeHead(403); response.end(); return; }
      const data = await readFile(file).catch(error => {
        if (relative.startsWith('assets/') && directory === path.join(content, 'public/elearning')) return readFile(path.join(content, 'content/elearning', relative));
        throw error;
      });
      const ext = path.extname(file), types = { '.css': 'text/css', '.js': 'application/javascript', '.ttf': 'font/ttf', '.woff2': 'font/woff2', '.mp3': 'audio/mpeg', '.jpeg': 'image/jpeg', '.png': 'image/png', '.webp': 'image/webp' };
      send(types[ext] || 'application/octet-stream', ['.css', '.js'].includes(ext) ? localize(data.toString('utf8')) : data);
    } catch { response.writeHead(404); response.end(); }
  });
  await new Promise(resolve => server.listen(port, '127.0.0.1', resolve));
  return { url: `http://127.0.0.1:${server.address().port}/`, marks, close: () => new Promise(resolve => { server.close(resolve); server.closeAllConnections(); }) };
}
if (process.argv[1] && import.meta.url === pathToFileURL(path.resolve(process.argv[1])).href) {
  const preview = await startPreview({ port: Number(process.env.PORT || 8094) });
  console.log(`Service Vestments reader preview (fixture data, no database): ${preview.url}`);
}
