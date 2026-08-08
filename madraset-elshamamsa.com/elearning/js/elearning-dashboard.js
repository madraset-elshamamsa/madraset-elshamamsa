document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const heroLoggedOut = document.getElementById('el-hero-logged-out');
    const heroLoggedIn = document.getElementById('el-hero-logged-in');
    const heroSkeleton = document.getElementById('el-hero-skeleton');
    const userName = document.getElementById('el-user-name');
    const heroSummary = document.getElementById('el-hero-summary');
    const resumeSection = document.getElementById('el-resume-section');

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
        show(heroLoggedOut);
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

    window.ElearningApi.loadSession().then(function (session) {
        if (!session.authenticated) {
            showLoggedOut();
            return;
        }

        return window.ElearningApi.getJson('/api/index.php/elearning/dashboard')
            .then(function (data) {
                clearSkeletons();
                hide(heroLoggedOut);
                show(heroLoggedIn);

                if (userName) userName.textContent = data.user_first_name || '';

                var completed = data.total_completed_lessons || 0;
                var inProgress = data.courses_in_progress || 0;
                var summaryText = 'كمّلت ' + completed + ' درس';
                if (inProgress > 0) summaryText += ' و عندك ' + inProgress + ' كورس شغال فيه';
                if (heroSummary) heroSummary.textContent = summaryText;

                hydrateResume(data.resume_lesson);
                hydrateSchoolProgress((data.progress || {}).schools || {});
            })
            .catch(function (error) {
                console.error('LMS dashboard hydration failed:', error);
                showLoggedOut();
            });
    });
});
