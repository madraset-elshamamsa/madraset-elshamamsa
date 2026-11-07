(function () {
    'use strict';
    const base = '/api/index.php/elearning/';
    let privateEpoch = 0, previewTeacherId = null, teacherDirectory = [];
    const previewRoutes = new Set(['staff_context', 'staff_enrollments', 'course_report', 'course_student', 'course_questions', 'class_report', 'class_student', 'class_questions']);
    function readOnlyPreview() { return previewTeacherId !== null || context?.preview?.read_only === true; }
    function teacherName(teacher) { return teacher?.name || ('حساب ' + (teacher?.user_id || '')); }
    function node(tag, text, classes) {
        const el = document.createElement(tag);
        if (text !== undefined && text !== null) el.textContent = text;
        if (classes) el.className = classes;
        return el;
    }
    async function request(route, query, payload, token) {
        const epoch = privateEpoch;
        // Snapshot scope before fetch. Never mutate shared query objects across teachers.
        if (payload !== undefined && readOnlyPreview()) throw Object.assign(new Error('Read-only teacher preview'), { status: 403 });
        if (previewTeacherId !== null && !previewRoutes.has(route)) throw Object.assign(new Error('Preview route unavailable'), { status: 403 });
        const scopedQuery = previewTeacherId === null ? query : { ...(query || {}), view_as_teacher: previewTeacherId };
        const url = base + route + (scopedQuery ? '?' + new URLSearchParams(scopedQuery).toString() : '');
        const options = { credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' } };
        if (payload !== undefined) {
            options.method = 'POST'; options.headers['Content-Type'] = 'application/json';
            options.headers['X-CSRF-Token'] = token; options.body = JSON.stringify(payload);
        }
        const response = await fetch(url, options);
        if (epoch !== privateEpoch) throw Object.assign(new Error('Stale staff session'), { stale: true });
        if (!response.ok) {
            const error = new Error('Staff request failed'); error.status = response.status;
            if (epoch === privateEpoch && [401, 403].includes(error.status)) {
                resetPrivate(); message(errorText(error)); get('retry').hidden = false;
            }
            throw error;
        }
        const data = await response.json();
        if (epoch !== privateEpoch) throw Object.assign(new Error('Stale staff session'), { stale: true });
        return data;
    }
    const app = document.getElementById('el-staff-app');
    if (!app) return;
    const get = id => document.getElementById('staff-' + id);
    const homeTab = document.getElementById('home-tab-class');
    let viewActive = !homeTab, activated = false;
    let standaloneValidationPending = false, standaloneValidationTimer = null, standaloneValidationInFlight = false;
    let context = null, generation = 0, scopeGeneration = 0, contextGeneration = 0;
    let reportOffset = null, rosterOffset = null, mutationBusy = false, loadingContext = false, lessonsBusy = false, pendingSelection = null;
    let courseGeneration = 0, courseStudentGeneration = 0, courseOffset = null, courseBusy = false;
    const initial = new URLSearchParams(window.location.search);
    let modeChosen = false, admission = null, admissionUncertain = false;
    const admitted = new Set(), admissionNeedsReview = new Set();
    function syncModeButtons() {
        const mode = get('mode').value, coordinator = coordinatorPresentation();
        get('admin-nav').hidden = !coordinator;
        get('tools').hidden = !coordinator || mode === 'teachers';
        get('coordinator').hidden = !coordinator || mode !== 'teachers';
        get('enrolled-panel').hidden = coordinator && mode !== 'class';
        get('course-mode').hidden = mode !== 'course'; get('class-mode').hidden = mode !== 'class';
        for (const [id, value] of [['class-tab', 'class'], ['course-tab', 'course'], ['teachers-tab', 'teachers']]) {
            const active = value === mode;
            get(id).setAttribute('aria-pressed', String(active));
            get(id).classList.toggle('btn-primary', active);
            get(id).classList.toggle('btn-outline-primary', !active);
            get(id).disabled = mutationBusy || loadingContext;
        }
    }
    function filterReport(prefix) {
        const term = LocalSearch.normalize(get(prefix + '-search').value);
        const rows = Array.from(get(prefix + '-rows').children);
        let visible = 0;
        rows.forEach(row => { row.hidden = !row.dataset.name.includes(term); if (!row.hidden) visible++; });
        Array.from(get(prefix + '-cards').children).forEach(card => { card.hidden = !card.dataset.name.includes(term); });
        const more = prefix === 'report' ? reportOffset : courseOffset;
        get(prefix + '-loaded').textContent = 'ظاهر: ' + visible;
    }
    function tagReportItem(element, name) { element.dataset.name = LocalSearch.normalize(name); }
    function resetAdmission() {
        if (get('admit').open) get('admit').close();
        admission = null;
    }
    function eligibleClasses(courseId) {
        return context?.classes.filter(c => c.courses.some(course => Number(course.id) === Number(courseId))) || [];
    }
    function updateAdmissionControls() {
        const busy = mutationBusy || loadingContext;
        const valid = admission && admission.context === contextGeneration && admission.serial === courseGeneration;
        get('admit-year').disabled = busy || admissionUncertain;
        get('admit-class').disabled = busy || admissionUncertain;
        get('admit-confirm').disabled = busy || admissionUncertain || !valid || !get('admit-class').value;
        get('admit-close').disabled = busy;
        app.querySelectorAll('[data-admit-account]').forEach(button => { button.disabled = busy; });
    }
    function admissionClasses() {
        if (!admission) return;
        const items = eligibleClasses(admission.courseId).filter(c => String(c.academic_year_id) === get('admit-year').value);
        choices(get('admit-class'), items, 'اختر الفصل للتأكيد');
        updateAdmissionControls();
    }
    function openAdmission(row, query, serial, opener) {
        if (readOnlyPreview() || mutationBusy || loadingContext || serial !== courseGeneration) return;
        const items = eligibleClasses(query.course_id);
        if (!courseAvailable() || !context.course_reporting.courses.some(c => Number(c.id) === Number(query.course_id)) || !items.length) return;
        admission = { row, courseId: query.course_id, serial, context: contextGeneration, opener };
        admissionUncertain = false;
        get('admit-close').textContent = 'إلغاء';
        get('admit-name').textContent = row.name + ' · حساب ' + row.account_id;
        const course = context.course_reporting.courses.find(c => Number(c.id) === Number(query.course_id));
        get('admit-course').textContent = 'المنهج: ' + course.name;
        const years = new Map(items.map(c => [String(c.academic_year_id), { id: c.academic_year_id, label: c.label }]));
        choices(get('admit-year'), Array.from(years.values()), 'اختر السنة الدراسية');
        choices(get('admit-class'), [], 'اختر السنة أولاً');
        get('admit-status').textContent = 'اختر السنة والفصل صراحةً قبل تأكيد الإضافة.';
        updateAdmissionControls(); get('admit').showModal(); get('admit-year').focus();
    }
    function admissionAction(row, query, serial) {
        if (readOnlyPreview() || !eligibleClasses(query.course_id).length) return null;
        const button = action('أضف لفصلي', () => openAdmission(row, query, serial, button), 'btn btn-primary btn-sm');
        button.dataset.admitAccount = row.account_id;
        button.setAttribute('aria-label', 'أضف لفصلي: ' + row.name);
        return button;
    }
    function errorText(error) {
        if (error.area === 'staff_authorization_lookup' && error.status === 404) return 'لم نجد حساباً بهذا الرقم. راجع رقم حساب المدرّس قبل الحفظ.';
        if (error.status === 409 && error.area === 'class_years') {
            return ({
                year: 'اسم السنة مستخدم بالفعل. اخترها من القائمة أو استخدم اسماً آخر.',
                class: 'يوجد فصل بهذا الاسم في السنة المختارة. اختره من القائمة أو استخدم اسماً آخر.',
                course: 'المنهج مضاف بالفعل أو بيانات الفصل تغيّرت. أعد تحميل القائمة وراجع المناهج المضافة.'
            })[error.action];
        }
        return ({
            400: 'راجع البيانات المطلوبة وحاول تاني.', 401: 'سجّل دخولك من جديد عشان تتابع الفصل.',
            403: 'الحساب لا يملك الصلاحية المطلوبة، أو انتهت جلسة الحفظ. أعد التحميل.',
            404: 'البيانات غير متاحة في الفصل والسنة المختارين. أعد تحميل القائمة.',
            409: 'البيانات تغيّرت أو الحساب مرتبط بمخدوم آخر في نفس الفصل. أعد تحميل القائمة وراجع الربط.'
        })[error.status]
            || 'تعذّر تحميل أو حفظ البيانات. حاول تاني؛ لا تكرر الإضافة قبل مراجعة القائمة.';
    }
    function message(text) { get('status').textContent = text; get('status').hidden = !text; }
    function fail(error) {
        if (error.stale) return;
        message(errorText(error)); get('retry').hidden = false;
        if (error.status === 401 || error.status === 403) {
            resetPrivate();
        }
    }
    function resetPrivate(options) {
        const preserveDirectory = options?.preserveTeacherDirectory === true;
        previewTeacherId = null;
        if (!preserveDirectory) teacherDirectory = [];
        get('preview-picker').hidden = true; get('preview-banner').hidden = true;
        get('preview-name').textContent = '';
        choices(get('preview-teacher'), [], '');
        get('teacher-directory').replaceChildren(); get('teacher-count').textContent = ''; get('teacher-search').value = '';
        privateEpoch++; contextGeneration++; scopeGeneration++; generation++;
        clearTimeout(enrollmentTimer); clearViews(); clearCourseViews(); clearEnrollment(); resetAdmission();
        context = null; pendingSelection = null; admitted.clear(); admissionNeedsReview.clear();
        loadingContext = false; activated = false;
        get('content').hidden = true;
        get('course-choices').replaceChildren();
        for (const id of ['role', 'grants', 'course-grants', 'course-list', 'course-context', 'class-context', 'assignment-context', 'enrolled-status', 'course-report-summary', 'course-report-period', 'report-summary', 'boundaries', 'admit-name', 'admit-course', 'admit-status']) {
            if (get(id)) get(id).textContent = '';
        }
        app.querySelectorAll('form').forEach(form => form.reset());
        for (const id of ['report-search', 'course-report-search', 'enrolled-search']) get(id).value = '';
        for (const id of ['year', 'class', 'course', 'quiz', 'report-course', 'report-year', 'report-quiz', 'enrolled-course', 'enrolled-class', 'enrolled-quiz', 'assignment-id', 'course-grant-teacher', 'course-grant-course', 'admit-year', 'admit-class', 'assignment-class']) choices(get(id), [], '');
        get('enrolled-search').value = ''; get('mode').value = 'class'; modeChosen = false;
        if (homeTab && !preserveDirectory) {
            homeTab.hidden = true;
            document.dispatchEvent(new CustomEvent('elearning:staff-access', { detail: false }));
        }
        message('سجّل دخولك بحساب له صلاحية متابعة الفصل.');
    }
    function choices(select, items, label, selected) {
        select.replaceChildren(node('option', label)); select.firstChild.value = '';
        items.forEach(function (item) {
            const option = node('option', item.name || item.label); option.value = item.id; select.append(option);
        });
        if (items.some(item => String(item.id) === String(selected))) select.value = selected;
    }
    function currentClass() { return context && context.classes.find(item => Number(item.id) === Number(get('class').value)); }
    function scope(requireQuiz) {
        const selected = currentClass(); const quiz = Number(get('quiz').value);
        if (!selected || (requireQuiz && !quiz)) { message('اختر السنة والفصل' + (requireQuiz ? ' والاختبار.' : '.')); return null; }
        const query = { class_year_id: Number(selected.id) }; if (requireQuiz) query.quiz_id = quiz;
        return query;
    }
    function clearViews() {
        app.querySelectorAll('audio').forEach(clip => clip.pause());
        for (const id of ['report-rows', 'report-cards', 'roster-rows', 'student', 'questions-body']) get(id).replaceChildren();
        get('report').hidden = true; get('roster').hidden = true; get('questions').open = false;
        get('report-more').hidden = true; get('roster-more').hidden = true;
        reportOffset = null; rosterOffset = null; get('report-loaded').textContent = '';
    }
    function selectedYear() { return get('year').value; }
    function rememberSelection() {
        const url = new URL(window.location.href);
        for (const [key, value] of [['year', selectedYear()], ['class', get('class').value]]) {
            if (value) url.searchParams.set(key, value); else url.searchParams.delete(key);
        }
        window.history.replaceState(null, '', url);
    }
    function updateControls() {
        const selected = currentClass(), busy = mutationBusy || loadingContext;
        get('year').disabled = busy;
        get('class-step').disabled = !selectedYear() || busy;
        get('course-step').disabled = !selected || busy;
        get('quiz').disabled = !selected || lessonsBusy || busy;
        get('roster-button').disabled = !selected || busy;
        get('report-button').disabled = !selected || !get('quiz').value || lessonsBusy || busy;
        get('actions').hidden = !selected;
        const available = selected && context ? context.courses?.filter(c => !selected.courses.some(added => Number(added.id) === Number(c.id))) : [];
        get('course').disabled = !available?.length || busy;
        get('add-course').querySelector('button[type="submit"]').disabled = !selected || !available?.length || busy;
        get('assignment-form').querySelector('button[type="submit"]').disabled = !get('assignment-class').value || busy;
        get('assignment-context').textContent = 'اختَر الفصل والمدرّس صراحةً. صلاحية المنهج لا تُسند أي فصل تلقائياً.';
        updateCourseControls(); syncModeButtons(); updateAdmissionControls();
        get('preview-start').disabled = !get('preview-teacher').value || busy || enrollmentBusy; get('preview-exit').disabled = busy || enrollmentBusy;
    }
    function coordinatorPresentation() { return context?.role === 'coordinator' && !readOnlyPreview(); }
    function renderPresentation() {
        const coordinator = coordinatorPresentation();
        syncModeButtons(); renderPreviewPicker();
        get('role').textContent = context.role === 'coordinator'
            ? 'حسابك: منسّق · يمكنك متابعة كل المناهج وإدارة الصلاحيات.'
            : 'حسابك: مدرّس · تعرض المناهج والفصول المسموح بها لحسابك.';
        for (const id of ['new-year', 'new-class', 'course-setup']) get(id).hidden = !coordinator;
        get('scope-title').textContent = 'إعداد الفصول: السنة والمنهج والمدرّسون';
        if (coordinator && !context.classes.length) get('class-setup').open = true;
        get('setup-hint').textContent = coordinator ? 'اختر أو أضف السنة، ثم الفصل، ثم المنهج. كل اختيار جديد يُحدد تلقائياً.' : 'اختر السنة والفصل لعرض المخدومين وتقارير الاختبارات.';
    }
    function normalizedName(value) { return LocalSearch.normalize(value); }
    function filterPreviewTeachers() {
        const selected = get('preview-teacher').value || String(previewTeacherId || '');
        const teachers = teacherDirectory.filter(t => Number(t.active));
        choices(get('preview-teacher'), teachers.map(t => ({ id: t.user_id, name: teacherName(t) })), teachers.length ? 'اختر المدرّس' : 'لا يوجد مدرّسون مفعّلون', selected);
        get('preview-start').disabled = !get('preview-teacher').value || loadingContext || mutationBusy || enrollmentBusy;
    }
    function renderPreviewPicker() {
        const allowed = coordinatorPresentation() || readOnlyPreview();
        get('preview-picker').hidden = !allowed;
        get('preview-banner').hidden = !readOnlyPreview();
        get('preview-name').textContent = readOnlyPreview() ? 'تعرض الآن فصلي كما يراه: ' + (context?.preview?.teacher_name || teacherName(teacherDirectory.find(t => Number(t.user_id) === previewTeacherId))) : '';
        filterPreviewTeachers();
    }
    async function changePreview(teacherId) {
        if (mutationBusy || enrollmentBusy || loadingContext) return;
        if (teacherId !== null && !teacherDirectory.some(t => Number(t.user_id) === teacherId && Number(t.active))) return;
        resetPrivate({ preserveTeacherDirectory: true });
        previewTeacherId = teacherId; activated = true;
        renderPreviewPicker();
        const ready = await loadContext({ yearId: '', classId: '' });
        if (ready) { get('preview-exit').disabled = false; get('enrolled-heading').tabIndex = -1; get('enrolled-heading').focus(); }
    }
    async function changeTeacherGrant(teacher, payload, target) {
        if (!coordinatorPresentation()) return;
        if (!window.confirm((payload.active ? 'منح / تفعيل' : 'إلغاء') + ' · ' + teacherName(teacher) + ' · ' + target + '؟')) return;
        await mutate('staff_authorization', { ...payload, account_id: Number(teacher.user_id) });
        await loadContext();
    }
    function renderTeacherDirectory() {
        const container = get('teacher-directory'); container.replaceChildren();
        if (!coordinatorPresentation()) return;
        const term = normalizedName(get('teacher-search').value.trim());
        const teachers = context.teachers.filter(t => normalizedName(teacherName(t)).includes(term));
        get('teacher-count').textContent = 'المدرّسون: ' + teachers.length;
        teachers.forEach(teacher => {
            const column = node('div', null, 'col-12 col-xl-6'), card = node('article', null, 'border rounded p-3 h-100');
            card.append(node('h3', teacherName(teacher), 'h5 fw-bold'), node('p', Number(teacher.active) ? 'صلاحية المدرّس: مفعّلة' : 'صلاحية المدرّس: ملغاة', 'small'));
            card.append(action(Number(teacher.active) ? 'إلغاء صلاحية المدرّس' : 'تفعيل المدرّس', () => changeTeacherGrant(teacher, { action: 'teacher', active: !Number(teacher.active) }, 'صلاحية المدرّس')));
            const classes = (context.assignments || []).filter(g => Number(g.user_id) === Number(teacher.user_id));
            const courses = (context.course_reporting?.assignments || []).filter(g => Number(g.user_id) === Number(teacher.user_id));
            card.append(node('h4', 'الفصول المسندة', 'h6 fw-bold mt-4'));
            if (!classes.length) card.append(node('p', 'لا توجد صلاحيات فصول؛ لا يرى المدرّس أي فصل.', 'small'));
            classes.forEach(grant => {
                const cls = context.classes.find(c => Number(c.id) === Number(grant.class_year_id));
                const label = cls ? cls.name + ' · ' + cls.label : 'فصل ' + grant.class_year_id;
                const item = node('div', null, 'border-bottom pb-2 mb-2');
                item.append(node('p', label + ' · ' + (Number(grant.active) ? 'مسموح' : 'ملغى'), 'mb-2 small'));
                item.append(action(Number(grant.active) ? 'إلغاء صلاحية الفصل' : 'منح صلاحية الفصل', () => changeTeacherGrant(teacher, { action: 'assignment', class_year_id: Number(grant.class_year_id), active: !Number(grant.active) }, label)));
                card.append(item);
            });
            card.append(node('h4', 'صلاحيات المناهج', 'h6 fw-bold mt-4'));
            if (!courses.length) card.append(node('p', 'لا توجد صلاحيات مناهج.', 'small'));
            courses.forEach(grant => {
                const course = context.course_reporting.courses.find(c => Number(c.id) === Number(grant.course_id));
                const label = course?.name || 'منهج ' + grant.course_id, item = node('div', null, 'border-bottom pb-2 mb-2');
                item.append(node('p', label + ' · ' + (Number(grant.active) ? 'مسموح' : 'ملغى'), 'mb-2 small'));
                item.append(action(Number(grant.active) ? 'إلغاء صلاحية المنهج' : 'منح صلاحية المنهج', () => changeTeacherGrant(teacher, { action: 'course', course_id: Number(grant.course_id), active: !Number(grant.active) }, label)));
                card.append(item);
            });
            column.append(card); container.append(column);
        });
    }
    function renderCourses() {
        const selected = currentClass();
        const list = get('course-list'); list.replaceChildren();
        get('course-context').textContent = selected ? 'الفصل: ' + selected.name + ' · ' + selected.label : 'اختر الفصل أولاً.';
        if (selected) selected.courses.forEach(c => list.append(node('li', c.name, 'list-group-item px-0')));
        const available = context.role === 'coordinator' && selected
            ? context.courses.filter(c => !selected.courses.some(added => Number(added.id) === Number(c.id))) : [];
        choices(get('course'), available, available.length ? 'اختر المنهج' : selected?.courses.length ? 'كل المناهج المتاحة مضافة' : 'لا توجد مناهج متاحة');
    }
    async function loadContext(preferred) {
        const desired = preferred || pendingSelection || {
            yearId: selectedYear() || (context ? '' : initial.get('year')), classId: get('class').value || (context ? '' : initial.get('class'))
        };
        pendingSelection = desired;
        const serial = ++contextGeneration; scopeGeneration++; generation++;
        loadingContext = true; clearViews(); clearCourseViews(); updateControls();
        get('content').hidden = true; get('retry').hidden = true;
        message('بنحمّل الفصول المتاحة لك...');
        try {
            const data = await request('staff_context'); if (serial !== contextGeneration) return false;
            if (previewTeacherId !== null && (!data.preview?.read_only || Number(data.preview.teacher_id) !== previewTeacherId || data.preview.actor_role !== 'coordinator')) {
                throw Object.assign(new Error('Invalid preview scope'), { status: 403 });
            }
            context = data; loadingContext = false; admissionNeedsReview.clear();
            if (coordinatorPresentation()) teacherDirectory = (data.teachers || []).map(t => ({ user_id: t.user_id, name: t.name, active: t.active }));
            for (const id of ['add-year-status', 'add-class-status', 'add-course-status']) {
                if (get(id).textContent.startsWith('تم الحفظ، لكن')) get(id).textContent = 'تم تحديث القائمة بنجاح.';
            }
            const coordinator = data.role === 'coordinator';
            const years = new Map(); data.classes.forEach(c => years.set(Number(c.academic_year_id), { id: c.academic_year_id, label: c.label }));
            const options = coordinator ? data.years : Array.from(years.values());
            const yearId = options.some(y => String(y.id) === String(desired.yearId)) ? desired.yearId : options.length === 1 ? options[0].id : '';
            choices(get('year'), options, 'اختر السنة', yearId);
            if (!modeChosen) get('mode').value = 'class';
            syncModeButtons(); get('content').hidden = standaloneValidationPending; renderPresentation(); renderCourseContext();
            get('new-year').open = coordinator && !options.length;
            if (coordinator) {
                choices(get('assignment-class'), data.classes.map(c => ({ id: c.id, name: c.label + ' · ' + c.name })), 'اختر الفصل', desired.classId);
                choices(get('assignment-id'), data.teachers.map(t => ({ id: t.user_id, name: teacherName(t) + (Number(t.active) ? '' : ' · ملغى') })), 'اختر المدرّس');
                const grants = get('grants'); grants.replaceChildren(node('h3', 'صلاحيات الفصول الحالية', 'h6'));
                data.assignments.forEach(t => {
                    const c = data.classes.find(c => Number(c.id) === Number(t.class_year_id));
                    grants.append(node('p', teacherName(data.teachers.find(teacher => Number(teacher.user_id) === Number(t.user_id))) + ' · ' + (c ? c.name + ' / ' + c.label : t.class_year_id) + ' · ' + (Number(t.active) ? 'مسموح' : 'ملغى'), 'mb-2'));
                });
                if (!data.assignments.length) grants.append(node('p', 'لم تُمنح صلاحيات لفصول بعد.'));
            }
            await updateClasses(desired.classId);
            if (serial !== contextGeneration) return false;
            pendingSelection = null; renderEnrollmentContext(); renderTeacherDirectory();
            message('');
            return true;
        } catch (error) {
            if (serial === contextGeneration) { loadingContext = false; updateControls(); fail(error); }
            return false;
        }
    }
    async function updateClasses(selected) {
        const classes = context.classes.filter(c => Number(c.academic_year_id) === Number(selectedYear()));
        const classId = classes.some(c => String(c.id) === String(selected)) ? selected : classes.length === 1 ? classes[0].id : '';
        choices(get('class'), classes, selectedYear() ? 'اختر الفصل' : 'اختر السنة أولاً', classId);
        const year = get('year').selectedOptions[0];
        get('class-context').textContent = selectedYear() ? 'السنة: ' + year.textContent : 'اختر السنة أولاً.';
        get('new-class').open = coordinatorPresentation() && !!selectedYear() && !classes.length;
        await changeClass();
    }
    async function changeClass() {
        const serial = ++scopeGeneration; generation++; clearViews();
        choices(get('quiz'), [], 'اختر الاختبار'); get('boundaries').textContent = '';
        get('quiz-status').textContent = ''; get('add-course-status').textContent = '';
        renderCourses(); rememberSelection();
        const selected = currentClass(); lessonsBusy = !!selected; updateControls();
        if (!selected || !coordinatorPresentation()) { lessonsBusy = false; updateControls(); return; }
        get('boundaries').textContent = selected.label;
        get('quiz-status').textContent = 'بنحمّل اختبارات الفصل...';
        try {
            const result = await request('class_report', { class_year_id: selected.id }); if (serial !== scopeGeneration) return;
            choices(get('quiz'), result.items.map(q => ({ id: q.quiz_id, name: q.name + ' · ' + q.title })), 'اختر الاختبار');
            get('quiz-status').textContent = result.items.length ? 'اختر اختباراً لعرض التقرير، أو افتح قائمة المخدومين.'
                : selected.courses.length ? 'المنهج مضاف. لا توجد اختبارات في قائمة الفصل بعد؛ يمكنك إضافة المخدومين الآن.' : 'أضف منهجاً من الخطوة الثالثة لتظهر اختبارات الفصل.';
        } catch (error) {
            if (serial === scopeGeneration) { get('quiz-status').textContent = errorText(error); fail(error); }
        } finally { if (serial === scopeGeneration) { lessonsBusy = false; updateControls(); } }
    }
    function action(text, handler, classes) {
        const button = node('button', text, classes || 'btn btn-outline-primary btn-lg'); button.type = 'button';
        button.addEventListener('click', async function () {
            if (button.disabled) return;
            button.disabled = true;
            try { await handler(); } catch (error) { fail(error); } finally { button.disabled = false; }
        }); return button;
    }
    function date(value) {
        return value ? new Intl.DateTimeFormat('ar-EG', { dateStyle: 'medium', timeStyle: 'short', timeZone: 'Africa/Cairo' }).format(new Date(value)) : '—';
    }
    async function loadReport(append) {
        const query = scope(true); if (!query) return;
        const serial = append ? generation : ++generation;
        if (!append) clearViews();
        message('بنحمّل تقرير الفصل...');
        const result = await request('class_report', Object.assign({}, query, { offset: append ? reportOffset : 0 }));
        if (serial !== generation) return;
        if (!append) { get('report-rows').replaceChildren(); get('report-cards').replaceChildren(); get('student').replaceChildren(); get('questions-body').replaceChildren(); get('questions').open = false; }
        const totals = result.totals;
        get('report-summary').textContent = result.scope.class_name + ' · ' + result.scope.year_label + ' · ' + result.scope.lesson_name
            + ' · سلّم: ' + totals.submitted + ' · لم يسلّم: ' + totals.not_submitted + ' · غير مرتبط: ' + totals.unlinked;
        result.items.forEach(function (row) {
            const tr = node('tr'); tagReportItem(tr, row.name);
            const labels = { submitted: 'سلّم', not_submitted: 'لم يسلّم', unlinked: 'الحساب غير مرتبط' };
            [row.name, labels[row.status], row.first_score === null ? '—' : row.first_score + '٪', row.best_score === null ? '—' : row.best_score + '٪',
            row.year_attempts, date(row.last_submission), row.lifetime_attempts_used === null ? '—' : row.lifetime_attempts_used + ' / ' + row.attempts_remaining]
                .forEach((value, index) => { const cell = node('td', value); if (index === 6) cell.dir = 'ltr'; tr.append(cell); });
            const cell = node('td');
            if (row.status === 'submitted') cell.append(action('محاولات ' + row.name, () => loadStudent(query, row, serial)));
            else cell.append(node('span', '—'));
            tr.append(cell); get('report-rows').append(tr);
            // MDB breakpoint utilities keep the student's name visible on phones.
            const card = node('article', null, 'card border p-3 mb-3'); tagReportItem(card, row.name);
            card.append(node('h3', row.name, 'h6 fw-bold'), node('p', labels[row.status], 'mb-2'));
            const values = [
                ['أول نتيجة في السنة', row.first_score === null ? '—' : row.first_score + '٪'],
                ['أفضل نتيجة في السنة', row.best_score === null ? '—' : row.best_score + '٪'],
                ['محاولات السنة', row.year_attempts], ['آخر تسليم', date(row.last_submission)],
                ['المستخدمة طوال الوقت', row.lifetime_attempts_used === null ? '—' : row.lifetime_attempts_used],
                ['المتبقية طوال الوقت', row.attempts_remaining === null ? '—' : row.attempts_remaining]
            ];
            const list = node('dl', null, 'row mb-2');
            values.forEach(([label, value]) => { list.append(node('dt', label, 'col-6 fw-normal'), node('dd', value, 'col-6')); });
            card.append(list);
            if (row.status === 'submitted') card.append(action('محاولات ' + row.name, () => loadStudent(query, row, serial)));
            get('report-cards').append(card);
        });
        reportOffset = result.next_offset; get('report-more').hidden = reportOffset === null; filterReport('report');
        get('report').hidden = false; get('roster').hidden = true;
        if (!append) get('report-title').focus();
        message(totals.roster_total ? 'التقرير جاهز.' : 'قائمة الفصل فارغة. أضف المخدومين من إدارة القائمة.');
    }
    function trusted(url) {
        try {
            const u = new URL(url); return u.protocol === 'https:' && !u.username && !u.password && !u.port
                && ['assets.madraset-elshamamsa.com', 'madraset-elshamamsa.com', 'www.madraset-elshamamsa.com'].includes(u.hostname);
        } catch (_) { return false; }
    }
    function media(value, target) {
        if (!value) return;
        if (value.image && trusted(value.image.url)) {
            const image = node('img', null, 'img-fluid rounded my-2'); image.src = value.image.url; image.alt = value.image.alt; image.loading = 'lazy';
            image.addEventListener('error', () => image.replaceWith(node('p', 'الصورة غير متاحة: ' + value.image.alt)), { once: true }); target.append(image);
        }
        if (value.audio && trusted(value.audio.url)) {
            const audio = node('audio', null, 'w-100 my-2'); audio.src = value.audio.url; audio.controls = true; audio.preload = 'none'; audio.setAttribute('aria-label', value.audio.label);
            audio.addEventListener('play', () => app.querySelectorAll('audio').forEach(other => { if (other !== audio) other.pause(); }));
            audio.addEventListener('error', () => audio.replaceWith(node('p', 'الصوت غير متاح: ' + value.audio.label)), { once: true });
            target.append(node('p', value.audio.label), audio);
        }
    }
    function evidence(attempt, target) {
        if (!attempt.feedback_available) { target.append(node('p', 'الشرح المحفوظ غير متاح لهذه المحاولة. النتيجة المسجلة محفوظة.')); return; }
        if (attempt.type === 'crossword') {
            attempt.feedback.forEach(f => {
                const item = node('div', null, 'border rounded p-3 mb-2');
                item.append(node('h4', f.clue, 'h6'), node('p', f.correct ? 'إجابة صحيحة' : 'إجابة تحتاج مراجعة'));
                for (const [label, value] of [['إجابة المخدوم: ', f.submitted], ['الإجابة الصحيحة: ', f.expected]]) {
                    const p = node('p', label), cop = node('bdi', value); cop.lang = 'cop'; cop.dir = 'ltr'; p.append(cop); item.append(p);
                }
                if (!f.scored) item.append(node('p', 'الكلمة المعطاة بالكامل لا تدخل في الدرجة.'));
                target.append(item);
            });
            return;
        }
        const list = node('ol');
        attempt.questions.forEach(q => {
            const li = node('li', null, 'mb-4'); li.append(node('h4', q.prompt, 'h6')); media(q.media, li);
            li.append(node('p', q.correct ? 'إجابة صحيحة' : 'إجابة تحتاج مراجعة', 'fw-bold'));
            q.answers.forEach(a => {
                if (a.id === q.selected_answer_id || a.id === q.correct_answer_id) {
                    const labels = []; if (a.id === q.selected_answer_id) labels.push('إجابة المخدوم'); if (a.id === q.correct_answer_id) labels.push('الإجابة الصحيحة');
                    li.append(node('p', labels.join(' / ') + ': ' + (a.answer_text || 'صورة أو صوت'))); media(a.media, li);
                }
            });
            li.append(node('p', q.explanation)); list.append(li);
        }); target.append(list);
    }
    async function loadStudent(query, row, serial) {
        const result = await request('class_student', Object.assign({}, query, { roster_id: row.roster_id })); if (serial !== generation) return;
        const target = get('student'); target.querySelectorAll('audio').forEach(a => a.pause()); target.replaceChildren();
        const heading = node('h3', 'محاولات ' + result.student.name, 'h5'); heading.tabIndex = -1; target.append(heading); heading.focus();
        if (!result.items.length) target.append(node('p', 'لا توجد محاولات في السنة المختارة حالياً. أعد تحميل التقرير.'));
        result.items.forEach(attempt => {
            const details = node('details', null, 'border rounded p-3 mb-3');
            details.append(node('summary', attempt.score_percentage + '٪ · ' + date(attempt.created_at), 'fw-bold py-3'));
            const body = node('div', null, 'mt-3'); details.append(body); let loaded = false;
            const load = action('عرض الإجابات المحفوظة', async function () {
                const data = await request('class_student', Object.assign({}, query, { roster_id: row.roster_id, attempt_id: attempt.attempt_id }));
                if (serial !== generation) return;
                body.replaceChildren(); evidence(data.attempt, body); loaded = true; load.hidden = true;
            });
            details.append(load); details.addEventListener('toggle', function () {
                if (details.open && !loaded && !load.disabled) load.click();
                if (!details.open) body.querySelectorAll('audio').forEach(a => a.pause());
            }); target.append(details);
        }); message('محاولات المخدوم خلال السنة المختارة.');
    }
    async function loadQuestions() {
        const query = scope(true); if (!query) return; const serial = generation;
        const result = await request('class_questions', query); if (serial !== generation) return;
        renderQuestionSummary(result, get('questions-body'));
        message('ملخص أول محاولة خلال السنة جاهز.');
    }
    function renderQuestionSummary(result, body) {
        body.querySelectorAll('audio').forEach(a => a.pause());
        body.replaceChildren(node('p', result.submitted_students ? 'مخدومين سلّموا: ' + result.submitted_students : 'لا توجد إجابات بعد.'));
        if (result.evidence_unavailable) body.append(node('p', 'إجابات محفوظة غير متاحة: ' + result.evidence_unavailable));
        result.groups.forEach((group, i) => {
            body.append(node('h3', 'نسخة ' + (group.quiz_version || 'قديمة') + ' · مجموعة ' + (i + 1) + ' · ' + group.students + ' مخدوم', 'h6 mt-4'));
            if (group.type === 'crossword') {
                group.words.forEach(w => {
                    const answer = node('bdi', w.expected); answer.lang = 'cop'; answer.dir = 'ltr';
                    body.append(node('h4', w.clue, 'h6 mt-3'), answer, node('p', w.denominator ? 'إجابات صحيحة: ' + w.correct + ' من ' + w.denominator : 'الكلمة معطاة بالكامل؛ خارج التقييم.'));
                });
                return;
            }
            group.questions.forEach(q => {
                body.append(node('h4', q.prompt, 'h6 mt-3')); media(q.media, body);
                body.append(node('p', 'إجابات صحيحة: ' + q.correct + ' من ' + q.denominator));
                const list = node('ul'); q.answers.forEach(a => { const li = node('li', (a.answer_text || 'صورة أو صوت') + ' · اختارها ' + a.selected_count); media(a.media, li); list.append(li); }); body.append(list);
            });
        });
    }
    // Course reports use account submissions, independently of the annual class roster.
    function clearCourseViews() {
        courseGeneration++; courseStudentGeneration++; courseOffset = null; courseBusy = false; resetAdmission();
        get('course-report-loaded').textContent = '';
        for (const id of ['course-report-rows', 'course-report-cards', 'course-student', 'course-questions-body']) {
            get(id).querySelectorAll('audio').forEach(a => a.pause()); get(id).replaceChildren();
        }
        get('course-report-summary').textContent = ''; get('course-report-period').textContent = '';
        get('course-report').hidden = true; get('course-report-more').hidden = true; get('course-questions').open = false;
    }
    function courseAvailable() { return context?.course_reporting?.available === true; }
    function updateCourseControls() {
        const busy = mutationBusy || loadingContext;
        get('course-report-controls').disabled = !courseAvailable() || busy;
        get('report-quiz').disabled = !get('report-course').value || courseBusy || busy;
        get('course-report-load').disabled = !get('report-quiz').value || courseBusy || busy || !courseAvailable();
        get('course-report-more').disabled = courseBusy || busy;
        get('course-grant-form').querySelectorAll('input,select,button').forEach(el => {
            el.disabled = !courseAvailable() || busy || !coordinatorPresentation();
        });
    }
    function courseMessage(text) { get('course-report-status').textContent = text; }
    function courseFailure(error) {
        clearCourseViews(); updateCourseControls();
        courseMessage(({ 403: 'لم تعد صلاحية تقارير هذا المنهج متاحة. أعد تحميل الصلاحيات.',
            404: 'الاختبار أو الحساب غير متاح ضمن المنهج والفترة المختارين.',
            503: 'تقارير المناهج غير متاحة حالياً. يمكنك متابعة الفصل وقائمة المخدومين.' })[error.status] || errorText(error));
        get('retry').hidden = false;
        if (error.status === 401 || error.status === 403) fail(error);
    }
    async function courseRequest(route, query, serial) {
        try { const data = await request(route, query); return serial === courseGeneration ? data : null; }
        catch (error) { if (serial === courseGeneration) courseFailure(error); return null; }
    }
    function courseScope(requireQuiz) {
        const courseId = Number(get('report-course').value), quizId = Number(get('report-quiz').value);
        if (!courseAvailable() || !courseId || (requireQuiz && !quizId)) return null;
        const query = { course_id: courseId };
        if (requireQuiz) query.quiz_id = quizId;
        if (get('report-year').value) query.academic_year_id = Number(get('report-year').value);
        return query;
    }
    function renderCourseContext() {
        const data = context.course_reporting || { available: false, courses: [], years: [] };
        const oldCourse = get('report-course').value, oldYear = get('report-year').value;
        choices(get('report-course'), data.available ? data.courses : [], 'اختر المنهج', oldCourse);
        choices(get('report-year'), data.available ? data.years : [], 'كل الوقت', oldYear);
        choices(get('report-quiz'), [], 'اختر المنهج أولاً');
        courseMessage(!data.available ? 'تقارير المناهج غير متاحة حالياً. يمكنك متابعة الفصل وقائمة المخدومين.'
            : data.courses.length ? 'اختر المنهج، ثم الاختبار. الفترة الافتراضية: كل الوقت.' : 'لا توجد مناهج مسموح بها لحسابك حالياً. تواصل مع المنسّق.');
        const grants = get('course-grants'); grants.replaceChildren();
        get('course-grant-availability').textContent = data.available ? '' : 'إدارة صلاحيات المناهج غير متاحة حالياً.';
        if (context.role === 'coordinator') {
            choices(get('course-grant-teacher'), context.teachers.map(t => ({ id: t.user_id, name: teacherName(t) + (Number(t.active) ? '' : ' · ملغى') })), 'اختر المدرّس');
            choices(get('course-grant-course'), data.available ? data.courses : [], 'اختر المنهج');
            grants.append(node('h3', 'صلاحيات المناهج الحالية', 'h6'));
            (data.assignments || []).forEach(grant => {
                const course = data.courses.find(c => Number(c.id) === Number(grant.course_id));
                grants.append(node('p', teacherName(context.teachers.find(t => Number(t.user_id) === Number(grant.user_id))) + ' · ' + (course ? course.name : grant.course_id) + ' · ' + (Number(grant.active) ? 'مسموح' : 'ملغى'), 'mb-2'));
            });
            if (data.available && !data.assignments?.length) grants.append(node('p', 'لم تُمنح صلاحيات لمناهج بعد.'));
        }
        updateCourseControls();
        if (get('report-course').value && get('mode').value === 'course') loadCourseQuizzes();
    }
    async function loadCourseQuizzes() {
        clearCourseViews(); choices(get('report-quiz'), [], 'اختر الاختبار');
        const query = courseScope(false); updateCourseControls(); if (!query) return;
        const serial = courseGeneration; courseBusy = true; updateCourseControls(); courseMessage('بنحمّل اختبارات المنهج...');
        const data = await courseRequest('course_report', query, serial); if (!data) return;
        choices(get('report-quiz'), data.items.map(q => ({ id: q.quiz_id, name: q.name + ' · ' + q.title + (q.available ? '' : ' · غير متاح') })), 'اختر الاختبار');
        courseBusy = false; updateCourseControls();
        courseMessage(data.items.length ? 'اختر الاختبار لعرض الحسابات التي سلّمت.' : 'لا توجد اختبارات متاحة في هذا المنهج.');
    }
    function showCourseScope(scope) {
        get('course-report-period').textContent = scope.academic_year_id
            ? scope.year_label + ' · من ' + scope.starts_on + ' إلى ما قبل ' + scope.ends_before + ' · بتوقيت القاهرة'
            : 'كل الوقت · جميع التسليمات المسجلة · التواريخ بتوقيت القاهرة';
    }
    async function loadCourseReport(append) {
        const query = courseScope(true); if (!query || (append && courseOffset === null)) return;
        if (!append) clearCourseViews();
        const serial = courseGeneration; courseBusy = true; updateCourseControls(); courseMessage('بنحمّل تقرير الاختبار...');
        const data = await courseRequest('course_report', Object.assign({}, query, { offset: append ? courseOffset : 0 }), serial); if (!data) return;
        courseBusy = false; updateCourseControls();
        get('course-report-summary').textContent = data.scope.course_name + ' · ' + data.scope.lesson_name + ' · ' + data.scope.quiz_title
            + ' · حسابات سلّمت: ' + data.totals.submitted + ' · محاولات الفترة: ' + data.totals.attempts;
        showCourseScope(data.scope);
        data.items.forEach(row => {
            const name = row.name + ' · حساب ' + row.account_id;
            const values = [['أول نتيجة في الفترة', row.first_score === null ? '—' : row.first_score + '٪'],
                ['أفضل نتيجة في الفترة', row.best_score === null ? '—' : row.best_score + '٪'], ['محاولات الفترة', row.scope_attempts],
                ['آخر تسليم', date(row.last_submission)], ['المستخدمة طوال الوقت', row.lifetime_attempts_used], ['المتبقية طوال الوقت', row.attempts_remaining]];
            const tr = node('tr'); tagReportItem(tr, row.name);
            [name, values[0][1], values[1][1], values[2][1], values[3][1], row.lifetime_attempts_used + ' / ' + row.attempts_remaining]
                .forEach(value => tr.append(node('td', value)));
            const cell = node('td'), actions = node('div', null, 'd-flex flex-wrap gap-2'); actions.append(action('المحاولات', () => loadCourseStudent(query, row, serial), 'btn btn-outline-primary btn-sm'));
            const admit = admissionAction(row, query, serial); if (admit) actions.append(admit);
            cell.append(actions); tr.append(cell); get('course-report-rows').append(tr);
            const card = node('article', null, 'card border p-3 mb-3'); tagReportItem(card, row.name); card.append(node('h4', name, 'h6 fw-bold'));
            const list = node('dl', null, 'row mb-2'); values.forEach(([label, value]) => list.append(node('dt', label, 'col-6 fw-normal'), node('dd', value, 'col-6')));
            card.append(list, action('المحاولات', () => loadCourseStudent(query, row, serial), 'btn btn-outline-primary btn-sm'));
            const cardAdmit = admissionAction(row, query, serial); if (cardAdmit) card.append(cardAdmit);
            get('course-report-cards').append(card);
        });
        courseOffset = data.next_offset; get('course-report-more').hidden = courseOffset === null; filterReport('course-report');
        get('course-report-empty').hidden = data.totals.submitted !== 0; get('course-report').hidden = false;
        if (!append) get('course-report-title').focus();
        courseMessage(data.scope.available === false
            ? 'الاختبار غير متاح حالياً. النتائج المسجلة محفوظة؛ تفاصيل الأسئلة محجوبة.'
            : 'التقرير جاهز. الحسابات التي لم تسلّم لا تظهر فيه.');
    }
    async function loadCourseStudent(query, row, serial) {
        if (serial !== courseGeneration) return;
        const studentSerial = ++courseStudentGeneration, target = get('course-student');
        target.querySelectorAll('audio').forEach(a => a.pause()); target.replaceChildren(node('p', 'بنحمّل محاولات الحساب...'));
        const data = await courseRequest('course_student', Object.assign({}, query, { account_id: row.account_id }), serial);
        if (!data || studentSerial !== courseStudentGeneration) return;
        target.replaceChildren();
        const heading = node('h4', 'محاولات ' + data.student.name + ' · حساب ' + data.student.account_id, 'h5'); heading.tabIndex = -1;
        target.append(heading, node('p', 'التسليمات خلال الفترة المختارة فقط.')); heading.focus();
        if (!data.items.length) target.append(node('p', 'لا توجد محاولات حالياً في هذه الفترة. أعد تحميل التقرير.'));
        data.items.forEach(attempt => {
            const details = node('details', null, 'border rounded p-3 mb-3'), body = node('div', null, 'mt-3'); let loaded = false;
            details.append(node('summary', attempt.score_percentage + '٪ · ' + date(attempt.created_at), 'fw-bold py-3'), body);
            const load = action('عرض الإجابات المحفوظة', async function () {
                const result = await courseRequest('course_student', Object.assign({}, query, { account_id: row.account_id, attempt_id: attempt.attempt_id }), serial);
                if (!result || studentSerial !== courseStudentGeneration) return;
                body.replaceChildren(); evidence(result.attempt, body); loaded = true; load.hidden = true;
            });
            details.append(load); details.addEventListener('toggle', function () {
                if (details.open && !loaded && !load.disabled) load.click();
                if (!details.open) body.querySelectorAll('audio').forEach(a => a.pause());
            }); target.append(details);
        }); courseMessage('محاولات الحساب خلال الفترة المختارة جاهزة.');
    }
    async function loadCourseQuestions() {
        const query = courseScope(true); if (!query) return; const serial = courseGeneration;
        const data = await courseRequest('course_questions', query, serial); if (!data) return;
        renderQuestionSummary(data, get('course-questions-body')); courseMessage('ملخص أول محاولة لكل حساب سلّم خلال الفترة جاهز.');
    }
    async function mutate(route, payload) {
        if (readOnlyPreview()) throw Object.assign(new Error('Read-only teacher preview'), { status: 403 });
        if (mutationBusy) throw Object.assign(new Error('Busy'), { status: 409 });
        if (route === 'staff_authorization') { generation++; clearViews(); clearCourseViews(); }
        mutationBusy = true; updateControls(); message('بنحفظ التغيير...');
        try { const result = await request(route, null, payload, context.csrf_token); message('تم الحفظ.'); return result; }
        catch (error) { error.area = route; error.action = payload.action; throw error; }
        finally { mutationBusy = false; updateControls(); }
    }
    function rosterRow(row, query, serial) {
        const details = node('details', null, 'border rounded p-3 mb-3');
        details.append(node('summary', row.name + ' · ' + (row.account_id === null ? 'الحساب غير مرتبط' : 'حساب ' + row.account_id), 'fw-bold py-3'));
        const form = node('form', null, 'mt-3');
        const nameId = 'roster-name-' + row.id, accountId = 'roster-account-' + row.id;
        const name = node('input', null, 'form-control form-control-lg mb-3'); name.id = nameId; name.value = row.name; name.maxLength = 200; name.required = true;
        const nameLabel = node('label', 'اسم المخدوم في القائمة', 'form-label'); nameLabel.htmlFor = nameId;
        const account = node('input', null, 'form-control form-control-lg mb-3'); account.id = accountId; account.type = 'number'; account.min = 1; account.max = 2147483647;
        account.value = row.account_id === null ? '' : row.account_id;
        const accountLabel = node('label', 'رقم حساب المخدوم', 'form-label'); accountLabel.htmlFor = accountId;
        const confirmation = node('p', '', 'my-3'); confirmation.setAttribute('role', 'status'); confirmation.setAttribute('aria-live', 'polite');
        let verified = row.account_id === null ? null : Number(row.account_id);
        const save = node('button', 'حفظ الاسم والربط', 'btn btn-primary btn-lg'); save.type = 'submit';
        const lookup = action('راجع الحساب بهذا الرقم', async function () {
            const id = Number(account.value); if (!Number.isInteger(id) || id < 1 || id > 2147483647) { confirmation.textContent = 'اكتب رقم حساب صحيح.'; return; }
            const result = await request('class_roster', Object.assign({}, query, { account_id: id }));
            if (serial !== generation || Number(account.value) !== id) return;
            verified = id; confirmation.textContent = 'الحساب ' + result.account.account_id + ': ' + result.account.name + ' — تأكد أنه حساب هذا المخدوم قبل الحفظ.'; save.disabled = false;
        });
        account.addEventListener('input', function () { verified = null; confirmation.textContent = ''; save.disabled = Number(account.value) !== Number(row.account_id) || row.account_id === null; });
        form.append(nameLabel, name, accountLabel, account, lookup, confirmation, save);
        form.addEventListener('submit', async function (event) {
            event.preventDefault(); if (!form.reportValidity() || save.disabled) return;
            const id = Number(account.value);
            if (account.value === '' && row.account_id !== null) { confirmation.textContent = 'استخدم زر فك الربط لإزالة الحساب.'; return; }
            if (account.value !== '' && id !== Number(row.account_id) && verified !== id) { confirmation.textContent = 'راجع الحساب قبل تأكيد الربط.'; return; }
            save.disabled = true;
            try {
                await mutate('class_roster', Object.assign({}, query, { action: 'update', roster_id: Number(row.id), revision: Number(row.revision), name: name.value, account_id: account.value === '' ? null : id }));
                if (serial === generation) await loadRoster(false);
            } catch (error) { fail(error); } finally { save.disabled = false; }
        });
        if (row.account_id !== null) {
            const unlink = action('فك ربط الحساب', async function () {
                if (!unlinkConfirm.checked) { confirmation.textContent = 'أكد فك الربط أولاً.'; return; }
                await mutate('class_roster', Object.assign({}, query, { action: 'update', roster_id: Number(row.id), revision: Number(row.revision), name: row.name, account_id: null }));
                if (serial === generation) await loadRoster(false);
            });
            const unlinkConfirm = node('input', null, 'form-check-input'); unlinkConfirm.type = 'checkbox'; unlinkConfirm.id = 'unlink-' + row.id;
            const label = node('label', 'أؤكد فك الربط؛ المحاولات ستظل ملك الحساب', 'form-check-label'); label.htmlFor = unlinkConfirm.id;
            const check = node('div', null, 'form-check my-3'); check.append(unlinkConfirm, label); form.append(check, unlink);
        }
        details.append(form); return details;
    }
    async function loadRoster(append) {
        const query = scope(false); if (!query) return; const serial = append ? generation : ++generation;
        if (!append) clearViews();
        const result = await request('class_roster', Object.assign({}, query, { offset: append ? rosterOffset : 0 })); if (serial !== generation) return;
        if (!append) get('roster-rows').replaceChildren();
        result.items.forEach(row => get('roster-rows').append(rosterRow(row, query, serial)));
        rosterOffset = result.next_offset; get('roster-more').hidden = rosterOffset === null;
        get('roster').hidden = false; get('report').hidden = true;
        if (!append) get('roster-title').focus();
        message(get('roster-rows').children.length ? 'قائمة الفصل جاهزة.' : 'قائمة الفصل فارغة. أضف أول مخدوم.');
    }
    function bindButton(id, handler) {
        const button = get(id); button.addEventListener('click', async function () {
            if (button.disabled) return; button.disabled = true;
            try { await handler(); } catch (error) { fail(error); } finally { button.disabled = false; updateControls(); }
        });
    }
    function bindForm(id, route, payload, after) {
        const form = get(id);
        let status = get(id + '-status');
        if (!status) {
            status = node('p', '', 'mt-3 mb-0'); status.setAttribute('role', 'status'); status.setAttribute('aria-live', 'polite'); form.append(status);
        }
        let saving = false;
        form.addEventListener('submit', async function (event) {
            event.preventDefault(); if (!form.reportValidity() || mutationBusy || loadingContext || saving || readOnlyPreview()) return;
            saving = true;
            const button = form.querySelector('button[type="submit"]'); button.disabled = true;
            status.textContent = 'بنحفظ التغيير...';
            try {
                const data = payload(new FormData(form)); if (!data) { status.textContent = 'اختر السنة والفصل أولاً.'; return; }
                if (route === 'staff_authorization') {
                    const epoch = privateEpoch, serial = contextGeneration;
                    const teacher = context.teachers.find(t => Number(t.user_id) === Number(data.account_id));
                    let verifiedName = teacher?.name;
                    if (!verifiedName) {
                        status.textContent = 'بنراجع اسم حساب المدرّس قبل التأكيد...';
                        let verified;
                        try { verified = await request('staff_authorization', { account_id: data.account_id }); }
                        catch (error) { error.area = 'staff_authorization_lookup'; throw error; }
                        if (epoch !== privateEpoch || serial !== contextGeneration || !coordinatorPresentation()) return;
                        if (Number(verified.account?.account_id) !== Number(data.account_id) || !verified.account?.name?.trim()) {
                            status.textContent = 'تعذّر التحقق من اسم الحساب. راجع الرقم وحاول مجدداً.'; return;
                        }
                        verifiedName = verified.account.name;
                    }
                    if (epoch !== privateEpoch || serial !== contextGeneration || mutationBusy || loadingContext || !coordinatorPresentation()) return;
                    // Inputs may change while the account lookup is pending. A fresh
                    // submit must verify the new target before any permission write.
                    if (JSON.stringify(payload(new FormData(form))) !== JSON.stringify(data)) {
                        status.textContent = 'تغيّرت البيانات أثناء مراجعة الحساب. اضغط الحفظ مجدداً لتأكيد البيانات الجديدة.'; return;
                    }
                    const label = verifiedName + ' · حساب ' + data.account_id;
                    const target = data.action === 'assignment' ? context.classes.find(c => Number(c.id) === Number(data.class_year_id))?.name : data.action === 'course' ? context.course_reporting.courses.find(c => Number(c.id) === Number(data.course_id))?.name : 'صلاحية المدرّس';
                    if (!window.confirm((data.active ? 'منح / تفعيل' : 'إلغاء') + ' · ' + label + ' · ' + target + '؟')) { status.textContent = 'لم يُحفظ أي تغيير.'; return; }
                }
                const result = await mutate(route, data);
                form.reset();
                const refreshed = await after(result, data);
                if (refreshed === false) {
                    status.textContent = 'تم الحفظ، لكن تعذّر تحديث القائمة. استخدم إعادة التحميل دون تكرار الإنشاء.';
                    message(status.textContent); get('retry').hidden = false;
                } else if (!status.textContent || status.textContent === 'بنحفظ التغيير...') status.textContent = 'تم الحفظ.';
            } catch (error) { if (!error.stale) { status.textContent = errorText(error); fail(error); } }
            finally { saving = false; button.disabled = false; updateControls(); }
        });
    }
    for (const [id, mode] of [['class-tab', 'class'], ['course-tab', 'course'], ['teachers-tab', 'teachers']]) {
        get(id).addEventListener('click', () => { if (mutationBusy || loadingContext) return; get('mode').value = mode; get('mode').dispatchEvent(new Event('change')); });
    }
    for (const prefix of ['report', 'course-report']) get(prefix + '-search').addEventListener('input', () => filterReport(prefix));
    get('admit-year').addEventListener('change', () => { get('admit-status').textContent = ''; admissionClasses(); });
    get('admit-class').addEventListener('change', () => {
        const key = admission && get('admit-class').value + ':' + admission.row.account_id;
        admissionUncertain = admitted.has(key) || admissionNeedsReview.has(key);
        get('admit-status').textContent = admitted.has(key) ? 'أضفت هذا الحساب للفصل في هذه الجلسة. حدّث قائمة الفصل للمراجعة.'
            : admissionNeedsReview.has(key) ? 'يلزم إعادة تحميل الصلاحيات وقائمة الفصل ومراجعتها قبل محاولة إضافة هذا الحساب من جديد.' : '';
        updateAdmissionControls();
    });
    get('admit-close').addEventListener('click', () => { if (!mutationBusy) get('admit').close(); });
    get('admit').addEventListener('cancel', event => { if (mutationBusy) event.preventDefault(); });
    get('admit').addEventListener('close', () => { const opener = admission?.opener; admission = null; if (opener?.isConnected) opener.focus(); });
    get('admit-form').addEventListener('submit', async event => {
        event.preventDefault();
        if (mutationBusy || loadingContext || admissionUncertain || !admission || !get('admit-form').reportValidity()) return;
        const pending = admission;
        if (pending.context !== contextGeneration || pending.serial !== courseGeneration) { resetAdmission(); return; }
        const target = eligibleClasses(pending.courseId).find(c => String(c.id) === get('admit-class').value && String(c.academic_year_id) === get('admit-year').value);
        if (!target) return;
        get('admit-status').textContent = 'بنضيف الحساب للفصل المختار...';
        try {
            await mutate('class_roster', { action: 'admit', class_year_id: Number(target.id), course_id: Number(pending.courseId), account_id: Number(pending.row.account_id) });
            admitted.add(target.id + ':' + pending.row.account_id);
            if (pending !== admission || pending.context !== contextGeneration || pending.serial !== courseGeneration) return;
            admissionUncertain = true;
            get('admit-status').textContent = 'تمت إضافة ' + pending.row.name + ' إلى ' + target.name + ' · ' + target.label + '. افتح فصلي وحدّث قائمة المخدومين للمراجعة.';
            get('admit-close').textContent = 'تم';
        } catch (error) {
            if (pending !== admission) return;
            admissionUncertain = true; admissionNeedsReview.add(target.id + ':' + pending.row.account_id);
            get('admit-status').textContent = error.status === 409 ? 'الحساب موجود بالفعل في الفصل أو تغيّرت القائمة. أعد تحميل قائمة الفصل للمراجعة.'
                : !error.status || error.status >= 500 ? 'تعذّر تأكيد نتيجة الإضافة. أعد تحميل قائمة الفصل وراجعها قبل أي محاولة جديدة.' : errorText(error);
            get('retry').hidden = false;
            if (error.status === 401 || error.status === 403) fail(error);
        } finally { updateAdmissionControls(); }
    });
    get('year').addEventListener('change', () => {
        get('add-year-status').textContent = ''; get('add-class-status').textContent = ''; updateClasses();
    });
    get('class').addEventListener('change', () => { get('add-class-status').textContent = ''; changeClass(); });
    get('quiz').addEventListener('change', () => { generation++; clearViews(); updateControls(); });
    get('mode').addEventListener('change', function () {
        modeChosen = true; syncModeButtons(); generation++; clearViews(); clearCourseViews();
        const courseMode = get('mode').value === 'course';
        syncModeButtons();
        message(courseMode ? 'اختر المنهج والاختبار للمتابعة.' : 'اختر السنة والفصل لعرض قائمة المخدومين كاملة.');
        updateControls(); if (courseMode && get('report-course').value) loadCourseQuizzes();
    });
    get('report-course').addEventListener('change', loadCourseQuizzes);
    get('report-year').addEventListener('change', function () {
        const needsQuizList = !!get('report-course').value && !get('report-quiz').value;
        clearCourseViews(); updateCourseControls(); courseMessage('تم تغيير الفترة. اعرض التقرير لتحديث النتائج.');
        if (needsQuizList) loadCourseQuizzes();
    });
    get('report-quiz').addEventListener('change', function () {
        clearCourseViews(); updateCourseControls(); courseMessage('اعرض التقرير للحسابات التي سلّمت هذا الاختبار.');
    });
    bindButton('course-report-load', () => loadCourseReport(false)); bindButton('course-report-more', () => loadCourseReport(true));
    bindButton('course-questions-load', loadCourseQuestions);
    bindButton('retry', () => loadContext()); bindButton('report-button', () => loadReport(false)); bindButton('report-more', () => loadReport(true));
    bindButton('roster-button', () => loadRoster(false)); bindButton('roster-more', () => loadRoster(true)); bindButton('questions-load', loadQuestions);
    bindForm('add-student', 'class_roster', function (data) { const query = scope(false); return query && Object.assign({}, query, { action: 'add', name: data.get('name') }); }, () => loadRoster(false));
    bindForm('add-year', 'class_years', data => ({ action: 'year', label: data.get('label'), starts_on: data.get('starts_on'), ends_before: data.get('ends_before') }), async function (result) {
        const ready = await loadContext({ yearId: result.result.id, classId: '' });
        if (!ready) return false;
        get('new-year').open = false; get('new-class').open = true;
        get('add-year-status').textContent = 'تم إنشاء السنة واختيارها. أضف الفصل في الخطوة الثانية.';
        get('class-name').focus(); return true;
    });
    bindForm('add-class', 'class_years', data => ({ action: 'class', academic_year_id: Number(selectedYear()), name: data.get('name') }), async function (result, data) {
        const ready = await loadContext({ yearId: data.academic_year_id, classId: result.result.id });
        if (!ready) return false;
        get('new-class').open = false;
        get('add-class-status').textContent = 'تم إنشاء الفصل واختياره. أضف المنهج في الخطوة الثالثة.';
        get('course').focus(); return true;
    });
    bindForm('add-course', 'class_years', function (data) { const query = scope(false), c = currentClass(); return query && Object.assign({}, query, { action: 'course', course_id: Number(data.get('course_id')), revision: Number(c.revision) }); }, async function (result, data) {
        const selected = context.classes.find(c => Number(c.id) === data.class_year_id);
        const ready = await loadContext({ yearId: selected.academic_year_id, classId: selected.id });
        if (!ready) return false;
        get('add-course-status').textContent = 'تمت إضافة المنهج للفصل. افتح قائمة المخدومين للمتابعة.';
        get('roster-button').focus(); return true;
    });
    bindForm('teacher-form', 'staff_authorization', data => ({ action: 'teacher', account_id: Number(data.get('account_id')), active: data.get('active') === 'true' }), () => loadContext());
    bindForm('assignment-form', 'staff_authorization', data => ({ action: 'assignment', class_year_id: Number(data.get('class_year_id')), account_id: Number(data.get('account_id')), active: data.get('active') === 'true' }), () => loadContext());
    bindForm('course-grant-form', 'staff_authorization', data => ({ action: 'course', account_id: Number(data.get('account_id')), course_id: Number(data.get('course_id')), active: data.get('active') === 'true' }), () => loadContext());
    // Course enrollment is the primary teacher view; coordinator sections reuse existing APIs.
    let enrollmentSerial = 0, enrollmentOffset = null, enrollmentTimer = null, enrollmentBusy = false, enrollmentCourseSerial = 0;
    let enrollmentDetailSerial = 0;
    function enrollmentQuery() {
        const course = Number(get('enrolled-course').value), classId = Number(get('enrolled-class').value);
        if (!course || !classId) return null;
        const query = { course_id: course, class_year_id: classId, q: get('enrolled-search').value.trim(), admission: get('enrolled-admission').value, view: 'gradebook', score_basis: get('enrolled-score-basis').value };
        if (get('enrolled-quiz').value) query.quiz_id = Number(get('enrolled-quiz').value);
        return query;
    }
    function clearEnrollment() {
        enrollmentSerial++; enrollmentDetailSerial++; enrollmentOffset = null;
        for (const id of ['enrolled-head', 'enrolled-rows', 'enrolled-averages', 'enrolled-student', 'enrolled-question-body']) {
            get(id).querySelectorAll('audio').forEach(a => a.pause()); get(id).replaceChildren();
        }
        get('enrolled-more').hidden = true; get('enrolled-questions').open = false;
        get('enrolled-question-load').disabled = !get('enrolled-quiz').value;
    }
    function enrollmentColumns(data) {
        const lesson = !!get('enrolled-quiz').value;
        get('enrolled-questions').hidden = !lesson;
        get('enrolled-table-hint').hidden = !data;
        if (!data) return;
        const header = node('tr');
        ['المخدوم', 'الفصل'].forEach(label => { const cell = node('th', label); cell.scope = 'col'; header.append(cell); });
        data.columns.forEach(column => {
            const cell = node('th', column.lesson_name || column.title); cell.scope = 'col';
            if (column.lesson_name && column.title && column.title !== column.lesson_name) cell.append(node('span', column.title, 'd-block small fw-normal'));
            header.append(cell);
        });
        ['المتوسط', 'التغطية'].forEach(label => { const cell = node('th', label); cell.scope = 'col'; header.append(cell); });
        get('enrolled-head').replaceChildren(header);
        const averages = new Map(data.lesson_averages.map(item => [Number(item.quiz_id), item]));
        const summary = node('tr'), label = node('th', 'متوسط الدرس'); label.scope = 'row';
        summary.append(label, node('td', 'لكل المخدومين المطابقين', 'small'));
        data.columns.forEach(column => {
            const item = averages.get(Number(column.quiz_id)), cell = node('td', enrollmentScore(item?.average));
            cell.append(node('span', 'سلّم: ' + (item?.attempted_students || 0), 'd-block small text-body-secondary')); summary.append(cell);
        });
        summary.append(node('td', '—'), node('td', '—'));
        get('enrolled-averages').replaceChildren(summary);
    }
    function enrollmentScore(value) { return value === null || value === undefined ? '—' : Number(value).toLocaleString('ar-EG', { maximumFractionDigits: 1 }) + '٪'; }
    function courseChoiceButtons(courses) {
        const choices = get('course-choices'); choices.replaceChildren();
        courses.forEach(course => {
            const button = action(course.name, () => {
                if (mutationBusy || enrollmentBusy || loadingContext) return;
                get('enrolled-course').value = course.id;
                return enrollmentCourseChanged();
            }, 'btn btn-outline-primary rounded-pill');
            button.dataset.staffCourse = course.id;
            choices.append(button);
        });
        syncCourseChoices();
    }
    function syncCourseChoices() {
        get('course-choices').querySelectorAll('button').forEach(button => {
            const active = button.dataset.staffCourse === get('enrolled-course').value;
            button.setAttribute('aria-pressed', String(active));
            button.classList.toggle('btn-primary', active); button.classList.toggle('btn-outline-primary', !active);
        });
    }
    function renderEnrollmentContext() {
        clearEnrollment();
        const courses = context.course_reporting?.available ? context.course_reporting.courses : [];
        const old = get('enrolled-course').value;
        choices(get('enrolled-course'), courses, 'اختر الفصل', courses.some(c => String(c.id) === old) ? old : courses[0]?.id);
        courseChoiceButtons(courses);
        get('enrolled-course').disabled = !courses.length;
        enrollmentCourseChanged();
    }
    async function enrollmentCourseChanged() {
        clearEnrollment(); syncCourseChoices();
        const courseSerial = ++enrollmentCourseSerial;
        const course = Number(get('enrolled-course').value), classes = eligibleClasses(course);
        const selected = get('enrolled-class').value;
        const counts = new Map(); classes.forEach(c => counts.set(c.academic_year_id, (counts.get(c.academic_year_id) || 0) + 1));
        const recent = classes.slice().sort((a, b) => String(b.starts_on).localeCompare(String(a.starts_on)) || Number(b.academic_year_id) - Number(a.academic_year_id))[0];
        choices(get('enrolled-class'), classes.map(c => ({ id: c.id, label: c.label + (counts.get(c.academic_year_id) > 1 ? ' · ' + c.name : '') })), 'اختر السنة الدراسية', classes.some(c => String(c.id) === selected) ? selected : recent?.id);
        get('enrolled-class').disabled = !classes.length;
        choices(get('enrolled-quiz'), [], 'كل الدروس'); get('enrolled-quiz').disabled = true; enrollmentColumns();
        get('enrolled-status').textContent = !context.course_reporting?.available ? 'متابعة تسجيل المناهج غير متاحة حالياً. تواصل مع المنسّق.' : !course ? 'لا توجد مناهج مسموح بها لحسابك حالياً. اطلب من المنسّق منحك صلاحية المنهج والفصل.' : !classes.length ? 'المنهج متاح، لكن لا توجد سنة أو فصول مسندة لك فيه. اطلب من المنسّق إضافة المنهج إلى فصلك ومنحك صلاحية الفصل.' : 'بنحمّل قائمة المخدومين والدروس المتاحة...';
        if (!course || !classes.length) return;
        loadEnrollments(false);
        const serial = contextGeneration;
        try {
            const result = await request('course_report', { course_id: course });
            if (serial !== contextGeneration || courseSerial !== enrollmentCourseSerial) return;
            choices(get('enrolled-quiz'), result.items.map(q => ({ id: q.quiz_id, name: q.name + (q.available ? '' : ' · غير متاح') })), 'كل الدروس');
            get('enrolled-quiz').disabled = !result.items.length;
        } catch (error) { if (serial === contextGeneration && courseSerial === enrollmentCourseSerial) enrollmentFailure(error); }
    }
    function enrollmentFailure(error) {
        if (error.stale) return;
        clearEnrollment();
        get('enrolled-status').textContent = error.status === 503 ? 'قائمة مخدومين الفصل غير متاحة حالياً. أعد المحاولة بعد استكمال الإعداد.' : errorText(error);
        get('retry').hidden = false;
    }
    function enrollmentDetailQuery(query) {
        const cls = context.classes.find(c => Number(c.id) === query.class_year_id);
        return { course_id: query.course_id, quiz_id: query.quiz_id, academic_year_id: cls.academic_year_id, class_year_id: query.class_year_id };
    }
    async function enrollmentStudent(row, query, serial) {
        if (!query.quiz_id || !row.scope_attempts) return;
        const detail = ++enrollmentDetailSerial, target = get('enrolled-student'), params = enrollmentDetailQuery(query);
        target.replaceChildren(node('p', 'بنحمّل المحاولات...'));
        const data = await request('course_student', { ...params, account_id: row.account_id });
        if (serial !== enrollmentSerial || detail !== enrollmentDetailSerial) return;
        const heading = node('h3', row.name + (query.lesson_name ? ' · ' + query.lesson_name : ''), 'h5'); heading.tabIndex = -1;
        target.replaceChildren(heading); heading.focus();
        data.items.forEach(attempt => {
            const details = node('details', null, 'border rounded p-3 mb-3'), body = node('div', null, 'mt-3');
            details.append(node('summary', attempt.score_percentage + '٪ · ' + date(attempt.created_at), 'fw-bold py-3'), body);
            const load = action('عرض الإجابات المحفوظة', async () => {
                const saved = await request('course_student', { ...params, account_id: row.account_id, attempt_id: attempt.attempt_id });
                if (serial !== enrollmentSerial || detail !== enrollmentDetailSerial) return;
                body.replaceChildren(); evidence(saved.attempt, body); load.hidden = true;
            });
            details.append(load); target.append(details);
        });
    }
    async function toggleEnrollment(row, query, serial) {
        if (readOnlyPreview() || enrollmentBusy || mutationBusy || serial !== enrollmentSerial) return;
        const payload = { action: row.admitted ? 'unadmit' : 'admit', course_id: query.course_id, class_year_id: query.class_year_id, account_id: row.account_id };
        if (row.roster_id !== null) { payload.roster_id = row.roster_id; payload.revision = row.revision; }
        enrollmentBusy = true;
        get('enrolled-rows').querySelectorAll('button').forEach(b => { b.disabled = true; });
        try {
            await mutate('class_roster', payload);
            if (serial === enrollmentSerial) await loadEnrollments(false);
        } catch (error) {
            if (serial === enrollmentSerial) {
                clearEnrollment();
                get('enrolled-status').textContent = 'تعذّر تأكيد التغيير. أعد تحميل القائمة للمراجعة قبل المحاولة مجدداً.';
                get('retry').hidden = false;
            }
        } finally { enrollmentBusy = false; }
    }
    async function loadEnrollments(append) {
        if (append && enrollmentOffset === null) return;
        if (!append) clearEnrollment();
        const query = enrollmentQuery(); if (!query) return;
        const serial = enrollmentSerial;
        get('enrolled-status').textContent = 'بنحمّل مخدومين الفصل...'; get('enrolled-more').disabled = true;
        try {
            const data = await request('staff_enrollments', { ...query, offset: append ? enrollmentOffset : 0 });
            if (serial !== enrollmentSerial) return;
            enrollmentColumns(data);
            data.items.forEach(row => {
                const tr = node('tr'); tr.append(node('th', row.name)); tr.firstChild.scope = 'row';
                const admissionCell = node('td'); admissionCell.append(node('span', row.admitted ? 'في الفصل' : 'خارج الفصل', 'd-block small mb-2'));
                if (!readOnlyPreview()) admissionCell.append(action(row.admitted ? 'إزالة من فصلي' : 'أضف لفصلي', () => toggleEnrollment(row, query, serial), 'btn btn-outline-primary btn-sm'));
                tr.append(admissionCell);
                const scores = new Map(row.scores.map(score => [Number(score.quiz_id), score]));
                data.columns.forEach(column => {
                    const score = scores.get(Number(column.quiz_id)), cell = node('td');
                    const value = score?.[data.score_basis === 'first' ? 'first_score' : 'best_score'];
                    if (value === null || value === undefined) cell.append(node('span', '—'));
                    else {
                        const detail = action(enrollmentScore(value), () => enrollmentStudent({ ...row, scope_attempts: score.scope_attempts }, { ...query, quiz_id: column.quiz_id, lesson_name: column.lesson_name || column.title }, serial), 'btn btn-outline-primary btn-sm');
                        detail.setAttribute('aria-label', row.name + ' · ' + (column.lesson_name || column.title) + ' · ' + enrollmentScore(value) + ' · عرض المحاولات');
                        cell.append(detail);
                    }
                    tr.append(cell);
                });
                const coverage = node('td', row.attempted_count + ' / ' + row.quiz_count); coverage.dir = 'ltr';
                coverage.setAttribute('aria-label', 'سلّم ' + row.attempted_count + ' من ' + row.quiz_count);
                tr.append(node('td', enrollmentScore(row.average), 'fw-bold'), coverage);
                get('enrolled-rows').append(tr);
            });
            enrollmentOffset = data.next_offset; get('enrolled-more').hidden = enrollmentOffset === null;
            get('enrolled-status').textContent = 'مسجلون: ' + data.totals.enrolled + ' · في الفصل: ' + data.totals.admitted + ' · مطابقون: ' + data.totals.filtered + (data.totals.filtered === 0 ? ' · لا توجد نتائج.' : '');
        } catch (error) { if (serial === enrollmentSerial) enrollmentFailure(error); }
        finally { if (serial === enrollmentSerial) get('enrolled-more').disabled = false; }
    }
    get('enrolled-course').addEventListener('change', enrollmentCourseChanged);
    for (const id of ['enrolled-class', 'enrolled-quiz', 'enrolled-admission', 'enrolled-score-basis']) get(id).addEventListener('change', () => loadEnrollments(false));
    get('enrolled-search').addEventListener('input', () => { clearEnrollment(); clearTimeout(enrollmentTimer); enrollmentTimer = setTimeout(() => loadEnrollments(false), 250); });
    bindButton('enrolled-more', () => loadEnrollments(true));
    bindButton('enrolled-question-load', async () => {
        const query = enrollmentQuery(); if (!query?.quiz_id) return;
        const serial = enrollmentSerial;
        const result = await request('course_questions', enrollmentDetailQuery(query));
        if (serial !== enrollmentSerial) return;
        renderQuestionSummary(result, get('enrolled-question-body'));
    });


    get('preview-teacher').addEventListener('change', filterPreviewTeachers);
    bindButton('preview-start', () => changePreview(Number(get('preview-teacher').value)));
    bindButton('preview-exit', () => changePreview(null));
    get('teacher-search').addEventListener('input', renderTeacherDirectory);
    get('assignment-class').addEventListener('change', updateControls);
    get('setup-teachers').addEventListener('click', () => {
        if (mutationBusy || loadingContext) return;
        get('assignment-class').value = get('class').value;
        get('mode').value = 'teachers'; get('mode').dispatchEvent(new Event('change')); get('assignment-id').focus();
    });
    function activateStaff() {
        viewActive = true;
        if (!activated && !loadingContext) { activated = true; return loadContext(); }
    }
    function revalidateStandalone() {
        if (homeTab) return;
        // A restored page must not expose the previous account's roster. Let an
        // in-flight write settle before invalidating its epoch, with its UI hidden.
        standaloneValidationPending = true;
        get('content').hidden = true;
        resetAdmission();
        app.querySelectorAll('audio').forEach(audio => audio.pause());
        function refresh() {
            standaloneValidationTimer = null;
            if (!standaloneValidationPending) return;
            if (standaloneValidationInFlight) return;
            if (mutationBusy || enrollmentBusy) {
                standaloneValidationTimer = setTimeout(refresh, 100);
                return;
            }
            standaloneValidationPending = false;
            standaloneValidationInFlight = true;
            resetPrivate();
            Promise.resolve(activateStaff()).finally(() => {
                standaloneValidationInFlight = false;
                // A further focus while this request ran may represent another
                // account switch. Keep its UI hidden and check once more.
                if (standaloneValidationPending) refresh();
            });
        }
        if (!standaloneValidationTimer) refresh();
    }
    async function discoverStaff() {
        const epoch = privateEpoch;
        try {
            const session = await window.ElearningApi.loadSession();
            if (epoch !== privateEpoch || !session.authenticated) return;
            await request('staff_context');
            if (epoch !== privateEpoch) return;
            homeTab.hidden = false;
            document.dispatchEvent(new CustomEvent('elearning:staff-ready'));
            if (viewActive || !document.getElementById('home-class').hidden) activateStaff();
        } catch (error) {
            if (epoch !== privateEpoch) return;
            homeTab.hidden = true;
            if (![401, 403].includes(error.status)) { message(errorText(error)); get('retry').hidden = false; }
        }
    }
    document.addEventListener('elearning:private-reset', resetPrivate);
    document.addEventListener('elearning:account-changed', () => { resetPrivate(); if (homeTab) discoverStaff(); else activateStaff(); });
    document.addEventListener('elearning:view', event => {
        const view = typeof event.detail === 'string' ? event.detail : event.detail?.view;
        viewActive = view === 'class';
        if (viewActive && homeTab && !homeTab.hidden) activateStaff();
        if (!viewActive) app.querySelectorAll('audio').forEach(audio => audio.pause());
    });
    if (!homeTab) {
        window.addEventListener('pageshow', event => { if (event.persisted) revalidateStandalone(); });
        window.addEventListener('focus', revalidateStandalone);
    }
    if (homeTab) discoverStaff(); else activateStaff();
})();
