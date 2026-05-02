/**
 * Stats Hydration Module
 * Provides real-time fetching and updating of content statistics (likes, shares, views)
 */

const API_BASE = 'https://madraset-elshamamsa.com/api/index.php';

/**
 * Fetches real-time stats for a content type and ID
 * @param {string} type - Content type (e.g., 'seneksar', 'taqs')
 * @param {number} id - Content ID
 */
async function fetchStats(type, id) {
    try {
        const response = await fetch(`${API_BASE}/stats?type=${type}&id=${id}`);
        if (!response.ok) throw new Error('Failed to fetch stats');
        return await response.json();
    } catch (error) {
        console.error('Error fetching stats:', error);
        return null;
    }
}

/**
 * Hydrates stats on the page
 * Looks for specific IDs: likeCounter, fbCounter, twCounter, whCounter, viewCounter
 * @param {string} type - Content type
 * @param {number} id - Content ID
 */
async function hydrateStats(type, id) {
    const stats = await fetchStats(type, id);
    if (!stats) return;

    updateCounter('likeCounter', stats.nbLikes);
    updateCounter('fbCounter', stats.nbFb);
    updateCounter('twCounter', stats.nbTwitter);
    updateCounter('whCounter', stats.nbWhatsapp);
    updateCounter('viewCounter', stats.nbViews);
    updateCounter('listenCounter', stats.nbListens);
    updateCounter('downloadCounter', stats.nbDownload);
    updateLikeIcon('likeFa', stats.userLiked);

    // Update global toLike if it exists (for legacy support)
    if (typeof window.toLike !== 'undefined') {
        window.toLike = stats.userLiked ? 0 : 1;
    }
}

/**
 * Helper to update a counter element
 * @param {string} id - Element ID
 * @param {number} value - Stats value
 */
function updateCounter(id, value) {
    const elem = document.getElementById(id);
    if (!elem) return;

    if (value > 0) {
        elem.innerText = value;
        elem.style.display = 'inline';
    } else {
        elem.style.display = 'none';
    }
}

/**
 * Helper to update the like icon state
 * @param {string} id - Element ID of the icon (i tag)
 * @param {boolean} userLiked - Whether the user liked the content
 */
function updateLikeIcon(id, userLiked) {
    const elem = document.getElementById(id);
    if (!elem) return;

    if (userLiked) {
        elem.classList.remove('far');
        elem.classList.add('fas');
    } else {
        elem.classList.remove('fas');
        elem.classList.add('far');
    }
}

/**
 * Perform a stats action (like, share, view)
 * @param {string} type - Content type
 * @param {number} id - Content ID
 * @param {string} action - Action ('like', 'share', 'view')
 * @param {object} extra - Extra data (e.g., detail for share, toLike for like)
 */
async function performStatsAction(type, id, action, extra = {}) {
    try {
        const response = await fetch(`${API_BASE}/stats`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                type,
                id,
                action,
                ...extra
            })
        });

        const data = await response.json();

        // If it was a success and returned new stats, update the UI
        if (data.status === 'success' && data.stats) {
            updateCounter('likeCounter', data.stats.nbLikes);
            updateCounter('fbCounter', data.stats.nbFb);
            updateCounter('twCounter', data.stats.nbTwitter);
            updateCounter('whCounter', data.stats.nbWhatsapp);
            updateCounter('viewCounter', data.stats.nbViews);
            updateCounter('listenCounter', data.stats.nbListens);
            updateCounter('downloadCounter', data.stats.nbDownload);

            // For likes, we might want to update the icon based on what the user just did
            if (action === 'like') {
                updateLikeIcon('likeFa', extra.toLike === 1);
                if (typeof window.toLike !== 'undefined') {
                    window.toLike = extra.toLike === 1 ? 0 : 1;
                }
            }
        }

        return data;
    } catch (error) {
        console.error('Error performing stats action:', error);
        return null;
    }
}

export { hydrateStats, performStatsAction, fetchStats };
