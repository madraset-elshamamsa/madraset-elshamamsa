function normalizeString(str) {
    if (!str) return str;

    // Make "ال" indifferent
    str = str.trim();
    if (str.startsWith('ال')) {
        str = str.substring(2);
    }
    str = str.replaceAll(' ال', ' ');

    /* https://www.asalhi.info/paper10.pdf Table III */

    // Group 1
    str = str.replaceAll('ص', 'س');
    str = str.replaceAll('ش', 'س');
    str = str.replaceAll('ض', 'د');

    // Group 2
    str = str.replaceAll('ظ', 'ط');

    // Group 3
    str = str.replaceAll('غ', 'ع');

    // Group 4
    str = str.replaceAll('ق', 'ك');

    // Group 5
    str = str.replaceAll('ذ', 'د');
    str = str.replaceAll('ز', 'د');

    // Group 6
    str = str.replaceAll('أ', 'ا');
    str = str.replaceAll('آ', 'ا');
    str = str.replaceAll('إ', 'ا');

    // Group 7
    str = str.replaceAll('ئ', 'ء');

    // Group 8
    str = str.replaceAll('ة', 'ه');

    // Group 9
    str = str.replaceAll('ث', 'ت');
    str = str.replaceAll('ط', 'ت');

    // Group 11
    str = str.replaceAll('ح', 'ج');
    str = str.replaceAll('خ', 'ج');

    // Group 13
    str = str.replaceAll('ؤ', 'و');

    // Group 15
    str = str.replaceAll('ى', 'ي');

    /* Remove common words */
    str = str.replaceAll(' عن ', '');
    str = str.replaceAll(' في ', '');
    str = str.replaceAll(' من ', '');

    /* Remove library words */
    str = str.replaceAll('لجن', '');
    str = str.replaceAll('الجان', '');
    str = str.replaceAll('تامل', '');
    str = str.replaceAll('طقس', '');
    str = str.replaceAll('تقس', '');
    str = str.replaceAll('معلومه', '');
    str = str.replaceAll('مقال', '');
    str = str.replaceAll('قبتي', '');
    str = str.replaceAll('تاريج', '');
    str = str.replaceAll('ملجس', '');
    str = str.replaceAll('كارتون', '');
    str = str.replaceAll('كرتون', '');
    str = str.replaceAll('وعطه', '');
    str = str.replaceAll('كتاب', '');
    str = str.replaceAll('كتب', '');
    str = str.replaceAll('سفر', '');

    return str;
}

function prepareSearchString(str) {
    strProcessed = normalizeString(str);
    return strProcessed;
}