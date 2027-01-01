// Puts pages the visitor has not opened yet in the suggestion lists printed by
// /common/unread-suggestions.php. Uses only the reading history kept on this device.
(() => {
    const cardLink = card => card.querySelector('a.btn-block[href]');
    const cardKey = card => {
        const link = cardLink(card);
        // Some stored links are http:// or www., so compare paths only.
        return link ? new URL(link.href, location.origin).pathname : null;
    };

    function prepare(card) {
        const copy = document.importNode(card, true);
        copy.querySelectorAll('img[data-lazysrc]').forEach(img => {
            img.loading = 'lazy';
            img.src = img.dataset.lazysrc;
        });
        copy.querySelectorAll('video').forEach(video => { video.muted = true; });
        return copy;
    }

    function refresh(root = document) {
        const history = window.RecentReadingHistory;
        if (!history?.lastReads) return;
        const reads = history.lastReads();
        const used = new Set([location.pathname]);

        for (const list of root.querySelectorAll('[data-unread-list]')) {
            const shown = [...list.children].filter(child => child.localName !== 'template');
            const near = list.querySelector('template:not([data-unread-other])');
            const other = list.querySelector('template[data-unread-other]');
            const nearCards = new Set([...shown.slice(0, Number(list.dataset.unreadNear)), ...near.content.children]);
            const candidates = [...shown, ...near.content.children, ...other.content.children]
                .map(card => ({ card, key: cardKey(card) }))
                .filter(({ key }) => key && !used.has(key));
            const unread = candidates.filter(({ key }) => !reads.has(key));
            const read = candidates.filter(({ key }) => reads.has(key));
            // Opened longest ago first, but a series keeps its own order.
            if (!list.hasAttribute('data-unread-series')) read.sort((a, b) => reads.get(a.key) - reads.get(b.key));
            const chosen = [...unread, ...read].slice(0, Number(list.dataset.unreadList));
            chosen.forEach(({ key }) => used.add(key));

            // A heading that names one category must not sit above other categories.
            const heading = list.closest('[data-unread-block]')?.querySelector('[data-unread-heading]');
            if (heading && chosen.some(({ card }) => !nearCards.has(card))) heading.hidden = true;
            if (!chosen.length) list.closest('[data-unread-block]')?.setAttribute('hidden', '');

            if (chosen.length === shown.length && chosen.every(({ card }, index) => card === shown[index])) continue;
            const cards = chosen.map(({ card }) => shown.includes(card) ? card : prepare(card));
            shown.forEach(card => card.remove());
            list.prepend(...cards);
        }
    }

    window.UnreadSuggestions = { refresh };
    refresh();
})();
