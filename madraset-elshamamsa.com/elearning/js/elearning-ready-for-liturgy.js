(() => {
  'use strict';

  const root = document.querySelector('[data-elearning-activity="ready-for-liturgy"]');
  if (!root) return;

  const number = new Intl.NumberFormat('ar-EG');
  const stageNames = ['learn', 'sort', 'routine', 'finish'];
  const stagePanels = new Map(stageNames.map((name) => [name, root.querySelector(`[data-stage="${name}"]`)]));
  const stageLinks = new Map(stageNames.map((name) => [name, root.querySelector(`[data-stage-link="${name}"]`)]));
  const completed = new Set();
  const route = root.querySelector('.el-ready__route');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let currentStage = 'learn';

  function updateRoute() {
    for (const name of stageNames) {
      const link = stageLinks.get(name);
      if (!link) continue;
      if (name === currentStage) link.setAttribute('aria-current', 'step');
      else link.removeAttribute('aria-current');
      if (completed.has(name)) link.dataset.complete = 'true';
      else delete link.dataset.complete;
      const state = link.querySelector('[data-step-state]');
      if (state) state.textContent = name === currentStage ? 'الآن' : completed.has(name) ? 'تم' : 'التالي';
    }
  }

  function showStage(name, focus = true) {
    if (!stagePanels.has(name)) return;
    if (currentStage === 'learn' && name !== 'learn') completed.add('learn');
    currentStage = name;
    root.dataset.stage = name;
    for (const [stageName, panel] of stagePanels) panel.hidden = stageName !== name;
    updateRoute();
    if (!focus) return;
    route?.scrollIntoView({ block: 'start', behavior: reducedMotion.matches ? 'auto' : 'smooth' });
    const heading = stagePanels.get(name)?.querySelector('h3');
    if (heading) {
      heading.tabIndex = -1;
      heading.focus({ preventScroll: true });
    }
  }

  for (const [name, link] of stageLinks) {
    link?.addEventListener('click', (event) => {
      event.preventDefault();
      showStage(name);
    });
  }
  root.querySelectorAll('[data-next-stage]').forEach((button) => {
    button.addEventListener('click', () => showStage(button.dataset.nextStage));
  });

  const topics = [...root.querySelectorAll('.el-ready__topic')];
  topics.forEach((topic) => topic.addEventListener('toggle', () => {
    if (topic.open) topics.filter((other) => other !== topic).forEach((other) => { other.open = false; });
  }));

  const choiceStage = stagePanels.get('sort');
  const cards = [...choiceStage.querySelectorAll('[data-choice-card]')];
  const choiceButtons = [...choiceStage.querySelectorAll('[data-choice-answer]')];
  const choiceFeedback = choiceStage.querySelector('[data-choice-feedback]');
  const choiceProgress = choiceStage.querySelector('[data-choice-progress]');
  const nextChoice = choiceStage.querySelector('[data-next-choice]');
  const nextRoutine = choiceStage.querySelector('[data-next-stage="routine"]');
  const confetti = choiceStage.querySelector('[data-confetti]');
  let choiceIndex = 0;
  let choiceAnswered = false;

  function renderChoice() {
    cards.forEach((card, index) => { card.hidden = index !== choiceIndex; });
    choiceProgress.textContent = `الموقف ${number.format(choiceIndex + 1)} من ${number.format(cards.length)}`;
    choiceFeedback.textContent = 'اختار: مناسب ولا مش مناسب؟';
    delete choiceFeedback.dataset.state;
    choiceButtons.forEach((button) => { button.disabled = false; });
    nextChoice.hidden = true;
    nextRoutine.hidden = true;
    choiceAnswered = false;
  }

  function celebrate() {
    if (reducedMotion.matches || !confetti) return;
    confetti.replaceChildren();
    for (let index = 0; index < 12; index += 1) {
      const particle = document.createElement('span');
      particle.style.setProperty('--dx', `${(index - 5.5) * 17}px`);
      particle.style.setProperty('--dy', `${36 + (index % 3) * 14}px`);
      particle.style.animationDelay = `${(index % 4) * 35}ms`;
      confetti.append(particle);
    }
    window.setTimeout(() => confetti.replaceChildren(), 1000);
  }

  choiceButtons.forEach((button) => button.addEventListener('click', () => {
    if (choiceAnswered) return;
    const card = cards[choiceIndex];
    if (button.dataset.choiceAnswer !== card.dataset.answer) {
      choiceFeedback.textContent = 'جرّب تاني. افتكر اللي اتعلّمناه في بداية الدرس.';
      window.ElearningExerciseFeedback?.play(button, 'wrong');
      choiceFeedback.dataset.state = 'retry';
      return;
    }
    choiceAnswered = true;
    choiceButtons.forEach((answer) => { answer.disabled = true; });
    choiceFeedback.textContent = `صح! ${card.dataset.explanation}`;
    choiceFeedback.dataset.state = 'correct';
    window.ElearningExerciseFeedback?.play(button, choiceIndex === cards.length - 1 ? 'complete' : 'correct');
    celebrate();
    if (choiceIndex === cards.length - 1) {
      completed.add('sort');
      updateRoute();
      nextRoutine.hidden = false;
      nextRoutine.focus();
    } else {
      nextChoice.hidden = false;
      nextChoice.focus();
    }
  }));
  nextChoice?.addEventListener('click', () => {
    choiceIndex += 1;
    renderChoice();
    choiceStage.querySelector('[data-choice-answer]')?.focus();
  });

  const routine = stagePanels.get('routine');
  const routineItems = [...routine.querySelectorAll('[data-sort-item]')];
  const routineTargets = [...routine.querySelectorAll('[data-sort-target]')];
  const routineFeedback = routine.querySelector('[data-practice-feedback]');
  const routineProgress = routine.querySelector('[data-practice-progress]');
  const nextFinish = routine.querySelector('[data-next-stage="finish"]');
  let selected = null;

  function announceRoutine(message, state = '') {
    routineFeedback.textContent = message;
    if (state) routineFeedback.dataset.state = state;
    else delete routineFeedback.dataset.state;
  }

  routineItems.forEach((item) => item.addEventListener('click', () => {
    if (item.dataset.complete === 'true') return;
    selected = selected === item ? null : item;
    routineItems.forEach((candidate) => candidate.setAttribute('aria-pressed', String(candidate === selected)));
    announceRoutine(selected ? `اخترت: ${item.textContent.trim()}. دلوقتي اختار الوقت.` : 'اختار تصرّفًا علشان تبدأ.');
  }));
  routineTargets.forEach((target) => target.addEventListener('click', () => {
    if (!selected) {
      announceRoutine('اختار تصرّفًا الأول، وبعدها اختار وقته.', 'retry');
      routineItems.find((item) => !item.disabled)?.focus();
      return;
    }
    if (selected.dataset.answer !== target.dataset.sortTarget) {
      window.ElearningExerciseFeedback?.play(target, 'wrong');
      announceRoutine('فكّر هل ده بيحصل بالليل أو الصبح، وجرّب تاني.', 'retry');
      selected.focus();
      return;
    }
    const item = selected;
    item.dataset.complete = 'true';
    item.disabled = true;
    item.setAttribute('aria-pressed', 'false');
    selected = null;
    const count = routineItems.filter((candidate) => candidate.disabled).length;
    window.ElearningExerciseFeedback?.play(target, count === routineItems.length ? 'complete' : 'correct');
    routineProgress.textContent = `اكتمل ${number.format(count)} من ${number.format(routineItems.length)}`;
    announceRoutine(`صح! «${item.textContent.trim()}» في الوقت المناسب.`, 'correct');
    if (count === routineItems.length) {
      completed.add('routine');
      updateRoute();
      announceRoutine('أحسنت! رتّبت كل خطوات الاستعداد.', 'correct');
      nextFinish.hidden = false;
      nextFinish.focus();
    } else routineItems.find((candidate) => !candidate.disabled)?.focus();
  }));

  function reset() {
    completed.clear();
    choiceIndex = 0;
    renderChoice();
    selected = null;
    routineItems.forEach((item) => {
      item.disabled = false;
      item.removeAttribute('data-complete');
      item.setAttribute('aria-pressed', 'false');
    });
    routineProgress.textContent = `اكتمل ${number.format(0)} من ${number.format(routineItems.length)}`;
    announceRoutine('ابدأ باختيار أحد التصرفات.');
    nextFinish.hidden = true;
    root.querySelector('[data-journey-message]').textContent = 'اقرأ الكلمات بصوت واضح وافتكر خطوات استعدادك.';
    showStage('learn');
  }
  root.querySelector('[data-reset-practice]')?.addEventListener('click', reset);

  root.dataset.enhanced = 'true';
  renderChoice();
  const hashStage = stageNames.find((name) => stagePanels.get(name).id === window.location.hash.slice(1));
  showStage(hashStage || 'learn', false);
})();
