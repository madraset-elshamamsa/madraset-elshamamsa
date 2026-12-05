<?php require $_SERVER['DOCUMENT_ROOT'] . '/common/script-includes.php'; ?>
<script src="https://madraset-elshamamsa.com/js/validate-forms.js?v=<?php echo @filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/validate-forms.js'); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js"
    integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D"
    crossorigin="anonymous"></script>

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
            url: "./la7nGeneration/saveSettingsCookie.php",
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
        }
    });

    document.querySelectorAll('#pageNav .nav-link[href^="#"]').forEach(link => {
        link.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');

            // Prevent default jump
            e.preventDefault();

            // Close the offcanvas
            const offcanvasEl = document.querySelector('.offcanvas.show');
            const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasEl);
            offcanvasInstance.hide();

            // Scroll after offcanvas is fully hidden
            offcanvasEl.addEventListener('hidden.bs.offcanvas', () => {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }, {
                once: true
            });
        });
    });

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

</script>