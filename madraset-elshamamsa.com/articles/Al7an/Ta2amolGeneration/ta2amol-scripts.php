<?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
<script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

<script>
    // Category scripts
    // Badge class
    var articleCategory = <?php echo "\"" . $articleData["Category"] . "\""; ?>;
    var classToAdd = "bg-default";

    // https://mdbootstrap.com/docs/jquery/components/badges/#pills
    if (articleCategory == "صوم الرسل" || articleCategory == "عيد النيروز") classToAdd = "badge-info";
    else if (articleCategory == "التسبحة" || articleCategory == "شهر كيهك") classToAdd = "badge-success";
    else if (articleCategory == "عيد الميلاد" || articleCategory == "عيد الغطاس") classToAdd = "badge-light";
    else if (articleCategory == "الصوم الكبير") classToAdd = "badge-danger";
    else if (articleCategory == "القداس" || articleCategory == "رفع بخور") classToAdd = "badge-dark";
    else if (articleCategory == "الخمسين المقدسة") classToAdd = "badge-secondary";
    else if (articleCategory == "صوم العدرا" || articleCategory == "مناسبات تانية") classToAdd = "badge-warning";
    else if (articleCategory == "أسبوع الآلام") classToAdd = "badge-primary";
    // Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink

    document.getElementById("articleBadge").classList.add(classToAdd);

    // Reload images async
    function ReLoadImages() {
        $('img[data-lazysrc]').each(function () {
            $(this).attr('src', $(this).attr('data-lazysrc'));
        });
    }

    document.addEventListener('readystatechange', event => {
        if (event.target.readyState === "interactive") {
            ReLoadImages();
        }
    });

    var ta2amolId = <?php echo $ta2amolId; ?>;
    var toLike = 1; // Default, will be updated by hydration

    // Social counters placeholders
    var nbLikes = 0, nbFb = 0, nbTwitter = 0, nbWhatsapp = 0, nbDownload = 0, nbViews = 0;

    function initializePage() {
        // Hydration handled by module below
    }

    async function incrementViewsCounter() {
        await performStatsAction('ta2amol', ta2amolId, 'view');
    }

    // Like
    async function likeArticle() {
        const data = await performStatsAction('ta2amol', ta2amolId, 'like', { toLike: toLike });
        if (!data) return;

        if (data.status === 'unauthorized') {
            Toastify({
                text: "اعمل Log In عشان نقدر نحتفظ لك بالتأملات اللي بتحبها",
                duration: 5000,
                destination: "https://madraset-elshamamsa.com/login.php",
                newWindow: false,
                close: true,
                gravity: "top",
                position: "right",
                stopOnFocus: true
            }).showToast();
            return;
        }

        if (data.code == 4) {
            Toastify({
                text: "زودنا التأمل في صفحة (حسابي)",
                duration: 5000,
                destination: "https://madraset-elshamamsa.com/myAccount.php",
                newWindow: false,
                close: true,
                gravity: "top",
                position: "right"
            }).showToast();
            toLike = 0;
            const myModalEl = document.getElementById(data.responseTrophy);
            if (myModalEl) {
                const modal = new mdb.Modal(myModalEl);
                modal.show();
            }
        } else if (data.code == 1) {
            Toastify({
                text: "زودنا التأمل في صفحة (حسابي)",
                duration: 5000,
                destination: "https://madraset-elshamamsa.com/myAccount.php",
                newWindow: false,
                close: true,
                gravity: "top",
                position: "right"
            }).showToast();
            toLike = 0;
        } else if (data.code == 2) {
            Toastify({
                text: "شيلنا التأمل من صفحة (حسابي)",
                duration: 5000,
                destination: "https://madraset-elshamamsa.com/myAccount.php",
                newWindow: false,
                close: true,
                gravity: "top",
                position: "right"
            }).showToast();
            toLike = 1;
        }
    }

    // FB share
    var ArticleURL = <?php echo "\"" . $articleData["URL"] . "\""; ?>;
    var ArticleTitle = document.getElementById('articleTitle').innerText;

    window.fbAsyncInit = function () {
        FB.init({
            appId: '183500542062900',
            xfbml: true,
            version: 'v23.0'
        });
    };
    (function (d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v23.0";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));

    async function shareArticleFb() {
        // Share on FB
        FB.ui({
            method: 'share',
            href: ArticleURL,
            quote: "تأمل على " + ArticleTitle + " من مدرسة الشمامسة ",
            //mobile_iframe: true, // Must be removed, otherwise will not work on mobile
            display: 'dialog',
            hashtag: '#' + ArticleTitle.replaceAll(" ", "_")
        });

        await performStatsAction('ta2amol', ta2amolId, 'share', { detail: 'fb' });
    }

    // Twitter share
    async function shareArticleTwitter() {
        var message = "تأمل على " + ArticleTitle + " من مدرسة الشمامسة " + encodeURIComponent("\n");

        var twitter_url = "https://twitter.com/intent/tweet?text=" +
            message +
            "&url=" + encodeURIComponent(ArticleURL) +
            "&hashtags=" + encodeURIComponent(ArticleTitle.replaceAll(" ", "_"));

        // Share on Twitter
        window.open(twitter_url, '_blank');
        await performStatsAction('ta2amol', ta2amolId, 'share', { detail: 'twitter' });
    }

    // Whatsapp share
    async function shareArticleWhatsapp() {
        var message = "تأمل على " + ArticleTitle + " من مدرسة الشمامسة ";

        await performStatsAction('ta2amol', ta2amolId, 'share', { detail: 'whatsapp' });

        // Share on Whatsapp
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            var whatsapp_url = "whatsapp://send?text=" + encodeURIComponent(ArticleURL) + " \n" + message;
            window.location.href = whatsapp_url;
        } else {
            var whatsapp_url = "https://web.whatsapp.com/send?text=" + encodeURIComponent(ArticleURL) + " \n" + message;
            window.open(whatsapp_url, '_blank');
        }

    }

    // Download
    var fullPath = <?php echo "\"" . $fullPath . "\""; ?>;

    async function downloadArticle() {
        window.open(fullPath, '_blank');
        await performStatsAction('ta2amol', ta2amolId, 'share', { detail: 'download' });
    }
</script>

<script type="module">
    import { hydrateStats, performStatsAction } from 'https://madraset-elshamamsa.com/js/api/stats_v3.js';
    
    // Expose to window for legacy onclick handlers
    window.hydrateStats = hydrateStats;
    window.performStatsAction = performStatsAction;

    // Record view and hydrate
    performStatsAction('ta2amol', ta2amolId, 'view');
    hydrateStats('ta2amol', ta2amolId);

    // Fetch additional dynamic content (Related articles + specific user like state)
    async function hydrateDynamicContent() {
        try {
            const container = document.getElementById('ta2amol-navigation-container');
            const category = container ? container.getAttribute('data-category') : '';
            
            const response = await fetch(`https://madraset-elshamamsa.com/api/index.php/ta2amol-dynamic?id=${ta2amolId}&unread=1&category=${encodeURIComponent(category)}`);
            if (!response.ok) return;
            
            const data = await response.json();
            if (data.status === 'success') {
                // 1. Update like status if inconsistent with stats_v3 (stats_v3 should handle it but extra check helps)
                if (data.userLiked) {
                    const likeElem = document.getElementById('likeFa');
                    if (likeElem) {
                        likeElem.classList.remove('far');
                        likeElem.classList.add('fas');
                    }
                    window.toLike = 0;
                }

                // 2. Render related content
                if (data.relatedHtml && data.relatedHtml.trim() !== '') {
                    const cardsContainer = document.getElementById('ta2amol-related-cards');
                    if (cardsContainer) {
                        cardsContainer.innerHTML = data.relatedHtml;
                        container.classList.remove('d-none');
                        
                        // Show "See More" button if we have content
                        const moreBtn = document.getElementById('ta2amol-related-more');
                        if (moreBtn) moreBtn.classList.remove('d-none');

                        // Trigger image reload for lazy loading in dynamic content
                        if (typeof ReLoadImages === 'function') ReLoadImages();
                        window.UnreadSuggestions?.refresh(container);
                    }
                }
            }
        } catch (error) {
            console.error('Failed to hydrate dynamic content:', error);
            // Graceful failure: sections remain hidden (d-none)
        }
    }

    hydrateDynamicContent();
</script>
