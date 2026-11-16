/* Browser-local practice only; official LMS completion remains in the reader. */
(() => {
  'use strict';
  const root = document.querySelector('[data-elearning-activity="iconostasis"]');
  if (!root || root.dataset.initialized) return;
  root.dataset.initialized = 'true';
  const all = selector => [...root.querySelectorAll(selector)];
  const one = selector => root.querySelector(selector);
  const stages = new Set(['start', 'tour', 'practice', 'review']);
  const views = all('[data-gallery-view]');
  const sourceCards = all('[data-stop-card]');
  const cards = sourceCards.filter(card => card.dataset.stopCard !== 'about');
  const homes = new Map(sourceCards.map(card => {
    const anchor = document.createComment('Retained source card position');
    card.before(anchor); return [card, anchor];
  }));
  const panel = one('[data-explanation-panel]');
  const cardSlot = one('[data-card-slot]');
  const tourNavigation = one('.parish-tour-navigation');
  const navigationStatus = document.createElement('span');
  navigationStatus.className = 'visually-hidden';
  navigationStatus.setAttribute('role', 'status');
  tourNavigation.append(navigationStatus);
  // One physical scene: artwork, leaders and markers share the same camera.
  const cameraScene = one('[data-gallery-view] .parish-scene');
  const cameraViewport = one('[data-gallery-view] .parish-viewport');
  // The SVG source retains a no-JS fallback. HTML strokes avoid iPhone's
  // non-scaling SVG stroke rendering inside the transformed camera.
  const leaderSvg = cameraScene.querySelector('.parish-marker-leaders');
  const leaderViewBox = leaderSvg?.viewBox.baseVal;
  const leaders = leaderViewBox ? [...leaderSvg.querySelectorAll('[data-leader-stop]')].map(group => {
    const line = group.querySelector('line');
    const element = document.createElement('div');
    element.className = 'parish-html-leader';
    element.dataset.leaderStop = group.dataset.leaderStop;
    element.setAttribute('aria-hidden', 'true');
    cameraScene.append(element);
    return { element, x1: Number(line.getAttribute('x1')), y1: Number(line.getAttribute('y1')),
      x2: Number(line.getAttribute('x2')), y2: Number(line.getAttribute('y2')) };
  }) : [];
  const drawLeaders = id => {
    const width = cameraScene.offsetWidth, height = cameraScene.offsetHeight;
    if (!width || !height || !leaders.length) return;
    for (const leader of leaders) {
      const x1 = leader.x1 / leaderViewBox.width * width;
      const y1 = leader.y1 / leaderViewBox.height * height;
      const dx = (leader.x2 - leader.x1) / leaderViewBox.width * width;
      const dy = (leader.y2 - leader.y1) / leaderViewBox.height * height;
      leader.element.style.left = `${x1}px`;
      leader.element.style.top = `${y1}px`;
      leader.element.style.width = `${Math.hypot(dx, dy)}px`;
      leader.element.style.transform = `rotate(${Math.atan2(dy, dx)}rad)`;
      leader.element.hidden = Boolean(id && id !== leader.element.dataset.leaderStop);
    }
    root.dataset.htmlLeaders = 'true';
  };
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const compactTour = window.matchMedia('(max-width: 991px)');
  const cameraAreas = {
    cross: [38, 12, 25, 27], supper: [38, 36, 24, 17],
    apostles: [6, 8, 87, 48], north: [23, 51, 19, 25],
    south: [58, 51, 19, 25], doors: [8, 48, 84, 43],
    lamps: [76, 6, 20, 48], eggs: [18, 15, 24, 41]
  };
  let cameraAnimation = null, cameraRevision = 0, cameraDimensions = '';
  const transformFor = (area, maximum = 1.7) => {
    const width = cameraViewport.clientWidth, imageHeight = width * 2 / 3;
    const freeHeight = cameraViewport.clientHeight;
    const [x, y, w, h] = area;
    const scale = Math.max(1, Math.min(maximum, width * .84 / (width * w / 100), freeHeight * .88 / (imageHeight * h / 100)));
    const tx = Math.max(width * (1 - scale), Math.min(0, width / 2 - width * (x + w / 2) / 100 * scale));
    const ty = Math.max(Math.min(0, freeHeight - imageHeight * scale), Math.min(0, freeHeight / 2 - imageHeight * (y + h / 2) / 100 * scale));
    return { transform: `translate(${tx}px, ${ty}px) scale(${scale})`, scale };
  };
  const moveCamera = (id, instant = false) => {
    const revision = ++cameraRevision;
    const from = window.getComputedStyle(cameraScene).transform;
    cameraAnimation?.cancel(); cameraAnimation = null;
    drawLeaders(id);
    cameraDimensions = `${cameraViewport.clientWidth}:${cameraViewport.clientHeight}`;
    root.style.setProperty('--tour-photo-height', `${cameraViewport.clientHeight}px`);
    const to = id ? transformFor(cameraAreas[id]) : { transform: 'translate(0px, 0px) scale(1)', scale: 1 };
    cameraScene.style.transform = to.transform;
    cameraScene.style.setProperty('--camera-marker-scale', String(1 / to.scale));
    delete root.dataset.cameraMoving;
    const previousStop = root.dataset.cameraStop;
    root.dataset.cameraStop = id || '';
    if (instant || reducedMotion.matches || !cameraScene.animate) return;
    const frames = [{ transform: from === 'none' ? 'translate(0px, 0px) scale(1)' : from, offset: 0 }];
    frames.push({ transform: to.transform, offset: 1 });
    root.dataset.cameraMoving = 'true';
    cameraAnimation = cameraScene.animate(frames, { duration: previousStop && id ? 850 : 650, easing: 'cubic-bezier(.4,0,.2,1)' });
    cameraAnimation.finished.then(() => {
      if (revision === cameraRevision) { cameraAnimation = null; delete root.dataset.cameraMoving; }
    }).catch(() => { /* A newer navigation owns the camera. */ });
  };
  const refreshTourNavigation = () => {
    const index = cards.indexOf(selected);
    all('[data-stop-shift="-1"]').forEach(button => { button.disabled = index <= 0; });
    all('[data-stop-shift="1"]').forEach(button => {
      button.textContent = index < 0 ? 'ابدأ الجولة ←' : index === cards.length - 1 ? 'أجرّب اللي اتعلّمته ←' : 'المحطة التالية ←';
    });
  };
  const scrollToTourNavigation = () => {
    const visibleTop = window.visualViewport?.offsetTop || 0;
    const visibleBottom = visibleTop + (window.visualViewport?.height || window.innerHeight);
    const siteHeader = document.querySelector('body > header .fixed-top');
    const headerBottom = siteHeader?.getBoundingClientRect().bottom || visibleTop;
    const top = Math.max(visibleTop, Math.min(visibleBottom, headerBottom));
    const readerCta = document.querySelector('.el-reader-cta');
    const ctaRect = readerCta?.getBoundingClientRect();
    const bottom = ctaRect && ctaRect.top < visibleBottom && ctaRect.bottom > visibleTop
      ? Math.min(visibleBottom, ctaRect.top) : visibleBottom;
    const gap = 12;
    // On very short screens, scale the scene down so its full height and the
    // navigation still fit between the reader's fixed header and sticky CTA.
    cameraViewport.style.maxWidth = '';
    cameraViewport.style.marginInline = '';
    let photoRect = cameraViewport.getBoundingClientRect();
    const belowPhoto = tourNavigation.getBoundingClientRect().bottom - photoRect.bottom;
    const roomForPhoto = bottom - top - gap * 2 - belowPhoto;
    if (roomForPhoto > 0 && photoRect.height > roomForPhoto) {
      cameraViewport.style.maxWidth = `${Math.floor(photoRect.width * roomForPhoto / photoRect.height)}px`;
      cameraViewport.style.marginInline = 'auto';
      photoRect = cameraViewport.getBoundingClientRect();
      moveCamera(selected?.dataset.stopCard, true);
    }
    const delta = photoRect.top - (top + gap);
    window.scrollTo({ top: Math.max(0, window.scrollY + delta), behavior: reducedMotion.matches ? 'auto' : 'smooth' });
  };
  const refreshCameraLayout = () => { moveCamera(selected?.dataset.stopCard, true); };
  if (window.ResizeObserver) new ResizeObserver(() => {
    if (cameraDimensions !== `${cameraViewport.clientWidth}:${cameraViewport.clientHeight}`) refreshCameraLayout();
  }).observe(cameraViewport);
  reducedMotion.addEventListener?.('change', refreshCameraLayout);

  const storageKey = 'el-iconostasis-completed-v1';
  const practiceIds = ['understand'];
  const parse = raw => {
    try { const value = JSON.parse(raw); return new Set(Array.isArray(value) ? value.filter(id => practiceIds.includes(id)) : []); }
    catch { return new Set(); }
  };
  const readProgress = () => { try { return parse(localStorage.getItem(storageKey)); } catch { return new Set(); } };
  let completed = readProgress(), selected = null, origin = null, stage = 'start', player = null, audioTicket = 0, audioEnabled = true;
  const recording = card => card?.dataset.recording;
  const audioToggle = one('[data-audio-toggle]');
  const refreshAudioToggle = () => {
    if (!audioToggle) return;
    audioToggle.setAttribute('aria-pressed', String(audioEnabled));
    const label = audioEnabled ? 'إيقاف الشرح الصوتي' : 'تشغيل الشرح الصوتي';
    audioToggle.setAttribute('aria-label', label);
    audioToggle.title = label;
    audioToggle.querySelector('[data-audio-on]').toggleAttribute('hidden', !audioEnabled);
    audioToggle.querySelector('[data-audio-off]').toggleAttribute('hidden', audioEnabled);
  };
  const stopAudio = () => {
    audioTicket++;
    if (player) { player.pause(); player.removeAttribute('src'); player.load(); }
    all('[data-audio-status]').forEach(status => { status.textContent = ''; });
    all('[data-audio-retry]').forEach(button => { button.hidden = true; });
  };
  const play = card => {
    stopAudio();
    if (!audioEnabled || !recording(card)) return;
    if (!player) { player = document.createElement('audio'); player.preload = 'none'; root.append(player); }
    const ticket = audioTicket;
    const status = card.querySelector('[data-audio-status]');
    const retry = card.querySelector('[data-audio-retry]');
    const failed = () => {
      if (ticket !== audioTicket || !status) return;
      status.textContent = 'مش قادرين نشغّل التسجيل. تقدر تقرأ الشرح أو تحاول تاني.';
      if (retry) retry.hidden = false;
    };
    player.onerror = failed;
    player.onended = () => { if (ticket === audioTicket && status) status.textContent = ''; };
    player.src = recording(card);
    try { Promise.resolve(player.play()).catch(failed); } catch { failed(); }
  };
  const refreshProgress = () => {
    all('[data-practice-state]').forEach(item => { item.textContent = completed.has(item.dataset.practiceState) ? 'جرّبتها ✓' : ''; });
  };
  const restoreCards = () => {
    sourceCards.forEach(card => { homes.get(card).after(card); card.hidden = card.dataset.stopCard !== 'about'; });
  };
  const clearCard = (resetCamera = true) => {
    stopAudio(); restoreCards(); selected = null; delete root.dataset.currentStop; panel.hidden = true;
    all('[data-open-stop]').forEach(control => { control.setAttribute('aria-pressed', 'false'); });
    if (resetCamera) moveCamera(null, true); refreshTourNavigation();
  };
  const showView = id => {
    views.forEach(view => { view.hidden = view.dataset.galleryView !== id; });
    all('[data-view-choice]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.viewChoice === id)));
  };
  const openCard = (id, control, focus = true) => {
    const card = cards.find(item => item.dataset.stopCard === id);
    if (!card) return;
    clearCard(false); selected = card; root.dataset.currentStop = id; origin = control || origin;
    if (card.dataset.view) showView(card.dataset.view);
    card.hidden = false; cardSlot.append(card); panel.hidden = false; panel.scrollTop = 0;
    const title = card.querySelector('h4'); panel.setAttribute('aria-labelledby', title.id);
    all('[data-open-stop]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.openStop === id)));
    one('[data-stop-position]').textContent = `محطة ${cards.indexOf(card) + 1} من ${cards.length}`;
    if (focus) {
      title.tabIndex = -1; title.focus({ preventScroll: true });
      panel.scrollIntoView({ block: 'nearest', behavior: 'instant' });
    }
    refreshTourNavigation(); moveCamera(id); play(card);
  };
  const chooseStage = (id, focus = true) => {
    if (!stages.has(id)) return;
    clearCard(); stage = id; root.dataset.currentStage = id;
    all('[data-stage]').forEach(section => { section.hidden = section.dataset.stage !== id; });
    all('[data-stage-link]').forEach(link => { if (link.dataset.stageLink === id) link.setAttribute('aria-current', 'step'); else link.removeAttribute('aria-current'); });
    if (focus) { const heading = one(`[data-stage="${id}"] h3`); heading.tabIndex = -1; heading.focus({ preventScroll: true }); heading.scrollIntoView({ block: 'start', behavior: 'instant' }); }
  };
  all('[data-stage-link]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault();
    const hash = `#iconostasis-${link.dataset.stageLink}`;
    if (location.hash !== hash) history.pushState(null, '', hash);
    chooseStage(link.dataset.stageLink);
  }));
  const stageFromHash = () => { const id = location.hash ? location.hash.replace(/^#iconostasis-/, '') : 'start'; if (stages.has(id) && id !== stage) chooseStage(id); };
  window.addEventListener('hashchange', stageFromHash);
  all('[data-view-choice]').forEach(button => button.addEventListener('click', () => { clearCard(); showView(button.dataset.viewChoice); }));
  all('[data-open-stop]').forEach(button => button.addEventListener('click', () => openCard(button.dataset.openStop, button)));
  const closePanel = () => { const control = origin; clearCard(); if (control?.getClientRects().length) control.focus(); else one('[data-stop-list] button').focus(); };
  one('[data-close-card]').addEventListener('click', closePanel);
  root.addEventListener('keydown', event => { if (event.key === 'Escape' && selected) { event.preventDefault(); closePanel(); } });
  all('[data-stop-shift]').forEach(button => button.addEventListener('click', () => {
    const index = cards.indexOf(selected), shift = Number(button.dataset.stopShift);
    if (index === cards.length - 1 && shift === 1) {
      history.pushState(null, '', '#iconostasis-practice'); chooseStage('practice'); return;
    }
    const next = cards[Math.max(0, Math.min(cards.length - 1, index + shift))];
    openCard(next.dataset.stopCard, one(`[data-stop-list] [data-open-stop="${next.dataset.stopCard}"]`), !compactTour.matches);
    if (compactTour.matches) {
      (button.disabled ? one('[data-stop-shift="1"]') : button).focus({ preventScroll: true });
      navigationStatus.textContent = `محطة ${cards.indexOf(next) + 1} من ${cards.length}: ${next.querySelector('h4').textContent.trim()}`;
      requestAnimationFrame(() => { if (selected === next) scrollToTourNavigation(); });
    }
  }));
  audioToggle?.addEventListener('click', () => {
    audioEnabled = !audioEnabled;
    refreshAudioToggle();
    if (audioEnabled && selected) play(selected);
    else stopAudio();
  });
  refreshAudioToggle();
  all('[data-audio-retry]').forEach(button => button.addEventListener('click', () => play(button.closest('[data-recording]'))));
  document.addEventListener('visibilitychange', () => { if (document.hidden) stopAudio(); });
  window.addEventListener('pagehide', stopAudio);
  document.addEventListener('click', event => { if (event.target.closest('a[href]')) stopAudio(); });
  all('[data-answer-choice]').forEach(button => button.addEventListener('click', () => {
    const question = button.closest('[data-mcq]');
    delete question.dataset.correct;
    question.querySelectorAll('[data-answer-choice]').forEach(choice => {
      choice.setAttribute('aria-pressed', String(choice === button));
      delete choice.dataset.correct;
      delete choice.dataset.evaluated;
    });
    question.querySelector('[data-check-answer]').disabled = false;
    question.querySelector('[data-answer-feedback]').textContent = '';
  }));
  all('[data-check-answer]').forEach(button => button.addEventListener('click', () => {
    const question = button.closest('[data-mcq]');
    const choice = question.querySelector('[data-answer-choice][aria-pressed="true"]');
    if (!choice) return;
    const correct = choice.dataset.answerChoice === question.dataset.answer;
    question.dataset.correct = String(correct);
    choice.dataset.evaluated = correct ? 'correct' : 'wrong';
    if (correct) choice.dataset.correct = 'true';
    question.querySelector('[data-answer-feedback]').textContent = `${correct ? 'بالظبط! ' : 'جرّب إجابة تانية. '}${question.querySelector('[data-explanation]').textContent}`;
    const solved = all('[data-mcq]').every(item => item.dataset.correct === 'true');
    window.ElearningExerciseFeedback?.play(question, solved ? 'complete' : correct ? 'correct' : 'wrong');
    if (solved) {
      readProgress().forEach(id => completed.add(id)); completed.add('understand');
      try { localStorage.setItem(storageKey, JSON.stringify([...completed].sort())); } catch { /* In-memory practice is still usable. */ }
      refreshProgress();
    }
  }));
  window.addEventListener('storage', event => { if (event.key === storageKey) { parse(event.newValue).forEach(id => completed.add(id)); refreshProgress(); } });
  all('[data-gallery-view] img').forEach(img => {
    const failed = () => { img.closest('figure').querySelector('[data-image-error]').hidden = false; };
    img.addEventListener('error', failed);
    if (img.complete && !img.naturalWidth) failed();
  });

  const placement = one('[data-a11]');
  if (placement) {
    const game = placement.querySelector('[data-a11-game]');
    const fallback = placement.querySelector('[data-a11-fallback]');
    const bank = game.querySelector('[data-a11-bank]');
    const pieces = [...bank.querySelectorAll('[data-a11-piece]')];
    const targets = [...game.querySelectorAll('[data-a11-target]')];
    const targetsById = new Map(targets.map(target => [target.dataset.a11Target, target]));
    const viewport = game.querySelector('[data-a11-scene]');
    const prompt = game.querySelector('[data-a11-prompt]');
    const feedback = game.querySelector('[role="status"]');
    const next = game.querySelector('[data-a11-next]');
    const placementPrompt = prompt.textContent;
    const explanations = new Map([...fallback.querySelectorAll('[data-a11-explanation]')]
      .map(item => [item.dataset.a11Explanation, item.textContent]));
    const matched = new Set();
    let selectedPiece = null;
    let recognizing = false;
    let recognized = false;
    let drag = null;
    let suppressClick = false;

    const selectPiece = piece => {
      selectedPiece = piece;
      pieces.forEach(button => button.setAttribute('aria-pressed', String(button === piece)));
    };
    const clearMatches = () => {
      [...pieces, ...targets].forEach(button => {
        button.removeAttribute('data-matched');
        button.removeAttribute('aria-disabled');
      });
      pieces.forEach(piece => { piece.querySelector('[data-a11-check]').hidden = true; });
    };
    const tryTarget = (target, keyboard = false) => {
      const id = target?.dataset.a11Target;
      if (recognizing) {
        if (recognized) return;
        recognized = id === 'supper';
        window.ElearningExerciseFeedback?.play(placement, recognized ? 'complete' : 'wrong');
        feedback.textContent = recognized ? `أيوه! ${explanations.get('supper')}` : 'جرّب مكان تاني.';
        return;
      }
      if (!selectedPiece) {
        feedback.textContent = placementPrompt;
        return;
      }
      if (selectedPiece.dataset.a11Piece !== id) {
        window.ElearningExerciseFeedback?.play(placement, 'wrong');
        feedback.textContent = 'جرّب مكان تاني للقطعة دي.';
        return;
      }
      matched.add(id);
      window.ElearningExerciseFeedback?.play(placement, matched.size === pieces.length ? 'complete' : 'correct');
      [selectedPiece, target].forEach(button => {
        button.setAttribute('data-matched', '');
        button.setAttribute('aria-disabled', 'true');
      });
      selectedPiece.querySelector('[data-a11-check]').hidden = false;
      selectPiece(null);
      feedback.textContent = `أيوه! ${explanations.get(id)}`;
      next.hidden = matched.size !== pieces.length;
      if (keyboard) {
        const nextControl = pieces.find(piece => !matched.has(piece.dataset.a11Piece)) ?? next;
        nextControl.focus();
      }
    };
    bank.addEventListener('click', event => {
      const piece = event.target.closest('[data-a11-piece]');
      if (!piece || (suppressClick && event.detail !== 0) || matched.has(piece.dataset.a11Piece)) return;
      selectPiece(selectedPiece === piece ? null : piece);
      feedback.textContent = selectedPiece ? 'دلوقتي دوس على مكان القطعة في الصورة.' : placementPrompt;
    });
    bank.addEventListener('dragstart', event => event.preventDefault());
    bank.addEventListener('pointerdown', event => {
      const piece = event.target.closest('[data-a11-piece]');
      if (drag || !event.isPrimary || event.button !== 0) return;
      suppressClick = false;
      if (!piece || matched.has(piece.dataset.a11Piece)) return;
      drag = { piece, pointerId: event.pointerId, x: event.clientX, y: event.clientY, ghost: null };
      piece.setPointerCapture(event.pointerId);
    });
    bank.addEventListener('pointermove', event => {
      if (drag?.pointerId !== event.pointerId) return;
      if (!drag.ghost) {
        if (Math.hypot(event.clientX - drag.x, event.clientY - drag.y) < 7) return;
        const crop = drag.piece.querySelector('[data-a11-crop]');
        const target = targetsById.get(drag.piece.dataset.a11Piece);
        drag.ghost = crop.cloneNode(true);
        drag.ghost.dataset.a11Ghost = '';
        drag.ghost.style.width = `${target.getBoundingClientRect().width}px`;
        document.body.append(drag.ghost);
        selectPiece(drag.piece);
        feedback.textContent = '';
      }
      drag.ghost.style.left = `${event.clientX}px`;
      drag.ghost.style.top = `${event.clientY}px`;
    });
    const endDrag = event => {
      if (drag?.pointerId !== event.pointerId) return;
      const ghost = drag.ghost;
      drag = null;
      if (!ghost) return;
      ghost.remove();
      suppressClick = true;
      if (event.type === 'pointerup') {
        const target = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-a11-target]');
        tryTarget(viewport.contains(target) ? target : null);
      }
    };
    ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(type => bank.addEventListener(type, endDrag));
    viewport.addEventListener('click', event => {
      const target = event.target.closest('[data-a11-target]');
      if (target || recognizing || selectedPiece) tryTarget(target, event.detail === 0);
    });
    next.addEventListener('click', () => {
      recognizing = true;
      game.dataset.a11Phase = 'recognition';
      bank.hidden = true;
      next.hidden = true;
      clearMatches();
      feedback.textContent = '';
      prompt.textContent = 'فين العشاء الرباني؟';
      prompt.focus();
    });
    game.querySelector('[data-a11-reset]').addEventListener('click', () => {
      recognizing = false;
      recognized = false;
      matched.clear();
      selectPiece(null);
      clearMatches();
      delete game.dataset.a11Phase;
      bank.hidden = false;
      next.hidden = true;
      feedback.textContent = '';
      prompt.textContent = placementPrompt;
      prompt.focus();
    });

    // Reuse the unmarked review artwork without copying the tour controls or camera.
    const scene = one('[data-stage="review"] .parish-scene').cloneNode(true);
    viewport.prepend(scene);
    const crops = pieces.map(piece => {
      const id = piece.dataset.a11Piece;
      const target = targetsById.get(id);
      const [x, y, width, height] = ['--x', '--y', '--w', '--h'].map(name => parseFloat(target.style.getPropertyValue(name)));
      const ratio = (width / height) * 1.5;
      const crop = document.createElement('span');
      crop.className = 'parish-puzzle-crop';
      crop.dataset.a11Crop = id;
      crop.setAttribute('aria-hidden', 'true');
      crop.style.setProperty('--piece-ratio', ratio);
      crop.style.setProperty('--piece-width', `${ratio * 3.75}rem`);
      const art = document.createElement('span');
      art.className = scene.className;
      art.append(...scene.cloneNode(true).childNodes);
      art.style.width = `${10000 / width}%`;
      art.style.left = `${-100 * x / width}%`;
      art.style.top = `${-100 * y / height}%`;
      crop.append(art);
      piece.querySelector('[data-a11-slot]').append(crop);
      return crop;
    });
    const images = [scene, ...crops].flatMap(art => [...art.querySelectorAll('img')]);
    Promise.all(images.map(img => img.decode())).then(() => {
      game.hidden = false;
      fallback.hidden = true;
    }, () => {
      placement.querySelector('[data-a11-image-error]').hidden = false;
    });
  }
  all('[data-enhanced]').forEach(item => { item.hidden = false; });
  root.dataset.enhanced = 'true'; showView('overview'); chooseStage('start', false); stageFromHash(); refreshProgress();
})();
