(() => {
    'use strict';

    const preferences = window.ElearningDevicePreferences;
    if (!preferences) return;
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    const notes = {
        correct: [659.25],
        wrong: [440, 349.23],
        complete: [523.25, 659.25, 783.99, 1046.5],
        test: [659.25, 783.99]
    };
    let context;
    let resumeRequest;
    let active;
    let cancelWait;
    const voices = new Set();
    const visibility = new MutationObserver(() => {
        if (active && !visible(active.root)) stop();
    });

    function visible(root) {
        return root.isConnected && !document.hidden && !root.closest('[hidden]') && root.getClientRects().length > 0;
    }

    function canPlay(root) {
        return Boolean(AudioContextClass && preferences.soundEnabled() && visible(root));
    }

    function stop(root) {
        if (root && active?.root !== root) return;
        active = undefined;
        cancelWait?.();
        cancelWait = undefined;
        visibility.disconnect();
        for (const voice of voices) {
            try { voice.stop(); } catch { /* It already finished. */ }
        }
        voices.clear();
    }

    function release(audio) {
        if (context !== audio || audio.state === 'running') return;
        context = undefined;
        resumeRequest = undefined;
        audio.close().catch(() => {});
    }

    function unlock() {
        if (!context || context.state === 'closed') context = new AudioContextClass();
        const audio = context;
        if (audio.state === 'running') return Promise.resolve();
        const ready = audio.resume();
        resumeRequest = ready;
        ready.then(() => {
            if (resumeRequest === ready) resumeRequest = undefined;
        }, () => { if (resumeRequest === ready) release(audio); });
        // Start a silent source during the gesture for Safari.
        const source = audio.createBufferSource();
        source.buffer = audio.createBuffer(1, 1, audio.sampleRate);
        source.connect(audio.destination);
        source.onended = () => source.disconnect();
        source.start();
        return ready;
    }

    function begin(root) {
        if (!canPlay(root)) return;
        stop();
        const request = { root };
        active = request;
        for (let node = root; node; node = node.parentElement) {
            visibility.observe(node, { attributes: true, attributeFilter: ['hidden', 'style', 'open'], childList: true });
        }
        try {
            request.ready = unlock();
            request.context = context;
            return request;
        } catch {
            stop();
        }
    }

    async function playRequest(request, kind) {
        if (!request || active !== request || !canPlay(request.root) || !Object.hasOwn(notes, kind)) return false;
        const audio = request.context;
        const timedOut = new Promise(resolve => {
            const timer = setTimeout(() => {
                if (active !== request) return;
                stop();
                release(audio);
            }, 1500);
            cancelWait = () => {
                clearTimeout(timer);
                resolve(false);
            };
        });
        try {
            const ready = await Promise.race([request.ready.then(() => true), timedOut]);
            if (active !== request) return false;
            cancelWait?.();
            cancelWait = undefined;
            if (!ready || !canPlay(request.root) || audio.state !== 'running') {
                stop();
                return false;
            }
            notes[kind].forEach((frequency, index) => {
                const voice = audio.createOscillator();
                const gain = audio.createGain();
                const start = audio.currentTime + index * 0.12;
                voice.type = kind === 'wrong' ? 'triangle' : 'sine';
                voice.frequency.value = frequency;
                gain.gain.setValueAtTime(0, start);
                gain.gain.linearRampToValueAtTime(kind === 'wrong' ? 0.09 : 0.045, start + 0.012);
                gain.gain.exponentialRampToValueAtTime(0.001, start + 0.14);
                voice.connect(gain).connect(audio.destination);
                voices.add(voice);
                voice.onended = () => {
                    voices.delete(voice);
                    voice.disconnect();
                    gain.disconnect();
                    if (active === request && voices.size === 0) stop();
                };
                voice.start(start);
                voice.stop(start + 0.16);
            });
            return true;
        } catch {
            if (active === request) {
                stop();
                release(audio);
            }
            return false;
        }
    }

    document.addEventListener('visibilitychange', () => { if (document.hidden) stop(); });
    window.addEventListener('pagehide', () => stop());
    window.addEventListener('elearning:device-preferences', () => { if (!preferences.soundEnabled()) stop(); });

    function prime(root) {
        if (!canPlay(root)) return;
        try { unlock(); } catch {
            if (context) release(context);
        }
    }

    // A drop can evaluate an answer outside the browser's audio activation event.
    document.addEventListener('pointerdown', event => {
        if (!event.isTrusted || event.pointerType !== 'mouse') return;
        const piece = event.target.closest('[draggable="true"], [data-a14-piece], [data-a11-piece]');
        if (piece?.closest('[data-elearning-activity], [data-a14]')) prime(piece);
    }, true);

    window.ElearningExerciseFeedback = {
        prime,
        available: Boolean(AudioContextClass),
        stop,
        play: (root, kind) => playRequest(begin(root), kind),
        // Capture the submit gesture. A later server reply may use it once while the same exercise is visible.
        prepare(root) {
            let request = begin(root);
            return kind => {
                const playback = playRequest(request, kind);
                request = undefined;
                return playback;
            };
        }
    };
})();
