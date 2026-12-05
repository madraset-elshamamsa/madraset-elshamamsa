/*
 * Kids lesson journey (Taqs KG): ungraded lesson steps + "مراجعة الدرس" practice.
 * Content comes from the reviewed JSON in #el-kids-lesson-data; all text is set
 * with textContent. Sounds and confetti use the shared reader services so the
 * learner's sound setting and reduced-motion preference are respected.
 * Practice state stays in memory and never marks LMS completion.
 */
(function () {
    'use strict';

    const host = document.getElementById('el-kids-lesson');
    const dataNode = document.getElementById('el-kids-lesson-data');
    if (!host || !dataNode) return;
    const data = JSON.parse(dataNode.textContent);
    const stage = host.querySelector('[data-kids-root]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const sound = kind => window.ElearningExerciseFeedback?.play(host, kind);
    const celebrate = () => window.ElearningQuizCelebration?.play(host);
    const arabicNumber = n => Number(n).toLocaleString('ar-EG');

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }
    function rich(parent, segments) {
        segments.forEach(seg => parent.append(seg.b !== undefined ? el('strong', '', seg.b) : document.createTextNode(seg.t)));
        return parent;
    }
    function card(label) {
        const box = el('div', 'el-kids__card');
        if (label) box.append(el('span', 'el-kids__label', label));
        return box;
    }
    function photo() {
        const img = el('img', 'el-kids__photo');
        img.src = data.photo.src; img.alt = data.photo.alt; img.loading = 'lazy';
        return img;
    }

    const ICONS = {
        tower: '<svg viewBox="0 0 64 80" aria-hidden="true"><path d="M32 2v10M27 7h10" stroke="#243a51" stroke-width="3" stroke-linecap="round"/><path d="M20 26 32 12l12 14z" fill="#6d4c41"/><rect x="20" y="26" width="24" height="50" rx="2" fill="#fbf1dd" stroke="#6d4c41" stroke-width="3"/><path d="M26 46v-6a6 6 0 0 1 12 0v6z" fill="#243a51"/><path d="M28 44c0-4 1-7 4-7s4 3 4 7z" fill="#e4a11b"/><rect x="28" y="56" width="8" height="20" rx="4" fill="#6d4c41"/></svg>',
        haikal: '<svg viewBox="0 0 80 80" aria-hidden="true"><path d="M40 4v12M34 10h12" stroke="#243a51" stroke-width="3" stroke-linecap="round"/><path d="M8 76V44a32 28 0 0 1 64 0v32z" fill="#fbf1dd" stroke="#6d4c41" stroke-width="3"/><path d="M26 76V52a14 14 0 0 1 28 0v24z" fill="#c62828" opacity=".85"/><rect x="33" y="58" width="14" height="10" rx="2" fill="#e4a11b"/></svg>'
    };

    // ---------- sparkles ----------
    const sparkles = host.querySelector('.el-kids__sparkles');
    if (!reduceMotion) {
        for (let i = 0; i < 18; i++) {
            const s = el('i', '', i % 3 ? '✦' : '✧');
            s.style.left = `${(i * 37) % 100}%`;
            s.style.top = `${(i * 53) % 100}%`;
            s.style.fontSize = `${12 + (i * 7) % 22}px`;
            s.style.animationDelay = `${(i % 6) * .5}s`;
            sparkles.append(s);
        }
    }

    // ---------- step builders ----------
    const builders = {
        doors(step) {
            const box = card(step.label);
            box.append(el('p', 'el-kids__q', step.question), el('p', 'el-kids__hint', step.hint));
            const grid = el('div', 'el-kids__doors');
            step.doors.forEach(door => {
                const b = el('button', 'el-kids__door');
                b.type = 'button';
                b.insertAdjacentHTML('beforeend', ICONS[door.icon] || '');
                b.append(document.createTextNode(door.name));
                const reveal = el('span', 'el-kids__reveal', door.reveal);
                b.append(reveal);
                b.setAttribute('aria-expanded', 'false');
                b.addEventListener('click', () => {
                    if (b.classList.contains('is-open')) return;
                    b.classList.add('is-open'); b.setAttribute('aria-expanded', 'true');
                    sound('correct');
                });
                grid.append(b);
            });
            box.append(grid);
            return box;
        },
        notes(step) {
            const box = card(step.label);
            if (step.photo) box.append(photo());
            step.notes.forEach(note => box.append(rich(el('div', 'el-kids__note'), note)));
            return box;
        },
        flips(step) {
            const box = card(step.label);
            box.append(el('p', 'el-kids__hint', step.hint));
            const grid = el('div', 'el-kids__flips');
            step.cards.forEach(c => {
                const b = el('button', 'el-kids__flip');
                b.type = 'button'; b.setAttribute('aria-pressed', 'false');
                const inner = el('div', 'el-kids__flip-in');
                const front = el('div', 'el-kids__face el-kids__front', c.front);
                front.append(el('small', '', 'دوس عليّا'));
                const back = rich(el('div', 'el-kids__face el-kids__back'), c.back);
                back.setAttribute('aria-hidden', 'true');
                inner.append(front, back); b.append(inner);
                b.addEventListener('click', () => {
                    const on = b.classList.toggle('is-on');
                    b.setAttribute('aria-pressed', String(on));
                    back.setAttribute('aria-hidden', String(!on));
                    front.setAttribute('aria-hidden', String(on));
                });
                grid.append(b);
            });
            box.append(grid);
            return box;
        },
        video(step) {
            const box = card(step.label);
            box.append(el('p', 'el-kids__q', step.text));
            const b = el('button', 'el-kids__video');
            b.type = 'button'; b.setAttribute('aria-label', `شغّل الفيديو: ${step.credit}`);
            const thumb = el('img'); thumb.alt = ''; thumb.loading = 'lazy';
            thumb.src = `https://img.youtube.com/vi/${encodeURIComponent(step.youtubeId)}/hqdefault.jpg`;
            b.append(thumb, el('span', 'el-kids__play', '▶'));
            b.addEventListener('click', () => {
                const frame = el('iframe');
                frame.title = step.credit;
                frame.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(step.youtubeId)}?autoplay=1&rel=0`;
                frame.allow = 'autoplay; encrypted-media; picture-in-picture';
                frame.allowFullscreen = true;
                b.replaceChildren(frame);
                b.removeAttribute('aria-label');
            }, { once: true });
            const credit = el('p', 'el-kids__credit', 'المصدر: ');
            const link = el('a', '', step.credit);
            link.href = `https://www.youtube.com/watch?v=${encodeURIComponent(step.youtubeId)}`;
            link.target = '_blank'; link.rel = 'noopener noreferrer';
            credit.append(link);
            box.append(b, credit);
            return box;
        },
        match(step) {
            const box = card(step.label);
            const hint = el('p', 'el-kids__hint', step.hint);
            hint.setAttribute('role', 'status');
            const items = el('div', 'el-kids__row');
            const places = el('div', 'el-kids__row');
            let picked = null, matched = 0;
            const select = chip => {
                items.querySelectorAll('.is-selected').forEach(x => x.classList.remove('is-selected'));
                chip.classList.add('is-selected'); picked = chip;
                hint.textContent = `دلوقتي اختار مكان ${chip.dataset.name}`;
            };
            const drop = (chip, place) => {
                if (!chip || !place || place.classList.contains('is-done')) return;
                if (chip.dataset.item === place.dataset.place) {
                    chip.classList.remove('is-selected'); chip.classList.add('is-done'); place.classList.add('is-done');
                    chip.disabled = true; place.disabled = true;
                    place.textContent = `${place.textContent} ← ${chip.textContent}`;
                    matched++; picked = null;
                    const finished = matched === step.items.length;
                    hint.textContent = finished ? '🎉 برافو! كل حاجة في مكانها' : 'صح! كمّل 👏';
                    sound(finished ? 'complete' : 'correct');
                    if (finished) celebrate();
                } else {
                    place.classList.add('el-kids__shake'); setTimeout(() => place.classList.remove('el-kids__shake'), 400);
                    sound('wrong'); hint.textContent = 'قرّبت! جرّب مكان تاني 💪';
                }
            };
            step.items.forEach(item => {
                const chip = el('button', 'el-kids__chip', item.text);
                chip.type = 'button'; chip.dataset.item = item.id; chip.dataset.name = item.name;
                let start = null, ghost = null, over = null, dragged = false;
                chip.addEventListener('pointerdown', e => { start = { x: e.clientX, y: e.clientY }; dragged = false; chip.setPointerCapture(e.pointerId); });
                chip.addEventListener('pointermove', e => {
                    if (!start) return;
                    if (!ghost && Math.hypot(e.clientX - start.x, e.clientY - start.y) > 8) {
                        ghost = chip.cloneNode(true); ghost.classList.add('is-ghost', 'is-selected');
                        ghost.setAttribute('aria-hidden', 'true'); document.body.append(ghost); select(chip);
                    }
                    if (!ghost) return;
                    ghost.style.left = `${e.clientX}px`; ghost.style.top = `${e.clientY}px`;
                    const hit = document.elementFromPoint(e.clientX, e.clientY)?.closest('[data-place]');
                    const target = hit && places.contains(hit) ? hit : null;
                    if (target !== over) { over?.classList.remove('is-over'); over = target; over?.classList.add('is-over'); }
                });
                const end = () => {
                    if (ghost) { ghost.remove(); ghost = null; over?.classList.remove('is-over'); drop(chip, over); over = null; dragged = true; }
                    start = null;
                };
                chip.addEventListener('pointerup', end);
                chip.addEventListener('pointercancel', end);
                chip.addEventListener('click', () => { if (dragged) { dragged = false; return; } select(chip); });
                items.append(chip);
            });
            step.places.forEach(p => {
                const place = el('button', 'el-kids__chip is-place', p.text);
                place.type = 'button'; place.dataset.place = p.id;
                place.addEventListener('click', () => {
                    if (!picked) { hint.textContent = 'اسحب حاجة من فوق الأول 👆'; return; }
                    drop(picked, place);
                });
                places.append(place);
            });
            box.append(hint, items, places);
            return box;
        },
        finish(step) {
            const box = card(step.label);
            box.classList.add('el-kids__center');
            box.append(el('p', 'el-kids__q', step.title));
            const stars = el('div', 'el-kids__stars');
            for (let i = 0; i < 3; i++) stars.append(el('span', 'is-lit', '⭐'));
            const go = el('button', 'el-kids__btn is-gold', step.button);
            go.type = 'button';
            go.addEventListener('click', () => showView('review'));
            box.append(stars, el('p', '', step.text), go);
            return box;
        }
    };

    // ---------- learn view ----------
    const learn = el('div');
    const hero = el('div', 'el-kids__hero');
    hero.append(el('span', 'el-kids__kicker', data.kicker), el('h2', 'el-kids__title', data.title));
    const journey = el('div', 'el-kids__journey');
    journey.setAttribute('aria-label', 'خطوات الدرس');
    hero.append(journey);
    const stepHost = el('div');
    stepHost.setAttribute('aria-live', 'polite');
    const nav = el('div', 'el-kids__nav');
    const prev = el('button', 'el-kids__btn is-light', '→ اللي فات'); prev.type = 'button';
    const next = el('button', 'el-kids__btn', 'اللي بعده ←'); next.type = 'button';
    nav.append(prev, next);
    learn.append(hero, stepHost, nav);
    data.steps.forEach((_, i) => journey.append(el('span', '', arabicNumber(i + 1))));
    let current = 0;
    function goStep(i, focus) {
        current = Math.max(0, Math.min(data.steps.length - 1, i));
        const step = data.steps[current];
        stepHost.replaceChildren(builders[step.type](step));
        [...journey.children].forEach((d, k) => d.classList.toggle('is-done', k <= current));
        prev.disabled = current === 0;
        next.hidden = current === data.steps.length - 1;
        if (step.type === 'finish') { sound('complete'); celebrate(); }
        if (focus) stepHost.querySelector('button, .el-kids__q')?.focus?.({ preventScroll: false });
    }
    prev.addEventListener('click', () => goStep(current - 1, true));
    next.addEventListener('click', () => goStep(current + 1, true));

    // ---------- review view (ungraded practice) ----------
    const review = data.review;
    const reviewView = el('div');
    let qi = 0, score = 0;
    function reviewScreen(build) { reviewView.replaceChildren(build()); }
    function welcome() {
        const box = el('div', 'el-kids__hero');
        box.append(el('span', 'el-kids__kicker', review.kicker), el('h2', 'el-kids__title', review.title));
        const badge = el('div', 'el-kids__badge', '?!'); badge.setAttribute('aria-hidden', 'true');
        const start = el('button', 'el-kids__btn is-gold', 'ابدأ 🚀'); start.type = 'button';
        start.addEventListener('click', () => reviewScreen(rules));
        box.append(badge, start);
        return box;
    }
    function rules() {
        const box = card('قواعد اللعبة');
        const list = el('ul', 'el-kids__rules');
        review.rules.forEach(r => list.append(el('li', '', r)));
        const go = el('button', 'el-kids__btn', 'جاهز! ✋'); go.type = 'button';
        go.addEventListener('click', () => reviewScreen(round));
        const wrap = el('div', 'el-kids__center'); wrap.style.marginTop = '1rem'; wrap.append(go);
        box.append(list, wrap);
        return box;
    }
    function round() {
        const box = card(review.round);
        box.classList.add('el-kids__center');
        const title = el('p', 'el-kids__q', data.title); title.style.fontSize = '2rem';
        const go = el('button', 'el-kids__btn is-gold', 'يلا بينا!'); go.type = 'button';
        go.addEventListener('click', () => { qi = 0; score = 0; reviewScreen(question); });
        const wrap = el('div'); wrap.style.marginTop = '1rem'; wrap.append(go);
        box.append(title, photo(), wrap);
        return box;
    }
    function question() {
        const q = review.questions[qi];
        const wrap = el('div');
        const bar = el('div', 'el-kids__progress'); const fill = el('b'); bar.append(fill);
        fill.style.width = `${qi / review.questions.length * 100}%`;
        const box = card(`سؤال ${arabicNumber(qi + 1)}`);
        if (q.photo) box.append(photo());
        const prompt = el('p', 'el-kids__q', q.prompt); prompt.id = `el-kids-q-${qi}`;
        const choices = el('div', 'el-kids__choices');
        choices.setAttribute('role', 'group'); choices.setAttribute('aria-labelledby', prompt.id);
        const feedback = el('div', 'el-kids__feedback'); feedback.hidden = true; feedback.setAttribute('role', 'status');
        const nextQ = el('button', 'el-kids__btn'); nextQ.type = 'button'; nextQ.hidden = true;
        const last = qi === review.questions.length - 1;
        nextQ.textContent = last ? 'شوف نتيجتك 🏆' : 'السؤال اللي بعده ←';
        q.answers.forEach((text, k) => {
            const b = el('button', 'el-kids__choice'); b.type = 'button';
            b.append(el('span', 'el-kids__dot', ['أ', 'ب', 'ج', 'د'][k]), el('span', '', text));
            b.addEventListener('click', () => {
                const all = [...choices.children];
                all.forEach(x => { x.disabled = true; });
                const ok = k === q.correct;
                if (ok) { score++; b.classList.add('is-right'); } else { b.classList.add('is-wrong'); all[q.correct].classList.add('is-right'); }
                sound(ok ? (last && score === review.questions.length ? 'complete' : 'correct') : 'wrong');
                feedback.hidden = false; feedback.className = `el-kids__feedback ${ok ? 'is-ok' : 'is-no'}`;
                feedback.textContent = (ok ? '🎉 صح! ' : '💡 الإجابة الصح: ') + q.explanation;
                fill.style.width = `${(qi + 1) / review.questions.length * 100}%`;
                nextQ.hidden = false; nextQ.focus();
            });
            choices.append(b);
        });
        nextQ.addEventListener('click', () => { if (last) reviewScreen(result); else { qi++; reviewScreen(question); } });
        const center = el('div', 'el-kids__center'); center.style.marginTop = '1rem'; center.append(nextQ);
        box.append(prompt, choices, feedback, center);
        wrap.append(bar, box);
        setTimeout(() => choices.firstChild?.focus({ preventScroll: true }), 0);
        return wrap;
    }
    function result() {
        const total = review.questions.length;
        const ratio = score / total;
        const lit = ratio === 1 ? 3 : ratio >= .6 ? 2 : ratio > 0 ? 1 : 0;
        const box = card(lit >= 2 ? 'برافو!' : 'كمّل!');
        box.classList.add('el-kids__center');
        box.append(el('p', 'el-kids__q', lit === 3 ? 'شماس شاطر جداً! 🌟' : lit === 2 ? 'برافو! قرّبت توصل للقمة 💪' : 'ولا يهمك! ارجع للدرس وجرّب تاني 📖'));
        const stars = el('div', 'el-kids__stars');
        for (let i = 0; i < 3; i++) stars.append(el('span', i < lit ? 'is-lit' : '', '⭐'));
        const again = el('button', 'el-kids__btn is-gold', 'العب تاني 🔁'); again.type = 'button';
        again.addEventListener('click', () => reviewScreen(welcome));
        const summary = el('p', '', `جاوبت ${arabicNumber(score)} من ${arabicNumber(total)} صح`);
        summary.style.fontSize = '1.25rem'; summary.style.fontWeight = '700';
        box.append(stars, summary, again);
        if (lit >= 2) celebrate();
        return box;
    }

    // ---------- tabs ----------
    const tabs = [...host.querySelectorAll('[data-kids-view]')];
    function showView(view) {
        tabs.forEach(t => t.setAttribute('aria-selected', String(t.dataset.kidsView === view)));
        stage.replaceChildren(view === 'review' ? reviewView : learn);
        if (view === 'review' && !reviewView.childElementCount) reviewScreen(welcome);
        host.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    }
    tabs.forEach(t => t.addEventListener('click', () => showView(t.dataset.kidsView)));
    stage.replaceChildren(learn);
    goStep(0, false);
})();
