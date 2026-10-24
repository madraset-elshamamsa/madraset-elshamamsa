(() => {
    'use strict';
    const base = '/api/index.php/elearning/';
    const digits = new Intl.NumberFormat('ar-EG');

    function showSocialToast(message, destination) {
        if (typeof window.Toastify !== 'function') return false;
        try {
            const options = {
                text: message, duration: 5000, close: true,
                gravity: 'top', position: 'right', stopOnFocus: true,
            };
            if (destination) {
                options.destination = destination;
                options.newWindow = false;
            }
            const toast = window.Toastify(options).showToast();
            if (destination && toast.toastElement) {
                toast.toastElement.setAttribute('role', 'link');
                toast.toastElement.tabIndex = 0;
                toast.toastElement.addEventListener('focusin', () => {
                    window.clearTimeout(toast.toastElement.timeOutValue);
                });
                toast.toastElement.addEventListener('mouseleave', () => {
                    if (toast.toastElement.contains(document.activeElement)) {
                        window.clearTimeout(toast.toastElement.timeOutValue);
                    }
                });
                toast.toastElement.addEventListener('focusout', event => {
                    if (toast.toastElement.contains(event.relatedTarget) || toast.toastElement.matches(':hover')) return;
                    toast.toastElement.timeOutValue = window.setTimeout(() => toast.hideToast(), options.duration);
                });
                toast.toastElement.addEventListener('keydown', event => {
                    if (event.target !== toast.toastElement) return;
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        toast.toastElement.click();
                    }
                });
            }
            return true;
        } catch {
            return false;
        }
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            credentials: 'same-origin', ...options,
            headers: { Accept: 'application/json', ...options.headers },
        });
        if (!response.ok) {
            const error = new Error('HTTP ' + response.status);
            error.status = response.status;
            throw error;
        }
        return response.json();
    }

    function setupToolbar(root) {
        const lessonId = Number(root.dataset.lessonId);
        const endpoint = base + 'lesson_social';
        const like = root.querySelector('[data-social-like]');
        const copy = root.querySelector('[data-social-copy]');
        const books = root.querySelector('[data-social-books]');
        const retry = root.querySelector('[data-social-retry]');
        const login = root.querySelector('[data-social-login]');
        const status = root.querySelector('[data-social-status]');
        let session, loading, liked = false, writing = false;
        let queue = Promise.resolve();

        function render(stats) {
            root.querySelectorAll('[data-social-count]').forEach(counter => {
                const count = Number(stats[counter.dataset.socialCount] || 0);
                counter.textContent = digits.format(count);
                counter.hidden = count <= 0;
            });
            liked = !!stats.userLiked;
            like.setAttribute('aria-pressed', String(liked));
            const likeLabel = liked ? 'إزالة الإعجاب بالدرس من المحفوظات' : 'الإعجاب بالدرس وحفظه';
            like.setAttribute('aria-label', likeLabel);
            like.setAttribute('title', likeLabel);
            root.querySelector('[data-social-like-label]').textContent = liked ? 'محفوظ عندك' : 'إعجاب وحفظ';
            root.querySelector('[data-social-like-icon]').className = (liked ? 'fas' : 'far') + ' fa-star fa-lg';
        }

        async function bootstrap() {
            if (loading) return loading;
            like.disabled = true;
            retry.hidden = true;
            loading = request(endpoint + '?lesson_id=' + lessonId).then(data => {
                session = data;
                render(data.stats);
                like.disabled = writing;
                status.textContent = '';
                return data;
            }).catch(error => {
                session = null;
                status.textContent = 'الإعجاب غير متاح مؤقتاً. تقدر تشارك الدرس أو تفتح الكتب.';
                retry.hidden = false;
                throw error;
            }).finally(() => { loading = null; });
            return loading;
        }

        async function post(payload, refreshToken = true) {
            if (!session) await bootstrap();
            try {
                return await request(endpoint, {
                    method: 'POST', keepalive: true,
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': session.csrf_token },
                    body: JSON.stringify({ lesson_id: lessonId, ...payload }),
                });
            } catch (error) {
                // An expired token is rejected before mutation. Refresh only once.
                if (error.status === 403 && refreshToken) {
                    await bootstrap();
                    return post(payload, false);
                }
                throw error;
            }
        }

        like.addEventListener('click', () => {
            if (!session || writing) return;
            if (!session.authenticated) {
                status.textContent = 'اعمل Log In عشان نقدر نحتفظ لك بالدروس اللي بتحبها';
                showSocialToast(status.textContent, login.href);
                login.hidden = false;
                login.focus();
                return;
            }
            const desired = !liked;
            writing = true;
            like.disabled = true;
            retry.hidden = true;
            queue = queue.then(async () => {
                try {
                    const data = await post({ action: 'like', liked: desired });
                    render(data.stats);
                    status.textContent = desired ? 'زودنا الدرس في صفحة (حسابي)' : 'شيلنا الدرس من صفحة (حسابي)';
                    showSocialToast(status.textContent, '/myAccount.php#el-saved-lessons');
                } catch (error) {
                    if (error.status === 401) {
                        if (session) session.authenticated = false;
                        login.hidden = false;
                        status.textContent = 'اعمل Log In تاني عشان نقدر نحتفظ لك بالدروس اللي بتحبها';
                        showSocialToast(status.textContent, login.href);
                    } else {
                        status.textContent = 'تعذّر التأكد من الحفظ. حاول تاني.';
                        showSocialToast(status.textContent);
                        retry.hidden = false;
                    }
                } finally {
                    writing = false;
                    like.disabled = !session;
                }
            });
        });

        root.querySelectorAll('[data-social-share]').forEach(link => {
            // Keep the native link activation synchronous and independent of stats.
            link.addEventListener('click', () => {
                queue = queue.then(async () => {
                    try { render((await post({ action: 'share', channel: link.dataset.socialShare })).stats); }
                    catch { status.textContent = 'رابط المشاركة متاح، لكن تعذّر تحديث العداد.'; }
                });
            });
        });

        copy.hidden = false;
        copy.addEventListener('click', async () => {
            try {
                if (!navigator.clipboard || !window.isSecureContext) throw new Error('Clipboard unavailable');
                await navigator.clipboard.writeText(root.dataset.shareUrl);
                status.textContent = 'نسخنا رابط الدرس، ابعته للي تحب';
                showSocialToast(status.textContent);
            } catch {
                status.textContent = 'ماقدرناش ننسخ رابط الدرس. جرّب تاني أو شاركه من الأزرار التانية.';
                showSocialToast(status.textContent);
            }
        });
        if (books) books.addEventListener('click', event => {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            const message = 'عايز تحمّل كتاب؟ افتح صفحة الكتب و المناهج';
            if (showSocialToast(message, books.href)) {
                event.preventDefault();
                status.textContent = message;
            }
        });
        // Manual reads share the write queue so an older snapshot cannot undo
        // the UI state of a completed like. Token refresh inside post stays inline.
        function refresh() { queue = queue.then(() => bootstrap()).catch(() => {}); }
        retry.addEventListener('click', refresh);
        window.addEventListener('pageshow', event => { if (event.persisted) refresh(); });
        bootstrap().catch(() => {});
    }

    function setupSaved(root) {
        const results = root.querySelector('[data-saved-results]');
        const status = root.querySelector('[data-saved-status]');
        const retry = root.querySelector('[data-saved-retry]');
        const refresh = root.querySelector('[data-saved-refresh]');
        const pagination = root.querySelector('[data-saved-pagination]');
        const previous = root.querySelector('[data-saved-prev]');
        const next = root.querySelector('[data-saved-next]');
        let page = 1, revision = 0;

        function node(tag, text, className) {
            const element = document.createElement(tag);
            element.textContent = text;
            if (className) element.className = className;
            return element;
        }

        async function load(target = 1, focus = false) {
            page = target;
            const current = ++revision;
            results.replaceChildren();
            results.setAttribute('aria-busy', 'true');
            pagination.hidden = true;
            retry.hidden = true;
            status.textContent = 'بنحمّل الدروس المحفوظة…';
            try {
                const data = await request(base + 'saved_lessons?page=' + page);
                if (current !== revision) return;
                data.items.forEach(item => {
                    const li = node('li', '', 'border-bottom py-3');
                    const heading = node('h3', '', 'h5 mb-1');
                    const link = node('a', item.name, 'link-primary');
                    link.href = item.href;
                    heading.append(link);
                    li.append(heading, node('p', [item.school_name, item.course_name].filter(Boolean).join(' · '), 'small mb-1'));
                    if (item.summary) li.append(node('p', item.summary, 'mb-0'));
                    results.append(li);
                });
                status.textContent = data.items.length ? 'افتح أي درس عشان تكمّل قراءته.'
                    : (page > 1 ? 'مفيش دروس في الصفحة دي. ارجع للصفحة السابقة.' : 'لسه مفيش دروس محفوظة. اضغط إعجاب وحفظ في أي درس عشان تلاقيه هنا.');
                pagination.hidden = !(page > 1 || data.has_more);
                previous.disabled = page <= 1;
                next.disabled = !data.has_more;
                root.querySelector('[data-saved-page]').textContent = 'صفحة ' + digits.format(page);
                if (focus && results.querySelector('a')) results.querySelector('a').focus();
            } catch (error) {
                if (current !== revision) return;
                status.textContent = error.status === 401 ? 'سجّل دخولك تاني لعرض دروسك المحفوظة.' : 'تعذّر تحميل الدروس المحفوظة. حاول تاني.';
                retry.hidden = false;
            } finally {
                if (current === revision) results.setAttribute('aria-busy', 'false');
            }
        }
        refresh.hidden = false;
        refresh.addEventListener('click', () => load());
        retry.addEventListener('click', () => load(page, true));
        previous.addEventListener('click', () => load(page - 1, true));
        next.addEventListener('click', () => load(page + 1, true));
        window.addEventListener('pageshow', event => { if (event.persisted) load(); });
        load();
    }

    document.querySelectorAll('[data-el-lesson-social]').forEach(setupToolbar);
    document.querySelectorAll('[data-el-saved-lessons]').forEach(setupSaved);
})();
