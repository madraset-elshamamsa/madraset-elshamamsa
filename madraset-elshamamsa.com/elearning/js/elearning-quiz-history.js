(function () {
    'use strict';
    const endpoint = '/api/index.php/elearning/quiz_history';
    function node(tag, text, classes) {
        const element = document.createElement(tag);
        if (text !== undefined && text !== null) element.textContent = text;
        if (classes) element.className = classes;
        return element;
    }
    function date(value) {
        if (!value) return 'التاريخ غير متاح';
        return new Intl.DateTimeFormat('ar-EG', { dateStyle: 'medium', timeStyle: 'short', timeZone: 'Africa/Cairo' }).format(new Date(value));
    }
    function button(text, handler) {
        const element = node('button', text, 'btn btn-outline-primary btn-lg');
        element.type = 'button'; element.addEventListener('click', handler); return element;
    }
    function media(value, target) {
        if (!value) return;
        function trusted(url) {
            try {
                const parsed = new URL(url);
                return parsed.protocol === 'https:' && !parsed.username && !parsed.password && !parsed.port
                    && ['assets.madraset-elshamamsa.com', 'madraset-elshamamsa.com', 'www.madraset-elshamamsa.com'].includes(parsed.hostname);
            } catch (_) { return false; }
        }
        if (value.image && trusted(value.image.url)) {
            const image = node('img', null, 'img-fluid rounded d-block my-2');
            image.src = value.image.url; image.alt = value.image.alt; image.loading = 'lazy';
            image.addEventListener('error', function () { image.replaceWith(node('p', 'الصورة غير متاحة: ' + value.image.alt)); }, { once: true });
            target.append(image);
        }
        if (value.audio && trusted(value.audio.url)) {
            const clip = node('audio', null, 'w-100 my-2');
            clip.controls = true; clip.preload = 'none'; clip.src = value.audio.url;
            clip.setAttribute('aria-label', value.audio.label);
            clip.addEventListener('play', function () {
                document.querySelectorAll('#my-quizzes audio').forEach(function (other) { if (other !== clip) other.pause(); });
            });
            clip.addEventListener('error', function () { clip.replaceWith(node('p', 'الصوت غير متاح: ' + value.audio.label)); }, { once: true });
            target.append(node('p', value.audio.label, 'small mb-1'), clip);
        }
    }
    function feedback(attempt, target) {
        if (!attempt.feedback_available) {
            target.append(node('p', 'الشرح المحفوظ مش متاح للمحاولة دي. نتيجتك لسه محفوظة.', 'mb-0'));
            return;
        }
        const list = node('ol', null, 'ps-4');
        attempt.questions.forEach(function (q) {
            const item = node('li', null, 'mb-4');
            item.append(node('h5', q.prompt, 'h6 fw-bold'));
            media(q.media, item);
            item.append(node('p', q.correct ? 'إجابة صحيحة' : 'نتعلّم من الإجابة دي', q.correct ? 'text-success-emphasis fw-bold' : 'fw-bold'));
            q.answers.forEach(function (a) {
                if (a.id !== q.selected_answer_id && a.id !== q.correct_answer_id) return;
                const label = a.id === q.selected_answer_id ? 'إجابتك: ' : 'الإجابة الصحيحة: ';
                item.append(node('p', label + (a.answer_text || 'الإجابة بالصورة أو الصوت'), 'mb-1'));
                media(a.media, item);
            });
            item.append(node('p', q.explanation, 'mb-0')); list.append(item);
        });
        target.append(list);
    }
    function attemptDetails(attempt) {
        const details = node('details', null, 'border rounded p-3 my-2');
        const summary = node('summary', 'النتيجة: ' + attempt.score_percentage + '٪ · ' + date(attempt.created_at), 'fw-bold py-3');
        const body = node('div', null, 'mt-3');
        const result = node('div', null, 'learner-attempt-result p-3 mt-2');
        result.append(node('strong', attempt.passed ? 'أحسنت! كل خطوة بتعلّمك.' : 'كل محاولة فرصة أفهم أكتر.'), node('p', 'تقدر تراجع الدرس والشرح المحفوظ على مهلك.', 'small mb-0 mt-2'));
        const message = node('p', '', 'small'); message.setAttribute('role', 'status'); message.setAttribute('aria-live', 'polite');
        let loaded = false, busy = false;
        const retry = button('حاول تحميل الشرح تاني', load); retry.hidden = true;
        function load() {
            if (loaded || busy) return;
            busy = true; retry.hidden = true; message.textContent = 'بنحمّل الشرح المحفوظ...';
            window.ElearningApi.getJson(endpoint + '?attempt_id=' + attempt.attempt_id).then(function (data) {
                body.replaceChildren(); feedback(data.attempt, body); loaded = true; message.textContent = '';
            }).catch(function () { message.textContent = 'تعذّر تحميل الشرح. نتيجتك محفوظة.'; retry.hidden = false; })
                .finally(function () { busy = false; });
        }
        details.addEventListener('toggle', function () {
            if (details.open) load();
            else body.querySelectorAll('audio').forEach(function (clip) { clip.pause(); });
        });
        details.append(summary, result, message, body, retry); return details;
    }
    function quizItem(quiz) {
        const article = node('article', null, 'learner-quiz-summary p-3 p-md-4 mb-4');
        article.append(node('h4', quiz.lesson_name, 'h5 mb-2'), node('p', quiz.title, 'mb-2'));
        const scores = node('div', null, 'learner-score-facts d-flex flex-wrap gap-4 p-3 my-3');
        [['أفضل نتيجة ليك', quiz.best_score], ['أول نتيجة ليك', quiz.first_score]].forEach(function (item) {
            const fact = node('div'); fact.append(node('small', item[0], 'home-muted d-block mb-2'), node('strong', Number(item[1]).toLocaleString('ar-EG') + '٪', 'h4')); scores.append(fact);
        });
        article.append(scores);
        article.append(node('p', 'المحاولات المسجلة: ' + quiz.attempts_used + ' · متبقي: ' + quiz.attempts_remaining, 'small mb-3'));
        if (quiz.lesson_url && /^\/elearning\/Lessons\/reader\.php\?id=[1-9][0-9]*$/.test(quiz.lesson_url)) {
            const link = node('a', quiz.attempts_remaining > 0 ? 'ارجع للدرس وحاول تاني' : 'راجع الدرس', 'btn btn-outline-primary mb-3');
            link.href = quiz.lesson_url; article.append(link);
        }
        const details = node('details');
        details.append(node('summary', 'شوف محاولاتي', 'fw-bold py-3'));
        const status = node('p', '', 'mt-2'); status.setAttribute('role', 'status'); status.setAttribute('aria-live', 'polite');
        const list = node('div');
        let offset = 0, loaded = false, busy = false;
        const more = button('محاولات أكتر', load); more.hidden = true;
        const retry = button('حاول تاني', load); retry.hidden = true;
        function load() {
            if (busy) return;
            busy = true; more.disabled = true; retry.hidden = true; status.textContent = 'بنحمّل محاولاتك...';
            window.ElearningApi.getJson(endpoint + '?quiz_id=' + quiz.quiz_id + '&offset=' + offset).then(function (data) {
                data.items.forEach(function (attempt) { list.append(attemptDetails(attempt)); });
                loaded = true; offset = data.next_offset;
                more.hidden = offset === null; status.textContent = list.children.length ? '' : 'لسه مفيش محاولات مسجلة.';
            }).catch(function () { status.textContent = 'تعذّر تحميل المحاولات.'; retry.hidden = false; })
                .finally(function () { busy = false; more.disabled = false; });
        }
        details.addEventListener('toggle', function () {
            if (details.open && !loaded) load();
            if (!details.open) list.querySelectorAll('audio').forEach(function (clip) { clip.pause(); });
        });
        details.append(status, list, more, retry); article.append(details); return article;
    }
    let started = false;
    function start() {
        if (started) return; started = true;
        const section = document.getElementById('my-quizzes');
        if (!section) return;
        section.hidden = false;
        const list = document.getElementById('el-quizzes-list');
        const status = document.getElementById('el-quizzes-status');
        const more = document.getElementById('el-quizzes-more');
        const retry = document.getElementById('el-quizzes-retry');
        const groups = new Map();
        let offset = 0, busy = false, firstLoad = true;
        function load() {
            if (busy) return;
            busy = true; more.disabled = true; retry.hidden = true; status.textContent = 'بنحمّل نتائجك...';
            window.ElearningApi.getJson(endpoint + '?offset=' + offset).then(function (data) {
                data.items.forEach(function (quiz) {
                    const name = quiz.course_name || 'اختبارات الدروس';
                    if (!groups.has(name)) {
                        const group = node('div', null, 'mb-4');
                        group.append(node('h3', name, 'h5 mb-3')); groups.set(name, group); list.append(group);
                    }
                    groups.get(name).append(quizItem(quiz));
                });
                offset = data.next_offset; more.hidden = offset === null;
                section.hidden = list.children.length === 0;
                status.textContent = '';
                if (!section.hidden && firstLoad && window.location.hash === '#my-quizzes') {
                    const title = section.closest('[role="tabpanel"]') || document.getElementById('el-quizzes-title');
                    if (title.getClientRects().length) { title.tabIndex = -1; title.focus(); }
                }
                firstLoad = false;
            }).catch(function (error) {
                status.textContent = error.status === 401 ? 'سجّل دخولك من جديد عشان تشوف نتائجك.' : 'اختباراتك مش متاحة دلوقتي. تقدر تكمّل تعلّمك وتحاول تاني.';
                retry.hidden = false;
            }).finally(function () { busy = false; more.disabled = false; });
        }
        more.addEventListener('click', load); retry.addEventListener('click', load); load();
    }
    window.ElearningQuizHistory = { start: start };
})();
