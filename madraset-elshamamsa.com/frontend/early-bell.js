// OneSignal draws its bell only after its SDK, settings and styles arrive, which
// takes several seconds on a phone. Show the same bell right away, then hand over.
const giveUpAfter = 30 * 1000;
const realBell = '#onesignal-bell-container .onesignal-bell-launcher-button';

// OneSignal draws its button before it can fill the dialog, so an early tap may
// open an empty one. Close it and try again until the dialog has something to show.
async function passTapOn(button) {
  const dialog = document.getElementById('onesignal-bell-dialog');
  for (let attempt = 0; attempt < 20; attempt++) {
    button.click();
    await new Promise(resolve => setTimeout(resolve, 250));
    if (!dialog || dialog.innerText.trim()) return;
    if (dialog.matches(':popover-open')) dialog.hidePopover();
  }
}

export function showEarlyBell() {
  if (!('Notification' in window && 'PushManager' in window && 'serviceWorker' in navigator) ||
      Notification.permission === 'granted') {
    return () => {};
  }

  // Keeps OneSignal's own bell full size until the visitor allows notifications.
  const root = document.documentElement;
  root.classList.add('push-not-allowed');
  void navigator.permissions?.query({ name: 'notifications' }).then(status => {
    status.addEventListener('change', () => {
      root.classList.toggle('push-not-allowed', status.state !== 'granted');
    });
  }).catch(() => {});

  const bell = document.createElement('button');
  bell.type = 'button';
  bell.className = 'early-bell d-print-none';
  bell.setAttribute('aria-label', 'الإشعارات');
  bell.innerHTML = '<svg viewBox="0 0 99.7 99.7" aria-hidden="true"><path fill="currentColor" d="M50.1 66.2H27.7s-2-.2-2-2.1c0-1.9 1.7-2 1.7-2s6.7-3.2 6.7-5.5S33 52.7 33 43.3s6-16.6 13.2-16.6c0 0 1-2.4 3.9-2.4 2.8 0 3.8 2.4 3.8 2.4 7.2 0 13.2 7.2 13.2 16.6s-1 11-1 13.3c0 2.3 6.7 5.5 6.7 5.5s1.7.1 1.7 2c0 1.8-2.1 2.1-2.1 2.1H50.1zm-7.2 2.3h14.5s-1 6.3-7.2 6.3-7.3-6.3-7.3-6.3z"/><ellipse fill="none" stroke="currentColor" stroke-width="3" cx="49.9" cy="49.9" rx="37.4" ry="36.9"/></svg>';

  let tapped = false;
  bell.addEventListener('click', () => {
    tapped = true;
    bell.classList.add('is-waiting');
    bell.setAttribute('aria-busy', 'true');
  });

  const remove = () => {
    observer.disconnect();
    clearTimeout(timer);
    bell.remove();
  };
  const observer = new MutationObserver(() => {
    const ready = document.querySelector(realBell);
    if (!ready) return;
    remove();
    if (tapped) void passTapOn(ready);
  });
  const timer = setTimeout(remove, giveUpAfter);
  observer.observe(document.body, { childList: true, subtree: true });
  document.body.append(bell);
  return remove;
}
