export const shell = '/pwa/offline.html';
export const shellURLs = [
    shell, '/pwa/client.js', '/js/recent-history.js', '/pwa/reader.css',
    '/favicon-32x32.png', '/apple-touch-icon.webp', '/css/mdb.rtl.min.css',
    '/js/2025/mdb.umd.min.js', '/pwa/fonts/cairo-arabic-400.woff2', '/pwa/fonts/cairo-arabic-700.woff2'
];
export const readerScripts = ['/pwa/lesson.js', '/pwa/client.js', '/js/recent-history.js'];
export const versionedReaderScript = /^\/pwa\/versioned\/(?:lesson|client|recent-history)\.([a-f0-9]{64})\.js$/;
export const shellCache = 'shamamsa-pwa-shell';
export const storagePrefix = 'shamamsa-pwa-v1-';
export const storageNames = ['index', 'reading', 'landings', 'assets'];
