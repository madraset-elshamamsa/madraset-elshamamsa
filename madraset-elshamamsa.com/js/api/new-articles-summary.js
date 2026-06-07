/** Caching Strategy: Network only **/
// Not critical if not loaded, maybe too much to store
import {
    get3idCard, getLa7nCard, getTa2amolCard, getTaqsCard, getCopticCard,
    getTari5Card, getCartoonCard, getWa3zaCard, getMola5asCard, getGeneralCard,
    getVerseCard, getBibleCard, getSeneksarCard
} from './helpers/library-cards.js';

async function initializeNewArticles() {
    // Read from the network
    let newArticles = await getNewArticles();
    // If we have it
    if (newArticles) {
        // Update rendering
        renderNewArticles(newArticles);
    }
}

async function getNewArticles() {
    const response = await fetch('https://madraset-elshamamsa.com/api/index.php/new-articles', {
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

function renderNewArticles(newArticles) {
    if (!newArticles) return;

    let newArticlesStr = '';
    if (
        newArticles.showRecentLa7n || newArticles.showRecentTa2amol || newArticles.showRecentTaqs ||
        newArticles.showRecentCoptic || newArticles.showRecentTari5 || newArticles.showRecentCartoon ||
        newArticles.showRecentWa3zat || newArticles.showRecentMola5as || newArticles.showRecentGeneral ||
        newArticles.showRecentVerse || newArticles.showRecentBible || newArticles.showRecentSeneksar
    ) {
        newArticlesStr += '\
        <!-- New articles -->\
        <section class="my-3">\
            <h2 class="text-center mb-5">صفحات جديدة</h2>\
            <div class="row gx-0 gy-4">';

        if (newArticles.showRecentSeneksar) newArticlesStr += getSeneksarCard(newArticles.rowRecentSeneksar);
        if (newArticles.showRecentLa7n) newArticlesStr += getLa7nCard(newArticles.rowRecentLa7n, true);
        if (newArticles.showRecentTa2amol) newArticlesStr += getTa2amolCard(newArticles.rowRecentTa2amol, true);
        if (newArticles.showRecentTaqs) newArticlesStr += getTaqsCard(newArticles.rowRecentTaqs, true);
        if (newArticles.showRecentCoptic) newArticlesStr += getCopticCard(newArticles.rowRecentCoptic, true);
        if (newArticles.showRecentTari5) newArticlesStr += getTari5Card(newArticles.rowRecentTari5, true);
        if (newArticles.showRecentCartoon) newArticlesStr += getCartoonCard(newArticles.rowRecentCartoon, true);
        if (newArticles.showRecentWa3zat) newArticlesStr += getWa3zaCard(newArticles.rowRecentWa3zat, true);
        if (newArticles.showRecentMola5as) newArticlesStr += getMola5asCard(newArticles.rowRecentMola5as, true);
        if (newArticles.showRecentGeneral) newArticlesStr += getGeneralCard(newArticles.rowRecentGeneral, true);
        if (newArticles.showRecentVerse) newArticlesStr += getVerseCard(newArticles.rowRecentVerse, true);
        if (newArticles.showRecentBible) newArticlesStr += getBibleCard(newArticles.rowRecentBible, true);

        newArticlesStr += '\
        </div>\
        </section>';
    }

    const articlesPathElem = document.getElementById("fetch-new-articles");
    if (articlesPathElem)
        articlesPathElem.innerHTML = newArticlesStr;
}

initializeNewArticles();