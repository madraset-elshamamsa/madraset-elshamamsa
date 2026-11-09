<?php

/** Versioned private keys. This module never reads a client-supplied definition. */
final class CrosswordQuiz
{
    public static function glyphs(string $text): array
    {
        if (!class_exists('Normalizer') || !function_exists('mb_strtolower')) throw new QuizException('Coptic Unicode support unavailable', 503);
        $text = Normalizer::normalize($text, Normalizer::FORM_C);
        preg_match_all('/\X/u', preg_replace('/\s/u', '', $text), $matches);
        return $matches[0];
    }

    private static function base(string $text): string
    {
        return mb_strtolower(preg_replace('/\p{M}/u', '', Normalizer::normalize($text, Normalizer::FORM_D)), 'UTF-8');
    }

    private static function marks(string $text): string
    {
        preg_match_all('/\p{M}/u', Normalizer::normalize($text, Normalizer::FORM_D), $matches);
        sort($matches[0]); return implode('', $matches[0]);
    }

    public static function correct(string $actual, string $expected): bool
    {
        return self::base($actual) === self::base($expected)
            && (self::marks($actual) === '' || self::marks($actual) === self::marks($expected));
    }

    private static function correctCell(string $actual, string $expected, bool $arabic): bool
    {
        if (!$arabic) return self::correct($actual, $expected);
        return self::arabicLetter($actual) === self::arabicLetter($expected);
    }

    private static function arabicLetter(string $text): string
    {
        return preg_replace('/[\x{0640}\x{064B}-\x{0652}\x{0670}]/u', '', Normalizer::normalize($text, Normalizer::FORM_C));
    }

    private static function validCell(string $value, bool $arabic): bool
    {
        if (count(self::glyphs($value)) !== 1) return false;
        return $arabic
            ? preg_match('/^[\x{0621}-\x{063A}\x{0641}-\x{064A}]$/uD', self::arabicLetter($value)) === 1
            : preg_match('/^[\x{2C80}-\x{2CFF}\x{03E2}-\x{03EF}][\x{0300}\x{0305}]*$/uD', $value) === 1;
    }

    public static function validate(array $q): void
    {
        if (($q['type'] ?? '') !== 'crossword' || !in_array($q['policy'] ?? '', ['coptic-words-v1', 'arabic-words-v1'], true)
            || !is_string($q['title'] ?? null) || trim($q['title']) === '' || mb_strlen($q['title']) > 255
            || !is_int($q['version'] ?? null) || $q['version'] < 1
            || !is_int($q['pass_percentage'] ?? null) || $q['pass_percentage'] < 0 || $q['pass_percentage'] > 100
            || !is_array($q['cells'] ?? null) || count($q['cells']) < 2 || count($q['cells']) > 529
            || !is_array($q['prefills'] ?? null) || !array_is_list($q['prefills'])
            || !is_array($q['words'] ?? null) || !array_is_list($q['words']) || count($q['words']) < 2 || count($q['words']) > 12) {
            throw new QuizException('Invalid crossword definition', 503);
        }
        $arabic = $q['policy'] === 'arabic-words-v1';
        foreach ($q['cells'] as $pos => $letter) {
            if (!preg_match('/^-?\d{1,2},-?\d{1,2}$/D', (string)$pos) || !is_string($letter)
                || !self::validCell($letter, $arabic)) throw new QuizException('Invalid crossword cell', 503);
        }
        if (array_key_exists('cell_variants', $q)) {
            if (!$arabic || !is_array($q['cell_variants'])) throw new QuizException('Invalid crossword variants', 503);
            foreach ($q['cell_variants'] as $pos => $variants) {
                if (!isset($q['cells'][$pos]) || !is_array($variants) || !array_is_list($variants)
                    || !$variants || count($variants) > 4) throw new QuizException('Invalid crossword variants', 503);
                foreach ($variants as $letter) {
                    if (!is_string($letter) || !self::validCell($letter, true)) throw new QuizException('Invalid crossword variant', 503);
                }
            }
        }
        $xs = []; $ys = [];
        foreach (array_keys($q['cells']) as $p) { [$x,$y] = array_map('intval', explode(',', $p)); $xs[]=$x; $ys[]=$y; }
        if (max($xs)-min($xs)>22 || max($ys)-min($ys)>22 || count(array_unique($q['prefills'])) !== count($q['prefills'])
            || array_diff($q['prefills'], array_keys($q['cells']))) throw new QuizException('Invalid crossword bounds or prefills', 503);
        $ids=[]; $covered=[]; $directions=[]; $eligible=0;
        foreach ($q['words'] as $w) {
            if (!is_array($w) || !is_string($w['id'] ?? null) || !preg_match('/^w[0-9]{1,2}$/D', $w['id']) || isset($ids[$w['id']])
                || !is_int($w['number'] ?? null) || $w['number'] < 1 || !in_array($w['direction'] ?? '', ['across','down'], true)
                || !is_string($w['clue'] ?? null) || trim($w['clue']) === '' || mb_strlen($w['clue']) > 200
                || !is_string($w['answer'] ?? null) || !is_array($w['cells'] ?? null) || !array_is_list($w['cells'])
                || count($w['cells']) < 2 || count($w['cells']) > 20) throw new QuizException('Invalid crossword word', 503);
            $ids[$w['id']]=true; $letters=self::glyphs($w['answer']);
            if (count($letters)!==count($w['cells'])) throw new QuizException('Crossword answer length mismatch', 503);
            foreach ($w['cells'] as $i=>$p) {
                if (!is_string($p) || !isset($q['cells'][$p]) || !self::correctCell($q['cells'][$p],$letters[$i],$arabic)
                    || !self::correctCell($letters[$i],$q['cells'][$p],$arabic) || isset($directions[$p][$w['direction']])) throw new QuizException('Inconsistent crossword key', 503);
                if ($i) {
                    [$x,$y]=array_map('intval',explode(',',$w['cells'][$i-1]));
                    $next=($x+($w['direction']==='across'?($arabic?-1:1):0)).','.($y+($w['direction']==='down'?1:0));
                    if ($p!==$next) throw new QuizException('Noncontiguous crossword word', 503);
                }
                $directions[$p][$w['direction']]=true; $covered[$p]=true;
            }
            if (array_diff($w['cells'],$q['prefills'])) $eligible++;
        }
        if (!$eligible || count($covered)!==count($q['cells'])) throw new QuizException('Crossword has no scorable words or orphan cells', 503);
    }

    public static function learner(array $q): array
    {
        self::validate($q);
        return ['id'=>$q['id'] ?? null,'type'=>'crossword','policy'=>$q['policy'],'title'=>$q['title'],
            'version'=>$q['version'],'pass_percentage'=>$q['pass_percentage'], 'cells'=>array_keys($q['cells']),
            'prefills'=>array_intersect_key($q['cells'],array_flip($q['prefills'])),
            'words'=>array_map(static fn($w)=>array_intersect_key($w,array_flip(['id','number','direction','clue','cells'])), $q['words'])];
    }

    public static function grade(array $q, array $answers): array
    {
        self::validate($q);
        $arabic = $q['policy'] === 'arabic-words-v1';
        $editable=array_diff(array_keys($q['cells']),$q['prefills']);
        if (count($answers)!==count($editable) || array_diff(array_keys($answers),$editable)) throw new QuizException('Complete every editable cell',400);
        foreach ($answers as $value) {
            if (!is_string($value) || strlen($value)>24 || !self::validCell($value, $arabic)) throw new QuizException('Invalid crossword letter',400);
        }
        $grid=$answers+array_intersect_key($q['cells'],array_flip($q['prefills']));
        $matches = static fn(string $p): bool => self::correctCell($grid[$p], $q['cells'][$p], $arabic)
            || ($arabic && in_array(self::arabicLetter($grid[$p]), $q['cell_variants'][$p] ?? [], true));
        $feedback=[]; $correct=0; $total=0; $correctLetters=0; $missingMarks=0;
        foreach ($editable as $p) {
            if ($matches($p)) $correctLetters++;
            if (!$arabic && self::base($grid[$p])===self::base($q['cells'][$p]) && self::marks($grid[$p])==='' && self::marks($q['cells'][$p])!=='') $missingMarks++;
        }
        foreach ($q['words'] as $w) {
            $scored=(bool)array_diff($w['cells'],$q['prefills']); $right=true;
            foreach ($w['cells'] as $p) if (!$matches($p)) $right=false;
            if ($scored) { $total++; if ($right) $correct++; }
            $feedback[]=['word_id'=>$w['id'],'clue'=>$w['clue'],'expected'=>$w['answer'],
                'submitted'=>implode('',array_map(static fn($p)=>$grid[$p],$w['cells'])),'correct'=>$right,'scored'=>$scored];
        }
        return ['type'=>'crossword','policy'=>$q['policy'],'score_percentage'=>round(100*$correct/$total,1),
            'correct_words'=>$correct,'total_words'=>$total,'letter_accuracy'=>round(100*$correctLetters/count($editable),1),
            'missing_marks'=>$missingMarks,'feedback'=>$feedback,'submitted_grid'=>$grid]
            + (isset($q['cell_variants']) ? ['cell_variants'=>$q['cell_variants']] : []);
    }

    /** Explicit operator installation outside the document root; absent config leaves MCQs unchanged. */
    public static function definitionHash(array $definition): string
    {
        unset($definition['id']);
        $sort = static function (array $value) use (&$sort): array {
            if (!array_is_list($value)) ksort($value, SORT_STRING);
            foreach ($value as &$item) if (is_array($item)) $item=$sort($item);
            return $value;
        };
        return hash('sha256',json_encode($sort($definition),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR));
    }

    public static function fromStoredDefinition(array $metadata, string $json): array
    {
        $definition = json_decode($json, true, 64, JSON_THROW_ON_ERROR);
        if (!is_array($definition)
            || ($definition['version'] ?? null) !== $metadata['version']
            || ($definition['lesson_id'] ?? null) !== $metadata['lesson_id']
            || ($definition['title'] ?? null) !== $metadata['title']
            || ($definition['pass_percentage'] ?? null) !== $metadata['pass_percentage']
            || !is_string($metadata['content_hash'])
            || !hash_equals($metadata['content_hash'], self::definitionHash($definition))) {
            throw new QuizException('Private crossword definition does not match quiz metadata', 503);
        }
        $definition['id'] = $metadata['id'];
        self::validate($definition);
        return $definition;
    }
}
