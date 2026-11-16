(() => {
    'use strict';
    const root = document.querySelector('[data-a14]');
    if (!root) return;
    const find = (scope, key) => scope.querySelector('[data-a14-' + key + ']');
    const nav = find(document, 'nav');
    const reading = find(document, 'reading');
    const celebration = find(root, 'celebration');

    if (nav && reading) {
        const readTab = nav.querySelector('[aria-controls="lesson"]');
        const practiceHash = '#' + root.id;
        function syncTab(focus) {
            const practicing = location.hash === practiceHash;
            reading.hidden = practicing;
            root.hidden = !practicing;
            if (!practicing) {
                window.ElearningQuizCelebration?.clear(root);
                root.dispatchEvent(new Event('a14-hide'));
            }
            const active = practicing ? root : reading;
            for (const link of nav.querySelectorAll('a[aria-controls]')) {
                const selected = link.getAttribute('aria-controls') === active.id;
                link.classList.toggle('btn-primary', selected);
                link.classList.toggle('btn-outline-primary', !selected);
                if (selected) link.setAttribute('aria-current', 'page');
                else link.removeAttribute('aria-current');
            }
            if (focus || practicing) {
                active.focus({preventScroll: true});
                nav.scrollIntoView({block: 'start'});
            }
        }
        window.addEventListener('hashchange', event => {
            const previousHash = new URL(event.oldURL).hash;
            if (location.hash === practiceHash && previousHash !== practiceHash) {
                readTab.hash = previousHash || '#lesson';
            }
            syncTab(location.hash === practiceHash || previousHash === practiceHash || location.hash === '#lesson');
        });
        syncTab(false);
    }

    function createRound(panel) {
        const el = key => find(panel, key);
        const image = el('image');
        const picture = image.closest('figure');
        const start = el('start');
        const game = el('game');
        const bank = el('bank');
        const board = el('board');
        const feedback = el('feedback');
        const question = el('question');
        const reset = el('reset');
        const answers = [...question.querySelectorAll('[data-a14-answer]')];
        const digits = new Intl.NumberFormat('ar-EG');
        let phase = 'preview';
        let imageReady = false;
        let pieces = [];
        let slots = [];
        let selected = null;
        let remaining = 0;
        let drag = null;
        let suppressClick = false;

        function select(piece) {
            selected?.setAttribute('aria-pressed', 'false');
            selected = piece;
            piece?.setAttribute('aria-pressed', 'true');
            board.querySelector('[data-hint]')?.removeAttribute('data-hint');
        }

        function cancelDrag() {
            const active = drag;
            drag = null;
            active?.ghost?.remove();
            if (active?.piece.hasPointerCapture(active.pointerId)) {
                active.piece.releasePointerCapture(active.pointerId);
            }
        }
        panel.addEventListener('a14-hide', cancelDrag);

        function showPreview() {
            cancelDrag();
            window.ElearningQuizCelebration?.clear(root);
            if (celebration) {
                celebration.hidden = true;
                celebration.textContent = '';
            }
            select(null);
            phase = 'preview';
            suppressClick = false;
            picture.hidden = !imageReady && image.complete;
            start.hidden = !imageReady;
            game.hidden = question.hidden = reset.hidden = true;
            el('teaching').open = !imageReady && image.complete;
            game.querySelector('details').open = false;
            feedback.textContent = el('answer-feedback').textContent = '';
            bank.replaceChildren();
            board.replaceChildren();
            answers.forEach(button => button.removeAttribute('data-state'));
        }

        function showQuestion(assembled) {
            cancelDrag();
            select(null);
            phase = 'question';
            picture.hidden = false;
            game.hidden = true;
            question.hidden = false;
            el('outcome').hidden = assembled && Boolean(celebration);
            el('outcome').textContent = assembled ? 'الصورة اكتملت!' : 'دي الصورة كاملة.';
            if (assembled && celebration) {
                celebration.hidden = false;
                celebration.textContent = 'برافو! ركّبت الصورة';
                question.querySelector('h3').focus({preventScroll: true});
                celebration.scrollIntoView({block: 'center'});
                window.ElearningQuizCelebration?.play(root);
            } else {
                question.querySelector('h3').focus();
            }
        }

        function makeTile(kind, id, columns) {
            const tile = document.createElement('button');
            tile.type = 'button';
            tile.className = 'a14-tile btn';
            const crop = document.createElement('span');
            crop.className = 'a14-crop';
            crop.setAttribute('aria-hidden', 'true');
            crop.style.backgroundImage = 'url("' + (image.currentSrc || image.src) + '")';
            crop.style.backgroundSize = (columns * 100) + '% 200%';
            const column = id % columns;
            const row = Math.floor(id / columns);
            crop.style.backgroundPosition = (100 * column / (columns - 1)) + '% ' + (row * 100) + '%';
            tile.append(crop);
            if (kind === 'piece') {
                tile.dataset.a14Piece = id;
                tile.setAttribute('aria-pressed', 'false');
            } else {
                tile.dataset.a14Slot = id;
                const side = column === 0 ? 'الشمال' : column === columns - 1 ? 'اليمين' : 'النص';
                tile.setAttribute('aria-label', 'مكان ' + (row ? 'تحت' : 'فوق') + ' على ' + side);
            }
            return tile;
        }

        function begin() {
            if (!imageReady) return;
            const columns = Number(panel.dataset.columns);
            remaining = columns * 2;
            phase = 'puzzle';
            game.style.setProperty('--a14-columns', columns);
            game.style.setProperty('--a14-count', remaining);
            game.style.setProperty('--a14-picture-ratio', image.naturalWidth / image.naturalHeight);
            game.style.setProperty('--a14-tile-ratio', (2 * image.naturalWidth) / (columns * image.naturalHeight));
            slots = Array.from({length: remaining}, (_, id) => makeTile('slot', id, columns));
            pieces = Array.from({length: remaining}, (_, id) => makeTile('piece', id, columns));
            const order = [...pieces];
            for (let i = order.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [order[i], order[j]] = [order[j], order[i]];
            }
            // Prevent the tray from starting in the solved order.
            if (order.every((piece, i) => piece === pieces[i])) order.push(order.shift());
            order.forEach((piece, i) => piece.setAttribute('aria-label', 'قطعة ' + digits.format(i + 1)));
            board.replaceChildren(...slots);
            bank.replaceChildren(...order);
            picture.hidden = start.hidden = true;
            game.hidden = reset.hidden = false;
            el('instruction').focus();
        }

        function place(slot) {
            if (phase !== 'puzzle') return;
            if (!selected) {
                feedback.textContent = 'اختار قطعة الأول.';
                return;
            }
            if (!slot || selected.dataset.a14Piece !== slot.dataset.a14Slot) {
                window.ElearningExerciseFeedback?.play(root, 'wrong');
                feedback.textContent = 'جرّب مكان تاني للقطعة.';
                return;
            }
            const moveFocus = selected.contains(document.activeElement) || slot === document.activeElement;
            selected.dataset.placed = '';
            slot.dataset.filled = '';
            slot.disabled = true;
            select(null);
            remaining -= 1;
            window.ElearningExerciseFeedback?.play(root, remaining ? 'correct' : 'complete');
            if (!remaining) {
                showQuestion(true);
                return;
            }
            feedback.textContent = 'القطعة في مكانها! فاضل ' + digits.format(remaining) + '.';
            if (moveFocus) bank.querySelector('button:not([data-placed])')?.focus();
        }

        bank.addEventListener('click', event => {
            const piece = event.target.closest('[data-a14-piece]');
            if (!piece || piece.hasAttribute('data-placed') || (suppressClick && event.detail !== 0)) return;
            select(selected === piece ? null : piece);
            feedback.textContent = selected ? 'اختار مكان القطعة.' : 'اختار قطعة.';
        });
        board.addEventListener('click', event => {
            const slot = event.target.closest('[data-a14-slot]');
            if (slot && !slot.disabled) place(slot);
        });

        bank.addEventListener('pointerdown', event => {
            const piece = event.target.closest('[data-a14-piece]');
            if (!piece || piece.hasAttribute('data-placed') || drag || !event.isPrimary || event.button !== 0) return;
            suppressClick = false;
            drag = {piece, pointerId: event.pointerId, x: event.clientX, y: event.clientY, ghost: null};
            piece.setPointerCapture(event.pointerId);
        });
        bank.addEventListener('pointermove', event => {
            if (drag?.pointerId !== event.pointerId) return;
            if (!drag.ghost) {
                if (Math.hypot(event.clientX - drag.x, event.clientY - drag.y) < 7) return;
                drag.ghost = drag.piece.firstElementChild.cloneNode(true);
                drag.ghost.classList.add('a14-ghost');
                const rect = slots[0].getBoundingClientRect();
                drag.ghost.style.width = rect.width + 'px';
                drag.ghost.style.height = rect.height + 'px';
                document.body.append(drag.ghost);
                select(drag.piece);
            }
            drag.ghost.style.left = event.clientX + 'px';
            drag.ghost.style.top = event.clientY + 'px';
        });
        function endDrag(event) {
            if (drag?.pointerId !== event.pointerId) return;
            const moved = Boolean(drag.ghost);
            cancelDrag();
            if (!moved) return;
            suppressClick = true;
            if (event.type === 'pointerup') {
                const slot = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-a14-slot]');
                place(board.contains(slot) && !slot.disabled ? slot : null);
            } else {
                select(null);
                feedback.textContent = 'اختار قطعة.';
            }
        }
        ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(type => bank.addEventListener(type, endDrag));

        game.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            const focus = selected;
            if (drag?.ghost) suppressClick = true;
            cancelDrag();
            select(null);
            feedback.textContent = 'اختار قطعة.';
            focus?.focus();
        });
        el('hint').addEventListener('click', () => {
            if (!selected) select(bank.querySelector('button:not([data-placed])'));
            if (!selected) return;
            const slot = slots[Number(selected.dataset.a14Piece)];
            slot.dataset.hint = '';
            feedback.textContent = 'جرّب: ' + slot.getAttribute('aria-label') + '.';
        });
        el('reveal').addEventListener('click', () => {
            showQuestion(false);
        });
        answers.forEach(button => button.addEventListener('click', () => {
            answers.forEach(answer => answer.removeAttribute('data-state'));
            const correct = button.hasAttribute('data-correct');
            window.ElearningExerciseFeedback?.play(root, correct ? 'correct' : 'wrong');
            button.dataset.state = correct ? 'correct' : 'retry';
            const message = el('answer-feedback');
            message.replaceChildren(document.createTextNode(correct ? 'أيوه! ' : 'جرّب الإجابة التانية.'));
            if (correct) message.append(...el('explanation').cloneNode(true).childNodes);
        }));
        start.addEventListener('click', begin);
        reset.addEventListener('click', () => {
            showPreview();
            (imageReady ? start : el('teaching').querySelector('summary')).focus();
        });
        const imageFailed = () => {
            imageReady = false;
            showPreview();
            el('image-error').hidden = false;
        };
        const imageLoaded = () => {
            imageReady = true;
            el('image-error').hidden = true;
            showPreview();
        };
        image.addEventListener('load', imageLoaded);
        image.addEventListener('error', imageFailed);
        if (image.complete) {
            if (image.naturalWidth) imageLoaded();
            else imageFailed();
        }
    }

    createRound(root);
})();
