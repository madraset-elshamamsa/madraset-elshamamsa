document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const heroLoggedOut = document.getElementById('el-hero-logged-out');
    const heroLoggedIn = document.getElementById('el-hero-logged-in');
    const heroSkeleton = document.getElementById('el-hero-skeleton');
    const userName = document.getElementById('el-user-name');
    const heroSummary = document.getElementById('el-hero-summary');
    const resumeSection = document.getElementById('el-resume-section');
    const gamificationSection = document.getElementById('el-gamification-section');
    const weeklyGoalForm = document.getElementById('el-weekly-goal-form');
    const weeklyTarget = document.getElementById('el-weekly-target');

    function show(element, display) {
        if (element) element.style.display = display || 'block';
    }

    function hide(element) {
        if (element) element.style.display = 'none';
    }

    function clearSkeletons() {
        hide(heroSkeleton);
        document.querySelectorAll('.el-progress-wrap').forEach(function (wrap) {
            if (wrap.querySelector('.el-skeleton__bar')) {
                wrap.innerHTML = '';
            }
        });
    }

    function showLoggedOut() {
        clearSkeletons();
        hide(heroLoggedIn);
        if (gamificationSection) gamificationSection.hidden = true;
        show(heroLoggedOut);
        document.dispatchEvent(new CustomEvent('elearning:dashboard', { detail: { authenticated: false } }));
    }

    function formatArabicDate(value) {
        if (!value) return '';
        const date = new Date(value + 'T12:00:00');
        return new Intl.DateTimeFormat('ar-EG', {
            day: 'numeric',
            month: 'short'
        }).format(date);
    }

    function safeIconClass(value) {
        return /^fas fa-[a-z0-9-]+$/.test(value || '') ? value : 'fas fa-award';
    }

    function renderBadges(badges) {
        const list = document.getElementById('el-badge-list');
        const count = document.getElementById('el-badge-count');
        if (!list) return;

        list.replaceChildren();
        let earnedCount = 0;

        (badges || []).forEach(function (badge) {
            if (badge.earned) earnedCount += 1;

            const item = document.createElement('li');
            item.className = 'el-badge-item ' + (badge.earned ? 'is-earned' : 'is-locked');

            const icon = document.createElement('span');
            icon.className = 'el-badge-item__icon';
            icon.setAttribute('aria-hidden', 'true');
            const iconGlyph = document.createElement('i');
            iconGlyph.className = safeIconClass(badge.icon_class);
            icon.appendChild(iconGlyph);

            const copy = document.createElement('span');
            const name = document.createElement('strong');
            name.className = 'd-block';
            name.textContent = badge.name_ar || '';
            const description = document.createElement('span');
            description.className = 'el-badge-item__description';
            description.textContent = badge.description_ar || '';
            copy.append(name, description);

            const state = document.createElement('span');
            state.className = 'visually-hidden';
            state.textContent = badge.earned ? 'تم الحصول عليه' : 'لم تحصل عليه بعد';

            item.append(icon, copy, state);
            list.appendChild(item);
        });

        if (count) count.textContent = earnedCount + ' من ' + (badges || []).length;
    }

    function setPendingGoalMessage(targetDays, effectiveOn) {
        const pending = document.getElementById('el-goal-pending');
        if (!pending) return;
        if (!targetDays || !effectiveOn) {
            pending.textContent = 'أي تغيير يبدأ مع الأسبوع القادم.';
            return;
        }
        pending.textContent = 'هدفك الجديد (' + targetDays + ' أيام) يبدأ السبت '
            + formatArabicDate(effectiveOn) + '.';
    }

    function hydrateGamification(gamification) {
        if (!gamification || !gamificationSection) return;

        const goal = gamification.weekly_goal || {};
        const streak = gamification.streak || {};
        const target = Number(goal.target_days || 3);
        const active = Number(goal.active_days || 0);
        const countedActive = Math.min(active, target);
        const pct = target > 0 ? Math.min(100, Math.round((active / target) * 100)) : 0;

        gamificationSection.hidden = false;

        const range = document.getElementById('el-week-range');
        if (range) {
            range.textContent = formatArabicDate(goal.week_start) + ' – ' + formatArabicDate(goal.week_end);
        }

        const count = document.getElementById('el-weekly-count');
        if (count) count.textContent = countedActive + ' / ' + target + ' أيام';

        const progress = document.getElementById('el-weekly-progress');
        const progressBar = document.getElementById('el-weekly-progress-bar');
        if (progress) {
            progress.setAttribute('aria-valuemax', String(target));
            progress.setAttribute('aria-valuenow', String(countedActive));
        }
        if (progressBar) progressBar.style.width = pct + '%';

        const message = document.getElementById('el-weekly-message');
        if (message) {
            message.textContent = goal.met
                ? 'أحسنت! حققت هدف الأسبوع. كمّل تعلّمك بدروس واختبارات على مهلك.'
                : 'باقي ' + Math.max(0, target - active) + ' أيام لتحقيق هدف الأسبوع.';
            message.className = goal.met ? 'el-weekly-message is-met mt-3 mb-0' : 'mt-3 mb-0';
        }

        const currentStreak = document.getElementById('el-current-streak');
        const bestStreak = document.getElementById('el-best-streak');
        if (currentStreak) currentStreak.textContent = streak.current_weeks || 0;
        if (bestStreak) bestStreak.textContent = streak.best_weeks || 0;

        if (weeklyTarget) {
            weeklyTarget.value = String(goal.pending_target_days || target);
        }
        setPendingGoalMessage(goal.pending_target_days, goal.pending_effective_on);
        renderBadges(gamification.badges || []);
    }

    function hydrateResume(lesson) {
        if (!lesson || !resumeSection) return;

        const school = document.getElementById('el-resume-school');
        const course = document.getElementById('el-resume-course');
        const lessonName = document.getElementById('el-resume-lesson');
        const button = document.getElementById('el-resume-btn');
        const image = document.getElementById('el-resume-img');

        if (school) school.textContent = lesson.school_name || '';
        if (course) course.textContent = lesson.course_name || '';
        if (lessonName) lessonName.textContent = lesson.lesson_name || '';
        if (button) button.setAttribute('href', lesson.lesson_url || '#');

        if (image && lesson.image_url) {
            image.src = lesson.image_url;
            image.alt = lesson.lesson_name || '';
            image.style.display = '';
        } else if (image) {
            image.style.display = 'none';
        }

        show(resumeSection);
    }

    function hydrateSchoolProgress(progress) {
        Object.entries(progress || {}).forEach(function (entry) {
            var schoolId = entry[0];
            var pct = entry[1];
            var wrap = document.getElementById('el-school-progress-' + schoolId);
            if (wrap) {
                wrap.innerHTML = '<div class="el-progress__bar" role="progressbar"'
                    + ' aria-valuenow="' + pct + '" aria-valuemin="0" aria-valuemax="100"'
                    + ' style="width:' + pct + '%"></div>';
            }
        });
    }

    function setupCatalogSearch() {
        var searchInput = document.getElementById('el-catalog-search');
        if (!searchInput) return;

        var emptyState = document.getElementById('el-empty-search');
        var cards = document.querySelectorAll('[data-search-text]');

        function applyFilter() {
            var query = (searchInput.value || '').trim().toLowerCase();
            var visibleCount = 0;

            cards.forEach(function (card) {
                var column = card.closest('.col') || card;
                var text = (card.getAttribute('data-search-text') || '').toLowerCase();
                var isVisible = !query || text.includes(query);
                column.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });

            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }

        searchInput.addEventListener('input', applyFilter);
    }

    setupCatalogSearch();

    if (weeklyGoalForm) {
        weeklyGoalForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const targetDays = Number(weeklyTarget && weeklyTarget.value);
            const button = weeklyGoalForm.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.textContent = 'جاري الحفظ...';
            }

            window.ElearningApi.postJson('/api/index.php/elearning/gamification_goal', {
                target_days: targetDays,
            }).then(function (data) {
                const goal = data.weekly_goal || {};
                setPendingGoalMessage(goal.pending_target_days, goal.pending_effective_on);
            }).catch(function (error) {
                console.error('Weekly goal update failed:', error);
                const pending = document.getElementById('el-goal-pending');
                if (pending) pending.textContent = 'تعذّر حفظ الهدف. حاول مرة تانية.';
            }).finally(function () {
                if (button) {
                    button.disabled = false;
                    button.textContent = 'حفظ الهدف القادم';
                }
            });
        });
    }

    window.ElearningApi.loadSession().then(function (session) {
        if (!session.authenticated) {
            showLoggedOut();
            return;
        }
        if (window.ElearningQuizHistory) window.ElearningQuizHistory.start();

        return window.ElearningApi.getJson('/api/index.php/elearning/dashboard')
            .then(function (data) {
                clearSkeletons();
                hide(heroLoggedOut);
                show(heroLoggedIn);

                if (userName) userName.textContent = data.user_first_name || '';

                var completed = data.total_completed_lessons || 0;
                var inProgress = data.courses_in_progress || 0;
                var summaryText = 'كمّلت ' + completed + ' دروس';
                if (inProgress > 0) summaryText += ' و عندك ' + inProgress + ' كورسات شغال فيها';
                if (heroSummary) heroSummary.textContent = summaryText;

                hydrateResume(data.resume_lesson);
                hydrateSchoolProgress((data.progress || {}).schools || {});
                hydrateGamification(data.gamification);
                document.dispatchEvent(new CustomEvent('elearning:dashboard', {
                    detail: { authenticated: true, journey: data.journey, gamification: data.gamification, quizSummary: data.quiz_summary }
                }));
                const quizSummary = document.getElementById('el-quizzes-summary');
                if (quizSummary && data.quiz_summary) {
                    quizSummary.textContent = data.quiz_summary.quizzes_taken + ' اختبارات · '
                        + data.quiz_summary.attempts_recorded + ' محاولات مسجلة';
                }
            })
            .catch(function (error) {
                console.error('LMS dashboard hydration failed:', error);
                showLoggedOut();
            });
    });
});
