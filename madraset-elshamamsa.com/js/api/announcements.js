/** Caching Strategy: Network only **/
// Not critical if not loaded, highly volatile

async function initializeAnnouncement() {
    // Read from the network
    let announcement = await getAnnouncement();

    // If we have it
    if (announcement && announcement.socialMessage) {
        // Update rendering
        renderAnnouncement(announcement);
    }
}

async function getAnnouncement() {
    const response = await fetch('https://madraset-elshamamsa.com/api/index.php/announcements', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    // The API call was successful!
    if (response.ok) {
        const data = await response.json();
        return data;
    } else {
        const error = await Promise.reject(response);
        console.warn('Something went wrong.', error);
        return null;
    }
}

function renderAnnouncement(announcement) {
    if (!announcement) return;

    const announcementPathElem = document.getElementById("fetch-announcement");
    if (announcementPathElem)
        announcementPathElem.innerHTML =
            '<div class="alert alert bg-' + announcement.socialBgName
            + '-light container text-center d-print-none" role="alert"> \
                <span class="badge rounded-pill bg-' + announcement.socialBgName + '-dark"> \
                    <i>#' + announcement.socialBadgeText + '_الأسبوع</i>\
                </span> '
            + announcement.socialMessage +
            '</div> ';
}

export {initializeAnnouncement}