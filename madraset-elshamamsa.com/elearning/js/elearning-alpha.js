(function () {
    'use strict';
    function init(root) {
        if (root.dataset.alphaReady) return;
        root.dataset.alphaReady = 'true';
        const steps = Array.from(root.querySelectorAll('[data-alpha-step]'));
        const next = root.querySelector('[data-alpha-next]');
        const back = root.querySelector('[data-alpha-back]');
        const replay = root.querySelector('[data-alpha-replay]');
        const matches = Array.from(root.querySelectorAll('[data-alpha-match]'));
        const letters = Array.from(root.querySelectorAll('[data-alpha-letter]'));
        const matchFeedback = root.querySelector('[data-alpha-feedback="match"]');
        const huntFeedback = root.querySelector('[data-alpha-feedback="hunt"]');
        const labels = ['نتقابل', 'نوصل', 'ندوّر', 'نرسم', 'نفهم', 'نعلّم'];
        const numbers = ['١', '٢', '٣', '٤', '٥', '٦'];
        let step = 0;
        let matched = false;
        const found = new Set();
        function render(focus) {
            steps.forEach((panel, index) => { panel.hidden = index !== step; });
            const blocked = (step === 1 && !matched) || (step === 2 && found.size !== 2);
            next.disabled = blocked;
            next.hidden = step === 5;
            next.textContent = step === 0 ? 'يلا نكتشف' : 'نكمل مع بعض';
            back.hidden = step === 0;
            replay.hidden = step !== 5;
            root.querySelector('[data-alpha-nav-hint]').textContent = blocked
                ? (step === 1 ? 'اختار ألفا الصغير علشان نكمل.' : 'نلاقي حرفَي ألفا علشان نكمل.') : '';
            root.querySelector('[data-alpha-position]').textContent = numbers[step] + ' من ٦ · ' + labels[step];
            root.querySelector('[data-alpha-progress]').value = step + 1;
            if (focus) steps[step].querySelector('h3').focus({ preventScroll: false });
        }
        matches.forEach(button => {
            button.disabled = false;
            button.setAttribute('aria-pressed', 'false');
            button.addEventListener('click', () => {
                window.ElearningExerciseFeedback?.play(button, button.dataset.alphaMatch === 'true' ? 'correct' : 'wrong');
                if (button.dataset.alphaMatch === 'true') {
                    matched = true;
                    button.setAttribute('aria-pressed', 'true');
                    matchFeedback.textContent = 'أيوه! ده ألفا الصغير ⲁ، وصاحبه الكبير Ⲁ.';
                } else {
                    matchFeedback.textContent = matched ? 'إنت لقيت ألفا! هو الحرف اللي اتلوّن.' : 'نجرب تاني؟ دوّر على الشكل ده: ⲁ. خد وقتك.';
                }
                render(false);
            });
        });
        letters.forEach(button => {
            button.disabled = false;
            button.setAttribute('aria-pressed', 'false');
            button.addEventListener('click', () => {
                if (button.dataset.alphaLetter !== 'true') {
                    if (found.size < 2) window.ElearningExerciseFeedback?.play(button, 'wrong');
                    huntFeedback.textContent = found.size === 2 ? 'إنت لقيت الاتنين! ألفا في أول الكلمة وآخرها.' : 'ده حرف تاني. بصّ على شكل ألفا ⲁ وجرّب كمان مرة.';
                    return;
                }
                if (found.has(button)) return;
                found.add(button);
                window.ElearningExerciseFeedback?.play(button, found.size === 2 ? 'complete' : 'correct');
                button.setAttribute('aria-pressed', 'true');
                huntFeedback.textContent = found.size === 2 ? 'لقيت الاتنين! ألفا في أول الكلمة وآخرها.' : 'لقيت واحد! فاضل ألفا كمان. دوّر في الطرف التاني.';
                render(false);
            });
        });
        next.addEventListener('click', () => { if (!next.disabled && step < 5) { step++; render(true); } });
        back.addEventListener('click', () => { if (step > 0) { step--; render(true); } });
        replay.addEventListener('click', () => {
            step = 0;
            matched = false;
            found.clear();
            [...matches, ...letters].forEach(button => button.setAttribute('aria-pressed', 'false'));
            matchFeedback.textContent = 'خد وقتك… بصّ على شكل الحرف.';
            huntFeedback.textContent = 'لسه بندوّر على ألفا…';
            render(true);
        });
        root.querySelectorAll('[data-alpha-controls]').forEach(control => { control.hidden = false; });
        render(false);
    }
    function start() { document.querySelectorAll('[data-elearning-activity="alpha"]').forEach(init); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
}());
