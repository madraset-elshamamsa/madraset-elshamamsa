import './styles/content-preview.css';

// Select a Unicode font only for actual Coptic characters, leaving legacy font text unchanged.
for (const text of document.querySelectorAll('[data-content-preview] [lang="cop"]')) {
  if (/[\u2c80-\u2cff\u03e2-\u03ef]/u.test(text.textContent)) text.classList.add('content-coptic-unicode');
}

// Display preferences live only in this private page; never write the public hymn cookie.
for (const input of document.querySelectorAll('[data-preview-language]')) {
  input.addEventListener('change', () => {
    for (const cell of document.querySelectorAll('[data-content-language]')) {
      if (cell.dataset.contentLanguage === input.dataset.previewLanguage) cell.hidden = !input.checked;
    }
  });
}

for (const button of document.querySelectorAll('[data-content-video]')) {
  button.addEventListener('click', () => {
    // Match the server allowlist defensively; a recording never loads before a click.
    let url;
    try { url = new URL(button.dataset.contentVideo); } catch { return; }
    if (url.protocol !== 'https:' || !['www.youtube.com', 'youtube.com'].includes(url.hostname)
      || url.port || url.hash || url.username || url.password
      || !/^\/embed\/[A-Za-z0-9_-]{11}$/.test(url.pathname)) return;
    const frame = document.createElement('iframe');
    frame.title = button.dataset.videoTitle;
    // Approved exception: identify the site to YouTube without any private path/query.
    frame.referrerPolicy = 'origin';
    frame.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-presentation');
    frame.allow = 'fullscreen; encrypted-media; picture-in-picture';
    frame.allowFullscreen = true;
    frame.src = url.href;
    const wrapper = document.createElement('div');
    // MDB's 4:3 ratio keeps the player above YouTube's 200px height at our mobile breakpoint.
    wrapper.className = 'ratio ratio-4x3';
    wrapper.append(frame);
    button.replaceWith(wrapper);
    frame.focus();
  }, { once: true });
}
