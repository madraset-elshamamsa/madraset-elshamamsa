<?php

/** PHP adapter for the same rules and Unicode matcher as js/search-engine.js. */
final class LocalSearch
{
    private static function rules(): array
    {
        static $rules;
        return $rules ??= json_decode(file_get_contents(__DIR__ . '/rules.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    public static function normalize(string $value): string
    {
        $rules = self::rules();
        // JSON's Unicode escape spelling is translated for PCRE's equivalent syntax.
        $marks = preg_replace('/\\\\u([0-9a-f]{4})/i', '\\x{$1}', $rules['marks']);
        $value = preg_replace('/' . $marks . '/u', '', $value) ?? '';
        $value = strtr($value, $rules['replacements']);
        // mbstring is already required by the site's Arabic/Coptic library cards.
        $value = mb_strtolower($value, 'UTF-8');
        return trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', $value) ?? '');
    }

    private static function chars(string $value): array { return preg_split('//u', $value, -1, PREG_SPLIT_NO_EMPTY) ?: []; }
    private static function stem(string $word): string { return str_starts_with($word, 'ال') && count(self::chars($word)) > 4 ? substr($word, 4) : $word; }

    public static function prepare(string $value): array
    {
        $text = self::normalize($value);
        return ['text'=>$text, 'words'=>$text === '' ? [] : array_values(array_unique(array_map([self::class, 'stem'], explode(' ', $text))))];
    }

    private static function distance(string $left, string $right, int $limit): int
    {
        $a = self::chars($left); $b = self::chars($right);
        if (abs(count($a) - count($b)) > $limit) return $limit + 1;
        $before = []; $previous = range(0, count($b));
        for ($i = 1; $i <= count($a); $i++) {
            $row = [$i];
            for ($j = 1; $j <= count($b); $j++) {
                $row[$j] = min($row[$j-1] + 1, $previous[$j] + 1, $previous[$j-1] + ($a[$i-1] === $b[$j-1] ? 0 : 1));
                if ($i > 1 && $j > 1 && $a[$i-1] === $b[$j-2] && $a[$i-2] === $b[$j-1]) $row[$j] = min($row[$j], $before[$j-2] + 1);
            }
            $before = $previous; $previous = $row;
        }
        return $previous[count($b)];
    }

    public static function scorePrepared(array $document, array $query, bool $fuzzy = true): ?int
    {
        if ($query['text'] === '' || $document['text'] === $query['text']) return 0;
        if (str_contains($document['text'], $query['text'])) return 1;
        $rules = self::rules(); $edits = 0;
        foreach ($query['words'] as $token) {
            if (str_contains($document['text'], $token)) continue;
            $size = count(self::chars($token));
            if (!$fuzzy || $size < $rules['minimumFuzzyLength'] || $size > $rules['maximumFuzzyLength']) return null;
            $limit = $size >= $rules['twoEditLength'] ? 2 : 1;
            $best = $limit + 1;
            foreach ($document['words'] as $word) {
                if (abs(count(self::chars($word)) - $size) <= $limit) $best = min($best, self::distance($token, $word, $limit));
                if ($best === 0) break;
            }
            if ($best > $limit) return null;
            $edits += $best;
        }
        return $edits ? 4 + $edits : 2;
    }

    public static function score(string $text, string $query, bool $fuzzy = true): ?int
    {
        return self::scorePrepared(self::prepare($text), self::prepare($query), $fuzzy);
    }
}
