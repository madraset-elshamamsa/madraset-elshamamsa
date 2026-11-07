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
    public function gradebook(int $course,int $class,?int $quiz,array $year,string $search,string $admission,int $offset,string $scoreBasis): array
    {
        // An explicit course-validated quiz retains the historical report behavior.
        $publication='q.is_published=1 AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW())';
        $available=$quiz===null?$publication:'1=1';
        $columnArgs=[$course];
        $columnFilter='';
        if ($quiz!==null) { $columnFilter=' AND q.id=?'; $columnArgs[]=$quiz; }
        $columns=$this->query('SELECT q.id quiz_id,l.id lesson_id,l.name lesson_name,q.title,('.$publication.') available FROM el_quizzes q JOIN el_lessons l ON l.id=q.lesson_id WHERE l.course_id=? AND '.$available.$columnFilter.' ORDER BY l.sort_order,l.id,q.id',$columnArgs)->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as &$column) {
            $column['quiz_id']=(int)$column['quiz_id']; $column['lesson_id']=(int)$column['lesson_id'];
            if (!$column['available']) { $column['lesson_name']='اختبار سابق'; $column['title']='هذا الاختبار غير متاح الآن'; }
            unset($column['available']);
        }
        unset($column);
        // Reuse the enrolled population and its paging contract without per-row score subqueries.
        $result=$this->listing($course,$class,null,$year,$search,$admission,$offset);
        $scores=[]; $averages=[];
        if ($columns!==[]) {
            [$sql,$args]=$this->gradebookScoreQuery($course,$class,$quiz,$year,$search,$admission,$available);
            // Aggregate the complete filtered population, independent of the current page.
            $chosen=$scoreBasis==='first'?'first_score':'best_score';
            $rows=$this->query('SELECT s.quiz_id,AVG(s.'.$chosen.') average,COUNT(*) attempted_students FROM ('.$sql.') s GROUP BY s.quiz_id',$args)->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) $averages[(int)$row['quiz_id']]=['average'=>(float)$row['average'],'attempted_students'=>(int)$row['attempted_students']];
            $accounts=array_column($result['items'],'account_id');
            if ($accounts!==[]) {
                [$pageSql,$pageArgs]=$this->gradebookScoreQuery($course,$class,$quiz,$year,$search,$admission,$available,$accounts);
                foreach ($this->query($pageSql,$pageArgs)->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    $scores[(int)$row['user_id']][(int)$row['quiz_id']]=['quiz_id'=>(int)$row['quiz_id'],'first_score'=>(float)$row['first_score'],'best_score'=>(float)$row['best_score'],'scope_attempts'=>(int)$row['scope_attempts']];
                }
            }
        }
        foreach ($result['items'] as &$row) {
            $row['scores']=[]; $sum=0; $attempted=0;
            foreach ($columns as $column) {
                $id=$column['quiz_id'];
                $score=$scores[(int)$row['account_id']][$id]??['quiz_id'=>$id,'first_score'=>null,'best_score'=>null,'scope_attempts'=>0];
                $row['scores'][]=$score;
                if ($score['scope_attempts']>0) { $sum+=$score[$scoreBasis==='first'?'first_score':'best_score']; $attempted++; }
            }
            $row['average']=$attempted>0?(float)($sum/$attempted):null;
            $row['attempted_count']=$attempted; $row['quiz_count']=count($columns);
        }
        unset($row);
        $lessonAverages=[];
        foreach ($columns as $column) $lessonAverages[]=['quiz_id'=>$column['quiz_id']]+($averages[$column['quiz_id']]??['average'=>null,'attempted_students'=>0]);
        return $result+['columns'=>$columns,'score_basis'=>$scoreBasis,'lesson_averages'=>$lessonAverages];
    }
    /** A single grouped scan per population/page; no student-by-quiz query loop. */
    private function gradebookScoreQuery(int $course,int $class,?int $quiz,array $year,string $search,string $admission,string $available,?array $accounts=null): array
    {
        $sql='SELECT a.user_id,a.quiz_id,COUNT(*) scope_attempts,MAX(a.score_percentage) best_score,MIN(a.id) first_id
            FROM el_course_enrollments e JOIN BasicInfo b ON b.UserID=e.user_id
            JOIN el_quiz_attempts a ON a.user_id=e.user_id JOIN el_quizzes q ON q.id=a.quiz_id JOIN el_lessons l ON l.id=q.lesson_id AND l.course_id=e.course_id
            LEFT JOIN el_class_roster r ON r.account_id=e.user_id AND r.class_year_id=? LEFT JOIN el_class_admission_state st ON st.roster_id=r.id
            WHERE e.course_id=? AND e.active=1 AND '.$available.' AND a.created_at>=? AND a.created_at<?';
        $args=[$class,$course,$year['starts_on'].' 00:00:00',$year['ends_before'].' 00:00:00'];
        if ($quiz!==null) { $sql.=' AND q.id=?'; $args[]=$quiz; }
        if ($search!=='') { $sql.=" AND LOCATE(?,CONCAT_WS(' ',b.FirstName,b.LastName))>0"; $args[]=$search; }
        if ($admission!=='all') $sql.=' AND '.($admission==='admitted'?'':'NOT ').'(r.id IS NOT NULL AND COALESCE(st.active,1)=1)';
        if ($accounts!==null) { $sql.=' AND e.user_id IN ('.implode(',',array_fill(0,count($accounts),'?')).')'; $args=array_merge($args,$accounts); }
        $sql.=' GROUP BY a.user_id,a.quiz_id';
        return ['SELECT grouped.user_id,grouped.quiz_id,grouped.scope_attempts,grouped.best_score,first_attempt.score_percentage first_score FROM ('.$sql.') grouped JOIN el_quiz_attempts first_attempt ON first_attempt.id=grouped.first_id',$args];
    }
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
