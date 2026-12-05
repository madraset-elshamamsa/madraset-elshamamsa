function validateString(str) {
    if (str.trim() == "" || str.length < 2 || str.length > 100)
        return false;
    else
        return true;
}
function validateParagraph(str) {
    if (str.trim() == "" || str.length < 2 || str.length > 500)
        return false;
    else
        return true;
}
function validateEmail(str) {
    if (str.trim() == "" || str.length < 6 || str.length > 50)
        return false;
    else {
        var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        if (!re.test(str))
            return false;
        else
            return true;
    }
}
function validateName(str) {
    if (validateString(str) == false)
        return "من فضلك اتأكد من الاسم";
    if (str.length > 10)
        return "لو اسمك أطول من 10 حروف، دخّل أول 10 حروف (ده اسمك الأول بس مش الاسم كامل)";
    var alphaExp = /^[a-zA-Z]+$/;
    if (!str.match(alphaExp)) {
        alphaExp = /^[\u0621-\u064A]+$/;
        if (!str.match(alphaExp))
            return "لازم الاسم يكون عربي أو إنجليزي و يكون حروف بس";
        else
            return "";
    }
    else
        return "";
}
function validateFullNameDouble(str) {
    if (str.indexOf(' ') <= 0)
        return "من فضلك دخّل الاسم ثنائي على الأقل";
    else {
        var arrayNames = str.split(" ");
        if (validateString(arrayNames[0]) == false || validateString(arrayNames[1]) == false)
            return "من فضلك اتأكد من الاسم";
        else
            return "";
    }
}
function validateFullName(str) {
    if (validateString(str) == false)
        return "من فضلك اتأكد من الاسم";
    if (str.length > 50)
        return "كفاية الاسم يكون ثلاثي";
    var alphaExp = /^[a-zA-Z ]+$/;
    if (!str.match(alphaExp)) {
        alphaExp = /^[\u0621-\u064A ]+$/;
        if (!str.match(alphaExp))
            return "من فضلك دخّل الاسم عربي أو إنجليزي و يكون حروف بس";
        else
            return validateFullNameDouble(str);
    }
    else
        return validateFullNameDouble(str);
}

function validateRoba3yName(str) {
    if (validateString(str) == false)
        return "من فضلك اتأكد من الاسم";
    if (str.length > 50)
        return "كفاية الاسم يكون رباعي";
    var alphaExp = /^[a-zA-Z ]+$/;
    if (!str.match(alphaExp)) {
        alphaExp = /^[\u0621-\u064A ]+$/;
        if (!str.match(alphaExp))
            return "من فضلك دخّل الاسم عربي أو إنجليزي و يكون حروف بس";
        else
            return validateFullNameRoba3y(str);
    }
    else
        return validateFullNameRoba3y(str);
}
function validateFullNameRoba3y(str) {
    var nbNames = str.split(" ").length;

    if (nbNames < 4)
        return "من فضلك دخّل الاسم رباعي";
    else {
        var arrayNames = str.split(" ");
        if (validateString(arrayNames[0]) == false || validateString(arrayNames[1]) == false
            || validateString(arrayNames[2]) == false || validateString(arrayNames[3]) == false)
            return "من فضلك اتأكد من الاسم";
        else
            return "";
    }
}

function validateForm() {
    var name = document.getElementById('form-contact-name').value;
    if (validateString(name) == false) {
        toastr.error("من فضلك دخّل اسمك");
        return false;
    }

    var email = document.getElementById('form-contact-email').value;
    if (validateEmail(email) == false) {
        toastr.error("من فضلك دخّل الemail");
        return false;
    }

    var subject = document.getElementById('form-contact-subject').value;
    if (validateString(subject) == false) {
        toastr.error("من فضلك دخّل موضوع الرسالة");
        return false;
    }

    var message = document.getElementById('form-contact-message').value;
    if (validateParagraph(message) == "") {
        toastr.error("من فضلك دخّل الرسالة");
        return false;
    }

    toastr.info("بنبعت الرسالة ...");

    formData = {
        'name': $('input[name=form-contact-name]').val(),
        'email': $('input[name=form-contact-email]').val(),
        'subject': $('input[name=form-contact-subject]').val(),
        'message': $('textarea[name=form-contact-message]').val()
    };
    $.ajax({
        url: "https://madraset-elshamamsa.com/php/mail.php",
        type: "POST",
        data: formData,
        success: function (data, textStatus, jqXHR) {
            toastr.success(data.message);
            if (data.code) //If mail was sent successfully, reset the form.
                $('#contact-form').closest('form').find("input[type=text], textarea").val("");
        },
        error: function (jqXHR, textStatus, errorThrown) {
            toastr.error(jqXHR);
        }
    });
}

function validateStringCount(str, minNbChars) {
    if (str.trim() == "" || str.length < minNbChars)
        return false;
    else
        return true;
}

function validateContactForm(event) {
    if (event) {
        event.preventDefault();
    }

    let isError = false;
    let errorMessage = "";
    let contactFormToast = document.getElementById('contact-form-toast');
    let contactFormToastMessage = document.getElementById('contact-form-toast-message');
    let contactFormButton = document.getElementById('contact-form-button');

    let name = document.getElementById('form-contact-name').value.trim();
    if (validateFullNameDouble(name) != "") {
        isError = true;
        errorMessage += "من فضلك دخّل اسمك ثنائي<br>";
    }
    let email = document.getElementById('form-contact-email').value.trim();
    if (validateEmail(email) == false) {
        isError = true;
        errorMessage += "من فضلك دخّل الemail <br>";
    }

    // No validation, automatically entered
    let subject = document.getElementById('form-contact-subject').value.trim();

    let message = document.getElementById('form-contact-message').value.trim();
    if (validateStringCount(message, 10) == false || validateParagraph(message) == false) {
        isError = true;
        errorMessage += "من فضلك دخّل الرسالة <br>";
    }

    if (isError) {
        contactFormToast.classList.add('d-none');
        contactFormToast.classList.remove('alert-info');
        contactFormToast.classList.remove('alert-success');
        contactFormToast.classList.add('alert-danger');
        contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + errorMessage + '<span>';
        contactFormToast.classList.remove('d-none');
        return false;
    }

    else {
        contactFormButton.disabled = true;

        contactFormToast.classList.add('d-none');
        contactFormToast.classList.remove('alert-danger');
        contactFormToast.classList.remove('alert-success');
        contactFormToast.classList.add('alert-info');
        contactFormToastMessage.innerHTML = '<div class="spinner-border me-2" role="status"><span class="visually-hidden">Loading...</span></div><span class="fw-bold text-large">بنبعت الرسالة</span>';
        contactFormToast.classList.remove('d-none');

        formData = {
            'name': name,
            'email': email,
            'subject': subject,
            'message': message,
            'csrf_token': document.querySelector('form#contact-form input[name="csrf_token"]').value
        };

        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function () {
            if (this.readyState == XMLHttpRequest.DONE) {
                if (this.status === 0 || (this.status >= 200 && this.status < 400)) {
                    responseCode = this.responseText;

                    if (responseCode != "0") // error
                    {
                        let errorMessage = "";
                        if (responseCode == "1") errorMessage = "من فضلك دخّل اسمك";
                        else if (responseCode == "2") errorMessage = "من فضلك دخّل الemail";
                        else if (responseCode == "3") errorMessage = "من فضلك اتأكد إن الemail مكتوب صح";
                        else if (responseCode == "4") errorMessage = "من فضلك دخّل موضوع الرسالة";
                        else if (responseCode == "5") errorMessage = "من فضلك دخّل الرسالة";
                        else errorMessage = "معلش حصلت مشكلة من عندنا و ماعرفناش نبعت الرسالة ... ممكن تحاول كمان شوية؟ :-)";
                        contactFormToast.classList.add('d-none');
                        contactFormToast.classList.add('alert-danger');
                        contactFormToast.classList.remove('alert-success');
                        contactFormToast.classList.remove('alert-info');
                        contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + errorMessage + '<span>';
                        contactFormToast.classList.remove('d-none');

                        contactFormButton.disabled = false; // re-enable the button
                    }
                    else // success
                    {
                        contactFormToast.classList.add('d-none');
                        contactFormToast.classList.remove('alert-danger');
                        contactFormToast.classList.add('alert-success');
                        contactFormToast.classList.remove('alert-info');
                        contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-check me-3"></i>' + "شكراً ليك على رسالتك، هانرد عليك في أقرب وقت :)" + '<span>';
                        contactFormToast.classList.remove('d-none');

                        document.getElementById('form-contact-message').disabled = true;
                    }
                }
                else {
                    // TBD: error from server
                    errorMessage = "معلش حصلت مشكلة من عندنا و ماعرفناش نبعت الرسالة ... ممكن تحاول كمان شوية؟ :-)";
                    contactFormToast.classList.add('d-none');
                    contactFormToast.classList.add('alert-danger');
                    contactFormToast.classList.remove('alert-success');
                    contactFormToast.classList.remove('alert-info');
                    contactFormToastMessage.innerHTML = '<span class="fw-bold text-large"><i class="fas fa-exclamation-triangle me-3"></i>' + errorMessage + '<span>';
                    contactFormToast.classList.remove('d-none');

                    contactFormButton.disabled = false; // re-enable the button
                }

            }
        };
        xmlhttp.open("POST", "https://madraset-elshamamsa.com/php/send-contact-email.php", true);
        xmlhttp.setRequestHeader("Content-type", "application/json")
        xmlhttp.send(JSON.stringify(formData));
    }

}
// Parent tick box for under-13 accounts (signup + account edit).
// The box only shows when a birth date makes the user younger than 13 today.
var PARENT_CONSENT_MIN_AGE = 13;
var PARENT_CONSENT_MESSAGE = 'لو صاحب الحساب أصغر من 13 سنة، ولي الأمر لازم يعلّم على مربع الموافقة';

function isUnderParentConsentAge(dateStr) {
    if (!dateStr || !/^\d{4}-\d{2}-\d{2}$/.test(dateStr))
        return false;
    var parts = dateStr.split('-').map(Number);
    if (parts[0] < 1900)
        return false;
    var today = new Date();
    var limit = new Date(today.getFullYear() - PARENT_CONSENT_MIN_AGE, today.getMonth(), today.getDate());
    var birth = new Date(parts[0], parts[1] - 1, parts[2]);
    return birth > limit;
}

function setParentConsentVisible(show) {
    var wrap = document.getElementById('parentConsentWrap');
    var box = document.getElementById('parentConsent');
    if (!wrap || !box)
        return;
    wrap.classList.toggle('d-none', !show);
    box.disabled = !show;
    box.required = show;
    if (!show)
        box.checked = false;
}

function syncParentConsent() {
    var birthday = document.getElementById('birthday');
    setParentConsentVisible(!!birthday && isUnderParentConsentAge(birthday.value));
}

function parentConsentMissing() {
    var birthday = document.getElementById('birthday');
    if (!birthday || !isUnderParentConsentAge(birthday.value))
        return false;
    var box = document.getElementById('parentConsent');
    return !box || !box.checked;
}

(function () {
    function initParentConsent() {
        var birthday = document.getElementById('birthday');
        if (!birthday || !document.getElementById('parentConsentWrap'))
            return;
        birthday.addEventListener('input', syncParentConsent);
        birthday.addEventListener('change', syncParentConsent);
        syncParentConsent();
    }
    if (document.readyState === 'loading')
        document.addEventListener('DOMContentLoaded', initParentConsent);
    else
        initParentConsent();
})();
