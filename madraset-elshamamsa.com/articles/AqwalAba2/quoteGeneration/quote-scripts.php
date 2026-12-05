<?php include $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
<script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>

<script>
    // Category scripts
    // Badge class
    var quoteCategory = <?php echo "\"" . $articleData["Category"] . "\""; ?>;
    var classToAdd = "bg-default";

    // https://mdbootstrap.com/docs/jquery/components/badges/#pills
    if (quoteCategory == "تأمل") classToAdd = "badge-info";
    else if (quoteCategory == "تسبيح") classToAdd = "badge-success";
    else if (quoteCategory == "رجاء") classToAdd = "badge-light";
    else if (quoteCategory == "توبة") classToAdd = "badge-danger";
    else if (quoteCategory == "خدمة") classToAdd = "badge-dark";
    else if (quoteCategory == "تعليم") classToAdd = "badge-secondary";
    else if (quoteCategory == "وصية") classToAdd = "badge-warning";
    else if (quoteCategory == "صلاة") classToAdd = "badge-primary";
    // Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink

    document.getElementById("quoteBadge").classList.add(classToAdd);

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

    var quoteId = <?php echo $quoteId; ?>;
    var toLike = 1; // Default, will be updated by hydration

    // Social counters placeholders
    var nbLikes = 0, nbFb = 0, nbTwitter = 0, nbWhatsapp = 0, nbDownload = 0, nbViews = 0;

    function initializePage() {
        // Hydration handled by module below
    }

    async function incrementViewsCounter() {
        await performStatsAction('quote', quoteId, 'view');
    }

    // Like
    async function likeQuote() {
        const data = await performStatsAction('quote', quoteId, 'like', { toLike: toLike });
        if (!data) return;

        if (data.status === 'unauthorized') {
            Toastify({
                text: "اعمل Log In عشان نقدر نحتفظ لك بالأقوال اللي بتحبها",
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
                text: "زودنا القول في صفحة (حسابي)",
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
                text: "زودنا القول في صفحة (حسابي)",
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
                text: "شيلنا القول من صفحة (حسابي)",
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
    var quoteURL = <?php echo "\"" . $articleData["URL"] . "\""; ?>;
    var quoteTitle = <?php echo "\"" . $articleData["QuoteText"] . "\""; ?>;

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

    async function shareQuoteFb() {
        FB.ui({
            method: 'share',
            href: quoteURL,
            quote: "قول اليوم من مدرسة الشمامسة:  " + quoteTitle + "'\n" + "ابدأ يومك برسالة روحية معزية مع صلاة و تأمل",
            display: 'dialog',
            hashtag: '#قول_اليوم'
        });
        await performStatsAction('quote', quoteId, 'share', { detail: 'fb' });
    }

    // Twitter share
    async function shareQuoteTwitter() {
        var message = "قول اليوم من مدرسة الشمامسة:  " + quoteTitle + encodeURIComponent("\n");
        var twitter_url = "https://twitter.com/intent/tweet?text=" + message + "&url=" + encodeURIComponent(quoteURL) + "&hashtags=" + encodeURIComponent("قول_اليوم");
        window.open(twitter_url, '_blank');
        await performStatsAction('quote', quoteId, 'share', { detail: 'twitter' });
    }

    // Whatsapp share
    async function shareQuoteWhatsapp() {
        var message = "قول اليوم من مدرسة الشمامسة:  " + quoteTitle;
        await performStatsAction('quote', quoteId, 'share', { detail: 'whatsapp' });
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            window.location.href = "whatsapp://send?text=" + encodeURIComponent(quoteURL) + " \n" + message;
        } else {
            window.open("https://web.whatsapp.com/send?text=" + encodeURIComponent(quoteURL) + " \n" + message, '_blank');
        }
    }

    // Download
    var fullPath = <?php echo "\"" . $fullPath . "\""; ?>;
    async function downloadQuote() {
        window.open(fullPath, '_blank');
        await performStatsAction('quote', quoteId, 'share', { detail: 'download' });
    }
</script>

<script type="module">
    import { hydrateStats, performStatsAction } from 'https://madraset-elshamamsa.com/js/api/stats_v3.js';
    
    // Expose to window for legacy onclick handlers
    window.hydrateStats = hydrateStats;
    window.performStatsAction = performStatsAction;

    // Record view and hydrate
    performStatsAction('quote', quoteId, 'view');
    hydrateStats('quote', quoteId);
</script>
