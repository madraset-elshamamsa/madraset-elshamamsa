/* Reusable Unicode keyboard with the legacy Avva Shenouda physical-key layout. */
(() => {
  'use strict';
  const mapping = {
    '0': 'ⲑ', '2': 'ϣ', '3': 'ⲏ', '4': 'ϥ', '5': 'ϯ', '6': 'ⲋ', '7': 'ⲝ',
    A: 'Ⲁ', a: 'ⲁ', B: 'Ⲃ', b: 'ⲃ', J: 'Ⲅ', j: 'ⲅ', D: 'Ⲇ', d: 'ⲇ',
    E: 'Ⲉ', e: 'ⲉ', Z: 'Ⲍ', z: 'ⲍ', '#': 'Ⲏ', ')': 'Ⲑ', I: 'Ⲓ', i: 'ⲓ',
    K: 'Ⲕ', k: 'ⲕ', L: 'Ⲗ', l: 'ⲗ', M: 'Ⲙ', m: 'ⲙ', N: 'Ⲛ', n: 'ⲛ',
    '&': 'Ⲝ', O: 'Ⲟ', o: 'ⲟ', P: 'Ⲡ', p: 'ⲡ', R: 'Ⲣ', r: 'ⲣ', C: 'Ⲥ', c: 'ⲥ',
    T: 'Ⲧ', t: 'ⲧ', V: 'Ⲩ', v: 'ⲩ', F: 'Ⲫ', f: 'ⲫ', X: 'Ⲭ', x: 'ⲭ',
    Y: 'Ⲯ', y: 'ⲯ', W: 'Ⲱ', w: 'ⲱ', '@': 'Ϣ', '$': 'Ϥ', Q: 'Ϧ', q: 'ϧ',
    H: 'Ϩ', h: 'ϩ', G: 'Ϫ', g: 'ϫ', S: 'Ϭ', s: 'ϭ', '%': 'Ϯ', '^': 'ⲋ',
  };
  const alphabet = 'ⲁⲃⲅⲇⲉⲋⲍⲏⲑⲓⲕⲗⲙⲛⲝⲟⲡⲣⲥⲧⲩⲫⲭⲯⲱϣϥϧϩϫϭϯ';
  function translate(key) {
    if (typeof key !== 'string' || [...key].length !== 1) return null;
    if (key === '`' || key === '̀') return '̀';
    if (Object.hasOwn(mapping, key)) return mapping[key];
    return [...alphabet].includes(key.toLowerCase()) ? key : null;
  }
  function mount(host, { onCharacter, onMark, onDelete, onClose }) {
    const abort = new AbortController();
    const body = document.createElement('div');
    body.className = 'card-body p-2 p-md-3';
    const shortcuts = document.createElement('button');
    shortcuts.type = 'button';
    shortcuts.className = 'btn btn-outline-secondary btn-sm';
    shortcuts.textContent = 'ABC';
    shortcuts.setAttribute('aria-label', 'ABC — إظهار مفاتيح الكمبيوتر');
    shortcuts.title = 'إظهار مفاتيح الكمبيوتر';
    shortcuts.setAttribute('aria-pressed', 'true');
    host.dataset.shortcuts = 'true';
    shortcuts.addEventListener('click', () => {
      const visible = host.dataset.shortcuts !== 'true';
      host.dataset.shortcuts = String(visible);
      shortcuts.setAttribute('aria-pressed', String(visible));
    }, { signal: abort.signal });
    const keys = document.createElement('div');
    keys.className = 'el-writing__keys';
    keys.dir = 'ltr';
    function button(label, action, coptic = false) {
      const element = document.createElement('button');
      element.type = 'button';
      element.className = 'btn btn-outline-primary' + (coptic ? ' el-writing__cop' : '');
      element.textContent = label;
      if (coptic) element.lang = 'cop';
      element.addEventListener('click', action, { signal: abort.signal });
      return element;
    }
    function addShortcut(key, english) {
      const hint = document.createElement('small');
      hint.className = 'el-writing__shortcut text-body-secondary';
      hint.lang = 'en'; hint.dir = 'ltr'; hint.textContent = english;
      hint.setAttribute('aria-hidden', 'true');
      key.setAttribute('aria-keyshortcuts', english);
      key.append(hint);
    }
    for (const letter of alphabet) {
      const key = button(letter, () => onCharacter(letter), true);
      key.setAttribute('aria-label', letter);
      const english = Object.entries(mapping).find(([input, output]) => input === input.toLowerCase() && output === letter)?.[0];
      if (english) { addShortcut(key, english); key.title = `${english} → ${letter}`; }
      keys.append(key);
    }
    const mark = button('◌̀', onMark, true);
    mark.setAttribute('aria-label', 'أضف الجنكم للحرف المحدد');
    mark.setAttribute('aria-pressed', 'false');
    mark.title = 'الجنكم — يمكن إضافته بعد الحرف من مفتاح `';
    addShortcut(mark, '`');
    keys.append(mark);
    const tools = document.createElement('div');
    tools.className = 'el-writing__keyboard-tools d-flex align-items-center gap-2 bg-body-tertiary rounded p-1 mb-2';
    tools.dir = 'ltr';
    function iconButton(label, path, action) {
      const control = button('', action);
      control.className = 'btn btn-secondary';
      control.setAttribute('aria-label', label);
      control.title = label;
      const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      svg.setAttribute('viewBox', '0 0 24 24');
      svg.setAttribute('width', '22'); svg.setAttribute('height', '22');
      svg.setAttribute('fill', 'none'); svg.setAttribute('stroke', 'currentColor');
      svg.setAttribute('stroke-width', '2'); svg.setAttribute('stroke-linecap', 'round');
      svg.setAttribute('stroke-linejoin', 'round'); svg.setAttribute('aria-hidden', 'true');
      const shape = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      shape.setAttribute('d', path); svg.append(shape); control.append(svg);
      return control;
    }
    tools.append(
      shortcuts,
      iconButton('مسح الحرف', 'M9 4h12v16H9L2 12Z M12 9l6 6 M18 9l-6 6', onDelete),
      iconButton('إخفاء اللوحة', 'M4 5h16 M6 11l6 6 6-6', onClose),
    );
    body.append(tools, keys);
    host.replaceChildren(body);
    return {
      setPending(value) { mark.setAttribute('aria-pressed', String(value)); },
      destroy() { abort.abort(); host.replaceChildren(); },
    };
  }
  window.CopticKeyboard = Object.freeze({ translate, mount });
})();
