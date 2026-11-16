(() => {
  'use strict';
  const JENKIM = '̀';
  const number = new Intl.NumberFormat('ar-EG');
  // Split bases and combining marks together; spaces are not answer slots.
  function letters(text) {
    return text.normalize('NFD').match(/[^\s\p{M}]\p{M}*/gu) || [];
  }
  function createAttempt(text) {
    const expected = letters(text);
    const values = expected.map(() => '');
    const marked = expected.map(() => false);
    const wrongMarks = expected.map(() => false);
    const identity = (value) => value.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase();
    return {
      expected, values, marked, wrongMarks,
      enter(index, value) {
        const clusters = letters(value);
        if (!expected[index] || clusters.length !== 1) return { correct: false };
        const correct = identity(value) === identity(expected[index]);
        if (correct) {
          values[index] = expected[index].replace(/\p{M}/gu, '');
          if (value.normalize('NFD').includes(JENKIM)) {
            marked[index] = expected[index].includes(JENKIM);
            wrongMarks[index] = !marked[index];
          }
        }
        return { correct };
      },
      mark(index) {
        if (!values[index]) return false;
        marked[index] = expected[index].includes(JENKIM);
        wrongMarks[index] = !marked[index];
        return marked[index];
      },
      clearMark(index) { marked[index] = false; wrongMarks[index] = false; },
      clear(index) { values[index] = ''; marked[index] = false; wrongMarks[index] = false; },
      score() {
        const count = values.filter(Boolean).length;
        return { letters: count, bonus: marked.filter(Boolean).length, complete: count === expected.length && !wrongMarks.some(Boolean) };
      },
    };
  }
  window.CopticWriting = Object.freeze({ createAttempt });

  document.querySelectorAll('[data-coptic-writing]').forEach((root) => {
    const definition = JSON.parse(root.querySelector('[data-writing-definition]').textContent);
    const phrases = root.querySelector('[data-writing-phrases]');
    const feedback = root.querySelector('[data-writing-feedback]');
    const wordNote = root.querySelector('[data-writing-word-note]');
    const summary = root.querySelector('[data-writing-summary]');
    const host = root.querySelector('[data-writing-keyboard]');
    const slots = [];
    const words = [];
    const text = definition.phrases.flat().map((word) => word.map(([coptic]) => coptic).join('')).join(' ');
    let attempt = createAttempt(text);
    let selected = 0;
    let pending = false;
    let celebrated = false;
    let celebrationTimer;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    root.querySelector('[data-writing-translation]').textContent = definition.translation;

    function say(message) { feedback.textContent = message; }
    function setPending(value) { pending = value; keyboard.setPending(value); }
    function viewportTop() {
      const offset = window.visualViewport?.offsetTop || 0;
      const header = (document.querySelector('body > header .fixed-top') || document.querySelector('body > header .navbar'))?.getBoundingClientRect();
      return Math.max(offset, header && header.top <= offset ? header.bottom : offset) + 12;
    }
    function ensureSlotVisible() {
      if (root.closest('[hidden]')) return;
      const keyboardBox = host.getBoundingClientRect();
      root.style.setProperty('--el-writing-keyboard-height', `${host.hidden ? 0 : keyboardBox.height}px`);
      const box = slots[selected].getBoundingClientRect();
      const end = (window.visualViewport?.offsetTop || 0) + (window.visualViewport?.height || window.innerHeight);
      const bottom = Math.min(end - 12, host.hidden ? end - 12 : keyboardBox.top - 12);
      const top = viewportTop();
      if (box.bottom > bottom) window.scrollBy({ top: box.bottom - bottom, behavior: 'instant' });
      else if (box.top < top) window.scrollBy({ top: box.top - top, behavior: 'instant' });
    }
    function select(index, focus = true, automatic = false) {
      selected = Math.max(0, Math.min(index, slots.length - 1));
      setPending(false);
      slots.forEach((slot, i) => { slot.setAttribute('aria-current', String(i === selected)); });
      if (!automatic) host.hidden = false;
      root.style.setProperty('--el-writing-keyboard-height', `${host.hidden ? 0 : host.getBoundingClientRect().height}px`);
      if (focus) slots[selected].focus({ preventScroll: true });
      update();
      slots[selected].scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'instant' });
      ensureSlotVisible();
    }
    function missed(indices) { return indices.filter((i) => attempt.expected[i].includes(JENKIM) && !attempt.marked[i]); }
    function updateWordNote(word) {
      const absent = missed(word.indices);
      if (word.indices.some((i) => attempt.wrongMarks[i])) {
        wordNote.hidden = false;
        wordNote.textContent = 'في الكلمة دي جنكم في مكان غير صحيح. اختار الحرف واضغط مسح لإزالة العلامة.';
        return;
      }
      wordNote.hidden = absent.length === 0 || !word.indices.every((i) => attempt.values[i]);
      wordNote.textContent = absent.length ? `الكلمة صحيحة. لاحظ الجنكم عند ${absent.map(location).join('؛ ')}. ممكن ترجع تضيفه.` : '';
    }
    function location(index) {
      const word = words.find((item) => item.indices.includes(index));
      return `الكلمة ${number.format(words.indexOf(word) + 1)}، الحرف ${number.format(word.indices.indexOf(index) + 1)}`;
    }
    function update() {
      slots.forEach((slot, i) => {
        if (attempt.values[i]) {
          slot.textContent = attempt.values[i] + (attempt.marked[i] || attempt.wrongMarks[i] ? JENKIM : '');
          slot.dataset.state = attempt.wrongMarks[i] ? 'retry' : 'correct';
          delete slot.dataset.pending;
          delete slot.dataset.retryMark;
        } else if (pending && i === selected) {
          slot.textContent = '◌' + JENKIM;
          slot.dataset.state = attempt.expected[i].includes(JENKIM) ? 'pending' : 'retry';
          slot.dataset.pending = 'true';
        } else if (slot.dataset.pending) {
          slot.textContent = 'ـ';
          slot.dataset.state = 'empty';
          delete slot.dataset.pending;
        } else if (slot.dataset.state !== 'retry') {
          slot.textContent = 'ـ';
          slot.dataset.state = 'empty';
        }
        const entered = attempt.values[i] || slot.dataset.state === 'retry' || slot.dataset.pending ? `${slot.textContent}، ` : '';
        const state = attempt.wrongMarks[i] ? 'الحرف صحيح، الجنكم في مكان غير صحيح' : slot.dataset.pending ? (slot.dataset.state === 'retry' ? 'الجنكم غير مطلوب هنا، في انتظار الحرف' : 'جنكم في انتظار الحرف') : attempt.values[i] ? 'صحيح' : slot.dataset.state === 'retry' ? 'جرّب تاني' : 'فارغ';
        slot.setAttribute('aria-label', `${location(i)}: ${entered}${state}${attempt.marked[i] ? '، مع الجنكم' : ''}`);
      });
      const score = attempt.score();
      root.querySelector('[data-writing-progress]').textContent = `الحروف: ${number.format(score.letters)} / ${number.format(slots.length)} · نقاط الجنكم: ${number.format(score.bonus)}`;
      summary.hidden = !score.complete;
      if (!score.complete) return;
      root.querySelector('[data-writing-result]').textContent = `نقاط الحروف: ${number.format(score.letters)} + مكافأة الجنكم: ${number.format(score.bonus)} = ${number.format(score.letters + score.bonus)} نقطة تدريب.`;
      const missing = root.querySelector('[data-writing-missing]');
      missing.replaceChildren();
      const remaining = missed(slots.map((_, i) => i));
      const note = document.createElement('p');
      note.textContent = remaining.length ? 'الجملة صحيحة! أضف الجنكم في الأماكن دي لو حابب تكمل نقاط العلامات:' : 'أضفت كل علامات الجنكم في أماكنها. أحسنت!';
      missing.append(note);
      for (const index of remaining) {
        const link = document.createElement('button');
        link.type = 'button'; link.className = 'btn btn-outline-primary m-1';
        link.textContent = location(index);
        link.addEventListener('click', () => select(index));
        missing.append(link);
      }
      if (!celebrated) {
        celebrated = true;
        say(remaining.length ? 'أحسنت! كتبت الجملة كلها. تقدر ترجع تضيف علامات الجنكم الناقصة.' : 'أحسنت! كتبت الجملة كلها، وكل علامات الجنكم في أماكنها.');
        host.hidden = true;
        root.style.setProperty('--el-writing-keyboard-height', '0px');
        root.querySelector('#el-writing-summary-title').focus({ preventScroll: true });
        summary.scrollIntoView({ block: 'start', behavior: 'instant' });
        if (!reducedMotion.matches) {
          const confetti = root.querySelector('[data-writing-confetti]');
          for (let i = 0; i < 54; i++) {
            const particle = document.createElement('span');
            particle.style.setProperty('--x', `${(i % 9 + .5) * 100 / 9}%`);
            particle.style.setProperty('--y', `${Math.floor(i / 9) * 9}%`);
            particle.style.setProperty('--dx', `${(i % 5 - 2) * 20}px`);
            confetti.append(particle);
          }
          celebrationTimer = window.setTimeout(() => confetti.replaceChildren(), 3000);
        }
      }
    }
    function onCharacter(character) {
      const index = selected;
      const input = character + ((pending || slots[index].dataset.retryMark === 'true') && !character.normalize('NFD').includes(JENKIM) ? JENKIM : '');
      const result = attempt.enter(index, input);
      if (!result.correct) {
        // Preserve already accepted answers and their score if revisited.
        if (!attempt.values[index]) {
          delete slots[index].dataset.pending;
          slots[index].textContent = input;
          if (input.normalize('NFD').includes(JENKIM)) slots[index].dataset.retryMark = 'true';
          slots[index].dataset.state = 'retry';
        }
        setPending(false);
        const pair = [character.toLowerCase(), attempt.expected[index].replace(/\p{M}/gu, '').toLowerCase()];
        const hint = pair.every((c) => ['ⲟ', 'ⲱ'].includes(c)) ? ' لاحظ الشكل: ⲟ حلقة واحدة، وⲱ له جزآن.'
          : pair.every((c) => ['ⲫ', 'ϥ'].includes(c)) ? ' قارن شكل ⲫ وشكل ϥ؛ هما حرفان مختلفان.' : '';
        window.ElearningExerciseFeedback?.play(root, 'wrong');
        say(`جرّب تاني. الحرف ده مش في المكان الصحيح.${hint}`);
        update();
        return;
      }
      const misplaced = attempt.wrongMarks[index];
      window.ElearningExerciseFeedback?.play(root, !celebrated && attempt.values.every(Boolean) ? 'complete' : misplaced ? 'wrong' : 'correct');
      setPending(false);
      say(misplaced ? 'الحرف صح! علامة الجنكم مش مطلوبة في المكان ده.' : 'صح! نكمل الحرف اللي بعده.');
      const word = words.find((item) => item.indices.includes(index));
      updateWordNote(word);
      update();
      if (misplaced) return;
      const next = slots.findIndex((_, i) => i > index && !attempt.values[i]);
      const first = attempt.values.findIndex((value) => !value);
      if (first !== -1) select(next === -1 ? first : next, true, true);
    }
    function onMark() {
      const index = selected;
      if (attempt.values[index]) {
        const correct = attempt.mark(index);
        window.ElearningExerciseFeedback?.play(root, correct ? 'correct' : 'wrong');
        say(correct ? 'الجنكم في مكانه الصحيح! نقطة إضافية.' : 'الحرف ده مش محتاج جنكم.');
        const word = words.find((item) => item.indices.includes(index));
        updateWordNote(word);
        update();
        if (!correct) select(index);
      } else {
        setPending(!pending);
        say(pending ? 'الجنكم جاهز. اكتب الحرف اللي عليه العلامة.' : 'ألغينا علامة الجنكم.');
        update();
      }
    }
    function onPrefixMark() {
      // Both keyboards use Avva prefix order; editing an accepted position is
      // still possible by explicitly selecting that position first.
      onMark();
    }
    function onDelete() {
      if (pending) { setPending(false); update(); say('ألغينا علامة الجنكم.'); return; }
      const index = !attempt.values[selected] && slots[selected].dataset.state !== 'retry' ? Math.max(0, selected - 1) : selected;
      if (slots[index].dataset.retryMark) {
        delete slots[index].dataset.retryMark;
        slots[index].textContent = slots[index].textContent.replace(JENKIM, '');
        update(); say('أزلنا الجنكم. جرّب الحرف تاني.');
        return;
      }
      if (attempt.marked[index] || attempt.wrongMarks[index]) {
        const incorrect = attempt.wrongMarks[index];
        attempt.clearMark(index);
        updateWordNote(words.find((word) => word.indices.includes(index)));
        update();
        if (incorrect) {
          const next = attempt.values.findIndex((value, i) => i > index && !value);
          if (next !== -1) select(next, true, true);
        }
        say('أزلنا الجنكم. الحرف لسه موجود.');
        return;
      }
      attempt.clear(index);
      slots[index].dataset.state = 'empty';
      wordNote.hidden = true;
      select(index, true, true); update(); say('اكتب الحرف من جديد.');
    }
    const keyboard = window.CopticKeyboard.mount(host, {
      onCharacter, onMark, onDelete,
      onClose() { host.hidden = true; slots[selected].focus({ preventScroll: true }); },
    });
    // Fonts and touch viewport changes can alter the sticky keyboard height
    // after selection; keep the active gap clear of it without stealing focus.
    const keyboardSize = new ResizeObserver(() => {
      if (!root.closest('[hidden]') && !host.hidden) ensureSlotVisible();
    });
    keyboardSize.observe(host);
    reducedMotion.addEventListener('change', () => {
      if (reducedMotion.matches) {
        window.clearTimeout(celebrationTimer);
        root.querySelector('[data-writing-confetti]').replaceChildren();
      }
    });
    for (const phrase of definition.phrases) {
      const row = document.createElement('div');
      row.className = 'el-writing__phrase d-flex flex-wrap mb-4'; row.dir = 'ltr';
      for (const segments of phrase) {
        const word = document.createElement('div');
        word.className = 'el-writing__word d-inline-flex';
        const indices = [];
        for (const [coptic, arabic] of segments) {
          const segment = document.createElement('div');
          segment.className = 'el-writing__segment';
          const gaps = document.createElement('div');
          gaps.className = 'd-flex';
          for (const expected of letters(coptic)) {
            const index = slots.length;
            const slot = document.createElement('button');
            slot.type = 'button'; slot.className = 'el-writing__slot el-writing__cop btn btn-outline-secondary';
            slot.lang = 'cop'; slot.dir = 'ltr'; slot.dataset.state = 'empty';
            slot.addEventListener('click', () => select(index, false));
            gaps.append(slot); slots.push(slot); indices.push(index);
          }
          const anatomy = document.createElement('p');
          anatomy.className = 'el-writing__anatomy small mb-0 mt-2'; anatomy.dir = 'rtl'; anatomy.lang = 'ar';
          anatomy.textContent = arabic;
          segment.append(gaps, anatomy); word.append(segment);
        }
        words.push({ indices }); row.append(word);
      }
      phrases.append(row);
    }
    // Native buttons prevent browser text insertion; scope clipboard restrictions to answers.
    for (const event of ['paste', 'drop', 'copy', 'cut', 'beforeinput']) {
      phrases.addEventListener(event, (e) => { e.preventDefault(); if (event === 'paste' || event === 'drop') say('اكتب حرفًا واحدًا من اللوحة؛ اللصق مش متاح في التدريب.'); });
    }
    document.addEventListener('keydown', (event) => {
      if (root.closest('[hidden]')) return;
      // Keep normal typing and shortcuts in other page controls untouched.
      if (event.target.closest?.('input, textarea, select, [contenteditable]:not([contenteditable="false"]), [role="textbox"]')) return;
      const slot = slots.indexOf(event.target);
      if (event.ctrlKey || event.metaKey || event.altKey || event.isComposing) return;
      if (event.key === 'Escape' && !host.hidden) { event.preventDefault(); host.hidden = true; slots[selected].focus(); return; }
      if (slot >= 0 && slot !== selected) { selected = slot; setPending(false); }
      if (event.key === 'Backspace' || event.key === 'Delete') { event.preventDefault(); onDelete(); return; }
      if (slot >= 0 && (event.key === 'ArrowRight' || event.key === 'ArrowLeft')) {
        event.preventDefault(); select(selected + (event.key === 'ArrowRight' ? 1 : -1)); return;
      }
      const translated = window.CopticKeyboard.translate(event.key);
      if (translated && !event.repeat) {
        event.preventDefault();
        if (translated === JENKIM) onPrefixMark(); else onCharacter(translated);
      }
    });
    root.querySelector('[data-writing-restart]').addEventListener('click', () => {
      attempt = createAttempt(text); celebrated = false;
      window.clearTimeout(celebrationTimer);
      root.querySelector('[data-writing-confetti]').replaceChildren();
      slots.forEach((slot) => { slot.dataset.state = 'empty'; delete slot.dataset.retryMark; });
      wordNote.hidden = true; update(); select(0); say('نبدأ محاولة جديدة.');
    });
    const lessonPanel = document.getElementById('el-writing-lesson-panel');
    const navigation = document.querySelector('[data-writing-nav]');
    const stageLinks = [...document.querySelectorAll('[data-writing-stage]')];
    const navigationLinks = [...navigation.querySelectorAll('[data-writing-stage]')];
    function focusStage(panel) {
      const heading = panel.querySelector('h2, h3') || panel;
      heading.tabIndex = -1;
      heading.focus({ preventScroll: true });
      window.scrollTo({ top: Math.max(0, window.scrollY + heading.getBoundingClientRect().top - viewportTop()), behavior: 'instant' });
    }
    function showPractice(practice, updateUrl = true, manageFocus = true) {
      if (updateUrl) {
        const url = new URL(window.location.href);
        if (practice) url.hash = 'writing';
        else if (url.hash === '#writing') url.hash = '';
        window.history.replaceState(null, '', url);
      }
      lessonPanel.hidden = practice; root.hidden = !practice;
      root.closest('.el-reader-wrap').dataset.elWritingActive = String(practice);
      navigationLinks.forEach((link) => {
        const active = (link.dataset.writingStage === 'writing') === practice;
        if (active) link.setAttribute('aria-current', 'step');
        else link.removeAttribute('aria-current');
      });
      if (practice) select(selected, false);
      if (manageFocus) {
        focusStage(practice ? root : lessonPanel);
        if (practice) ensureSlotVisible();
      }
    }
    stageLinks.forEach((link) => {
      link.hidden = false;
      link.addEventListener('click', (event) => {
        event.preventDefault();
        showPractice(link.dataset.writingStage === 'writing');
      });
    });
    navigation.hidden = false;
    window.addEventListener('hashchange', () => {
      const practice = window.location.hash === '#writing';
      showPractice(practice, false, false);
      if (!practice && window.location.hash.length > 1) {
        let target;
        try { target = document.getElementById(decodeURIComponent(window.location.hash.slice(1))); }
        catch { return; } // A malformed unrelated fragment must not break practice.
        if (target?.getClientRects().length) target.scrollIntoView({ block: 'start', behavior: 'instant' });
      }
    });
    if (window.location.hash === '#writing') showPractice(true, false);
    else update();
  });
})();
