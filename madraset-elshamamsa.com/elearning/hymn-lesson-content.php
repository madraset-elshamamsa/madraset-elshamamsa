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

// Complete rows reviewed against the 2026-2027 books (2026-12-24). In the book font
// '=' bars the next letter, '~' puts a dot over it, and _119 / 9(((({{ / 98 have no
// visible glyph. Keyed by hymn, then row index: [stored row, display row]. A row that
// no longer matches its stored text is left to the converter.
const ELEARNING_HYMN_REVIEWED_ROWS = [
    112 => [ // L2-Primary-1&2_v5 PDF58
        2 => [
            '#panoc ictin : o pat3r 0vcavrin 0epen0ebic : I=3=c `nepovranion : tov Pnevma tov ajio',
            'Ⲏⲡⲁⲛⲟⲥ ⲓⲥⲧⲓⲛ : ⲟ ⲡⲁⲧⲏⲣ ⲑⲩⲥⲁⲩⲣⲓⲛ ⲑⲉⲡⲉⲛⲑⲉⲃⲓⲥ : Ⲓⲏ̅ⲥ̅ ⲛ̀ⲉⲡⲟⲩⲣⲁⲛⲓⲟⲛ : ⲧⲟⲩ Ⲡⲛⲉⲩⲙⲁ ⲧⲟⲩ ⲁⲅⲓⲟ',
        ],
    ],
    151 => [ // L2-Primary-1&2_v5 PDF61
        1 => [
            '`Kacmarwovt al30wc nem Pekiwt `n`aja0oc nem Pi`pnevma =e=0=v ge ak`i akcw5 `mmon nai nan',
            'Ⲕ̀ⲁⲥⲙⲁⲣⲱⲟⲩⲧ ⲁⲗⲏⲑⲱⲥ ⲛⲉⲙ Ⲡⲉⲕⲓⲱⲧ ⲛ̀ⲁ̀ⲅⲁⲑⲟⲥ ⲛⲉⲙ Ⲡⲓⲡ̀ⲛⲉⲩⲙⲁ ⲉ̅ⲑ̅ⲩ̅ ϫⲉ ⲁⲕⲓ̀ ⲁⲕⲥⲱϯ ⲙ̀ⲙⲟⲛ ⲛⲁⲓ ⲛⲁⲛ',
        ],
    ],
    111 => [ // L2-Primary-1&2_v5 PDF66
        4 => [
            '`$na0el3l `nge Iakwb : `4naovno4 `nge piI=c=l',
            'Ϥ̀ⲛⲁⲑⲉⲗⲏⲗ ⲛ̀ϫⲉ Ⲓⲁⲕⲱⲃ : ϥ̀ⲛⲁⲟⲩⲛⲟϥ ⲛ̀ϫⲉ ⲡⲓⲒⲥ̅ⲗ̅',
        ],
    ],
    28 => [ // L3-Primary-3&4_v4 PDF74
        1 => [
            '= A=l A=l A=l A=l : I_119=3c P=xc `P23ri `mf5 : `f3etavmac4 : qen B30leem',
            'Ⲁⲗ̅ Ⲁⲗ̅ Ⲁⲗ̅ Ⲁⲗ̅ : Ⲓⲏ̅ⲥ Ⲡⲭ̅ⲥ Ⲡ̀ϣⲏⲣⲓ ⲙ̀ⲫϯ : ⲫ̀ⲏⲉⲧⲁⲩⲙⲁⲥϥ : ϧⲉⲛ Ⲃⲏⲑⲗⲉⲉⲙ',
        ],
    ],
    79 => [ // L3-Primary-3&4_v4 PDF81
        0 => [
            'Apensoic I_119=3c P=xc f3`etac mac4 `nge 5par0enoc : qen B30leem `nte 5Iovde`a kata ni`cm3 `m`prof3tikon',
            'Ⲁⲡⲉⲛϭⲟⲓⲥ Ⲓⲏ̅ⲥ Ⲡⲭ̅ⲥ ⲫⲏⲉ̀ⲧⲁⲥ ⲙⲁⲥϥ ⲛ̀ϫⲉ ϯⲡⲁⲣⲑⲉⲛⲟⲥ : ϧⲉⲛ Ⲃⲏⲑⲗⲉⲉⲙ ⲛ̀ⲧⲉ ϯⲒⲟⲩⲇⲉⲁ̀ ⲕⲁⲧⲁ ⲛⲓⲥ̀ⲙⲏ ⲙ̀ⲡ̀ⲣⲟⲫⲏⲧⲓⲕⲟⲛ',
        ],
        1 => [
            'Nixerovbim nem niCerafim ni`ajjeloc nem ni`arx3`ajjeloc ni`ctratia nem ni`e987ovci`a ni`0ronoc nimetsoic nigom',
            'Ⲛⲓⲭⲉⲣⲟⲩⲃⲓⲙ ⲛⲉⲙ ⲛⲓⲤⲉⲣⲁⲫⲓⲙ ⲛⲓⲁ̀ⲅⲅⲉⲗⲟⲥ ⲛⲉⲙ ⲛⲓⲁ̀ⲣⲭⲏⲁ̀ⲅⲅⲉⲗⲟⲥ ⲛⲓⲥ̀ⲧⲣⲁⲧⲓⲁ ⲛⲉⲙ ⲛⲓⲉ̀ⲝⲟⲩⲥⲓⲁ̀ ⲛⲓⲑ̀ⲣⲟⲛⲟⲥ ⲛⲓⲙⲉⲧϭⲟⲓⲥ ⲛⲓϫⲟⲙ',
        ],
    ],
    130 => [ // L3-Primary-3&4_v4 PDF92
        1 => [
            'A=l =a=l =a=l 9(((({{ `cmov `enicit nem nicim',
            'Ⲁⲗ̅ ⲁ̅ⲗ̅ ⲁ̅ⲗ̅ ⲥ̀ⲙⲟⲩ ⲉ̀ⲛⲓⲥⲓⲧ ⲛⲉⲙ ⲛⲓⲥⲓⲙ',
        ],
    ],
    179 => [ // L4-Primary-5&6_v5 PDF80-81
        3 => [
            'Fara`w nem ne4harma:' . "\n" . 'avwmc `epec3t:' . "\n" . 'nen23ri `mP=c=l:' . "\n" . 'averginior `m`fiom',
            'Ⲫⲁⲣⲁⲱ̀ ⲛⲉⲙ ⲛⲉϥϩⲁⲣⲙⲁ:' . "\n" . 'ⲁⲩⲱⲙⲥ ⲉ̀ⲡⲉⲥⲏⲧ:' . "\n" . 'ⲛⲉⲛϣⲏⲣⲓ ⲙ̀Ⲡⲥ̅ⲗ̅:' . "\n" . 'ⲁⲩⲉⲣϫⲓⲛⲓⲟⲣ ⲙ̀ⲫ̀ⲓⲟⲙ',
        ],
        7 => [
            'Hiten niprecbia:' . "\n" . '`nte 50e`otokoc =e=0=v Maria:' . "\n" . 'Pu ari`hmot nan:' . "\n" . '`mpixw `ebol `nte nennobi',
            'Ϩⲓⲧⲉⲛ ⲛⲓⲡⲣⲉⲥⲃⲓⲁ:' . "\n" . 'ⲛ̀ⲧⲉ ϯⲑⲉⲟ̀ⲧⲟⲕⲟⲥ ⲉ̅ⲑ̅ⲩ̅ Ⲙⲁⲣⲓⲁ:' . "\n" . 'Ⲡ⳪ ⲁⲣⲓϩ̀ⲙⲟⲧ ⲛⲁⲛ:' . "\n" . 'ⲙ̀ⲡⲓⲭⲱ ⲉ̀ⲃⲟⲗ ⲛ̀ⲧⲉ ⲛⲉⲛⲛⲟⲃⲓ',
        ],
        8 => [
            'Tenovw2t `mmok `w P=x=c:' . "\n" . 'nem Pekiwt `n`aja0oc:' . "\n" . 'nem P=p=n=a =e=0=v:' . "\n" . 'ge ak`i akcw5 `mmon',
            'Ⲧⲉⲛⲟⲩⲱϣⲧ ⲙ̀ⲙⲟⲕ ⲱ̀ Ⲡⲭ̅ⲥ̅:' . "\n" . 'ⲛⲉⲙ Ⲡⲉⲕⲓⲱⲧ ⲛ̀ⲁ̀ⲅⲁⲑⲟⲥ:' . "\n" . 'ⲛⲉⲙ Ⲡⲡ̅ⲛ̅ⲁ̅ ⲉ̅ⲑ̅ⲩ̅:' . "\n" . 'ϫⲉ ⲁⲕⲓ̀ ⲁⲕⲥⲱϯ ⲙ̀ⲙⲟⲛ',
        ],
    ],
    90 => [ // L4-Primary-5&6_v5 PDF89-90
        1 => [
            'P23ri `mF5 qen ovme0mi : a4sicar7 qen 5par0enoc : acmici `mmo4 a4cw5 `mmon a4xa nenn~obi nan `ebol',
            'Ⲡϣⲏⲣⲓ ⲙ̀Ⲫϯ ϧⲉⲛ ⲟⲩⲙⲉⲑⲙⲓ : ⲁϥϭⲓⲥⲁⲣⲝ ϧⲉⲛ ϯⲡⲁⲣⲑⲉⲛⲟⲥ : ⲁⲥⲙⲓⲥⲓ ⲙ̀ⲙⲟϥ ⲁϥⲥⲱϯ ⲙ̀ⲙⲟⲛ ⲁϥⲭⲁ ⲛⲉⲛⲛⲟ̇ⲃⲓ ⲛⲁⲛ ⲉ̀ⲃⲟⲗ',
        ],
        2 => [
            '`Aregem ov`hmot ~w tai2elet :hanm32 avcagi `epetai`o ge apiloj~oc `nte `fiwt:` i a4sicar7 `ebol `nq35',
            'Ⲁ̀ⲣⲉϫⲉⲙ ⲟⲩϩ̀ⲙⲟⲧ ⲱ̇ ⲧⲁⲓϣⲉⲗⲉⲧ :ϩⲁⲛⲙⲏϣ ⲁⲩⲥⲁϫⲓ ⲉ̀ⲡⲉⲧⲁⲓⲟ̀ ϫⲉ ⲁⲡⲓⲗⲟⲅⲟ̇ⲥ ⲛ̀ⲧⲉ ⲫ̀ⲓⲱⲧ: ⲓ̀ ⲁϥϭⲓⲥⲁⲣⲝ ⲉ̀ⲃⲟⲗ ⲛ̀ϧⲏϯ',
        ],
        7 => [
            'Aresici `ehote `tfe tetai3ovt `ehote `pkahi nem c~wnt niben `ete `nq3t4 ge areermav `mpire4cwnt',
            'Ⲁⲣⲉϭⲓⲥⲓ ⲉ̀ϩⲟⲧⲉ ⲧ̀ⲫⲉ ⲧⲉⲧⲁⲓⲏⲟⲩⲧ ⲉ̀ϩⲟⲧⲉ ⲡ̀ⲕⲁϩⲓ ⲛⲉⲙ ⲥⲱ̇ⲛⲧ ⲛⲓⲃⲉⲛ ⲉ̀ⲧⲉ ⲛ̀ϧⲏⲧϥ ϫⲉ ⲁⲣⲉⲉⲣⲙⲁⲩ ⲙ̀ⲡⲓⲣⲉϥⲥⲱⲛⲧ',
        ],
        8 => [
            '`N0o jar `al30wc pima `n2elet `nka0aroc `nte P=x=c pinvmfiockata ni`cm3 `m`prof3tikon',
            'Ⲛ̀ⲑⲟ ⲅⲁⲣ ⲁ̀ⲗⲏⲑⲱⲥ ⲡⲓⲙⲁ ⲛ̀ϣⲉⲗⲉⲧ ⲛ̀ⲕⲁⲑⲁⲣⲟⲥ ⲛ̀ⲧⲉ Ⲡⲭ̅ⲥ̅ ⲡⲓⲛⲩⲙⲫⲓⲟⲥⲕⲁⲧⲁ ⲛⲓⲥ̀ⲙⲏ ⲙ̀ⲡ̀ⲣⲟⲫⲏⲧⲓⲕⲟⲛ',
        ],
        9 => [
            'Ari `precbevin `e`hr3i `egwn ~w tenu `nn3b t3ren 50e`otokoc Mari`a `0mav `nI=3=c P=x=c `nte4xa nenn~obi nan `ebol',
            'Ⲁⲣⲓ ⲡ̀ⲣⲉⲥⲃⲉⲩⲓⲛ ⲉ̀ϩ̀ⲣⲏⲓ ⲉ̀ϫⲱⲛ ⲱ̇ ⲧⲉⲛ⳪ ⲛ̀ⲛⲏⲃ ⲧⲏⲣⲉⲛ ϯⲑⲉⲟ̀ⲧⲟⲕⲟⲥ Ⲙⲁⲣⲓⲁ̀ ⲑ̀ⲙⲁⲩ ⲛ̀Ⲓⲏ̅ⲥ̅ Ⲡⲭ̅ⲥ̅ ⲛ̀ⲧⲉϥⲭⲁ ⲛⲉⲛⲛⲟ̇ⲃⲓ ⲛⲁⲛ ⲉ̀ⲃⲟⲗ',
        ],
    ],
    65 => [ // L4-Primary-5&6_v5 PDF106-108
        0 => [
            'A P=xc pennov5 : twn4 `ebol qen n3e0mwovt : `n0o4 pe `t`aparx3 : `nte n3`etavenkot',
            'Ⲁ Ⲡⲭ̅ⲥ ⲡⲉⲛⲛⲟⲩϯ : ⲧⲱⲛϥ ⲉ̀ⲃⲟⲗ ϧⲉⲛ ⲛⲏⲉⲑⲙⲱⲟⲩⲧ : ⲛ̀ⲑⲟϥ ⲡⲉ ⲧ̀ⲁ̀ⲡⲁⲣⲭⲏ : ⲛ̀ⲧⲉ ⲛⲏⲉ̀ⲧⲁⲩⲉⲛⲕⲟⲧ',
        ],
        2 => [
            'Loipon avxa4 qen pi`mhav : kata ni`cm3i `m`prof3tikon : qen pimah =j `n`ehoov : P=x=c anect3 eknekrwn',
            'Ⲗⲟⲓⲡⲟⲛ ⲁⲩⲭⲁϥ ϧⲉⲛ ⲡⲓⲙ̀ϩⲁⲩ : ⲕⲁⲧⲁ ⲛⲓⲥ̀ⲙⲏⲓ ⲙ̀ⲡ̀ⲣⲟⲫⲏⲧⲓⲕⲟⲛ : ϧⲉⲛ ⲡⲓⲙⲁϩ ⲅ̅ ⲛ̀ⲉ̀ϩⲟⲟⲩ : Ⲡⲭ̅ⲥ̅ ⲁⲛⲉⲥⲧⲏ ⲉⲕⲛⲉⲕⲣⲱⲛ',
        ],
        4 => [
            'Xere ne maria qen ov xere e4ovab : xere ne Maria : `0mav `mf3 =e=0=v',
            'Ⲭⲉⲣⲉ ⲛⲉ ⲙⲁⲣⲓⲁ ϧⲉⲛ ⲟⲩ ⲭⲉⲣⲉ ⲉϥⲟⲩⲁⲃ : ⲭⲉⲣⲉ ⲛⲉ Ⲙⲁⲣⲓⲁ : ⲑ̀ⲙⲁⲩ ⲙ̀ⲫⲏ ⲉ̅ⲑ̅ⲩ̅',
        ],
        7 => [
            'I=3=c P=x=c `nca4 nem foov : `n0o4 `n0o4 pe nem 2a `eneh : qen ovhvpoctacic `novwt : tenovw2t ``mmo4 ten5wovna4',
            'Ⲓⲏ̅ⲥ̅ Ⲡⲭ̅ⲥ̅ ⲛ̀ⲥⲁϥ ⲛⲉⲙ ⲫⲟⲟⲩ : ⲛ̀ⲑⲟϥ ⲛ̀ⲑⲟϥ ⲡⲉ ⲛⲉⲙ ϣⲁ ⲉ̀ⲛⲉϩ : ϧⲉⲛ ⲟⲩϩⲩⲡⲟⲥⲧⲁⲥⲓⲥ ⲛ̀ⲟⲩⲱⲧ : ⲧⲉⲛⲟⲩⲱϣⲧ ⲙ̀ⲙⲟϥ ⲧⲉⲛϯⲱⲟⲩⲛⲁϥ',
        ],
        12 => [
            'Tenovw2t `mmok w P=xc nem pekiwt `naja0oc : nem pipnevma e0ovab : ge ak tonk akcw5 `mmon',
            'Ⲧⲉⲛⲟⲩⲱϣⲧ ⲙ̀ⲙⲟⲕ ⲱ Ⲡⲭ̅ⲥ ⲛⲉⲙ ⲡⲉⲕⲓⲱⲧ ⲛ̀ⲁⲅⲁⲑⲟⲥ : ⲛⲉⲙ ⲡⲓⲡⲛⲉⲩⲙⲁ ⲉⲑⲟⲩⲁⲃ : ϫⲉ ⲁⲕ ⲧⲟⲛⲕ ⲁⲕⲥⲱϯ ⲙ̀ⲙⲟⲛ',
        ],
    ],
];

function elearning_hymn_reviewed_coptic_rows(int $hymnId, array $rows): array
{
    if (isset(ELEARNING_HYMN_REVIEWED_ROWS[$hymnId])) {
        foreach (ELEARNING_HYMN_REVIEWED_ROWS[$hymnId] as $index => [$stored, $display]) {
            if (isset($rows[$index]) && elearning_normalize_source_breaks($rows[$index]) === $stored) {
                $rows[$index] = $display;
            }
        }
        return $rows;
    }

    // Reader1147 / hymn5: L1-KG_v2.pdf / PDF49 / printed48, reviewed2026-10-22.
    // Compare the complete converted passage captured from the actual reader before
    // transcribing only the PDF-marked bases. Preserve stored text and all other rows.
    // Any wording, break, or converter drift returns the original rows unchanged.
    if ($hymnId === 5) {
        $source = [
            'Ϩⲓⲧⲉⲛ ⲛⲓⲡ̀ⲣⲉⲥⲃⲓⲁ ⲛ̀ⲧⲉ ϯⲑⲉⲟ̀ⲧⲟⲕⲟⲥ =ⲉ=ⲑ=ⲩ ⲙⲁⲣⲓⲁ : Ⲡ⳪ ⲁ̀ⲣⲓϩ̀ⲙⲟⲧ ⲛⲁⲛ : ⲙ̀ⲡⲓⲭⲱ ⲉ̀ⲃⲟⲗ ⲛ̀ⲧⲉ ⲛⲉⲛⲛⲟⲃⲓ',
            'Ⲧⲉⲛⲟⲩⲱϣⲧ ⲙ̀ⲙⲟⲕ ⲱ̀ Ⲡⲭⲥ ⲛⲉⲙ Ⲡⲉⲕⲓⲱⲧ ⲛ̀ⲁ̀ⲅⲁⲑⲟⲥ : ⲛⲉⲙ Ⲡⲓⲡⲛⲉⲩⲙⲁ ⲉⲑⲟⲩⲁⲃ ϫⲉ ⲁⲕⲓ ⲁⲕⲥⲱϯ ⲙ̀ⲙⲟⲛ . Ⲉⲗⲉⲟⲥ ⲓ̀ⲣⲏⲛⲏⲥ ⲑⲩⲥⲓⲁ ⲉ̀ⲛⲉⲥⲉⲱⲥ',
        ];
        $displayRows = array_map(static fn(string $row): string => elearning_hymn_coptic_display($row)[0], $rows);
        if ($displayRows !== $source) {
            return $rows;
        }
        $displayRows[0] = str_replace('=ⲉ=ⲑ=ⲩ', 'ⲉ̅ⲑ̅ⲩ̅', $displayRows[0]);
        return $displayRows;
    }

    // Reader1154 / hymn100: L4-Primary-5&6_v3.pdf / PDF88 / printed87, reviewed2026-10-22.
    // Compare the complete converted passage captured from the actual reader before
    // transcribing only the PDF-marked bases. Preserve stored text and all other rows.
    // Any wording, break, or converter drift returns the original rows unchanged.
    if ($hymnId === 100) {
        $source = [
            'Ⲉ̀ⲩⲗⲟⲅⲏⲙⲉⲛⲟⲥ : ⲟ̀ ⲉⲣⲭⲟⲙⲉⲛⲟⲥ : ⲉⲛ ⲟ̀ ⲛⲟⲙⲁⲧⲓ ⲕⲩⲣⲓⲟⲩ : ⲡⲁⲗⲓⲛ ⲉⲛ ⲟ̀ ⲛⲟⲙⲁⲧⲓ ⲕⲩⲣⲓⲟⲩ',
            'Ⲱ̀ⲥⲁⲛⲛⲁ ⲧⲱ ⲩ̀ⲓⲱ Ⲇⲁⲩⲓⲇ : ⲡⲁⲗⲓⲛ ⲧⲱ ⲩ̀ⲓⲱ Ⲇⲁⲩⲓⲇ',
            'Ⲱ̀ⲥⲁⲛⲛⲁ ⲉⲛ ⲧⲓⲥ ⲩ̀ⲯⲓⲥⲧⲓⲥ : ⲡⲁⲗⲓⲛ ⲉⲛ ⲧⲓⲥ ⲩ̀ⲯⲓⲥⲧⲓⲥ',
            'Ⲱ̀ⲥⲁⲛⲛⲁ ⲃⲁⲥⲓⲗⲓ ⲧⲟⲩ Ⲓⲥⲣⲁⲏⲗ : ⲡⲁⲗⲓⲛ ⲃⲁⲥⲓⲗⲓ ⲧⲟⲩ Ⲓⲥⲣⲁⲏⲗ',
            'Ⲧⲉⲛ ⲉⲣⲯⲁⲗⲓⲛ ⲉⲛϫⲱ ⲙ̀ⲙⲟⲥ : Ⲁ=ⲗ Ⲁ=ⲗ Ⲁ=ⲗ : Ⲡⲓⲱⲟⲩ ⲫⲁ ⲡⲉⲛⲛⲟⲩϯ ⲡⲉ : ⲡⲁⲗⲓⲛ ⲡⲓⲱⲟⲩ ⲫⲁ ⲡⲉⲛⲛⲟⲩϯ ⲡⲉ',
        ];
        $displayRows = array_map(static fn(string $row): string => elearning_hymn_coptic_display($row)[0], $rows);
        if ($displayRows !== $source) {
            return $rows;
        }
        $displayRows[4] = str_replace('Ⲁ=ⲗ', 'Ⲁⲗ̅', $displayRows[4]);
        return $displayRows;
    }

    // Reader1137 / hymn6: L1-KG printed56 / PDF57, reviewed 2026-10-19.
    // The 1 in ceovw12t is an empty, zero-advance source-font glyph.
    // Omit it only in this complete canonical row; preserve stored text and breaks.
    // Source drift falls back unchanged; do not broaden the global converter.
    if ($hymnId === 6) {
        $source = [
            'Nixerovbim ceovw12t `mmok : nem nicerafim ce5`wov nak : evw2 `ebol evgw `mmoc : ge `ajioc `ajioc `ajioc Kvrioc cabaw0 : `pl3r3c `o ovranoc ke 3 j3 : t3c ajiac cov do73c',
        ];
        if (array_map('elearning_normalize_source_breaks', $rows) !== $source) {
            return $rows;
        }
        return [
            'Ⲛⲓⲭⲉⲣⲟⲩⲃⲓⲙ ⲥⲉⲟⲩⲱϣⲧ ⲙ̀ⲙⲟⲕ : ⲛⲉⲙ ⲛⲓⲥⲉⲣⲁⲫⲓⲙ ⲥⲉϯⲱ̀ⲟⲩ ⲛⲁⲕ : ⲉⲩⲱϣ ⲉ̀ⲃⲟⲗ ⲉⲩϫⲱ ⲙ̀ⲙⲟⲥ : ϫⲉ ⲁ̀ⲅⲓⲟⲥ ⲁ̀ⲅⲓⲟⲥ ⲁ̀ⲅⲓⲟⲥ Ⲕⲩⲣⲓⲟⲥ ⲥⲁⲃⲁⲱⲑ : ⲡ̀ⲗⲏⲣⲏⲥ ⲟ̀ ⲟⲩⲣⲁⲛⲟⲥ ⲕⲉ ⲏ ⲅⲏ : ⲧⲏⲥ ⲁⲅⲓⲁⲥ ⲥⲟⲩ ⲇⲟⲝⲏⲥ',
        ];
    }

    // Source-reviewed abbreviation procedure (2026-10-17, readers1124/1125):
    // Inspect the original PDF/font, then transcribe only the marked bases.
    // I=3=c => Ⲓⲏ̅ⲥ̅; P=x=c => Ⲡⲭ̅ⲥ̅; A=l => Ⲁⲗ̅ (initial letters unbarred).
    // Pen=c=w=r => Ⲡⲉⲛⲥ̅ⲱ̅ⲣ̅, but Pen=c=wr => Ⲡⲉⲛⲥ̅ⲱ̅ⲣ.
    // Final I_119=3c => Ⲓⲏ̅ⲥ; P=xc => Ⲡⲭ̅ⲥ. Do not expand abbreviations.
    // Only these reviewed (9 / _119 sequences have empty source-font glyphs.
    // Never strip punctuation or overline whole tokens in the global converter.
    // Match all canonical rows before substituting; drift returns original rows.
    // Preserve canonical storage, genkem, line breaks and Unicode order.
    // Verify with scripts/verify-elearning-hymn-display.php --require-reviewed;
    // repeat against captured actual reader HTML after deployment.
    // Sources: L4 PDF91–92 (hymn29), PDF95–97 (hymn168); printed pages are one less.
    // Batch 17 / hymn149: L4 printed92 / PDF93 and embedded Avva font.
    // Pi=p=n=a has zero-advance equals marks over p/n/a only; Pi is unmarked.
    // Full canonical wording (three quarters) approved separately from the one-quarter curriculum.
    // Keep canonical storage, genkem and line breaks; fall back on any source drift.
    if ($hymnId === 149) {
        $source = [
            'Pi=p=n=a `mparakl3ton: f3eta4`i egen niapctoloc: qen `p2ai `n5pent3koct3: avcagi qen hanm32 `nlac',
            'Ac2wpi etavgwk ebol: `nge niehoov `nte 5pent3koct3: nav0ov3t t3rov hiovma: `nge pimet`cnav `napoctoloc',
            'Pi=p=n=a `mparakl3ton: eta4`I epec3t ebolqen `tfe: a4fwr2 egen `fovai `fovai: avcagi qen hanm32 `nlac',
        ];
        if (array_map('elearning_normalize_source_breaks', $rows) !== $source) {
            return $rows;
        }
        return [
            'Ⲡⲓⲡ̅ⲛ̅ⲁ̅ ⲙ̀ⲡⲁⲣⲁⲕⲗⲏⲧⲟⲛ: ⲫⲏⲉⲧⲁϥⲓ̀ ⲉϫⲉⲛ ⲛⲓⲁⲡⲥⲧⲟⲗⲟⲥ: ϧⲉⲛ ⲡ̀ϣⲁⲓ ⲛ̀ϯⲡⲉⲛⲧⲏⲕⲟⲥⲧⲏ: ⲁⲩⲥⲁϫⲓ ϧⲉⲛ ϩⲁⲛⲙⲏϣ ⲛ̀ⲗⲁⲥ',
            'Ⲁⲥϣⲱⲡⲓ ⲉⲧⲁⲩϫⲱⲕ ⲉⲃⲟⲗ: ⲛ̀ϫⲉ ⲛⲓⲉϩⲟⲟⲩ ⲛ̀ⲧⲉ ϯⲡⲉⲛⲧⲏⲕⲟⲥⲧⲏ: ⲛⲁⲩⲑⲟⲩⲏⲧ ⲧⲏⲣⲟⲩ ϩⲓⲟⲩⲙⲁ: ⲛ̀ϫⲉ ⲡⲓⲙⲉⲧⲥ̀ⲛⲁⲩ ⲛ̀ⲁⲡⲟⲥⲧⲟⲗⲟⲥ',
            'Ⲡⲓⲡ̅ⲛ̅ⲁ̅ ⲙ̀ⲡⲁⲣⲁⲕⲗⲏⲧⲟⲛ: ⲉⲧⲁϥⲒ̀ ⲉⲡⲉⲥⲏⲧ ⲉⲃⲟⲗϧⲉⲛ ⲧ̀ⲫⲉ: ⲁϥⲫⲱⲣϣ ⲉϫⲉⲛ ⲫ̀ⲟⲩⲁⲓ ⲫ̀ⲟⲩⲁⲓ: ⲁⲩⲥⲁϫⲓ ϧⲉⲛ ϩⲁⲛⲙⲏϣ ⲛ̀ⲗⲁⲥ',
        ];
    }

    // Batch 17 / hymn147: human screenshot and repetition clarification,2026-10-18.
    // The exact ]phrase] B sequences mean repeat the bracketed phrase twice.
    // Parentheses and ×2 are literal display notation, never legacy-font input.
    // Preserve phrases, source line breaks and the reviewed P=x=c chi/sigma bars.
    // Match all three canonical rows; any drift returns original rows unchanged.
    if ($hymnId === 147) {
        $source = [
            'A4rek `tfe a4`I epec3t: ' . "\n" . ' ovoh owjnofoc a42opi qa ne4salavg: ' . "\n" . ' a4ol4 `egen nixerovbim a4halai: ' . "\n" . ' a4halai `egen nitenh `nte ni03ov',
            'Marovovno4 `nge nifiov`i: ' . "\n" . ' ovoh mare40el3l `nge `pkahi: ' . "\n" . ' marovra2i `nge nifvl3 t3rov: ' . "\n" . ' `nte nipictoc `nor0odo7oc',
            ']Ge P=x=c Pimonojen3c `nnov5] B :' . "\n" . ' ]a42ena4] B : ' . "\n" . ' a42ena4 `e`p2wi `enif3ov`i',
        ];
        if (array_map('elearning_normalize_source_breaks', $rows) !== $source) {
            return $rows;
        }
        return [
            'Ⲁϥⲣⲉⲕ ⲧ̀ⲫⲉ ⲁϥⲒ̀ ⲉⲡⲉⲥⲏⲧ: ' . "\n" . ' ⲟⲩⲟϩ ⲟⲱⲅⲛⲟⲫⲟⲥ ⲁϥϣⲟⲡⲓ ϧⲁ ⲛⲉϥϭⲁⲗⲁⲩϫ: ' . "\n" . ' ⲁϥⲟⲗϥ ⲉ̀ϫⲉⲛ ⲛⲓⲭⲉⲣⲟⲩⲃⲓⲙ ⲁϥϩⲁⲗⲁⲓ: ' . "\n" . ' ⲁϥϩⲁⲗⲁⲓ ⲉ̀ϫⲉⲛ ⲛⲓⲧⲉⲛϩ ⲛ̀ⲧⲉ ⲛⲓⲑⲏⲟⲩ',
            'Ⲙⲁⲣⲟⲩⲟⲩⲛⲟϥ ⲛ̀ϫⲉ ⲛⲓⲫⲓⲟⲩⲓ̀: ' . "\n" . ' ⲟⲩⲟϩ ⲙⲁⲣⲉϥⲑⲉⲗⲏⲗ ⲛ̀ϫⲉ ⲡ̀ⲕⲁϩⲓ: ' . "\n" . ' ⲙⲁⲣⲟⲩⲣⲁϣⲓ ⲛ̀ϫⲉ ⲛⲓⲫⲩⲗⲏ ⲧⲏⲣⲟⲩ: ' . "\n" . ' ⲛ̀ⲧⲉ ⲛⲓⲡⲓⲥⲧⲟⲥ ⲛ̀ⲟⲣⲑⲟⲇⲟⲝⲟⲥ',
            '(Ϫⲉ Ⲡⲭ̅ⲥ̅ Ⲡⲓⲙⲟⲛⲟⲅⲉⲛⲏⲥ ⲛ̀ⲛⲟⲩϯ) ×2 :' . "\n" . ' (ⲁϥϣⲉⲛⲁϥ) ×2 : ' . "\n" . ' ⲁϥϣⲉⲛⲁϥ ⲉ̀ⲡ̀ϣⲱⲓ ⲉ̀ⲛⲓⲫⲏⲟⲩⲓ̀',
        ];
    }

    if ($hymnId === 29) {
        $source = [
            '%cwovn ge `n0ok ovaja0oc : `nre42enh3t ovoh `nna3t : aripamev`I qen peknai : 2a `eneh `nte pi`eneh',
            '%twbh `mmok `w Pau I=3=c : `mpercohi `mmoi qen pekgwnt : ovde on qen pek`mbon : `mper5`cbw `ntametat `emi',
            'A=l (9a=l a=l : P=x=c a4ern3ctevin `e`hr3i `egwn : `n`hme `n`ehoov nem `hme `negwrh : nai nan kata pekni25 `nnai',
            'Ajioc `ajioc `ajioc kvrioc cabaw0 :`pl3r3c `o ovranoc ke `3 j3 t3c `ajiac cov do73c',
        ];
        if (array_map('elearning_normalize_source_breaks', $rows) !== $source) {
            return $rows;
        }
        return [
            'Ϯⲥⲱⲟⲩⲛ ϫⲉ ⲛ̀ⲑⲟⲕ ⲟⲩⲁⲅⲁⲑⲟⲥ : ⲛ̀ⲣⲉϥϣⲉⲛϩⲏⲧ ⲟⲩⲟϩ ⲛ̀ⲛⲁⲏⲧ : ⲁⲣⲓⲡⲁⲙⲉⲩⲒ̀ ϧⲉⲛ ⲡⲉⲕⲛⲁⲓ : ϣⲁ ⲉ̀ⲛⲉϩ ⲛ̀ⲧⲉ ⲡⲓⲉ̀ⲛⲉϩ',
            'Ϯⲧⲱⲃϩ ⲙ̀ⲙⲟⲕ ⲱ̀ Ⲡⲁ⳪ Ⲓⲏ̅ⲥ̅ : ⲙ̀ⲡⲉⲣⲥⲟϩⲓ ⲙ̀ⲙⲟⲓ ϧⲉⲛ ⲡⲉⲕϫⲱⲛⲧ : ⲟⲩⲇⲉ ⲟⲛ ϧⲉⲛ ⲡⲉⲕⲙ̀ⲃⲟⲛ : ⲙ̀ⲡⲉⲣϯⲥ̀ⲃⲱ ⲛ̀ⲧⲁⲙⲉⲧⲁⲧ ⲉ̀ⲙⲓ',
            'Ⲁⲗ̅ ⲁⲗ̅ ⲁⲗ̅ : Ⲡⲭ̅ⲥ̅ ⲁϥⲉⲣⲛⲏⲥⲧⲉⲩⲓⲛ ⲉ̀ϩ̀ⲣⲏⲓ ⲉ̀ϫⲱⲛ : ⲛ̀ϩ̀ⲙⲉ ⲛ̀ⲉ̀ϩⲟⲟⲩ ⲛⲉⲙ ϩ̀ⲙⲉ ⲛ̀ⲉϫⲱⲣϩ : ⲛⲁⲓ ⲛⲁⲛ ⲕⲁⲧⲁ ⲡⲉⲕⲛⲓϣϯ ⲛ̀ⲛⲁⲓ',
            'Ⲁⲅⲓⲟⲥ ⲁ̀ⲅⲓⲟⲥ ⲁ̀ⲅⲓⲟⲥ ⲕⲩⲣⲓⲟⲥ ⲥⲁⲃⲁⲱⲑ :ⲡ̀ⲗⲏⲣⲏⲥ ⲟ̀ ⲟⲩⲣⲁⲛⲟⲥ ⲕⲉ ⲏ̀ ⲅⲏ ⲧⲏⲥ ⲁ̀ⲅⲓⲁⲥ ⲥⲟⲩ ⲇⲟⲝⲏⲥ',
        ];
    }

    if ($hymnId === 168) {
        $source = [
            'Xere ne w 5par0enoc : 5ovro `mm3i `nal30in3 : xere `p2ov2ov `nte penjenoc : are`gfo nan `nEmmanov3l',
            'Ten5ho aripenmevi : w 5proctat3c etenhot : nahren pensoic I3covc pixrictoc : `nte4xa nennobi nan ebol',
            'Tote rwn a4moh `nra2i : ovoh penlac qen ov0el3l : ge Penu I=3=c P=x=c : avmac4 qen B30leem',
            'Xere 5baki `mPennov5: `tpolic `nte n3etonq : `fma`n2wpi `nnidikeoc : ete 0ai te I=l=3=m',
            'Xere ne `w B30leem : `tpolic `nniprof3t3c : n3etav`er`prof3tevin : e0be `pginmici `nEmmanov3l',
            '`A piovwini `nta`fm3i : a42ai nan hwn `mfoov : qen 5par0enoc Mariam : 52elet `nka0aroc',
            'Maria acmici `mPen=c=w=r : pimairwmi `naja0oc : qen B30leem `nte 5Iovdea : kata ni`cm3 `nte ni`prof3t3c',
            '`#ca`3ac `pi`prof3t3c : `w2 `ebol qen ov`cm3 `n0l3l : ge ec`emici `nEmmanov3l : Pen=c=wr `naja0oc',
            'Ic nif3ovi eveovno4 : nem `pkahi 0el3l : ge acmici nan `nEmmanov3l : `anon qa ni`xrictianoc',
            'E0be fai tenoi `nrama`o : qen niaja0on etg3k `ebol : qen ovnah5 teneryalin : engw `mmoc ge all3lovia',
            'A=l A=l : A=l A=l : I_119=3c P=xc `P23ri `mF5 : avmac4 qen B30leem',
            'Fai `ere pi`wov `erprepi na4: nem pe4iwt `naja0oc: nem pi`pnevma e0ovab: icgen 5nov nem 2a eneh',
        ];
        if (array_map('elearning_normalize_source_breaks', $rows) !== $source) {
            return $rows;
        }
        return [
            'Ⲭⲉⲣⲉ ⲛⲉ ⲱ ϯⲡⲁⲣⲑⲉⲛⲟⲥ : ϯⲟⲩⲣⲟ ⲙ̀ⲙⲏⲓ ⲛ̀ⲁⲗⲏⲑⲓⲛⲏ : ⲭⲉⲣⲉ ⲡ̀ϣⲟⲩϣⲟⲩ ⲛ̀ⲧⲉ ⲡⲉⲛⲅⲉⲛⲟⲥ : ⲁⲣⲉϫ̀ⲫⲟ ⲛⲁⲛ ⲛ̀Ⲉⲙⲙⲁⲛⲟⲩⲏⲗ',
            'Ⲧⲉⲛϯϩⲟ ⲁⲣⲓⲡⲉⲛⲙⲉⲩⲓ : ⲱ ϯⲡⲣⲟⲥⲧⲁⲧⲏⲥ ⲉⲧⲉⲛϩⲟⲧ : ⲛⲁϩⲣⲉⲛ ⲡⲉⲛϭⲟⲓⲥ Ⲓⲏⲥⲟⲩⲥ ⲡⲓⲭⲣⲓⲥⲧⲟⲥ : ⲛ̀ⲧⲉϥⲭⲁ ⲛⲉⲛⲛⲟⲃⲓ ⲛⲁⲛ ⲉⲃⲟⲗ',
            'Ⲧⲟⲧⲉ ⲣⲱⲛ ⲁϥⲙⲟϩ ⲛ̀ⲣⲁϣⲓ : ⲟⲩⲟϩ ⲡⲉⲛⲗⲁⲥ ϧⲉⲛ ⲟⲩⲑⲉⲗⲏⲗ : ϫⲉ Ⲡⲉⲛ⳪ Ⲓⲏ̅ⲥ̅ Ⲡⲭ̅ⲥ̅ : ⲁⲩⲙⲁⲥϥ ϧⲉⲛ Ⲃⲏⲑⲗⲉⲉⲙ',
            'Ⲭⲉⲣⲉ ϯⲃⲁⲕⲓ ⲙ̀Ⲡⲉⲛⲛⲟⲩϯ: ⲧ̀ⲡⲟⲗⲓⲥ ⲛ̀ⲧⲉ ⲛⲏⲉⲧⲟⲛϧ : ⲫ̀ⲙⲁⲛ̀ϣⲱⲡⲓ ⲛ̀ⲛⲓⲇⲓⲕⲉⲟⲥ : ⲉⲧⲉ ⲑⲁⲓ ⲧⲉ Ⲓⲗ̅ⲏ̅ⲙ̅',
            'Ⲭⲉⲣⲉ ⲛⲉ ⲱ̀ Ⲃⲏⲑⲗⲉⲉⲙ : ⲧ̀ⲡⲟⲗⲓⲥ ⲛ̀ⲛⲓⲡⲣⲟⲫⲏⲧⲏⲥ : ⲛⲏⲉⲧⲁⲩⲉ̀ⲣⲡ̀ⲣⲟⲫⲏⲧⲉⲩⲓⲛ : ⲉⲑⲃⲉ ⲡ̀ϫⲓⲛⲙⲓⲥⲓ ⲛ̀Ⲉⲙⲙⲁⲛⲟⲩⲏⲗ',
            'Ⲁ̀ ⲡⲓⲟⲩⲱⲓⲛⲓ ⲛ̀ⲧⲁⲫ̀ⲙⲏⲓ : ⲁϥϣⲁⲓ ⲛⲁⲛ ϩⲱⲛ ⲙ̀ⲫⲟⲟⲩ : ϧⲉⲛ ϯⲡⲁⲣⲑⲉⲛⲟⲥ Ⲙⲁⲣⲓⲁⲙ : ϯϣⲉⲗⲉⲧ ⲛ̀ⲕⲁⲑⲁⲣⲟⲥ',
            'Ⲙⲁⲣⲓⲁ ⲁⲥⲙⲓⲥⲓ ⲙ̀Ⲡⲉⲛⲥ̅ⲱ̅ⲣ̅ : ⲡⲓⲙⲁⲓⲣⲱⲙⲓ ⲛ̀ⲁⲅⲁⲑⲟⲥ : ϧⲉⲛ Ⲃⲏⲑⲗⲉⲉⲙ ⲛ̀ⲧⲉ ϯⲒⲟⲩⲇⲉⲁ : ⲕⲁⲧⲁ ⲛⲓⲥ̀ⲙⲏ ⲛ̀ⲧⲉ ⲛⲓⲡ̀ⲣⲟⲫⲏⲧⲏⲥ',
            'Ⲏ̀ⲥⲁⲏ̀ⲁⲥ ⲡ̀ⲓⲡ̀ⲣⲟⲫⲏⲧⲏⲥ : ⲱ̀ϣ ⲉ̀ⲃⲟⲗ ϧⲉⲛ ⲟⲩⲥ̀ⲙⲏ ⲛ̀ⲑⲗⲏⲗ : ϫⲉ ⲉⲥⲉ̀ⲙⲓⲥⲓ ⲛ̀Ⲉⲙⲙⲁⲛⲟⲩⲏⲗ : Ⲡⲉⲛⲥ̅ⲱ̅ⲣ ⲛ̀ⲁⲅⲁⲑⲟⲥ',
            'Ⲓⲥ ⲛⲓⲫⲏⲟⲩⲓ ⲉⲩⲉⲟⲩⲛⲟϥ : ⲛⲉⲙ ⲡ̀ⲕⲁϩⲓ ⲑⲉⲗⲏⲗ : ϫⲉ ⲁⲥⲙⲓⲥⲓ ⲛⲁⲛ ⲛ̀Ⲉⲙⲙⲁⲛⲟⲩⲏⲗ : ⲁ̀ⲛⲟⲛ ϧⲁ ⲛⲓⲭ̀ⲣⲓⲥⲧⲓⲁⲛⲟⲥ',
            'Ⲉⲑⲃⲉ ⲫⲁⲓ ⲧⲉⲛⲟⲓ ⲛ̀ⲣⲁⲙⲁⲟ̀ : ϧⲉⲛ ⲛⲓⲁⲅⲁⲑⲟⲛ ⲉⲧϫⲏⲕ ⲉ̀ⲃⲟⲗ : ϧⲉⲛ ⲟⲩⲛⲁϩϯ ⲧⲉⲛⲉⲣⲯⲁⲗⲓⲛ : ⲉⲛϫⲱ ⲙ̀ⲙⲟⲥ ϫⲉ ⲁⲗⲗⲏⲗⲟⲩⲓⲁ',
            'Ⲁⲗ̅ Ⲁⲗ̅ : Ⲁⲗ̅ Ⲁⲗ̅ : Ⲓⲏ̅ⲥ Ⲡⲭ̅ⲥ Ⲡ̀ϣⲏⲣⲓ ⲙ̀Ⲫϯ : ⲁⲩⲙⲁⲥϥ ϧⲉⲛ Ⲃⲏⲑⲗⲉⲉⲙ',
            'Ⲫⲁⲓ ⲉ̀ⲣⲉ ⲡⲓⲱ̀ⲟⲩ ⲉ̀ⲣⲡⲣⲉⲡⲓ ⲛⲁϥ: ⲛⲉⲙ ⲡⲉϥⲓⲱⲧ ⲛ̀ⲁⲅⲁⲑⲟⲥ: ⲛⲉⲙ ⲡⲓⲡ̀ⲛⲉⲩⲙⲁ ⲉⲑⲟⲩⲁⲃ: ⲓⲥϫⲉⲛ ϯⲛⲟⲩ ⲛⲉⲙ ϣⲁ ⲉⲛⲉϩ',
        ];
    }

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
