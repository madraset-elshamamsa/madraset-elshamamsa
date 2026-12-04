import { currentSubscription, enableNotifications } from '../js/onesignal.js';

const key = 'bell-retry-after';
const retryDelay = 24 * 60 * 60 * 1000;

export function mountNotificationBell() {
  const root = document.createElement('aside');
  root.lang = 'ar';
  root.dir = 'rtl';
  // Fixed positioning keeps the popover anchored to the site's lower-left bell.
  root.style.cssText = 'position:fixed;bottom:1rem;left:1rem;z-index:1050;text-align:right;color:#263747';
  root.innerHTML = `
    <section id="push-panel" aria-labelledby="push-title" class="card p-3 mb-2" hidden
      style="width:min(23rem,calc(100vw - 2rem));max-height:75vh;overflow:auto;background:white">
      <h2 id="push-title" class="h5">تحب نبعت لك أخبار الموقع؟</h2>
      <form>
        <p>بنسأل عن سنّك عشان نعرف إذا كان ينفع نفعّل الإشعارات على الجهاز ده.</p>
        <fieldset><legend class="h6">اتولدت في أنهي شهر وسنة؟</legend>
          <div class="d-flex gap-2 mb-3">
            <label>الشهر<select class="form-select" required><option value="">اختار الشهر</option></select></label>
            <label>السنة<input class="form-control" type="number" min="1900" required inputmode="numeric" placeholder="سنة الميلاد"></label>
          </div>
        </fieldset>
        <button class="btn btn-primary">متابعة</button>
      </form>
      <p role="status" tabindex="-1"></p>
      <button type="button" class="btn btn-primary" data-subscribe hidden>عايز أشترك</button>
      <button type="button" class="btn btn-link" data-close>مش دلوقتي</button>
    </section>
    <button type="button" aria-label="الإشعارات" aria-controls="push-panel" aria-expanded="false"
      class="btn btn-primary rounded-circle" style="width:3.5rem;height:3.5rem;padding:0;display:block;margin-right:auto;font-size:1.6rem">🔔</button>`;
  document.body.append(root);
  const panel = root.querySelector('section');
  const bell = root.lastElementChild;
  const form = root.querySelector('form');
  const month = form.querySelector('select');
  const year = form.querySelector('input');
  const status = panel.querySelector('[role=status]');
  const subscribe = panel.querySelector('[data-subscribe]');
  const dismiss = panel.querySelector('[data-close]');
  let decision = '';
  let saved = '';
  function save(value) {
    saved = value;
    try { localStorage.setItem(key, value); } catch { /* Keep session state in memory. */ }
  }
  year.max = new Date().getFullYear();
  for (let i = 1; i <= 12; i++) month.add(new Option(String(i), String(i)));

  function render() {
    form.hidden = !!decision;
    subscribe.hidden = !['eligible', 'subscribed'].includes(decision);
    subscribe.textContent = decision === 'subscribed' ? 'إلغاء الاشتراك' : 'عايز أشترك';
    status.textContent = decision === 'later' ? 'تقدر تحاول تاني ' + new Date(Number(saved)).toLocaleString('ar-EG', {dateStyle:'short', timeStyle:'short'}) :
      decision === 'error' ? 'تعذّر التأكد من الاشتراك. جرّب تاني.' :
      decision === 'subscribed' ? 'أنت مشترك في الإشعارات.' :
      decision === 'eligible' ? 'هنبعت لك مرة في الأسبوع لحن أو آية أو كارتون.' : '';
    dismiss.textContent = decision === 'later' ? 'تمام' : 'مش دلوقتي';
    (decision ? status : month).focus();
  }
  function close() {
    panel.hidden = true;
    bell.setAttribute('aria-expanded', 'false');
    form.reset();
    bell.focus();
  }
  bell.onclick = async () => {
    if (!panel.hidden) return close();
    try { saved = localStorage.getItem(key) ?? ''; } catch { /* Use session state. */ }
    bell.disabled = true;
    try {
      const subscription = await currentSubscription();
      decision = subscription ? 'subscribed' : Number(saved) > Date.now() ? 'later' : '';
    } catch {
      decision = 'error';
    } finally {
      bell.disabled = false;
    }
    panel.hidden = false;
    bell.setAttribute('aria-expanded', 'true');
    render();
  };
  dismiss.onclick = close;
  root.onkeydown = event => { if (event.key === 'Escape' && !subscribe.disabled) close(); };
  form.onsubmit = event => {
    event.preventDefault();
    const now = new Date();
    if (new Date(+year.value, +month.value - 1, 1) > now) {
      status.textContent = 'اختار شهر وسنة في الماضي.';
      month.focus();
      return;
    }
    const eligibleFrom = new Date(+year.value + 13, +month.value, 1).getTime();
    decision = now.getTime() >= eligibleFrom ? 'eligible' : 'later';
    if (decision === 'later') save(String(now.getTime() + retryDelay));
    form.reset();
    render();
  };
  subscribe.onclick = async () => {
    subscribe.disabled = bell.disabled = dismiss.disabled = true;
    try {
      if (decision === 'subscribed') {
        const subscription = await currentSubscription();
        if (subscription && !await subscription.unsubscribe()) throw new Error('Unsubscribe failed');
        close();
      } else if (decision === 'eligible') {
        if (await Notification.requestPermission() === 'granted') {
          await enableNotifications();
          decision = 'subscribed';
          render();
        } else {
          status.textContent = 'الإشعارات مش مفعّلة. تقدر تغيّر الإذن من إعدادات المتصفح.';
        }
      }
    } catch {
      status.textContent = 'تعذّر تحديث الاشتراك. حدّث الصفحة وجرّب تاني.';
    } finally {
      subscribe.disabled = bell.disabled = dismiss.disabled = false;
      if (panel.hidden) bell.focus();
    }
  };
}
