(() => {
  'use strict';
  const root = document.querySelector('[data-elearning-activity="incense"]');
  if (!root || root.dataset.enhanced) return;
  const all = selector => [...root.querySelectorAll(selector)];
  const one = selector => root.querySelector(selector);
  const stages = all('[data-stage]');
  const stops = all('[data-stop]');
  const questions = all('[data-mcq]');
  if (![4, 5].includes(stages.length) || stops.length !== 8 || questions.length !== 5) return;
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const navigation = one('[data-tour-nav]');
  const toggle = one('[data-audio-toggle]');
  const digits = new Intl.NumberFormat('ar-EG');
  const storageKey = 'el-incense-completed-v1';
  const validIds = new Set(questions.map(question => question.dataset.mcq));
  const parseProgress = value => {
    try {
      const ids = JSON.parse(value);
      return new Set(Array.isArray(ids) ? ids.filter(id => typeof id === 'string' && validIds.has(id)) : []);
    } catch { return new Set(); }
  };
  const readProgress = () => {
    try { return parseProgress(localStorage.getItem(storageKey)); }
    catch { return new Set(); }
  };
  let completed = readProgress();
  let currentStage = 'start', currentStop = 0, player = null, audioTicket = 0, audioEnabled = true;
  const progress = () => {
    one('[data-practice-progress]').textContent = `جرّبت صح ${digits.format(completed.size)} من ${digits.format(questions.length)}`;
    questions.forEach(question => {
      question.dataset.completed = String(completed.has(question.dataset.mcq));
    });
  };
  const stopAudio = () => {
    audioTicket += 1;
    if (player) { player.pause(); player.removeAttribute('src'); player.load(); }
    all('[data-audio-status]').forEach(status => { status.textContent = ''; });
    all('[data-audio-retry]').forEach(button => { button.hidden = true; });
  };
  const refreshAudioToggle = () => {
    toggle.setAttribute('aria-pressed', String(audioEnabled));
    toggle.setAttribute('aria-label', audioEnabled ? 'إيقاف الشرح الصوتي' : 'تشغيل الشرح الصوتي');
    toggle.title = toggle.getAttribute('aria-label');
    // Upgrade cached plain-text controls before the new fragment is published.
    if (!toggle.querySelector('[data-audio-on]') || !toggle.querySelector('[data-audio-off]')) {
      toggle.innerHTML = '<svg data-audio-on="" aria-hidden="true" focusable="false" viewBox="0 0 24 24"><path fill="currentColor" d="M3 9v6h4l5 5V4L7 9H3zm12.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM13 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/></svg><svg data-audio-off="" aria-hidden="true" focusable="false" viewBox="0 0 24 24" hidden=""><path d="M3 9h4l5-5v16l-5-5H3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M15 8c1.2 1 1.8 2.3 1.8 4s-.6 3-1.8 4M17.5 5.5c2 1.7 3 3.8 3 6.5s-1 4.8-3 6.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M3 3 21 21" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>';
    }
    toggle.querySelector('[data-audio-on]').toggleAttribute('hidden', !audioEnabled);
    toggle.querySelector('[data-audio-off]').toggleAttribute('hidden', audioEnabled);
  };
  const play = () => {
    stopAudio();
    if (!audioEnabled || currentStage !== 'tour' || document.hidden) return;
    const card = stops[currentStop];
    if (!card.dataset.recording) return;
    if (!player) { player = document.createElement('audio'); player.preload = 'none'; root.append(player); }
    const ticket = audioTicket;
    const status = card.querySelector('[data-audio-status]');
    const retry = card.querySelector('[data-audio-retry]');
    const failed = () => {
      if (ticket !== audioTicket || currentStage !== 'tour') return;
      status.textContent = 'الصوت مش متاح دلوقتي. اقرأ الشرح أو حاول تسمع تاني.';
      retry.hidden = false;
    };
    player.onerror = failed;
    player.onended = () => { if (ticket === audioTicket) status.textContent = ''; };
    player.src = card.dataset.recording;
    try { Promise.resolve(player.play()).catch(failed); } catch { failed(); }
  };
  const headingFocus = section => {
    const heading = section.querySelector('h3,h4');
    heading.tabIndex = -1;
    heading.focus({ preventScroll: true });
  };
  // Like Iconostasis, keep the visual and its controls between the real reader
  // header and completion footer. Teaching below stays in ordinary page flow.
  const fitVisual = (scroll = false) => {
    if (currentStage !== 'tour') return;
    const card = stops[currentStop];
    const image = card.querySelector('[data-stop-visual] > img');
    const top = Math.max(window.visualViewport?.offsetTop || 0,
      document.querySelector('body > header .fixed-top')?.getBoundingClientRect().bottom || 0);
    const viewportBottom = (window.visualViewport?.offsetTop || 0) + (window.visualViewport?.height || window.innerHeight);
    const footer = document.querySelector('.el-reader-cta')?.getBoundingClientRect();
    const bottom = footer && footer.top < viewportBottom && footer.bottom > top ? Math.min(footer.top, viewportBottom) : viewportBottom;
    const thumbnails = one('[data-stop-list]');
    const beforeImage = image.getBoundingClientRect().top - thumbnails.getBoundingClientRect().top;
    image.style.maxHeight = `${Math.max(48, Math.min(460, bottom - top - beforeImage - navigation.getBoundingClientRect().height - 24))}px`;
    const overlay = card.querySelector('.el-incense__scene-motion');
    if (overlay) overlay.style.height = `${image.getBoundingClientRect().height}px`;
    if (scroll) {
      const imageTop = thumbnails.getBoundingClientRect().top;
      window.scrollTo({ top: Math.max(0, window.scrollY + imageTop - top - 12), behavior: motion.matches ? 'auto' : 'smooth' });
    }
  };
  const renderStop = (index, { focus = 'heading', playback = true, scroll = true } = {}) => {
    stopAudio();
    currentStop = Math.max(0, Math.min(stops.length - 1, index));
    stops.forEach((card, i) => { card.hidden = i !== currentStop; });
    const card = stops[currentStop];
    card.querySelector('[data-stop-visual]').append(navigation);
    all('[data-open-stop]').forEach(link => {
      if (link.dataset.openStop === card.dataset.stop) {
        link.setAttribute('aria-current', 'step');
        const strip = one('[data-stop-list]');
        const bounds = link.getBoundingClientRect(), container = strip.getBoundingClientRect();
        if (bounds.left < container.left || bounds.right > container.right) strip.scrollLeft += bounds.left - container.left;
      }
      else link.removeAttribute('aria-current');
    });
    one('[data-stop-shift="-1"]').disabled = currentStop === 0;
    one('[data-stop-shift="1"]').textContent = currentStop === stops.length - 1 ? 'أجرّب اللي اتعلّمته ←' : 'المحطة التالية ←';
    one('[data-stop-position]').textContent = `محطة ${digits.format(currentStop + 1)} من ${digits.format(stops.length)}: ${card.querySelector('h4').textContent.replace(/^\d+ · /, '')}`;
    if (focus === 'heading') headingFocus(card);
    else if (focus instanceof HTMLElement) focus.focus({ preventScroll: true });
    fitVisual(scroll);
    if (playback) play();
  };
  const showStage = (id, { focus = true, playback = true, updateUrl = true } = {}) => {
    if (!stages.some(section => section.dataset.stage === id)) return;
    stopAudio();
    currentStage = id;
    stages.forEach(section => { section.hidden = section.dataset.stage !== id; });
    const destination = stages.find(section => section.dataset.stage === id);
    if (updateUrl && window.location.hash !== '#' + destination.id) {
      window.history.pushState(null, '', '#' + destination.id);
    }
    all('[data-stage-link]').forEach(link => {
      if (link.closest('nav') && link.dataset.stageLink === id) link.setAttribute('aria-current', 'step');
      else link.removeAttribute('aria-current');
    });
    if (id === 'tour') renderStop(currentStop, { focus: focus ? 'heading' : null, playback, scroll: focus });
    else if (focus) {
      const section = stages.find(section => section.dataset.stage === id);
      headingFocus(section);
      section.scrollIntoView({ block: 'start', behavior: motion.matches ? 'auto' : 'smooth' });
    }
  };
  all('[data-stage-link]').forEach(link => link.addEventListener('click', event => {
    if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault(); showStage(link.dataset.stageLink);
  }));
  all('[data-open-stop]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault(); renderStop(stops.findIndex(card => card.dataset.stop === link.dataset.openStop), { focus: link });
  }));
  all('[data-stop-shift]').forEach(button => button.addEventListener('click', () => {
    const shift = Number(button.dataset.stopShift);
    if (shift === 1 && currentStop === stops.length - 1) showStage('practice');
    else renderStop(currentStop + shift, { focus: button });
  }));
  // One gesture advances the same illustrated stop, caption and narration.
  let swipe = null;
  root.addEventListener('pointerdown', event => {
    if (event.pointerType !== 'touch' || !event.isPrimary || !event.target.closest('[data-stop-visual] > img')) return;
    swipe = { id: event.pointerId, x: event.clientX, y: event.clientY };
  });
  root.addEventListener('pointercancel', () => { swipe = null; });
  root.addEventListener('pointerup', event => {
    if (!swipe || event.pointerId !== swipe.id) return;
    const dx = event.clientX - swipe.x, dy = event.clientY - swipe.y; swipe = null;
    if (Math.abs(dx) < 55 || Math.abs(dx) < Math.abs(dy) * 1.5 || currentStage !== 'tour') return;
    // In RTL, drag right to reveal the next stop; drag left to return.
    if (dx > 0 && currentStop < stops.length - 1) renderStop(currentStop + 1, { focus: null });
    else if (dx < 0 && currentStop > 0) renderStop(currentStop - 1, { focus: null });
  });
  one('[data-stop-list]').addEventListener('keydown', event => {
    const link = event.target.closest('[data-open-stop]');
    if (!link || !['ArrowLeft','ArrowRight','Home','End'].includes(event.key)) return;
    event.preventDefault();
    const focusedIndex = stops.findIndex(card => card.dataset.stop === link.dataset.openStop);
    const index = event.key === 'Home' ? 0 : event.key === 'End' ? stops.length - 1 : focusedIndex + (event.key === 'ArrowLeft' ? 1 : -1);
    const target = stops[Math.max(0, Math.min(stops.length - 1, index))];
    renderStop(index, { focus: one(`[data-open-stop="${target.dataset.stop}"]`) });
  });
  toggle.addEventListener('click', () => {
    audioEnabled = !audioEnabled; refreshAudioToggle();
    if (audioEnabled) play(); else stopAudio();
  });
  all('[data-replay],[data-audio-retry]').forEach(button => button.addEventListener('click', () => {
    audioEnabled = true; refreshAudioToggle(); play();
  }));
  questions.forEach(question => {
    const feedback = question.querySelector('[data-answer-feedback]');
    question.querySelectorAll('[data-answer]').forEach(button => button.addEventListener('click', () => {
      question.querySelectorAll('[data-answer]').forEach(answer => {
        answer.setAttribute('aria-pressed', String(answer === button));
        delete answer.dataset.evaluated;
      });
      const correct = button.dataset.correct === 'true';
      window.ElearningExerciseFeedback?.play(question, correct ? 'correct' : 'wrong');
      button.dataset.evaluated = correct ? 'correct' : 'wrong';
      feedback.textContent = correct ? feedback.dataset.right : feedback.dataset.wrong;
      if (correct) {
        completed.add(question.dataset.mcq);
        // Merge other-tab completions without touching official LMS state.
        completed = new Set([...completed, ...readProgress()]);
        try { localStorage.setItem(storageKey, JSON.stringify([...completed].sort())); } catch { /* Keep practice usable in memory. */ }
        progress();
      }
    }));
  });
  window.addEventListener('storage', event => {
    if (event.key !== storageKey || !event.newValue) return;
    completed = new Set([...completed, ...parseProgress(event.newValue)]); progress();
  });
  document.addEventListener('visibilitychange', () => { if (document.hidden) stopAudio(); });
  window.addEventListener('pagehide', stopAudio);
  document.addEventListener('click', event => {
    const link = event.target.closest?.('a[href]');
    if (link && !root.contains(link)) stopAudio();
  }, true);
  window.addEventListener('resize', () => fitVisual());
  window.visualViewport?.addEventListener('resize', () => fitVisual());
  motion.addEventListener?.('change', () => fitVisual());
  all('img').forEach(image => image.addEventListener('error', () => {
    if (image.nextElementSibling?.dataset.imageFallback !== undefined) return;
    const fallback = document.createElement('p');
    fallback.className = 'border rounded p-3'; fallback.dataset.imageFallback = '';
    fallback.textContent = `الصورة مش متاحة: ${image.alt}`;
    image.after(fallback); image.hidden = true;
  }));
  root.dataset.enhanced = 'true';
  navigation.hidden = false;
  all('[data-audio-tools]').forEach(controls => { controls.hidden = false; });
  const sourceBook = one('[data-source-book]');
  if (sourceBook) sourceBook.open = false;
  refreshAudioToggle(); progress();
  // A direct anchor opens its destination, but never starts audio on page load.
  const restoreStage = () => {
    const anchor = document.getElementById(window.location.hash.slice(1));
    if (anchor && root.contains(anchor)) {
      const stop = anchor.closest('[data-stop]');
      const section = anchor.closest('[data-stage]');
      if (stop) currentStop = stops.indexOf(stop);
      showStage(section?.dataset.stage || 'start', { focus: false, playback: false, updateUrl: false });
    } else showStage('start', { focus: false, playback: false, updateUrl: false });
  };
  window.addEventListener('hashchange', restoreStage);
  window.addEventListener('popstate', restoreStage);
  restoreStage();
})();
