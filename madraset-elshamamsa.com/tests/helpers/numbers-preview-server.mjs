// Local test/review server only. It never forwards LMS API calls or runs SQL.
import http from 'node:http';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { execFileSync } from 'node:child_process';
import { readFile } from 'node:fs/promises';

const site = fileURLToPath(new URL('../../', import.meta.url));
const workspace = path.dirname(site);
const content = process.env.NUMBERS_CONTENT_ROOT || path.join(workspace, '.worktrees/content-numbers');
const fonts = process.env.NUMBERS_FONTS_ROOT || path.join(workspace, '.worktrees/conversation-fonts');
const php = process.env.PHP_BINARY || 'php';
const localize = text => text.replace('https://madraset-elshamamsa.com/elearning/css/', '/elearning/css/').replace(/https:\/\/assets\.madraset-elshamamsa\.com\/(?!images\/)/g, '/__assets/')
    .replace(/https:\/\/fonts\.gstatic\.com\/s\/cairo\/v9\/([^\s)"']+)/g, '/__fonts/$1');

export async function startPreview({ port = 0, authenticated = false } = {}) {
    // Fail explicitly if the documented local content/build fixtures are absent.
    await Promise.all(['elearning-content.css', 'assets/0b7d07dda59ad6aec0cdf6c817387e07ddd63f34e6de195fb578642aa64d5e73.ttf', 'assets/c3b416ef3dcc14c49d9ecd103c88f92030555a4df7e95bf0f93ad8b635d821a1.woff2'].map(file => readFile(path.join(content, 'public/elearning', file))));
    const manifest = JSON.parse(await readFile(path.join(site, 'build/manifest.json'), 'utf8'));
    await readFile(path.join(site, 'build', manifest['frontend/app.js'].css[0]));
    const rendered = execFileSync(php, [path.join(site, 'tests/fixtures/numbers-reader.php')], { encoding: 'utf8' });
    if (/Warning:|Fatal error:|Parse error:/.test(rendered)) throw new Error('PHP reader rendering failed');
    const html = localize(rendered.replace(/<!-- Analytics -->[\s\S]*?<!--FB share-->/, ''));
    const marks = [];
    const server = http.createServer(async (request, response) => {
        const url = new URL(request.url, 'http://localhost');
        const pathname = decodeURIComponent(url.pathname);
        const send = (type, data) => { response.setHeader('Content-Type', type); response.setHeader('Cache-Control', 'no-store'); response.end(data); };
        try {
            if (pathname.startsWith('/api/')) {
                let data = { ok: true, new_badges: [] };
                if (pathname.endsWith('/session')) data = { authenticated, csrf_token: 'local-fixture-only' };
                else if (pathname.endsWith('/progress')) data = { completed_lessons: [], in_progress_lessons: [], total_lessons: 1 };
                else if (pathname.endsWith('/quiz')) data = { quiz: null };
                else if (pathname.endsWith('/mark')) {
                    let body = ''; for await (const chunk of request) body += chunk;
                    marks.push(JSON.parse(body));
                }
                send('application/json', JSON.stringify(data)); return;
            }
            if (pathname === '/' || pathname === '/elearning/Lessons/reader.php') { send('text/html; charset=utf-8', html); return; }
            let directory, relative;
            if (pathname.startsWith('/__assets/static-js-css/')) { directory = path.join(site, 'build'); relative = pathname.slice('/__assets/static-js-css/'.length); }
            else if (pathname.startsWith('/__assets/content/elearning/')) { directory = path.join(content, 'public/elearning'); relative = pathname.slice('/__assets/content/elearning/'.length); }
            else if (pathname.startsWith('/__fonts/')) { directory = fonts; relative = pathname.slice('/__fonts/'.length); }
            else if (/^\/elearning\/(css|js)\/[a-z-]+\.(css|js)$/.test(pathname)) { directory = site; relative = pathname.slice(1); }
            else { response.writeHead(404); response.end(); return; }
            const file = path.resolve(directory, relative);
            if (!file.startsWith(path.resolve(directory) + path.sep)) { response.writeHead(403); response.end(); return; }
            const ext = path.extname(file);
            const data = await readFile(file).catch(error => {
                if (directory === path.join(content, 'public/elearning') && relative.startsWith('assets/')) return readFile(path.join(content, 'content/elearning', relative));
                throw error;
            });
            const types = { '.css': 'text/css', '.js': 'application/javascript', '.ttf': 'font/ttf', '.woff2': 'font/woff2', '.mp3': 'audio/mpeg', '.jpeg': 'image/jpeg', '.png': 'image/png' };
            send(types[ext] || 'application/octet-stream', ['.css', '.js'].includes(ext) ? localize(data.toString('utf8')) : data);
        } catch { response.writeHead(404); response.end(); }
    });
    await new Promise(resolve => server.listen(port, '127.0.0.1', resolve));
    return { url: `http://127.0.0.1:${server.address().port}/`, marks, close: () => new Promise(resolve => { server.close(resolve); server.closeAllConnections(); }) };
}

if (process.argv[1] && import.meta.url === pathToFileURL(path.resolve(process.argv[1])).href) {
    const preview = await startPreview({ port: Number(process.env.PORT || 8093) });
    console.log(`Local reader preview (mock API, no database): ${preview.url}`);
}

