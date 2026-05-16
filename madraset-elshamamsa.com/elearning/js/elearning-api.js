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

    const state = {
        sessionLoaded: false,
        authenticated: false,
        csrfToken: '',
    };

    function requestJson(url, options) {
        return fetch(url, Object.assign({
            credentials: 'include',
            headers: { 'Accept': 'application/json' },
        }, options || {})).then(function (response) {
            if (!response.ok) {
                const error = new Error('HTTP ' + response.status);
                error.status = response.status;
                throw error;
            }
            return response.json();
        });
    }

    function loadSession() {
        if (state.sessionLoaded) {
            return Promise.resolve(state);
        }

        return requestJson('/api/index.php/elearning/session')
            .then(function (data) {
                state.sessionLoaded = true;
                state.authenticated = !!data.authenticated;
                state.csrfToken = data.csrf_token || '';
                return state;
            })
            .catch(function (error) {
                state.sessionLoaded = true;
                state.authenticated = false;
                state.csrfToken = '';
                if (error.status !== 401) {
                    console.error('E-learning session bootstrap failed:', error);
                }
                return state;
            });
    }

    function getJson(url) {
        return requestJson(url);
    }

    function postJson(url, payload) {
        return requestJson(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-Token': state.csrfToken,
            },
            body: JSON.stringify(payload || {}),
        });
    }

    window.ElearningApi = {
        state: state,
        loadSession: loadSession,
        getJson: getJson,
        postJson: postJson,
    };

})(window);
