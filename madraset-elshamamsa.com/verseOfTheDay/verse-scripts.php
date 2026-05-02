<script>
    var currentVerse = <?php echo $verseId; ?>;

    function goToPrevVerse() {
        if (currentVerse > 1) {
            currentVerse--;
            window.location.href = 'generateVerse.php?id=' + currentVerse;
        }
    }

    function goToNextVerse() {
        if (currentVerse < <?php echo $maxNumberVerses; ?>) {
            currentVerse++;
            window.location.href = 'generateVerse.php?id=' + currentVerse;
        }
    }

    var toLike = 1; // Default, will be updated by hydration
    // Social counters placeholders
    var nbLikes = 0, nbFb = 0, nbTwitter = 0, nbWhatsapp = 0;

    // Category scripts
    // Badge class
    var verseCategory = <?php echo "\"" . $row["Category"] . "\""; ?>;
    var classToAdd = "bg-default";

    // https://mdbootstrap.com/docs/jquery/components/badges/#pills
    if (verseCategory == "تأمل") classToAdd = "badge-info";
    else if (verseCategory == "تسبيح") classToAdd = "badge-success";
    else if (verseCategory == "رجاء") classToAdd = "badge-light";
    else if (verseCategory == "توبة") classToAdd = "badge-danger";
    else if (verseCategory == "خدمة") classToAdd = "badge-dark";
    else if (verseCategory == "تعليم") classToAdd = "badge-secondary";
    else if (verseCategory == "وصية") classToAdd = "badge-warning";
    else if (verseCategory == "صلاة") classToAdd = "badge-primary";

    if (document.getElementById("verseBadge")) {
        document.getElementById("verseBadge").classList.add(classToAdd);
    }

    // Like
    async function likeVerse() {
        const data = await performStatsAction('verses', currentVerse, 'like', { toLike: toLike });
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
                position: "right",
                stopOnFocus: true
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
    var verseURL = <?php echo "\"" . "https://madraset-elshamamsa.com/generateVerse.php?id=" . $verseId . "\""; ?>;
    var verseTitle = <?php echo "\"" . $row["Aya"] . "\""; ?>;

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

    async function shareVerseFb() {
        FB.ui({
            method: 'share',
            href: verseURL,
            quote: "آية اليوم من مدرسة الشمامسة:  " + verseTitle + "'\n" + "ابدأ يومك برسالة روحية معزية مع صلاة و تأمل",
            display: 'dialog',
            hashtag: '#آية_اليوم'
        });
        await performStatsAction('verses', currentVerse, 'share', { detail: 'fb' });
    }

    // Twitter share
    async function shareVerseTwitter() {
        var message = "آية اليوم من مدرسة الشمامسة:  " + verseTitle + encodeURIComponent("\n") +
            encodeURIComponent("ابدأ يومك برسالة روحية معزية مع صلاة و تأمل") + encodeURIComponent("\n");
        var twitter_url = "https://twitter.com/intent/tweet?text=" + message + "&url=" + encodeURIComponent(verseURL) + "&hashtags=" + encodeURIComponent("آية_اليوم");
        window.open(twitter_url, '_blank');
        await performStatsAction('verses', currentVerse, 'share', { detail: 'twitter' });
    }

    // Whatsapp share
    async function shareVerseWhatsapp() {
        var message = "آية اليوم من مدرسة الشمامسة:  " + verseTitle;
        await performStatsAction('verses', currentVerse, 'share', { detail: 'whatsapp' });
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            window.location.href = "whatsapp://send?text=" + encodeURIComponent(verseURL) + " \n" + message;
        } else {
            window.open("https://web.whatsapp.com/send?text=" + encodeURIComponent(verseURL) + " \n" + message, '_blank');
        }
    }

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
</script>

<script type="module">
    import { hydrateStats, performStatsAction } from 'https://madraset-elshamamsa.com/js/api/stats_v3.js';
    
    // Expose to window for legacy onclick handlers
    window.hydrateStats = hydrateStats;
    window.performStatsAction = performStatsAction;

    // Hydrate stats immediately
    hydrateStats('verses', currentVerse);
</script>
