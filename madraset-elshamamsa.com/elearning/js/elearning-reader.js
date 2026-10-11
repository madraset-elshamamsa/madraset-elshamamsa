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
    const content = document.getElementById('el-lesson-content');
    const statusLabel = document.getElementById('el-reader-status-label');
    const achievementToast = document.getElementById('el-achievement-toast');
    const achievementToastName = document.getElementById('el-achievement-toast-name');
    const achievementToastIcon = document.getElementById('el-achievement-toast-icon');
    const copticFontSelect = document.getElementById('el-coptic-font-select');

    const COPTIC_FONT_KEY = 'el-coptic-font';
    const COPTIC_FONT_VALUES = ['avva', 'noto'];
    let inProgressFired = false;

    function applyCopticFont(value) {
        const font = COPTIC_FONT_VALUES.includes(value) ? value : 'avva';
        if (wrap) wrap.dataset.elCopticFont = font;
        if (copticFontSelect) copticFontSelect.value = font;
        return font;
    }

    let savedCopticFont = 'avva';
    try {
        savedCopticFont = window.localStorage.getItem(COPTIC_FONT_KEY) || 'avva';
    } catch (error) {
        savedCopticFont = 'avva';
    }
    applyCopticFont(savedCopticFont);

    if (copticFontSelect) {
        copticFontSelect.addEventListener('change', function () {
            const font = applyCopticFont(copticFontSelect.value);
            try {
                window.localStorage.setItem(COPTIC_FONT_KEY, font);
            } catch (error) {
                // The selection still applies for this page when storage is unavailable.
            }
        });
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
            loginPrompt.style.display = 'inline-flex';
        }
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

    if (!lessonId || !courseId || !window.ElearningApi) return;

    window.ElearningApi.loadSession().then(function (session) {
        if (!session.authenticated) {
            showLoginPrompt();
            return;
        }

        if (markBtn) markBtn.style.display = 'inline-flex';
        if (loginPrompt) loginPrompt.style.display = 'none';

        window.ElearningApi.getJson('/api/index.php/elearning/progress?course_id=' + courseId)
            .then(hydrateProgress)
            .catch(function (error) {
                console.error('Reader progress hydration failed:', error);
                clearSkeletons();
            });

        loadQuiz();
        window.addEventListener('scroll', checkScrollProgress, { passive: true });
    });

    function loadQuiz() {
        window.ElearningApi.getJson('/api/index.php/elearning/quiz?lesson_id=' + lessonId)
            .then(function (data) {
                if (!data.quiz) {
                    const panel = document.getElementById('el-quiz-panel');
                    if (panel) panel.style.display = 'none';
                    return;
                }
                renderQuiz(data.quiz);
            })
            .catch(function (error) {
                console.warn('Quiz load failed:', error);
            });
    }

    function renderQuiz(quiz) {
        const panel = document.getElementById('el-quiz-panel');
        const content = document.getElementById('el-quiz-content');
        if (!panel || !content) return;

        const html = [
            '<form id="el-quiz-form" data-quiz-id="' + quiz.id + '">',
            quiz.questions.map(function (question, index) {
                return [
                    '<fieldset class="el-quiz-question mb-4 border-0 p-0">',
                    '<legend class="h6 fw-bold mb-3">' + (index + 1) + '. ' + escapeHtml(question.prompt) + '</legend>',
                    '<div class="d-flex flex-column gap-2">',
                    question.answers.map(function (answer) {
                        return [
                            '<label class="el-quiz-answer d-flex align-items-center gap-3 p-3 rounded border cursor-pointer">',
                            '<input type="radio" name="q_' + question.id + '" value="' + answer.id + '" required class="form-check-input mt-0"> ',
                            '<span>' + escapeHtml(answer.answer_text) + '</span>',
                            '</label>'
                        ].join('');
                    }).join(''),
                    '</div>',
                    '</fieldset>'
                ].join('');
            }).join(''),
            '<div class="d-grid mt-4">',
            '<button class="btn btn-primary btn-lg" type="submit">إرسال الإجابات</button>',
            '</div>',
            '<div id="el-quiz-result" class="mt-4" style="display:none;"></div>',
            '</form>'
        ].join('');

        content.innerHTML = html;
        panel.style.display = 'block';

        const quizForm = document.getElementById('el-quiz-form');
        quizForm.dataset.userId = quiz.user_id;
        quizForm.dataset.attemptsRemaining = quiz.attempts_remaining;
        let pending = null;
        try {
            pending = JSON.parse(sessionStorage.getItem('el-quiz-pending-' + quiz.user_id + '-' + quiz.id) || 'null');
        } catch (_) {}
        if (pending && pending.user_id === quiz.user_id && pending.quiz_id === quiz.id && pending.answers && typeof pending.submission_id === 'string') {
            quizForm.quizPendingSubmission = pending;
            quizForm.querySelectorAll('input[type="radio"]').forEach(function (input) {
                input.checked = pending.answers[input.name.replace('q_', '')] === parseInt(input.value, 10);
            });
        }
        if (quiz.attempts_remaining === 0 && !quizForm.quizPendingSubmission) {
            quizForm.querySelector('button[type="submit"]').disabled = true;
        }

        document.getElementById('el-quiz-form').addEventListener('submit', submitQuiz);
    }

    function submitQuiz(event) {
        event.preventDefault();

        const form = event.currentTarget;
        const quizId = parseInt(form.dataset.quizId, 10);
        const submitBtn = form.querySelector('button[type="submit"]');
        const resultEl = document.getElementById('el-quiz-result');
        const answers = {};

        form.querySelectorAll('input[type="radio"]:checked').forEach(function (input) {
            answers[input.name.replace('q_', '')] = parseInt(input.value, 10);
        });

        // Retain identity and original answers until a confirmed response. Include
        // account identity so a shared browser cannot replay another child's work.
        const pendingKey = 'el-quiz-pending-' + form.dataset.userId + '-' + quizId;
        let pending = form.quizPendingSubmission;
        if (!pending) {
            try { pending = JSON.parse(sessionStorage.getItem(pendingKey) || 'null'); } catch (_) {}
        }
        if (pending && pending.user_id !== parseInt(form.dataset.userId, 10)) pending = null;
        if (!pending) pending = { user_id: parseInt(form.dataset.userId, 10), quiz_id: quizId, submission_id: window.crypto.randomUUID(), answers: answers };
        form.quizPendingSubmission = pending;
        try { sessionStorage.setItem(pendingKey, JSON.stringify(pending)); } catch (_) {}

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm ms-2"></span> جاري الإرسال...';
        }

        window.ElearningApi.postJson('/api/index.php/elearning/submit_quiz', pending).then(function (result) {
            form.quizPendingSubmission = null;
            try { sessionStorage.removeItem(pendingKey); } catch (_) {}
            showBadgeCelebration(result.new_badges || []);
            if (resultEl) {
                resultEl.style.display = 'block';
                resultEl.className = 'alert ' + (result.passed ? 'alert-success' : 'alert-warning') + ' border-0 shadow-sm';
                resultEl.innerHTML = [
                    '<div class="d-flex align-items-center gap-3">',
                    '<i class="fas ' + (result.passed ? 'fa-check-circle' : 'fa-exclamation-circle') + ' fa-2x"></i>',
                    '<div>',
                    '<div class="fw-bold fs-5">النتيجة: ' + result.score_percentage + '%</div>',
                    '<div>' + (result.passed ? 'أحسنت! لقد اجتزت الاختبار بنجاح.' : 'للأسف لم تجتز الاختبار هذه المرة. حاول مراجعة الدرس مرة أخرى.') + '</div>',
                    '</div>',
                    '</div>'
                ].join('');
                const prefersReducedMotion = window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                ).matches;
                resultEl.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'nearest' });
            }
            if (submitBtn) {
                submitBtn.disabled = result.attempts_remaining === 0;
                submitBtn.textContent = 'إعادة إرسال الإجابات';
            }
        }).catch(function (error) {
            if ([400, 404].indexOf(error.status) !== -1) {
                form.quizPendingSubmission = null;
                try { sessionStorage.removeItem(pendingKey); } catch (_) {}
            }
            console.error('Quiz submit failed:', error);
            if (resultEl) {
                resultEl.style.display = 'block';
                resultEl.className = 'alert alert-danger border-0 shadow-sm';
                resultEl.textContent = 'حدث خطأ أثناء إرسال الإجابات. يرجى المحاولة مرة أخرى.';
            }
            if (submitBtn) {
                submitBtn.disabled = error.status === 409;
                submitBtn.textContent = 'إرسال الإجابات';
            }
        });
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
            markBtn.disabled = true;
            markBtn.innerHTML = '<span class="spinner-border spinner-border-sm ms-2"></span> بنحفظ...';

            markProgress('completed')
                .then(function (result) {
                    setCompletedUi();
                    const hasCelebration = showBadgeCelebration(result.new_badges || []);
                    if (page.nextUrl) {
                        setTimeout(function () {
                            window.location.href = page.nextUrl;
                        }, hasCelebration ? 2200 : 900);
                    }
                })
                .catch(function (error) {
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
