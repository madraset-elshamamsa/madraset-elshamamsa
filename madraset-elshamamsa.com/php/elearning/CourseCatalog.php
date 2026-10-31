<?php
require_once __DIR__ . '/LessonCatalog.php';
final class CourseCatalog
{
    /** Use a published lesson illustration when a course has no dedicated cover. */
    public static function withLessonArtwork(array $courses, array $lessons): array
    {
        $images = [];
        foreach ($lessons as $lesson) {
            if (empty($lesson['to_publish']) || isset($images[$lesson['course_id']])) continue;
            $item = LessonCatalog::item($lesson);
            if ($item['image_url']) $images[$lesson['course_id']] = $item['image_url'];
        }
        foreach ($courses as &$course) {
            if (empty($course['image_url'])) $course['image_url'] = $images[$course['id']] ?? ($course['fallback_image_url'] ?? null);
        }
        unset($course);
        return $courses;
    }

    public static function searchRows(array $rows, string $query, int $page, string $school = '', ?string $stage = null): array
    {
        $rows = LessonCatalog::filterRows($rows, $school, $stage);
        $query = LessonCatalog::normalize($query);
        if ($query !== '') {
            $matches = [];
            $prepared = LocalSearch::prepare($query);
            foreach ($rows as $position => $row) {
                $rank = LocalSearch::scorePrepared(LocalSearch::prepare($row['name']), $prepared, false);
                $text = $row['name'] . ' ' . html_entity_decode(strip_tags($row['summary'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8') . ' ' . ($row['school_name'] ?? '');
                if ($rank === null && LocalSearch::scorePrepared(LocalSearch::prepare($text), $prepared, false) !== null) $rank = 3;
                if ($rank === null) $rank = LocalSearch::scorePrepared(LocalSearch::prepare($row['name']), $prepared);
                if ($rank !== null) $matches[] = ['rank'=>$rank, 'position'=>$position, 'row'=>$row];
            }
            usort($matches, static fn($a, $b)=>[$a['rank'], $a['position']] <=> [$b['rank'], $b['position']]);
            $rows = array_column($matches, 'row');
        }
        $total = count($rows);
        return ['items'=>array_map(static fn($row)=>array_merge(LessonCatalog::context($row), [
            'id'=>(int)$row['id'], 'name'=>$row['name'], 'summary'=>strip_tags($row['summary'] ?? ''),
            'school_name'=>$row['school_name'], 'course_name'=>'', 'published_count'=>(int)$row['published_count'],
            'href'=>'/elearning/Lessons/?course_id=' . (int)$row['id'],
            'image_url'=>$row['image_url'] ?? null,
        ]), array_slice($rows, ($page-1)*20, 20)), 'page'=>$page,'page_size'=>20,'total'=>$total,'has_more'=>$page*20<$total];
    }
}
