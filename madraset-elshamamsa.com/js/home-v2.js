/** Home page v2: scroll-driven learn section, latest pages rail, reveal on scroll. */
const ART = 'https://assets.madraset-elshamamsa.com/images/home/v2/';
const LIBS = {
    al7an: ['ألحان', 'al7an', 'cymbals'],
    ta2amolat: ['تأملات الألحان', 'al7an', 'bulb'],
    taqs: ['طقس', 'taqs', 'church'],
    coptic: ['قبطي', 'coptic', 'key'],
    tari5: ['تاريخ كنيسة', 'tari5', 'scroll'],
    bible: ['ملخص الكتاب المقدس', 'bible', 'bible'],
    cartoon: ['كارتون', 'cartoon', 'film'],
    wa3zat: ['وعظات', 'wa3zat', 'mic'],
    kotob: ['كتب و مقالات', 'kotob', 'books'],
    general: ['معلومات عامة', 'general', 'magnifier'],
    elearning: ['دروس المدرسة', 'elearning', 'church'],
};
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
document.body.classList.add('h2-js');

function initLearn() {
    const section = document.getElementById('categoriesSection');
    if (!section) return;
    const steps = [...section.querySelectorAll('.h2-step')];
    const scenes = [...section.querySelectorAll('.h2-scene')];
    const dots = [...section.querySelectorAll('.h2-dots button')];
    const picked = steps.map(() => 0);
    let current = 0;

    function paint() {
        const tab = steps[current].querySelectorAll('.h2-tab')[picked[current]];
        const style = getComputedStyle(tab);
        section.style.setProperty('--lib', style.getPropertyValue('--c'));
        section.style.setProperty('--on', style.getPropertyValue('--o'));
        scenes[current].querySelectorAll('.h2-prop').forEach(prop =>
            prop.classList.toggle('is-lit', prop.dataset.lib === tab.dataset.lib));
    }
    function activate(index) {
        current = index;
        steps.forEach((step, i) => step.classList.toggle('is-active', i === index));
        scenes.forEach((scene, i) => scene.classList.toggle('is-on', i === index));
        dots.forEach((dot, i) => dot.classList.toggle('is-on', i === index));
        paint();
    }

    steps.forEach((step, si) => {
        const track = step.querySelector('.h2-track');
        const tabs = [...step.querySelectorAll('.h2-tab')];
        const slides = [...step.querySelectorAll('.h2-slide')];
        const prev = step.querySelector('.h2-more-prev');
        const next = step.querySelector('.h2-more-next');
        const moreDots = [...step.querySelectorAll('.h2-more-dots i')];
        const maxScroll = () => track.scrollWidth - track.clientWidth;
        const slideStep = () => Math.abs(slides[1].offsetLeft - slides[0].offsetLeft);
        const pick = (i, scroll) => {
            picked[si] = i;
            prev.classList.toggle('is-off', i === 0);
            next.classList.toggle('is-off', i === tabs.length - 1);
            if (i < tabs.length - 1) {
                next.querySelector('span').textContent = tabs[i + 1].textContent.trim();
                next.style.setProperty('--c', getComputedStyle(tabs[i + 1]).getPropertyValue('--c'));
                next.style.setProperty('--o', getComputedStyle(tabs[i + 1]).getPropertyValue('--o'));
            }
            moreDots.forEach((dot, k) => dot.classList.toggle('is-on', k === i));
            tabs.forEach((tab, k) => {
                tab.setAttribute('aria-selected', String(k === i));
                tab.tabIndex = k === i ? 0 : -1;
            });
            slides.forEach((slide, k) => slide.classList.toggle('is-current', k === i));
            if (scroll) track.scrollTo({ left: -Math.min(i * slideStep(), maxScroll()), behavior: reducedMotion.matches ? 'auto' : 'smooth' });
            if (si === current) paint();
        };
        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => pick(i, true));
            tab.addEventListener('keydown', event => {
                // RTL: the left arrow moves to the next tab.
                const delta = { ArrowLeft: 1, ArrowRight: -1 }[event.key];
                if (!delta) return;
                const next = (i + delta + tabs.length) % tabs.length;
                tabs[next].focus();
                pick(next, true);
            });
        });
        prev.addEventListener('click', () => pick(Math.max(picked[si] - 1, 0), true));
        next.addEventListener('click', () => pick(Math.min(picked[si] + 1, tabs.length - 1), true));
        slides.forEach((slide, i) => {
            // The edge of the next library peeks in: a tap there opens it instead of following its link.
            slide.addEventListener('click', event => {
                if (i === picked[si]) return;
                event.preventDefault();
                pick(i, true);
            });
            slide.addEventListener('focusin', event => {
                if (i !== picked[si] && event.target.matches(':focus-visible')) pick(i, true);
            });
        });
        let timer;
        track.addEventListener('scroll', () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                const left = Math.abs(track.scrollLeft);
                const i = left > maxScroll() - 4 ? slides.length - 1 : Math.round(left / slideStep());
                if (i !== picked[si]) pick(i, false);
            }, 80);
        }, { passive: true });
        step.addEventListener('focusin', () => activate(si));
        pick(0, false);
    });
    dots.forEach((dot, i) => dot.addEventListener('click', () =>
        steps[i].scrollIntoView({ behavior: reducedMotion.matches ? 'auto' : 'smooth', block: 'center' })));

    // Phones have no room for a sticky scene beside the text, so each card carries its own.
    const phone = matchMedia('(max-width: 860px)');
    const sceneBox = section.querySelector('.h2-scene-box');
    const placeScenes = () => scenes.forEach((scene, i) =>
        phone.matches ? steps[i].prepend(scene) : sceneBox.append(scene));
    phone.addEventListener('change', placeScenes);
    placeScenes();

    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        activate(steps.indexOf(entry.target));
        entry.target.classList.add('is-hinted');
    }), { rootMargin: '-45% 0px -45% 0px' });
    steps.forEach(step => observer.observe(step));
    activate(0);
}

function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text) node.textContent = text;
    return node;
}

function httpsUrl(value) {
    try {
        const url = new URL(value, location.origin);
        return url.protocol === 'https:' || url.origin === location.origin ? url.href : '';
    } catch { return ''; }
}

function pageCard(page) {
    const [libName, libClass, prop] = LIBS[page.lib] || LIBS.elearning;
    const card = el('a', `h2-np lib-${libClass}`);
    card.href = httpsUrl(page.url) || '#';

    const top = el('div', 'h2-np-top');
    top.append(el('span', 'h2-np-lib', `#${libName}`));
    if (page.isNew) top.append(el('span', 'h2-np-new', 'جديد'));
    const image = httpsUrl(page.image);
    if (image) {
        const img = el('img', 'h2-np-img');
        Object.assign(img, { src: image, alt: '', loading: 'lazy', decoding: 'async' });
        img.addEventListener('error', () => img.remove());
        top.append(img);
    }
    const sticker = el('img', 'h2-np-prop');
    Object.assign(sticker, { src: `${ART}prop-${prop}.webp?v=1`, alt: '', loading: 'lazy', width: 96, height: 96 });
    top.append(sticker);

    const body = el('div', 'h2-np-body');
    if (page.pill) body.append(el('span', 'h2-np-pill', `# ${page.pill}`));
    body.append(el('h3', '', page.title));
    if (page.summary) body.append(el('p', '', page.summary));
    const foot = el('div', 'h2-np-foot');
    foot.append(el('span', '', new Date(page.date).toLocaleDateString('ar-EG', { day: 'numeric', month: 'long', year: 'numeric' })));
    const counts = el('span', 'h2-np-count');
    for (const [key, icon, color] of [['likes', 'fas fa-star', '#e4a11b'], ['whatsapp', 'fab fa-whatsapp', '#14a44d'], ['downloads', 'fas fa-download', '#54b4d3']]) {
        const value = page.social?.[key];
        if (!value) continue;
        const item = el('span');
        item.style.color = color;
        const i = el('i', icon);
        i.setAttribute('aria-hidden', 'true');
        item.append(i, document.createTextNode(String(value)));
        counts.append(item);
    }
    foot.append(counts);
    body.append(foot);
    card.append(top, body);
    return card;
}

async function initLatestPages() {
    const section = document.getElementById('fetch-new-articles');
    const rail = document.getElementById('h2-rail');
    if (!section || !rail) return;
    try {
        const response = await fetch('/api/index.php/latest-pages');
        if (!response.ok) throw new Error(`latest-pages ${response.status}`);
        const { pages } = await response.json();
        if (!Array.isArray(pages) || !pages.length) return;
        rail.replaceChildren(...pages.map(pageCard));
        section.hidden = false;
        section.querySelectorAll('.h2-rail-nav button').forEach(button => button.addEventListener('click', () =>
            rail.scrollBy({ left: Number(button.dataset.d) * rail.clientWidth * 0.8, behavior: reducedMotion.matches ? 'auto' : 'smooth' })));
    } catch (error) {
        console.warn('Could not load the latest pages.', error);
    }
}

function initReveal() {
    const targets = document.querySelectorAll('.h2-reveal, .h2-path');
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add(entry.target.classList.contains('h2-path') ? 'is-seen' : 'is-in');
        observer.unobserve(entry.target);
    }), { threshold: 0.08 });
    targets.forEach(target => observer.observe(target));
}

// On phones the chat button would cover the hero buttons, so it waits for the first scroll.
function initTopView() {
    const hero = document.querySelector('.h2-ctas');
    if (!hero) return;
    new IntersectionObserver(([entry]) =>
        document.body.classList.toggle('h2-top-view', entry.isIntersecting || entry.boundingClientRect.top > 0)).observe(hero);
}

initLearn();
initLatestPages();
initReveal();
initTopView();
