<?php
/** Reviewed incremental rollout: Our Father and the exact L3 articles binding only. */
function elearning_coptic_crossword_practice(int $lessonId, array $lesson, string $content): ?array
{
    // A future lesson cannot opt itself in. An explicitly set empty value disables the feature.
    $configured=getenv('ELEARNING_COPTIC_CROSSWORDS');
    $enabled=$configured===false ? ['1009','1168'] : array_filter(array_map('trim',explode(',',$configured)));
    if (!in_array((string)$lessonId,$enabled,true) || ($lesson['school_url'] ?? '') !== 'coptic'
        || trim(strip_tags($content)) === '' || !in_array($lessonId,[1009,1168],true)) return null;
    // Numeric IDs alone are not a publication/binding proof for the new release.
    if ($lessonId === 1168 && (($lesson['course_url'] ?? '') !== 'coptic-primary-3-4'
        || ($lesson['content_path'] ?? '') !== 'elearning/coptic-primary-3-4/coptic-primary-3-4-definite-indefinite-articles.html')) return null;
    try {
        $sets=json_decode(file_get_contents(__DIR__.'/coptic-crossword-practice.json'),true,64,JSON_THROW_ON_ERROR);
        return $sets[(string)$lessonId] ?? null;
    } catch (Throwable $error) {
        error_log('Coptic crossword practice unavailable for lesson '.$lessonId);
        return null;
    }
}
