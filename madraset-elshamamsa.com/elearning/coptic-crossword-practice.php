<?php
/** Single reviewed rollout: Our Father practice only; no automatic activation for later lessons. */
function elearning_coptic_crossword_practice(int $lessonId, array $lesson, string $content): ?array
{
    // This reviewed release activates only Our Father. An explicitly set empty value disables it.
    $configured=getenv('ELEARNING_COPTIC_CROSSWORDS');
    $enabled=$configured===false ? ['1009'] : array_filter(array_map('trim',explode(',',$configured)));
    if (!in_array((string)$lessonId,$enabled,true) || ($lesson['school_url'] ?? '') !== 'coptic'
        || trim(strip_tags($content)) === '' || !in_array($lessonId,[1009],true)) return null;
    try {
        $sets=json_decode(file_get_contents(__DIR__.'/coptic-crossword-practice.json'),true,64,JSON_THROW_ON_ERROR);
        return $sets[(string)$lessonId] ?? null;
    } catch (Throwable $error) {
        error_log('Coptic crossword practice unavailable for lesson '.$lessonId);
        return null;
    }
}

