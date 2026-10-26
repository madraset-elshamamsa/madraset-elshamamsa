<?php
require_once __DIR__ . '/../../elearning/lesson-routing.php';

/** Public metadata only: never fetch lesson bodies or quiz definitions for search. */
final class LessonCatalog
{
    public const PAGE_SIZE = 20;
    private PDO $db;

    public function __construct(PDO $db) { $this->db = $db; }

    public static function normalize(string $value): string
    {
        $value = preg_replace('/[\x{0610}-\x{061A}\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}\x{0640}]/u', '', $value) ?? '';
        $value = strtr($value, ['أ'=>'ا', 'إ'=>'ا', 'آ'=>'ا', 'ٱ'=>'ا', 'ى'=>'ي', 'ی'=>'ي', 'ک'=>'ك']);
        return trim(preg_replace('/\s+/u', ' ', strtolower($value)) ?? '');
    }

    public function search(string $query, int $page, string $school = '', ?string $stage = null): array
    {
        if (self::normalize($query) === '') return self::searchRows([], $query, $page);
        // The curriculum catalog is small. Normalize its published metadata in PHP
        // so Arabic matching does not depend on a server collation or a new index.
        $rows = $this->db->query(
            'SELECT l.id, l.name, l.summary, l.content_path, l.to_publish, l.course_id,
                    l.image_url, COALESCE(NULLIF(c.image_url,\'\'),s.image_url) AS fallback_image_url,
                    c.name AS course_name, c.url AS course_slug, s.name AS school_name, s.url AS school_slug
             FROM el_lessons l JOIN el_courses c ON c.id = l.course_id
             LEFT JOIN el_schools s ON s.id = c.school_id
             WHERE l.to_publish = 1
             ORDER BY c.sort_order, l.sort_order, l.id'
        )->fetchAll(PDO::FETCH_ASSOC);
        return self::searchRows(self::filterRows($rows, $school, $stage), $query, $page);
    }

    public static function filterRows(array $rows, string $school, ?string $stage): array
    {
        $stages = require __DIR__ . '/../../elearning/journeys/learning-stages.php';
        if (!in_array($school, ['', 'taqs', 'al7an', 'coptic'], true) || ($stage !== null && !in_array($stage, array_column($stages, 'key'), true))) {
            throw new InvalidArgumentException('Invalid catalog filters', 400);
        }
        $chosen = $stage === null ? null : $stages[array_search($stage, array_column($stages, 'key'), true)];
        $subjects = ['taqs'=>'طقس', 'al7an'=>'ألحان', 'coptic'=>'قبطي'];
        return array_values(array_filter($rows, static function ($row) use ($school, $chosen, $subjects): bool {
            $subject = $row['school_slug'] ?? '';
            if ($school !== '' && $subject !== $school) return false;
            if ($chosen === null) return true;
            foreach ($chosen['suffixes'] as $suffix) if (($row['course_slug'] ?? '') === $subject . '-' . $suffix) return true;
            foreach ($chosen['names'] as $name) if (($row['course_name'] ?? '') === ($subjects[$subject] ?? '') . ' ' . $name) return true;
            return false;
        }));
    }

    public static function searchRows(array $rows, string $query, int $page): array
    {
        $query = self::normalize($query);
        $matches = [];
        if ($query !== '') {
            $tokens = explode(' ', $query);
            foreach ($rows as $position => $row) {
                if (empty($row['to_publish']) || empty($row['course_id'])) continue;
                $title = self::normalize((string) $row['name']);
                $text = $title . ' ' . self::normalize(strip_tags((string) ($row['summary'] ?? '')));
                foreach ($tokens as $token) {
                    if (!str_contains($text, $token)) continue 2;
                }
                $titleOnly = true;
                foreach ($tokens as $token) {
                    if (!str_contains($title, $token)) $titleOnly = false;
                }
                $rank = $title === $query ? 0 : (str_contains($title, $query) ? 1 : ($titleOnly ? 2 : 3));
                $matches[] = ['rank'=>$rank, 'position'=>$position, 'row'=>$row];
            }
        }
        usort($matches, static fn(array $a, array $b): int => [$a['rank'], $a['position']] <=> [$b['rank'], $b['position']]);
        $total = count($matches);
        return [
            'items'=>array_map(static fn(array $match): array => self::item($match['row']), array_slice($matches, ($page - 1) * self::PAGE_SIZE, self::PAGE_SIZE)),
            'page'=>$page, 'page_size'=>self::PAGE_SIZE, 'total'=>$total,
            'has_more'=>$page * self::PAGE_SIZE < $total,
        ];
    }

    public static function item(array $row): array
    {
        static $artwork;
        $artwork ??= require __DIR__ . '/../../elearning/journeys/lesson-artwork.php';
        $reviewed = $artwork[(int) $row['id']] ?? null;
        $image = $row['image_url'] ?? '';
        if (!$image && $reviewed && $reviewed['name'] === $row['name']) $image = $reviewed['image_url'];
        return array_merge(self::context($row), [
            'id'=>(int) $row['id'], 'name'=>(string) $row['name'],
            'summary'=>strip_tags((string) ($row['summary'] ?? '')),
            'course_id'=>(int) $row['course_id'], 'course_name'=>(string) ($row['course_name'] ?? ''),
            'school_name'=>(string) ($row['school_name'] ?? ''), 'href'=>elearning_lesson_href($row),
            'image_url'=>$image ?: ($row['fallback_image_url'] ?? null),
        ]);
    }

    /** Exact registry matching keeps browse labels independent of account preferences. */
    public static function context(array $row): array
    {
        $subjects = ['taqs'=>'طقس', 'al7an'=>'ألحان', 'coptic'=>'قبطي'];
        $subject = $row['school_slug'] ?? array_search($row['school_name'] ?? '', $subjects, true);
        if (!isset($subjects[$subject ?: ''])) $subject = '';
        $stages = require __DIR__ . '/../../elearning/journeys/learning-stages.php';
        foreach ($stages as $stage) {
            $slugs = array_map(static fn($suffix)=>$subject . '-' . $suffix, $stage['suffixes']);
            $names = array_map(static fn($name)=>($subjects[$subject] ?? '') . ' ' . $name, $stage['names']);
            if (in_array($row['course_slug'] ?? '', $slugs, true) || in_array($row['course_name'] ?? '', $names, true)) {
                return ['school_key'=>$subject, 'stage_key'=>$stage['key'], 'stage_label'=>$stage['label'], 'level_label'=>$stage['level_label'], 'short_level_label'=>$stage['short_level_label']];
            }
        }
        return ['school_key'=>$subject, 'stage_key'=>null, 'stage_label'=>'', 'level_label'=>'', 'short_level_label'=>''];
    }
}
