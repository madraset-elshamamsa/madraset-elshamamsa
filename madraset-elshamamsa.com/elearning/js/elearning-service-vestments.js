/* Browser-local practice only: no official LMS completion or points writes. */
(() => {
  'use strict';
  const root = document.querySelector('[data-elearning-activity="service-vestments"]');
  if (!root || root.dataset.initialized) return;
  root.dataset.initialized = 'true';
  const all = selector => Array.from(root.querySelectorAll(selector));
  const one = selector => root.querySelector(selector);
  const cards = all('[data-garment-card]'), figures = all('[data-figure]');
  const panel = one('[data-card-panel]'), explorer = one('.el-vestments__explorer');
  const mobile = window.matchMedia('(max-width: 767px)');
  const stages = new Set(['explore', 'understand', 'practice', 'review']);
  const storageKey = 'el-service-vestments-completed-v1';
  const parseProgress = value => {
    try { const parsed = JSON.parse(value); return new Set(Array.isArray(parsed) ? parsed.filter(id => ['matching', 'questions'].includes(id)) : []); }
    catch { return new Set(); }
  };
  let completed;
  try { completed = parseProgress(localStorage.getItem(storageKey)); } catch { completed = new Set(); }
  let selectedCard = null, selectedFigure = figures[0], selectedControl = null, stage = 'explore';
  let player = null, generation = 0;
  const stop = () => {
    generation++;
    if (player) { player.pause(); player.removeAttribute('src'); player.load(); }
    all('[data-audio-status]').forEach(status => { status.textContent = ''; });
  };
  const play = card => {
    stop();
    if (!player) { player = document.createElement('audio'); player.preload = 'none'; root.append(player); }
    const ticket = generation, status = card.querySelector('[data-audio-status]');
    const failed = () => { if (ticket === generation) status.textContent = 'لم نستطع تشغيل التسجيل. البطاقة كاملة أمامك، ويمكنك إعادة المحاولة.'; };
    player.onerror = failed;
    player.onended = () => { if (ticket === generation) status.textContent = ''; };
    player.src = card.dataset.recording;
    try { Promise.resolve(player.play()).catch(failed); }
    catch { failed(); }
  };
  const placePanel = () => {
    const destination = mobile.matches && stage === 'explore' ? selectedFigure.querySelector('.el-vestments__illustration') : explorer;
    if (panel.parentElement !== destination) destination.append(panel);
  };
  const renderCards = () => {
    cards.forEach(card => { card.hidden = card !== selectedCard; });
    panel.hidden = !selectedCard || stage !== 'explore';
    all('[data-open-card]').forEach(control => control.setAttribute('aria-pressed', String(control.dataset.openCard === selectedCard?.dataset.garmentCard)));
    if (selectedCard) { panel.setAttribute('role', 'region'); panel.setAttribute('aria-labelledby', selectedCard.querySelector('h4').id); }
    placePanel();
  };
  const clearCard = () => { stop(); selectedCard = null; renderCards(); one('[data-card-announcement]').textContent = ''; };
  const chooseCard = (id, control) => {
    const card = cards.find(item => item.dataset.garmentCard === id);
    if (!card) return;
    selectedCard = card; selectedControl = control; renderCards(); panel.scrollTop = 0;
    one('[data-card-announcement]').textContent = 'بطاقة ' + card.querySelector('h4').textContent;
    play(card);
  };
  const chooseFigure = id => {
    selectedFigure = figures.find(figure => figure.dataset.figure === id) || selectedFigure;
    clearCard();
    figures.forEach(figure => { figure.hidden = figure !== selectedFigure; });
    all('[data-figure-choice]').forEach(control => control.setAttribute('aria-pressed', String(control.dataset.figureChoice === selectedFigure.dataset.figure)));
  };
  const chooseStage = id => {
    if (!stages.has(id)) return;
    stage = id; root.dataset.currentStage = id; clearCard();
    all('[data-stage]').forEach(section => { section.hidden = section.dataset.stage !== id; });
    all('[data-stage-link]').forEach(link => { if (link.dataset.stageLink === id) link.setAttribute('aria-current', 'step'); else link.removeAttribute('aria-current'); });
  };
  const complete = id => {
    try { parseProgress(localStorage.getItem(storageKey)).forEach(value => completed.add(value)); } catch { /* Keep in-memory progress when storage is blocked. */ }
    completed.add(id);
    try { localStorage.setItem(storageKey, JSON.stringify(Array.from(completed).sort())); } catch { /* Practice remains usable. */ }
  };
  cards.forEach(card => { const title = card.querySelector('h4'); title.id ||= card.id + '-title'; });
  all('[data-open-card]').forEach(button => button.addEventListener('click', () => chooseCard(button.dataset.openCard, button)));
  all('[data-figure-choice]').forEach(button => button.addEventListener('click', () => chooseFigure(button.dataset.figureChoice)));
  all('[data-next-figure]').forEach(button => button.addEventListener('click', () => {
    chooseFigure(button.dataset.nextFigure);
    const choice = one('[data-figure-choice="' + button.dataset.nextFigure + '"]');
    choice.focus(); choice.scrollIntoView({ block: 'nearest', behavior: 'instant' });
  }));
  one('[data-close-card]').addEventListener('click', () => { clearCard(); if (selectedControl?.getClientRects().length) selectedControl.focus(); });
  root.addEventListener('keydown', event => { if (event.key === 'Escape' && selectedCard) { event.preventDefault(); clearCard(); selectedControl?.focus(); } });
  all('[data-replay]').forEach(button => button.addEventListener('click', () => play(button.closest('[data-garment-card]'))));
  const stageFromHash = () => { const id = location.hash.replace('#vestments-', ''); if (stages.has(id)) chooseStage(id); };
  all('[data-stage-link]').forEach(link => link.addEventListener('click', () => {
    chooseStage(link.dataset.stageLink);
    if (link.closest('[data-stage]')) { const title = one('[data-stage="' + stage + '"] h3'); title.tabIndex = -1; title.focus(); }
  }));
  window.addEventListener('hashchange', stageFromHash);
  mobile.addEventListener('change', placePanel);
  document.addEventListener('visibilitychange', () => { if (document.hidden) stop(); });
  window.addEventListener('pagehide', stop);
  document.addEventListener('click', event => { const link = event.target.closest('a[href]'); if (link && !link.hasAttribute('data-stage-link')) stop(); });
  window.addEventListener('storage', event => { if (event.key === storageKey) completed = parseProgress(event.newValue); });
  all('[data-answer-choice]').forEach(button => button.addEventListener('click', () => {
    const question = button.closest('fieldset'), valid = button.dataset.answerChoice === question.dataset.answer;
    question.dataset.correct = String(valid);
    question.querySelectorAll('[data-answer-choice]').forEach(choice => { choice.setAttribute('aria-pressed', String(choice === button)); delete choice.dataset.correct; });
    if (valid) button.dataset.correct = 'true';
    const explanation = question.querySelector('[data-explanation]').textContent;
    question.querySelector('[data-answer-feedback]').textContent = (valid ? 'بالظبط! ' : 'جرّب تاني. ') + explanation;
    const practice = question.closest('[data-practice]');
    const solved = Array.from(practice.querySelectorAll('fieldset')).every(field => field.dataset.correct === 'true');
    window.ElearningExerciseFeedback?.play(practice, solved ? 'complete' : valid ? 'correct' : 'wrong');
    if (solved) complete(practice.dataset.practice);
  }));
  all('[data-enhanced]').forEach(element => { element.hidden = false; });
  chooseFigure('deacon'); chooseStage('explore'); stageFromHash();
})();
