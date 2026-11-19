export function enablePushOnlyRecovery(offlineCaches) {
    self.addEventListener('install', event => event.waitUntil(self.skipWaiting()));
    self.addEventListener('activate', event => {
        event.waitUntil(Promise.all(offlineCaches.map(name => caches.delete(name))).then(() => self.clients.claim()));
    });
}
