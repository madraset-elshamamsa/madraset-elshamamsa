<?php
/** Reviewed incremental rollout: Our Father and the exact reviewed L3/L4 bindings. */
function elearning_coptic_crossword_practice(int $lessonId, array $lesson, string $content): ?array
{
    // A future lesson cannot opt itself in. An explicitly set empty value disables the feature.
    $configured=getenv('ELEARNING_COPTIC_CROSSWORDS');
    $enabled=$configured===false ? ['1009','1168','1177'] : array_filter(array_map('trim',explode(',',$configured)));
    if (!in_array((string)$lessonId,$enabled,true) || ($lesson['school_url'] ?? '') !== 'coptic'
        || trim(strip_tags($content)) === '' || !in_array($lessonId,[1009,1168,1177],true)) return null;
    // Numeric IDs alone are not a publication/binding proof for the new release.
    if ($lessonId === 1168 && (($lesson['course_url'] ?? '') !== 'coptic-primary-3-4'
        || ($lesson['content_path'] ?? '') !== 'elearning/coptic-primary-3-4/coptic-primary-3-4-definite-indefinite-articles.html')) return null;
    if ($lessonId === 1177 && (($lesson['course_url'] ?? '') !== 'coptic-primary-5-6'
        || ($lesson['content_path'] ?? '') !== 'elearning/coptic-primary-5-6/coptic-primary-5-6-conversation.html')) return null;
    try {
        $sets=json_decode(file_get_contents(__DIR__.'/coptic-crossword-practice.json'),true,64,JSON_THROW_ON_ERROR);
        return $sets[(string)$lessonId] ?? null;
    } catch (Throwable $error) {
        error_log('Coptic crossword practice unavailable for lesson '.$lessonId);
        return null;
    }
}
