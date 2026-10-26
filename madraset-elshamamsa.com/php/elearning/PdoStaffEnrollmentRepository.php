<?php
require_once __DIR__.'/PdoClassReportRepository.php';
final class PdoStaffEnrollmentRepository
{
    public function __construct(private PDO $db) {}
    private function query(string $sql,array $args=[]): PDOStatement { $s=$this->db->prepare($sql); $s->execute($args); return $s; }
    public function snapshot(callable $fn): mixed { return (new PdoClassReportRepository($this->db))->snapshot($fn); }
    public function ready(): void
    {
        try { $this->query('SELECT user_id,course_id,active FROM el_course_enrollments WHERE 1=0'); $this->query('SELECT roster_id,active FROM el_class_admission_state WHERE 1=0'); }
        catch (PDOException $e) { if (in_array((int)($e->errorInfo[1]??0),[1146,1054],true)) throw new QuizException('Course enrollment setup is not available',503); throw $e; }
    }
    public function quiz(int $course,int $quiz): ?array { return $this->query('SELECT q.id FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id WHERE l.course_id=? AND q.id=?',[$course,$quiz])->fetch(PDO::FETCH_ASSOC)?:null; }
    public function listing(int $course,int $class,?int $quiz,array $year,string $search,string $admission,int $offset): array
    {
        $from=' FROM el_course_enrollments e JOIN BasicInfo b ON b.UserID=e.user_id LEFT JOIN el_class_roster r ON r.account_id=e.user_id AND r.class_year_id=? LEFT JOIN el_class_admission_state st ON st.roster_id=r.id WHERE e.course_id=? AND e.active=1';
        $active='(r.id IS NOT NULL AND COALESCE(st.active,1)=1)';
        $totals=$this->query('SELECT COUNT(*) enrolled,COALESCE(SUM('.$active.'),0) admitted,COALESCE(SUM(NOT '.$active.'),0) not_admitted'.$from,[$class,$course])->fetch(PDO::FETCH_ASSOC);
        $args=[$class,$course];
        if ($search!=='') { $from.=" AND LOCATE(?,CONCAT_WS(' ',b.FirstName,b.LastName))>0"; $args[]=$search; }
        if ($admission!=='all') $from.=' AND '.($admission==='admitted'?$active:'NOT '.$active);
        $totals['filtered']=(int)$this->query('SELECT COUNT(*)'.$from,$args)->fetchColumn();
        $score='NULL first_score,NULL best_score,0 scope_attempts,NULL lifetime_attempts_used'; $scoreArgs=[];
        if ($quiz!==null) {
            $filter='a.user_id=e.user_id AND a.quiz_id=? AND a.created_at>=? AND a.created_at<?';
            $dates=[$quiz,$year['starts_on'].' 00:00:00',$year['ends_before'].' 00:00:00'];
            $score='(SELECT a.score_percentage FROM el_quiz_attempts a WHERE '.$filter.' ORDER BY a.id LIMIT 1) first_score,(SELECT MAX(a.score_percentage) FROM el_quiz_attempts a WHERE '.$filter.') best_score,(SELECT COUNT(*) FROM el_quiz_attempts a WHERE '.$filter.') scope_attempts,(SELECT COUNT(*) FROM el_quiz_attempts a WHERE a.user_id=e.user_id AND a.quiz_id=?) lifetime_attempts_used';
            $scoreArgs=array_merge($dates,$dates,$dates,[$quiz]);
        }
        $rows=$this->query("SELECT e.user_id account_id,TRIM(CONCAT_WS(' ',b.FirstName,b.LastName)) name,r.id roster_id,r.revision,".$active.' admitted,'.$score.$from.' ORDER BY b.FirstName,b.LastName,e.user_id LIMIT 51 OFFSET '.(int)$offset,array_merge($scoreArgs,$args))->fetchAll(PDO::FETCH_ASSOC);
        return ['totals'=>array_map('intval',$totals),'items'=>array_slice($rows,0,50),'next_offset'=>count($rows)>50?$offset+50:null];
    }
}
