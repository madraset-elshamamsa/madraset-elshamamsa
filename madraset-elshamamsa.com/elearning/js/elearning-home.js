(function () {
    'use strict';
    const root = document.getElementById('el-home');
    if (!root) return;
    const journeyPane = document.getElementById('home-journey');
    journeyPane.setAttribute('aria-busy', 'true');
    const get = id => document.getElementById(id);
    const api = window.ElearningApi;
    const query = new URLSearchParams(window.location.search);
    let initialQuizScroll = ['#my-quizzes', '#home-quizzes'].includes(window.location.hash);
    const stageKeys = Array.from(root.querySelectorAll('[data-stage]')).map(el => el.dataset.stage);
    const subjects = { taqs: 'طقس', al7an: 'ألحان', coptic: 'قبطي' };
    const icons = { taqs: 'fas fa-church', al7an: 'fas fa-music', coptic: 'fas fa-book-open' };
    let selectedStage = stageKeys.includes(query.get('stage')) ? query.get('stage') : null;
    let subject = Object.hasOwn(subjects, query.get('subject')) ? query.get('subject') : 'taqs';
    let data = null, generation = 0, saving = false, savedPage = 0, savedBusy = false;
    let retryStage = selectedStage, retrySubject = subject;
    let pendingStage = selectedStage, pendingSubject = subject;
    const phone = window.matchMedia('(max-width: 575.98px)');
    const viewIds = { journey: 'home-journey', catalog: 'home-catalog', quizzes: 'home-quizzes', achievements: 'home-achievements', saved: 'home-saved', class: 'home-class', settings: 'home-settings' };
    let membershipState = { ready: false, authenticated: false, available: true }, journeyMembershipGeneration = 0;
    const tabs = Array.from(root.querySelectorAll('.home-nav [role="tab"]'));
    const number = value => Number(value).toLocaleString('ar-EG');

    function node(tag, text, classes) {
        const el = document.createElement(tag);
        if (text !== undefined && text !== null) el.textContent = text;
        if (classes) el.className = classes;
        return el;
    }
    function icon(classes) {
        const el = node('i', null, classes);
        el.setAttribute('aria-hidden', 'true');
        return el;
    }
    function safeHref(value) {
        try {
            const url = new URL(value, window.location.origin);
            if (url.origin === window.location.origin || (url.protocol === 'https:' && ['madraset-elshamamsa.com', 'www.madraset-elshamamsa.com'].includes(url.hostname))) return url.href;
        } catch (_) { /* Invalid data never becomes a navigation URL. */ }
        return null;
    }
    function status(message) { get('home-status').textContent = message; }
    function updateUrl() {
        const url = new URL(window.location.href);
        url.searchParams.set('stage', selectedStage);
        url.searchParams.set('subject', subject);
        window.history.replaceState(null, '', url);
    }
    function lessonRow(lesson, index, active) {
        const row = node('div', null, 'home-step' + (lesson.status === 'completed' ? ' is-completed' : '') + (active ? ' is-current' : ''));
        row.dataset.subject = subject;
        if (active) row.setAttribute('aria-current', 'step');
        const marker = node('span', null, 'home-step__marker');
        marker.setAttribute('aria-hidden', 'true');
        marker.append(lesson.status === 'completed' ? icon('fas fa-check') : node('span', number(index + 1)));
        const content = node('div', null, 'home-step__content');
        const body = node('div', null, 'home-step__body');
        const copy = node('div', null, 'home-step__copy');
        copy.append(node('span', subjects[subject], 'home-subject-label'), node('h3', lesson.name));
        if (active && lesson.summary && lesson.summary.trim() !== lesson.name.trim()) copy.append(node('p', Array.from(lesson.summary).slice(0, 150).join(''), 'home-step__summary mb-2'));
        const href = safeHref(lesson.href);
        if (href) {
            const label = active ? (lesson.status === 'in_progress' ? 'كمّل رحلتك ←' : 'ابدأ الخطوة دي ←') : (lesson.status === 'completed' ? 'أكملت الدرس · راجعه ←' : 'افتح الدرس ←');
            const link = node('a', label, active ? 'btn btn-primary mt-1' : 'home-step__link small');
            link.href = href;
            link.setAttribute('aria-label', label.replace('←', '') + ': ' + lesson.name);
            copy.append(link);
        }
        body.append(copy);
        let lessonArt = null;
        if (lesson.image_url) {
            try {
                const imageUrl = new URL(lesson.image_url, window.location.origin);
                if (imageUrl.origin === window.location.origin || imageUrl.protocol === 'https:') lessonArt = imageUrl.href;
            } catch (_) { /* Ignore invalid artwork URLs. */ }
        }
        if (lessonArt) {
            const art = node('img', null, 'home-step__art');
            art.src = lessonArt;
            art.alt = ''; art.width = 125; art.height = 130; art.loading = 'lazy';
            art.addEventListener('error', () => {
                const fallback = node('span', null, 'home-step__symbol');
                fallback.append(icon(icons[subject])); art.replaceWith(fallback);
            }, { once: true });
            body.append(art);
        } else {
            const art = node('span', null, 'home-step__symbol');
            art.append(icon(icons[subject]));
            body.append(art);
        }
        content.append(body); row.append(marker, content);
        return row;
    }
    function checkpoint(path) {
        const complete = path.published_count > 0 && path.completed_count === path.published_count;
        const row = node('div', null, 'home-step home-checkpoint');
        const marker = node('span', null, 'home-step__marker'); marker.append(icon('fas fa-star'));
        const copy = node('div', null, 'home-step__content');
        copy.append(node('h3', complete ? 'أحسنت! أكملت خطوات ' + path.name : 'كل خطوة بتقرّبك'),
            node('p', complete ? 'تقدر تراجع دروسك أو تستكشف مادة تانية.' : 'محطتك: إكمال ' + number(path.published_count) + ' درس في ' + path.name + '، على مهلك.', 'small home-muted mb-0'));
        row.append(marker, copy); return row;
    }
    function renderLessons() {
        const list = get('home-lessons'); list.replaceChildren();
        const path = data.subjects.find(item => item.key === subject);
        get('home-path-description').textContent = data.authenticated
            ? number(path.completed_count) + ' من ' + number(path.published_count) + ' خطوة في ' + path.name
            : 'اختار أي درس في ' + path.name + ' وابدأ رحلتك.';
        if (!data.lessons.length) {
            const empty = node('div', null, 'py-5 text-center home-muted');
            empty.append(icon(icons[subject] + ' fa-2x mb-3'), node('h3', 'مفيش دروس منشورة هنا لسه', 'h6'), node('p', 'استكشف مادة أو مستوى تاني، أو افتح كل المناهج.', 'small'));
            const link = node('a', 'استكشف كل المناهج ←', 'btn btn-outline-primary'); link.href = '#home-catalog'; empty.append(link); list.append(empty); return;
        }
        const currentIndex = data.lessons.findIndex(l => l.id === data.resume_lesson_id);
        const hiddenCount = currentIndex > 0 ? Math.max(0, currentIndex - (phone.matches ? 0 : 1)) : 0;
        let previous = null;
        if (hiddenCount) {
            previous = node('details', null, 'home-previous');
            previous.append(node('summary', hiddenCount === 1 ? 'شوف الخطوة السابقة' : 'شوف ' + number(hiddenCount) + ' خطوات سابقة'));
            list.append(previous);
        }
        data.lessons.forEach((lesson, i) => {
            const row = lessonRow(lesson, i, i === currentIndex);
            (i < hiddenCount ? previous : list).append(row);
        });
        list.append(checkpoint(path));
    }
    function renderAwards() {
        const target = get('home-stage-awards'); target.replaceChildren();
        if (!data.authenticated) { target.append(node('p', 'سجّل دخولك عشان تحفظ خطواتك وإنجازاتك.', 'home-muted')); return; }
        if (!data.storage_available) { target.append(node('p', 'حفظ إنجازات المستويات مش متاح دلوقتي. تقدّم دروسك محفوظ زي ما هو.', 'home-muted')); return; }
        if (!data.stage_achievements.length) { target.append(node('p', 'أول محطة إنجاز مستنياك. كمّل الدروس المنشورة في أي مستوى.', 'home-muted')); return; }
        data.stage_achievements.forEach(award => {
            const badge = node('div', null, 'home-earned');
            badge.append(icon('fas fa-award'), node('strong', award.label));
            const date = /^\d{4}-\d{2}-\d{2}/.test(award.earned_at || '') ? new Date(award.earned_at.slice(0, 10) + 'T12:00:00') : null;
            if (date && !Number.isNaN(date.getTime())) badge.append(node('small', date.toLocaleDateString('ar-EG'), 'd-block mt-2'));
            if (window.ElearningAchievementShare) badge.append(window.ElearningAchievementShare.button({ earned: true, name: award.label }));
            target.append(badge);
        });
    }
    function render() {
        selectedStage = data.selected_stage; subject = data.selected_subject;
        pendingStage = selectedStage; pendingSubject = subject;
        root.dataset.subject = subject;
        const stage = data.stages.find(item => item.key === selectedStage);
        get('home-path-title').textContent = 'رحلة ' + stage.level_label;
        get('home-stage-select').value = selectedStage;
        const nextLesson = data.lessons.find(lesson => lesson.id === data.resume_lesson_id);
        const quickHref = nextLesson && safeHref(nextLesson.href);
        get('home-quick-resume').hidden = !quickHref;
        if (quickHref) {
            get('home-quick-title').textContent = 'خطوتك الجاية: ' + nextLesson.name;
            get('home-quick-link').href = quickHref;
            get('home-quick-link').textContent = nextLesson.status === 'in_progress' ? 'كمّل رحلتك ←' : 'ابدأ الخطوة دي ←';
        }
        root.querySelectorAll('[data-stage]').forEach(el => {
            const item = data.stages.find(s => s.key === el.dataset.stage);
            if (item.key === selectedStage) el.setAttribute('aria-current', 'step'); else el.removeAttribute('aria-current');
            el.classList.toggle('is-earned', item.earned);
            el.querySelector('.home-stage__state').textContent = item.key === data.home_stage ? 'مستواي' : item.earned ? 'إنجاز حصلت عليه' : item.key === selectedStage ? 'بتستكشفه' : '';
        });
        root.querySelectorAll('[data-subject]').forEach(el => {
            if (el.matches('button')) el.setAttribute('aria-pressed', String(el.dataset.subject === subject));
        });
        get('home-return').hidden = !data.home_stage || data.home_stage === selectedStage;
        const choosing = data.authenticated && data.home_stage !== selectedStage;
        get('home-onboarding').hidden = !choosing;
        get('home-choice-title').textContent = data.home_stage ? 'بتستكشف مستوى تاني' : 'اختار البداية المناسبة ليك';
        get('home-choice-copy').textContent = data.home_stage ? 'التصفّح مش بيغيّر مستواك. لو ده مستواك دلوقتي، احفظ اختيارك.' : 'اختار مستواك من الطريق فوق، واحفظه عشان ترجع له من أي جهاز.';
        get('home-save-stage').disabled = !data.storage_available || saving;
        get('home-quizzes-signin').hidden = data.authenticated;
        if (!data.authenticated) get('home-quizzes-empty').hidden = true;
        if (!data.authenticated) get('el-gamification-section').hidden = true;
        const next = get('home-next-stage'); next.replaceChildren(); next.hidden = !stage.complete;
        if (stage.complete) {
            next.append(node('strong', 'أحسنت! أكملت كل الدروس المنشورة في المستوى ده.'), node('p', 'إنجازك يفضل معاك، ولو اتضاف درس جديد هتلاقيه في الرحلة.', 'small mt-2 mb-0'));
            if (data.next_stage) {
                const button = node('button', 'استكشف المستوى الجاي ←', 'btn btn-outline-primary'); button.type = 'button';
                button.addEventListener('click', () => load(data.next_stage, pendingSubject)); next.append(button);
            }
        }
        renderLessons(); renderAwards(); renderJourneyEnrollment(); updateUrl();
        document.dispatchEvent(new CustomEvent('elearning:journey', { detail: data }));
        if (initialQuizScroll) {
            initialQuizScroll = false;
            if (!get('home-quizzes').hidden) get('home-quizzes').scrollIntoView({ block: 'start', behavior: 'instant' });
        }
        status(data.authenticated && !data.storage_available ? 'اختيار المستوى وإنجازاته مش متاحين للحفظ دلوقتي. تقدر تتعلّم، وتقدّم دروسك محفوظ.' : (data.home_stage === selectedStage ? 'ده مستواك. تقدر تستكشف أي محطة تانية في أي وقت.' : 'بتستكشف ' + stage.level_label + ' — كل الدروس المنشورة متاحة ليك.'));
    }
    // Without an account there is no saved progress, so start at the first lesson not opened on this device.
    function skipOpenedLessons() {
        const history = window.RecentReadingHistory;
        if (data.authenticated || !history?.linkKey) return;
        const reads = history.lastReads();
        const next = data.lessons.find(lesson => safeHref(lesson.href) && !reads.has(history.linkKey(lesson.href)));
        if (next) data.resume_lesson_id = next.id;
    }
    async function load(stage, material) {
        if (saving) return;
        const request = ++generation;
        retryStage = stage; retrySubject = material || subject;
        pendingStage = stage; pendingSubject = material || subject;
        journeyPane.setAttribute('aria-busy', 'true'); get('home-retry').hidden = true;
        get('home-save-stage').disabled = true;
        status('بنحمّل خطوات الرحلة…');
        const params = new URLSearchParams({ subject: material || subject });
        if (stage) params.set('stage', stage);
        try {
            const result = await api.getJson('/api/index.php/elearning/journey?' + params);
            if (request !== generation) return;
            data = result; skipOpenedLessons(); render();
        } catch (error) {
            if (request !== generation) return;
            if (data) get('home-stage-select').value = data.selected_stage;
            pendingStage = selectedStage; pendingSubject = subject;
            status('مش قادرين نحمّل الرحلة دلوقتي. جرّب تاني أو افتح تبويب كل المناهج.');
            get('home-retry').hidden = false;
            if (!data) document.dispatchEvent(new Event('elearning:journey-unavailable'));
        } finally {
            if (request === generation) {
                journeyPane.setAttribute('aria-busy', 'false');
                get('home-save-stage').disabled = saving || !data || !data.storage_available;
            }
        }
    }
    root.querySelectorAll('[data-stage]').forEach(el => el.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
        event.preventDefault(); load(el.dataset.stage, pendingSubject);
    }));
    get('home-stage-select').addEventListener('change', event => load(event.target.value, pendingSubject));
    get('home-subjects').addEventListener('click', event => {
        const button = event.target.closest('[data-subject]');
        if (button) load(pendingStage, button.dataset.subject);
    });
    get('home-return').addEventListener('click', () => load(data.home_stage, pendingSubject));
    get('home-years-toggle').addEventListener('click', () => {
        const open = get('home-stages').classList.toggle('is-expanded');
        get('home-years-toggle').setAttribute('aria-expanded', String(open));
        get('home-years-toggle').textContent = open ? 'اختصر الطريق' : 'كل المستويات';
    });
    phone.addEventListener('change', () => { if (data) renderLessons(); });
    get('home-retry').addEventListener('click', () => load(retryStage, retrySubject));
    get('home-save-stage').addEventListener('click', async () => {
        if (!data || saving) return;
        saving = true; ++generation; get('home-save-stage').disabled = true; get('home-save-stage').textContent = 'بنحفظ اختيارك…';
        document.dispatchEvent(new CustomEvent('elearning:journey-saving', { detail: true }));
        try {
            data = await api.postJson('/api/index.php/elearning/journey', { stage_key: selectedStage, subject });
            render(); status('حفظنا مستواك. هتلاقي رحلتك هنا من أي جهاز.');
        } catch (error) {
            status(error.status === 401 || error.status === 403 ? 'سجّل دخولك من جديد عشان تحفظ مستواك.' : 'تعذّر تأكيد حفظ اختيارك. جرّب تاني، وتقدر تكمّل تصفّح عادي.');
        } finally { saving = false; document.dispatchEvent(new CustomEvent('elearning:journey-saving', { detail: false })); journeyPane.setAttribute('aria-busy', 'false'); get('home-save-stage').disabled = !data.storage_available; get('home-save-stage').textContent = 'ده مستواي'; }
    });
    const libraryTabs = Array.from(get('home-library-tabs').querySelectorAll('[role="tab"]'));
    function libraryView(name) {
        libraryTabs.forEach(tab => {
            const active = tab.dataset.libraryView === name;
            tab.setAttribute('aria-selected', String(active)); tab.tabIndex = active ? 0 : -1;
            tab.classList.toggle('active', active);
            get('home-library-' + tab.dataset.libraryView).hidden = !active;
        });
        if (name === 'saved' && !savedPage) loadSaved(false);
    }
    libraryTabs.forEach((tab, index) => {
        tab.addEventListener('click', () => libraryView(tab.dataset.libraryView));
        tab.addEventListener('keydown', event => {
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? 1 : ['ArrowLeft', 'ArrowRight'].includes(event.key) ? 1 - index : null;
            if (next === null) return;
            event.preventDefault(); libraryView(libraryTabs[next].dataset.libraryView); libraryTabs[next].focus({ preventScroll: true });
        });
    });
    let coursesGeneration = 0;
    async function renderJourneyEnrollment() {
        const serial = ++journeyMembershipGeneration;
        const box = get('home-journey-enrollment'), list = get('home-journey-courses'), message = get('home-journey-enrollment-status');
        list.replaceChildren(); message.textContent = ''; box.hidden = !data || !membershipState.ready;
        if (box.hidden) return;
        if (!membershipState.authenticated) {
            const link = node('a', 'سجّل دخولك', 'btn btn-primary align-self-start');
            link.href = '/login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search + '#home-journey');
            list.append(node('p', 'حابب تحفظ رحلتك وتجمع ميداليات وجوايز؟', 'mb-0'), link); return;
        }
        if (!membershipState.available) { message.textContent = 'الاشتراك مش متاح دلوقتي. تقدر تتصفّح كل الدروس.'; return; }
        const ids = data.subjects.find(item => item.key === subject)?.course_ids || [];
        box.hidden = ids.length === 0;
        try {
            const catalog = await window.ElearningEnrollment.catalog();
            if (serial !== journeyMembershipGeneration) return;
            catalog.filter(course => ids.includes(Number(course.id))).forEach(course => {
                const row = node('div', null, 'd-flex align-items-center justify-content-between flex-wrap gap-3');
                const enrolled = window.ElearningEnrollment.isEnrolled(course.id);
                const copy = node('div'); copy.append(node('strong', course.name), node('p', enrolled ? 'أنت منضم للمنهج' : 'انضم للمنهج عشان تسجّل اختباراتك.', 'small mb-0 mt-1'));
                const button = node('button', enrolled ? 'مغادرة المنهج' : 'انضم للمنهج', 'btn btn-primary'); button.type = 'button'; button.dataset.enrollmentCourse = course.id; button.dataset.courseName = course.name;
                row.append(copy, button); list.append(row);
            });
            message.textContent = membershipState.error || '';
            window.ElearningEnrollment.render();
        } catch (_) { if (serial === journeyMembershipGeneration) message.textContent = 'تعذّر تحميل الاشتراك. حاول تاني من تبويب دروسي.'; }
    }
    document.addEventListener('elearning:private-reset', () => {
        if (!get('home-class').hidden) activateView('journey');
        if (!data) return;
        ++generation;
        data = Object.assign({}, data, {
            authenticated: false, home_stage: null, stage_achievements: [], next_stage: null,
            stages: data.stages.map(stage => Object.assign({}, stage, { earned: false, complete: false, completed_count: 0 })),
            subjects: data.subjects.map(item => Object.assign({}, item, { completed_count: 0 })),
            lessons: data.lessons.map(lesson => Object.assign({}, lesson, { status: 'available' })),
            resume_lesson_id: data.lessons[0]?.id || null
        });
        skipOpenedLessons();
        render();
    });
    document.addEventListener('elearning:enrollments', async event => {
        membershipState = Object.assign({ ready: true }, event.detail);
        renderJourneyEnrollment();
        const request = ++coursesGeneration;
        const target = get('home-courses-list'), message = get('home-courses-status');
        target.replaceChildren();
        if (!event.detail.authenticated) {
            ++savedGeneration; savedPage = 0; savedBusy = false;
            get('home-saved-list').replaceChildren(); get('home-saved-table').hidden = true; get('home-saved-more').hidden = true;
            get('home-saved-status').textContent = 'سجّل دخولك عشان تشوف دروسك المحفوظة.';
            message.textContent = 'سجّل دخولك عشان تشوف مناهجك وتنضم لمنهج.'; return;
        }
        if (!event.detail.available) { message.textContent = 'الاشتراك في المناهج مش متاح دلوقتي. تقدر تستكشف كل الدروس.'; return; }
        try {
            const courses = await window.ElearningEnrollment.catalog();
            if (request !== coursesGeneration) return;
            const enrolled = courses.filter(course => window.ElearningEnrollment.isEnrolled(course.id));
            target.replaceChildren();
            enrolled.forEach(course => {
                const item = node('li', null, 'card p-3 d-flex gap-3');
                const link = node('a', course.name, 'h5 mb-0'); link.href = safeHref(course.href);
                const leave = node('button', 'مغادرة المنهج', 'btn btn-outline-secondary align-self-start'); leave.type = 'button'; leave.dataset.enrollmentCourse = course.id; leave.dataset.courseName = course.name;
                item.append(link, node('p', number(course.published_count) + ' درس · ' + (subjects[course.school_key] || course.school_name), 'small home-muted mb-0'), leave); target.append(item);
            });
            message.textContent = event.detail.error || (enrolled.length ? 'المناهج اللي انضمّيت ليها.' : 'لسه منضمتش لمنهج. استكشف المناهج واختار اللي تحب تتعلّمه.');
            window.ElearningEnrollment.render();
        } catch (_) { if (request !== coursesGeneration) return; message.textContent = 'تعذّر تحميل مناهجك. افتح كل المناهج وحاول تاني.'; }
    });
    let savedGeneration = 0, savedSearchTimer;
    async function loadSaved(more) {
        if (more && savedBusy) return;
        const request = ++savedGeneration;
        const filters = new URLSearchParams({ q: get('home-saved-query').value.trim(), school: get('home-saved-subject').value, level: get('home-saved-stage').value });
        const filtered = Array.from(filters.values()).some(Boolean);
        savedBusy = true; get('home-saved-more').disabled = true; get('home-saved-retry').hidden = true;
        if (!more) { get('home-saved-list').replaceChildren(); get('home-saved-table').hidden = true; get('home-saved-more').hidden = true; savedPage = 0; }
        get('home-saved-status').textContent = 'بنحمّل دروسك المحفوظة…';
        try {
            const page = more ? savedPage + 1 : 1;
            filters.set('page', page);
            const result = await api.getJson('/api/index.php/elearning/saved_lessons?' + filters);
            if (request !== savedGeneration) return;
            if (result.enabled === false) {
                get('home-saved-status').textContent = 'قريبًا هتقدر تحفظ دروسك المفضّلة وترجع لها من هنا. دلوقتي تقدر تكمّل رحلتك أو تستكشف المناهج.';
                get('home-saved-more').hidden = true; savedPage = page; return;
            }
            result.items.forEach(item => {
                const row = node('tr'); const href = safeHref(item.href);
                if (!href) return;
                const material = Object.hasOwn(subjects, item.school_key) ? item.school_key : Object.keys(subjects).find(key => subjects[key] === item.school_name);
                row.dataset.subject = material || '';
                const name = node('th', item.name, 'fw-normal'); name.scope = 'row';
                const stage = item.level_label || item.course_name || '—';
                const subjectLabel = subjects[material] || item.school_name || 'درس';
                name.append(node('small', [subjectLabel, stage].join(' · '), 'home-saved-mobile-context home-muted mt-1'));
                const materialCell = node('td', null, 'home-saved-context home-saved-subject');
                const symbol = material === 'coptic' ? node('span', 'Ϯ', 'home-coptic-letter me-2') : icon((icons[material] || 'fas fa-book-open') + ' me-2');
                symbol.setAttribute('aria-hidden', 'true'); materialCell.append(symbol, document.createTextNode(subjectLabel));
                const stageCell = node('td', stage, 'home-saved-context home-muted');
                const action = node('td', null, 'text-center');
                const link = node('a', null, 'home-saved-open d-inline-flex align-items-center justify-content-center'); link.href = href;
                link.setAttribute('aria-label', 'افتح الدرس: ' + item.name); link.append(icon('fas fa-link'));
                action.append(link); row.append(name, materialCell, stageCell, action); get('home-saved-list').append(row);
            });
            savedPage = page; get('home-saved-more').hidden = !result.has_more;
            const count = get('home-saved-list').children.length;
            get('home-saved-table').hidden = count === 0;
            get('home-saved-status').textContent = count ? (count === 1 ? 'درس واحد' : count === 2 ? 'درسان' : number(count) + (count <= 10 ? ' دروس' : ' درس')) : filtered ? 'مفيش دروس محفوظة بالاختيارات دي. جرّب اسم أو مادة تانية.' : 'لسه مفيش دروس محفوظة. اضغط إعجاب وحفظ في صفحة الدرس عشان تلاقيه هنا.';
        } catch (error) {
            if (request !== savedGeneration) return;
            if (error.status === 401) { get('home-saved-list').replaceChildren(); get('home-saved-table').hidden = true; get('home-saved-more').hidden = true; savedPage = 0; }
            get('home-saved-status').textContent = error.status === 401 ? 'سجّل دخولك عشان تشوف دروسك المحفوظة.' : 'تعذّر تحميل الدروس المحفوظة. حاول تاني.';
            get('home-saved-retry').hidden = error.status === 401;
        } finally { if (request === savedGeneration) { savedBusy = false; get('home-saved-more').disabled = false; } }
    }
    get('home-saved-filters').addEventListener('submit', event => { event.preventDefault(); clearTimeout(savedSearchTimer); loadSaved(false); });
    get('home-saved-query').addEventListener('input', () => { clearTimeout(savedSearchTimer); savedSearchTimer = setTimeout(() => loadSaved(false), 250); });
    ['home-saved-subject', 'home-saved-stage'].forEach(id => get(id).addEventListener('change', () => { clearTimeout(savedSearchTimer); loadSaved(false); }));
    get('home-saved-more').addEventListener('click', () => loadSaved(true));
    get('home-saved-retry').addEventListener('click', () => loadSaved(savedPage > 0));
    window.addEventListener('pageshow', event => { if (event.persisted && !get('home-saved').hidden && !get('home-library-saved').hidden) loadSaved(false); });
    window.addEventListener('focus', () => { if (!get('home-saved').hidden && !get('home-library-saved').hidden) loadSaved(false); });
    function activateView(key, options = {}) {
        if (!Object.hasOwn(viewIds, key)) return;
        if (key === 'class' && get('home-tab-class').hidden) return;
        tabs.forEach(tab => {
            const active = tab.dataset.view === key;
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            tab.classList.toggle('is-current', active);
        });
        Object.entries(viewIds).forEach(([name, id]) => {
            const panel = get(id);
            if (panel) panel.hidden = name !== key;
        });
        if (options.updateHash) {
            const url = new URL(window.location.href);
            url.hash = viewIds[key];
            window.history.replaceState(null, '', url);
        }
        if (key === 'saved' && get('home-library-saved').hidden === false && !savedPage) loadSaved(false);
        if (options.scroll) get(viewIds[key]).scrollIntoView({ block: 'start', behavior: 'instant' });
        document.dispatchEvent(new CustomEvent('elearning:view', { detail: { view: key } }));
    }
    document.addEventListener('elearning:staff-ready', () => {
        if (window.location.hash === '#home-class') activateView('class', { scroll: true });
    });
    document.addEventListener('elearning:staff-access', event => {
        if (event.detail === false && !get('home-class').hidden) activateView('journey');
    });
    function openSection(hash, scroll = false, focus = false) {
        if (hash === '#home-profile') {
            activateView('journey');
            const profile = get('home-profile'); profile.open = true;
            if (scroll) profile.scrollIntoView({ block: 'start', behavior: 'instant' });
            if (focus) get('home-profile-summary').focus({ preventScroll: true });
            return;
        }
        if (hash === '#my-quizzes' || hash === '#home-quizzes') {
            activateView('quizzes');
            if (scroll) get('home-quizzes').scrollIntoView({ block: 'start', behavior: 'instant' });
            if (focus) get('home-quizzes').focus({ preventScroll: true });
            return;
        }
        const key = Object.keys(viewIds).find(name => '#' + viewIds[name] === hash);
        if (key && get(viewIds[key])) {
            activateView(key, { scroll });
            if (focus) get(viewIds[key]).focus({ preventScroll: true });
        }
        else if (hash === '#learning-road') {
            activateView('journey');
            if (scroll) get('learning-road').scrollIntoView({ block: 'start', behavior: 'instant' });
        }
    }
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activateView(tab.dataset.view, { updateHash: true, scroll: true }));
        tab.addEventListener('keydown', event => {
            const visibleTabs = tabs.filter(item => !item.hidden);
            const visibleIndex = visibleTabs.indexOf(tab);
            let target;
            // Visual tab order is right-to-left: left moves forward through it.
            if (event.key === 'ArrowLeft') target = (visibleIndex + 1) % visibleTabs.length;
            else if (event.key === 'ArrowRight') target = (visibleIndex - 1 + visibleTabs.length) % visibleTabs.length;
            else if (event.key === 'Home') target = 0;
            else if (event.key === 'End') target = visibleTabs.length - 1;
            else return;
            event.preventDefault();
            activateView(visibleTabs[target].dataset.view, { updateHash: true });
            visibleTabs[target].focus({ preventScroll: true });
        });
    });
    document.addEventListener('click', event => {
        const link = event.target.closest('a[href^="#home-"]');
        if (link && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey && event.button === 0) {
            event.preventDefault();
            const hash = link.getAttribute('href');
            const url = new URL(window.location.href); url.hash = hash;
            window.history.replaceState(null, '', url);
            openSection(hash, true, true);
        }
    });
    window.addEventListener('hashchange', () => openSection(window.location.hash, true));
    document.addEventListener('elearning:view-request', event => {
        if (event.detail === 'profile') {
            const url = new URL(window.location.href); url.hash = 'home-profile';
            window.history.replaceState(null, '', url); openSection('#home-profile', true, true); return;
        }
        if (!Object.hasOwn(viewIds, event.detail)) return;
        activateView(event.detail, { updateHash: true, scroll: true });
        get(viewIds[event.detail]).focus({ preventScroll: true });
    });
    document.addEventListener('elearning:preferences-busy', event => {
        saving = Boolean(event.detail);
        if (saving) ++generation;
        journeyPane.setAttribute('aria-busy', String(saving));
        get('home-save-stage').disabled = saving || !data?.storage_available;
    });
    document.addEventListener('elearning:preferences-saved', event => { data = event.detail; render(); status('حفظنا اختيارك على حسابك.'); });
    activateView(query.get('q')?.trim() ? 'catalog' : 'journey');
    openSection(window.location.hash, Boolean(window.location.hash));
    document.addEventListener('elearning:dashboard', event => {
        if (!event.detail.authenticated) {
            ++savedGeneration; savedPage = 0; savedBusy = false;
            get('home-saved-list').replaceChildren(); get('home-saved-table').hidden = true; get('home-saved-more').hidden = true;
            get('home-saved-status').textContent = 'سجّل دخولك عشان تشوف دروسك المحفوظة.';
        }
        get('home-quizzes-empty').hidden = true;
        if (generation > 0 || data) return;
        const initial = event.detail.journey;
        if (initial && !selectedStage && subject === 'taqs') {
            data = initial; render(); journeyPane.setAttribute('aria-busy', 'false');
        } else load(selectedStage, subject);
    });
})();
