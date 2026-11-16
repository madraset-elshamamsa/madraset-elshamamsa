(() => {
    'use strict';
    const root = document.querySelector('[data-elearning-activity="coptic-greek"]');
    if (!root || root.dataset.enhanced) return;
    const stops = [...root.querySelectorAll('[data-stop]')];
    const links = [...root.querySelectorAll('[data-stop-link]')];
    const questions = [...root.querySelectorAll('[data-mcq]')];
    if (!stops.length || stops.length !== links.length || !questions.length) return;
    const key = 'el-coptic-greek-progress-v1';
    const stopIds = stops.map(node => node.dataset.stop);
    const questionIds = questions.map(node => node.dataset.mcq);
    const visited = new Set();
    const correct = new Set();
    try {
        const saved = JSON.parse(localStorage.getItem(key));
        if (saved && Array.isArray(saved.visited)) saved.visited.filter(id => stopIds.includes(id)).forEach(id => visited.add(id));
        if (saved && Array.isArray(saved.correct)) saved.correct.filter(id => questionIds.includes(id)).forEach(id => correct.add(id));
    } catch { /* Optional browser practice never blocks learning. */ }
    function save() {
        try { localStorage.setItem(key, JSON.stringify({visited: [...visited], correct: [...correct]})); }
        catch { /* Private browsing and full storage retain usable in-memory practice. */ }
    }
    let index = 0;
    function select(next, focus = false) {
        index = Math.max(0, Math.min(next, stops.length - 1));
        visited.add(stopIds[index]);
        stops.forEach((stop, i) => { stop.hidden = i !== index; });
        links.forEach((link, i) => {
            if (i === index) link.setAttribute('aria-current', 'step');
            else link.removeAttribute('aria-current');
            link.dataset.visited = String(visited.has(stopIds[i]));
        });
        root.querySelector('[data-stop-prev]').disabled = index === 0;
        root.querySelector('[data-stop-next]').disabled = index === stops.length - 1;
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
    root.querySelectorAll('[data-discover-word]').forEach(button => {
        const details = button.closest('[data-stop]').querySelector('details');
        button.addEventListener('click', () => {
            details.open = true;
            button.setAttribute('aria-expanded', 'true');
        });
        details.addEventListener('toggle', () => button.setAttribute('aria-expanded', String(details.open)));
    });

    // Feedback is text, with Coptic words isolated without accepting HTML from data.
    function feedbackText(element, message) {
        element.replaceChildren();
        for (const part of message.split(/([\u2c80-\u2cff\u03e2-\u03ef][\u2c80-\u2cff\u03e2-\u03ef\u0300-\u036f]*)/u)) {
            if (/[\u2c80-\u2cff\u03e2-\u03ef]/u.test(part)) {
                const word = document.createElement('span');
                word.className = 'el-coptic'; word.lang = 'cop'; word.dir = 'ltr'; word.textContent = part;
                element.append(word);
            } else element.append(document.createTextNode(part));
        }
    }
    questions.forEach(question => {
        const feedback = question.querySelector('[data-feedback]');
        question.querySelectorAll('[data-answer]').forEach(button => {
            button.addEventListener('click', () => {
                question.querySelectorAll('[data-answer]').forEach(answer => {
                    delete answer.dataset.evaluated;
                    answer.setAttribute('aria-pressed', 'false');
                });
                const isCorrect = button.dataset.answer === 'correct';
                window.ElearningExerciseFeedback?.play(question, isCorrect ? 'correct' : 'wrong');
                button.dataset.evaluated = isCorrect ? 'correct' : 'wrong';
                button.setAttribute('aria-pressed', 'true');
                feedbackText(feedback, `${isCorrect ? 'صحيح. ' : 'جرّب تاني. '}${question.dataset.explanation}`);
                if (isCorrect) correct.add(question.dataset.mcq);
                save();
            });
        });
    });
    const reset = root.querySelector('[data-reset]');
    reset.hidden = false;
    reset.addEventListener('click', () => {
        correct.clear();
        questions.forEach(question => {
            question.querySelector('[data-feedback]').replaceChildren();
            question.querySelectorAll('[data-answer]').forEach(answer => {
                delete answer.dataset.evaluated; answer.setAttribute('aria-pressed', 'false');
            });
        });
        save(); questions[0].querySelector('button').focus();
    });
    const frame = document.createElement('iframe');
    // A fixed first-party-reviewed reference video; fragments cannot choose iframe URLs.
    frame.src = 'https://www.youtube.com/embed/va-c2btfotc';
    frame.title = 'التفرقة بين الكلمات اليونانية والقبطية — جورج مجدي';
    frame.allow = 'encrypted-media; picture-in-picture; fullscreen';
    frame.allowFullscreen = true;
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    frame.className = 'el-cg__video';
    const videoSlot = root.querySelector('[data-video-slot]');
    // The separate reference link remains available if the external player is blocked.
    videoSlot.replaceChildren(frame);
    root.querySelectorAll('img').forEach(img => {
        const fallback = () => {
            if (img.dataset.failed) return;
            img.dataset.failed = 'true'; img.hidden = true;
            const text = document.createElement('p');
            text.className = 'small text-body-secondary';
            text.textContent = `تعذّر عرض الصورة: ${img.alt}.`;
            img.after(text);
        };
        img.addEventListener('error', fallback);
        if (img.complete && !img.naturalWidth) fallback();
    });
    root.dataset.enhanced = 'true';
    select(0);
})();
