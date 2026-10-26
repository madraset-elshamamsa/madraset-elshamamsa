(function (window) {
    'use strict';

    /**
     * Shared e-learning API helper.
     *
     * Loads the session (authenticated state + CSRF token) once per page via
     * GET /api/index.php/elearning/session, then exposes helpers for all
     * subsequent LMS API calls.
     *
     * Usage:
     *   window.ElearningApi.loadSession().then(function(session) {
     *       if (!session.authenticated) return;
     *       window.ElearningApi.getJson('/api/index.php/elearning/dashboard')
     *           .then(function(data) { ... });
     *   });
     */

    const state = { sessionLoaded: false, authenticated: false, csrfToken: '', userId: null, epoch: 0 };
    let sessionRequest = null;
    function invalidate() {
        state.authenticated = false; state.csrfToken = ''; state.userId = null; state.epoch++;
        document.dispatchEvent(new CustomEvent('elearning:private-reset'));
    }
    function authError(status) { const error = new Error('HTTP ' + status); error.status = status; return error; }
    function requestJson(url, options) {
        const epoch = state.epoch;
        const publicMetadata = /\/elearning\/(courses|lessons)\?/.test(url);
        return fetch(url, Object.assign({ credentials: 'include', headers: { Accept: 'application/json' } }, options || {})).then(async response => {
            if (!response.ok) {
                if (!publicMetadata && [401, 403].includes(response.status)) invalidate();
                throw authError(response.status);
            }
            const result = await response.json();
            if (!publicMetadata && epoch !== state.epoch) throw authError(401);
            return result;
        });
    }
    function loadSession(force = false) {
        if (sessionRequest) return sessionRequest;
        if (state.sessionLoaded && !force) return Promise.resolve(state);
        const oldUser = state.userId;
        sessionRequest = fetch('/api/index.php/elearning/session', { credentials: 'include', cache: 'no-store', headers: { Accept: 'application/json' } })
            .then(async response => {
                if (!response.ok) throw authError(response.status);
                const data = await response.json();
                const userId = data.authenticated ? Number(data.user_id) : null;
                const changed = state.sessionLoaded && oldUser !== userId;
                if (changed) invalidate();
                state.sessionLoaded = true; state.authenticated = !!data.authenticated;
                state.userId = userId; state.csrfToken = data.csrf_token || '';
                if (changed && state.authenticated) document.dispatchEvent(new CustomEvent('elearning:account-changed'));
                return state;
            }).catch(() => { state.sessionLoaded = true; invalidate(); return state; })
            .finally(() => { sessionRequest = null; });
        return sessionRequest;
    }
    function postJson(url, payload) {
        const epoch = state.epoch;
        return (sessionRequest || loadSession()).then(() => {
            if (epoch !== state.epoch || !state.authenticated) throw authError(401);
            return requestJson(url, { method: 'POST', headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-Token': state.csrfToken }, body: JSON.stringify(payload || {}) });
        });
    }
    window.ElearningApi = { state, loadSession, getJson: requestJson, postJson, invalidate };
})(window);
