(() => {
    'use strict';

    const preview = document.querySelector('[data-elearning-activity="coptic-articles-compare"]');
    if (!preview) return;

    const reader = preview.closest('[data-el-coptic-font]');
    const fontPreference = preview.querySelector('[data-article-font-preference]');
    if (reader && fontPreference && !reader.querySelector('#el-coptic-font-select')) {
        const font = fontPreference.querySelector('[data-article-font]');
        font.value = reader.dataset.elCopticFont;
        font.addEventListener('change', () => {
            reader.dataset.elCopticFont = font.value;
        });
        fontPreference.hidden = false;
    }

    for (const repair of preview.querySelectorAll('[data-article-repair]')) {
        const choices = repair.querySelectorAll('[data-article-choice]');
        const caption = repair.querySelector('[data-caption-article]');
        const result = repair.querySelector('[data-repair-result]');
        const explanation = repair.querySelector('[data-repair-correct]');
        const retry = repair.querySelector('[data-repair-retry]');

        for (const choice of choices) {
            choice.addEventListener('click', () => {
                const article = choice.dataset.articleChoice;
                const correct = article === repair.dataset.correct;
                window.ElearningExerciseFeedback?.play(repair, correct ? 'correct' : 'wrong');
                for (const button of choices) {
                    const selected = button === choice;
                    button.setAttribute('aria-pressed', String(selected));
                    button.classList.toggle('btn-success', selected && correct);
                    button.classList.toggle('btn-primary', selected && !correct);
                    button.classList.toggle('btn-outline-primary', !selected);
                }
                caption.textContent = article;
                result.hidden = false;
                explanation.hidden = !correct;
                retry.hidden = correct;
            });
        }
    }

    for (const controls of preview.querySelectorAll('[data-article-controls]')) {
        controls.hidden = false;
    }
})();
