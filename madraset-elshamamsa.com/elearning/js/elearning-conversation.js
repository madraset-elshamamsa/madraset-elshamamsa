(() => {
    'use strict';
    const root = document.querySelector('[data-elearning-activity="conversation"]');
    if (!root || root.dataset.enhanced) return;
    root.dataset.enhanced = 'true';
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    function animateCartoon(visual) {
        if (reducedMotion.matches) return;
        visual.classList.remove('is-playing');
        void visual.offsetWidth;
        visual.classList.add('is-playing');
    }
    const cartoons = root.querySelectorAll('[data-cartoon]');
    const cartoonObserver = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            animateCartoon(entry.target);
            cartoonObserver.unobserve(entry.target);
        });
    }, { threshold: 0.5 }) : null;
    cartoons.forEach(visual => {
        const replay = visual.querySelector('[data-cartoon-replay]');
        replay.hidden = reducedMotion.matches;
        replay.addEventListener('click', () => animateCartoon(visual));
        cartoonObserver?.observe(visual);
    });
    reducedMotion.addEventListener('change', () => cartoons.forEach(visual => {
        visual.classList.remove('is-playing');
        visual.querySelector('[data-cartoon-replay]').hidden = reducedMotion.matches;
    }));
    const phrases = new Map([...root.querySelectorAll('[data-phrase]')].map(node => [node.dataset.phrase, {
        node, meaning: node.querySelector('[data-meaning]').textContent.trim(),
        coptic: node.querySelector('[data-coptic]').textContent.trim(),
        pronunciation: node.querySelector('[data-pronunciation]').textContent.trim()
    }]));
    const rounds = [ ['hello', 'goodbye', 'thanks'], ['morning', 'night', 'excuse-boy', 'excuse-girl'], ['saint-boy', 'saint-girl'] ];
    const roundNames = ['أهلاً وشكراً ومع السلامة', 'صباح وليل وطلب بأدب', 'سلام للقديسين في الكنيسة'];
    const digits = new Intl.NumberFormat('ar-EG');
    const game = root.querySelector('[data-match-game]');
    const status = root.querySelector('[data-match-status]');
    let round = 0;
    let selected = null;
    let dragged = null;
    const matches = rounds.map(() => new Set()); // Exploration only; no LMS calls or shared storage.
    function clearSelection() {
        game.querySelectorAll('[aria-pressed="true"]').forEach(button => button.setAttribute('aria-pressed', 'false'));
        selected = null;
    }
    function select(button) {
        if (button.dataset.matched === 'true') return;
        if (!selected || selected.dataset.side === button.dataset.side) {
            const toggleOff = selected === button;
            clearSelection();
            if (!toggleOff) {
                selected = button;
                button.setAttribute('aria-pressed', 'true');
                status.textContent = 'دلوقتي اختار المقابل من العمود التاني.';
            }
            return;
        }
        const first = selected;
        clearSelection();
        if (first.dataset.pair !== button.dataset.pair) {
            window.ElearningExerciseFeedback?.play(button, 'wrong');
            status.textContent = 'لسه مش دول مع بعض. جرّب تاني، أو بصّ على الكلمات فوق وخد وقتك.';
            return;
        }
        matches[round].add(button.dataset.pair);
        window.ElearningExerciseFeedback?.play(button, matches[round].size === rounds[round].length ? 'complete' : 'correct');
        for (const pair of [first, button]) {
            pair.dataset.matched = 'true';
            pair.setAttribute('aria-disabled', 'true');
            pair.setAttribute('aria-label', `${pair.textContent} — اتوصلت صح`);
            pair.draggable = false;
        }
        const phrase = phrases.get(button.dataset.pair);
        status.textContent = `وصلت صح! ${phrase.pronunciation} = ${phrase.meaning}.`;
        if (matches[round].size === rounds[round].length) status.textContent += ' وصلت كل الكلمات في الجولة! ممكن تعيدها أو تختار جولة تانية.';
    }
    function renderRound(focus = false) {
        clearSelection();
        dragged = null;
        root.querySelector('[data-round-label]').textContent = `${digits.format(round + 1)} / ٣ · ${roundNames[round]}`;
        root.querySelector('[data-round-prev]').disabled = round === 0;
        root.querySelector('[data-round-next]').disabled = round === rounds.length - 1;
        for (const side of ['meaning', 'coptic']) {
            const column = root.querySelector(side === 'meaning' ? '[data-meaning-column]' : '[data-coptic-column]');
            column.replaceChildren();
            // Rotate one side so visual row alignment never supplies the answers.
            const ids = side === 'meaning' ? rounds[round] : [...rounds[round].slice(1), rounds[round][0]];
            for (const id of ids) {
                const button = document.createElement('button');
                button.className = 'btn btn-outline-primary';
                button.type = 'button';
                button.dataset.pair = id;
                button.dataset.side = side;
                button.textContent = phrases.get(id)[side];
                button.setAttribute('aria-pressed', 'false');
                button.draggable = !matches[round].has(id);
                if (side === 'coptic') { button.lang = 'cop'; button.dir = 'ltr'; }
                if (matches[round].has(id)) {
                    button.dataset.matched = 'true';
                    button.setAttribute('aria-disabled', 'true');
                    button.setAttribute('aria-label', `${button.textContent} — اتوصلت صح`);
                }
                button.addEventListener('click', () => select(button));
                button.addEventListener('dragstart', event => {
                    if (button.dataset.matched === 'true') { event.preventDefault(); return; }
                    clearSelection(); dragged = button;
                    event.dataTransfer.setData('text/plain', id);
                    event.dataTransfer.effectAllowed = 'move';
                });
                button.addEventListener('dragover', event => {
                    if (dragged && dragged.dataset.side !== side && button.dataset.matched !== 'true') {
                        event.preventDefault(); button.dataset.dragOver = 'true';
                    }
                });
                button.addEventListener('dragleave', () => delete button.dataset.dragOver);
                button.addEventListener('drop', event => {
                    event.preventDefault(); delete button.dataset.dragOver;
                    if (!dragged || dragged.dataset.side === side) return;
                    selected = dragged; select(button); dragged = null;
                });
                button.addEventListener('dragend', () => {
                    dragged = null;
                    game.querySelectorAll('[data-drag-over]').forEach(node => delete node.dataset.dragOver);
                });
                column.append(button);
            }
        }
        status.textContent = round === 2 ? 'الكلمتين دول للقديس والقديسة، وبنستخدمهم في أرباع الناقوس.' : 'اختار كلمة ومعناها… يلا نجرب!';
        if (focus) game.querySelector('[data-pair]').focus();
    }
    root.querySelector('[data-round-prev]').addEventListener('click', () => { if (round > 0) { round--; renderRound(true); } });
    root.querySelector('[data-round-next]').addEventListener('click', () => { if (round < rounds.length - 1) { round++; renderRound(true); } });
    root.querySelector('[data-match-reset]').addEventListener('click', () => { matches.forEach(set => set.clear()); round = 0; renderRound(true); });
    game.addEventListener('keydown', event => { if (event.key === 'Escape') { clearSelection(); status.textContent = 'لغينا الاختيار. اختار كلمة جديدة.'; } });
    renderRound();
    game.hidden = false;

    root.querySelectorAll('[data-scene]').forEach(scene => {
        const choices = scene.querySelector('[data-scene-choices]');
        for (const id of scene.dataset.options.split(',')) {
            const phrase = phrases.get(id);
            const button = document.createElement('button');
            button.className = 'btn btn-outline-primary';
            button.type = 'button'; button.dataset.answerId = id;
            const coptic = document.createElement('bdi');
            coptic.lang = 'cop'; coptic.dir = 'ltr'; coptic.textContent = phrase.coptic;
            const pronunciation = document.createElement('span'); pronunciation.textContent = phrase.pronunciation;
            button.append(coptic, pronunciation);
            button.addEventListener('click', () => {
                choices.querySelectorAll('[data-correct]').forEach(node => delete node.dataset.correct);
                const correct = id === scene.dataset.answer;
                window.ElearningExerciseFeedback?.play(button, correct ? 'correct' : 'wrong');
                if (correct) button.dataset.correct = 'true';
                scene.querySelector('[role="status"]').textContent = correct
                    ? `بالظبط! ${phrase.pronunciation} = ${phrase.meaning}.`
                    : 'جرّب تاني. فكّر في اللي عايز تقوله، وممكن تفتح التلميح.';
            });
            choices.append(button);
        }
    });

    // Recordings are optional native <audio controls src="…"> children of a phrase.
    // With no supplied recording there is no countdown, dead button, or request.
    let timer;
    let activeAudio = null;
    let audioStatus = null;
    function stopAudio() {
        clearTimeout(timer);
        if (activeAudio) { activeAudio.pause(); activeAudio.currentTime = 0; }
        if (audioStatus) audioStatus.textContent = '';
        activeAudio = null; audioStatus = null;
    }
    for (const { node } of phrases.values()) {
        const audio = node.querySelector('audio[src]');
        if (!audio || !audio.getAttribute('src').trim()) continue;
        audio.controls = true; audio.preload = 'none';
        const tools = document.createElement('div'); tools.dataset.audioTools = '';
        const start = document.createElement('button'); start.type = 'button'; start.dataset.audioStart = ''; start.textContent = 'تعالوا نقولها… ١، ٢، ٣!';
        const stop = document.createElement('button'); stop.type = 'button'; stop.textContent = 'نوقف الصوت';
        tools.className = 'd-flex flex-wrap gap-2';
        start.className = 'btn btn-outline-primary';
        stop.className = 'btn btn-outline-secondary';
        const feedback = document.createElement('p'); feedback.setAttribute('role', 'status'); feedback.setAttribute('aria-live', 'polite');
        tools.append(start, stop, feedback); node.append(tools);
        start.addEventListener('click', () => {
            stopAudio(); activeAudio = audio; audioStatus = feedback;
            let count = 1;
            const tick = () => {
                if (activeAudio !== audio) return;
                if (count <= 3) { feedback.textContent = digits.format(count++); timer = setTimeout(tick, 1000); }
                else {
                    feedback.textContent = 'يلا نقولها سوا!';
                    audio.play().catch(() => {
                        if (activeAudio !== audio) return;
                        feedback.textContent = 'اضغط تشغيل من مشغّل الصوت تحت الكلمة. وممكن نقولها بصوتنا من غير تسجيل.';
                        audio.focus();
                    });
                }
            };
            tick();
        });
        stop.addEventListener('click', stopAudio);
        audio.addEventListener('play', () => {
            if (activeAudio !== audio) { stopAudio(); activeAudio = audio; audioStatus = feedback; }
            clearTimeout(timer);
        });
        audio.addEventListener('error', () => {
            if (activeAudio === audio) stopAudio();
            feedback.textContent = 'الصوت مش متاح دلوقتي. نقدر نقرأ النطق ونقولها بصوتنا.';
        });
        audio.addEventListener('ended', () => { feedback.textContent = 'نقولها كمان مرة؟'; });
    }
    document.addEventListener('visibilitychange', () => { if (document.hidden) stopAudio(); });
    window.addEventListener('pagehide', stopAudio);
})();
