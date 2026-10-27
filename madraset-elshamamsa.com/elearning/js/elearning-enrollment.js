(() => {
    'use strict';
    const api = window.ElearningApi;
    if (!api) return;
    let memberships = new Map(), authenticated = false, available = true, revision = 0;
    const busy = new Set();
    let catalogPromise, errorMessage = '', validating = false, lastChecked = 0;
    function catalog() {
        if (!catalogPromise) catalogPromise = (async () => {
            const items = [];
            for (let page = 1; ; page++) {
                const result = await api.getJson('/api/index.php/elearning/courses?page=' + page);
                items.push(...result.items);
                if (!result.has_more) return items;
            }
        })().catch(error => { catalogPromise = null; throw error; });
        return catalogPromise;
    }
    function publish(silent = false) {
        document.querySelectorAll('[data-enrollment-course]').forEach(button => {
            const id = Number(button.dataset.enrollmentCourse), enrolled = memberships.get(id) === true;
            const joinOnly = button.dataset.enrollmentAction === 'join';
            button.hidden = joinOnly && enrolled;
            button.textContent = !authenticated ? 'سجّل دخولك وانضم' : enrolled && !joinOnly ? 'مغادرة المنهج' : 'انضم للمنهج';
            button.disabled = validating || busy.size > 0 || authenticated && !available;
            button.classList.toggle('btn-outline-secondary', enrolled);
            button.classList.toggle('btn-primary', !enrolled);
            button.setAttribute('aria-label', button.textContent + (button.dataset.courseName ? ': ' + button.dataset.courseName : ''));
        });
        if (!silent) document.dispatchEvent(new CustomEvent('elearning:enrollments', { detail: { authenticated, available, error: errorMessage } }));
    }
    async function refresh(fresh = false) {
        const request = ++revision;
        try {
            const session = await api.loadSession(fresh);
            if (request !== revision) return;
            authenticated = session.authenticated;
            if (!authenticated) { memberships.clear(); publish(); return; }
            const result = await api.getJson('/api/index.php/elearning/enrollments');
            if (request !== revision) return;
            available = result.available !== false;
            memberships = new Map(result.items.map(item => [Number(item.course_id), item.enrolled === true]));
        } catch (error) {
            if (request !== revision) return;
            memberships.clear(); available = false;
            if ([401, 403].includes(error.status)) authenticated = false;
        }
        publish();
    }
    async function change(id, action) {
        id = Number(id);
        if (!authenticated) {
            window.location.href = '/login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search + (window.location.hash || ''));
            return false;
        }
        if (validating || busy.size > 0 || !available) return false;
        if (action === 'leave' && !window.confirm('تغادر المنهج؟ تقدّمك ودروسك المحفوظة ونتائجك هتفضل محفوظة.')) return false;
        errorMessage = ''; busy.add(id); publish();
        const request = ++revision;
        try {
            const result = await api.postJson('/api/index.php/elearning/enrollments', { course_id: id, action });
            if (request !== revision) return false;
            result.items.forEach(item => memberships.set(Number(item.course_id), item.enrolled === true));
            available = result.available !== false;
            return true;
        } catch (error) {
            if (request !== revision) return false;
            if ([401, 403].includes(error.status)) { authenticated = false; memberships.clear(); }
            else if (error.status === 503) available = false;
            errorMessage = [401, 403].includes(error.status) ? 'سجّل دخولك من جديد.' : 'تعذّر حفظ الاشتراك. جرّب تاني.';
            const status = document.getElementById('home-courses-status') || document.getElementById('el-enrollment-status');
            if (status) status.textContent = [401, 403].includes(error.status) ? 'سجّل دخولك من جديد.' : 'تعذّر حفظ الاشتراك. جرّب تاني.';
            return false;
        } finally { busy.delete(id); publish(); }
    }
    window.ElearningEnrollment = { refresh, change, catalog, render: () => publish(true), isEnrolled: id => memberships.get(Number(id)) === true };
    document.addEventListener('click', event => {
        const button = event.target.closest('[data-enrollment-course]');
        if (button) change(button.dataset.enrollmentCourse, button.dataset.enrollmentAction === 'join' ? 'join' : memberships.get(Number(button.dataset.enrollmentCourse)) ? 'leave' : 'join');
    });
    document.addEventListener('elearning:dashboard', event => {
        if (event.detail.authenticated === false) { ++revision; authenticated = false; memberships.clear(); publish(); }
    });
    function clearPrivate() {
        ++revision; authenticated = false; memberships.clear(); busy.clear(); publish();
    }
    document.addEventListener('elearning:private-reset', clearPrivate);
    document.addEventListener('elearning:account-changed', () => { clearPrivate(); window.location.reload(); });
    async function revalidate(restored = false) {
        if (validating || !restored && Date.now() - lastChecked < 30000) return;
        validating = true;
        if (restored) clearPrivate();
        publish(true);
        try { await refresh(true); }
        finally { validating = false; lastChecked = Date.now(); publish(); }
        if (restored && authenticated) window.location.reload();
    }
    window.addEventListener('pageshow', event => { if (event.persisted) revalidate(true); });
    window.addEventListener('focus', () => revalidate());
    document.addEventListener('DOMContentLoaded', () => { lastChecked = Date.now(); refresh(); });
})();
