(function () {
    'use strict';

    const page = window.ElearningPage || {};
    const lessonId = page.lessonId;
    const courseId = page.courseId;

    const wrap = document.getElementById('el-reader-wrap');
    const toggleBtn = document.getElementById('el-sidebar-toggle');
    const toggleIcon = document.getElementById('el-sidebar-toggle-icon');
    const closeBtn = document.getElementById('el-sidebar-close');
    const overlay = document.getElementById('el-sidebar-overlay');
    const sidebar = document.getElementById('el-reader-sidebar');
    const markBtn = document.getElementById('el-mark-complete-btn');
    const loginPrompt = document.getElementById('el-login-prompt');
    const invitation = document.getElementById('el-reader-invitation');
    const invitationCopy = document.getElementById('el-reader-invitation-copy');
    const joinButton = document.getElementById('el-reader-join');
    const enrollmentNotice = document.getElementById('el-enrollment-status');
    const content = document.getElementById('el-lesson-content');
    const statusLabel = document.getElementById('el-reader-status-label');
    const achievementToast = document.getElementById('el-achievement-toast');
    const achievementToastName = document.getElementById('el-achievement-toast-name');
    const achievementToastIcon = document.getElementById('el-achievement-toast-icon');

    // Interactive lessons have different content widths. Keep the invitation and
    // completion controls aligned to the rendered lesson, including font changes.
    function alignReaderSurfaces() {
        if (!content) return;
        const width = content.getBoundingClientRect().width;
        if (!width) return;
        const footer = document.querySelector('.el-reader-cta');
        if (invitation) invitation.style.maxWidth = width + 'px';
        if (footer) footer.style.maxWidth = width + 'px';
    }
    alignReaderSurfaces();
    if (content && window.ResizeObserver) new window.ResizeObserver(alignReaderSurfaces).observe(content);
    window.addEventListener('resize', alignReaderSurfaces);

    let inProgressFired = false;
    let quizRequest = 0;
    let privateRevision = 0;
    let readerAuthenticated = false;

    function updateInvitation(authenticated, enrolled, message) {
        readerAuthenticated = authenticated;
        const completionBar = document.querySelector('.el-reader-cta');
        if (completionBar) completionBar.hidden = !authenticated && !completionBar.querySelector('a');
        if (invitation) invitation.hidden = authenticated && enrolled;
        if (invitationCopy) invitationCopy.textContent = authenticated
            ? 'حابب تسجّل اختباراتك وتتابع رحلتك في المنهج؟'
            : 'حابب تحتفظ بالدروس اللي ذاكرتها وتجمع ميداليات وجوايز؟';
        if (loginPrompt) loginPrompt.hidden = authenticated;
        if (joinButton) {
            joinButton.hidden = !authenticated || enrolled;
            if (authenticated && !enrolled) joinButton.dataset.enrollmentCourse = courseId;
            else joinButton.removeAttribute('data-enrollment-course');
        }
        if (enrollmentNotice) enrollmentNotice.textContent = message || '';
    }

    const preferences = window.ElearningDevicePreferences;
    const soundToggle = document.getElementById('el-reader-feedback-sound');
    if (preferences) {
        const refreshPreferences = () => {
            if (wrap) wrap.dataset.elCopticFont = preferences.font();
            if (soundToggle) soundToggle.checked = preferences.soundEnabled();
        };
        refreshPreferences();
        window.addEventListener('elearning:device-preferences', refreshPreferences);
        soundToggle?.addEventListener('change', () => preferences.setSound(soundToggle.checked));
    }
    function showFeedbackControl() {
        const control = document.getElementById('el-reader-feedback-control');
        if (control && window.ElearningExerciseFeedback?.available) control.hidden = false;
    }
    if (document.querySelector('[data-elearning-activity], [data-elearning-sequence], #writing, #lesson-image-puzzle, #crossword, #quiz')) {
        showFeedbackControl();
    }

    function normalizeOutlineTitle(value) {
        return String(value || '')
            .normalize('NFKD')
            .replace(/[\u064b-\u065f\u0670]/g, '')
            .replace(/\s+/g, ' ')
            .trim()
            .toLocaleLowerCase('ar');
    }

    function createHeadingId(heading, index, usedIds) {
        if (
            heading.id &&
            !usedIds.has(heading.id) &&
            document.querySelectorAll('#' + CSS.escape(heading.id)).length === 1
        ) {
            usedIds.add(heading.id);
            return heading.id;
        }

        const sourceTitle = heading.getAttribute('data-outline-title') || heading.textContent;
        const slug = normalizeOutlineTitle(sourceTitle)
            .replace(/[^\p{Letter}\p{Number}]+/gu, '-')
            .replace(/^-|-$/g, '');
        const baseId = 'el-section-' + (slug || String(index + 1));
        let candidate = baseId;
        let suffix = 2;

        while (usedIds.has(candidate) || document.getElementById(candidate)) {
            candidate = baseId + '-' + suffix;
            suffix += 1;
        }

        heading.id = candidate;
        usedIds.add(candidate);
        return candidate;
    }

    function initializeOutlineLinks() {
        const outline = document.getElementById('el-lesson-outline');
        if (!content || !outline) return;

        const prefersReducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;
        const headings = Array.from(content.querySelectorAll('h2, h3'));
        const headingByTitle = new Map();
        const usedIds = new Set();

        headings.forEach(function (heading, index) {
            createHeadingId(heading, index, usedIds);
            const aliases = [
                heading.getAttribute('data-outline-title'),
                heading.textContent
            ];

            aliases.forEach(function (alias) {
                const normalized = normalizeOutlineTitle(alias);
                if (!normalized) return;
                if (!headingByTitle.has(normalized)) headingByTitle.set(normalized, []);
                if (!headingByTitle.get(normalized).includes(heading)) {
                    headingByTitle.get(normalized).push(heading);
                }
            });
        });

        outline.querySelectorAll('a[data-outline-title]').forEach(function (link) {
            const title = link.getAttribute('data-outline-title');
            const candidates = headingByTitle.get(normalizeOutlineTitle(title));
            const heading = candidates && candidates.shift();

            if (!heading) {
                const fallback = document.createElement('span');
                fallback.className = 'el-lesson-outline__text';
                fallback.textContent = link.textContent;
                link.replaceWith(fallback);
                return;
            }

            link.href = '#' + heading.id;
            heading.setAttribute('tabindex', '-1');
            link.addEventListener('click', function (event) {
                event.preventDefault();
                heading.scrollIntoView({
                    behavior: prefersReducedMotion ? 'auto' : 'smooth',
                    block: 'start'
                });
                heading.focus({ preventScroll: true });
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', '#' + heading.id);
                }
            });
        });
    }

    /* Update the toggle-tab chevron to reflect the current state */
    function syncToggleIcon() {
        if (!toggleIcon || !wrap) return;
        var isOpen = wrap.classList.contains('sidebar-open');
        /* RTL layout: sidebar slides in from the right.
           Closed → left-pointing chevron (← pull open)
           Open   → right-pointing chevron (→ push closed) */
        toggleIcon.className = 'fas fa-chevron-' + (isOpen ? 'right' : 'left');
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', String(isOpen));
        if (sidebar) {
            sidebar.inert = !isOpen;
            sidebar.setAttribute('aria-hidden', String(!isOpen));
        }
        if (overlay) overlay.setAttribute('aria-hidden', String(!isOpen));
    }

    function openSidebar() {
        if (!wrap) return;
        wrap.classList.add('sidebar-open');
        syncToggleIcon();
        if (closeBtn) closeBtn.focus();
    }

    function closeSidebar(restoreFocus) {
        if (!wrap) return;
        wrap.classList.remove('sidebar-open');
        syncToggleIcon();
        if (restoreFocus && toggleBtn) toggleBtn.focus();
    }

    function toggleSidebar() {
        if (wrap && wrap.classList.contains('sidebar-open')) {
            closeSidebar(true);
        } else {
            openSidebar();
        }
    }

    function trapSidebarFocus(event) {
        if (
            event.key !== 'Tab' ||
            !sidebar ||
            !wrap ||
            !wrap.classList.contains('sidebar-open')
        ) return;

        const focusable = Array.from(sidebar.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )).filter(function (element) {
            return !element.hidden && element.getAttribute('aria-hidden') !== 'true';
        });

        if (!focusable.length) {
            event.preventDefault();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (!sidebar.contains(document.activeElement)) {
            event.preventDefault();
            (event.shiftKey ? last : first).focus();
            return;
        }

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }

    /* Each destination starts with its content visible, including history restores. */
    closeSidebar(false);
    window.addEventListener('pageshow', function () { closeSidebar(false); });

    function clearSkeletons() {
        const progress = document.getElementById('el-sidebar-progress-wrap');
        if (progress && progress.querySelector('.el-skeleton__bar')) progress.innerHTML = '';
    }

    function showLoginPrompt() {
        clearSkeletons();
        if (markBtn) markBtn.style.display = 'none';
        if (loginPrompt) {
            loginPrompt.href = page.loginUrl || loginPrompt.href;
        }
        updateInvitation(false, false);
    }

    function setCompletedUi() {
        if (statusLabel) {
            statusLabel.className = 'badge bg-success';
            statusLabel.textContent = 'Completed';
        }
        if (markBtn) {
            markBtn.disabled = true;
            markBtn.classList.remove('btn-success');
            markBtn.classList.add('btn-secondary');
            markBtn.innerHTML = '<i class="fas fa-check-circle mx-2"></i> كملت الدرس';
        }
        const icon = document.getElementById('el-sidebar-icon-' + lessonId);
        if (icon) icon.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
        const item = document.getElementById('el-sidebar-item-' + lessonId);
        if (item) item.classList.add('completed');
    }

    function hydrateProgress(data) {
        clearSkeletons();

        const completed = new Set(data.completed_lessons || []);
        const inProgress = new Set(data.in_progress_lessons || []);
        const total = data.total_lessons || 0;
        const completedCount = completed.size;
        const pct = total > 0 ? Math.round((completedCount / total) * 100) : 0;

        const progress = document.getElementById('el-sidebar-progress-wrap');
        if (progress) progress.innerHTML = '<div class="el-progress__bar" style="width:' + pct + '%"></div>';

        const text = document.getElementById('el-sidebar-progress-text');
        if (text) text.textContent = completedCount + ' / ' + total + ' lessons (' + pct + '%)';

        document.querySelectorAll('.el-sidebar-lesson').forEach(function (item) {
            const id = parseInt(item.dataset.lessonId, 10);
            const icon = document.getElementById('el-sidebar-icon-' + id);
            if (!icon) return;

            if (completed.has(id)) {
                icon.innerHTML = '<i class="fas fa-check-circle text-success"></i>';
                item.classList.add('completed');
            } else if (inProgress.has(id)) {
                icon.innerHTML = '<i class="fas fa-circle-half-stroke text-warning"></i>';
            }
        });

        const activeItem = document.getElementById('el-sidebar-item-' + lessonId);
        const sidebar = document.getElementById('el-reader-sidebar');
        if (activeItem && sidebar) sidebar.scrollTop = activeItem.offsetTop - 100;

        if (completed.has(lessonId)) {
            setCompletedUi();
        } else if (inProgress.has(lessonId) && statusLabel) {
            statusLabel.className = 'badge bg-warning text-dark';
            statusLabel.textContent = 'In progress';
        }
    }

    function markProgress(status) {
        return window.ElearningApi.postJson('/api/index.php/elearning/mark', {
            lesson_id: lessonId,
            status: status,
        });
    }

    function showBadgeCelebration(badges) {
        if (!achievementToast || !badges || badges.length === 0) return false;

        const first = badges[0];
        const extraCount = badges.length - 1;
        if (achievementToastName) {
            achievementToastName.textContent = (first.name_ar || 'إنجاز جديد')
                + (extraCount > 0 ? ' و ' + extraCount + ' إنجازات أخرى' : '');
        }
        if (achievementToastIcon) {
            achievementToastIcon.className = /^fas fa-[a-z0-9-]+$/.test(first.icon_class || '')
                ? first.icon_class
                : 'fas fa-award';
        }

        achievementToast.hidden = false;
        requestAnimationFrame(function () {
            achievementToast.classList.add('is-visible');
        });
        window.setTimeout(function () {
            achievementToast.classList.remove('is-visible');
            window.setTimeout(function () {
                achievementToast.hidden = true;
            }, 220);
        }, 5000);

        return true;
    }

    function checkScrollProgress() {
        if (inProgressFired || !content) return;
        // A hidden lesson behind the writing-practice tab has no reading progress.
        if (content.closest('[hidden]')) return;

        const rect = content.getBoundingClientRect();
        const total = content.offsetHeight || 1;
        const scrolled = Math.max(0, -rect.top + window.innerHeight);

        if (scrolled / total >= 0.7) {
            inProgressFired = true;
            markProgress('in_progress').catch(function (error) {
                console.warn('IN_PROGRESS save failed:', error);
            });
        }
    }

    initializeOutlineLinks();

    if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
    if (closeBtn) closeBtn.addEventListener('click', function () { closeSidebar(true); });
    if (overlay) overlay.addEventListener('click', function () { closeSidebar(true); });
    if (sidebar) sidebar.addEventListener('click', function (event) {
        const link = event.target.closest('a[href]');
        if (link && !event.defaultPrevented && event.button === 0 &&
            !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey &&
            !link.hasAttribute('download') && (!link.target || link.target === '_self')) {
            closeSidebar(false);
        }
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && wrap && wrap.classList.contains('sidebar-open')) {
            closeSidebar(true);
        }
        trapSidebarFocus(event);
    });

    // Keep the existing graded panel inside the lesson's exam stage when offered.
    // Other lessons retain their standalone quiz panel.
    const quizSlot = document.querySelector('[data-quiz-slot]');
    const quizPanel = document.getElementById('el-quiz-panel');
    const crosswordQuizNav = document.querySelector('[data-crossword-quiz-nav]');
    const crosswordQuizCta = document.querySelector('[data-crossword-quiz-cta]');
    const crosswordQuizView = crosswordQuizNav && document.getElementById('quiz');
    const crosswordQuizLessonView = crosswordQuizNav && document.getElementById('lesson');
    const practiceView = crosswordQuizNav && document.getElementById('crossword');
    const quizTab = crosswordQuizNav?.querySelector('a[href="#quiz"]');
    const quizInTab = !!(quizSlot && quizPanel);
    if (crosswordQuizView && quizPanel) {
        crosswordQuizView.append(quizPanel);
        window.addEventListener('hashchange', function () { syncCrosswordQuizView(true); });
        syncCrosswordQuizView(false);
    } else if (quizInTab) {
        quizSlot.replaceChildren(quizPanel);
    }

    function syncCrosswordQuizView(focus) {
        if (!crosswordQuizView || !crosswordQuizLessonView) return;
        const hash = location.hash;
        const takingQuiz = !quizTab.hidden && hash === '#quiz';
        const practicing = !!practiceView && ['#crossword', '#el-crossword-practice'].includes(hash);
        const activePanel = takingQuiz ? crosswordQuizView : practicing ? practiceView : crosswordQuizLessonView;
        const activeHash = '#' + activePanel.id;
        crosswordQuizNav.hidden = quizTab.hidden && !practiceView;
        if (crosswordQuizCta) crosswordQuizCta.hidden = quizTab.hidden;
        crosswordQuizLessonView.hidden = takingQuiz || practicing;
        crosswordQuizView.hidden = !takingQuiz;
        if (practiceView) practiceView.hidden = !practicing;
        const reader = crosswordQuizNav.closest('.el-reader-wrap');
        if (reader) reader.dataset.elCrosswordActive = String(takingQuiz || practicing);
        for (const link of crosswordQuizNav.querySelectorAll('a[aria-controls]')) {
            const selected = link.hash === activeHash;
            link.classList.toggle('btn-primary', selected);
            link.classList.toggle('btn-outline-primary', !selected);
            if (selected) link.setAttribute('aria-current', 'page');
            else link.removeAttribute('aria-current');
        }
        if (!takingQuiz) window.ElearningCrossword?.pause?.(document.getElementById('el-quiz-content'));
        if (!practicing && practiceView) window.ElearningCrossword?.pause?.(document.getElementById('el-crossword-practice'));
        if (focus && !crosswordQuizNav.hidden && (takingQuiz || practicing || hash === '#lesson')) {
            activePanel.focus({ preventScroll: true });
            crosswordQuizNav.scrollIntoView({ block: 'nearest' });
        }
    }

    function hideQuiz() {
        if (crosswordQuizNav) {
            quizTab.hidden = true;
            syncCrosswordQuizView(false);
        }
        if (quizPanel) {
            window.ElearningQuizCelebration.clear(quizPanel);
            quizPanel.style.display = 'none';
        }
        const target = document.getElementById('el-quiz-content');
        window.ElearningCrossword?.unmount(target);
        if (target) target.replaceChildren();
    }

    function showQuizMessage(message) {
        if (!quizPanel) return;
        const target = document.getElementById('el-quiz-content');
        window.ElearningCrossword?.unmount(target);
        quizPanel.style.display = 'block';
        target.replaceChildren(quizNode('p', message, 'mb-3'));
    }

    document.addEventListener('elearning:private-reset', function () {
        ++quizRequest;
        ++privateRevision;
        inProgressFired = false;
        window.removeEventListener('scroll', checkScrollProgress);
        if (statusLabel) { statusLabel.className = 'badge bg-secondary'; statusLabel.textContent = ''; }
        const progress = document.getElementById('el-sidebar-progress-wrap');
        const progressText = document.getElementById('el-sidebar-progress-text');
        if (progress) progress.replaceChildren();
        if (progressText) progressText.textContent = '';
        document.querySelectorAll('.el-sidebar-lesson').forEach(function (item) {
            item.classList.remove('completed');
            const icon = document.getElementById('el-sidebar-icon-' + item.dataset.lessonId);
            if (icon) icon.innerHTML = '<i class="far fa-circle"></i>';
        });
        if (achievementToast) { achievementToast.hidden = true; achievementToast.classList.remove('is-visible'); }
        if (achievementToastName) achievementToastName.textContent = '';
        hideQuiz();
        if (markBtn) markBtn.style.display = 'none';
        showLoginPrompt();
    });

    if (!lessonId || !courseId || !window.ElearningApi) return;

    if (window.ElearningEnrollment) {
        let previousMembership = null;
        document.addEventListener('elearning:enrollments', function (event) {
            const enrolled = window.ElearningEnrollment.isEnrolled(courseId);
            updateInvitation(event.detail.authenticated, enrolled, event.detail.error ||
                (!event.detail.available && event.detail.authenticated ? 'الانضمام مش متاح دلوقتي. جرّب تاني بعد شوية.' : ''));
            if (!event.detail.authenticated || !enrolled) { ++quizRequest; hideQuiz(); }
            else if (previousMembership !== enrolled) loadQuiz();
            previousMembership = enrolled;
        });
    }
    const sessionRevision = privateRevision;
    window.ElearningApi.loadSession().then(function (session) {
        if (sessionRevision !== privateRevision) return;
        if (!session.authenticated) {
            showLoginPrompt();
            hideQuiz();
            return;
        }

        if (markBtn) markBtn.style.display = 'inline-flex';
        updateInvitation(true, window.ElearningEnrollment && window.ElearningEnrollment.isEnrolled(courseId));
        if (window.ElearningEnrollment) window.ElearningEnrollment.render();

        window.ElearningApi.getJson('/api/index.php/elearning/progress?course_id=' + courseId)
            .then(function (data) { if (sessionRevision === privateRevision) hydrateProgress(data); })
            .catch(function (error) {
                console.error('Reader progress hydration failed:', error);
                clearSkeletons();
            });

        loadQuiz();
        window.addEventListener('scroll', checkScrollProgress, { passive: true });
    }).catch(function (error) {
        hideQuiz();
        showLoginPrompt();
        console.warn('Reader session load failed:', error);
    });

    function loadQuiz(focus) {
        const request = ++quizRequest;
        if (!readerAuthenticated || (window.ElearningEnrollment && !window.ElearningEnrollment.isEnrolled(courseId))) {
            hideQuiz();
            return Promise.resolve();
        }
        return window.ElearningApi.getJson('/api/index.php/elearning/quiz?lesson_id=' + lessonId)
            .then(function (data) {
                if (request !== quizRequest) return;
                const panel = document.getElementById('el-quiz-panel');
                if (data.enrollment_required) {
                    updateInvitation(true, false);
                    if (window.ElearningEnrollment) window.ElearningEnrollment.render();
                    hideQuiz(); return;
                }
                if (!data.quiz) {
                    if (crosswordQuizNav) hideQuiz();
                    else if (quizInTab) showQuizMessage('مفيش اختبار متاح للدرس ده دلوقتي. تقدر تراجع الدرس وترجع بعدين.');
                    else if (panel) panel.style.display = 'none';
                    return;
                }
                renderQuiz(data.quiz, focus);
            }).catch(function (error) {
                if (request !== quizRequest) return;
                const panel = document.getElementById('el-quiz-panel');
                const target = document.getElementById('el-quiz-content');
                if (panel && target) {
                    panel.style.display = 'block';
                    window.ElearningCrossword?.unmount(target);
                    target.replaceChildren();
                    target.append(quizNode('p', 'الاختبار مش متاح دلوقتي. تقدر تكمّل تعلّمك وترجع له بعدين.', 'mb-3'));
                    const retry = quizNode('button', 'حاول تحميل الاختبار تاني', 'btn btn-outline-primary');
                    retry.type = 'button';
                    retry.addEventListener('click', function () { retry.disabled = true; loadQuiz(); });
                    target.append(retry);
                }
                console.warn('Quiz load failed:', error);
            });
    }

    function quizNode(tag, text, classes) {
        const element = document.createElement(tag);
        if (text !== null && text !== undefined) {
            const copticRun = /([\p{Script=Coptic}][\p{Script=Coptic}\p{Mark}]*(?:[ \u00a0]+[\p{Script=Coptic}][\p{Script=Coptic}\p{Mark}]*)*)/u;
            String(text).split(copticRun).forEach(function (part, index) {
                if (!part) return;
                if (index % 2 === 0) {
                    element.append(part);
                    return;
                }
                const coptic = document.createElement('bdi');
                coptic.className = 'el-quiz-coptic';
                coptic.lang = 'cop';
                coptic.dir = 'ltr';
                coptic.textContent = part;
                element.append(coptic);
            });
        }
        if (classes) element.className = classes;
        return element;
    }

    function quizMedia(media, target) {
        if (!media) return;
        // The server validates media. Recheck protocol/host before setting URLs.
        function trusted(value) {
            try {
                const url = new URL(value);
                return url.protocol === 'https:' && !url.username && !url.password && !url.port
                    && ['assets.madraset-elshamamsa.com', 'madraset-elshamamsa.com', 'www.madraset-elshamamsa.com'].includes(url.hostname);
            } catch (_) { return false; }
        }
        if (media.image && trusted(media.image.url)) {
            const image = quizNode('img', null, 'el-quiz-image img-fluid rounded d-block my-2');
            image.src = media.image.url; image.alt = media.image.alt;
            image.loading = 'lazy';
            image.addEventListener('error', function () {
                image.replaceWith(quizNode('p', 'الصورة غير متاحة: ' + media.image.alt, 'small mb-2'));
            }, { once: true });
            target.append(image);
        }
        if (media.audio && trusted(media.audio.url)) {
            const audioWrap = quizNode('div', null, 'my-2');
            audioWrap.append(quizNode('p', media.audio.label, 'small mb-1'));
            const audio = quizNode('audio', null, 'el-quiz-audio w-100');
            audio.controls = true; audio.preload = 'none'; audio.src = media.audio.url;
            audio.setAttribute('aria-label', media.audio.label);
            audio.addEventListener('play', function () {
                document.querySelectorAll('#el-quiz-panel audio').forEach(function (other) {
                    if (other !== audio) other.pause();
                });
            });
            audio.addEventListener('error', function () {
                audioWrap.replaceChildren(quizNode('p', 'الصوت غير متاح: ' + media.audio.label, 'small mb-2'));
            }, { once: true });
            audioWrap.append(audio); target.append(audioWrap);
        }
    }

    function renderQuiz(quiz, focus) {
        const renderRequest = quizRequest;
        const panel = document.getElementById('el-quiz-panel');
        const target = document.getElementById('el-quiz-content');
        if (!panel || !target) return;
        panel.style.display = 'block';
        if (crosswordQuizNav) {
            quizTab.hidden = false;
            syncCrosswordQuizView(false);
        }
        if (quiz.type === 'crossword') {
            window.ElearningCrossword.mount(target,quiz,{reload:()=>loadQuiz(true)});
            if (crosswordQuizNav && location.hash === '#quiz') syncCrosswordQuizView(true);
            return;
        }
        window.ElearningCrossword?.unmount(target);
        const key = 'el-quiz-pending-' + quiz.user_id + '-' + quiz.id;
        const state = { quiz: quiz, answers: {}, index: 0, pending: null, busy: false, reviewing: false };
        try {
            const pending = JSON.parse(sessionStorage.getItem(key) || 'null');
            if (pending && pending.user_id === quiz.user_id && pending.quiz_id === quiz.id
                && pending.answers && typeof pending.answers === 'object'
                && /^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/.test(pending.submission_id)) {
                state.pending = pending; state.answers = Object.assign({}, pending.answers);
            }
        } catch (_) {}
        target.replaceChildren();
        const title = quizNode('h3', quiz.title, 'h5 mb-2');
        const status = quizNode('p', null, 'small mb-3');
        const progress = quizNode('div', null, 'progress mb-3');
        progress.setAttribute('role', 'progressbar'); progress.setAttribute('aria-label', 'الأسئلة اللي جاوبتها');
        progress.setAttribute('aria-valuemin', '0'); progress.setAttribute('aria-valuemax', String(quiz.questions.length));
        const bar = quizNode('div', null, 'progress-bar'); progress.append(bar);
        const stage = quizNode('div'); stage.id = 'el-quiz-stage';
        const notice = quizNode('p', '', 'mt-3 mb-0');
        notice.id = 'el-quiz-notice'; notice.setAttribute('role', 'status'); notice.setAttribute('aria-live', 'polite');
        target.append(title, status, progress, stage, notice);

        function updateStatus() {
            status.textContent = 'متبقي ' + quiz.attempts_remaining + ' من ' + quiz.max_attempts + ' محاولات'
                + (quiz.best_score === null ? '' : ' · أفضل نتيجة: ' + quiz.best_score + '٪');
            const answered = quiz.questions.filter(function (q) { return !!state.answers[q.id]; }).length;
            progress.setAttribute('aria-valuenow', String(answered));
            progress.setAttribute('aria-valuetext', 'جاوبت ' + answered + ' من ' + quiz.questions.length);
            bar.style.width = Math.round(answered / quiz.questions.length * 100) + '%';
        }
        function focusStage() {
            const heading = stage.querySelector('[data-quiz-heading]');
            if (heading) { heading.tabIndex = -1; heading.focus({ preventScroll: true }); }
        }
        function button(text, handler, primary) {
            const element = quizNode('button', text, 'btn ' + (primary ? 'btn-primary' : 'btn-outline-primary') + ' btn-lg');
            element.type = 'button'; element.addEventListener('click', handler); return element;
        }
        function heading(text) {
            const node = quizNode('h4', text, 'h5 mb-3'); node.dataset.quizHeading = ''; return node;
        }
        function clearStage() {
            stage.querySelectorAll('audio').forEach(function (audio) { audio.pause(); });
            stage.replaceChildren(); notice.textContent = '';
        }
        function showQuestion(focus) {
            clearStage(); state.reviewing = false;
            const question = quiz.questions[state.index];
            const step = heading('السؤال ' + (state.index + 1) + ' من ' + quiz.questions.length);
            stage.append(step);
            const group = quizNode('fieldset', null, 'border-0 p-0 m-0');
            group.append(quizNode('legend', question.prompt, 'h6 fw-bold mb-3'));
            quizMedia(question.media, group);
            const choices = quizNode('div', null, 'd-flex flex-column gap-2');
            question.answers.forEach(function (answer) {
                const choice = quizNode('div', null, 'el-quiz-choice border rounded p-3');
                const label = quizNode('label', null, 'd-flex align-items-start gap-3 el-quiz-answer');
                const radio = quizNode('input', null, 'form-check-input mt-1');
                radio.type = 'radio'; radio.name = 'q_' + question.id; radio.value = answer.id;
                radio.checked = state.answers[question.id] === answer.id;
                radio.addEventListener('change', function () {
                    state.answers[question.id] = answer.id;
                    choices.querySelectorAll('.el-quiz-choice').forEach(function (item) {
                        item.classList.toggle('border-primary', item.contains(radio));
                    });
                    notice.textContent = 'اخترت: ' + (answer.answer_text || 'الإجابة بالصورة أو الصوت'); updateStatus();
                });
                if (radio.checked) choice.classList.add('border-primary');
                const copy = quizNode('span', answer.answer_text || (answer.media && answer.media.audio && answer.media.audio.label) || (answer.media && answer.media.image && answer.media.image.alt) || 'إجابة', 'flex-grow-1');
                if (answer.media && answer.media.image) quizMedia({ image: answer.media.image }, copy);
                label.append(radio, copy); choice.append(label);
                // Audio controls sit outside the radio label to avoid accidental selection.
                if (answer.media && answer.media.audio) quizMedia({ audio: answer.media.audio }, choice);
                choices.append(choice);
            });
            group.append(choices); stage.append(group);
            const nav = quizNode('div', null, 'd-flex flex-wrap gap-2 mt-4');
            if (state.index > 0) nav.append(button('السابق', function () { state.index--; showQuestion(true); }));
            nav.append(button(state.index === quiz.questions.length - 1 ? 'راجع إجاباتك' : 'التالي', function () {
                if (!state.answers[question.id]) { notice.textContent = 'اختار إجابة الأول.'; group.querySelector('input').focus(); return; }
                if (state.index < quiz.questions.length - 1) { state.index++; showQuestion(true); }
                else showReview(true);
            }, true));
            nav.append(button('مراجعة كل الإجابات', function () { showReview(true); }));
            stage.append(nav); updateStatus(); if (focus) focusStage();
        }
        function showReview(focus) {
            clearStage(); state.reviewing = true;
            stage.append(heading(state.pending ? 'نتأكد إن إجاباتك اتحفظت' : 'راجع إجاباتك قبل الإرسال'));
            if (state.pending) stage.append(quizNode('p', 'في إرسال لسه بنتأكد منه. هنستخدم نفس الإجابات من غير ما نحسب محاولة زيادة.', 'mb-3'));
            else {
                const list = quizNode('ol', null, 'ps-4');
                quiz.questions.forEach(function (q, index) {
                    const item = quizNode('li', null, 'mb-3');
                    const selected = q.answers.find(function (a) { return a.id === state.answers[q.id]; });
                    item.append(quizNode('p', q.prompt, 'fw-bold mb-1'), quizNode('p', selected ? (selected.answer_text || (selected.media && selected.media.image && selected.media.image.alt) || (selected.media && selected.media.audio && selected.media.audio.label)) : 'لسه ما جاوبتش', 'mb-2'));
                    item.append(button(selected ? 'غيّر الإجابة' : 'جاوب السؤال', function () { state.index = index; showQuestion(true); }));
                    list.append(item);
                });
                stage.append(list);
            }
            const complete = quiz.questions.every(function (q) { return !!state.answers[q.id]; });
            const submit = button(state.pending ? 'تأكيد الإرسال السابق' : 'إرسال الإجابات', submitQuiz, true);
            submit.id = 'el-quiz-submit';
            submit.disabled = !state.pending && (!complete || quiz.attempts_remaining === 0);
            stage.append(submit);
            if (!complete && !state.pending) stage.append(quizNode('p', 'جاوب كل الأسئلة عشان تقدر تبعت إجاباتك.', 'mt-3 mb-0'));
            updateStatus(); if (focus) focusStage();
        }
        showFeedbackControl();
        function submitQuiz() {
            if (state.busy) return;
            if (!state.pending) {
                if (quiz.attempts_remaining === 0 || !quiz.questions.every(function (q) { return !!state.answers[q.id]; })) return;
                state.pending = { user_id: quiz.user_id, quiz_id: quiz.id, submission_id: window.crypto.randomUUID(), answers: Object.assign({}, state.answers) };
            }
            try { sessionStorage.setItem(key, JSON.stringify(state.pending)); } catch (_) {}
            const playResultCue = window.ElearningExerciseFeedback?.prepare(panel);
            state.busy = true;
            stage.querySelectorAll('button').forEach(function (node) { node.disabled = true; });
            stage.setAttribute('aria-busy', 'true'); notice.textContent = 'بنحفظ إجاباتك...';
            window.ElearningApi.postJson('/api/index.php/elearning/submit_quiz', state.pending).then(function (result) {
                if (renderRequest !== quizRequest || !readerAuthenticated) return;
                state.pending = null; state.busy = false; stage.removeAttribute('aria-busy');
                try { sessionStorage.removeItem(key); } catch (_) {}
                const previousBest = quiz.best_score;
                quiz.attempts_remaining = result.attempts_remaining; quiz.attempts_used = result.attempts_used;
                quiz.best_score = Math.max(previousBest || 0, result.score_percentage);
                clearStage(); updateStatus();
                stage.append(heading('النتيجة: ' + result.score_percentage + '٪'));
                notice.textContent = 'إجاباتك اتحفظت. بنحمّل الشرح المحفوظ...';
                if (result.replayed === false) playResultCue?.('complete');
                else window.ElearningExerciseFeedback?.stop(panel);
                window.ElearningQuizCelebration.saved(panel, result);
                function showResult(savedQuestions) {
                    if (renderRequest !== quizRequest || !readerAuthenticated) return;
                    clearStage();
                    stage.append(heading('النتيجة: ' + result.score_percentage + '٪'));
                    const message = result.score_percentage === 100 ? 'أحسنت! كل إجاباتك صحيحة.'
                        : previousBest !== null && result.score_percentage > previousBest ? 'أحسنت! نتيجتك اتحسّنت. كمّل تعلّمك.'
                        : 'أحسنت إنك حاولت! راجع الشرح عشان تتعلّم أكتر.';
                    stage.append(quizNode('p', message, 'alert alert-success'));
                    notice.textContent = message + ' إجاباتك اتحفظت. متبقي ' + result.attempts_remaining + ' محاولات.';
                    const list = quizNode('ol', null, 'ps-4');
                    (result.feedback || []).forEach(function (f) {
                        const q = savedQuestions.find(function (item) { return item.id === f.question_id; });
                        if (!q) return;
                        const item = quizNode('li', null, 'mb-4');
                        item.append(quizNode('h5', q.prompt, 'h6 fw-bold'));
                        quizMedia(q.media, item);
                        const selected = q.answers.find(function (a) { return a.id === f.selected_answer_id; });
                        const correct = q.answers.find(function (a) { return a.id === f.correct_answer_id; });
                        item.append(quizNode('p', f.correct ? 'إجابة صحيحة' : 'نتعلّم من الإجابة دي', f.correct ? 'text-success-emphasis fw-bold' : 'fw-bold'));
                        function answerLine(answer, label) {
                            if (!answer) return;
                            item.append(quizNode('p', label + (answer.answer_text || 'الإجابة بالصورة أو الصوت'), 'mb-2'));
                            quizMedia(answer.media, item);
                        }
                        answerLine(selected, 'إجابتك: ');
                        if (!f.correct) answerLine(correct, 'الإجابة الصحيحة: ');
                        item.append(quizNode('p', f.explanation, 'mb-0')); list.append(item);
                    });
                    stage.append(list);
                    if (!savedQuestions.length) stage.append(quizNode('p', 'الشرح المحفوظ مش متاح دلوقتي. نتيجتك اتحفظت وتقدر ترجع لها في اختباراتي.', 'mb-3'));
                    const nav = quizNode('div', null, 'd-flex flex-wrap gap-2');
                    if (result.attempts_remaining > 0) nav.append(button('محاولة جديدة', function (event) {
                        event.currentTarget.disabled = true;
                        // Definitions and account allowance may change while reviewing.
                        loadQuiz(true);
                    }, true));
                    const history = quizNode('a', 'شوف اختباراتي', 'btn btn-outline-primary btn-lg');
                    history.href = '/elearning/#my-quizzes'; nav.append(history);
                    const back = button('ارجع للدرس', function () {
                        const lesson = document.getElementById('el-lesson-content');
                        const review = lesson && lesson.querySelector('[data-stage-link="review"]');
                        if (quizInTab && review) review.click();
                        else if (lesson) { lesson.tabIndex = -1; lesson.focus(); }
                    }); nav.append(back); stage.append(nav);
                    if (!result.replayed) showBadgeCelebration(result.new_badges || []);
                    focusStage();
                }
                // Use the committed snapshot even if an educator changed/retracted
                // the current definition between loading, submission and replay.
                window.ElearningApi.getJson('/api/index.php/elearning/quiz_history?attempt_id=' + result.attempt_id)
                    .then(function (data) { showResult(data.attempt && data.attempt.feedback_available ? data.attempt.questions : []); })
                    .catch(function () { showResult([]); });
            }).catch(function (error) {
                if (renderRequest !== quizRequest || !readerAuthenticated) return;
                state.busy = false; stage.removeAttribute('aria-busy');
                if ([400, 404].includes(error.status)) {
                    state.pending = null;
                    try { sessionStorage.removeItem(key); } catch (_) {}
                }
                if (error.status === 400) {
                    // Definitively rejected, unrecorded answers can be discarded.
                    // Fetch fresh question IDs rather than retry obsolete selections.
                    loadQuiz(true);
                    return;
                }
                // 401/403/409 require a fresh session/allowance, retaining uncertain
                // receipts for safe replay. Never silently generate a new identity.
                if ([401, 403, 404, 409].includes(error.status)) {
                    clearStage();
                    stage.append(heading('نحدّث حالة الاختبار'));
                    stage.append(quizNode('p', 'حالة الحساب أو الاختبار اتغيّرت. حدّث الصفحة عشان نراجع الإرسال والمحاولات المتبقية.'));
                    stage.append(button('تحديث الصفحة', function () { window.location.reload(); }, true));
                    const history = quizNode('a', 'راجع محاولاتك المحفوظة', 'btn btn-outline-primary btn-lg m-2');
                    history.href = '/elearning/#my-quizzes'; stage.append(history);
                } else {
                    showReview(false);
                    notice.textContent = state.pending ? 'لسه مش متأكدين إن الإرسال اتحفظ. اضغط تأكيد الإرسال السابق؛ مش هنحسب محاولة زيادة.' : 'راجع إجاباتك وحاول الإرسال تاني.';
                }
                focusStage();
            });
        }
        if (state.pending) showReview(!!focus);
        else if (quiz.attempts_remaining === 0) {
            clearStage(); updateStatus();
            stage.append(quizNode('p', 'استخدمت كل محاولاتك. تقدر تراجع نتائجك وتكمّل تعلّمك.', 'mb-3'));
            const history = quizNode('a', 'شوف نتائجك في اختباراتي', 'btn btn-outline-primary btn-lg');
            history.href = '/elearning/#my-quizzes'; stage.append(history);
        } else showQuestion(!!focus);
        if (crosswordQuizNav && location.hash === '#quiz' && !focus) syncCrosswordQuizView(true);
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    if (markBtn) {
        markBtn.addEventListener('click', function () {
            const markRevision = privateRevision;
            markBtn.disabled = true;
            markBtn.innerHTML = '<span class="spinner-border spinner-border-sm ms-2"></span> بنحفظ...';

            markProgress('completed')
                .then(function (result) {
                    if (markRevision !== privateRevision) return;
                    setCompletedUi();
                    const hasCelebration = showBadgeCelebration(result.new_badges || []);
                    if (page.nextUrl) {
                        setTimeout(function () {
                            if (markRevision !== privateRevision) return;
                            window.location.href = page.nextUrl;
                        }, hasCelebration ? 2200 : 900);
                    }
                })
                .catch(function (error) {
                    if (markRevision !== privateRevision) return;
                    console.error('Mark complete failed:', error);
                    markBtn.disabled = false;
                    markBtn.classList.add('btn-success');
                    markBtn.classList.remove('btn-secondary');
                    markBtn.innerHTML = '<i class="fas fa-check-circle mx-2"></i> كملت الدرس';
                    alert('Could not save progress. Check your connection and try again.');
                });
        });
    }
})();
