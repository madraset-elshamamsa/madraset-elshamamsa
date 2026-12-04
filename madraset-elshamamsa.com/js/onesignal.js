import { workerURL, workerScope } from '../frontend/pwa/register.js';

let initialization;

export function enableNotifications() {
  if (!initialization) {
    initialization = new Promise((resolve, reject) => {
      const script = document.createElement('script');
      script.src = 'https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js';
      script.onerror = () => {
        script.remove();
        initialization = undefined;
        reject(new Error('Notification SDK could not load'));
      };
      script.onload = () => {
        window.OneSignalDeferred.push(async sdk => {
          try {
            await sdk.init({
              appId: 'fb3f1bda-f05d-4f01-aad8-fd3a18f8816c',
              serviceWorkerPath: workerURL.slice(1),
              serviceWorkerParam: { scope: workerScope },
              notifyButton: { enable: false },
              promptOptions: { slidedown: { prompts: [] } },
            });
            resolve(sdk);
          } catch (error) { reject(error); }
        });
      };
      window.OneSignalDeferred ??= [];
      document.head.appendChild(script);
    });
  }
  return initialization.then(async sdk => {
    await sdk.User.PushSubscription.optIn();
    if (!sdk.User.PushSubscription.optedIn) throw new Error('Subscription incomplete');
  });
}

export async function currentSubscription() {
  const registration = await navigator.serviceWorker.getRegistration(workerScope);
  return await registration?.pushManager?.getSubscription();
}
