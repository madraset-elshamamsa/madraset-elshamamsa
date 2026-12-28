<?php require $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
<script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>
<script src="https://assets.madraset-elshamamsa.com/third_party/confetti.browser.min.js"></script>

<script>
    /** Settings **/
    var isLa7nArabic = <?php echo $la7nIs3araby ?>;
    var isLa7nEbty = <?php echo $la7nIsEbty ?>;
    var isLa7nMo3arrab = <?php echo $la7nIsMo3arrab ?>;
    var fontSizeChosen = <?php echo $la7nFontSize; ?>;

    function initializePage() {
        initializeSettingsGUI();
        applySettings();
    }

    function initializeSettingsGUI() {
        if (isLa7nArabic == 1) document.getElementById("la7n3arabySelect").checked = true;
        else document.getElementById("la7n3arabySelect").checked = false;
        if (isLa7nEbty == 1) document.getElementById("la7nEbtySelect").checked = true;
        else document.getElementById("la7nEbtySelect").checked = false;
        if (isLa7nMo3arrab == 1) document.getElementById("la7nMo3arrabSelect").checked = true;
        else document.getElementById("la7nMo3arrabSelect").checked = false;
        document.getElementById("la7nFontSize").value = fontSizeChosen;
    }

    function applySettings() {
        // Check the user settings
        var isCopticText = document.getElementById("la7nEbtySelect").checked;
        var isMo3arrabText = document.getElementById("la7nMo3arrabSelect").checked;
        var isArabicText = document.getElementById("la7n3arabySelect").checked;
        var fontSize = document.getElementById("la7nFontSize").value;

        // Show and hide columns according to user's selected
        var copticParts = document.getElementsByClassName("la7n-text-coptic");
        for (var i = 0; i < copticParts.length; i++) {
            if (!isCopticText) copticParts[i].style.display = "none";
            else copticParts[i].style.display = "block";
            copticParts[i].style.fontSize = fontSize + "px";
        }
        var arabicParts = document.getElementsByClassName("la7n-text-arabic");
        for (var i = 0; i < arabicParts.length; i++) {
            if (!isArabicText) {
                // If the class never-hidden is added, we should never hide this text
                if (!arabicParts[i].classList.contains('never-hidden'))
                    arabicParts[i].style.display = "none";
            } else arabicParts[i].style.display = "block";
            arabicParts[i].style.fontSize = fontSize + "px";
        }
        var mo3arrabParts = document.getElementsByClassName("la7n-text-mo3arrab");
        for (var i = 0; i < mo3arrabParts.length; i++) {
            if (!isMo3arrabText) mo3arrabParts[i].style.display = "none";
            else mo3arrabParts[i].style.display = "block";
            mo3arrabParts[i].style.fontSize = fontSize + "px";
        }

        // Count actual visible languages per group, including Arabic-only hymns.
        document.querySelectorAll('#la7n-text-section .la7n-verses').forEach(function(group) {
            var visibleLanguages = ['arabic', 'mo3arrab', 'coptic'].filter(function(language) {
                return Array.from(group.getElementsByClassName('la7n-text-' + language)).some(function(part) {
                    return part.style.display !== 'none';
                });
            });
            group.dataset.languageCount = visibleLanguages.length;
            // The reading measure follows the user's font-size control.
            group.style.fontSize = fontSize + 'px';
        });
    }

    function showSettingsClicked() {
        initializeSettingsGUI();
        //$('#settingsModal').modal('show');
    }

    function settingsSaveClicked() {
        // Get the settings
        var isAraby = document.getElementById("la7n3arabySelect").checked;
        var isEbty = document.getElementById("la7nEbtySelect").checked;
        var isMo3arrab = document.getElementById("la7nMo3arrabSelect").checked;
        var fontSize = document.getElementById("la7nFontSize").value;
        var isM3allem = false; // Stubbed

        if (!isAraby && !isEbty && !isMo3arrab) {
            alert("لازم تختار على الأقل لغة واحدة");
            return;
        }

        // Save them by php in a cookie
        formData = {
            'isAraby': isAraby,
            'isEbty': isEbty,
            'isMo3arrab': isMo3arrab,
            'fontSize': fontSize,
            'isM3allem': isM3allem
        };
        $.ajax({
            url: "../../la7nGeneration/saveSettingsCookie.php",
            type: "POST",
            data: formData,
            success: function (data, textStatus, jqXHR) {
                // Show success to the user
                if (data.code) {
                    isLa7nArabic = isAraby;
                    isLa7nEbty = isEbty;
                    isLa7nMo3arrab = isMo3arrab;
                    fontSizeChosen = fontSize;
                }

            },
            error: function (jqXHR, textStatus, errorThrown) {
                toastr.error(jqXHR);
            }
        });
        // Apply them
        applySettings();
    }

    // Category scripts
    // Badge class
    var articleCategory = <?php echo "\"" . $la7nData["Monasba"] . "\""; ?>;
    var classToAdd = "bg-default";

    // https://mdbootstrap.com/docs/jquery/components/badges/#pills
    if (articleCategory == "صوم الرسل" || articleCategory == "عيد النيروز") classToAdd = "badge-info";
    else if (articleCategory == "التسبحة" || articleCategory == "كيهك") classToAdd = "badge-success";
    else if (articleCategory == "عيد الميلاد" || articleCategory == "عيد الغطاس" || articleCategory == "الميلاد و الغطاس") classToAdd = "badge-light";
    else if (articleCategory == "الصوم الكبير") classToAdd = "badge-danger";
    else if (articleCategory == "القداس" || articleCategory == "رفع بخور باكر و عشية") classToAdd = "badge-dark";
    else if (articleCategory == "الخمسين المقدسة") classToAdd = "badge-secondary";
    else if (articleCategory == "صوم العدرا" || articleCategory == "المناسبات") classToAdd = "badge-warning";
    else if (articleCategory == "أسبوع الآلام") classToAdd = "badge-primary";
    // Other colors: cyan, light-blue, indigo, purpleو orange, badge-success, pink

    document.getElementById("la7nBadge").classList.add(classToAdd);

    /** Images **/
    // Reload images async
    function ReLoadImages() {
        $('img[data-lazysrc]').each(function () {
            //* set the img src from data-src
            $(this).attr('src', $(this).attr('data-lazysrc'));
        });
    }

    document.addEventListener('readystatechange', event => {
        if (event.target.readyState === "interactive") { //or at "complete" if you want it to execute in the most last state of window.
            ReLoadImages();
            initializePage();
        }
    });

    /** Share **/
    var la7nId = <?php echo $la7nId; ?>;
    var toLike = 1; // Default, will be updated by hydration

    // Like
    async function likeArticle() {
        const data = await performStatsAction('la7n', la7nId, 'like', { toLike: toLike });
        if (!data) return;

        if (data.status === 'unauthorized') {
            Toastify({
                text: data.message || "اعمل Log In عشان نقدر نحتفظ لك بالألحان اللي بتحبها",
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
                text: "زودنا اللحن في صفحة (حسابي)",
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
                text: "زودنا اللحن في صفحة (حسابي)",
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
                text: "شيلنا اللحن من صفحة (حسابي)",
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
    var ArticleURL = <?php echo "\"" . $la7nData["URL"] . "\""; ?>;
    var ArticleTitle = document.getElementById('la7nTitle') ? document.getElementById('la7nTitle').innerText : "";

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
        FB.ui({
            method: 'share',
            href: ArticleURL,
            quote: "لحن " + ArticleTitle + " من مدرسة الشمامسة ",
            display: 'dialog',
            hashtag: '#' + ArticleTitle.replaceAll(" ", "_")
        });
        await performStatsAction('la7n', la7nId, 'share', { detail: 'fb' });
    }

    // Twitter share
    async function shareArticleTwitter() {
        var message = "لحن " + ArticleTitle + " من مدرسة الشمامسة " + encodeURIComponent("\n");
        var twitter_url = "https://twitter.com/intent/tweet?text=" + message + "&url=" + encodeURIComponent(ArticleURL) + "&hashtags=" + encodeURIComponent(ArticleTitle.replaceAll(" ", "_"));
        window.open(twitter_url, '_blank');
        await performStatsAction('la7n', la7nId, 'share', { detail: 'twitter' });
    }

    // Whatsapp share
    async function shareArticleWhatsapp() {
        var message = "لحن " + ArticleTitle + " من مدرسة الشمامسة ";
        await performStatsAction('la7n', la7nId, 'share', { detail: 'whatsapp' });
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            window.location.href = "whatsapp://send?text=" + encodeURIComponent(ArticleURL) + " \n" + message;
        } else {
            window.open("https://web.whatsapp.com/send?text=" + encodeURIComponent(ArticleURL) + " \n" + message, '_blank');
        }
    }

    // Download
    var fullPath = <?php echo "\"" . $fullPath . "\""; ?>;
    async function downloadArticle() {
        window.open(fullPath, '_blank');
        await performStatsAction('la7n', la7nId, 'share', { detail: 'download' });
    }

    /**  7efz feature **/
    var isUser7afezLa7n = <?php echo $isUser7afezLa7n; ?>;

    function la7nAudioPlayEvent() {
        document.getElementById("la7n7efzSelect").disabled = false;
        if (document.getElementById("must-listen-disclaimer"))
            document.getElementById("must-listen-disclaimer").classList.add('d-none');
        if (document.getElementById("videoMask"))
            document.getElementById("videoMask").style.display = "none";

    }

    if (isUser7afezLa7n == 1) {
        document.getElementById("la7n7efzSelect").checked = true;
    }

    function la7n7efzModal() {
        if (isUser7afezLa7n == 0) {
            const myModalEl = document.getElementById("learnModal");
            const modal = new mdb.Modal(myModalEl)
            modal.show()
        }
        else {
            la7n7efzChange();
        }
    }

    function la7n7efzChange() {
        isUser7afezLa7n = 1 - isUser7afezLa7n;

        let contactFormToast = document.getElementById('la7n-learn-toast');
        let contactFormToastMessage = document.getElementById('la7n-learn-toast-message');

        formData = {
            "la7nId": <?php echo $la7nId; ?>,
            "is7afez": isUser7afezLa7n
        };
        $.ajax({
            url: "../../learn/e7faz-la7n.php",
            type: "POST",
            data: formData,
            success: function (data, textStatus, jqXHR) {
                if ((data.code == 1) || (data.code == 4)) {
                    // Gamification Confetti Animation
                    if (typeof confetti === 'function') {
                        confetti({ particleCount: 100, spread: 70, origin: { y: 0.6 } });
                    }

                    contactFormToast.classList.add('d-none');
                    contactFormToast.classList.remove('alert-danger');
                    contactFormToast.classList.add('alert-success');
                    contactFormToast.classList.remove('alert-info');
                    contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-check me-3"></i>' + data.message + '<span>';
                    contactFormToast.classList.remove('d-none');

                    if (data.code == 4) {
                        //document.getElementById("likedText").innerHTML = "Favourite";
                        //toastr.success(data.message);
                        const myModalEl = document.getElementById(data.responseTrophy);
                        const modal = new mdb.Modal(myModalEl)
                        modal.show()
                    }
                } else if (data.code == 3) {
                    contactFormToast.classList.add('d-none');
                    contactFormToast.classList.remove('alert-danger');
                    contactFormToast.classList.remove('alert-success');
                    contactFormToast.classList.add('alert-info');
                    contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-info-circle me-3"></i>' + data.message + "<br><a href=\"http://madraset-elshamamsa.com/login.php\">من هنا</a>" + '</span>';
                    contactFormToast.classList.remove('d-none');
                } else if (data.code == 2) {
                    contactFormToast.classList.add('d-none');
                    contactFormToast.classList.remove('alert-danger');
                    contactFormToast.classList.remove('alert-success');
                    contactFormToast.classList.add('alert-info');
                    contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-info-circle me-3"></i>' + data.message + '</span>';
                    contactFormToast.classList.remove('d-none');
                } else if (data.code == 0) {
                    contactFormToast.classList.add('d-none');
                    contactFormToast.classList.remove('alert-info');
                    contactFormToast.classList.remove('alert-success');
                    contactFormToast.classList.add('alert-danger');
                    contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + data.message + '<span>';
                    contactFormToast.classList.remove('d-none');
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                contactFormToast.classList.add('d-none');
                contactFormToast.classList.remove('alert-info');
                contactFormToast.classList.remove('alert-success');
                contactFormToast.classList.add('alert-danger');
                contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + jqXHR + '<span>';
                contactFormToast.classList.remove('d-none');
            }
        });
    }
    function toggleFocusMode() {
        const body = document.body;
        const btn = document.getElementById('focusModeBtn');
        const icon = btn.querySelector('i');
        const isFocus = body.classList.toggle('focus-mode');

        if (isFocus) {
            btn.classList.replace('btn-outline-secondary', 'btn-secondary');
            icon.classList.replace('fa-expand', 'fa-compress');
            // Smoothly scroll to the text section when entering focus mode
            document.getElementById('la7n-text-section').scrollIntoView({ behavior: 'smooth' });
        } else {
            btn.classList.replace('btn-secondary', 'btn-outline-secondary');
            icon.classList.replace('fa-compress', 'fa-expand');
        }
    }

    // The focus button sits inside this section, so closing the section leaves focus mode too.
    document.getElementById('collapsetextSection').addEventListener('hidden.mdb.collapse', () => {
        if (!document.body.classList.contains('focus-mode')) return;
        toggleFocusMode();
        document.getElementById('la7n-text-section').scrollIntoView({ block: 'center' });
    });
</script>

<script type="module">
    import { hydrateStats, performStatsAction } from 'https://madraset-elshamamsa.com/js/api/stats_v3.js';

    // Expose to window for legacy onclick handlers
    window.hydrateStats = hydrateStats;
    window.performStatsAction = performStatsAction;

    // Hydrate stats immediately
    hydrateStats('la7n', la7nId);
</script>
