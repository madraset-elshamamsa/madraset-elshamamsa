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

    document.addEventListener('elearning:private-reset', function () {
        showLoggedOut();
        hide(resumeSection);
        ['el-badge-list', 'el-quiz-detail', 'el-quiz-archive-list'].forEach(function (id) {
            const target = document.getElementById(id);
            if (target) target.replaceChildren();
        });
        const quizzes = document.getElementById('my-quizzes');
        if (quizzes) quizzes.hidden = true;
    });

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

    let badgeFilter = 'all', badgeCatalog = [];
    const badgeFilters = document.getElementById('home-badge-filters');
    if (badgeFilters) badgeFilters.querySelectorAll('[data-badge-filter]').forEach(function (button) {
        button.addEventListener('click', function () {
            badgeFilter = button.dataset.badgeFilter;
            badgeFilters.querySelectorAll('[data-badge-filter]').forEach(function (item) {
                const selected = item === button;
                item.setAttribute('aria-pressed', String(selected)); item.classList.toggle('active', selected);
            });
            renderBadges(badgeCatalog);
        });
    });
    function renderBadges(badges) {
        const list = document.getElementById('el-badge-list');
        const count = document.getElementById('el-badge-count');
        if (!list) return;
        badgeCatalog = badges || [];
        list.replaceChildren();
        const earnedCount = badgeCatalog.filter(function (badge) { return badge.earned; }).length;
        const groups = new Map(), tierNames = { bronze: 'برونزي', silver: 'فضي', gold: 'ذهبي' };
        badgeCatalog.forEach(function (badge) {
            const key = badge.family_key || badge.code;
            if (!groups.has(key)) groups.set(key, []);
            groups.get(key).push(badge);
        });
        const cards = Array.from(groups.values()).map(function (tiers) {
            tiers.sort(function (a, b) { return (a.tier_rank || 0) - (b.tier_rank || 0); });
            const earned = tiers.filter(function (badge) { return badge.earned; }).at(-1);
            const next = tiers.find(function (badge) { return !badge.earned && badge.available !== false; });
            return { tiers: tiers, earned: earned, next: next, badge: earned || next || tiers[0] };
        }).sort(function (a, b) { return Number(Boolean(b.earned)) - Number(Boolean(a.earned)); });
        cards.forEach(function (card) {
            const badge = card.badge;
            if (badgeFilter === 'earned' && !card.earned || badgeFilter === 'upcoming' && !card.next) return;

            const item = document.createElement('li');
            item.className = 'el-badge-item ' + (card.earned ? 'is-earned' : 'is-locked');
            if (badge.tier) item.dataset.tier = badge.tier;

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
            if (badge.tier) {
                const tier = document.createElement('small'); tier.className = 'home-medal-tier d-block mt-2';
                tier.textContent = tierNames[badge.tier] + (card.earned ? ' مكتسب' : ' · الهدف الأول'); copy.append(tier);
            }

            const state = document.createElement('span');
            state.className = 'el-badge-item__state small';
            state.textContent = card.earned ? '✓ حصلت عليها' : 'لسه قدامك';

            item.append(icon, copy);
            const progressBadge = card.next || badge;
            const progress = progressBadge.progress;
            if (progress && Number.isInteger(progress.current) && Number.isInteger(progress.target) && progress.target > 0) {
                const current = Math.min(progress.target, Math.max(0, progress.current));
                const facts = document.createElement('div'); facts.className = 'home-badge-progress w-100';
                const label = document.createElement('small'); label.className = 'home-muted d-block mb-2';
                label.textContent = current.toLocaleString('ar-EG') + ' / ' + progress.target.toLocaleString('ar-EG') + ' · ' + progress.unit;
                if (card.earned && card.next) label.textContent = 'نحو ' + (tierNames[card.next.tier] || 'الهدف الجاي') + ': ' + label.textContent;
                const track = document.createElement('div'); track.className = 'progress';
                track.setAttribute('role', 'progressbar'); track.setAttribute('aria-label', progressBadge.name_ar + ': ' + label.textContent);
                track.setAttribute('aria-valuemin', '0'); track.setAttribute('aria-valuemax', String(progress.target)); track.setAttribute('aria-valuenow', String(current));
                const fill = document.createElement('div'); fill.className = 'progress-bar'; fill.style.width = Math.round(current / progress.target * 100) + '%';
                track.append(fill); facts.append(label, track); item.append(facts);
            }
            item.append(state);
            if (badge.family_key) {
                const details = document.createElement('details'); details.className = 'small w-100';
                const summary = document.createElement('summary'); summary.className = 'py-2'; summary.textContent = 'درجات الميدالية';
                const levels = document.createElement('ul'); levels.className = 'list-unstyled text-start mb-0';
                card.tiers.forEach(function (level) { const entry = document.createElement('li'); entry.className = 'small py-2'; entry.textContent = (level.earned ? '✓ ' : '○ ') + (tierNames[level.tier] || '') + ' — ' + level.description_ar; levels.append(entry); });
                details.append(summary, levels); item.append(details);
            }
            if (card.earned && window.ElearningAchievementShare) item.append(window.ElearningAchievementShare.button({ earned: true, name: card.earned.name_ar + (card.earned.tier ? ' · ' + tierNames[card.earned.tier] : '') }));
            list.appendChild(item);
        });

        if (count) count.textContent = earnedCount.toLocaleString('ar-EG') + ' من ' + (badges || []).length.toLocaleString('ar-EG');
        const filterStatus = document.getElementById('home-badge-filter-status');
        if (filterStatus) filterStatus.textContent = list.children.length ? list.children.length.toLocaleString('ar-EG') + ' إنجازات معروضة' : !badgeCatalog.length ? 'لسه مفيش شارات متاحة.' : badgeFilter === 'earned' ? 'أول شارة مستنياك. كمّل على مهلك.' : 'أحسنت! حصلت على كل الشارات المتاحة.';
        const next = (badges || []).find(function (badge) { return !badge.earned; });
        const nextBox = document.getElementById('home-next-badge');
        const nextText = document.getElementById('home-next-badge-text');
        if (nextBox && nextText) {
            nextBox.hidden = !next;
            nextText.textContent = next ? next.name_ar + ' — ' + next.description_ar : '';
        }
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

            })
            .catch(function (error) {
                console.error('LMS dashboard hydration failed:', error);
                showLoggedOut();
            });
    });
});
