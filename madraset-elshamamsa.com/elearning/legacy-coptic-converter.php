<?php
/**
 * Convert the legacy Avva Shenouda keyboard encoding used by the hymn library
 * to Unicode Coptic. The mapping is adapted from
 * @stmarkus/coptic-font-unicode-converter (ISC license).
 */

function elearning_normalize_source_breaks(string $text): string
{
    // The library stores line breaks as literal HTML tags inside text fields.
    // Recognize only break tags; every other tag remains text for later escaping.
    return preg_replace('/<br\s*\/?>/iu', "\n", $text) ?? $text;
}

function elearning_convert_avva_shenouda(string $text): ?string
{
    $text = elearning_normalize_source_breaks($text);
    if (preg_match('/[\x{2C80}-\x{2CFF}]/u', $text)) {
        return $text;
    }

    // The reviewed Amen hymn writes psi as 98y; the font converter resolves
    // that sequence to the same letter as y. Normalize only this exact sequence.
    $text = str_replace(['98y', 'I_119=3c', '03et8soci'], ['y', 'I3covc', '03etsoci'], $text);

    $mapping = [
        '0' => 'ⲑ', '2' => 'ϣ', '3' => 'ⲏ', '4' => 'ϥ', '5' => 'ϯ', '6' => 'ⲋ', '7' => 'ⲝ',
        'A' => 'Ⲁ', 'a' => 'ⲁ', 'B' => 'Ⲃ', 'b' => 'ⲃ', 'J' => 'Ⲅ', 'j' => 'ⲅ',
        'D' => 'Ⲇ', 'd' => 'ⲇ', 'E' => 'Ⲉ', 'e' => 'ⲉ', 'Z' => 'Ⲍ', 'z' => 'ⲍ',
        '#' => 'Ⲏ', ')' => 'Ⲑ', 'I' => 'Ⲓ', 'i' => 'ⲓ', 'K' => 'Ⲕ', 'k' => 'ⲕ',
        'L' => 'Ⲗ', 'l' => 'ⲗ', 'M' => 'Ⲙ', 'm' => 'ⲙ', 'N' => 'Ⲛ', 'n' => 'ⲛ',
        '&' => 'Ⲝ', 'O' => 'Ⲟ', 'o' => 'ⲟ', 'P' => 'Ⲡ', 'p' => 'ⲡ', 'R' => 'Ⲣ',
        'r' => 'ⲣ', 'C' => 'Ⲥ', 'c' => 'ⲥ', 'T' => 'Ⲧ', 't' => 'ⲧ', 'V' => 'Ⲩ',
        'v' => 'ⲩ', 'F' => 'Ⲫ', 'f' => 'ⲫ', 'X' => 'Ⲭ', 'x' => 'ⲭ', 'Y' => 'Ⲯ',
        'y' => 'ⲯ', 'W' => 'Ⲱ', 'w' => 'ⲱ', '@' => 'Ϣ', '$' => 'Ϥ', 'Q' => 'Ϧ',
        'q' => 'ϧ', 'H' => 'Ϩ', 'h' => 'ϩ', 'G' => 'Ϫ', 'g' => 'ϫ', 'S' => 'Ϭ',
        's' => 'ϭ', '%' => 'Ϯ', 'ä' => "ⲇ\u{0305}", '^' => 'ⲋ', 'ö' => "ⲩ\u{0305}",
        ':' => ':', ';' => ';', 'U' => '⳥', 'u' => '⳪', '+' => 'ⳮ',
    ];

    $characters = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
    if ($characters === false) {
        return null;
    }

    $converted = '';
    $pendingGenkem = false;
    foreach ($characters as $character) {
        if ($character === '`') {
            $pendingGenkem = true;
            continue;
        }
        if (isset($mapping[$character])) {
            $converted .= $mapping[$character];
            if ($pendingGenkem) {
                $converted .= "\u{0300}";
                $pendingGenkem = false;
            }
            continue;
        }
        if (preg_match('/^\s$/u', $character) || preg_match('/^[\p{P}\p{S}]$/u', $character)) {
            $converted .= $character;
            continue;
        }

        return null;
    }

    return preg_match('/[\x{2C80}-\x{2CFF}]/u', $converted) ? $converted : null;
}
