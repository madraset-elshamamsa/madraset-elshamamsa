document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    var page = window.ElearningPage || {};
    if (!page.courseId) return;

    window.ElearningApi.loadSession().then(function (session) {
        if (!session.authenticated) return;

        return window.ElearningApi.getJson('/api/index.php/elearning/progress?course_id=' + page.courseId)
            .then(function (data) {
                var pct = data.course_progress_percentage || 0;
                var completedCount = (data.completed_lessons || []).length;
                var totalCount = data.total_lessons || 0;

                var bar = document.getElementById('el-course-progress-bar');
                var text = document.getElementById('el-course-progress-text');
                var wrap = document.getElementById('el-course-progress-wrap');

                if (bar) bar.style.width = pct + '%';
                if (text) text.textContent = 'أتممت ' + completedCount + ' من ' + totalCount + ' درس (' + pct + '%)';
                if (wrap) wrap.style.display = 'block';

                var completedSet = new Set(data.completed_lessons || []);
                var inProgressSet = new Set(data.in_progress_lessons || []);

                document.querySelectorAll('.el-lesson-item').forEach(function (item) {
                    var lessonId = parseInt(item.dataset.lessonId, 10);
                    var statusEl = document.getElementById('el-lesson-status-' + lessonId);
                    if (!statusEl) return;

                    if (completedSet.has(lessonId)) {
                        statusEl.innerHTML = '<span class="badge rounded-circle bg-success text-white" style="width:2rem;height:2rem;line-height:1.4rem;">'
                            + '<i class="fas fa-check"></i></span>';
                        item.classList.add('el-lesson--completed');
                    } else if (inProgressSet.has(lessonId)) {
                        statusEl.innerHTML = '<span class="badge rounded-circle bg-warning text-dark" style="width:2rem;height:2rem;line-height:1.4rem;">'
                            + '<i class="fas fa-circle-half-stroke"></i></span>';
                    }
                });
            })
            .catch(function (error) {
                console.error('Course progress hydration failed:', error);
            });
    });
});
