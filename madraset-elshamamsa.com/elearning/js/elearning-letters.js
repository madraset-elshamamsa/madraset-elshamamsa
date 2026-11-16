(function () {
    'use strict';
    const storageKey = 'el-letters-session-v1';
    // Stable across asset releases; only completed tours persist between visits.
    const completionKey = 'el-letters-completed-v1';
    function initTracing(panel) {
        const canvas = panel.querySelector('canvas');
        if (canvas.dataset.ready) return;
        const context = canvas.getContext('2d');
        if (!context) return;
        const ink = document.createElement('canvas');
        ink.width = 360; ink.height = 300;
        const pen = ink.getContext('2d');
        const guide = document.createElement('canvas');
        guide.width = 360; guide.height = 300;
        const model = guide.getContext('2d');
        const feedback = panel.querySelector('[data-trace-feedback]');
        const forms = Array.from(panel.querySelectorAll('[data-trace-form]'));
        let glyph = forms[0].dataset.traceForm;
        let pointer = null;
        let last = null;
        let length = 0;
        let marks = 0;
        function paint() {
            context.clearRect(0, 0, 360, 300);
            context.drawImage(guide, 0, 0);
            context.drawImage(ink, 0, 0);
        }
        function clear() {
            pointer = null; last = null; length = 0; marks = 0;
            pen.clearRect(0, 0, 360, 300);
            feedback.textContent = 'امشِ فوق الشكل الفاتح، وخد وقتك.';
            delete feedback.dataset.result;
            paint();
        }
        function setGuide() {
            const family = getComputedStyle(forms[0].querySelector('bdi')).fontFamily;
            model.clearRect(0, 0, 360, 300);
            model.font = '220px ' + family;
            model.textAlign = 'center'; model.textBaseline = 'alphabetic';
            const metrics = model.measureText(glyph);
            const ascent = metrics.actualBoundingBoxAscent || 160;
            const descent = metrics.actualBoundingBoxDescent || 0;
            model.fillStyle = '#92758a';
            model.fillText(glyph, 180, 150 + (ascent - descent) / 2);
            clear();
        }
        function point(event) {
            const box = canvas.getBoundingClientRect();
            return { x: (event.clientX - box.left) * 360 / box.width, y: (event.clientY - box.top) * 300 / box.height };
        }
        function draw(a, b) {
            pen.strokeStyle = '#245c99'; pen.fillStyle = '#245c99';
            pen.lineWidth = 14; pen.lineCap = 'round'; pen.lineJoin = 'round';
            pen.beginPath(); pen.moveTo(a.x, a.y); pen.lineTo(b.x, b.y); pen.stroke();
            pen.beginPath(); pen.arc(b.x, b.y, 7, 0, Math.PI * 2); pen.fill();
            length += Math.hypot(b.x - a.x, b.y - a.y); marks++;
            delete feedback.dataset.result;
            paint();
        }
        canvas.addEventListener('pointerdown', event => {
            if (pointer !== null || (event.pointerType === 'mouse' && event.button !== 0)) return;
            event.preventDefault(); pointer = event.pointerId; last = point(event);
            try { canvas.setPointerCapture(pointer); } catch (_) { /* Synthetic events / older browsers. */ }
            draw(last, last);
        });
        canvas.addEventListener('pointermove', event => {
            if (pointer !== event.pointerId || !last) return;
            event.preventDefault();
            const current = point(event); draw(last, current); last = current;
        });
        function end(event) {
            if (pointer !== event.pointerId) return;
            if (canvas.hasPointerCapture(pointer)) canvas.releasePointerCapture(pointer);
            pointer = null; last = null;
        }
        canvas.addEventListener('pointerup', end);
        canvas.addEventListener('pointercancel', end);
        canvas.addEventListener('lostpointercapture', end);
        forms.forEach(button => button.addEventListener('click', () => {
            glyph = button.dataset.traceForm;
            forms.forEach(form => form.setAttribute('aria-pressed', String(form === button)));
            setGuide();
        }));
        panel.querySelector('[data-trace-clear]').addEventListener('click', clear);
        panel.querySelector('[data-trace-check]').addEventListener('click', () => {
            if (!marks) {
                feedback.dataset.result = 'empty';
                feedback.textContent = 'لسه ما رسمناش. نجرب نمشي فوق الحرف؟';
                return;
            }
            // Compare shape coverage and proximity at quarter resolution, with a
            // generous 12px tolerance. This is encouragement, not handwriting assessment.
            const small = document.createElement('canvas'); small.width = 90; small.height = 75;
            const ctx = small.getContext('2d', { willReadFrequently: true });
            function mask(image) {
                ctx.clearRect(0, 0, 90, 75); ctx.drawImage(image, 0, 0, 90, 75);
                const pixels = ctx.getImageData(0, 0, 90, 75).data;
                return Array.from({ length: 6750 }, (_, i) => pixels[i * 4 + 3] > 40);
            }
            const target = mask(guide), drawn = mask(ink);
            function nearby(mask, index, radius) {
                const x = index % 90, y = Math.floor(index / 90);
                for (let dy = -radius; dy <= radius; dy++) for (let dx = -radius; dx <= radius; dx++) {
                    if (x + dx >= 0 && x + dx < 90 && y + dy >= 0 && y + dy < 75 && mask[(y + dy) * 90 + x + dx]) return true;
                }
                return false;
            }
            let totalTarget = 0, covered = 0, totalInk = 0, near = 0;
            target.forEach((pixel, i) => { if (pixel) { totalTarget++; if (nearby(drawn, i, 2)) covered++; } });
            drawn.forEach((pixel, i) => { if (pixel) { totalInk++; if (nearby(target, i, 3)) near++; } });
            const coverage = covered / Math.max(1, totalTarget);
            const precision = near / Math.max(1, totalInk);
            const close = coverage >= .65 && precision >= .65 && totalInk < totalTarget * 4 && length < 4000;
            feedback.dataset.result = close ? 'close' : 'try';
            window.ElearningExerciseFeedback?.play(panel, close ? 'correct' : 'wrong');
            feedback.textContent = close ? 'رسمتك قريبة من الحرف! برافو، جرّب تقوله وإنت بترسمه.'
                : precision < .65 || length >= 4000 ? 'نقرّب من الحرف الفاتح أكتر؟ ارسم براحة، خط بخط.'
                    : 'بداية جميلة! لسه فيه أجزاء فاتحة نقدر نمشي عليها.';
        });
        setGuide();
        canvas.dataset.ready = 'true';
    }
    function init(root) {
        if (root.dataset.lettersReady) return;
        const home = root.querySelector('[data-letters-home]');
        const details = Array.from(root.querySelectorAll('[data-letter]'));
        const tiles = Array.from(root.querySelectorAll('[data-letter-link]'));
        const states = Object.create(null);
        function readCompleted() {
            try {
                const value = JSON.parse(localStorage.getItem(completionKey));
                return new Set(Array.isArray(value) ? value.filter(id => typeof id === 'string' && details.some(detail => detail.dataset.letter === id)) : []);
            } catch (_) { return new Set(); }
        }
        const completed = readCompleted();
        let saved = {};
        try { saved = JSON.parse(sessionStorage.getItem(storageKey)) || {}; } catch (_) { /* Optional tab-local memory. */ }
        let homeScroll = Number.isFinite(saved.homeScroll) ? saved.homeScroll : 0;
        let lastLetter = typeof saved.lastLetter === 'string' ? saved.lastLetter : '';
        let active = null;
        let transition = null;
        let introTimer = null;
        function animateHome() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            home.classList.remove('el-letters__home-enter');
            void home.offsetWidth;
            home.classList.add('el-letters__home-enter');
            clearTimeout(introTimer);
            // Stop automatically; reading and choosing never compete with a loop.
            introTimer = setTimeout(() => home.classList.remove('el-letters__home-enter'), 4200);
        }
        const animateButton = root.querySelector('[data-animate-home]');
        animateButton.hidden = false;
        animateButton.addEventListener('click', animateHome);
        tiles.forEach((tile, index) => tile.style.setProperty('--letter-order', String(index % 8)));
        const numbers = new Intl.NumberFormat('ar-EG');
        details.forEach(detail => {
            const id = detail.dataset.letter;
            const previous = saved.letters && saved.letters[id] || {};
            const targets = Array.from(detail.querySelectorAll('[data-find]'));
            const found = Array.isArray(previous.found) ? previous.found.filter(index =>
                Number.isInteger(index) && targets[index] && targets[index].dataset.find === 'correct') : [];
            const state = states[id] = {
                step: Number.isInteger(previous.step) ? Math.max(0, Math.min(5, previous.step)) : 0,
                matched: previous.matched === true,
                found: new Set(found),
                completed: previous.completed === true || completed.has(id),
                visited: previous.visited === true
            };
            // Saved progress cannot bypass unfinished activities.
            if (state.step > 1 && !state.matched) state.step = 1;
            if (state.step > 2 && state.found.size !== Number(detail.dataset.expected)) state.step = 2;
            detail.querySelectorAll('[data-choice], [data-find]').forEach(button => { button.disabled = false; });
            detail.querySelectorAll('[data-controls]').forEach(control => { control.hidden = false; });
            const tracing = detail.querySelector('[data-tracing]');
            tracing.addEventListener('toggle', async () => {
                if (!tracing.open) return;
                if (document.fonts) await document.fonts.ready;
                initTracing(tracing);
            });
            detail.querySelectorAll('[data-choice]').forEach(button => button.addEventListener('click', () => {
                window.ElearningExerciseFeedback?.play(button, button.dataset.choice === 'correct' ? 'correct' : 'wrong');
                if (button.dataset.choice === 'correct') {
                    state.matched = true;
                    detail.querySelector('[data-match-feedback]').textContent = 'أيوه، لقيتها! نكمل اكتشافنا.';
                } else {
                    detail.querySelector('[data-match-feedback]').textContent = state.matched
                        ? 'الإجابة اللي لقيتها هي اللي اتلوّنت.'
                        : 'نجرب تاني؟ بصّ على الشكل، وخد وقتك.';
                }
                update(detail); save();
            }));
            targets.forEach((button, index) => button.addEventListener('click', () => {
                if (button.dataset.find !== 'correct') {
                    window.ElearningExerciseFeedback?.play(button, 'wrong');
                    detail.querySelector('[data-hunt-feedback]').textContent = 'ده حرف تاني. قارن شكله بالحرف اللي بندوّر عليه.';
                    return;
                }
                if (state.found.has(index)) return;
                state.found.add(index);
                const remaining = Number(detail.dataset.expected) - state.found.size;
                window.ElearningExerciseFeedback?.play(button, remaining === 0 ? 'complete' : 'correct');
                detail.querySelector('[data-hunt-feedback]').textContent = remaining === 0
                    ? (detail.dataset.number === 'true' ? 'عدّينا ستة! ده عدد سوو.' : 'لقيتهم كلهم! عينك بتلاحظ كويس.')
                    : `اكتشفنا ${numbers.format(state.found.size)}، وفاضل ${numbers.format(remaining)}. خد وقتك.`;
                update(detail); save();
            }));
            detail.querySelector('[data-next]').addEventListener('click', () => {
                if (!blocked(detail) && state.step < 5) {
                    state.step++;
                    if (state.step === 5 && state.matched && state.found.size === Number(detail.dataset.expected)) state.completed = true;
                    update(detail, true); save();
                }
            });
            detail.querySelector('[data-back]').addEventListener('click', () => {
                if (state.step > 0) { state.step--; update(detail, true); save(); }
            });
            detail.querySelector('[data-replay]').addEventListener('click', () => {
                state.step = 0; state.matched = false; state.found.clear();
                detail.querySelector('[data-match-feedback]').textContent = 'خد وقتك… جرّب بنفسك.';
                detail.querySelector('[data-hunt-feedback]').textContent = 'يلا نكتشف من الأول.';
                // An explored tile stays explored when practising again.
                update(detail, true); save();
            });
            detail.querySelector('[data-finish]').addEventListener('click', () => {
                if (state.step !== 5 || !state.matched || state.found.size !== Number(detail.dataset.expected)) return;
                state.completed = true; save(); navigate('');
            });
            detail.querySelector('[data-home]').addEventListener('click', event => {
                if (modifiedClick(event)) return;
                event.preventDefault(); navigate('');
            });
        });
        function save() {
            // Merge before writing so another tab's completed tours are retained.
            const completed = readCompleted();
            Object.keys(states).forEach(id => {
                if (completed.has(id)) states[id].completed = true;
                if (states[id].completed) completed.add(id);
            });
            try { localStorage.setItem(completionKey, JSON.stringify([...completed].sort())); } catch (_) { /* Storage may be blocked or full. */ }
            const letters = {};
            Object.keys(states).forEach(id => { letters[id] = { ...states[id], found: Array.from(states[id].found) }; });
            try { sessionStorage.setItem(storageKey, JSON.stringify({ letters, homeScroll, lastLetter })); } catch (_) { /* Activity works without storage. */ }
        }
        function blocked(detail) {
            const state = states[detail.dataset.letter];
            return (state.step === 1 && !state.matched) || (state.step === 2 && state.found.size !== Number(detail.dataset.expected));
        }
        function update(detail, focus) {
            const state = states[detail.dataset.letter];
            detail.querySelectorAll('[data-stage]').forEach((stage, i) => { stage.hidden = i !== state.step; });
            detail.querySelector('[data-position]').textContent = `${numbers.format(state.step + 1)} من ٦`;
            const next = detail.querySelector('[data-next]');
            next.hidden = state.step === 5; next.disabled = blocked(detail);
            next.textContent = state.step === 0 ? 'يلا نكتشف' : 'نكمل مع بعض';
            detail.querySelector('[data-back]').hidden = state.step === 0;
            detail.querySelector('[data-finish]').hidden = state.step !== 5;
            detail.querySelector('[data-nav-hint]').textContent = blocked(detail) ? 'نكمّل النشاط ده الأول. ممكن نجرّب كذا مرة!' : '';
            detail.querySelectorAll('[data-choice]').forEach(button => button.setAttribute('aria-pressed', String(state.matched && button.dataset.choice === 'correct')));
            detail.querySelectorAll('[data-find]').forEach((button, i) => button.setAttribute('aria-pressed', String(state.found.has(i))));
            if (focus) detail.querySelector(`[data-stage="${state.step}"] h3`).focus();
        }
        function updateHome() {
            tiles.forEach(tile => {
                const state = states[tile.dataset.letterLink];
                tile.dataset.explored = String(state.completed);
                tile.querySelector('[data-tile-status]').textContent = state.completed ? '✓ اكتشفناه' : state.visited ? 'نكمل جولتنا' : 'نكتشفه سوا';
            });
            const count = Object.values(states).filter(state => state.completed).length;
            root.querySelector('[data-session-summary]').textContent = count
                ? `اكتشفنا ${numbers.format(count)} من ٣٢ على المتصفح ده` : '٣٢ اكتشاف مستنيينك';
        }
        function show(id, focus = true) {
            const target = details.find(detail => detail.dataset.letter === id);
            active = target || null;
            home.hidden = Boolean(target);
            details.forEach(detail => { detail.hidden = detail !== target; });
            if (target) {
                lastLetter = id;
                states[id].visited = true;
                update(target, focus);
            } else {
                updateHome();
                animateHome();
                if (focus) {
                    window.scrollTo(0, homeScroll);
                    const tile = tiles.find(tile => tile.dataset.letterLink === lastLetter);
                    (tile || home.querySelector('h2')).focus({ preventScroll: true });
                }
            }
            transitionNames();
            save();
        }
        function transitionNames() {
            root.querySelectorAll('.el-letters__tile-glyph, .el-letters__hero-glyph').forEach(glyph => { glyph.style.viewTransitionName = ''; });
            const tile = tiles.find(tile => tile.dataset.letterLink === lastLetter);
            const glyph = active ? (states[active.dataset.letter].step === 0 ? active.querySelector('.el-letters__hero-glyph') : null)
                : tile && tile.querySelector('.el-letters__tile-glyph');
            if (glyph) glyph.style.viewTransitionName = 'el-letter-glyph';
        }
        function animateShow(id) {
            if (transition) transition.skipTransition();
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            // Named transition animates just this activity; native Back remains functional.
            if (document.startViewTransition && !reduce) {
                transition = document.startViewTransition(() => show(id));
                transition.finished.catch(() => {}).finally(() => { transition = null; });
            } else {
                show(id);
                if (!reduce && active && active.animate) active.animate(
                    [{ opacity: 0, transform: 'scale(.98) translateY(8px)' }, { opacity: 1, transform: 'none' }],
                    { duration: 220, easing: 'ease-out' }
                );
            }
        }
        function navigate(id) {
            if (!active) homeScroll = window.scrollY;
            if (id) lastLetter = id;
            transitionNames();
            const hash = id ? '#letter-' + id : '#letters-home';
            if (window.location.hash !== hash) history.pushState(null, '', hash);
            animateShow(id);
        }
        function modifiedClick(event) { return event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0; }
        tiles.forEach(tile => tile.addEventListener('click', event => {
            if (modifiedClick(event)) return;
            event.preventDefault(); navigate(tile.dataset.letterLink);
        }));
        function readLocation(focus = true) {
            const match = /^#letter-([a-z]+)$/.exec(window.location.hash);
            show(match ? match[1] : '', focus);
        }
        root.dataset.lettersReady = 'true';
        window.addEventListener('storage', event => {
            if (event.key !== completionKey) return;
            readCompleted().forEach(id => { states[id].completed = true; });
            updateHome();
        });
        window.addEventListener('popstate', () => readLocation());
        window.addEventListener('hashchange', () => readLocation());
        readLocation(false);
    }
    function start() { document.querySelectorAll('[data-elearning-activity="letters"]').forEach(init); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
}());
