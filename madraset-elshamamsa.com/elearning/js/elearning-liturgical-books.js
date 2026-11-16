(() => {
  'use strict';
  const root = document.querySelector('[data-elearning-activity="liturgical-books"]');
  if (!root) return;
  const all = selector => [...root.querySelectorAll(selector)];
  const one = selector => root.querySelector(selector);
  const stages = all('[data-stage]');
  const groups = Object.fromEntries(['books', 'readings'].map(name => [name, all(`[data-card][data-gallery="${name}"]`)]));
  const position = { books: 0, readings: 0 };
  const valid = new Set(all('[data-mcq]').map(question => question.dataset.mcq));
  const storageKey = 'el-liturgical-books-completed-v1';
  const digits = new Intl.NumberFormat('ar-EG');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  let stage = 'start', player = null, ticket = 0, enabled = true, swipe = null;
  let transitionTicket = 0, transitionAnimations = [];
  const cancelTransition = () => {
    transitionTicket += 1;
    transitionAnimations.forEach(animation => animation.cancel());
    transitionAnimations = [];
    all('[data-reading-lens]').forEach(lens => { lens.hidden = true; });
  };
  const completed = new Set();
  try {
    const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
    if (Array.isArray(saved)) saved.forEach(id => { if (valid.has(id)) completed.add(id); });
  } catch { /* Browser-local practice is optional. */ }
  const progress = () => {
    one('[data-practice-progress]').textContent = completed.size
      ? `اتدرّبت على ${digits.format(completed.size)} من ${digits.format(valid.size)} أسئلة. تقدر تعيدها في أي وقت.`
      : 'تقدر ترجع لأي كتاب أو تجرّب الأسئلة براحتك.';
    try { localStorage.setItem(storageKey, JSON.stringify([...completed])); } catch { /* Keep learning available. */ }
  };
  const stop = () => {
    ticket += 1;
    if (player) {
      player.onerror = null;
      player.pause();
      player.removeAttribute('src');
      player.load();
    }
    all('[data-audio-status]').forEach(item => { item.textContent = ''; });
    all('[data-audio-retry]').forEach(item => { item.hidden = true; });
  };
  const current = () => groups[stage]?.[position[stage]];
  const refreshToggle = () => {
    const button = one('[data-audio-toggle]');
    button.setAttribute('aria-pressed', String(enabled));
    button.setAttribute('aria-label', enabled ? 'إيقاف الشرح الصوتي' : 'تشغيل الشرح الصوتي');
    button.querySelector('[data-audio-on]').toggleAttribute('hidden', !enabled);
    button.querySelector('[data-audio-off]').toggleAttribute('hidden', enabled);
  };
  const play = () => {
    stop();
    const card = current();
    if (!card || !enabled || document.hidden) return;
    if (!player) { player = document.createElement('audio'); player.preload = 'none'; root.append(player); }
    const revision = ticket;
    const failure = () => {
      if (revision !== ticket || card !== current()) return;
      card.querySelector('[data-audio-status]').textContent = 'الصوت مش متاح دلوقتي. تقدر تقرأ الشرح أو تحاول تاني.';
      card.querySelector('[data-audio-retry]').hidden = false;
    };
    player.onerror = failure;
    player.src = card.dataset.recording;
    try { player.play().catch(failure); } catch { failure(); }
  };
  const focusHeading = element => {
    const heading = element.querySelector('h3,h4');
    if (heading) { heading.tabIndex = -1; heading.focus({ preventScroll: true }); }
  };
  const fit = (align = false) => {
    const card = current();
    const visual = card?.querySelector('[data-card-visual]');
    const image = visual?.querySelector('.el-books__image');
    const saints = visual?.querySelector('[data-saint-group]');
    if (!image && !saints) return;
    const viewportTop = window.visualViewport?.offsetTop || 0;
    const navbar = (document.querySelector('body > header .fixed-top') || document.querySelector('body > header .navbar') || document.querySelector('body > header'))?.getBoundingClientRect();
    const top = Math.max(viewportTop, navbar && navbar.bottom > viewportTop && navbar.top <= viewportTop ? navbar.bottom : viewportTop);
    const viewportBottom = viewportTop + (window.visualViewport?.height || window.innerHeight);
    const footer = document.querySelector('.el-reader-cta')?.getBoundingClientRect();
    const bottom = footer && footer.top < viewportBottom && footer.bottom > top ? footer.top : viewportBottom;
    const navHeight = one(`[data-gallery-nav="${stage}"]`)?.getBoundingClientRect().height || 60;
    const strip = one(`[data-gallery-list="${stage}"]`);
    const reveal = visual.querySelector('[data-open-readings]');
    const available = bottom - top - navHeight - (strip?.getBoundingClientRect().height || 0) - 64 - (reveal ? reveal.getBoundingClientRect().height + 16 : 0);
    if (image) {
      const size = Math.max(48, Math.min(420, available));
      if (!image.style.maxHeight || Math.abs(parseFloat(image.style.maxHeight) - size) >= 1) image.style.maxHeight = `${size}px`;
    }
    if (saints) {
      const count = saints.querySelectorAll('[data-saint]').length;
      const compact = (window.visualViewport?.height || window.innerHeight) <= 480 || available < 300;
      [...saints.children].forEach(column => {
        if (!column.dataset.originalColumns) column.dataset.originalColumns = column.className;
        column.className = compact ? 'col' : column.dataset.originalColumns;
      });
      // The existing MDB bundle retains col-md-3, not col-sm-3.
      const narrow = window.innerWidth < 768;
      const rows = compact ? 1 : count === 5 ? (narrow ? 3 : 2) : count === 4 && narrow ? 2 : 1;
      const caption = Math.max(32, ...[...saints.querySelectorAll('figcaption')].map(item => item.getBoundingClientRect().height));
      const heading = visual.querySelector('[data-reading-name]')?.getBoundingClientRect().height || 0;
      // Reserve the same portrait area for every reading so navigation stays put.
      saints.style.minHeight = `${Math.max(0, available - heading - 16)}px`;
      const size = Math.max(compact ? 32 : 40, Math.min(150, (available - heading - 16 - rows * (caption + 12)) / rows));
      const previous = parseFloat(visual.style.getPropertyValue('--el-books-avatar-size'));
      // Ignore subpixel changes caused by sticky-footer scroll anchoring.
      if (!Number.isFinite(previous) || Math.abs(previous - size) >= 1) visual.style.setProperty('--el-books-avatar-size', `${size}px`);
    }
    const anchor = stage === 'readings' ? visual : strip;
    if (align && anchor) window.scrollTo({ top: Math.max(0, window.scrollY + anchor.getBoundingClientRect().top - top - 12), behavior: reduced.matches ? 'auto' : 'smooth' });
  };
  const showCard = (group, index, { playback = true, focus = null } = {}) => {
    cancelTransition();
    stop();
    const cards = groups[group];
    position[group] = Math.max(0, Math.min(cards.length - 1, index));
    const card = cards[position[group]];
    cards.forEach(item => { item.hidden = item !== card; });
    const nav = one(`[data-gallery-nav="${group}"]`);
    nav.hidden = false;
    card.querySelector('[data-card-visual]').append(nav);
    const controls = one('[data-shared-audio-tools]');
    controls.hidden = false;
    nav.insertBefore(controls, nav.querySelector('[data-shift="1"]'));
    if (group === 'readings') nav.after(one('[data-gallery-list="readings"]'));
    nav.querySelector('[data-shift="-1"]').disabled = position[group] === 0;
    nav.querySelector('[data-shift="1"]').textContent = position[group] === cards.length - 1
      ? (group === 'books' ? 'أفهم القراءات ←' : 'أجرّب ←') : 'التالي ←';
    all(`[data-open-card][data-gallery="${group}"]`).forEach(link => {
      if (link.dataset.openCard === card.dataset.card) {
        link.setAttribute('aria-current', 'step');
        const list = link.parentElement, bounds = link.getBoundingClientRect(), frame = list.getBoundingClientRect();
        if (bounds.left < frame.left || bounds.right > frame.right) list.scrollLeft += bounds.left - frame.left;
      } else link.removeAttribute('aria-current');
    });
    if (focus instanceof HTMLElement) focus.focus({ preventScroll: true });
    else if (focus === 'heading') focusHeading(card);
    fit(true);
    if (playback) play();
  };
  const showStage = (id, { playback = true, focus = true } = {}) => {
    if (!stages.some(section => section.dataset.stage === id)) return;
    cancelTransition();
    stop(); stage = id;
    stages.forEach(section => { section.hidden = section.dataset.stage !== id; });
    all('nav [data-stage-link]').forEach(link => {
      if (link.dataset.stageLink === id) link.setAttribute('aria-current', 'step');
      else link.removeAttribute('aria-current');
    });
    one('[data-shared-audio-tools]').hidden = !groups[id];
    const section = stages.find(item => item.dataset.stage === id);
    if (groups[id]) showCard(id, position[id], { playback });
    if (focus) {
      focusHeading(section);
      const header = (document.querySelector('body > header .fixed-top') || document.querySelector('body > header .navbar') || document.querySelector('body > header'))?.getBoundingClientRect();
      const top = header && header.top <= 0 ? header.bottom : 0;
      window.scrollTo({ top: Math.max(0, window.scrollY + section.getBoundingClientRect().top - top - 12), behavior: reduced.matches ? 'auto' : 'smooth' });
    }
  };
  all('[data-stage-link]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault(); showStage(link.dataset.stageLink);
  }));
  all('[data-open-readings]').forEach(link => link.addEventListener('click', async event => {
    event.preventDefault(); cancelTransition(); stop();
    const revision = transitionTicket;
    const visual = current()?.querySelector('[data-card-visual]');
    const picture = visual?.querySelector('.el-books__image');
    const lens = visual?.querySelector('[data-reading-lens]');
    if (!picture || !lens || reduced.matches || typeof picture.animate !== 'function') { showStage('readings'); return; }
    lens.hidden = false;
    transitionAnimations = [
      picture.animate([{ transform: 'scale(1)' }, { transform: 'scale(1.04)' }], { duration: 280, easing: 'ease-out' }),
      lens.animate([{ opacity: 0, transform: 'translate(-50%, -50%) scale(.7)' }, { opacity: 1, transform: 'translate(-50%, -50%) scale(1.12)' }], { duration: 280, easing: 'ease-out' }),
    ];
    try { await Promise.all(transitionAnimations.map(animation => animation.finished)); }
    catch { return; /* A new navigation or page exit supersedes this reveal. */ }
    if (revision === transitionTicket && !document.hidden) showStage('readings');
  }));
  all('[data-open-card]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault();
    const group = link.dataset.gallery;
    if (stage !== group) showStage(group, { playback: false, focus: false });
    showCard(group, groups[group].findIndex(card => card.dataset.card === link.dataset.openCard), { focus: link });
  }));
  all('[data-gallery-nav]').forEach(nav => nav.addEventListener('click', event => {
    const button = event.target.closest('[data-shift]');
    if (!button) return;
    const group = nav.dataset.galleryNav, shift = Number(button.dataset.shift);
    if (shift === 1 && position[group] === groups[group].length - 1) showStage(group === 'books' ? 'readings' : 'practice');
    else showCard(group, position[group] + shift, { focus: button });
  }));
  all('[data-gallery-list]').forEach(list => list.addEventListener('keydown', event => {
    const link = event.target.closest('[data-open-card]');
    if (!link || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
    event.preventDefault();
    const links = [...list.querySelectorAll('[data-open-card]')], oldIndex = links.indexOf(link);
    const index = event.key === 'Home' ? 0 : event.key === 'End' ? links.length - 1
      : Math.max(0, Math.min(links.length - 1, oldIndex + (event.key === 'ArrowLeft' ? 1 : -1)));
    showCard(link.dataset.gallery, index, { focus: links[index] });
  }));
  one('[data-return-katameros]').addEventListener('click', event => {
    event.preventDefault(); position.books = 2; showStage('books');
  });
  one('[data-audio-toggle]').addEventListener('click', () => { enabled = !enabled; refreshToggle(); if (enabled) play(); else stop(); });
  all('[data-replay],[data-audio-retry]').forEach(button => button.addEventListener('click', () => { enabled = true; refreshToggle(); play(); }));
  all('[data-mcq]').forEach(question => question.addEventListener('click', event => {
    const button = event.target.closest('[data-answer]');
    if (!button) return;
    question.querySelectorAll('[data-answer]').forEach(answer => { answer.removeAttribute('data-evaluated'); answer.setAttribute('aria-pressed', 'false'); });
    const correct = button.dataset.answer === 'correct';
    window.ElearningExerciseFeedback?.play(question, correct ? 'correct' : 'wrong');
    button.dataset.evaluated = correct ? 'correct' : 'wrong';
    button.setAttribute('aria-pressed', 'true');
    question.querySelector('[data-answer-feedback]').textContent = `${correct ? 'صح! ' : 'جرّب تاني. '}${question.dataset.explanation}`;
    if (correct) { completed.add(question.dataset.mcq); progress(); }
  }));
  all('img').forEach(image => {
    const failed = () => { const fallback = image.closest('figure')?.querySelector('[data-image-error]'); if (fallback) fallback.hidden = false; };
    image.addEventListener('error', failed);
    image.addEventListener('load', () => { const fallback = image.closest('figure')?.querySelector('[data-image-error]'); if (fallback) fallback.hidden = true; fit(); });
    if (image.complete && !image.naturalWidth) failed();
  });
  root.addEventListener('pointerdown', event => {
    if (event.pointerType === 'touch' && event.isPrimary && event.target.matches('[data-card-visual] img')) swipe = { id: event.pointerId, x: event.clientX, y: event.clientY };
  });
  root.addEventListener('pointercancel', () => { swipe = null; });
  root.addEventListener('pointerup', event => {
    if (!swipe || event.pointerId !== swipe.id) return;
    const dx = event.clientX - swipe.x, dy = event.clientY - swipe.y; swipe = null;
    if (!groups[stage] || Math.abs(dx) < 55 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
    showCard(stage, position[stage] + (dx > 0 ? 1 : -1));
  });
  document.addEventListener('visibilitychange', () => { if (document.hidden) { stop(); cancelTransition(); } });
  window.addEventListener('pagehide', () => { stop(); cancelTransition(); });
  window.addEventListener('beforeunload', () => { stop(); cancelTransition(); });
  reduced.addEventListener('change', () => { if (reduced.matches && transitionAnimations.length) showStage('readings'); });
  window.addEventListener('resize', () => fit());
  window.visualViewport?.addEventListener('resize', () => fit());
  // Sticky footer bounds change when native anchors or scrolling enter the reader.
  let fitPending = false;
  window.addEventListener('scroll', () => {
    if (fitPending) return;
    fitPending = true;
    requestAnimationFrame(() => { fitPending = false; fit(); });
  }, { passive: true });
  window.addEventListener('load', () => requestAnimationFrame(() => { if (window.location.hash) fit(true); }));
  const enterHash = () => {
    const hash = window.location.hash.slice(1);
    const card = all('[data-card]').find(item => item.id === hash);
    if (card) { position[card.dataset.gallery] = groups[card.dataset.gallery].indexOf(card); showStage(card.dataset.gallery, { playback: false, focus: false }); }
    else showStage(stages.find(item => item.id === hash)?.dataset.stage || 'start', { playback: false, focus: false });
  };
  window.addEventListener('hashchange', enterHash);
  root.dataset.enhanced = 'true';
  all('[data-audio-tools]').forEach(controls => { controls.hidden = false; });
  refreshToggle(); progress(); enterHash();
})();
