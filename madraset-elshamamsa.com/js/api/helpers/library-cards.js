export function getBibleCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    let pictureSefr = "";
    if (rowEntry.thumbnailURL == "") {
        let cardObject = JSON.parse(rowEntry.sefrCard);
        pictureSefr = cardObject.Picture;
    } else {
        pictureSefr = rowEntry.thumbnailURL;
    }
    const mola5asObject = JSON.parse(rowEntry.Summary);
    const mola5as = mola5asObject.Mola5as;
    const she3ar = mola5asObject.She3ar;

    ret += '\
        <div class="col-md-4 mb-4 text-center">\
            <img src="' + pictureSefr + '" class="img-fluid rounded" alt="">\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge badge-primary h6 mb-3">#كتاب_مقدس</span>';

    ret += '<div class="d-flex justify-content-between align-items-center mb-2">';
    ret += '<h4 class="mb-0 fw-bold">' + rowEntry.Title + '</h4>';
    ret += '<span class="badge badge-pill badge-primary fw-normal"># ' + rowEntry.Category + '</span>';
    ret += '</div>';

    ret += '<p class="lead">' + mola5as + '</p>';

    if (she3ar) {
        ret += '<div class="small text-primary mb-3"><i class="fas fa-tag me-2"></i>' + she3ar + '</div>';
    }

    ret += getSocialCounters(rowEntry.Social || rowEntry.bibleSocial);

    ret += '<a class="btn btn-dark bg-dark-blue bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getVerseCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4 text-center">\
            <img src="https://assets.madraset-elshamamsa.com/images/Verses/' + rowEntry.Sora + '" class="img-fluid rounded" alt="">\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge badge-info h6 mb-3">#تأمل_على_آية</span>';

    ret += '<div class="mb-2">';
    ret += '<h6 class="badge badge-pill ';

    if (rowEntry.Category == "تأمل") ret += 'badge-info bg-light ';
    else if (rowEntry.Category == "تسبيح") ret += 'badge-success';
    else if (rowEntry.Category == "رجاء") ret += 'badge-light bg-light ';
    else if (rowEntry.Category == "توبة") ret += 'badge-danger';
    else if (rowEntry.Category == "خدمة") ret += 'badge-dark';
    else if (rowEntry.Category == "تعليم") ret += 'badge-secondary';
    else if (rowEntry.Category == "وصية") ret += 'badge-warning';
    else if (rowEntry.Category == "صلاة") ret += 'badge-primary';

    ret += '"># ' + rowEntry.Category + '</h6>';
    ret += '</div>';

    ret += '<h4 class="mb-3">' + rowEntry.Shahed + '</h4>';
    ret += '<p class="lead text-info">' + rowEntry.Aya + '</p>';

    ret += getSocialCounters(rowEntry.verseSocial);

    ret += '<a class="btn btn-info bg-info bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="https://madraset-elshamamsa.com/generateVerse.php?id=' + rowEntry.ID + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getGeneralCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4 text-center">\
            <img src="' + rowEntry.imageURL + '" class="img-fluid rounded" alt="">\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-ma3loma-dark h6 mb-3">#معلومات</span>';

    ret += '<div class="mb-2">';
    ret += '<h6 class="badge badge-pill ';

    if (rowEntry.Category == "معلومة تاريخية") ret += "bg-tari5";
    else if (rowEntry.Category == "معلومة كتابية") ret += "badge-primary";
    else if (rowEntry.Category == "معلومة كنسية") ret += "bg-taqs-dark";
    else ret += "bg-ma3loma-dark";

    ret += '"># ' + rowEntry.Category + '</h6>';
    ret += '</div>';

    ret += '<h4 class="mb-3">' + rowEntry.Ma3lomaTitle + '</h4>';
    ret += '<p class="lead">' + rowEntry.Summary + '</p>';

    ret += getSocialCounters(rowEntry.ma3lomaSocial);

    ret += '<a class="btn btn-warning bg-ma3loma-light bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getMola5asCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4 text-center">\
            <img src="' + rowEntry.imageURL + '" class="img-fluid rounded" alt="">\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-ketab-dark h6 mb-3">#كتب_تأملات</span>';

    ret += '<div class="d-flex justify-content-between align-items-center mb-2">';
    ret += '<h6 class="badge badge-pill bg-ketab-dark fw-normal"># ' + rowEntry.Category + '</h6>';

    const authorsObject = JSON.parse(rowEntry.KetabAuthor);
    const authorsText = authorsObject.author;
    if (authorsText && authorsText.length > 0) {
        ret += '<h6 class="badge badge-pill badge-success fw-normal ms-2"><i class="fas fa-pen me-2"></i>' + authorsText.join(' - ') + '</h6>';
    }
    ret += '</div>';

    ret += '<h4 class="mb-3">' + rowEntry.KetabTitle + '</h4>';
    ret += '<p class="lead">' + rowEntry.Summary + '</p>';

    ret += getSocialCounters(rowEntry.ketabSocial || rowEntry.mola5asSocial);

    ret += '<a class="btn btn-success bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getWa3zaCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4 text-center">\
            <img src="' + rowEntry.imageURL + '" class="img-fluid rounded" alt="">\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-wa3za h6 mb-3">#وعظات</span>';

    ret += '<div class="d-flex justify-content-between align-items-center mb-2">';
    ret += '<h6><a class="badge badge-pill ';

    if (rowEntry.Category == "درس كتاب") ret += "badge-primary";
    else if (rowEntry.Category == "تأمل") ret += "badge-info";
    else if (rowEntry.Category == "موضوع عملي") ret += "badge-warning";
    else if (rowEntry.Category == "كنسيات") ret += "badge-success";
    else if (rowEntry.Category == "عقيدة") ret += "badge-dark";

    ret += '"># ' + rowEntry.Category + '</a></h6>';
    ret += '<h6><a class="badge badge-pill badge-danger fw-normal ms-2"><i class="fas fa-microphone me-2"></i>' + rowEntry.Wa3ez + '</a></h6>';
    ret += '</div>';

    ret += '<h4 class="mb-3">' + rowEntry.Wa3zaTitle + '</h4>';
    ret += '<p class="lead">' + rowEntry.Summary + '</p>';

    ret += getSocialCounters(rowEntry.wa3zaSocial);

    ret += '<a class="btn btn-danger bg-wa3za bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getCartoonCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4">\
            <div class="rounded text-center position-relative">';

    let gifVideoPath = "";
    if (rowEntry.gifVideoURL != "")
        gifVideoPath = "https://assets.madraset-elshamamsa.com/videos/articles/Cartoon/" + rowEntry.gifVideoURL;

    if (gifVideoPath != "") {
        ret += '\
                <video autoplay playsinline muted loop poster="' + rowEntry.posterURL + '" class="img-fluid rounded">\
                    <source src="' + gifVideoPath + '" type="video/mp4">\
                </video>';
    } else {
        ret += '<img src="' + rowEntry.posterURL + '" class="img-fluid rounded" alt="">';
    }
    ret += '\
            </div>\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-cartoon-dark h6 mb-3">#كارتون</span>';

    if (rowEntry.Shahed != "")
        ret += '<span class="badge badge-pill bg-cartoon-dark fw-normal mb-2"># 📖 ' + rowEntry.Shahed + '</span>';

    ret += '<h4 class="mb-3">' + rowEntry.CartoonTitle + '</h4>';
    ret += '<p class="lead">' + rowEntry.CartoonSummary + '</p>';

    ret += getSocialCounters(rowEntry.cartoonSocial);

    ret += '<a class="btn btn-secondary bg-cartoon-light bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getTari5Card(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4 text-center">\
            <img src="' + rowEntry.ImageURL + '" class="img-fluid rounded" alt="">\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-tari5-light h6 mb-3">#تاريخ_كنيسة</span>';

    ret += '<div class="mb-2">';
    ret += '<span class="badge badge-pill bg-tari5-dark fw-normal"># ' + rowEntry.Category + '</span>';
    ret += '</div>';

    ret += '<h4 class="mb-3">' + rowEntry.Title + '</h4>';
    ret += '<p class="lead">' + rowEntry.Summary + '</p>';

    ret += getSocialCounters(rowEntry.SocialCounters || rowEntry.tari5Social);

    ret += '<a class="btn btn-secondary bg-tari5-dark bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getCopticCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4">\
            <div class="rounded text-center">\
                <img src="' + rowEntry.imageURL + '" class="img-fluid" alt="">\
            </div>\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-coptic h6 mb-3">#قبطي</span>';

    ret += '<h4 class="mb-3">' + rowEntry.DarsTitle + '</h4>';
    ret += '<p class="lead">' + rowEntry.DarsHeadline + '</p>';

    ret += getSocialCounters(rowEntry.DarsSocial || rowEntry.copticSocial);

    ret += '<a class="btn btn-secondary bg-coptic-dark bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getTaqsCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4">\
            <div class="rounded text-center">\
                <img src="' + rowEntry.ImageURL + '" class="img-fluid" alt="">\
            </div>\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-taqs-dark h6 mb-3">#طقس</span>';

    ret += '<div class="mb-2">';
    ret += '<h6 class="badge badge-pill ';

    if (rowEntry.Category == "مقال") ret += "badge-primary";
    else if (rowEntry.Category == "معلومة سريعة") ret += "badge-info";
    else if (rowEntry.Category == "طقس القداس") ret += "badge-success";
    else if (rowEntry.Category == "خاص بالشمامسة") ret += "badge-secondary";
    else if (rowEntry.Category == "الأعياد و الأصوام") ret += "badge-dark";
    else if (rowEntry.Category == "أسرار الكنيسة") ret += "badge-danger";
    else ret += "badge-warning";

    ret += '"># ' + rowEntry.Category + '</h6>';
    ret += '</div>';

    ret += '<h4 class="mb-3">' + rowEntry.Title + '</h4>';
    ret += '<p class="lead">' + rowEntry.Summary + '</p>';

    ret += getSocialCounters(rowEntry.SocialCounters || rowEntry.taqsSocial);

    ret += '<a class="btn btn-secondary bg-taqs-dark bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function getTa2amolCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4">\
            <div class="rounded text-center">\
                <img src="' + rowEntry.imageURL + '" class="img-fluid" alt="">\
            </div>\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-al7an h6 mb-3">#تأملات_ألحان</span>';

    ret += '<div class="mb-2">';
    ret += '<h6 class="badge badge-pill ';

    if (rowEntry.Category == "صوم الرسل" || rowEntry.Category == "عيد النيروز") ret += "badge-info";
    else if (rowEntry.Category == "التسبحة" || rowEntry.Category == "كيهك") ret += "badge-success";
    else if (rowEntry.Category == "عيد الميلاد" || rowEntry.Category == "عيد الغطاس" || rowEntry.Category == "الميلاد و الغطاس") ret += "badge-light";
    else if (rowEntry.Category == "الصوم الكبير") ret += "badge-danger";
    else if (rowEntry.Category == "القداس" || rowEntry.Category == "رفع بخور باكر و عشية") ret += "badge-dark";
    else if (rowEntry.Category == "الخمسين المقدسة") ret += "badge-secondary";
    else if (rowEntry.Category == "صوم العدرا" || rowEntry.Category == "المناسبات") ret += "badge-warning";
    else if (rowEntry.Category == "أسبوع الآلام") ret += "badge-primary";

    ret += '"># ' + rowEntry.Category + '</h6>';
    ret += '</div>';

    ret += '<h4 class="mb-3">' + rowEntry.Ta2amolTitle + '</h4>';
    ret += '<p class="lead"><i class="fas fa-lightbulb text-warning me-2"></i>' + rowEntry.Summary + '</p>';

    ret += getSocialCounters(rowEntry.ta2amolSocial);

    ret += '<a class="btn btn-secondary bg-al7an bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

function getSocialCounters(socialData) {
    if (!socialData) return "";
    let social;
    try {
        social = (typeof socialData === 'string') ? JSON.parse(socialData) : socialData;
    } catch (e) {
        return "";
    }

    let ret = '<p class="fw-light text-end small mb-0">';
    if (social.nbLikes > 0) ret += '<span class="text-warning"><i class="fas fa-star me-1 ms-2"></i>' + social.nbLikes + '</span>';
    if (social.nbWhatsapp > 0) ret += '<span class="text-success"><i class="fab fa-whatsapp me-1 ms-2"></i>' + social.nbWhatsapp + '</span>';
    if (social.nbFb > 0) ret += '<span class="text-primary"><i class="fab fa-facebook me-1 ms-2"></i>' + social.nbFb + '</span>';
    if (social.nbTwitter > 0) ret += '<span class="text-dark"><i class="fab fa-x-twitter me-1 ms-2"></i>' + social.nbTwitter + '</span>';
    if (social.nbDownload > 0) ret += '<span class="text-info"><i class="fas fa-download me-1 ms-2"></i>' + social.nbDownload + '</span>';
    ret += '</p>';
    return ret;
}

function getDifficultyBadge(level) {
    let comment = "";
    if (level == 1) comment = 'سهل 😃';
    else if (level == 2) comment = 'متوسط 😉';
    else if (level == 3) comment = 'صعب 💪';
    else if (level == 4) comment = 'صعب جداً 🎓';
    else return "";

    return '<h6 class="badge badge-pill bg-la7n-light fw-normal text-muted ms-2"># ' + comment + '</h6>';
}

export function getLa7nCard(rowEntry, showLibBadge) {
    if (!rowEntry) return "";

    let ret = '';
    ret += '<div class="col-12 py-3">';
    ret += '<div class="row align-items-center">';

    ret += '\
        <div class="col-md-4 mb-4">\
            <div class="rounded text-center">\
                <img src="' + rowEntry.imageURL + '" class="img-fluid" alt="">\
            </div>\
        </div>';

    ret += '<div class="col-md-8">';

    if (showLibBadge === true) ret += '<span class="badge bg-al7an h6 mb-3">#ألحان</span>';

    ret += '<div class="d-flex justify-content-between align-items-center mb-2">';
    ret += '<h6><a class="badge badge-pill ';

    if (rowEntry.Monasba == "صوم الرسل" || rowEntry.Monasba == "عيد النيروز") ret += "badge-info";
    else if (rowEntry.Monasba == "التسبحة" || rowEntry.Monasba == "كيهك") ret += "badge-success";
    else if (rowEntry.Monasba == "عيد الميلاد" || rowEntry.Monasba == "عيد الغطاس" || rowEntry.Monasba == "الميلاد و الغطاس") ret += "badge-light";
    else if (rowEntry.Monasba == "الصوم الكبير") ret += "badge-danger";
    else if (rowEntry.Monasba == "القداس" || rowEntry.Monasba == "رفع بخور باكر و عشية") ret += "badge-dark";
    else if (rowEntry.Monasba == "الخمسين المقدسة") ret += "badge-secondary";
    else if (rowEntry.Monasba == "صوم العدرا" || rowEntry.Monasba == "المناسبات") ret += "badge-warning";
    else if (rowEntry.Monasba == "أسبوع الآلام") ret += "badge-primary";

    ret += '"># ' + rowEntry.Monasba + '</a></h6>';
    ret += getDifficultyBadge(rowEntry.DifficultyLevel);
    ret += '</div>';

    ret += '<h4 class="mb-3">' + rowEntry.La7nTitle + '</h4>';

    const { la7nArabic, la7nCoptic } = JSON.parse(rowEntry.la7nText);
    ret += '<p class="mb-1">' + la7nArabic[0].substring(0, 70) + ' ...  </p>';
    if (la7nCoptic && la7nCoptic[0]) {
        ret += '<p class="coptic-text text-start small text-muted">' + la7nCoptic[0].substring(0, 50) + '  ...  </p>';
    }

    ret += '<div class="d-flex justify-content-between align-items-center mt-3">';
    ret += '<div class="small text-la7n"><i class="fas fa-clock me-1"></i>' + rowEntry.SubCategory + '</div>';
    ret += getSocialCounters(rowEntry.la7nSocial);
    ret += '</div>';

    ret += '<a class="btn btn-secondary bg-al7an bg-gradient btn-rounded btn-lg btn-block lift-landkit mt-3" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>'; // End col-md-8
    ret += '</div>'; // End row
    ret += '</div>'; // End col-12

    return ret;
}

export function get3idCard(rowEntry) {
    if (!rowEntry) return "";
    return '<div class="col-12 py-3">\
        <div class="row align-items-center">\
            <div class="col-md-4 mb-4">\
                <div class="rounded text-center">\
                    <img src="'+ rowEntry.ImageURL + '" class="img-fluid" alt="">\
                </div>\
            </div>\
            <div class="col-md-8">\
                <h6><a class="teal-text fw-bold"><i class="fas fa-tag me-2"></i>' + rowEntry.Category + '</a></h6>\
                <h4 class="mb-4 font-weight-bold">'+ rowEntry.Title + '</h4>\
                <p class="lead fw-normal">'+ rowEntry.Summary + '</p>\
                <a class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit" href="'+ rowEntry.URL + '">التفاصيل</a>\
            </div>\
        </div>\
    </div>';
}

export function getSeneksarCard(rowEntry) {
    if (!rowEntry) return "";

    const qedisinObject = JSON.parse(rowEntry.Qedisin);
    const saintsObject = qedisinObject.Saints;

    let pictureURL = "";
    let saintsHtml = '<ol class="list-unstyled">';

    for (let i = 0; i < saintsObject.length; i++) {
        const saint = saintsObject[i];
        let icon = '<i class="fas fa-user-tag text-success me-2"></i>';
        const type = saint.Category;

        if (type == "عيد") icon = '<i class="fas fa-laugh-beam text-success me-2"></i>';
        else if (type == "رسول") icon = '<i class="fas fa-microphone text-muted me-2"></i>';
        else if (type == "شهيد" || type == "شهداء" || type == "شهيدة" || type == "معترف") icon = '<i class="fas fa-heart text-danger me-2"></i>';
        else if (type == "بطرك" || type == "أسقف") icon = '<i class="fas fa-crown amber-text me-2"></i>';
        else if (type == "نبي") icon = '<i class="fas fa-history text-danger me-2"></i>';
        else if (type == "كنيسة" || type == "تكريس كنيسة") icon = '<i class="fas fa-church brown-text me-2"></i>';
        else if (type == "معجزة") icon = '<i class="fas fa-gift text-success me-2"></i>';
        else if (type == "راهب" || type == "راهبة") icon = '<i class="fas fa-praying-hands amber-text me-2"></i>';
        else if (type == "ملاك") icon = '<i class="fas fa-music text-success me-2"></i>';
        else if (type == "العدرا") icon = '<i class="fas fa-grin-hearts text-danger me-2"></i>';
        else if (type == "مجمع") icon = '<i class="fas fa-users text-success me-2"></i>';

        saintsHtml += '<li class="h5 mb-3">' + icon + saint.Title + '</li>';

        if (pictureURL === "" && saint.PictureURL !== "") {
            pictureURL = saint.PictureURL;
        }
    }
    saintsHtml += '</ol>';

    if (pictureURL === "") pictureURL = "https://assets.madraset-elshamamsa.com/images/articles/Taqs/Magma3.jpg";

    let ret = '<div class="col-12 py-3">';
    ret += '<p><span class="badge bg-primary-soft h6">' + rowEntry.DateEbty + '</span></p>';
    ret += '<div class="row align-items-center">';
    ret += '\
        <div class="col-md-4 mb-4 text-center">\
            <img src="' + pictureURL + '" class="img-fluid rounded" alt="">\
        </div>';
    ret += '<div class="col-md-8">';
    ret += saintsHtml;
    ret += '<a class="btn btn-dark bg-dark-blue btn-rounded btn-lg btn-block lift-landkit" href="' + rowEntry.URL + '">التفاصيل</a>';
    ret += '</div>';
    ret += '</div>';
    ret += '</div>';

    return ret;
}