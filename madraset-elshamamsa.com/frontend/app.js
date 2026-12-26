import './styles/app.css';
import '../js/theme-manager.js';
import { initializePwaInstall } from './pwa/install.js';
import { registerOfflineWorker } from './pwa/register.js';
import { showEarlyBell } from './early-bell.js';
import {
  Alert,
  Carousel,
  Collapse,
  Dropdown,
  Input,
  Modal,
  Ripple,
  Tab,
  Tooltip,
  initMDB,
} from 'mdb-ui-kit/js/mdb.es.min.js';

const mdbComponents = {
  Alert,
  Carousel,
  Collapse,
  Dropdown,
  Input,
  Modal,
  Ripple,
  Tab,
};

function getJQuery() {
  return window.jQuery || window.$ || null;
}

function initializePasswordToggles() {
  for (const button of document.querySelectorAll('[data-password-toggle]')) {
    const input = document.getElementById(button.dataset.passwordToggle);
    const icon = button.querySelector('i');
    if (input?.type !== 'password' || !icon) {
      continue;
    }

    button.addEventListener('click', () => {
      const reveal = input.type === 'password';
      input.type = reveal ? 'text' : 'password';
      button.setAttribute('aria-label', reveal ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
      icon.classList.toggle('fa-eye', !reveal);
      icon.classList.toggle('fa-eye-slash', reveal);
    });
    button.hidden = false;
  }
}

function setupCsrfAjaxHeaders() {
  const jQuery = getJQuery();
  const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute('content');

  if (!csrfToken || !jQuery) {
    return;
  }

  jQuery.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': csrfToken,
    },
  });
}

function loadExternalScript(src, options = {}) {
  const existingScript = document.querySelector(`script[src="${src}"]`);
  if (existingScript) {
    return Promise.resolve(existingScript);
  }

  return new Promise((resolve, reject) => {
    const script = document.createElement('script');
    script.src = src;
    script.async = options.async ?? false;
    script.defer = options.defer ?? true;

    if (options.id) {
      script.id = options.id;
    }

    script.onload = () => resolve(script);
    script.onerror = () => reject(new Error(`Failed to load script: ${src}`));
    document.head.appendChild(script);
  });
}

async function initializeSharedAssets() {
  const mdbApi = {
    ...mdbComponents,
    initMDB,
  };

  // Keep the global namespace for older page scripts while still tree-shaking MDB.
  window.mdb = {
    ...(window.mdb || {}),
    ...mdbApi,
  };
  initMDB(mdbComponents);

  initializePwaInstall(Modal, Tooltip);
  initializePasswordToggles();
  setupCsrfAjaxHeaders();

  const [toastifyModule] = await Promise.all([
    import('../js/toastify-js.js'),
    import('../js/api/index.js'),
  ]);

  const resolvedToastify = toastifyModule.default ?? toastifyModule;
  if (resolvedToastify) {
    window.Toastify = window.Toastify || resolvedToastify;
  }

}

function initializeNotifications() {
  const removeEarlyBell = showEarlyBell();
  void import('../js/onesignal.js').catch(removeEarlyBell);

  void loadExternalScript('https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js', {
    id: 'onesignal-sdk',
    defer: true,
  }).catch(removeEarlyBell);
}

async function initializeDeferredAssets() {
  if (document.querySelector('.chatbot-toggler') && document.querySelector('.chatbot')) {
    await import('../chatbot/chatbot.js?v=1');
  }
}

async function bootstrapSharedAssets() {
  if (['localhost', '127.0.0.1'].includes(location.hostname) &&
      new URLSearchParams(location.search).has('notification-preview')) {
    await initializeSharedAssets();
    const { mountNotificationPreview } = await import('./notification-bell.js');
    mountNotificationPreview();
    return;
  }
  void registerOfflineWorker().catch(() => {});
  initializeNotifications();
  await initializeSharedAssets();

  if (document.readyState === 'complete') {
    void initializeDeferredAssets();
    return;
  }

  window.addEventListener('load', () => {
    void initializeDeferredAssets();
  }, { once: true });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    void bootstrapSharedAssets();
  }, { once: true });
} else {
  void bootstrapSharedAssets();
}
