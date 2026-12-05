<?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
<script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

<script>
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

    var ketabId = <?php echo $ketabId; ?>;
    var toLike = 1; // Default, will be updated by hydration

    // Social counters placeholders
    var nbLikes = 0, nbFb = 0, nbTwitter = 0, nbWhatsapp = 0, nbDownload = 0, nbViews = 0;

    function initializePage() {
        // Hydration handled by module below
    }

    async function incrementViewsCounter() {
        await performStatsAction('books', ketabId, 'view');
    }

    // Like
    async function likeArticle() {
        const data = await performStatsAction('books', ketabId, 'like', { toLike: toLike });
        if (!data) return;

        if (data.status === 'unauthorized') {
            Toastify({
                text: "اعمل Log In عشان نقدر نحتفظ لك بالملخصات اللي بتحبها",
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
                text: "زودنا الملخص في صفحة (حسابي)",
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
                text: "زودنا الملخص في صفحة (حسابي)",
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
                text: "شيلنا الملخص من صفحة (حسابي)",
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
            quote: ArticleTitle + " من مدرسة الشمامسة ",
            display: 'dialog',
            hashtag: '#' + ArticleTitle.replaceAll(" ", "_")
        });

        await performStatsAction('books', ketabId, 'share', { detail: 'fb' });
    }

    // Twitter share
    async function shareArticleTwitter() {
        var message = ArticleTitle + " من مدرسة الشمامسة " + encodeURIComponent("\n");

        var twitter_url = "https://twitter.com/intent/tweet?text=" +
            message +
            "&url=" + encodeURIComponent(ArticleURL) +
            "&hashtags=" + encodeURIComponent(ArticleTitle.replaceAll(" ", "_"));

        // Share on Twitter
        window.open(twitter_url, '_blank');
        await performStatsAction('books', ketabId, 'share', { detail: 'twitter' });
    }

    // Whatsapp share
    async function shareArticleWhatsapp() {
        var message = ArticleTitle + " من مدرسة الشمامسة ";

        await performStatsAction('books', ketabId, 'share', { detail: 'whatsapp' });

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
        await performStatsAction('books', ketabId, 'share', { detail: 'download' });
    }
</script>

<script type="module">
    import { hydrateStats, performStatsAction } from 'https://madraset-elshamamsa.com/js/api/stats_v3.js';
    
    // Expose to window for legacy onclick handlers
    window.hydrateStats = hydrateStats;
    window.performStatsAction = performStatsAction;

    // Record view and hydrate
    performStatsAction('books', ketabId, 'view');
    hydrateStats('books', ketabId);
</script>
