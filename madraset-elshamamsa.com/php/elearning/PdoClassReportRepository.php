<?php
require_once __DIR__ . '/PdoClassRepository.php';

final class PdoClassReportRepository
{
    public function __construct(private PDO $db) {}
    private function query(string $sql,array $args=[]): PDOStatement { $s=$this->db->prepare($sql); $s->execute($args); return $s; }
    public function snapshot(callable $fn): mixed
    {
        $this->db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        $this->db->beginTransaction();
        try { $result=$fn(); $this->db->commit(); return $result; }
        catch (Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
    public function quiz(int $class,int $quiz): ?array
    {
        return $this->query('SELECT q.id,q.title,l.id AS lesson_id,l.name AS lesson_name,
            (q.is_published=1 AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())) AS available
            FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id JOIN el_class_year_courses cc ON cc.course_id=l.course_id
            WHERE cc.class_year_id=? AND q.id=?',[$class,$quiz])->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function lessons(int $class): array
    {
        $rows=$this->query('SELECT q.id AS quiz_id,l.id AS lesson_id,l.name,q.title,
            (q.is_published=1 AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())) AS available
            FROM el_class_year_courses cc JOIN el_lessons l ON l.course_id=cc.course_id JOIN el_quizzes q ON q.lesson_id=l.id
            WHERE cc.class_year_id=? ORDER BY l.sort_order,l.id,q.id',[$class])->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$row) if (!$row['available']) { $row['name']='اختبار سابق'; $row['title']='هذا الاختبار غير متاح الآن'; }
        return $rows;
    }
    public function rows(int $class,int $quiz,array $year,int $offset,int $limit): array
    {
        return $this->query('SELECT r.id,r.name,r.account_id,COALESCE(s.year_count,0) AS year_count,
            s.best_score,(SELECT a.score_percentage FROM el_quiz_attempts a WHERE a.id=s.first_id) AS first_score,
            (SELECT a.created_at FROM el_quiz_attempts a WHERE a.id=s.last_id) AS last_at,
            (SELECT COUNT(*) FROM el_quiz_attempts a WHERE a.user_id=r.account_id AND a.quiz_id=?) AS lifetime_count
            FROM el_class_roster r LEFT JOIN (
                SELECT a.user_id,COUNT(*) AS year_count,MAX(a.score_percentage) AS best_score,MIN(a.id) AS first_id,MAX(a.id) AS last_id
                FROM el_quiz_attempts a JOIN el_class_roster rr ON rr.account_id=a.user_id AND rr.class_year_id=?
                WHERE a.quiz_id=? AND a.created_at>=? AND a.created_at<? GROUP BY a.user_id
            ) s ON s.user_id=r.account_id WHERE r.class_year_id=? AND NOT EXISTS (SELECT 1 FROM el_class_admission_state st WHERE st.roster_id=r.id AND st.active=0) ORDER BY r.id LIMIT '.(int)$limit.' OFFSET '.(int)$offset,
            [$quiz,$class,$quiz,$year['starts_on'].' 00:00:00',$year['ends_before'].' 00:00:00',$class])->fetchAll(PDO::FETCH_ASSOC);
    }
    public function totals(int $class,int $quiz,array $year): array
    {
        return $this->query('SELECT COUNT(*) AS roster_total,SUM(r.account_id IS NULL) AS unlinked,
            SUM(r.account_id IS NOT NULL AND EXISTS (SELECT 1 FROM el_quiz_attempts a WHERE a.user_id=r.account_id AND a.quiz_id=? AND a.created_at>=? AND a.created_at<?)) AS submitted
            FROM el_class_roster r WHERE r.class_year_id=? AND NOT EXISTS (SELECT 1 FROM el_class_admission_state st WHERE st.roster_id=r.id AND st.active=0)',[$quiz,$year['starts_on'].' 00:00:00',$year['ends_before'].' 00:00:00',$class])->fetch(PDO::FETCH_ASSOC);
    }
    public function attempts(int $account,int $quiz,array $year): array
    {
        // Legacy accounts may have >3 recorded attempts; bound the response.
        $rows=$this->query('SELECT id,quiz_id,score_percentage,passed,created_at,quiz_version FROM el_quiz_attempts
            WHERE user_id=? AND quiz_id=? AND created_at>=? AND created_at<? ORDER BY id LIMIT 101',[$account,$quiz,$year['starts_on'].' 00:00:00',$year['ends_before'].' 00:00:00'])->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows)>100) throw new QuizException('Too many historical attempts for detail view',503);
        return $rows;
    }
    public function evidence(int $account,int $quiz,int $attempt,array $year): ?array
    {
        return $this->query('SELECT a.id,a.quiz_id,a.score_percentage,a.passed,a.created_at,a.quiz_version,a.definition_json,a.feedback_json,
            (q.is_published=1 AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())) AS available
            FROM el_quiz_attempts a JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
            WHERE a.user_id=? AND a.quiz_id=? AND a.id=? AND a.created_at>=? AND a.created_at<?',[$account,$quiz,$attempt,$year['starts_on'].' 00:00:00',$year['ends_before'].' 00:00:00'])->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    public function firstEvidence(int $class,int $quiz,array $year): array
    {
        $rows=$this->query('SELECT a.id,a.quiz_id,a.score_percentage,a.passed,a.created_at,a.quiz_version,a.definition_json,a.feedback_json,
            (q.is_published=1 AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())) AS available
            FROM (SELECT MIN(a.id) AS first_id FROM el_class_roster r JOIN el_quiz_attempts a ON a.user_id=r.account_id
                WHERE r.class_year_id=? AND NOT EXISTS (SELECT 1 FROM el_class_admission_state st WHERE st.roster_id=r.id AND st.active=0) AND a.quiz_id=? AND a.created_at>=? AND a.created_at<? GROUP BY r.id) firsts
            JOIN el_quiz_attempts a ON a.id=firsts.first_id JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id
            ORDER BY a.id LIMIT 5001',[$class,$quiz,$year['starts_on'].' 00:00:00',$year['ends_before'].' 00:00:00'])->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows)>5000) throw new QuizException('Class too large for question summary',503);
        return $rows;
    }
}
