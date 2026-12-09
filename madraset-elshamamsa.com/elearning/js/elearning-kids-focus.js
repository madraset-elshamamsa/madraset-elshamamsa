/*
 * Kids lesson journey (Taqs KG): full-screen "focus" view and iPhone sound fix.
 * Focus view is a CSS overlay (iPhone has no element Fullscreen API). It opens by
 * default on phones and small tablets; the learner can leave with the button,
 * Esc, or the browser Back button, and the choice is kept for this browser tab.
 */
(function () {
    'use strict';

    const host = document.getElementById('el-kids-lesson');
    if (!host) return;

    // iPhone/iPad mute Web Audio when the ring switch is on silent. Asking for
    // "playback" lets the lesson sounds play like a video would (Safari 17+).
    try { if (navigator.audioSession) navigator.audioSession.type = 'playback'; } catch { /* Older browsers. */ }

    const root = document.documentElement;
    const tabs = host.querySelector('.el-kids__tabs');
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'el-kids__focus-btn';
    const svg = paths => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">' + paths + '</svg>';
    const ICON_EXIT = svg('<path d="M6 6l12 12M18 6L6 18"/>');
    const ICON_ENTER = svg('<path d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5"/>');
    if (tabs) { tabs.classList.add('has-focus-btn'); tabs.append(button); } else { host.prepend(button); }

    let pushed = false;
    const isOn = () => root.classList.contains('el-kids-focus');
    function set(on, fromHistory) {
        root.classList.toggle('el-kids-focus', on);
        const label = on ? 'خروج من ملء الشاشة' : 'ملء الشاشة';
        button.innerHTML = on ? ICON_EXIT : ICON_ENTER;
        button.setAttribute('aria-label', label);
        button.title = label;
        if (on) {
            host.scrollTop = 0;
            if (!fromHistory && !pushed) { history.pushState({ elKidsFocus: true }, ''); pushed = true; }
        } else if (pushed && !fromHistory) {
            pushed = false;
            history.back();
        }
        try { sessionStorage.setItem('el-kids-focus', on ? 'on' : 'off'); } catch { /* Private mode. */ }
    }
    button.addEventListener('click', () => set(!isOn()));
    // In full screen the lesson box scrolls by itself: after "next", a tab, or a review
    // screen change (the pressed button is replaced), go back to the top of the lesson.
    host.addEventListener('click', e => {
        const pressed = e.target.closest && e.target.closest('button');
        if (!isOn() || !pressed || pressed === button) return;
        if (pressed.matches('.el-kids__nav button, [data-kids-view]') || !pressed.isConnected) {
            host.scrollTo({ top: 0, behavior: 'auto' });
        }
    });
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && isOn()) set(false); });
    window.addEventListener('popstate', () => { if (isOn()) { pushed = false; set(false, true); } });

    let saved = null;
    try { saved = sessionStorage.getItem('el-kids-focus'); } catch { /* Private mode. */ }
    set(saved ? saved === 'on' : window.matchMedia('(max-width: 820px)').matches);
})();
