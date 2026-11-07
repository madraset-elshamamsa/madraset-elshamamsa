<?php

final class QuizException extends RuntimeException {}

require_once __DIR__ . '/CrosswordQuiz.php';

final class QuizDefinition
{
    public static function validate(array $quiz): void
    {
        if (($quiz['type'] ?? '') === 'crossword') { CrosswordQuiz::validate($quiz); return; }
        if (!is_string($quiz['title'] ?? null) || trim($quiz['title']) === '' || preg_match('/^.{1,255}$/usD', $quiz['title']) !== 1
            || !is_int($quiz['pass_percentage'] ?? null) || $quiz['pass_percentage'] < 0
            || $quiz['pass_percentage'] > 100 || !is_int($quiz['version'] ?? null) || $quiz['version'] < 1 || $quiz['version'] > 2147483647
            || !is_array($quiz['questions'] ?? null) || !array_is_list($quiz['questions']) || count($quiz['questions']) < 5
            || count($quiz['questions']) > 10) {
            throw new QuizException('Invalid quiz definition', 503);
        }
        $questionIds = []; $answerIds = [];
        foreach ($quiz['questions'] as $q) {
            if (!is_array($q) || !self::identifier($q['id'] ?? null)
                || isset($questionIds[(string) $q['id']]) || !is_string($q['prompt'] ?? null)
                || trim($q['prompt']) === '' || !is_string($q['explanation'] ?? null)
                || trim($q['explanation']) === '' || !is_array($q['answers'] ?? null) || !array_is_list($q['answers'])
                || count($q['answers']) < 2 || count($q['answers']) > 6) {
                throw new QuizException('Invalid quiz question', 503);
            }
            $questionIds[(string) $q['id']] = true;
            self::media($q['media'] ?? null);
            $correct = 0;
            foreach ($q['answers'] as $a) {
                if (!is_array($a) || !self::identifier($a['id'] ?? null)
                    || isset($answerIds[(string) $a['id']]) || !is_string($a['answer_text'] ?? null)
                    || (trim($a['answer_text']) === '' && empty($a['media']))
                    || !in_array($a['is_correct'] ?? null, [0, 1], true)) {
                    throw new QuizException('Invalid quiz option', 503);
                }
                $answerIds[(string) $a['id']] = true;
                self::media($a['media'] ?? null);
                $correct += $a['is_correct'];
            }
            if ($correct !== 1) throw new QuizException('Question must have exactly one correct option', 503);
        }
    }

    public static function identifier($value): bool
    {
        return (is_int($value) && $value > 0)
            || (is_string($value) && preg_match('/^[a-zA-Z][a-zA-Z0-9_-]{0,79}$/D', $value) === 1);
    }

    public static function media($media): void
    {
        if ($media === null) return;
        if (!is_array($media) || !$media || array_diff(array_keys($media), ['image', 'audio'])) {
            throw new QuizException('Invalid quiz media', 503);
        }
        foreach ($media as $kind => $item) {
            $label = $kind === 'image' ? 'alt' : 'label';
            if (!is_array($item) || array_diff(array_keys($item), ['url', $label])
                || !is_string($item['url'] ?? null) || !is_string($item[$label] ?? null)
                || trim($item[$label]) === '') throw new QuizException('Media needs accessible text', 503);
            $url = parse_url($item['url']);
            if (!$url || ($url['scheme'] ?? '') !== 'https'
                || !in_array(strtolower($url['host'] ?? ''), ['assets.madraset-elshamamsa.com', 'madraset-elshamamsa.com', 'www.madraset-elshamamsa.com'], true)
                || isset($url['user']) || isset($url['pass']) || isset($url['port'])
                || preg_match('/[\x00-\x20\\\\]/', $item['url'])) {
                throw new QuizException('Media must use a trusted HTTPS URL', 503);
            }
        }
    }

    public static function learner(array $quiz): array
    {
        self::validate($quiz);
        if (($quiz['type'] ?? '') === 'crossword') return CrosswordQuiz::learner($quiz);
        return [
            'id' => $quiz['id'], 'title' => $quiz['title'], 'version' => $quiz['version'],
            'pass_percentage' => $quiz['pass_percentage'],
            'questions' => array_map(static fn($q) => [
                'id' => $q['id'], 'prompt' => $q['prompt'], 'media' => $q['media'] ?? null,
                'answers' => array_map(static fn($a) => [
                    'id' => $a['id'], 'answer_text' => $a['answer_text'], 'media' => $a['media'] ?? null,
                ], $q['answers']),
            ], $quiz['questions']),
        ];
    }
}
