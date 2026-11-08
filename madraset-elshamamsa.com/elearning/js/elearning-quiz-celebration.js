(function () {
    'use strict';

    const active = new WeakMap();
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function clear(host) {
        const animation = active.get(host);
        if (!animation) return;
        clearTimeout(animation.timer);
        animation.overlay.remove();
        active.delete(host);
    }

    function play(host) {
        clear(host);
        if (reducedMotion.matches || document.hidden || host.closest('[hidden]') || !host.getClientRects().length) return;

        const overlay = document.createElement('div');
        overlay.className = 'el-quiz-confetti';
        overlay.setAttribute('aria-hidden', 'true');
        for (let index = 0; index < 54; index++) {
            const particle = document.createElement('span');
            particle.style.setProperty('--x', `${(index % 9 + .5) * 100 / 9}%`);
            particle.style.setProperty('--y', `${Math.floor(index / 9) * 9}%`);
            particle.style.setProperty('--dx', `${(index % 5 - 2) * 20}px`);
            overlay.append(particle);
        }
        host.append(overlay);
        active.set(host, {overlay, timer: setTimeout(() => clear(host), 3000)});
    }

    window.ElearningQuizCelebration = {
        clear, play,
        saved(host, result) {
            if (result.replayed === false && Number(result.score_percentage) === 100) play(host);
        },
    };
})();
