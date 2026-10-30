import './styles/app.css';
import '../js/theme-manager.js';
import {
  Alert,
  Carousel,
  Collapse,
  Dropdown,
  Input,
  Modal,
  Ripple,
  Tab,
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

  setupCsrfAjaxHeaders();

  if (document.querySelector('[data-content-editor]')) {
    await import('./content-editor.js');
  }
  if (document.querySelector('[data-content-preview]')) {
    await import('./content-preview.js');
  }
  // Private authoring pages need no account hydration, announcements or remote integrations.
  if (document.querySelector('[data-content-editor], [data-content-preview]')) return;

  const [toastifyModule] = await Promise.all([
    import('../js/toastify-js.js'),
    import('../js/api/index.js'),
  ]);

  const resolvedToastify = toastifyModule.default ?? toastifyModule;
  if (resolvedToastify) {
    window.Toastify = window.Toastify || resolvedToastify;
  }

}

async function initializeDeferredAssets() {
  if (document.querySelector('[data-content-editor], [data-content-preview]')) return;
  void import('../js/onesignal.js').catch(() => {});

  void loadExternalScript('https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js', {
    id: 'onesignal-sdk',
    defer: true,
  });

  if (document.querySelector('.chatbot-toggler') && document.querySelector('.chatbot')) {
    await import('../chatbot/chatbot.js?v=1');
  }
}

async function bootstrapSharedAssets() {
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
