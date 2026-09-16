/* Optional practice only: no LMS requests, points or official completion. */
(() => {
    'use strict';
    const root = document.querySelector('[data-elearning-activity="numbers"]');
    if (!root) return;
    const one = selector => root.querySelector(selector);
    const all = selector => [...root.querySelectorAll(selector)];
    const digits = new Intl.NumberFormat('ar-EG', { useGrouping: false });
    const ar = value => digits.format(value);
    const groups = ['1-3', '4-6', '7-10'];
    const storageKey = 'el-numbers-completed-v1';
    const parseGroups = raw => {
        try { const value = JSON.parse(raw); return Array.isArray(value) ? value.filter(id => groups.includes(id)) : []; }
        catch { return []; }
    };
    let stored = [];
    try { stored = parseGroups(localStorage.getItem(storageKey)); } catch { /* Private/blocked storage. */ }
    const completedGroups = new Set(stored);
    const completedRounds = new Set();
    const numbers = new Map(all('[data-number]').map(card => [Number(card.dataset.number), {
        word: card.querySelector('[data-masculine]').textContent,
        pronunciation: card.querySelector('[data-masculine-pronunciation]').textContent,
        symbol: card.querySelector('[data-symbol]').textContent,
        recording: card.querySelector('[data-form="masculine"]')?.dataset.recording,
    }]));
    if (numbers.size !== 10 || !one('[data-sheep-template]')) return;
    const showGroups = () => all('[data-group]').forEach(label => {
        const done = completedGroups.has(label.dataset.group);
        label.dataset.completed = String(done);
        label.querySelector('[data-group-check]').hidden = !done;
    });
    const rememberRound = number => {
        completedRounds.add(number);
        for (const group of groups) {
            const [start, end] = group.split('-').map(Number);
            if (Array.from({ length: end - start + 1 }, (_, i) => start + i).every(n => completedRounds.has(n))) completedGroups.add(group);
        }
        try {
            parseGroups(localStorage.getItem(storageKey)).forEach(group => completedGroups.add(group));
            localStorage.setItem(storageKey, JSON.stringify(groups.filter(group => completedGroups.has(group))));
        } catch { /* Practice remains usable in memory. */ }
        showGroups();
    };
    window.addEventListener('storage', event => {
        if (event.key !== storageKey) return;
        parseGroups(event.newValue).forEach(group => completedGroups.add(group));
        showGroups();
    });

    let herd = 1, counted = 0;
    const flock = one('[data-flock]');
    const status = one('[data-count-status]');
    const soundButton = one('[data-sound]');
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    let audioContext, soundEnabled = true, soundRequest = 0;
    let recordingPlayer, recordingRequest = 0;
    const audioStatus = one('[data-audio-status]');
    const reportAudio = message => { if (audioStatus) audioStatus.textContent = message; };
    const stopRecording = () => {
        recordingRequest++;
        if (recordingPlayer) {
            recordingPlayer.pause();
            recordingPlayer.removeAttribute('src');
            recordingPlayer.load();
        }
        all('[data-recording]').forEach(button => button.removeAttribute('aria-busy'));
        reportAudio('');
    };
    const voices = new Set();
    const stopSounds = () => {
        stopRecording();
        for (const voice of voices) { try { voice.stop(); } catch { /* Already ended. */ } }
        voices.clear();
    };
    const mute = () => {
        stopAmbience();
        soundRequest++;
        soundEnabled = false;
        stopSounds();
        soundButton.setAttribute('aria-pressed', 'false');
        soundButton.textContent = 'تشغيل أصوات العدّ';
        if (audioContext) audioContext.suspend().catch(() => {});
    };
    soundButton.addEventListener('click', async () => {
        if (soundEnabled || soundButton.getAttribute('aria-busy') === 'true') { mute(); return; }
        const request = ++soundRequest;
        soundButton.setAttribute('aria-busy', 'true');
        try {
            if (AudioContextClass) {
                audioContext ||= new AudioContextClass();
                await audioContext.resume();
            }
            if (request !== soundRequest || document.hidden) return;
            soundEnabled = true;
            soundButton.setAttribute('aria-pressed', String(soundEnabled));
            soundButton.textContent = 'إيقاف أصوات العدّ';
        } catch {
            // Recorded speech remains available when synthesized effects are blocked.
            if (request === soundRequest && !document.hidden) {
                soundEnabled = true;
                soundButton.setAttribute('aria-pressed', 'true');
                soundButton.textContent = 'إيقاف أصوات العدّ';
            }
        }
        finally { soundButton.removeAttribute('aria-busy'); }
    });
    document.addEventListener('visibilitychange', () => { if (document.hidden) mute(); });
    window.addEventListener('pagehide', mute);
    const ambienceButton = one('[data-ambience]');
    const motionButton = one('[data-motion]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let ambienceEnabled = false, ambienceRequest = 0, meadowVisible = false;
    let motionEnabled = !reducedMotion.matches, meadowTimer, grazingTimer;
    let nextBleat = 0;
    const stopAmbience = () => {
        ambienceRequest++;
        ambienceEnabled = false;
        if (ambienceButton) {
            ambienceButton.setAttribute('aria-pressed', 'false');
            ambienceButton.textContent = 'تشغيل أصوات الخراف';
        }
        for (const voice of voices) { try { voice.stop(); } catch {} }
        voices.clear();
    };
    const stopGrazing = () => {
        clearTimeout(grazingTimer);
        all('.is-grazing').forEach(sheep => sheep.classList.remove('is-grazing'));
    };
    const updateMotion = () => {
        root.dataset.motionEnabled = String(motionEnabled && !reducedMotion.matches);
        if (!motionButton) return;
        motionButton.disabled = reducedMotion.matches;
        motionButton.setAttribute('aria-pressed', String(motionEnabled && !reducedMotion.matches));
        motionButton.textContent = motionEnabled && !reducedMotion.matches ? 'إيقاف حركة الخراف' : 'تشغيل حركة الخراف';
        stopGrazing();
    };
    motionButton?.addEventListener('click', () => { motionEnabled = !motionEnabled; updateMotion(); });
    reducedMotion.addEventListener('change', () => { motionEnabled = !reducedMotion.matches; updateMotion(); });
    updateMotion();
    // A soft synthesized bleat: low fundamental, gentle vibrato and a short envelope.
    const bleat = () => {
        if (!audioContext || audioContext.state !== 'running' || voices.size || (recordingPlayer && !recordingPlayer.paused)) return;
        const voice = audioContext.createOscillator(), vibrato = audioContext.createOscillator();
        const depth = audioContext.createGain(), envelope = audioContext.createGain(), filter = audioContext.createBiquadFilter();
        const now = audioContext.currentTime;
        voice.type = 'sawtooth'; voice.frequency.value = 155 + Math.random() * 25;
        vibrato.frequency.value = 9; depth.gain.value = 9;
        vibrato.connect(depth).connect(voice.frequency);
        filter.type = 'lowpass'; filter.frequency.value = 750; filter.Q.value = .6;
        envelope.gain.setValueAtTime(0, now);
        envelope.gain.linearRampToValueAtTime(.025, now + .14);
        envelope.gain.linearRampToValueAtTime(.014, now + .5);
        envelope.gain.linearRampToValueAtTime(0, now + .85);
        voice.connect(filter).connect(envelope).connect(audioContext.destination);
        voices.add(voice); voices.add(vibrato);
        voice.onended = () => { voices.delete(voice); voice.disconnect(); filter.disconnect(); envelope.disconnect(); };
        vibrato.onended = () => { voices.delete(vibrato); vibrato.disconnect(); depth.disconnect(); };
        voice.start(); vibrato.start(); voice.stop(now + .9); vibrato.stop(now + .9);
    };
    const scheduleMeadow = () => {
        clearTimeout(meadowTimer);
        if (!meadowVisible || document.hidden) return;
        meadowTimer = setTimeout(() => {
            if (!meadowVisible || document.hidden) return;
            const sheep = all('[data-sheep]');
            if (motionEnabled && !reducedMotion.matches && !one('.is-celebrating') && sheep.length) {
                stopGrazing();
                sheep[Math.floor(Math.random() * sheep.length)].classList.add('is-grazing');
                grazingTimer = setTimeout(stopGrazing, 1900);
            }
            if (ambienceEnabled && Date.now() >= nextBleat) {
                bleat();
                nextBleat = Date.now() + 18000 + Math.random() * 12000;
            }
            scheduleMeadow();
        }, 8000 + Math.random() * 6000);
    };
    if (ambienceButton) {
        ambienceButton.disabled = !AudioContextClass;
        ambienceButton.addEventListener('click', async () => {
            if (ambienceEnabled || ambienceButton.getAttribute('aria-busy') === 'true') { stopAmbience(); return; }
            const request = ++ambienceRequest;
            ambienceButton.setAttribute('aria-busy', 'true');
            try {
                audioContext ||= new AudioContextClass();
                await audioContext.resume();
                if (request !== ambienceRequest || document.hidden) return;
                ambienceEnabled = true;
                nextBleat = Date.now() + 18000;
                ambienceButton.setAttribute('aria-pressed', 'true');
                ambienceButton.textContent = 'إيقاف أصوات الخراف';
            } catch { stopAmbience(); reportAudio('تعذّر تشغيل أصوات الخراف. جرّب تاني.'); }
            finally { ambienceButton.removeAttribute('aria-busy'); }
        });
        new IntersectionObserver(entries => {
            meadowVisible = entries[0].isIntersecting;
            if (!meadowVisible) { stopGrazing(); stopAmbience(); }
            scheduleMeadow();
        }).observe(one('.el-numbers__pasture'));
    }
    const pauseMeadow = () => { stopAmbience(); stopGrazing(); clearTimeout(meadowTimer); };
    document.addEventListener('visibilitychange', () => { if (document.hidden) pauseMeadow(); else scheduleMeadow(); });
    window.addEventListener('pagehide', pauseMeadow);
    const playRecording = async (url, button) => {
        stopSounds();
        if (!url || document.hidden) return;
        const request = recordingRequest;
        recordingPlayer ||= new window.Audio();
        recordingPlayer.preload = 'none';
        recordingPlayer.src = url;
        if (button) button.setAttribute('aria-busy', 'true');
        const finish = () => {
            if (request !== recordingRequest) return;
            if (button) button.removeAttribute('aria-busy');
        };
        recordingPlayer.onended = finish;
        recordingPlayer.onerror = () => {
            if (request !== recordingRequest) return;
            finish();
            reportAudio('تعذّر تشغيل الصوت. جرّب تاني.');
        };
        try { await recordingPlayer.play(); }
        catch {
            if (request !== recordingRequest) return;
            finish();
            reportAudio('تعذّر تشغيل الصوت. جرّب تاني.');
        }
    };
    all('[data-recording]').forEach(button => {
        button.hidden = false;
        button.addEventListener('click', () => playRecording(button.dataset.recording, button));
    });
    const playSound = async () => {
        if (!soundEnabled || document.hidden || !AudioContextClass) return;
        const request = soundRequest;
        try { audioContext ||= new AudioContextClass(); await audioContext.resume(); } catch { return; }
        if (!soundEnabled || request !== soundRequest || document.hidden || audioContext.state !== 'running') return;
        stopSounds();
        const notes = [523.25, 659.25, 783.99];
        notes.forEach((frequency, index) => {
            const oscillator = audioContext.createOscillator();
            const gain = audioContext.createGain();
            const start = audioContext.currentTime + index * .13;
            oscillator.type = 'sine';
            oscillator.frequency.value = frequency;
            gain.gain.setValueAtTime(0, start);
            gain.gain.linearRampToValueAtTime(.055, start + .012);
            gain.gain.exponentialRampToValueAtTime(.001, start + .16);
            oscillator.connect(gain).connect(audioContext.destination);
            voices.add(oscillator);
            oscillator.onended = () => { voices.delete(oscillator); oscillator.disconnect(); gain.disconnect(); };
            oscillator.start(start);
            oscillator.stop(start + .18);
        });
    };
    const pasture = one('.el-numbers__pasture');
    let celebrationTimer;
    const celebrate = (withSound = true) => {
        clearTimeout(celebrationTimer);
        pasture.classList.remove('is-celebrating');
        void pasture.offsetWidth;
        pasture.classList.add('is-celebrating');
        celebrationTimer = setTimeout(() => pasture.classList.remove('is-celebrating'), 1400);
        if (withSound) playSound();
    };
    one('[data-celebrate]').addEventListener('click', () => celebrate());
    const updateTotal = () => {
        one('[data-total]').textContent = String(counted);
        one('[data-total-label]').textContent = `عدّينا ${ar(counted)} من ${ar(herd)}`;
    };
    const showNumber = number => {
        const entry = numbers.get(number);
        one('[data-count-empty]').hidden = true;
        one('[data-count-card]').hidden = false;
        one('[data-current-number]').textContent = ar(number);
        one('[data-current-symbol]').textContent = entry.symbol;
        one('[data-current-word]').textContent = entry.word;
        one('[data-current-pronunciation]').textContent = entry.pronunciation;
        one('[data-pocket-label]').textContent = `${ar(number)} · ${entry.pronunciation}`;
        one('[data-pocket-word]').textContent = `${entry.symbol} · ${entry.word}`;
    };
    function startHerd(number) {
        clearTimeout(celebrationTimer);
        stopSounds();
        stopGrazing();
        pasture.classList.remove('is-celebrating');
        one('[data-celebrate]').hidden = true;
        herd = number;
        counted = 0;
        flock.replaceChildren();
        for (let i = 0; i < herd; i++) {
            const sheep = one('[data-sheep-template]').content.firstElementChild.cloneNode(true);
            sheep.dataset.sheep = String(i + 1);
            sheep.setAttribute('aria-label', `خروف ${ar(i + 1)}، لسه ما عدّيناهوش`);
            flock.append(sheep);
        }
        all('[data-herd]').forEach(button => button.setAttribute('aria-pressed', String(Number(button.dataset.herd) === herd)));
        one('[data-herd-label]').textContent = `جولة ${ar(herd)}`;
        one('[data-count-card]').hidden = true;
        one('[data-count-empty]').hidden = false;
        one('[data-next]').hidden = true;
        one('[data-pocket-label]').textContent = 'ابدأ بأول خروف';
        one('[data-pocket-word]').textContent = '';
        status.textContent = '';
        updateTotal();
    }
    flock.addEventListener('click', event => {
        const sheep = event.target.closest('[data-sheep]');
        if (!sheep || !flock.contains(sheep)) return;
        stopGrazing();
        let assigned = Number(sheep.dataset.counted);
        const fresh = !assigned;
        if (fresh) {
            assigned = ++counted;
            sheep.dataset.counted = String(assigned);
            sheep.querySelector('[data-sheep-number]').hidden = false;
            sheep.querySelector('[data-sheep-number]').textContent = ar(assigned);
            sheep.setAttribute('aria-label', `خروف عدّيناه، رقمه ${ar(assigned)}. المسه تاني لمراجعة الرقم`);
            updateTotal();
        }
        all('[data-sheep]').forEach(button => button.setAttribute('aria-pressed', String(button === sheep)));
        // Re-trigger one finite hop, including when revisiting an already counted sheep.
        sheep.classList.remove('is-playing');
        void sheep.offsetWidth;
        sheep.classList.add('is-playing');
        showNumber(assigned);
        if (fresh && counted === herd) {
            one('[data-celebrate]').hidden = false;
            celebrate(false);
            rememberRound(herd);
            status.textContent = `برافو! عدّينا ${ar(herd)}. كل خروف مرة واحدة.`;
            one('[data-next]').hidden = herd === 10;
        } else {
            status.textContent = `${fresh ? 'عدّينا' : 'بنراجع'} ${ar(assigned)}: ${numbers.get(assigned).pronunciation}. المجموع ${ar(counted)} من ${ar(herd)}.`;
        }
        if (soundEnabled) playRecording(numbers.get(assigned).recording);
    });
    all('[data-herd]').forEach(button => button.addEventListener('click', () => startHerd(Number(button.dataset.herd))));
    one('[data-recount]').addEventListener('click', () => startHerd(herd));
    one('[data-next]').addEventListener('click', () => {
        if (herd >= 10) return;
        startHerd(herd + 1);
        flock.querySelector('[data-sheep]').focus();
    });

    let matchRound = 0, selected = null, dragging = null;
    const matchStatus = one('[data-match-status]');
    const clearSelection = () => {
        if (selected) selected.setAttribute('aria-pressed', 'false');
        selected = null;
    };
    const activeMatch = () => one(`[data-match-round="${matchRound}"]`);
    const match = (first, second) => {
        if (!first || !second || first === second || first.dataset.matched || second.dataset.matched) return;
        if (!activeMatch().contains(first) || !activeMatch().contains(second)) return;
        if (first.dataset.side === second.dataset.side) { clearSelection(); selected = second; second.setAttribute('aria-pressed', 'true'); return; }
        clearSelection();
        if (first.dataset.pair === second.dataset.pair) {
            for (const button of [first, second]) {
                button.dataset.matched = 'true';
                button.setAttribute('aria-disabled', 'true');
                button.setAttribute('aria-pressed', 'false');
                button.draggable = false;
            }
            matchStatus.textContent = 'صح! العدد وصيغته مع بعض. شاطر!';
        } else matchStatus.textContent = 'جرّب تاني. بص على بطاقة العدد فوق واقرأ صيغته المذكرة.';
    };
    all('[data-pair]').forEach(button => {
        button.draggable = true;
        button.addEventListener('click', () => {
            if (button.dataset.matched) return;
            if (selected === button) { clearSelection(); return; }
            if (selected) match(selected, button);
            else { selected = button; button.setAttribute('aria-pressed', 'true'); }
        });
        button.addEventListener('dragstart', event => {
            if (button.dataset.matched) { event.preventDefault(); return; }
            dragging = button;
            event.dataTransfer.setData('text/plain', button.dataset.pair);
            event.dataTransfer.effectAllowed = 'move';
        });
        button.addEventListener('dragover', event => { if (dragging && !button.dataset.matched) event.preventDefault(); });
        button.addEventListener('drop', event => { event.preventDefault(); match(dragging, button); dragging = null; });
        button.addEventListener('dragend', () => { dragging = null; });
    });
    function showMatch(round) {
        clearSelection(); dragging = null; matchRound = round;
        all('[data-match-round]').forEach(panel => { panel.hidden = Number(panel.dataset.matchRound) !== round; });
        all('[data-match-nav]').forEach(button => button.setAttribute('aria-pressed', String(Number(button.dataset.matchNav) === round)));
        matchStatus.textContent = '';
    }
    all('[data-match-nav]').forEach(button => button.addEventListener('click', () => showMatch(Number(button.dataset.matchNav))));
    one('[data-match-reset]').addEventListener('click', () => {
        clearSelection(); dragging = null;
        activeMatch().querySelectorAll('[data-pair]').forEach(button => {
            delete button.dataset.matched;
            button.removeAttribute('aria-disabled');
            button.setAttribute('aria-pressed', 'false');
            button.draggable = true;
        });
        matchStatus.textContent = 'نجرّب نوصلهم تاني.';
    });
    all('[data-question]').forEach(question => question.addEventListener('click', event => {
        const choice = event.target.closest('[data-choice]');
        if (!choice) return;
        question.querySelectorAll('[data-choice]').forEach(button => {
            button.setAttribute('aria-pressed', String(button === choice));
            delete button.dataset.correct;
        });
        const correct = choice.dataset.answer === 'true';
        if (correct) choice.dataset.correct = 'true';
        question.querySelector('[role="status"]').textContent = correct
            ? `صح! العدد ${ar(Number(question.dataset.question))}. برافو!`
            : 'جرّب تاني. عدّ الخراف واحدة واحدة، وخلي بالك ما تعدّش نفس الخروف مرتين.';
    }));
    showGroups();
    startHerd(10);
    showMatch(0);
    one('[data-counting]').hidden = false;
    one('[data-practice]').hidden = false;
})();
