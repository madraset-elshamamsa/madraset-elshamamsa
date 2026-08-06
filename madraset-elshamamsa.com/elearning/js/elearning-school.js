document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    var page = window.ElearningPage || {};
    if (!page.schoolId) return;

    function clearSkeletons() {
        document.querySelectorAll('.el-progress-wrap').forEach(function (wrap) {
            if (wrap.querySelector('.el-skeleton__bar')) wrap.innerHTML = '';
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
                var noResults = visibleCount === 0;
                emptyState.textContent = noResults ? 'مفيش نتايج مطابقة للبحث.' : '';
                emptyState.classList.toggle('is-visible', noResults);
            }
        }

        searchInput.addEventListener('input', applyFilter);
    }

    setupCatalogSearch();

    window.ElearningApi.loadSession().then(function (session) {
        if (!session.authenticated) {
            clearSkeletons();
            return;
        }

        return window.ElearningApi.getJson('/api/index.php/elearning/progress?school_id=' + page.schoolId)
            .then(function (data) {
                clearSkeletons();

                var pct = data.course_progress_percentage || 0;
                var completedCount = (data.completed_lessons || []).length;
                var totalCount = data.total_lessons || 0;

                var bar = document.getElementById('el-school-progress-bar');
                var text = document.getElementById('el-school-progress-text');
                var wrap = document.getElementById('el-school-progress-wrap');

                if (bar) bar.style.width = pct + '%';
                if (text) text.textContent = 'أتممت ' + completedCount + ' من ' + totalCount + ' درس (' + pct + '%)';
                if (wrap) wrap.style.display = 'block';

                // Per-course progress bars
                var courseProgress = (data.progress || {}).courses || {};
                Object.entries(courseProgress).forEach(function (entry) {
                    var cid = entry[0];
                    var cpct = entry[1];
                    var courseWrap = document.getElementById('el-course-progress-' + cid);
                    var label = document.getElementById('el-course-progress-label-' + cid);
                    if (courseWrap) courseWrap.innerHTML = '<div class="el-progress__bar" style="width:' + cpct + '%"></div>';
                    if (label) label.textContent = cpct + '% مكتمل';
                });
            })
            .catch(function (error) {
                console.error('School progress hydration failed:', error);
                clearSkeletons();
            });
    });
});
