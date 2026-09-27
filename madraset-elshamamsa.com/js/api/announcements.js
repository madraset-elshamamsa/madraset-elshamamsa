/** Network only: announcements change independently of page assets. */
async function initializeAnnouncement() {
    const container = document.getElementById('fetch-announcement');
    if (!container) return;
    try {
        const response = await fetch('/api/index.php/announcements');
        if (!response.ok) throw new Error(`Announcement request failed: ${response.status}`);
        const announcement = await response.json();
        const items = Array.isArray(announcement.items)
            ? announcement.items.filter(item => item && ['site', 'youtube', 'soundcloud'].includes(item.type))
            : announcement.socialMessage ? [{ type: 'site', ...announcement }] : [];
        if (!items.length) { container.hidden = true; return; }
        renderAnnouncement(container, items);
    } catch (error) {
        container.hidden = true;
        console.warn('Could not load announcements.', error);
    } finally {
        container.setAttribute('aria-busy', 'false');
    }
}

function renderAnnouncement(container, items) {
    container.replaceChildren();
    container.hidden = false;
    const slides = document.createElement('div');
    slides.className = 'announcement-slides d-grid gap-3';
    slides.id = 'announcement-slides';
    const nodes = items.map((item, index) => {
        const card = document.createElement('article');
        card.className = 'announcement-item d-flex align-items-center gap-3 p-3 border rounded bg-body text-body';
        if (items.length > 1) card.classList.add('px-5', 'px-lg-3');
        card.id = `announcement-item-${index}`;
        const logo = document.createElement('div');
        logo.className = 'announcement-logo flex-shrink-0 fs-2 text-center';
        logo.setAttribute('aria-hidden', 'true');
        const content = document.createElement('div');
        content.className = 'announcement-content text-start';
        if (item.type === 'site') {
            // Preserve the existing library badge and HTML message.
            const category = /^[a-z0-9-]+$/i.test(item.socialBgName) ? item.socialBgName : 'primary';
            const image = document.createElement('img');
            image.src = 'https://madraset-elshamamsa.com/apple-touch-icon.webp';
            image.width = 44;
            image.height = 44;
            image.alt = '';
            image.className = 'd-block rounded';
            logo.append(image);
            const badge = document.createElement('span');
            badge.className = `badge rounded-pill bg-${category}-dark`;
            badge.textContent = `#${item.socialBadgeText}_الأسبوع`;
            const message = document.createElement('div');
            message.className = 'announcement-message mt-1';
            message.innerHTML = item.socialMessage;
            content.append(badge, message);
        } else {
            const icon = document.createElement('i');
            icon.className = item.type === 'youtube' ? 'fab fa-fw fa-youtube' : 'fab fa-fw fa-soundcloud';
            logo.classList.add(item.type === 'youtube' ? 'text-danger' : 'text-warning');
            logo.append(icon);
            const platform = document.createElement('span');
            platform.className = 'announcement-platform d-block small opacity-75';
            platform.textContent = item.type === 'youtube' ? 'YouTube' : 'SoundCloud';
            const title = document.createElement('a');
            title.className = 'announcement-title d-block fw-bold';
            title.textContent = item.title;
            title.href = item.url;
            title.target = '_blank';
            title.rel = 'noopener noreferrer';
            title.setAttribute('aria-label', `${item.title} — ${platform.textContent} (يفتح في نافذة جديدة)`);
            content.append(platform, title);
            if (item.description) {
                const description = document.createElement('p');
                description.className = 'announcement-description mt-1 mb-0 small';
                description.textContent = item.description;
                content.append(description);
            }
        }
        card.append(logo, content);
        slides.append(card);
        return card;
    });
    container.append(slides);
    if (nodes.length < 2) return;

    const controls = document.createElement('div');
    controls.className = 'announcement-controls';
    // Match AboutUs: RTL previous points right, and next points left.
    for (const [direction, delta, iconDirection, label] of [
        ['prev', -1, 'next', 'الإعلان السابق'],
        ['next', 1, 'prev', 'الإعلان التالي'],
    ]) {
        const arrow = document.createElement('button');
        arrow.type = 'button';
        arrow.className = `carousel-control-${direction} w-auto px-2`;
        arrow.setAttribute('aria-label', label);
        arrow.setAttribute('aria-controls', slides.id);
        const icon = document.createElement('span');
        icon.className = `carousel-control-${iconDirection}-icon text-muted`;
        icon.setAttribute('aria-hidden', 'true');
        arrow.append(icon);
        arrow.addEventListener('click', () => {
            current = (current + delta + nodes.length) % nodes.length;
            update();
        });
        controls.append(arrow);
    }
    container.append(controls);
    const desktop = window.matchMedia('(min-width: 992px)');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let current = 0;
    let hovered = false;
    let timer;

    function updateTimer() {
        clearInterval(timer);
        if (desktop.matches || reducedMotion.matches || hovered || document.hidden
            || container.contains(document.activeElement)) return;
        timer = setInterval(() => { current = (current + 1) % nodes.length; update(); }, 7000);
    }
    function update() {
        // Preserve the focused desktop link if the viewport switches to mobile.
        const focused = nodes.findIndex(node => node.contains(document.activeElement));
        if (!desktop.matches && focused !== -1) current = focused;
        nodes.forEach((node, index) => {
            const visible = desktop.matches || index === current;
            node.classList.toggle('invisible', !visible);
            node.setAttribute('aria-hidden', String(!visible));
            node.inert = !visible;
        });
        controls.classList.toggle('d-none', desktop.matches);
        updateTimer();
    }
    container.addEventListener('mouseenter', () => { hovered = true; updateTimer(); });
    container.addEventListener('mouseleave', () => { hovered = false; updateTimer(); });
    container.addEventListener('focusin', updateTimer);
    container.addEventListener('focusout', () => queueMicrotask(updateTimer));
    document.addEventListener('visibilitychange', updateTimer);
    desktop.addEventListener('change', update);
    reducedMotion.addEventListener('change', update);
    update();
}

export { initializeAnnouncement };
