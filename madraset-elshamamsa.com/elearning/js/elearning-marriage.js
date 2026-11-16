(() => {
  'use strict';
  const root = document.querySelector('[data-elearning-activity="marriage"]');
  if (!root) return;
  const all = selector => [...root.querySelectorAll(selector)];
  const one = selector => root.querySelector(selector);
  const stages = all('[data-stage]'), stops = all('[data-stop]');
  const validStops = new Set(stops.map(item => item.dataset.stop));
  const validQuestions = new Set(all('[data-mcq]').map(item => item.dataset.mcq));
  const visited = new Set(), correct = new Set();
  const storageKey = 'el-marriage-progress-v1';
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const digits = new Intl.NumberFormat('ar-EG');
  let stage = 'start', index = 0, enabled = true, player = null, ticket = 0;
  let reveal = null, sceneMotion = null, framePending = false;
  try {
    const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
    if (Array.isArray(saved.visited)) saved.visited.forEach(id => { if (validStops.has(id)) visited.add(id); });
    if (saved.revision === 2 && Array.isArray(saved.correct)) saved.correct.forEach(id => { if (validQuestions.has(id)) correct.add(id); });
  } catch { /* Browser storage is optional and never controls LMS completion. */ }
  // Only a contiguous prefix can restore the ordered discovery journey.
  let gap = false;
  stops.forEach(stop => { if (!visited.has(stop.dataset.stop)) gap = true; if (gap) visited.delete(stop.dataset.stop); });
  const frontier = () => { const next = stops.findIndex(stop => !visited.has(stop.dataset.stop)); return next < 0 ? stops.length : next; };
  const canOpen = next => frontier() === stops.length || next === frontier() || (next === index && visited.has(stops[next]?.dataset.stop));
  const progress = () => {
    all('[data-open-stop]').forEach(link => {
      const next = stops.findIndex(stop => stop.dataset.stop === link.dataset.openStop);
      const allowed = canOpen(next);
      link.setAttribute('aria-disabled', String(!allowed));
      link.tabIndex = allowed ? 0 : -1;
      link.dataset.nextStop = String(next === frontier());
      const label = link.querySelector('[data-visited-label]');
      if (label) label.hidden = !visited.has(link.dataset.openStop);
      if (link.hasAttribute('data-box-stop')) {
        const title = stops.find(item => item.dataset.stop === link.dataset.openStop).querySelector('h4').textContent.split(' — ')[0];
        link.setAttribute('aria-label', `${title}، ${visited.has(link.dataset.openStop) ? 'زُرتها' : 'لسه ما زُرتهاش'}`);
      }
    });
    one('[data-local-progress]').textContent = `راجعت ${digits.format(visited.size)} من ${digits.format(stops.length)} رموز، واتدرّبت على ${digits.format(correct.size)} من ${digits.format(validQuestions.size)} أسئلة. تقدر تعيدها في أي وقت.`;
    try { localStorage.setItem(storageKey, JSON.stringify({ revision: 2, visited: [...visited], correct: [...correct] })); } catch { /* Keep learning available in memory. */ }
  };
  const current = () => stage === 'tour' ? stops[index] : stages.find(item => item.dataset.stage === stage);
  const stopNarrationMotion = () => all('[data-narrating]').forEach(image => image.removeAttribute('data-narrating'));
  const stopAudio = () => {
    stopNarrationMotion();
    ticket += 1;
    if (player) { player.onerror = null; player.pause(); player.removeAttribute('src'); player.load(); }
    all('[data-audio-status]').forEach(item => { item.textContent = ''; });
  };
  const play = () => {
    stopAudio();
    const card = current();
    if (!enabled || document.hidden || !card?.dataset.recording) return;
    if (!player) {
      player = document.createElement('audio'); player.preload = 'none'; root.append(player);
      player.addEventListener('playing', () => {
        if (!enabled || document.hidden || reduced.matches) return;
        const image = stage === 'tour' ? one(`[data-scene="${stops[index].dataset.stop}"] img`) : current()?.querySelector('[data-narration-image]');
        if (image) {
          image.dataset.narrating = 'true';
          const scene = image.closest('[data-scene]');
          if (scene) scene.dataset.narrating = 'true';
        }
      });
      ['pause', 'ended', 'error', 'waiting'].forEach(event => player.addEventListener(event, stopNarrationMotion));
    }
    const revision = ticket;
    const failed = () => {
      if (revision !== ticket || card !== current()) return;
      stopNarrationMotion();
      card.querySelector('[data-audio-status]').textContent = 'الشرح الصوتي غير متاح دلوقتي. تقدر تقرأ الشرح أو تضغط «اسمع تاني».';
    };
    player.onerror = failed;
    player.src = card.dataset.recording;
    try { Promise.resolve(player.play()).catch(failed); } catch { failed(); }
  };
  const refreshAudio = () => {
    const button = one('[data-audio-toggle]');
    button.setAttribute('aria-pressed', String(enabled));
    button.setAttribute('aria-label', enabled ? 'إيقاف الشرح الصوتي' : 'تشغيل الشرح الصوتي');
    button.querySelector('[data-audio-on]').hidden = !enabled;
    button.querySelector('[data-audio-off]').hidden = enabled;
  };
  const cancelMotion = () => { reveal?.cancel(); reveal = null; sceneMotion?.cancel(); sceneMotion = null; };
  const clearance = () => {
    const offset = window.visualViewport?.offsetTop || 0;
    const header = (document.querySelector('body > header .fixed-top') || document.querySelector('body > header .navbar') || document.querySelector('body > header'))?.getBoundingClientRect();
    const top = Math.max(offset, header && header.top <= offset && header.bottom > offset ? header.bottom : offset);
    const end = offset + (window.visualViewport?.height || window.innerHeight);
    const footer = document.querySelector('.el-reader-cta')?.getBoundingClientRect();
    return { top, bottom: footer && footer.top < end && footer.bottom > top ? footer.top : end };
  };
  const placeNames = destination => {
    const names = one('[data-object-list]');
    if (names.parentElement === destination) return;
    const focused = names.contains(document.activeElement) ? document.activeElement : null;
    destination.append(names);
    focused?.focus({preventScroll: true});
  };
  const fit = (align = false) => {
    if (stage !== 'tour') return;
    // Keep both pictures together; put the named alternatives after them on phones.
    const phoneChoices = one('[data-tour-object-slot]');
    placeNames(window.innerWidth < 768 && phoneChoices ? phoneChoices : one('[data-open-box-image]'));
    const {top, bottom} = clearance();
    const nav = one('[data-tour-nav]'), visual = one('[data-tour-visual]');
    const sideBySide = window.innerWidth >= 768 || window.matchMedia('(orientation: landscape)').matches;
    const available = bottom - top - nav.getBoundingClientRect().height - 48;
    const pictureBudget = sideBySide ? available : (available - 24) / 2;
    const boxWidth = one('[data-tour-box-slot]').clientWidth;
    const height = Math.max(64, Math.min(420, pictureBudget, visual.clientWidth * 2 / 3, boxWidth * 2 / 3));
    const old = parseFloat(visual.style.getPropertyValue('--el-marriage-scene-height'));
    // Reader sticky-footer geometry can change fractionally during scroll.
    if (!Number.isFinite(old) || Math.abs(old - height) >= 1) {
      visual.style.setProperty('--el-marriage-scene-height', `${height}px`);
      root.style.setProperty('--el-marriage-box-height', `${height}px`);
    }
    root.style.setProperty('--el-marriage-sticky-top', `${top + 12}px`);
    if (align) {
      const anchor = one('[data-tour-layout]');
      const delta = anchor.getBoundingClientRect().top - top - 12;
      if (Math.abs(delta) >= 2) window.scrollTo({top: Math.max(0, window.scrollY + delta), behavior: reduced.matches ? 'auto' : 'smooth'});
    }
  };
  const focusTitle = item => { item.querySelector('h3,h4')?.focus({preventScroll: true}); };
  let referenceFrame = null;
  const removeReferenceVideo = () => {
    referenceFrame?.remove(); referenceFrame = null;
    const slot = one('[data-marriage-video]'); if (slot) slot.hidden = true;
  };
  const mountReferenceVideo = () => {
    const slot = one('[data-marriage-video]');
    if (!slot || referenceFrame) return;
    // Fixed reference only: authored HTML remains inert and cannot supply a frame URL.
    referenceFrame = document.createElement('iframe');
    referenceFrame.src = 'https://www.youtube.com/embed/BNAd9rKfxeg?start=5';
    referenceFrame.title = 'فيديو شرح طقس الإكليل — من الثانية الخامسة';
    referenceFrame.allow = 'encrypted-media; picture-in-picture; fullscreen';
    referenceFrame.referrerPolicy = 'strict-origin-when-cross-origin';
    referenceFrame.allowFullscreen = true;
    slot.replaceChildren(referenceFrame); slot.hidden = false;
  };
  const updateStop = (next, {playback = true, focus = null, align = true, recordVisit = true} = {}) => {
    stopAudio(); cancelMotion();
    const requested = Math.max(0, Math.min(stops.length - 1, next));
    index = canOpen(requested) ? requested : Math.min(frontier(), stops.length - 1);
    const selected = stops[index];
    stops.forEach(item => { item.hidden = item !== selected; });
    all('[data-scene]').forEach(item => { item.hidden = item.dataset.scene !== selected.dataset.stop; });
    all('[data-box-stop],[data-object-list] [data-open-stop]').forEach(link => {
      if (link.dataset.openStop === selected.dataset.stop) {
        link.setAttribute('aria-current', 'step');
      }
      else link.removeAttribute('aria-current');
    });
    if (recordVisit) visited.add(selected.dataset.stop);
    progress();
    if (focus instanceof HTMLElement) focus.focus({preventScroll: true});
    else if (focus) focusTitle(selected);
    fit(align);
    const visual = one(`[data-scene="${selected.dataset.stop}"]`);
    if (!reduced.matches && visual.animate) sceneMotion = visual.animate([{opacity: .45, transform: 'scale(.98)'},{opacity: 1, transform: 'scale(1)'}], {duration: 280, easing: 'ease-out'});
    if (playback) play();
  };
  const showStage = (id, {playback = true, focus = true} = {}) => {
    if (!stages.some(item => item.dataset.stage === id)) return;
    stopAudio(); cancelMotion(); stage = id;
    if (id === 'sequence') mountReferenceVideo(); else removeReferenceVideo();
    stages.forEach(item => { item.hidden = item.dataset.stage !== id; });
    all('nav [data-stage-link]').forEach(link => {
      if (link.dataset.stageLink === id) link.setAttribute('aria-current', 'step');
      else link.removeAttribute('aria-current');
    });
    const selected = current(), controls = one('[data-shared-audio]');
    controls.hidden = !selected?.dataset.recording && id !== 'tour';
    if (id === 'tour') {
      one('[data-tour-box-slot]').append(one('[data-box]'));
      one('[data-box]').firstElementChild.hidden = true;
      one('[data-open-box-image]').hidden = false;
      one('[data-open-box]').hidden = true;
      one('[data-audio-slot]').append(controls);
      updateStop(index, {playback, focus: focus ? true : null, align: focus, recordVisit: playback});
    } else {
      placeNames(one('[data-open-box-image]'));
      if (id === 'start') one('[data-start-box-slot]').append(one('[data-box]'));
      selected.querySelector('h3').after(controls);
      if (focus) {
        focusTitle(selected);
        const {top} = clearance();
        window.scrollTo({top: Math.max(0, window.scrollY + selected.getBoundingClientRect().top - top - 12), behavior: reduced.matches ? 'auto' : 'smooth'});
      }
      if (playback) play();
    }
  };
  all('[data-stage-link]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault(); showStage(link.dataset.stageLink);
  }));
  one('[data-focus-box]').addEventListener('click', () => {
    const selected = one('[data-box-stop][aria-current="step"]') || one('[data-box-stop]');
    selected.focus({preventScroll: true});
    const {top} = clearance();
    window.scrollTo({top: Math.max(0, window.scrollY + one('[data-box]').getBoundingClientRect().top - top - 12), behavior: reduced.matches ? 'auto' : 'smooth'});
  });
  all('[data-open-stop]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault();
    if (link.getAttribute('aria-disabled') === 'true') return;
    index = stops.findIndex(item => item.dataset.stop === link.dataset.openStop);
    if (stage !== 'tour') showStage('tour', {playback: false, focus: false});
    updateStop(index, {focus: true});
  }));
  const navigateBox = event => {
    if (!['ArrowLeft','ArrowRight','Home','End'].includes(event.key)) return;
    const link = event.target.closest('[data-open-stop]'); if (!link) return;
    event.preventDefault();
    const links = [...event.currentTarget.querySelectorAll('[data-open-stop]')].filter(item => item.getAttribute('aria-disabled') !== 'true');
    const next = event.key === 'Home' ? 0 : event.key === 'End' ? links.length - 1 : Math.max(0, Math.min(links.length - 1, links.indexOf(link) + (event.key === 'ArrowLeft' ? 1 : -1)));
    const selectedIndex = stops.findIndex(item => item.dataset.stop === links[next].dataset.openStop);
    if (stage !== 'tour') { index = selectedIndex; showStage('tour', {playback: false, focus: false}); }
    updateStop(selectedIndex, {focus: links[next]});
  };
  all('[data-object-list],.el-marriage__hotspots').forEach(nav => nav.addEventListener('keydown', navigateBox));
  one('[data-audio-toggle]').addEventListener('click', () => { enabled = !enabled; refreshAudio(); if (enabled) play(); else stopAudio(); });
  all('[data-replay]').forEach(button => button.addEventListener('click', () => { enabled = true; refreshAudio(); play(); }));
  all('[data-mcq]').forEach(question => question.addEventListener('click', event => {
    const answer = event.target.closest('[data-answer]'); if (!answer) return;
    question.querySelectorAll('[data-answer]').forEach(item => { item.removeAttribute('data-evaluated'); item.setAttribute('aria-pressed', 'false'); });
    const right = answer.dataset.answer === 'correct';
    window.ElearningExerciseFeedback?.play(question, right ? 'correct' : 'wrong');
    answer.dataset.evaluated = right ? 'correct' : 'wrong'; answer.setAttribute('aria-pressed', 'true');
    question.querySelector('[data-answer-feedback]').textContent = `${right ? 'صح! ' : 'جرّب تاني. '}${question.dataset.explanation}`;
    if (right) { correct.add(question.dataset.mcq); progress(); }
  }));
  all('img').forEach(image => {
    const failed = () => { const text = image.closest('figure')?.querySelector('[data-image-error]'); if (text) text.hidden = false; };
    image.addEventListener('error', failed);
    image.addEventListener('load', () => { const text = image.closest('figure')?.querySelector('[data-image-error]'); if (text) text.hidden = true; fit(); });
    if (image.complete && !image.naturalWidth) failed();
  });
  one('[data-open-box]').hidden = false;
  one('[data-open-box]').addEventListener('click', () => {
    cancelMotion();
    const box = one('[data-box]');
    box.firstElementChild.hidden = true; one('[data-open-box-image]').hidden = false;
    one('[data-open-box]').hidden = true;
    one('[data-box-stop]').focus({preventScroll: true});
    if (!reduced.matches && box.animate) reveal = box.animate([{opacity: .5, transform: 'scale(.98)'},{opacity: 1, transform: 'scale(1)'}], {duration:700,easing:'ease-out'});
    play();
  });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) { stopAudio(); cancelMotion(); removeReferenceVideo(); }
    else if (stage === 'sequence') mountReferenceVideo();
  });
  window.addEventListener('pagehide', () => { stopAudio(); cancelMotion(); removeReferenceVideo(); });
  window.addEventListener('beforeunload', () => { stopAudio(); cancelMotion(); removeReferenceVideo(); });
  window.addEventListener('resize', () => fit()); window.visualViewport?.addEventListener('resize', () => fit());
  window.addEventListener('scroll', () => {
    if (framePending) return; framePending = true;
    requestAnimationFrame(() => { framePending = false; fit(); });
  }, {passive:true});
  reduced.addEventListener('change', () => { if (reduced.matches) { cancelMotion(); stopNarrationMotion(); } });
  const enterHash = () => {
    const hash = window.location.hash.slice(1);
    const selected = stops.find(item => item.id === hash || (item.dataset.stop === 'advice' && hash === 'marriage-advice'));
    if (selected) { const requested = stops.indexOf(selected); index = canOpen(requested) ? requested : Math.min(frontier(), stops.length - 1); showStage('tour', {playback:false,focus:false}); }
    else showStage(stages.find(item => item.id === hash)?.dataset.stage || 'start', {playback:false,focus:false});
  };
  window.addEventListener('hashchange', enterHash);
  // The reader assets deploy before HTML: hide legacy photo buttons during that interval.
  all('[data-shift]').forEach(item => { item.hidden = true; });
  all('[data-tour-nav]').forEach(item => { item.hidden = false; });
  root.dataset.enhanced = 'true'; refreshAudio(); progress(); enterHash();
})();
