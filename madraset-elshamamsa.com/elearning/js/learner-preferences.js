(() => {
    'use strict';
    const get = id => document.getElementById(id), setup = get('learner-setup');
    if (!setup) return;
    const form = get('learner-form'), road = get('learner-road-content');
    const avatarKeys = Array.from(form.querySelectorAll('[name="learner_avatar"]'), el => el.value);
    let state = null, mode = 'first', busy = false, externalBusy = false, dismissed = false, opened = false, editing = false;
    const message = text => { get('learner-save-status').textContent = text; };
    function avatar(target, key) {
        target.replaceChildren();
        if (avatarKeys.includes(key)) target.dataset.avatar = key;
        else { delete target.dataset.avatar; const icon = document.createElement('i'); icon.className = 'fas fa-user'; target.append(icon); }
    }
    function updateButtons() {
        const locked = busy || externalBusy;
        const stageChosen = form.querySelector('[name="learner_stage"]:checked');
        get('learner-confirm').disabled = locked || !state?.storage_available || !stageChosen;
        get('learner-next').disabled = locked || (mode === 'avatar' && !state?.avatar_storage_available);
        get('learner-cancel').disabled = locked;
        get('learner-back').disabled = locked;
        get('learner-edit-avatar').disabled = locked || !state?.avatar_storage_available;
        get('learner-edit-stage').disabled = locked || !state?.storage_available;
        get('learner-skip-avatar').disabled = locked || mode === 'avatar' && !state?.avatar_storage_available;
        form.querySelectorAll('[name="learner_avatar"]').forEach(el => { el.disabled = locked || !state?.avatar_storage_available; });
        form.querySelectorAll('[name="learner_stage"]').forEach(el => { el.disabled = locked; });
    }
    function step(name, focus = true) {
        get('learner-avatar-step').hidden = name !== 'avatar'; get('learner-stage-step').hidden = name !== 'stage';
        get('learner-back').hidden = mode === 'stage';
        get('learner-setup-title').textContent = name === 'avatar' ? 'مين شبهك؟' : 'هنبدأ من أي مستوى؟';
        updateButtons();
        if (focus) { const heading = get('learner-setup-title'); heading.tabIndex = -1; heading.focus({ preventScroll: true }); }
    }
    function open(nextMode = 'first', fromProfile = false) {
        if (!state?.authenticated || busy || externalBusy) return;
        mode = nextMode; editing = fromProfile; opened = true; setup.hidden = false; road.hidden = true;
        form.querySelectorAll('[name="learner_avatar"]').forEach(el => { el.checked = el.value === state.avatar_key; });
        form.querySelectorAll('[name="learner_stage"]').forEach(el => { el.checked = mode !== 'first' && el.value === state.home_stage; });
        get('learner-next').textContent = mode === 'avatar' ? 'حفظ الشخصية' : 'كمّل ←';
        get('learner-skip-avatar').textContent = mode === 'avatar' ? 'من غير صورة' : 'أختارها بعدين';
        get('learner-cancel').textContent = !editing && mode === 'first' ? 'استكشف دلوقتي' : 'إلغاء';
        message(!state.storage_available ? 'حفظ المستوى مش متاح دلوقتي. تقدر تستكشف كل المناهج.' : !state.avatar_storage_available ? 'حفظ الشخصية مش متاح دلوقتي. تقدر تختار مستواك وتكمّل.' : '');
        document.dispatchEvent(new CustomEvent('elearning:view-request', { detail: 'journey' }));
        step(mode === 'stage' ? 'stage' : 'avatar');
        setup.scrollIntoView({ block: 'start', behavior: 'instant' });
    }
    function close() { setup.hidden = true; road.hidden = false; opened = false; }
    function render(data) {
        state = data;
        get('learner-profile-guest').hidden = data.authenticated;
        get('learner-profile-account').hidden = !data.authenticated;
        get('learner-profile-shortcut').hidden = !data.authenticated;
        if (data.authenticated) {
            avatar(get('learner-profile-avatar'), data.avatar_key); avatar(get('learner-shortcut-avatar'), data.avatar_key);
            get('learner-profile-name').textContent = get('el-user-name').textContent || 'ملفي';
            get('learner-profile-stage').textContent = data.stages.find(s => s.key === data.home_stage)?.level_label || 'لسه مختارتش مستواك';
            get('learner-edit-avatar').disabled = !data.avatar_storage_available;
            get('learner-edit-stage').disabled = !data.storage_available;
            get('learner-profile-storage').textContent = !data.storage_available ? 'حفظ المستوى والشخصية غير متاح حالياً.' : !data.avatar_storage_available ? 'حفظ الشخصية غير متاح حالياً؛ مستواك يفضل محفوظ.' : '';
        }
        const explicitContent = ['#my-quizzes', '#home-quizzes', '#learning-road', '#home-profile'].includes(window.location.hash);
        if (!opened && data.authenticated && !data.home_stage && !dismissed && !explicitContent && !get('home-journey').hidden) open();
        updateButtons();
    }
    async function save(stage) {
        if (busy || externalBusy || !stage || !state?.storage_available) return;
        const input = { stage_key: stage, subject: state.selected_subject };
        const selected = form.querySelector('[name="learner_avatar"]:checked');
        if (state.avatar_storage_available) input.avatar_key = selected?.value || null;
        busy = true; updateButtons(); message('بنحفظ اختيارك…');
        document.dispatchEvent(new CustomEvent('elearning:preferences-busy', { detail: true }));
        try {
            const result = await window.ElearningApi.postJson('/api/index.php/elearning/journey', input);
            dismissed = true; close();
            document.dispatchEvent(new CustomEvent('elearning:preferences-saved', { detail: result }));
            if (editing) document.dispatchEvent(new CustomEvent('elearning:view-request', { detail: 'profile' }));
            else get('learning-road').focus();
        } catch (error) {
            message(error.status === 401 || error.status === 403 ? 'سجّل دخولك من جديد عشان تحفظ اختيارك.' : 'تعذّر تأكيد حفظ اختيارك. اختياراتك لسه هنا؛ جرّب تاني.');
        } finally {
            busy = false; updateButtons();
            document.dispatchEvent(new CustomEvent('elearning:preferences-busy', { detail: false }));
        }
    }
    get('learner-next').addEventListener('click', () => mode === 'avatar' ? save(state.home_stage) : step('stage'));
    get('learner-skip-avatar').addEventListener('click', () => { form.querySelectorAll('[name="learner_avatar"]').forEach(el => { el.checked = false; }); if (mode === 'avatar') save(state.home_stage); else step('stage'); });
    get('learner-back').addEventListener('click', () => step('avatar'));
    get('learner-cancel').addEventListener('click', () => { if (busy) return; dismissed = true; close(); if (editing) document.dispatchEvent(new CustomEvent('elearning:view-request', { detail: 'profile' })); else get('learning-road').focus(); });
    get('learner-edit-avatar').addEventListener('click', () => open(state.home_stage ? 'avatar' : 'first', true));
    get('learner-edit-stage').addEventListener('click', () => open(state.home_stage ? 'stage' : 'first', true));
    form.addEventListener('change', updateButtons);
    form.addEventListener('submit', event => { event.preventDefault(); save(form.querySelector('[name="learner_stage"]:checked')?.value); });
    document.addEventListener('elearning:journey', event => render(event.detail));
    document.addEventListener('elearning:journey-saving', event => { externalBusy = Boolean(event.detail); updateButtons(); });
})();
