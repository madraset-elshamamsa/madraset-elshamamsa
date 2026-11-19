(() => {
    const serviceWorker = navigator.serviceWorker;
    const mounts = [...document.querySelectorAll('[data-pwa-menu]')].map(mount => {
        if (mount.localName !== 'details') return mount;
        const replacement = document.createElement('span');
        replacement.hidden = true;
        mount.replaceWith(replacement);
        return replacement;
    });
    if (!mounts.length) return;
    const history = window.RecentReadingHistory;

    const reader = document.body.classList.contains('pwa-reader');
    const retry = document.querySelector('[data-pwa-retry]');
    const status = document.querySelector('[data-pwa-retry-status]');
    const checked = document.querySelector('[data-pwa-check-time] time');
    const navigation = performance.getEntriesByType('navigation')[0];
    const readable = !reader || !!document.querySelector('script#pwa-copy');
    if (window === window.top && readable && !(navigation?.responseStatus >= 400)) {
        history?.record(document.body.dataset.readingKey ?? location.href, document.title.split('|')[0]);
    }
    if (reader) {
        let theme = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        try {
            const saved = localStorage.getItem('madraset-theme');
            if (['light', 'dark'].includes(saved)) theme = saved;
        } catch {
            // The reader can still use the system theme when storage is blocked.
        }
        document.documentElement.dataset.mdbTheme = theme;
        document.documentElement.dataset.bsTheme = theme;
    }
    if (checked) {
        checked.textContent = new Intl.DateTimeFormat('ar-EG', { dateStyle: 'medium', timeStyle: 'short' })
            .format(new Date(checked.dateTime));
        checked.closest('[data-pwa-check-time]').hidden = false;
    }
    for (const image of document.querySelectorAll('[data-pwa-optional-image]')) {
        const hide = () => { image.hidden = true; };
        image.addEventListener('error', hide, { once: true });
        if (image.complete && !image.naturalWidth) hide();
    }

    const offlineView = document.body.hasAttribute('data-pwa-offline-view') || !!checked;
    let offline = !navigator.onLine || offlineView;
    const navbar = mounts[0].closest('header') ?? mounts[0].closest('.fixed-top');
    let connection = document.querySelector('[data-pwa-connection]');
    if (!connection && navbar) {
        connection = document.createElement('div');
        connection.setAttribute('data-pwa-connection', '');
        connection.hidden = true;
        (mounts[0].closest('.fixed-top') ?? navbar).append(connection);
    }
    let reconnectAction;
    let connectionCheck;
    let connectionRevision = 0;
    let recoveryTimer;
    const pageShortcut = document.querySelector('[data-pwa-open]');
    if (connection) {
        connection.dir = 'rtl';
        connection.innerHTML = `<div class="alert mb-0 rounded-0 px-3 py-2" data-pwa-connection-alert>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span aria-hidden="true" data-pwa-connection-icon></span>
                <span role="status" data-pwa-connection-message></span>
                ${pageShortcut ? '' : `<button type="button" class="btn btn-link text-reset btn-sm px-1 py-0" data-pwa-open
                    aria-haspopup="dialog" aria-expanded="false" hidden>تقدر تفتح الصفحات المحفوظة</button>`}
                <button type="button" class="btn btn-outline-info btn-sm" data-pwa-reload hidden>إعادة تحميل الصفحة</button>
            </div>
        </div>`;
        reconnectAction = connection.querySelector('[data-pwa-reload]');
        const fixedNavbar = connection.closest('.fixed-top');
        if (fixedNavbar) {
            // The site's fixed navbar takes no layout space. Reserve the
            // notice height so it does not cover the start of the article.
            const spacer = document.createElement('div');
            spacer.setAttribute('aria-hidden', 'true');
            fixedNavbar.after(spacer);
            new ResizeObserver(() => {
                spacer.style.blockSize = `${connection.getBoundingClientRect().height}px`;
            }).observe(connection);
        }
    }
    let hasLibrary = false;
    let entries = [];
    let revision = 0;
    let modal;
    let element;
    let launcher;
    let library;
    let opening = false;
    const quickMenus = [];

    function accountHint() {
        return `<div class="small text-muted mt-3" data-history-account-hint>
            <p class="mb-1">⭐ عايز ترجع لصفحة بعدين؟ لو عندك حساب، اضغط النجمة في الصفحة وهتلاقيها في «مكتبتي» في حسابك. مسح سجل الزيارات مش بيمسح الصفحات اللي نجّمتها.</p>
            <a href="/myAccount.php#activity-pills" data-history-account>افتح مكتبتي في حسابي</a>
            <span data-history-account-offline hidden>النجمة وفتح مكتبتي محتاجين اتصال بالإنترنت.</span>
        </div>`;
    }

    function updateAccountHints() {
        for (const hint of document.querySelectorAll('[data-history-account-hint]')) {
            hint.querySelector('[data-history-account]').hidden = offline;
            hint.querySelector('[data-history-account-offline]').hidden = !offline;
        }
    }

    function renderQuickLinks() {
        for (const quick of quickMenus) {
            const list = quick.menu.querySelector('[data-history-quick-list]');
            list.replaceChildren();
            const recent = history?.list().slice(0, 20) ?? [];
            quick.menu.querySelector('[data-history-quick-empty]').hidden = recent.length > 0;
            for (const entry of recent) {
                const link = document.createElement('a');
                link.className = 'dropdown-item text-wrap py-2';
                link.href = entry.key;
                link.textContent = entry.title;
                const time = document.createElement('time');
                time.className = 'd-block small text-muted';
                time.dateTime = new Date(entry.visited).toISOString();
                time.textContent = new Intl.DateTimeFormat('ar-EG', { dateStyle: 'medium', timeStyle: 'short' }).format(entry.visited);
                link.append(time);
                list.append(link);
            }
        }
        updateAccountHints();
    }

    function sizeQuickMenu(quick) {
        // The navbar can wrap on narrow screens, so reserve its actual height.
        const height = Math.min(innerHeight, window.visualViewport?.height ?? innerHeight);
        const available = Math.max(0, height - quick.button.getBoundingClientRect().bottom - 16);
        quick.menu.style.maxBlockSize = `${available}px`;
    }

    function normalize(value) {
        return value.normalize('NFKD').toLocaleLowerCase('ar').replace(/[\p{M}ـ]/gu, '').trim();
    }

    function render() {
        if (!element) return;
        const container = element.querySelector('[data-pwa-list]');
        const search = normalize(element.querySelector('[data-pwa-search]').value);
        const sort = element.querySelector('[data-pwa-sort]').value;
        const availableOnly = element.querySelector('[data-history-available]').checked;
        const available = new Map(entries.map(entry => [entry.key, entry]));
        const recent = availableOnly ? entries.filter(entry => entry.group === 'reading') : history?.list() ?? [];
        const matching = recent.filter(entry => normalize(entry.title).includes(search));
        if (sort === 'title') matching.sort((first, second) => first.title.localeCompare(second.title, 'ar'));
        const landings = offline || availableOnly ? entries.filter(entry => entry.group === 'landings' && normalize(entry.title).includes(search)) : [];
        if (sort === 'title') landings.sort((first, second) => first.title.localeCompare(second.title, 'ar'));
        container.replaceChildren();
        element.querySelector('[data-history-filter]').hidden = !hasLibrary;
        element.querySelector('[data-history-clear]').disabled = !(history?.list().length);
        if (history && !history.persistent) {
            element.querySelector('[data-history-feedback]').textContent = 'إعدادات المتصفح تمنع حفظ سجل القراءات على الجهاز.';
        }
        element.querySelector('[data-pwa-empty]').textContent = matching.length || landings.length ? '' :
            (search ? 'مافيش صفحات مطابقة للبحث.' : availableOnly ? 'مافيش صفحات محفوظة بدون إنترنت لسه.' : 'الصفحات اللي تقراها هتظهر هنا.');
        for (const [pages, label] of [[matching, availableOnly ? 'الصفحات المحفوظة' : 'قراءاتك الأخيرة'], [landings, 'الصفحات الرئيسية']]) {
            if (!pages.length) continue;
            const heading = document.createElement('h3');
            heading.className = 'h6 mt-3';
            heading.textContent = label;
            const list = document.createElement('ul');
            list.className = 'list-group list-group-light list-unstyled mb-2';
            for (const entry of pages) {
                const url = new URL(entry.key, location.origin);
                if (url.origin !== location.origin || url.username || url.password) continue;
                const link = document.createElement('a');
                link.className = 'list-group-item list-group-item-action px-3';
                link.href = url.href;
                link.textContent = entry.title;
                if (available.has(entry.key)) {
                    const badge = document.createElement('small');
                    badge.className = 'd-block text-success mt-1';
                    badge.textContent = 'متاح بدون إنترنت';
                    link.append(badge);
                } else if (offline) {
                    const notice = document.createElement('small');
                    notice.className = 'd-block text-muted mt-1';
                    notice.textContent = 'يتطلب اتصال بالإنترنت';
                    link.append(notice);
                }
                if (entry.visited) {
                    const time = document.createElement('time');
                    time.dateTime = new Date(entry.visited).toISOString();
                    time.className = 'd-block small text-muted';
                    time.textContent = new Intl.DateTimeFormat('ar-EG', { dateStyle: 'medium', timeStyle: 'short' }).format(entry.visited);
                    link.append(time);
                }
                const item = document.createElement('li');
                item.append(link);
                list.append(item);
            }
            container.append(heading, list);
        }
    }

    function loadComponents() {
        if (window.mdb?.Modal && window.mdb?.Dropdown) return Promise.resolve(window.mdb);
        if (!library) {
            library = new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = '/js/2025/mdb.umd.min.js';
                script.onload = () => window.mdb?.Modal && window.mdb?.Dropdown ? resolve(window.mdb) : reject(new Error('MDB navigation unavailable'));
                script.onerror = reject;
                document.head.append(script);
            }).catch(error => { library = undefined; throw error; });
        }
        return library;
    }

    async function open(trigger) {
        if (opening || launcher) return;
        opening = true;
        let Modal;
        try {
            ({ Modal } = await loadComponents());
        } finally {
            opening = false;
        }
        if (!element) {
            document.body.insertAdjacentHTML('beforeend', `
                <div class="modal fade" id="pwa-saved-pages" tabindex="-1" aria-labelledby="pwa-saved-title" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title h5" id="pwa-saved-title">قراءاتك الأخيرة</h2>
                                <button type="button" class="btn-close" data-pwa-close aria-label="إغلاق"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-2">
                                    <label class="col-sm-7 small">ابحث في الصفحات
                                        <input class="form-control mt-1" type="search" data-pwa-search>
                                    </label>
                                    <label class="col-sm-5 small">الترتيب
                                        <select class="form-select mt-1" data-pwa-sort>
                                            <option value="recent">آخر فتح</option>
                                            <option value="title">العنوان</option>
                                        </select>
                                    </label>
                                </div>
                                <label class="form-check mt-3" data-history-filter hidden>
                                    <input type="checkbox" class="form-check-input" data-history-available>
                                    <span class="form-check-label">المتاح بدون إنترنت فقط</span>
                                </label>
                                <p class="small text-muted mt-3" data-pwa-empty role="status"></p>
                                <div data-pwa-list></div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-outline-danger btn-sm" data-history-clear>مسح السجل</button>
                                    <p class="small mt-2 mb-0" role="status" data-history-feedback></p>
                                    ${accountHint()}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`);
            element = document.getElementById('pwa-saved-pages');
            modal = new Modal(element);
            element.querySelector('[data-pwa-close]').addEventListener('click', () => modal.hide());
            element.querySelector('[data-pwa-search]').addEventListener('input', render);
            element.querySelector('[data-pwa-sort]').addEventListener('change', render);
            element.querySelector('[data-history-available]').addEventListener('change', render);
            element.querySelector('[data-history-clear]').addEventListener('click', () => {
                history?.clear();
                render();
                element.querySelector('[data-history-feedback]').textContent = history?.persistent
                    ? 'تم مسح سجل القراءات.' : 'تعذر حفظ التغيير في إعدادات المتصفح الحالية.';
            });
            element.addEventListener('shown.mdb.modal', () => {
                element.querySelector('[data-pwa-search]').focus();
            });
            element.addEventListener('hidden.mdb.modal', () => {
                const previousLauncher = launcher;
                launcher = undefined;
                previousLauncher?.setAttribute('aria-expanded', 'false');
                previousLauncher?.focus();
            });
        }
        launcher = trigger;
        element.querySelector('[data-history-feedback]').textContent = '';
        element.querySelector('[data-history-available]').checked = trigger.hasAttribute('data-pwa-open') && hasLibrary;
        launcher.setAttribute('aria-expanded', 'true');
        render();
        updateAccountHints();
        modal.show();
        refresh().catch(() => {});
    }

    const shortcuts = [...document.querySelectorAll('[data-pwa-open]')];
    const bookIcon = `<svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 6c-2.5-2.2-6-2.5-9-1.5v14c3-1 6.5-.7 9 1.5 2.5-2.2 6-2.5 9-1.5v-14c-3-1-6.5-.7-9 1.5Zm0 0v14"/>
        </svg>`;
    // Inline clock artwork also works in public readers without icon-font CSS.
    const clockIcon = `<svg class="fa-solid fa-clock-rotate-left" width="21" height="21" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M3 11a9 9 0 1 1 2.6 7.4M3 4v7h7M12 7v5l3 2"/></svg>`;
    const bookButtons = mounts.map((mount, index) => {
        mount.classList.add('dropdown');
        mount.innerHTML = `<button class="btn btn-link btn-sm text-body px-2 py-2" type="button"
            aria-label="قراءاتك الأخيرة" title="قراءاتك الأخيرة" aria-haspopup="true" aria-expanded="false"></button>
            <div class="dropdown-menu dropdown-menu-end shadow overflow-auto p-0" id="pwa-recent-${index}" dir="rtl">
                <h2 class="h6 px-3 pt-3 pb-2 mb-0">آخر الزيارات</h2>
                <p class="small text-muted px-3" data-history-quick-empty>الصفحات اللي تزورها هتظهر هنا.</p>
                <div class="overflow-auto" data-history-quick-list></div>
                <div class="border-top p-3">
                    <button type="button" class="btn btn-outline-primary btn-sm w-100 dropdown-item" data-history-all>عرض كل السجل</button>
                    ${accountHint()}
                </div>
            </div>`;
        const button = mount.querySelector('button');
        const menu = mount.querySelector('.dropdown-menu');
        // MDB's delegated arrow-key handler includes the footer actions too.
        menu.querySelector('[data-history-account]').classList.add('dropdown-item', 'text-primary', 'px-0', 'text-wrap');
        // MDB has no utility for viewport-bounded dropdown width/list height.
        menu.style.inlineSize = 'min(22rem, calc(100vw - 2rem))';
        menu.style.maxBlockSize = 'calc(100dvh - 5rem)';
        menu.querySelector('[data-history-quick-list]').style.maxBlockSize = 'min(40vh, 18rem)';
        const quick = { mount, button, menu, dropdown: null, loading: false };
        quickMenus.push(quick);
        menu.querySelector('[data-history-all]').addEventListener('click', () => {
            quick.dropdown?.hide();
            open(button).catch(() => { button.title = 'تعذر فتح سجل القراءات. حاول تاني.'; });
        });
        mount.addEventListener('keydown', event => {
            if (!menu.classList.contains('show')) return;
            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopPropagation();
                quick.dropdown?.hide();
                button.focus();
            } else if (['Home', 'End'].includes(event.key)) {
                event.preventDefault();
                event.stopPropagation();
                const items = [...menu.querySelectorAll('a, button')].filter(item => !item.hidden);
                items[event.key === 'Home' ? 0 : items.length - 1]?.focus();
            }
        });
        document.addEventListener('click', event => {
            if (!mount.contains(event.target) || event.target.closest('a')) quick.dropdown?.hide();
        });
        mount.addEventListener('focusout', () => {
            requestAnimationFrame(() => {
                if (!mount.contains(document.activeElement)) quick.dropdown?.hide();
            });
        });
        return button;
    });
    const resizeQuickMenus = () => quickMenus.forEach(sizeQuickMenu);
    addEventListener('resize', resizeQuickMenus);
    window.visualViewport?.addEventListener('resize', resizeQuickMenus);
    for (const trigger of [...bookButtons, ...shortcuts]) {
        trigger.addEventListener('click', async () => {
            try {
                const quick = quickMenus.find(item => item.button === trigger);
                if (!quick || offline) { await open(trigger); return; }
                if (quick.loading) return;
                quick.loading = true;
                try {
                    const { Dropdown } = await loadComponents();
                    if (offline) return;
                    renderQuickLinks();
                    sizeQuickMenu(quick);
                    if (!quick.dropdown) {
                        quick.dropdown = new Dropdown(trigger, {
                            dropdownAnimation: 'off',
                            // MDB normally disables Popper positioning inside navbars.
                            // Enable its viewport bounds for the wider history panel.
                            popperConfig: config => ({ ...config, strategy: 'fixed', modifiers: [
                                ...config.modifiers,
                                { name: 'applyStyles', enabled: true },
                                { name: 'preventOverflow', options: { padding: 8 } },
                                { name: 'offset', options: { offset: [0, 8] } },
                            ] }),
                        });
                        // Creation happens after this click's delegated handler.
                        // Subsequent clicks are toggled once by MDB itself.
                        quick.dropdown.toggle();
                    }
                } finally { quick.loading = false; }
            } catch {
                trigger.title = 'تعذر فتح سجل القراءات. حاول تاني.';
            }
        });
    }

    function toggleVisibility() {
        const canBrowseSaved = offline && (hasLibrary || offlineView);
        mounts.forEach(mount => { mount.hidden = false; });
        for (const quick of quickMenus) {
            const mode = offline ? 'offline' : 'online';
            if (quick.button.dataset.historyMode !== mode) {
                quick.dropdown?.hide();
                if (offline && quick.dropdown) {
                    quick.dropdown.dispose();
                    quick.dropdown = null;
                }
                quick.button.dataset.historyMode = mode;
                quick.button.innerHTML = offline ? bookIcon : clockIcon;
                quick.button.setAttribute('aria-haspopup', offline ? 'dialog' : 'true');
                quick.button.setAttribute('aria-controls', offline ? 'pwa-saved-pages' : quick.menu.id);
            }
        }
        updateAccountHints();
        shortcuts.forEach(button => { button.hidden = !canBrowseSaved; });
        if (retry) retry.hidden = !offline;
        if (offlineView && offline && !recoveryTimer) {
            recoveryTimer = setInterval(() => {
                if (!document.hidden && navigator.onLine) reconnect();
            }, 15_000);
        } else if (!offline && recoveryTimer) {
            clearInterval(recoveryTimer);
            recoveryTimer = undefined;
        }
        if (!connection) return;
        const state = offline ? 'offline' : offlineView ? 'reconnected' : 'hidden';
        if (connection.dataset.state === state) return;
        connection.dataset.state = state;
        const alert = connection.querySelector('[data-pwa-connection-alert]');
        alert.classList.toggle('alert-warning', offline);
        alert.classList.toggle('alert-info', !offline);
        connection.hidden = state === 'hidden';
        reconnectAction.hidden = state !== 'reconnected';
        connection.querySelector('[data-pwa-connection-icon]').textContent = offline ? '📵' : '🌐';
        connection.querySelector('[data-pwa-connection-message]').textContent = offline
            ? 'ممكن تتأكد إنك واصل بالإنترنت؟'
            : state === 'reconnected' ? 'رجع الاتصال بالإنترنت.' : '';
    }

    async function refresh() {
        if (!serviceWorker) return;
        const current = ++revision;
        const worker = serviceWorker.controller ?? (await serviceWorker.getRegistration())?.active;
        if (!worker) return;
        const channel = new MessageChannel();
        const timeout = setTimeout(() => channel.port1.close(), 1500);
        channel.port1.onmessage = ({ data }) => {
            clearTimeout(timeout);
            channel.port1.close();
            if (current !== revision) return;
            hasLibrary = Array.isArray(data);
            entries = hasLibrary ? data : [];
            if (hasLibrary) history?.importCached(data);
            toggleVisibility();
            render();
        };
        worker.postMessage({ type: 'pwa:list' }, [channel.port2]);
    }

    async function warm(type) {
        if (!serviceWorker || !navigator.onLine) return;
        const registration = await serviceWorker.ready;
        registration.active?.postMessage({ type, url: serviceWorker.controller ? null : location.href });
    }

    function checkConnection() {
        if (connectionCheck) return connectionCheck;
        if (!navigator.onLine) return Promise.resolve(false);
        const current = connectionRevision;
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 5000);
        const check = fetch('/pwa/public-routes.php', {
            method: 'HEAD', cache: 'no-store', credentials: 'omit', redirect: 'error', signal: controller.signal
        }).then(response => current === connectionRevision && response.ok &&
            /^application\/json\b/i.test(response.headers.get('content-type') ?? ''))
            .catch(() => false).finally(() => {
                clearTimeout(timeout);
                if (connectionCheck === check) connectionCheck = undefined;
            });
        connectionCheck = check;
        return check;
    }

    async function reconnect() {
        if (!await checkConnection()) return;
        offline = false;
        if (status) status.textContent = '';
        toggleVisibility();
        warm('pwa:reconnect').catch(() => {});
    }

    function reloadPage() {
        if (location.pathname === '/pwa/offline.html') location.assign('/');
        else location.reload();
    }

    let renderQueued = false;
    window.addEventListener('reading-history:changed', () => {
        if (renderQueued) return;
        renderQueued = true;
        requestAnimationFrame(() => { renderQueued = false; render(); renderQuickLinks(); });
    });
    serviceWorker?.addEventListener('message', ({ data }) => {
        if (data?.type === 'pwa:changed') refresh().catch(() => {});
    });
    serviceWorker?.addEventListener('controllerchange', () => {
        revision++;
        entries = [];
        hasLibrary = false;
        if (element) element.querySelector('[data-history-available]').checked = false;
        toggleVisibility();
        render();
        refresh().catch(() => {});
    });
    addEventListener('offline', () => {
        connectionRevision++;
        connectionCheck = undefined;
        offline = true;
        toggleVisibility();
        refresh().catch(() => {});
    });
    addEventListener('online', reconnect);
    addEventListener('focus', () => {
        if (offline && navigator.onLine) reconnect();
    });
    reconnectAction?.addEventListener('click', reloadPage);
    retry?.addEventListener('click', async () => {
        retry.disabled = true;
        try {
            if (!await checkConnection()) throw new Error('Connection unavailable');
            reloadPage();
        } catch {
            if (offline && status) status.textContent = 'اتصل بالإنترنت وحاول تاني.';
            retry.disabled = false;
        }
    });
    toggleVisibility();
    serviceWorker?.ready.then(() => {
        refresh().catch(() => {});
    });
})();
