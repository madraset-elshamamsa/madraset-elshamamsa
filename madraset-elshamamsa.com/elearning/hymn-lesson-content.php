<?php

require_once __DIR__ . '/legacy-coptic-converter.php';

function elearning_hymn_escape(mixed $value): string
{
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function elearning_hymn_escape_lines(string $text): string
{
    return nl2br(elearning_hymn_escape(elearning_normalize_source_breaks($text)), false);
}

function elearning_hymn_text_array(mixed $value): array
{
    if (!is_array($value)) {
        return [];
    }

    return array_map(
        static fn(mixed $item): string => is_scalar($item) ? trim((string) $item) : '',
        array_values($value)
    );
}

function elearning_hymn_safe_library_path(string $path): bool
{
    $decodedPath = rawurldecode($path);
    return str_starts_with($decodedPath, '/al7an/')
        && !str_contains($decodedPath, '\\')
        && !preg_match('#(?:^|/)\.\.(?:/|$)#', $decodedPath)
        && !preg_match('/[\x00-\x1F\x7F]/', $decodedPath);
}

function elearning_hymn_canonical_url(mixed $value): string
{
    $url = is_string($value) ? trim($value) : '';
    $relativeParts = parse_url($url);
    if (str_starts_with($url, '/')
        && !str_starts_with($url, '//')
        && is_array($relativeParts)
        && elearning_hymn_safe_library_path($relativeParts['path'] ?? '')) {
        return 'https://madraset-elshamamsa.com' . $url;
    }

    if (filter_var($url, FILTER_VALIDATE_URL)) {
        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        if (($parts['scheme'] ?? '') === 'https'
            && in_array($host, ['madraset-elshamamsa.com', 'www.madraset-elshamamsa.com'], true)
            && elearning_hymn_safe_library_path($parts['path'] ?? '')) {
            return $url;
        }
    }

    return 'https://madraset-elshamamsa.com/al7an/';
}

function elearning_hymn_text_class(string $text): string
{
    return preg_match('/[\x{2C80}-\x{2CFF}]/u', $text)
        ? 'el-hymn-coptic el-coptic-block'
        : 'el-hymn-coptic el-hymn-coptic-legacy';
}

function elearning_hymn_coptic_display(string $text): array
{
    $sourceText = elearning_normalize_source_breaks($text);
    $converted = elearning_convert_avva_shenouda($sourceText);

    $displayText = $converted ?? $sourceText;

    return [$displayText, elearning_hymn_text_class($displayText)];
}

function elearning_hymn_abbreviation_markup(string $text): string
{
    // In the legacy font, = marks a shortened Coptic word with an overline.
    // Escape every segment; only converted Coptic tokens containing = gain markup.
    $tokens = preg_split('/([\p{L}\p{M}=]+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    if ($tokens === false) {
        return elearning_hymn_escape_lines($text);
    }

    $markup = '';
    foreach ($tokens as $token) {
        if (str_contains($token, '=') && preg_match('/[\x{2C80}-\x{2CFF}]/u', $token)) {
            $letters = str_replace('=', '', $token);
            $markup .= '<span style="text-decoration: overline">' . elearning_hymn_escape($letters) . '</span>';
        } else {
            $markup .= nl2br(elearning_hymn_escape($token), false);
        }
    }
    return $markup;
}

function elearning_hymn_reviewed_coptic_rows(int $hymnId, array $rows): array
{
    // Reader1112 / hymn20: exact source-guarded display transcription reviewed
    // against L4-Primary-5&6_v3.pdf, printed77 / PDF78 (2026-10-15).
    // P(_u displays as Ⲡ⳪; source bars cover ⲥⲗ, ⲉⲑ and ⲅ only.
    // Keep canonical storage and the global legacy converter unchanged.
    if ($hymnId === 20) {
        $source = [
            'Tenoveh `ncwk qen penh3t t3r4 : tenerho5 qatekh3 : ovoh tenkw5 `nca pekho : F5 `mper52ipi nan',
            'Alla ariovi neman : kata tekmet`epik3c : nem kata `p`a2ai `nte peknai : P(_u aribo30in eron',
            'Mare tenprocevx3 penn3b : `i e`p2wi `mpek`m0o : `m`fr35 `nhanslil `nte hanwili : nem hanmaci evkeniwovt',
            '`Mperer`pwb2 `n5dia03k3 : 03etakcemn3tc nem nenio5 : Abraam Icaak Iakwb : Pi=cl pe=e=0v `ntak',
            '`Cmov `ePu nilaoc t3rov : nifvl3 niacpi `nlac : hwc ero4 ma`wov na4 : arihovo sac4 2a nieneh',
            'Twbh `mPu e`hr3i egwn : `w pi=j `nalov `najioc : Cedrak Micak Abdenajw : `nte4xa nennobi nan ebol',
        ];
        if ($rows !== $source) {
            return $rows;
        }

        return [
            'Ⲧⲉⲛⲟⲩⲉϩ ⲛ̀ⲥⲱⲕ ϧⲉⲛ ⲡⲉⲛϩⲏⲧ ⲧⲏⲣϥ : ⲧⲉⲛⲉⲣϩⲟϯ ϧⲁⲧⲉⲕϩⲏ : ⲟⲩⲟϩ ⲧⲉⲛⲕⲱϯ ⲛ̀ⲥⲁ ⲡⲉⲕϩⲟ : Ⲫϯ ⲙ̀ⲡⲉⲣϯϣⲓⲡⲓ ⲛⲁⲛ',
            'Ⲁⲗⲗⲁ ⲁⲣⲓⲟⲩⲓ ⲛⲉⲙⲁⲛ : ⲕⲁⲧⲁ ⲧⲉⲕⲙⲉⲧⲉ̀ⲡⲓⲕⲏⲥ : ⲛⲉⲙ ⲕⲁⲧⲁ ⲡ̀ⲁ̀ϣⲁⲓ ⲛ̀ⲧⲉ ⲡⲉⲕⲛⲁⲓ : Ⲡ⳪ ⲁⲣⲓⲃⲟⲏⲑⲓⲛ ⲉⲣⲟⲛ',
            'Ⲙⲁⲣⲉ ⲧⲉⲛⲡⲣⲟⲥⲉⲩⲭⲏ ⲡⲉⲛⲛⲏⲃ : ⲓ̀ ⲉⲡ̀ϣⲱⲓ ⲙ̀ⲡⲉⲕⲙ̀ⲑⲟ : ⲙ̀ⲫ̀ⲣⲏϯ ⲛ̀ϩⲁⲛϭⲗⲓⲗ ⲛ̀ⲧⲉ ϩⲁⲛⲱⲓⲗⲓ : ⲛⲉⲙ ϩⲁⲛⲙⲁⲥⲓ ⲉⲩⲕⲉⲛⲓⲱⲟⲩⲧ',
            'Ⲙ̀ⲡⲉⲣⲉⲣⲡ̀ⲱⲃϣ ⲛ̀ϯⲇⲓⲁⲑⲏⲕⲏ : ⲑⲏⲉⲧⲁⲕⲥⲉⲙⲛⲏⲧⲥ ⲛⲉⲙ ⲛⲉⲛⲓⲟϯ : Ⲁⲃⲣⲁⲁⲙ Ⲓⲥⲁⲁⲕ Ⲓⲁⲕⲱⲃ : Ⲡⲓⲥ̅ⲗ̅ ⲡⲉⲉ̅ⲑ̅ⲩ ⲛ̀ⲧⲁⲕ',
            'Ⲥ̀ⲙⲟⲩ ⲉ̀Ⲡ⳪ ⲛⲓⲗⲁⲟⲥ ⲧⲏⲣⲟⲩ : ⲛⲓⲫⲩⲗⲏ ⲛⲓⲁⲥⲡⲓ ⲛ̀ⲗⲁⲥ : ϩⲱⲥ ⲉⲣⲟϥ ⲙⲁⲱ̀ⲟⲩ ⲛⲁϥ : ⲁⲣⲓϩⲟⲩⲟ ϭⲁⲥϥ ϣⲁ ⲛⲓⲉⲛⲉϩ',
            'Ⲧⲱⲃϩ ⲙ̀Ⲡ⳪ ⲉϩ̀ⲣⲏⲓ ⲉϫⲱⲛ : ⲱ̀ ⲡⲓⲅ̅ ⲛ̀ⲁⲗⲟⲩ ⲛ̀ⲁⲅⲓⲟⲥ : Ⲥⲉⲇⲣⲁⲕ Ⲙⲓⲥⲁⲕ Ⲁⲃⲇⲉⲛⲁⲅⲱ : ⲛ̀ⲧⲉϥⲭⲁ ⲛⲉⲛⲛⲟⲃⲓ ⲛⲁⲛ ⲉⲃⲟⲗ',
        ];
    }

    // The published morning doxology has one stray trailing > in verse six.
    // Limit the correction to that exact reviewed source row.
    if ($hymnId === 123 && ($rows[5] ?? null) === 'Ete fai pe I3covc : pimici ebolqen `fiwt : avmac4 nan ebol`nq35 : a4er penjenoc `nremhe >') {
        $rows[5] = 'Ete fai pe I3covc : pimici ebolqen `fiwt : avmac4 nan ebol`nq35 : a4er penjenoc `nremhe';
        return $rows;
    }

    if ($hymnId !== 64) {
        return $rows;
    }

    // Match the complete published legacy text before using the Unicode
    // transcription checked against https://tasbeha.org/hymn_library/view/406
    // and the site's Coptic abbreviations lesson.
    $source = [
        'Pa,u I=3c P=xc : f3eta4twn4 `ebol qen n3e0mwovt : qen pi`ehoov `mmah2omt ek`etovnocten qen tekgom',
        'Nixerovbim nem niCerafim niajjeloc nem niarx3ajjeloc : nictrati`a nem nie987ovci`a ni`0ronoc nimetsoic nigom',
        'Evw2 ebol evgw `mmoc ge `xo998vab ovoh `xo998vab : `xo998vab P1u `nni`ewn `xrictoc `anect3 eknekrwn',
    ];
    if ($rows !== $source) {
        return $rows;
    }

    return [
        'Ⲡⲁ⳪ Ⲓ=ⲏⲥ Ⲡ=ⲭⲥ : ⲫⲏⲉ̀ⲧⲁϥⲧⲱⲛϥ ⲉ̀ⲃⲟⲗ ϧⲉⲛ ⲛⲏⲉⲑⲙⲱⲟⲩⲧ : ϧⲉⲛ ⲡⲓⲉ̀ϩⲟⲟⲩ ⲙ̀ⲙⲁϩϣⲟⲙⲧ ⲉⲕⲉ̀ⲧⲟⲩⲛⲟⲥⲧⲉⲛ ϧⲉⲛ ⲧⲉⲕϫⲟⲙ',
        'Ⲛⲓⲭⲉⲣⲟⲩⲃⲓⲙ ⲛⲉⲙ Ⲛⲓⲥⲉⲣⲁⲫⲓⲙ ⲛⲓⲁⲅⲅⲉⲗⲟⲥ ⲛⲉⲙ ⲛⲓⲁⲣⲭⲏⲁⲅⲅⲉⲗⲟⲥ : ⲛⲓⲥ̀ⲧⲣⲁⲧⲓⲁ ⲛⲉⲙ ⲛⲓⲉⲝⲟⲩⲥⲓⲁ ⲛⲓⲑ̀ⲣⲟⲛⲟⲥ ⲛⲓⲙⲉⲧϭⲟⲓⲥ ⲛⲓϫⲟⲙ',
        'Ⲉⲩⲱϣ ⲉ̀ⲃⲟⲗ ⲉⲩϫⲱ ⲙ̀ⲙⲟⲥ ϫⲉ ⲭ̀ⲟⲩⲁⲃ ⲟⲩⲟϩ ⲭ̀ⲟⲩⲁⲃ : ⲭ̀ⲟⲩⲁⲃ Ⲡ̀ϭⲟⲓⲥ ⲛ̀ⲛⲓⲉ̀ⲱⲛ Ⲭ̀ⲣⲓⲥⲧⲟⲥ ⲁ̀ⲛⲉⲥⲧⲏ ⲉⲕ ⲛⲉⲕⲣⲱⲛ',
    ];
}

function elearning_fetch_hymn_lesson(object $database, int $hymnId): ?array
{
    if ($hymnId <= 0) {
        return null;
    }

    $statement = $database->prepare(
        'SELECT La7nID, La7nTitle, la7nText, URL FROM Al7an WHERE La7nID = :id AND toPublish = 1 LIMIT 1'
    );
    $statement->execute([':id' => $hymnId]);
    $hymn = $statement->fetch();

    return is_array($hymn) ? $hymn : null;
}

// Apply the approved Al7an direction to existing CDN fragments at the reader boundary.
// Preserve all teaching, inline marks and table geometry; only Coptic tag dir changes.
function elearning_apply_al7an_coptic_direction(string $html): string
{
    return preg_replace_callback('~<[a-z][a-z0-9]*\b[^>]*>~i', static function (array $tag): string {
        if (!preg_match('~\bclass\s*=\s*(["\'])(.*?)\1~is', $tag[0], $classes)
            || !preg_match('~(?:^|\s)(?:el-coptic(?:-block|-cell)?|el-hymn-coptic(?:-legacy)?)(?:\s|$)~', $classes[2])) {
            return $tag[0];
        }
        if (preg_match('~\sdir\s*=~i', $tag[0])) {
            return preg_replace('~\sdir\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)~i', ' dir="rtl"', $tag[0]);
        }
        return substr($tag[0], 0, -1) . ' dir="rtl">';
    }, $html) ?? $html;
}

function elearning_render_hymn_rows(array $coptic, array $transliteration, array $arabic, bool $renderAbbreviations = false): string
{
    $rowCount = max(count($coptic), count($transliteration), count($arabic));
    $html = '';

    for ($index = 0; $index < $rowCount; $index++) {
        $parts = [];
        $copticText = $coptic[$index] ?? '';
        if ($copticText !== '') {
            [$displayText, $textClass] = elearning_hymn_coptic_display($copticText);
            $parts[] = '<p class="' . $textClass . '" lang="cop" dir="rtl">'
                . ($renderAbbreviations ? elearning_hymn_abbreviation_markup($displayText) : elearning_hymn_escape_lines($displayText)) . '</p>';
        }
        if (($transliteration[$index] ?? '') !== '') {
            $parts[] = '<p class="el-hymn-transliteration">' . elearning_hymn_escape_lines($transliteration[$index]) . '</p>';
        }
        if (($arabic[$index] ?? '') !== '') {
            $parts[] = '<p class="el-hymn-arabic">' . elearning_hymn_escape_lines($arabic[$index]) . '</p>';
        }
        if ($parts) {
            $html .= '<section class="el-hymn-verse">' . implode('', $parts) . '</section>';
        }
    }

    return $html;
}

function elearning_render_hymn_lesson(array $hymn): string
{
    $canonicalUrl = elearning_hymn_canonical_url($hymn['URL'] ?? '');
    $decoded = json_decode((string) ($hymn['la7nText'] ?? ''), true);
    $body = '';
    $hymnId = (int) ($hymn['La7nID'] ?? 0);
    $renderAbbreviations = in_array($hymnId, [34, 138, 8, 64, 78, 27, 49, 20, 30], true);

    if (is_array($decoded)) {
        $copticRows = elearning_hymn_reviewed_coptic_rows($hymnId, elearning_hymn_text_array($decoded['la7nCoptic'] ?? []));
        $body .= elearning_render_hymn_rows(
            $copticRows,
            elearning_hymn_text_array($decoded['la7nMo3arrab'] ?? []),
            elearning_hymn_text_array($decoded['la7nArabic'] ?? []),
            $renderAbbreviations
        );

        $other = $decoded['OtherLanguage'] ?? null;
        if (is_array($other)) {
            $language = trim((string) ($other['Language'] ?? 'لغة أخرى'));
            $otherRows = elearning_render_hymn_rows(
                elearning_hymn_text_array($other['OtherLanguageText'] ?? []),
                elearning_hymn_text_array($other['OtherLanguageMo3arrabText'] ?? []),
                elearning_hymn_text_array($other['OtherLanguageArabicText'] ?? ($decoded['la7nArabic'] ?? [])),
                $renderAbbreviations
            );
            if ($otherRows !== '') {
                $body .= '<h2 class="h5 el-hymn-language-title">' . elearning_hymn_escape($language) . '</h2>' . $otherRows;
            }
        }
    }

    if ($body === '') {
        $body = '<p class="alert alert-light border">تعذر تحميل نص اللحن هنا. يمكنك فتح صفحة اللحن الكاملة للاستماع والمتابعة.</p>';
    }

    return '<div class="el-hymn-lesson">'
        . '<h2 class="h5 mb-3">نص اللحن</h2>'
        . $body
        . '<div class="el-hymn-listen-cta">'
        . '<a class="btn btn-al7an btn-lg" href="' . elearning_hymn_escape($canonicalUrl) . '" target="_blank" rel="noopener">'
        . '<i class="fas fa-headphones mx-2" aria-hidden="true"></i>اسمع اللحن وتابع الحفظ'
        . '</a><p class="small text-muted mb-0 mt-2">يفتح مكتبة الألحان في نافذة جديدة، ويخلي الصفحة دي مفتوحة عشان تسجّل إنهاء الدرس.</p>'
        . '</div></div>';
}
