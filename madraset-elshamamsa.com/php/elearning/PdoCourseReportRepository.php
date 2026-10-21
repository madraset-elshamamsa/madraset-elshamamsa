<?php
require_once __DIR__.'/PdoClassReportRepository.php';

final class PdoCourseReportRepository
{
    public function __construct(private PDO $db) {}
    private function query(string $sql,array $args=[]): PDOStatement { $s=$this->db->prepare($sql); $s->execute($args); return $s; }
    public function snapshot(callable $fn): mixed { return (new PdoClassReportRepository($this->db))->snapshot($fn); }
    /** a is always the canonical attempt alias; values remain bound parameters. */
    private function dates(?array $year,array &$args): string
    {
        if ($year===null) return '';
        $args[]=$year['starts_on'].' 00:00:00'; $args[]=$year['ends_before'].' 00:00:00';
        return ' AND a.created_at>=? AND a.created_at<?';
    }
    private const AVAILABLE='(q.is_published=1 AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW()))';
    private const NAME="COALESCE(NULLIF(TRIM(CONCAT(COALESCE(b.FirstName,''),' ',COALESCE(b.LastName,''))),''),'حساب سابق')";
    public function quiz(int $course,int $quiz): ?array
    {
        return $this->query('SELECT q.id,q.title,l.id AS lesson_id,l.name AS lesson_name,'.self::AVAILABLE.' AS available
            FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id WHERE l.course_id=? AND q.id=?',[$course,$quiz])->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function lessons(int $course): array
    {
        $rows=$this->query('SELECT q.id AS quiz_id,l.id AS lesson_id,l.name,q.title,'.self::AVAILABLE.' AS available
            FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id WHERE l.course_id=? ORDER BY l.sort_order,l.id,q.id',[$course])->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$r) if (!$r['available']) { $r['name']='اختبار سابق'; $r['title']='هذا الاختبار غير متاح الآن'; }
        return $rows;
    }
    public function rows(int $course,int $quiz,?array $year,int $offset,int $limit): array
    {
        $args=[$course,$quiz]; $dates=$this->dates($year,$args);
        return $this->query('SELECT s.user_id AS account_id,'.self::NAME.' AS name,s.scope_count,s.best_score,
            (SELECT a.score_percentage FROM el_quiz_attempts a WHERE a.id=s.first_id) AS first_score,
            (SELECT a.created_at FROM el_quiz_attempts a WHERE a.id=s.last_id) AS last_at,
            (SELECT COUNT(*) FROM el_quiz_attempts a WHERE a.user_id=s.user_id AND a.quiz_id=s.quiz_id) AS lifetime_count
            FROM (SELECT a.user_id,a.quiz_id,COUNT(*) AS scope_count,MAX(a.score_percentage) AS best_score,MIN(a.id) AS first_id,MAX(a.id) AS last_id
                FROM el_quiz_attempts a JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
                WHERE l.course_id=? AND a.quiz_id=?'.$dates.' GROUP BY a.user_id,a.quiz_id) s
            LEFT JOIN BasicInfo b ON b.UserID=s.user_id ORDER BY s.user_id LIMIT '.(int)$limit.' OFFSET '.(int)$offset,$args)->fetchAll(PDO::FETCH_ASSOC);
    }
    public function totals(int $course,int $quiz,?array $year): array
    {
        $args=[$course,$quiz]; $dates=$this->dates($year,$args);
        return $this->query('SELECT COUNT(DISTINCT a.user_id) AS submitted,COUNT(*) AS attempts
            FROM el_quiz_attempts a JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
            WHERE l.course_id=? AND a.quiz_id=?'.$dates,$args)->fetch(PDO::FETCH_ASSOC);
    }
    public function participant(int $course,int $quiz,int $account,?array $year): ?array
    {
        $args=[$course,$quiz,$account]; $dates=$this->dates($year,$args);
        return $this->query('SELECT a.user_id AS account_id,'.self::NAME.' AS name FROM el_quiz_attempts a
            JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id LEFT JOIN BasicInfo b ON b.UserID=a.user_id
            WHERE l.course_id=? AND a.quiz_id=? AND a.user_id=?'.$dates.' ORDER BY a.id LIMIT 1',$args)->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function attempts(int $course,int $account,int $quiz,?array $year): array
    {
        $args=[$course,$account,$quiz]; $dates=$this->dates($year,$args);
        $rows=$this->query('SELECT a.id,a.quiz_id,a.score_percentage,a.passed,a.created_at,a.quiz_version
            FROM el_quiz_attempts a JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
            WHERE l.course_id=? AND a.user_id=? AND a.quiz_id=?'.$dates.' ORDER BY a.id LIMIT 101',$args)->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows)>100) throw new QuizException('Too many historical attempts for detail view',503);
        return $rows;
    }
    public function evidence(int $course,int $account,int $quiz,int $attempt,?array $year): ?array
    {
        $args=[$course,$account,$quiz,$attempt]; $dates=$this->dates($year,$args);
        return $this->query('SELECT a.id,a.quiz_id,a.score_percentage,a.passed,a.created_at,a.quiz_version,a.definition_json,a.feedback_json,'.self::AVAILABLE.' AS available
            FROM el_quiz_attempts a JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
            WHERE l.course_id=? AND a.user_id=? AND a.quiz_id=? AND a.id=?'.$dates,$args)->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function firstEvidence(int $course,int $quiz,?array $year): array
    {
        $args=[$course,$quiz]; $dates=$this->dates($year,$args);
        $rows=$this->query('SELECT a.id,a.quiz_id,a.score_percentage,a.passed,a.created_at,a.quiz_version,a.definition_json,a.feedback_json,'.self::AVAILABLE.' AS available
            FROM (SELECT MIN(a.id) AS first_id FROM el_quiz_attempts a
                JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
                WHERE l.course_id=? AND a.quiz_id=?'.$dates.' GROUP BY a.user_id) firsts
            JOIN el_quiz_attempts a ON a.id=firsts.first_id JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
            ORDER BY a.id LIMIT 5001',$args)->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows)>5000) throw new QuizException('Too many students for question summary',503);
        return $rows;
    }
}
