// Application-owned semantic forms. No raw HTML/JSON editing or browser persistence.
const root = document.querySelector('[data-content-editor]');
const byId = (id) => document.getElementById(`content-${id}`);
let documentValue = null;
let view = null;
let role = null;
let token = null;
let dirty = false;
let busy = false;
let cursor = '';

function element(tag, text = '', className = '') {
  const node = document.createElement(tag);
  node.textContent = text;
  node.className = className;
  return node;
}

function status(message) { byId('status').textContent = message; }
function changed() {
  dirty = true;
  status('توجد تغييرات غير محفوظة. المعاينة تعرض آخر نسخة محفوظة.');
  updateActions();
}
function discard() { return !dirty || window.confirm('تجاهل التغييرات غير المحفوظة؟'); }
function identity() { return `b-${crypto.randomUUID()}`; }
const previewUrl = (itemId, revisionId) => `/manage/content/preview.php?${new URLSearchParams({ itemId, revisionId })}`;

function button(text, action, parent, className = 'btn btn-outline-secondary btn-sm') {
  const node = element('button', text, className);
  node.type = 'button';
  node.addEventListener('click', action);
  parent.append(node);
  return node;
}

function field(parent, label, value, change, options = {}) {
  const wrapper = element('div', '', 'mb-3');
  const name = `field-${crypto.randomUUID()}`;
  const caption = element('label', label, 'form-label');
  caption.htmlFor = name;
  const input = element(options.multiline ? 'textarea' : 'input', '', 'form-control');
  input.id = name;
  input.value = value;
  input.dir = options.dir || 'auto';
  if (options.multiline) input.rows = 3;
  input.required = options.required || false;
  if (options.max) input.maxLength = options.max;
  input.addEventListener('input', () => { change(input.value); changed(); });
  wrapper.append(caption, input);
  parent.append(wrapper);
  return input;
}

function select(parent, label, values, value, change) {
  const wrapper = element('div', '', 'mb-3');
  const caption = element('label', label, 'form-label');
  const input = element('select', '', 'form-select');
  input.id = `select-${crypto.randomUUID()}`;
  caption.htmlFor = input.id;
  for (const [key, text] of values) {
    const option = element('option', text);
    option.value = key;
    input.append(option);
  }
  input.value = value;
  input.addEventListener('change', () => { change(input.value); changed(); });
  wrapper.append(caption, input);
  parent.append(wrapper);
}

async function request(path, payload) {
  if (payload) {
    // Long editing sessions can outlive the scoped CSRF token. Refresh before a
    // write without replaying mutations or replacing the in-memory document.
    const access = await request('items');
    token = access.csrfToken;
    role = access.role;
    byId('role').textContent = `الصلاحية: ${role}`;
  }
  const response = await fetch(`/api/index.php/content/${path}`, {
    method: payload ? 'POST' : 'GET', credentials: 'same-origin', cache: 'no-store',
    headers: payload ? { 'Content-Type': 'application/json', 'X-CSRF-Token': token } : {},
    ...(payload ? { body: JSON.stringify(payload) } : {}),
  });
  const result = await response.json();
  if (!response.ok) {
    const error = new Error(response.status === 409
      ? 'تعارض: توجد نسخة أحدث أو تغيرت حالة المراجعة. تغييراتك باقية؛ أعد التحميل فقط بعد مراجعتها.'
      : `${response.status}: ${result.error || 'تعذر تنفيذ الطلب'}`);
    throw error;
  }
  return result;
}

async function run(action) {
  if (busy) return;
  busy = true;
  root.inert = true;
  // Lock the entire editing surface so responses cannot discard edits made in flight.
  const controls = [...root.querySelectorAll('input, textarea, select, button')].map((node) => [node, node.disabled]);
  controls.forEach(([node]) => { node.disabled = true; });
  try { await action(); }
  catch (error) { status(error.message || 'تعذر تنفيذ الطلب. التغييرات غير المحفوظة باقية.'); }
  finally {
    controls.forEach(([node, disabled]) => { if (node.isConnected) node.disabled = disabled; });
    busy = false;
    root.inert = false;
    updateActions();
  }
}

function updateActions() {
  if (byId('upgrade')) byId('upgrade').disabled = busy || !view || dirty;
  const saved = Boolean(view);
  const revisionStatus = view?.revision.status;
  byId('save').disabled = busy || !documentValue || (!dirty && saved);
  byId('submit').hidden = !saved || revisionStatus !== 'draft';
  byId('approve').hidden = !saved || revisionStatus !== 'submitted' || !['publisher', 'administrator'].includes(role);
  byId('override').hidden = role !== 'administrator' || revisionStatus !== 'submitted';
  for (const id of ['submit', 'approve']) byId(id).disabled = busy || dirty;
  byId('preview').hidden = !saved;
  if (saved) byId('preview').href = previewUrl(view.item.id, view.revision.id);
  byId('new-article').disabled = busy || !role;
  byId('new-hymn').disabled = busy || !role;
}

async function list(after = '') {
  const result = await request(`items${after ? `?after=${encodeURIComponent(after)}` : ''}`);
  role = result.role;
  token = result.csrfToken;
  byId('role').textContent = `الصلاحية: ${role}`;
  if (!after) byId('items').replaceChildren();
  for (const item of result.items) {
    button(`${item.title} · ${item.status}`, () => {
      if (discard()) void run(() => load(item.id));
    }, byId('items'), 'btn btn-outline-primary');
  }
  cursor = result.items.at(-1)?.id || '';
  byId('more').hidden = result.items.length < 25;
}

async function load(id) {
  view = await request(`items?itemId=${encodeURIComponent(id)}`);
  documentValue = structuredClone(view.revision.document);
  dirty = false;
  byId('override-reason').value = '';
  render();
  status(`النسخة ${view.revision.id} · ${view.revision.status} · إصدار العنصر ${view.item.version}`);
}

function fresh(type) {
  if (!discard()) return;
  const article = type === 'article';
  view = null;
  documentValue = {
    schemaVersion: 2, id: article ? 'article-47' : 'hymn-40', type, title: '',
    url: article ? '/articles/wa3zat/ElTariqElDa5ely.php' : '/al7an/php/Osbo3ElAlam/OsanaAnagil.php',
    legacy: { system: article ? 'wa3za' : 'al7an', id: article ? 47 : 40 },
    metadata: { library: article ? 'وعظات' : 'مكتبة الألحان', source: '', keywords: [] },
    blocks: [newBlock(article ? 'prose' : 'passage', 2)],
  };
  dirty = true;
  render();
  status('نموذج فارغ: لم يتم استيراد أي مصدر أو اعتماد تسوية محتوى. الحفظ ينشئ مسودة فقط.');
}

function newNode(type) {
  if (type === 'text') return { type, text: '' };
  if (['hardBreak', 'horizontalRule'].includes(type)) return { type };
  if (type === 'heading') return { type, attrs: { level: 3 }, content: [newNode('text')] };
  if (['bulletList', 'orderedList'].includes(type)) return { type, content: [newNode('listItem')] };
  return { type, content: [newNode(type === 'paragraph' ? 'text' : 'paragraph')] };
}

function newBlock(type, version = documentValue.schemaVersion) {
  const id = identity();
  switch (type) {
    case 'heading': return { id, type, level: 2, text: '' };
    case 'prose': return { id, type, content: newNode('doc') };
    case 'callout': return version === 1 ? { id, type, tone: 'info', text: '' }
      : { id, type, tone: 'info', presentation: 'note', content: newNode('doc') };
    case 'media': return { id, type, kind: 'image', url: '', alt: '' };
    case 'passage': return { id, type, arabic: '', coptic: '', pronunciation: '', sourceEncoding: '' };
    default: throw new Error('Unsupported block');
  }
}

function orderControls(parent, listValue, index, redraw) {
  const controls = element('div', '', 'd-flex flex-wrap gap-2 my-2');
  const move = (offset) => {
    const target = index + offset;
    [listValue[index], listValue[target]] = [listValue[target], listValue[index]];
    changed(); redraw();
  };
  button('لأعلى', () => move(-1), controls).disabled = index === 0;
  button('لأسفل', () => move(1), controls).disabled = index === listValue.length - 1;
  button('حذف', () => {
    if (window.confirm('حذف هذا الجزء من المسودة؟')) { listValue.splice(index, 1); changed(); redraw(); }
  }, controls);
  parent.append(controls);
}

const childTypes = {
  doc: ['paragraph', 'heading', 'bulletList', 'orderedList', 'blockquote', 'horizontalRule'],
  paragraph: ['text', 'hardBreak'], heading: ['text', 'hardBreak'],
  bulletList: ['listItem'], orderedList: ['listItem'],
  listItem: ['paragraph', 'bulletList', 'orderedList', 'blockquote'],
  blockquote: ['paragraph', 'bulletList', 'orderedList', 'blockquote'],
};
const nodeNames = {
  paragraph: 'فقرة', heading: 'عنوان فرعي', bulletList: 'قائمة نقطية', orderedList: 'قائمة مرقمة',
  blockquote: 'اقتباس', horizontalRule: 'فاصل', text: 'نص', hardBreak: 'سطر جديد', listItem: 'عنصر قائمة',
};
const tones = [['info', 'معلومة'], ['warning', 'تنبيه'], ['danger', 'مهم / خطر'], ['primary', 'أساسي'], ['success', 'إيجابي']];

function proseNode(parent, node, depth = 0) {
  if (depth > 12) throw new Error('تجاوز عمق النص المدعوم');
  if (node.type === 'text') {
    field(parent, 'النص', node.text, (value) => { node.text = value; }, { multiline: true });
    const marks = () => node.marks || [];
    const controls = element('div', '', 'd-flex flex-wrap gap-3 mb-3');
    for (const [markType, label] of [['bold', 'تأكيد'], ['italic', 'مائل']]) {
      const wrapper = element('label', '', 'form-check');
      const input = element('input', '', 'form-check-input');
      input.type = 'checkbox'; input.checked = marks().some((mark) => mark.type === markType);
      input.addEventListener('change', () => {
        node.marks = marks().filter((mark) => mark.type !== markType);
        if (input.checked) node.marks.push({ type: markType });
        changed();
      });
      wrapper.append(input, document.createTextNode(label)); controls.append(wrapper);
    }
    parent.append(controls);
    field(parent, 'الرابط (اختياري)', marks().find((mark) => mark.type === 'link')?.attrs.href || '', (value) => {
      node.marks = marks().filter((mark) => mark.type !== 'link');
      if (value) node.marks.push({ type: 'link', attrs: { href: value } });
    }, { max: 2048 });
    if (documentValue.schemaVersion === 2) {
      select(parent, 'تمييز النص', [['', 'بدون تمييز'], ...tones], marks().find((mark) => mark.type === 'emphasis')?.attrs.tone || '', (value) => {
        node.marks = marks().filter((mark) => mark.type !== 'emphasis');
        if (value) node.marks.push({ type: 'emphasis', attrs: { tone: value } });
      });
    }
    return;
  }
  if (node.type === 'heading') select(parent, 'مستوى العنوان', [['2', 'H2'], ['3', 'H3']], String(node.attrs.level), (value) => { node.attrs.level = Number(value); });
  if (node.type === 'orderedList') field(parent, 'بداية الترقيم', node.attrs?.start || 1, (value) => { node.attrs = { start: Number(value) }; });
  if (!node.content) return;
  node.content.forEach((child, index) => {
    const part = element('details', '', 'border rounded p-2 mb-2');
    part.open = node.content.length === 1;
    part.append(element('summary', `${index + 1}. ${nodeNames[child.type]}`));
    orderControls(part, node.content, index, renderBlocks);
    proseNode(part, child, depth + 1);
    parent.append(part);
  });
  const additions = element('div', '', 'd-flex flex-wrap gap-2 my-2');
  for (const type of childTypes[node.type] || []) {
    button(`+ ${nodeNames[type]}`, () => { node.content.push(newNode(type)); changed(); renderBlocks(); }, additions);
  }
  parent.append(additions);
}

function renderBlocks() {
  const target = byId('blocks'); target.replaceChildren();
  documentValue.blocks.forEach((block, index) => {
    const card = element('fieldset', '', 'border rounded p-3 my-3');
    card.append(element('legend', `${index + 1}. ${block.type}`, 'h5'));
    card.append(element('p', `#${block.id}`, 'small text-muted'));
    orderControls(card, documentValue.blocks, index, renderBlocks);
    if (block.type === 'prose') proseNode(card, block.content);
    if (block.type === 'callout' && documentValue.schemaVersion === 2) {
      select(card, 'عرض الملاحظة', [['note', 'ملاحظة'], ['alert', 'تنبيه بارز']], block.presentation, (value) => { block.presentation = value; });
      select(card, 'نوع الملاحظة', tones, block.tone, (value) => { block.tone = value; });
      proseNode(card, block.content);
    } else if (['heading', 'callout'].includes(block.type)) {
      field(card, 'النص', block.text, (value) => { block.text = value; }, { multiline: true, required: block.type === 'heading' });
      if (block.type === 'heading') select(card, 'المستوى', [['2', 'H2'], ['3', 'H3']], String(block.level), (value) => { block.level = Number(value); });
      else select(card, 'نوع الملاحظة', [['info', 'معلومة'], ['warning', 'تنبيه']], block.tone, (value) => { block.tone = value; });
    }
    if (block.type === 'media') {
      select(card, 'الوسيط', [['image', 'صورة'], ['audio', 'صوت'], ...(documentValue.schemaVersion === 2 ? [['video', 'تسجيل YouTube برابط embed']] : [])], block.kind, (value) => { block.kind = value; });
      field(card, 'رابط الوسيط', block.url, (value) => { block.url = value; }, { required: true, max: 2048 });
      field(card, 'وصف الوسيط', block.alt, (value) => { block.alt = value; }, { required: true, max: 2000 });
    }
    if (block.type === 'passage') {
      for (const [key, label] of [['arabic', 'العربية'], ['coptic', 'القبطية — النص كما راجعه المحرر'], ['pronunciation', 'النطق']]) {
        field(card, label, block[key], (value) => { block[key] = value; }, { multiline: true, dir: key === 'coptic' ? 'ltr' : 'auto' });
      }
      field(card, 'ترميز المصدر / مرجع المراجعة', block.sourceEncoding, (value) => { block.sourceEncoding = value; }, { required: true, max: 100 });
      (block.translations || []).forEach((translation, translationIndex) => {
        const translationGroup = element('div', '', 'border rounded p-2 mb-2');
        field(translationGroup, 'رمز لغة الترجمة', translation.language, (value) => { translation.language = value; }, { required: true });
        field(translationGroup, 'الترجمة', translation.text, (value) => { translation.text = value; }, { multiline: true });
        orderControls(translationGroup, block.translations, translationIndex, renderBlocks);
        card.append(translationGroup);
      });
      button('إضافة ترجمة للمقطع', () => {
        (block.translations ??= []).push({ language: '', text: '' }); changed(); renderBlocks();
      }, card);
    }
    target.append(card);
  });
}

function render() {
  byId('form').hidden = false;
  byId('title').value = documentValue.title;
  byId('identity').textContent = `${documentValue.id} · ${documentValue.url} · ${documentValue.legacy.system}:${documentValue.legacy.id}`;
  byId('upgrade')?.remove();
  if (documentValue.schemaVersion === 1) {
    const upgrade = button('تهيئة مسودة تدعم التنسيق الموسع (v2) — احفظ تغييراتك أولاً', () => void run(upgradeDraft), byId('identity').parentElement);
    upgrade.id = 'content-upgrade';
    byId('identity').after(upgrade);
    upgrade.disabled = !view || dirty;
  }
  const metadata = byId('metadata'); metadata.replaceChildren();
  for (const [key, label] of [['library', 'المكتبة'], ['source', 'المصدر / بيان التسوية']]) {
    field(metadata, label, documentValue.metadata[key], (value) => { documentValue.metadata[key] = value; }, { required: key === 'library', multiline: key === 'source', max: key === 'library' ? 200 : 4000 });
  }
  for (const [key, label] of [['keywords', 'الكلمات المفتاحية'], ['authors', documentValue.schemaVersion === 2 && documentValue.type === 'article' ? 'مؤلفو الملخص' : 'المؤلفون'], ['topics', 'الموضوعات'], ...(documentValue.schemaVersion === 2 ? [['speakers', 'المتحدثون / مصدر الوعظة']] : [])]) {
    field(metadata, `${label} — قيمة في كل سطر`, (documentValue.metadata[key] || []).join('\n'), (value) => {
      documentValue.metadata[key] = value.split('\n').filter((line) => line !== '');
    }, { multiline: true });
  }
  if (documentValue.schemaVersion === 2) {
    for (const [key, label, max] of [['summary', 'الملخص', 4000], ['imageUrl', 'رابط الصورة الرئيسية', 2048], ['sourceDate', 'التاريخ الوارد بالمصدر (YYYY-MM-DD) — ليس تاريخ نشر مؤكداً', 10]]) {
      field(metadata, label, documentValue.metadata[key] || '', (value) => {
        if (value === '') delete documentValue.metadata[key];
        else documentValue.metadata[key] = value;
      }, { multiline: key === 'summary', max });
    }
  }
  byId('block-type').querySelector('[value="passage"]').disabled = documentValue.type !== 'hymn';
  if (documentValue.type !== 'hymn' && byId('block-type').value === 'passage') byId('block-type').value = 'prose';
  renderBlocks();
  byId('history').replaceChildren();
  for (const revision of view?.history || []) {
    const row = element('div', '', 'd-flex flex-wrap gap-2 align-items-center');
    const link = element('a', `معاينة ${revision.id} · ${revision.status}`, 'btn btn-outline-primary btn-sm');
    link.href = previewUrl(view.item.id, revision.id); link.target = '_blank'; link.rel = 'noreferrer noopener';
    row.append(link);
    button('استعادة كمسودة', () => {
      if (discard() && window.confirm('إنشاء مسودة جديدة من هذه النسخة؟')) void run(() => transition('restore', Number(revision.id)));
    }, row);
    byId('history').append(row);
  }
  byId('audit').textContent = JSON.stringify({ audit: view?.audit || [], delivery: view?.delivery || [] }, null, 2);
  updateActions();
}

async function upgradeDraft() {
  if (!view || dirty || documentValue.schemaVersion !== 1) return;
  const response = await fetch(`${previewUrl(view.item.id, view.revision.id)}&format=upgrade`, { credentials: 'same-origin', cache: 'no-store' });
  if (!response.ok) throw new Error(`تعذر تهيئة المسودة (${response.status}). أعد تحميل أحدث نسخة بعد مراجعة تغييراتك.`);
  const result = await response.json();
  if (result.expectedVersion !== view.item.version || result.revisionId !== view.revision.id) {
    throw new Error('تغيرت النسخة أثناء التهيئة. أعد تحميل أحدث نسخة أولاً.');
  }
  documentValue = result.document;
  dirty = true;
  render();
  status('تم تجهيز التنسيق الموسع في الذاكرة فقط. احفظ لإنشاء مسودة جديدة؛ النسخة السابقة محفوظة.');
}

async function transition(action, revisionId = view.revision.id) {
  if (dirty && action !== 'restore') throw new Error('احفظ التغييرات قبل إجراء المراجعة.');
  const payload = { action, itemId: view.item.id, revisionId, expectedVersion: view.item.version };
  const reason = byId('override-reason').value;
  if (action === 'approve' && reason) payload.overrideReason = reason;
  const result = await request('transitions', payload);
  // The transition has committed; don't leave an old expectedVersion if the history refresh fails.
  view = result; documentValue = structuredClone(result.revision.document); dirty = false; render();
  status(`تم ${action} للنسخة ${result.revision.id}. جارٍ تحديث السجل…`);
  await load(result.item.id);
}

byId('title').addEventListener('input', (event) => { documentValue.title = event.target.value; changed(); });
byId('new-article').addEventListener('click', () => fresh('article'));
byId('new-hymn').addEventListener('click', () => fresh('hymn'));
byId('more').addEventListener('click', () => void run(() => list(cursor)));
byId('reload').addEventListener('click', () => {
  if (view && discard()) void run(() => load(view.item.id));
});
byId('add-block').addEventListener('click', () => {
  documentValue.blocks.push(newBlock(byId('block-type').value)); changed(); renderBlocks();
});
byId('form').addEventListener('submit', (event) => {
  event.preventDefault();
  void run(async () => {
    const result = await request('revisions', { document: documentValue, expectedVersion: view?.item.version ?? 0 });
    view = result; documentValue = structuredClone(result.revision.document); dirty = false; render();
    status(`تم حفظ النسخة ${result.revision.id}. جارٍ تحديث السجل…`);
    await load(result.item.id);
  });
});
byId('submit').addEventListener('click', () => void run(() => transition('submit')));
byId('approve').addEventListener('click', () => {
  if (window.confirm(`اعتماد النسخة ${view.revision.id} كما تظهر في المعاينة؟`)) void run(() => transition('approve'));
});
window.addEventListener('beforeunload', (event) => {
  if (dirty || busy) { event.preventDefault(); event.returnValue = ''; }
});
void run(async () => { await list(); status('اختر محتوى أو ابدأ مسودة فارغة. تسوية مصادر التجربة ما زالت مطلوبة.'); });
