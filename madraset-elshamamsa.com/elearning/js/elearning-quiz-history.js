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
        const element = node('button', text, 'btn btn-outline-primary');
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
        if (attempt.type === 'crossword') {
            const arabic = attempt.crossword?.policy === 'arabic-words-v1';
            target.append(node('p', 'نتيجتك المحفوظة: ' + Number(attempt.score_percentage).toFixed(1) + '٪', 'fw-bold'));
            attempt.feedback.forEach(function (f) {
                const item=node('div',null,'border rounded p-3 mb-2');
                item.append(node('p',f.clue,'fw-bold'),node('p',f.correct?'صحيحة ✓':'راجع الإجابة'));
                for(const [label,value]of [['إجابتك: ',f.submitted],['الإجابة: ',f.expected]]){const p=node('p',label),answer=node('bdi',value);answer.lang=arabic?'ar':'cop';answer.dir=arabic?'rtl':'ltr';p.append(answer);item.append(p);}
                if(!f.scored)item.append(node('p','الكلمة المعطاة بالكامل لا تدخل في الدرجة.'));
                target.append(item);
            });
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
        const article = node('article', null, 'learner-quiz-summary card p-3 p-md-4');
        const heading = node('h4', quiz.lesson_name, 'h4 mb-2'); heading.tabIndex = -1;
        const subject = { taqs: 'طقس', al7an: 'ألحان', coptic: 'قبطي' }[quiz.school_key];
        article.append(heading, node('p', quiz.level_label ? [subject, quiz.level_label].filter(Boolean).join(' · ') : quiz.course_name, 'small home-muted mb-3'));
        const scores = node('div', null, 'learner-score-facts p-3 my-3');
        scores.append(node('small', 'أفضل نتيجة ليك', 'home-muted d-block'), node('strong', quiz.best_score === null ? '—' : Number(quiz.best_score).toLocaleString('ar-EG') + '٪', 'home-quiz-score d-block'));
        article.append(scores, node('p', 'المحاولات: ' + quiz.attempts_used + ' · متبقي: ' + quiz.attempts_remaining, 'small mb-3'));
        if (quiz.lesson_url && /^\/elearning\/Lessons\/reader\.php\?id=[1-9][0-9]*$/.test(quiz.lesson_url)) {
            const link = node('a', quiz.attempts_used === 0 ? 'ابدأ الاختبار' : quiz.attempts_remaining > 0 ? 'ارجع للدرس وحاول تاني' : 'راجع الدرس', 'btn btn-outline-primary mb-3');
            link.href = quiz.lesson_url + '#el-quiz-panel'; article.append(link);
        }
        if (quiz.attempts_used === 0) { article.append(node('p', 'لسه ما جرّبتش الاختبار ده. ابدأ وقت ما تكون جاهز.', 'small home-muted mb-0')); return article; }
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
        const status = document.getElementById('el-quizzes-status');
        const more = document.getElementById('el-quizzes-more');
        const retry = document.getElementById('el-quizzes-retry');
        const overview = document.getElementById('el-quizzes-overview');
        const detail = document.getElementById('el-quiz-detail');
        const get = id => document.getElementById(id);
        const stageTabs = Array.from(get('el-quiz-stages').querySelectorAll('[data-quiz-stage]'));
        const stages = stageTabs.map(tab => tab.dataset.quizStage);
        const subjects = ['taqs', 'al7an', 'coptic'];
        const query = new URLSearchParams(window.location.search);
        let stage = null, detailTrigger = null, detailOpen = false;
        let offset = 0, busy = false, generation = 0, sessionEpoch = 0, interacted = false;
        let archiveOffset = 0, archiveBusy = false, archiveLoaded = false;
        let boardReady = false, boardBusy = false, boardGeneration = 0, refreshedAt = 0, detailQuizId = null;
        const levelOffsets = new Map();
        function revealStageTab() {
            const tab = stageTabs.find(item => item.dataset.quizStage === stage);
            const strip = get('el-quiz-stages');
            if (tab && tab.getClientRects().length) {
                const box = tab.getBoundingClientRect(), bounds = strip.getBoundingClientRect();
                // Reveal only within the horizontal strip; never scroll the page.
                if (box.left < bounds.left) strip.scrollLeft += box.left - bounds.left;
                else if (box.right > bounds.right) strip.scrollLeft += box.right - bounds.right;
            }
        }
        const homeQuizTab = get('home-tab-quizzes');
        if (homeQuizTab) homeQuizTab.addEventListener('click', revealStageTab);
        function clearPrivate() {
            ++sessionEpoch; ++generation; busy = false;
            ++boardGeneration; boardReady = false; boardBusy = false; levelOffsets.clear();
            stages.forEach(key => subjects.forEach(subject => get('quiz-list-' + key + '-' + subject).replaceChildren()));
            get('el-quiz-archive-list').replaceChildren(); archiveLoaded = false; archiveOffset = 0;
            detail.replaceChildren(); detailOpen = false; detail.hidden = true;
            get('el-quizzes-summary').textContent = '';
            overview.hidden = true; more.hidden = true; get('el-quiz-archive-more').hidden = true;
            get('el-quiz-archive-retry').hidden = true; more.disabled = false;
            status.textContent = 'سجّل دخولك من جديد عشان تشوف اختباراتك.';
        }
        function showDetail(quiz, trigger) {
            detailTrigger = trigger; detailQuizId = quiz.quiz_id; detailOpen = true;
            detail.replaceChildren();
            const back = button('→ كل الاختبارات', function () {
                detail.querySelectorAll('audio').forEach(function (clip) { clip.pause(); });
                detailOpen = false; detail.hidden = true; overview.hidden = false; more.hidden = offset === null;
                const replacement = get('quiz-stage-' + stage).querySelector('[data-quiz-id="' + detailQuizId + '"]') || get('el-quiz-archive-list').querySelector('[data-quiz-id="' + detailQuizId + '"]');
                if (replacement || detailTrigger) (replacement || detailTrigger).focus();
            });
            back.className = 'btn btn-link mb-3';
            detail.append(back, quizItem(quiz)); detail.hidden = false; overview.hidden = true; more.hidden = true;
            detail.scrollIntoView({ block: 'start', behavior: 'instant' });
            detail.querySelector('h4').focus({ preventScroll: true });
        }
        function quizRow(quiz) {
            const attempted = quiz.attempts_used > 0;
            const state = !attempted ? 'لم تبدأ' : quiz.passed ? 'اجتزته' : 'حاول تاني';
            const symbol = !attempted ? '➖' : quiz.passed ? '✅' : '✖️';
            const row = node('li', null, 'home-quiz-row d-flex align-items-center justify-content-between gap-2 py-2 border-bottom');
            const open = button('', function () { showDetail(quiz, open); });
            open.className = 'btn home-quiz-status'; open.dataset.state = !attempted ? 'new' : quiz.passed ? 'passed' : 'retry';
            open.dataset.quizId = quiz.quiz_id;
            open.title = state; open.setAttribute('aria-label', state + ': ' + quiz.lesson_name);
            const glyph = node('span', symbol); glyph.setAttribute('aria-hidden', 'true'); open.append(glyph);
            row.append(node('span', quiz.lesson_name, 'small'), open); return row;
        }
        function selectStage(key, updateUrl) {
            if (!stages.includes(key) || key === stage) return;
            stage = key; detailOpen = false; detail.hidden = true; detail.replaceChildren(); overview.hidden = false;
            ++generation; busy = false; more.disabled = boardBusy;
            stageTabs.forEach(tab => {
                const active = tab.dataset.quizStage === key;
                tab.setAttribute('aria-selected', String(active)); tab.tabIndex = active ? 0 : -1;
                tab.classList.toggle('active', active); get('quiz-stage-' + tab.dataset.quizStage).hidden = !active;
            });
            revealStageTab();
            if (updateUrl) { const url = new URL(window.location.href); url.searchParams.set('quiz_stage', key); window.history.replaceState(null, '', url); }
            if (boardReady) { offset = levelOffsets.get(key); more.hidden = offset === null; status.textContent = ''; }
            else loadBoard();
        }
        function loadBoard(force) {
            if (boardBusy || busy || boardReady && !force) return;
            const request = ++boardGeneration, epoch = sessionEpoch;
            boardBusy = true; retry.hidden = true;
            more.disabled = true;
            status.textContent = boardReady ? 'بنحدّث النتائج…' : 'بنحمّل الاختبارات…';
            window.ElearningApi.getJson(endpoint + '?view=board').then(data => {
                if (request !== boardGeneration || epoch !== sessionEpoch) return;
                stages.forEach(key => {
                    const page = data.levels[key];
                    subjects.forEach(subject => get('quiz-list-' + key + '-' + subject).replaceChildren());
                    page.items.forEach(quiz => { if (subjects.includes(quiz.school_key)) get('quiz-list-' + key + '-' + quiz.school_key).append(quizRow(quiz)); });
                    levelOffsets.set(key, page.next_offset);
                    subjects.forEach(subject => { const empty = get('quiz-empty-' + key + '-' + subject); empty.hidden = get('quiz-list-' + key + '-' + subject).children.length > 0; empty.textContent = 'لسه مفيش اختبارات هنا.'; });
                });
                boardReady = true; refreshedAt = Date.now(); offset = levelOffsets.get(stage);
                more.hidden = detailOpen || offset === null; overview.hidden = detailOpen; status.textContent = '';
                const empty = get('home-quizzes-empty'); if (empty) empty.hidden = true;
            }).catch(error => {
                if (request !== boardGeneration || epoch !== sessionEpoch) return;
                if (error.status === 401) { clearPrivate(); retry.hidden = false; return; }
                status.textContent = 'تعذّر تحديث الاختبارات. حاول تاني.'; retry.hidden = false;
            }).finally(() => { if (request === boardGeneration) { boardBusy = false; more.disabled = false; } });
        }
        function load(reset) {
            if (reset) { loadBoard(true); return; }
            if ((busy || boardBusy) && !reset) return;
            const request = ++generation, epoch = sessionEpoch, key = stage;
            if (reset) {
                offset = 0; more.hidden = true;
                subjects.forEach(subject => { get('quiz-list-' + key + '-' + subject).replaceChildren(); get('quiz-empty-' + key + '-' + subject).textContent = 'بنحمّل الاختبارات…'; get('quiz-empty-' + key + '-' + subject).hidden = false; });
            }
            busy = true; more.disabled = true; retry.hidden = true; status.textContent = 'بنحمّل نتائجك...';
            window.ElearningApi.getJson(endpoint + '?view=catalog&level=' + encodeURIComponent(key) + '&offset=' + offset).then(function (data) {
                if (request !== generation || epoch !== sessionEpoch) return;
                data.items.forEach(function (quiz) {
                    if (subjects.includes(quiz.school_key)) get('quiz-list-' + key + '-' + quiz.school_key).append(quizRow(quiz));
                });
                offset = data.next_offset; more.hidden = detailOpen || offset === null;
                levelOffsets.set(key, offset);
                overview.hidden = detailOpen;
                const empty = document.getElementById('home-quizzes-empty'); if (empty) empty.hidden = true;
                subjects.forEach(subject => { const empty = get('quiz-empty-' + key + '-' + subject); empty.hidden = get('quiz-list-' + key + '-' + subject).children.length > 0; empty.textContent = 'لسه مفيش اختبارات هنا.'; });
                status.textContent = '';
            }).catch(function (error) {
                if (request !== generation || epoch !== sessionEpoch) return;
                if (error.status === 401) { clearPrivate(); retry.hidden = false; return; }
                status.textContent = 'اختباراتك مش متاحة دلوقتي. تقدر تكمّل تعلّمك وتحاول تاني.';
                subjects.forEach(subject => { const empty = get('quiz-empty-' + key + '-' + subject); if (!empty.hidden) empty.textContent = 'تعذّر التحميل.'; });
                retry.hidden = false;
            }).finally(function () { if (request === generation) { busy = false; more.disabled = false; } });
        }
        function loadArchive() {
            if (archiveBusy) return;
            const epoch = sessionEpoch; archiveBusy = true;
            get('el-quiz-archive-more').disabled = true; get('el-quiz-archive-retry').hidden = true;
            get('el-quiz-archive-status').textContent = 'بنحمّل النتائج السابقة…';
            window.ElearningApi.getJson(endpoint + '?view=catalog&scope=archive&offset=' + archiveOffset).then(data => {
                if (epoch !== sessionEpoch) return;
                data.items.forEach(quiz => get('el-quiz-archive-list').append(quizRow(quiz)));
                archiveOffset = data.next_offset; archiveLoaded = true;
                get('el-quiz-archive-more').hidden = archiveOffset === null;
                get('el-quiz-archive-status').textContent = get('el-quiz-archive-list').children.length ? '' : 'مفيش اختبارات أخرى هنا.';
            }).catch(error => {
                if (epoch !== sessionEpoch) return;
                if (error.status === 401) { clearPrivate(); retry.hidden = false; return; }
                get('el-quiz-archive-status').textContent = 'تعذّر تحميل النتائج السابقة.'; get('el-quiz-archive-retry').hidden = false;
            }).finally(() => { archiveBusy = false; get('el-quiz-archive-more').disabled = false; });
        }
        get('el-quiz-archive').addEventListener('toggle', () => { if (get('el-quiz-archive').open && !archiveLoaded) loadArchive(); });
        get('el-quiz-archive-more').addEventListener('click', loadArchive); get('el-quiz-archive-retry').addEventListener('click', loadArchive);
        stageTabs.forEach((tab, index) => {
            tab.addEventListener('click', () => { interacted = true; selectStage(tab.dataset.quizStage, true); });
            tab.addEventListener('keydown', event => {
                let target;
                if (event.key === 'ArrowLeft') target = (index + 1) % stageTabs.length;
                else if (event.key === 'ArrowRight') target = (index - 1 + stageTabs.length) % stageTabs.length;
                else if (event.key === 'Home') target = 0;
                else if (event.key === 'End') target = stageTabs.length - 1;
                if (target === undefined) return;
                event.preventDefault(); interacted = true; selectStage(stageTabs[target].dataset.quizStage, true); stageTabs[target].focus();
            });
        });
        document.addEventListener('elearning:dashboard', event => {
            if (!interacted && !query.has('quiz_stage') && stages.includes(event.detail.journey?.home_stage)) selectStage(event.detail.journey.home_stage, false);
        });
        more.addEventListener('click', () => load(false)); retry.addEventListener('click', () => { overview.hidden = false; load(true); });
        window.addEventListener('focus', () => { if (boardReady && !get('home-quizzes').hidden && Date.now() - refreshedAt > 30000) loadBoard(true); });
        window.addEventListener('pageshow', event => { if (event.persisted && !get('home-quizzes').hidden) loadBoard(true); });
        selectStage(stages.includes(query.get('quiz_stage')) ? query.get('quiz_stage') : stages.includes(query.get('stage')) ? query.get('stage') : stages[0], false);
    }
    window.ElearningQuizHistory = { start: start };
})();
