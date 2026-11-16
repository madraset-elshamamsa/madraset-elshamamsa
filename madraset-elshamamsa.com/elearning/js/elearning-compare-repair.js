(() => {
    'use strict';

    const activity = document.querySelector('[data-elearning-activity="compare-repair"]');
    if (!activity) return;

    for (const repair of activity.querySelectorAll('[data-repair]')) {
        const choices = repair.querySelectorAll('[data-repair-choice]');
        const explanation = repair.querySelector('[data-repair-explanation]');
        const retry = repair.querySelector('[data-repair-retry]');

        for (const choice of choices) {
            choice.disabled = false;
            choice.addEventListener('click', () => {
                const correct = choice.hasAttribute('data-repair-correct');
                window.ElearningExerciseFeedback?.play(repair, correct ? 'correct' : 'wrong');
                for (const button of choices) {
                    const selected = button === choice;
                    button.setAttribute('aria-pressed', String(selected));
                    button.classList.toggle('btn-success', selected && correct);
                    button.classList.toggle('btn-primary', selected && !correct);
                    button.classList.toggle('btn-outline-primary', !selected);
                }
                explanation.hidden = !correct;
                retry.hidden = correct;
            });
        }
    }
})();
