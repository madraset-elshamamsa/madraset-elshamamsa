(function (host) {
    'use strict';

    function createModel(expected, mode = 'build') {
        if (!Array.isArray(expected) || expected.length < 2 || expected.length > 12
            || new Set(expected).size !== expected.length
            || expected.some(id => typeof id !== 'string' || !/^[a-zA-Z0-9_-]{1,64}$/.test(id))
            || !['build', 'reorder'].includes(mode)) throw new TypeError('Invalid sequence definition');
        const ids = [...expected];
        let order;
        const unchanged = () => ({ changed: false, displaced: null });
        function reset() {
            order = mode === 'build' ? ids.map(() => null) : [...ids];
            if (mode === 'reorder') {
                for (let i = order.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [order[i], order[j]] = [order[j], order[i]];
                }
                if (order.every((id, i) => id === ids[i])) order.push(order.shift());
            }
        }
        function place(id, to) {
            if (!ids.includes(id) || !Number.isInteger(to) || to < 0 || to >= ids.length) return unchanged();
            const from = order.indexOf(id);
            if (from === to) return unchanged();
            let displaced = null;
            if (mode === 'reorder') {
                if (from < 0) return unchanged();
                order.splice(from, 1); order.splice(to, 0, id);
            } else {
                const old = order[to];
                if (from >= 0) order[from] = old;
                else displaced = old;
                order[to] = id;
            }
            return { changed: true, displaced };
        }
        function remove(id) {
            const index = order.indexOf(id);
            if (mode !== 'build' || index < 0) return unchanged();
            order[index] = null;
            return { changed: true, displaced: null };
        }
        function append(id) {
            if (order.includes(id)) return unchanged();
            return place(id, order.indexOf(null));
        }
        function check() {
            if (order.some(id => id === null)) return { complete: false, correct: false, pair: null };
            const inversion = order.findIndex((id, i) => i < order.length - 1 && ids.indexOf(id) > ids.indexOf(order[i + 1]));
            return { complete: true, correct: inversion < 0, pair: inversion < 0 ? null : { earlier: order[inversion + 1], later: order[inversion] } };
        }
        reset();
        return { snapshot: () => [...order], place, append, remove, check, reset,
            reveal: () => { order = [...ids]; },
            move: (id, offset) => [-1, 1].includes(offset) && order.includes(id) ? place(id, order.indexOf(id) + offset) : unchanged() };
    }

    function mount(root) {
        if (root.dataset.sequenceReady) return null;
        const source = root.querySelector('[data-sequence-source]');
        const ui = root.querySelector('[data-sequence-ui]');
        const nodes = [...root.querySelectorAll('[data-sequence-items] > [data-sequence-id]')];
        const items = nodes.map(node => ({ id: node.dataset.sequenceId,
            label: node.querySelector('[data-sequence-label]')?.textContent.trim(),
            hint: node.querySelector('[data-sequence-hint]')?.textContent.trim() || '' }));
        if (!source || !ui || items.some(item => !item.label)) return null;
        const mode = root.dataset.sequenceMode || 'build';
        const hintLabel = root.dataset.sequenceHintLabel || 'أسماء الأيام';
        let model;
        try { model = createModel(items.map(item => item.id), mode); } catch { return null; }
        const byId = Object.fromEntries(items.map(item => [item.id, item]));
        const bankOrder = [...items.map(item => item.id)].reverse();
        const controller = new AbortController();
        const signal = controller.signal;
        const doc = root.ownerDocument;
        const win = doc.defaultView;
        const reduced = () => win.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const element = (tag, classes, text) => {
            const node = doc.createElement(tag);
            if (classes) node.className = classes;
            if (text !== undefined) node.textContent = text;
            return node;
        };
        const button = (text, action, id) => {
            const node = element('button', 'btn btn-outline-primary', text);
            node.type = 'button'; node.dataset.sequenceAction = action;
            if (id) node.dataset.sequenceItem = id;
            return node;
        };
        let hints = false, drag = null, suppressClickUntil = 0, scrollFrame = null;
        const controls = element('div', 'd-flex flex-wrap gap-2 my-3');
        const hint = button('أظهر أسماء الأيام كتلميح', 'hint');
        hint.className = 'btn btn-outline-success';
        hint.setAttribute('aria-pressed', 'false'); controls.append(hint);
        const bank = element('div', 'el-sequence__bank d-flex flex-wrap gap-2 my-3');
        bank.dataset.sequenceBank = ''; bank.setAttribute('role', 'group'); bank.setAttribute('aria-label', 'اختار الحدث التالي');
        const list = element('ol', 'el-sequence__list list-unstyled mb-3');
        list.setAttribute('aria-label', mode === 'build' ? 'المسار الذي تبنيه' : 'المحطات بالترتيب الذي تختاره');
        const feedback = element('p', 'el-sequence__feedback rounded p-3 mb-3');
        feedback.dataset.sequenceFeedback = ''; feedback.setAttribute('role', 'status');
        feedback.setAttribute('aria-live', 'polite'); feedback.setAttribute('aria-atomic', 'true');
        const actions = element('div', 'd-flex flex-wrap gap-2');
        const checkButton = button(mode === 'build' ? 'أراجع مساري' : 'أراجع ترتيبي', 'check');
        checkButton.className = 'btn btn-primary';
        actions.append(checkButton, button('أشوف الترتيب', 'reveal'), button('أجرّب من جديد', 'reset'));
        ui.replaceChildren(controls);
        if (mode === 'build') ui.append(bank);
        ui.append(list, feedback, actions);
        function say(text, state = '') {
            feedback.textContent = text;
            feedback.dataset.feedbackState = state;
        }
        function focusAction(action, id) {
            const candidate = [...ui.querySelectorAll('button')].find(node => node.dataset.sequenceAction === action && (!id || node.dataset.sequenceItem === id) && !node.disabled);
            (candidate || checkButton).focus({ preventScroll: true });
        }
        function render(focus) {
            const order = model.snapshot();
            list.replaceChildren(); bank.replaceChildren();
            hint.textContent = hints ? 'أخفي ' + hintLabel : 'أظهر ' + hintLabel + ' كتلميح';
            hint.setAttribute('aria-pressed', String(hints));
            order.forEach((id, index) => {
                const item = byId[id];
                const row = element('li', 'el-sequence__slot rounded p-3 mb-2 bg-body ' + (item ? 'border-0 shadow-2' : 'border'));
                row.dataset.sequenceSlot = String(index);
                if (id) row.dataset.sequenceItem = id;
                row.append(element('span', 'el-sequence__position', String(index + 1)));
                if (item) {
                    const grip = button('⠿', 'grip', id);
                    grip.classList.add('el-sequence__grip'); grip.setAttribute('aria-label', 'اسحب ' + item.label + ' لتغيير مكانه');
                    row.append(grip);
                }
                const label = element('div', 'el-sequence__label');
                label.append(element('strong', 'd-block', item ? item.label : 'اختار أو اسحب الحدث للمكان ' + (index + 1)));
                if (item && hints) label.append(element('span', 'el-sequence__hint small d-block', item.hint));
                row.append(label);
                if (item) {
                    const moves = element('div', 'el-sequence__moves d-flex gap-1');
                    for (const [action, text, disabled] of [['up', '↑', index === 0], ['down', '↓', index === order.length - 1]]) {
                        const control = button(text, action, id); control.disabled = disabled;
                        control.setAttribute('aria-label', 'حرّك ' + item.label + (action === 'up' ? ' لأعلى' : ' لأسفل'));
                        moves.append(control);
                    }
                    if (mode === 'build') {
                        const remove = button('أرجّعه', 'remove', id);
                        remove.setAttribute('aria-label', 'أرجّع ' + item.label + ' للاختيارات'); moves.append(remove);
                    }
                    row.append(moves);
                }
                list.append(row);
            });
            for (const id of bankOrder.filter(id => !order.includes(id))) {
                const item = byId[id];
                const choice = button(item.label, 'add', id);
                choice.className = 'el-sequence__choice card border-0 shadow-2 rounded p-3 text-body text-start';
                if (hints && item.hint) choice.append(element('span', 'el-sequence__hint small d-block', item.hint));
                bank.append(choice);
            }
            if (mode === 'build' && order.every(Boolean)) bank.append(element('span', 'small text-body-secondary', 'اسحب حدثًا هنا لو حابب ترجّعه للاختيارات.'));
            if (focus) focusAction(focus.action, focus.id);
        }
        function review() {
            const result = model.check();
            if (result.complete) window.ElearningExerciseFeedback?.play(ui, result.correct ? 'complete' : 'wrong');
            if (!result.complete) say('كمّل المحطات، وبعدها راجع ترتيبك.', 'review');
            else if (result.correct) say('الترتيب صحيح. ارجع للمحطات لو حابب تراجع معنى كل حدث.', 'success');
            else {
                const early = byId[result.pair.earlier], late = byId[result.pair.later];
                say('راجع العلاقة دي: «' + early.label + '»' + (early.hint ? ' — ' + early.hint : '') + ' يسبق «' + late.label + '»' + (late.hint ? ' — ' + late.hint : '') + '. جرّب تغيّر الترتيب.', 'review');
            }
        }
        ui.addEventListener('click', event => {
            if (performance.now() < suppressClickUntil) { event.preventDefault(); return; }
            const control = event.target.closest('button[data-sequence-action]');
            if (!control || control.disabled || !ui.contains(control)) return;
            const action = control.dataset.sequenceAction, id = control.dataset.sequenceItem;
            let focus;
            if (action === 'check') { review(); return; }
            if (action === 'hint') hints = !hints;
            else if (action === 'reveal') { model.reveal(); hints = true; say('ده ترتيب المحطات. اختار «أجرّب من جديد» علشان ترتّبهم بنفسك.'); }
            else if (action === 'reset') { model.reset(); hints = false; say('محاولة جديدة. خد وقتك؛ التلميح متاح لو احتجته.'); }
            else if (action === 'add') {
                const result = model.append(id); if (!result.changed) return;
                say('أضفت «' + byId[id].label + '» للمكان ' + (model.snapshot().indexOf(id) + 1) + '.');
                const next = bankOrder.find(key => !model.snapshot().includes(key));
                focus = next ? { action: 'add', id: next } : { action: 'check' };
            } else if (action === 'remove') { if (!model.remove(id).changed) return; say('رجّعت «' + byId[id].label + '» للاختيارات.'); focus = { action: 'add', id }; }
            else if (action === 'up' || action === 'down') {
                if (!model.move(id, action === 'up' ? -1 : 1).changed) return;
                say('نقلت «' + byId[id].label + '» للمكان ' + (model.snapshot().indexOf(id) + 1) + '.');
                focus = { action: 'grip', id };
            } else if (action === 'grip') { say('اسحب العلامة لتغيير المكان، أو استخدم الأسهم وأزرار الاختيار.'); return; }
            render(focus);
        }, { signal });

        function clearDropMarks() { root.querySelectorAll('.el-sequence__drop-target,.el-sequence__drag-source').forEach(node => node.classList.remove('el-sequence__drop-target', 'el-sequence__drag-source')); }
        function endDrag(cancelled = false) {
            if (!drag) return;
            const current = drag; drag = null;
            if (scrollFrame !== null) { win.cancelAnimationFrame(scrollFrame); scrollFrame = null; }
            if (current.active) {
                current.ghost.remove(); clearDropMarks(); root.classList.remove('el-sequence--dragging'); suppressClickUntil = performance.now() + 250;
                if (!cancelled && current.target) {
                    const before = new Map([...list.children].filter(node => node.dataset.sequenceItem).map(node => [node.dataset.sequenceItem, node.getBoundingClientRect()]));
                    const result = current.target.bank ? model.remove(current.id) : model.place(current.id, current.target.index);
                    if (result.changed) {
                        say(current.target.bank ? 'رجّعت «' + byId[current.id].label + '» للاختيارات.' : 'نقلت «' + byId[current.id].label + '» للمكان ' + (model.snapshot().indexOf(current.id) + 1) + '.' + (result.displaced ? ' ورجّعت «' + byId[result.displaced].label + '» للاختيارات.' : ''));
                        render({ action: current.target.bank ? 'add' : 'grip', id: current.id });
                        if (!reduced()) [...list.children].forEach(node => {
                            const old = before.get(node.dataset.sequenceItem);
                            const dy = old ? old.top - node.getBoundingClientRect().top : node.dataset.sequenceItem === current.id ? -6 : 0;
                            if (Math.abs(dy) > 1) node.animate([{ transform: 'translateY(' + dy + 'px)' }, { transform: 'translateY(0)' }], { duration: 180, easing: 'cubic-bezier(.16,1,.3,1)' });
                        });
                    } else say('ترتيبك زي ما هو. جرّب مكانًا مختلفًا لو حابب.');
                } else say('السحب اتلغى؛ ترتيبك زي ما هو.');
            }
            if (root.hasPointerCapture?.(current.pointerId)) root.releasePointerCapture(current.pointerId);
        }
        function pointDrag(x, y) {
            if (!drag?.active) return;
            const bounds = root.getBoundingClientRect(), ghost = drag.ghost;
            ghost.style.left = Math.max(0, Math.min(bounds.width - ghost.offsetWidth, x - bounds.left - ghost.offsetWidth / 2)) + 'px';
            ghost.style.top = Math.max(0, Math.min(bounds.height - ghost.offsetHeight, y - bounds.top - ghost.offsetHeight / 2)) + 'px';
            root.querySelectorAll('.el-sequence__drop-target').forEach(node => node.classList.remove('el-sequence__drop-target'));
            const hit = doc.elementFromPoint(x, y), slot = hit?.closest('[data-sequence-slot]'), targetBank = hit?.closest('[data-sequence-bank]');
            drag.target = null;
            if (slot && list.contains(slot)) { drag.target = { index: Number(slot.dataset.sequenceSlot) }; slot.classList.add('el-sequence__drop-target'); }
            else if (targetBank === bank && mode === 'build' && model.snapshot().includes(drag.id)) { drag.target = { bank: true }; bank.classList.add('el-sequence__drop-target'); }
        }
        function autoScroll() {
            scrollFrame = null;
            if (!drag?.active) return;
            const dy = drag.y < 60 ? -10 : drag.y > win.innerHeight - 60 ? 10 : 0;
            if (dy) { win.scrollBy({ top: dy, behavior: 'instant' }); pointDrag(drag.x, drag.y); }
            scrollFrame = win.requestAnimationFrame(autoScroll);
        }
        root.addEventListener('pointerdown', event => {
            if (event.button !== 0) return;
            if (drag) endDrag(true);
            const handle = event.target.closest('[data-sequence-action="grip"],[data-sequence-bank] [data-sequence-action="add"]');
            if (!handle || !ui.contains(handle)) return;
            drag = { pointerId: event.pointerId, id: handle.dataset.sequenceItem, startX: event.clientX, startY: event.clientY, x: event.clientX, y: event.clientY, active: false, source: handle.closest('[data-sequence-slot]') || handle, target: null };
        }, { signal });
        root.addEventListener('pointermove', event => {
            if (!drag || drag.pointerId !== event.pointerId) return;
            if (!drag.active) {
                if (Math.hypot(event.clientX - drag.startX, event.clientY - drag.startY) < 7) return;
                drag.active = true; root.setPointerCapture(event.pointerId); root.classList.add('el-sequence--dragging'); drag.source.classList.add('el-sequence__drag-source');
                drag.ghost = element('div', 'el-sequence__ghost border rounded p-3 bg-body', byId[drag.id].label);
                drag.ghost.setAttribute('aria-hidden', 'true'); root.append(drag.ghost);
                scrollFrame = win.requestAnimationFrame(autoScroll);
            }
            event.preventDefault(); drag.x = event.clientX; drag.y = event.clientY; pointDrag(drag.x, drag.y);
        }, { signal });
        root.addEventListener('pointerup', event => { if (drag?.pointerId === event.pointerId) endDrag(); }, { signal });
        doc.addEventListener('pointerup', event => { if (drag?.pointerId === event.pointerId) endDrag(true); }, { signal });
        root.addEventListener('pointercancel', () => endDrag(true), { signal });
        root.addEventListener('lostpointercapture', () => endDrag(true), { signal });
        doc.addEventListener('keydown', event => { if (event.key === 'Escape' && drag) { event.preventDefault(); endDrag(true); } }, { signal });
        win.addEventListener('pagehide', () => endDrag(true), { signal });
        doc.addEventListener('visibilitychange', () => { if (doc.hidden) endDrag(true); }, { signal });
        render(); ui.hidden = false; source.hidden = true; root.dataset.sequenceReady = 'true';
        return { model, destroy: () => { endDrag(true); controller.abort(); ui.replaceChildren(); ui.hidden = true; source.hidden = false; delete root.dataset.sequenceReady; } };
    }
    const api = { createModel, mount };
    if (typeof module !== 'undefined' && module.exports) module.exports = api;
    if (host.document) {
        host.ElearningSequence = api;
        const start = () => host.document.querySelectorAll('[data-elearning-sequence]').forEach(root => mount(root));
        if (host.document.readyState === 'loading') host.document.addEventListener('DOMContentLoaded', start, { once: true });
        else start();
    }
})(typeof window === 'undefined' ? globalThis : window);
