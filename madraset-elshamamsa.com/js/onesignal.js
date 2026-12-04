import { workerURL, workerScope } from '../frontend/pwa/register.js';

// Initialize OneSignal
window.OneSignalDeferred = window.OneSignalDeferred || [];
OneSignalDeferred.push(async function (OneSignal) {
  await OneSignal.init({
    appId: "fb3f1bda-f05d-4f01-aad8-fd3a18f8816c",
    serviceWorkerPath: workerURL.slice(1),
    serviceWorkerParam: { scope: workerScope },
  });
});
