export const workerURL = '/OneSignalSDKWorker.js';
export const workerScope = '/';

export async function registerOfflineWorker() {
    const serviceWorker = navigator.serviceWorker;
    if (!serviceWorker) return;
    const navigationWorker = serviceWorker.controller;

    const registration = await serviceWorker.register(workerURL, {
        scope: workerScope,
        updateViaCache: 'none'
    });
    const warmed = new WeakSet();
    const warm = () => {
        const active = registration.active;
        if (!navigator.onLine || active?.state !== 'activated' || warmed.has(active)) return;
        active.postMessage({ type: 'pwa:warm', url: navigationWorker === active ? null : location.href });
        warmed.add(active);
    };
    const watch = worker => worker?.addEventListener('statechange', warm);
    watch(registration.installing);
    watch(registration.waiting);
    watch(registration.active);
    registration.addEventListener('updatefound', () => watch(registration.installing));
    serviceWorker.addEventListener('controllerchange', warm);
    window.addEventListener('online', warm);
    warm();
}
