/* Article-owned tour enhancement. No storage, statistics or API calls. */
(() => {
  'use strict';
  const root = document.querySelector('[data-exodus-tour]');
  if (!root || root.dataset.enhanced) return;
  const cards = [...root.querySelectorAll('[data-stop-card]')];
  const controls = root.querySelector('.tour-controls');
  const overview = root.querySelector('[data-tour-overview]');
  const previous = root.querySelector('[data-previous]');
  const next = root.querySelector('[data-next]');
  const reset = root.querySelector('[data-reset]');
  const scene = root.querySelector('[data-map-scene]');
  const viewport = root.querySelector('.map-viewport');
  const status = root.querySelector('[data-tour-status]');
  const links = [...root.querySelectorAll('[data-stop-link]')];
  const markers = [...root.querySelectorAll('[data-map-marker]')];
  const phaseStatus = root.querySelector('[data-current-phase]');
  const phaseNames = ['الخروج إلى سيناء', 'الاقتراب من أرض الموعد', 'التيه ثم الوصول إلى مشارف كنعان'];
  if (!cards.length || !scene || !controls || !overview || !previous || !next || !reset || !status) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const compactTour = window.matchMedia('(max-width: 767px), (max-width: 991px) and (max-height: 500px)');
  const stage = root.querySelector('.tour-layout');
  const panel = root.querySelector('.tour-panel');
  let active = -1;
  let animation = null;
  const markerPoints = markers.map(marker => ({ marker,
    x: parseFloat(marker.style.left) / 100,
    y: parseFloat(marker.style.top) / 100
  }));
  const svgNS = 'http://www.w3.org/2000/svg';
  const leaders = document.createElementNS(svgNS, 'svg');
  leaders.classList.add('marker-leaders');
  leaders.setAttribute('aria-hidden', 'true');
  viewport.append(leaders);
  const thumbnail = document.createElement('div');
  thumbnail.className = 'map-event';
  thumbnail.dataset.mapThumbnail = '';
  thumbnail.setAttribute('aria-hidden', 'true');
  thumbnail.hidden = true;
  viewport.append(thumbnail);
  const clamp = (value, min, max) => Math.max(min, Math.min(max, value));

  function updateThumbnail(card) {
    thumbnail.hidden = true;
    thumbnail.replaceChildren();
    thumbnail.dataset.available = 'false';
    const source = card?.querySelector('[data-stop-image]');
    if (!source || source.closest('figure').hidden) return;
    const id = card.dataset.stopCard;
    const image = document.createElement('img');
    image.alt = ''; image.width = 480; image.height = 480;
    image.decoding = 'async';
    image.addEventListener('load', () => {
      if (root.dataset.activeStop === id && thumbnail.firstElementChild === image) thumbnail.hidden = false;
    });
    image.addEventListener('error', () => {
      if (thumbnail.firstElementChild !== image) return;
      thumbnail.hidden = true; thumbnail.dataset.available = 'false';
      if (root.dataset.activeStop === id) moveCamera(true);
    });
    thumbnail.append(image);
    thumbnail.dataset.available = 'true';
    image.src = source.getAttribute('src');
    if (image.complete && image.naturalWidth) thumbnail.hidden = false;
  }

  function thumbnailArea(width, height, scale, tx, ty, viewportWidth, viewportHeight) {
    if (active < 0 || thumbnail.dataset.available !== 'true') return null;
    const point = markerPoints.find(item => item.marker.dataset.mapMarker === cards[active].dataset.stopCard);
    if (!point) return null;
    const origin = { x: tx + point.x * width * scale, y: ty + point.y * height * scale };
    const size = viewportHeight < 180 ? 48 : compactTour.matches ? 64 : 88;
    const visible = markerPoints.map(item => ({x:tx+item.x*width*scale,y:ty+item.y*height*scale}));
    const candidates = [[30,-size-12],[-size-30,-size-12],[30,26],[-size-30,26]].map(([dx,dy]) => {
      const box={x:clamp(origin.x+dx,8,viewportWidth-size-8),y:clamp(origin.y+dy,8,viewportHeight-size-8),size,origin};
      box.score=visible.filter(p=>p.x+22>box.x&&p.x-22<box.x+size&&p.y+22>box.y&&p.y-22<box.y+size).length;
      return box;
    });
    candidates.sort((a,b)=>a.score-b.score);
    const box=candidates[0];
    thumbnail.style.left=`${box.x}px`; thumbnail.style.top=`${box.y}px`;
    thumbnail.style.width=`${size}px`; thumbnail.style.height=`${size}px`;
    thumbnail.dataset.phase=cards[active].dataset.phase;
    return box;
  }
  // Nearest available screen position, keeping every 44px button independently tappable.
  // Coordinates remain geographic; only the numbered buttons get displaced.
  const offsets = [];
  for (let x = -160; x <= 160; x += 8) {
    for (let y = -160; y <= 160; y += 8) offsets.push({ x, y, distance: x * x + y * y });
  }
  offsets.sort((a, b) => a.distance - b.distance);

  function layoutMarkers(width, height, scale, tx, ty, viewportWidth, viewportHeight) {
    const placed = [];
    leaders.replaceChildren();
    leaders.setAttribute('viewBox', `0 0 ${viewportWidth} ${viewportHeight}`);
    const reserved=thumbnailArea(width,height,scale,tx,ty,viewportWidth,viewportHeight);
    if (reserved) {
      const line=document.createElementNS(svgNS,'line');
      line.setAttribute('x1',reserved.origin.x); line.setAttribute('y1',reserved.origin.y);
      line.setAttribute('x2',clamp(reserved.origin.x,reserved.x,reserved.x+reserved.size));
      line.setAttribute('y2',clamp(reserved.origin.y,reserved.y,reserved.y+reserved.size));
      leaders.append(line);
    }
    for (const point of markerPoints) {
      const origin = { x: tx + point.x * width * scale, y: ty + point.y * height * scale };
      let position = origin;
      if (origin.x >= 0 && origin.x <= viewportWidth && origin.y >= 0 && origin.y <= viewportHeight) {
        for (const offset of offsets) {
          const candidate = {
            x: Math.max(23, Math.min(viewportWidth - 23, origin.x + offset.x)),
            y: Math.max(23, Math.min(viewportHeight - 23, origin.y + offset.y))
          };
          const touchesImage=reserved && candidate.x+23>reserved.x && candidate.x-23<reserved.x+reserved.size && candidate.y+23>reserved.y && candidate.y-23<reserved.y+reserved.size;
          if (!touchesImage && placed.every(other => Math.abs(other.x - candidate.x) >= 46 || Math.abs(other.y - candidate.y) >= 46)) {
            position = candidate;
            break;
          }
        }
        placed.push(position);
        if (Math.hypot(position.x - origin.x, position.y - origin.y) > 3) {
          const line = document.createElementNS(svgNS, 'line');
          line.setAttribute('x1', origin.x); line.setAttribute('y1', origin.y);
          line.setAttribute('x2', position.x); line.setAttribute('y2', position.y);
          leaders.append(line);
          const dot = document.createElementNS(svgNS, 'circle');
          dot.setAttribute('cx', origin.x); dot.setAttribute('cy', origin.y); dot.setAttribute('r', '2.5');
          leaders.append(dot);
        }
      }
      point.marker.style.left = `${(position.x - tx) / scale / width * 100}%`;
      point.marker.style.top = `${(position.y - ty) / scale / height * 100}%`;
    }
  }

  function moveCamera(instant = false) {
    const viewportWidth = viewport.clientWidth, viewportHeight = viewport.clientHeight;
    if (!viewportWidth || !viewportHeight) return;
    const width = Math.min(viewportWidth, viewportHeight * 1.2);
    const height = width / 1.2;
    scene.style.width = `${width}px`; scene.style.height = `${height}px`;
    const from = getComputedStyle(scene).transform;
    animation?.cancel();
    animation = null;
    delete root.dataset.cameraMoving;
    let scale = 1, tx = (viewportWidth - width) / 2, ty = (viewportHeight - height) / 2;
    if (active >= 0) {
      const card = cards[active];
      const x = Number(card.dataset.focusX) / 100 * width;
      const y = Number(card.dataset.focusY) / 100 * height;
      scale = 1.7;
      tx = width * scale <= viewportWidth ? (viewportWidth - width * scale) / 2 : Math.max(viewportWidth - width * scale, Math.min(0, viewportWidth / 2 - x * scale));
      ty = height * scale <= viewportHeight ? (viewportHeight - height * scale) / 2 : Math.max(viewportHeight - height * scale, Math.min(0, viewportHeight / 2 - y * scale));
    }
    const transform = `translate(${tx}px, ${ty}px) scale(${scale})`;
    scene.style.transform = transform;
    scene.style.setProperty('--marker-scale', String(1 / scale));
    layoutMarkers(width, height, scale, tx, ty, viewportWidth, viewportHeight);
    if (!instant && !reducedMotion.matches && scene.animate) {
      root.dataset.cameraMoving = 'true';
      const current = scene.animate([{ transform: from === 'none' ? 'none' : from }, { transform }], {
        duration: 550, easing: 'cubic-bezier(.22,1,.36,1)'
      });
      animation = current;
      current.finished.then(() => {
        if (animation === current) { animation = null; delete root.dataset.cameraMoving; }
      }).catch(() => { /* The latest navigation owns camera and marker placement. */ });
    }
  }

  // Reserve the actual fixed site header; the standalone preview has no header.
  function syncHeaderOffset() {
    let bottom = 0;
    document.querySelectorAll('body > header .fixed-top').forEach(header => {
      if (getComputedStyle(header).position === 'fixed') bottom = Math.max(bottom, header.getBoundingClientRect().bottom);
    });
    root.style.setProperty('--tour-header-offset', `${Math.max(0, bottom)}px`);
  }
  syncHeaderOffset();
  if (window.ResizeObserver) {
    const observer = new ResizeObserver(() => { syncHeaderOffset(); moveCamera(true); });
    document.querySelectorAll('body > header .fixed-top').forEach(header => observer.observe(header));
  }

  function selectStop(index, instant = false) {
    syncHeaderOffset();
    active = Math.max(-1, Math.min(cards.length - 1, index));
    const card = active >= 0 ? cards[active] : null;
    const id = card?.dataset.stopCard || '';
    root.dataset.activeStop = id;
    panel.scrollTop = 0;
    updateThumbnail(card);
    cards.forEach(item => { item.hidden = item !== card; });
    overview.hidden = Boolean(card);
    previous.disabled = active <= 0;
    next.disabled = active === cards.length - 1;
    reset.disabled = active < 0;
    [...links, ...markers].forEach(control => {
      const current = (control.dataset.stopLink || control.dataset.mapMarker) === id;
      control.setAttribute('aria-pressed', String(current));
    });
    if (card) {
      const phase = Number(card.dataset.phase);
      phaseStatus.textContent = `المرحلة ${phase.toLocaleString('ar-EG')} · ${phaseNames[phase - 1]}`;
      phaseStatus.parentElement.dataset.phase = String(phase);
      status.textContent = `${(active + 1).toLocaleString('ar-EG')} من ${cards.length.toLocaleString('ar-EG')} · ${card.querySelector('h3').textContent.replace(/^\S+ · /, '')}`;
    } else {
      phaseStatus.textContent = 'الرحلة في ثلاث مراحل';
      phaseStatus.parentElement.dataset.phase = '1';
      status.textContent = `الخريطة كاملة · ${cards.length.toLocaleString('ar-EG')} محطة ومحورًا رئيسيًا`;
    }
    moveCamera(instant);
    if (card && compactTour.matches) stage.scrollIntoView({ block: 'start', behavior: 'instant' });
    // Disabling a focused boundary button must not leave keyboard focus lost.
    if (document.activeElement === next && next.disabled) previous.focus();
    if (document.activeElement === previous && previous.disabled) next.focus();
    if (document.activeElement === reset && reset.disabled) next.focus();
  }

  [...links, ...markers].forEach(control => {
    control.addEventListener('click', () => {
      const id = control.dataset.stopLink || control.dataset.mapMarker;
      const index = cards.findIndex(card => card.dataset.stopCard === id);
      if (index >= 0) selectStop(index);
    });
  });
  previous.addEventListener('click', () => { if (active > 0) selectStop(active - 1); });
  next.addEventListener('click', () => { if (active < cards.length - 1) selectStop(active + 1); });
  reset.addEventListener('click', () => selectStop(-1));
  root.addEventListener('keydown', event => {
    if (event.key !== 'Escape' || active < 0) return;
    const origin = document.activeElement;
    const wasHiddenCard = cards[active].contains(origin);
    selectStop(-1);
    if (wasHiddenCard) next.focus();
  });
  // Ordinary article anchors remain usable without JS and reveal the right card with JS.
  function selectHash() {
    const index = cards.findIndex(card => `#${card.id}` === location.hash);
    if (index >= 0) selectStop(index, true);
  }
  window.addEventListener('hashchange', selectHash);
  window.addEventListener('resize', () => { syncHeaderOffset(); moveCamera(true); });
  reducedMotion.addEventListener('change', () => moveCamera(true));
  cards.forEach(card => card.querySelector('[data-stop-image]')?.addEventListener('error', event => {
    event.target.closest('figure').hidden = true;
    if (root.dataset.activeStop === card.dataset.stopCard) {
      updateThumbnail(card); moveCamera(true);
    }
  }));
  root.dataset.enhanced = 'true';
  controls.hidden = false;
  root.querySelector('.tour-stop-list').hidden = false;
  markers.forEach(marker => { marker.hidden = false; });
  selectStop(-1, true);
  selectHash();

  // A preview-only theme switch, deliberately kept separate from site settings.
  const theme = document.querySelector('[data-preview-theme]');
  const syncTheme = () => {
    const dark = document.documentElement.dataset.mdbTheme === 'dark';
    theme?.setAttribute('aria-pressed', String(dark));
    if (theme) theme.textContent = dark ? 'الوضع النهاري' : 'الوضع الليلي';
  };
  if (theme) {
    document.documentElement.dataset.mdbTheme = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    document.documentElement.dataset.bsTheme = document.documentElement.dataset.mdbTheme;
    syncTheme();
    theme.hidden = false;
    theme.addEventListener('click', () => {
      const value = document.documentElement.dataset.mdbTheme === 'dark' ? 'light' : 'dark';
      document.documentElement.dataset.mdbTheme = value;
      document.documentElement.dataset.bsTheme = value;
      syncTheme();
    });
  }
})();
