(() => {
    'use strict';
    const root = document.querySelector('[data-elearning-activity="pronouns"]');
    if (!root || root.dataset.enhanced) return;
    root.dataset.enhanced = 'true';
    const key = 'el-pronouns-progress-v1';
    const stops = [...root.querySelectorAll('[data-stop]')];
    const links = [...root.querySelectorAll('[data-stop-link]')];
    const questions = [...root.querySelectorAll('[data-mcq]')];
    const stopIds = stops.map(node => node.dataset.stop);
    const questionIds = questions.map(node => node.dataset.mcq);
    const visited = new Set();
    const correct = new Set();
    try {
        const saved = JSON.parse(localStorage.getItem(key));
        if (saved && Array.isArray(saved.visited)) saved.visited.filter(id => stopIds.includes(id)).forEach(id => visited.add(id));
        if (saved && Array.isArray(saved.correct)) saved.correct.filter(id => questionIds.includes(id)).forEach(id => correct.add(id));
    } catch { /* Invalid or unavailable storage never blocks practice. */ }
    function save() {
        try { localStorage.setItem(key, JSON.stringify({visited: [...visited], correct: [...correct]})); }
        catch { /* Storage is optional; practice remains available. */ }
    }
    const digits = new Intl.NumberFormat('ar-EG');
    let index = 0;
    function select(next, focus = false) {
        index = Math.max(0, Math.min(next, stops.length - 1));
        const id = stopIds[index];
        visited.add(id);
        stops.forEach((stop, i) => { stop.hidden = i !== index; });
        links.forEach(link => {
            if (link.dataset.stopLink === id) link.setAttribute('aria-current', 'step');
            else link.removeAttribute('aria-current');
            link.dataset.visited = String(visited.has(link.dataset.stopLink));
        });
        root.querySelector('[data-stop-prev]').disabled = index === 0;
        root.querySelector('[data-stop-next]').disabled = index === stops.length - 1;
        root.querySelector('[data-stop-status]').textContent = `${digits.format(index + 1)} من ${digits.format(stops.length)}`;
        save();
        if (focus) stops[index].querySelector('h4').focus({preventScroll: true});
    }
    links.forEach((link, i) => {
        link.addEventListener('click', event => { event.preventDefault(); select(i); });
        link.addEventListener('keydown', event => {
            let next;
            if (event.key === 'Home') next = 0;
            if (event.key === 'End') next = links.length - 1;
            if (event.key === 'ArrowLeft') next = (i + 1) % links.length;
            if (event.key === 'ArrowRight') next = (i - 1 + links.length) % links.length;
            if (next === undefined) return;
            event.preventDefault(); select(next); links[next].focus();
        });
    });
    root.querySelector('[data-stop-prev]').addEventListener('click', () => select(index - 1, true));
    root.querySelector('[data-stop-next]').addEventListener('click', () => select(index + 1, true));
    root.querySelector('[data-tour-controls]').hidden = false;
    select(0);
    questions.forEach(question => {
        const feedback = question.querySelector('[data-feedback]');
        question.querySelectorAll('[data-answer]').forEach(button => {
            button.addEventListener('click', () => {
                question.querySelectorAll('[data-answer]').forEach(answer => { delete answer.dataset.evaluated; answer.setAttribute('aria-pressed', 'false'); });
                const isCorrect = button.dataset.answer === 'correct';
                window.ElearningExerciseFeedback?.play(question, isCorrect ? 'correct' : 'wrong');
                button.dataset.evaluated = isCorrect ? 'correct' : 'wrong';
                button.setAttribute('aria-pressed', 'true');
                const explanation = `${isCorrect ? 'صحيح! ' : 'جرّب مرة أخرى. '}${question.dataset.explanation}`;
                feedback.replaceChildren();
                for (const part of explanation.split(/([\u2c80-\u2cff\u03e2-\u03ef][\u2c80-\u2cff\u03e2-\u03ef\u0300-\u036f]*)/u)) {
                    if (/[\u2c80-\u2cff\u03e2-\u03ef]/u.test(part)) {
                        const word = document.createElement('span');
                        word.lang = 'cop'; word.dir = 'ltr'; word.className = 'el-pronouns__inline-coptic'; word.textContent = part;
                        feedback.append(word);
                    } else feedback.append(document.createTextNode(part));
                }
                if (isCorrect) correct.add(question.dataset.mcq);
                save();
            });
            button.setAttribute('aria-pressed', 'false');
        });
    });
    const reset = root.querySelector('[data-reset]');
    reset.hidden = false;
    reset.addEventListener('click', () => {
        correct.clear();
        questions.forEach(question => {
            question.querySelector('[data-feedback]').textContent = '';
            question.querySelectorAll('[data-answer]').forEach(button => { delete button.dataset.evaluated; button.setAttribute('aria-pressed', 'false'); });
        });
        save(); questions[0].querySelector('button').focus();
    });
    // Embed the fixed reference video immediately, without autoplay. The canonical
    // fragment stays inert and cannot provide an executable iframe URL.
    const frame = document.createElement('iframe');
    frame.src = 'https://www.youtube.com/embed/0vm8esa9gHs';
    frame.title = 'الضمائر الشخصية المنفصلة — جورج مجدي';
    frame.allow = 'encrypted-media; picture-in-picture; fullscreen';
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    frame.allowFullscreen = true;
    frame.className = 'el-pronouns__video';
    root.querySelector('[data-video-slot]').replaceChildren(frame);
    root.querySelectorAll('img').forEach(img => {
        const fallback = () => {
            if (img.dataset.failed) return;
            img.dataset.failed = 'true'; img.hidden = true;
            const message = document.createElement('p');
            message.className = 'small text-body-secondary';
            message.textContent = `تعذّر عرض الصورة: ${img.alt}. يمكنك متابعة العبارة والتدريب.`;
            img.after(message);
        };
        img.addEventListener('error', fallback);
        if (img.complete && !img.naturalWidth) fallback();
    });
})();
