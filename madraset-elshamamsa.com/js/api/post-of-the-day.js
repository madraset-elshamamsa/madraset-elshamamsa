/** Caching Strategy: Network only **/
// Changing everyday, not critical if not loaded

async function initializePostOfTheDay() {
    // Read from the network
    let postOfTheDay = await getPostOfTheDay();
    // If we have it
    if (postOfTheDay) {
        // Update rendering
        renderPostOfTheDay(postOfTheDay);
    }
}

async function getPostOfTheDay() {
    const response = await fetch('https://madraset-elshamamsa.com/api/index.php/post-of-the-day', {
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

function renderPostOfTheDay(postOfTheDay) {
    if (!postOfTheDay || !postOfTheDay.postOfTheDayAdText) return;

    const postOfTheDayPathElem = document.getElementById("fetch-post-of-the-day");
    if (postOfTheDayPathElem)
        postOfTheDayPathElem.innerHTML = postOfTheDay.postOfTheDayAdText;
}

initializePostOfTheDay();