const installedKey = 'shamamsa-pwa-installed';
const playPackageId = 'com.madrasetelshamamsa.app';
const playWindowKey = 'shamamsa-pwa-play-window';
const standalone = window.matchMedia('(display-mode: standalone)');
const appleMobile = /iPad|iPhone|iPod/.test(navigator.userAgent) ||
  (/Macintosh/.test(navigator.userAgent) && navigator.maxTouchPoints > 1);
const playWindow = detectPlayWindow();

let installOffer;
let prompting = false;
let installed = false;
let updateControls = () => {};

function detectPlayWindow() {
  const playReferrer = `android-app://${playPackageId}`;
  const launchedFromPlay = document.referrer === playReferrer || document.referrer === `${playReferrer}/`;
  try {
    if (launchedFromPlay) window.sessionStorage.setItem(playWindowKey, playPackageId);
    else if (!window.opener) return window.sessionStorage.getItem(playWindowKey) === playPackageId;
  } catch {
    // The launch referrer also works when window storage is unavailable.
  }
  return launchedFromPlay;
}

function readInstallation() {
  try {
    installed ||= window.localStorage.getItem(installedKey) === '1';
  } catch {
    // Installation can still be observed for this page when storage is blocked.
  }
}

function isStandalone() {
  return standalone.matches || navigator.standalone === true;
}

function promotionAllowed() {
  return !installed && !playWindow && !isStandalone();
}

// The browser can offer installation before the shared UI is initialized.
window.addEventListener('beforeinstallprompt', event => {
  if (playWindow || isStandalone() || typeof event.prompt !== 'function' ||
      !document.querySelectorAll('[data-pwa-install]').length) return;
  event.preventDefault();
  // A fresh browser offer can follow an uninstall, even if storage kept the marker.
  installed = false;
  try {
    window.localStorage.removeItem(installedKey);
  } catch {
    // The live offer still applies when storage is blocked.
  }
  installOffer = event;
  updateControls();
});

window.addEventListener('appinstalled', () => {
  if (playWindow) return;
  installed = true;
  installOffer = undefined;
  try {
    window.localStorage.setItem(installedKey, '1');
  } catch {
    // The in-memory observation still applies.
  }
  updateControls();
});

export function initializePwaInstall(Modal, Tooltip) {
  const buttons = [...document.querySelectorAll('[data-pwa-install]')];
  if (!buttons.length) return;

  const panels = document.querySelectorAll('[data-pwa-install-panel]');
  const dialog = document.getElementById('pwaInstallInstructions');
  const manualAvailable = appleMobile && !!dialog;
  const toolbarButton = document.querySelector('[data-pwa-install-tooltip]');
  const tooltip = toolbarButton && Tooltip.getOrCreateInstance(toolbarButton);
  let dialogTrigger;

  updateControls = () => {
    const visible = promotionAllowed() && (prompting || !!installOffer || manualAvailable);
    if (!visible) tooltip?.hide();
    for (const button of buttons) button.hidden = !visible;
    for (const panel of panels) panel.hidden = !visible;
    if (dialogTrigger && !promotionAllowed()) Modal.getInstance(dialog)?.hide();
  };

  for (const button of buttons) {
    button.addEventListener('click', async () => {
      if (!promotionAllowed() || prompting) return;
      if (installOffer) {
        const offer = installOffer;
        installOffer = undefined;
        prompting = true;
        tooltip?.hide();
        try {
          await offer.prompt();
        } catch {
          // A consumed or rejected offer must not be reused.
        } finally {
          prompting = false;
          updateControls();
        }
      } else if (manualAvailable) {
        tooltip?.hide();
        dialogTrigger = button;
        Modal.getOrCreateInstance(dialog).show(button);
      }
    });
  }

  if (manualAvailable) {
    dialog.addEventListener('shown.mdb.modal', () => {
      if (promotionAllowed()) dialog.querySelector('.btn-close')?.focus();
      else Modal.getInstance(dialog)?.hide();
    });
    dialog.addEventListener('hidden.mdb.modal', () => {
      if (dialogTrigger && !dialogTrigger.hidden) dialogTrigger.focus();
      dialogTrigger = undefined;
    });
  }

  standalone.addEventListener?.('change', updateControls);
  window.addEventListener('storage', event => {
    if (event.key !== installedKey) return;
    installed = event.newValue === '1';
    if (installed) installOffer = undefined;
    updateControls();
  });
  window.addEventListener('pageshow', () => {
    readInstallation();
    updateControls();
  });
  readInstallation();
  updateControls();
}
