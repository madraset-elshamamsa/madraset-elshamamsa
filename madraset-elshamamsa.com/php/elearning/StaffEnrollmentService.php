<?php
require_once __DIR__.'/StaffAuthorization.php';
/** Enrolled accounts only, authorized against both current grants. */
final class StaffEnrollmentService
{
    private StaffAuthorization $auth;
    public function __construct(private object $classes,private object $reports) { $this->auth=new StaffAuthorization($classes); }
    public function report(int $actor,int $course,int $class,?int $quiz,string $search,string $admission,int $offset,string $view='report',string $scoreBasis='best'): array
    {
        if (!in_array($view,['report','gradebook'],true) || !in_array($scoreBasis,['best','first'],true) || $offset<0 || $offset>1000000 || !in_array($admission,['all','admitted','not_admitted'],true) || !preg_match('//u',$search) || strlen($search)>400 || preg_match('/[\x00-\x1f\x7f]/u',$search)) throw new QuizException('Invalid filter',400);
        return $this->reports->snapshot(function () use ($actor,$course,$class,$quiz,$search,$admission,$offset,$view,$scoreBasis) {
            $this->auth->courseAccess($actor,$course); $this->auth->classAccess($actor,$class);
            $definition=$this->classes->course($course)??throw new QuizException('Course not found',404);
            $year=$this->classes->classYear($class)??throw new QuizException('Class not found',404);
            if (!$this->classes->classHasCourse($class,$course)) throw new QuizException('Class does not include course',404);
            $this->reports->ready();
            if ($quiz!==null && !$this->reports->quiz($course,$quiz)) throw new QuizException('Quiz not found',404);
            $result=$view==='gradebook'
                ?$this->reports->gradebook($course,$class,$quiz,$year,trim($search),$admission,$offset,$scoreBasis)
                :$this->reports->listing($course,$class,$quiz,$year,trim($search),$admission,$offset);
            foreach ($result['items'] as &$row) {
                foreach (['account_id','roster_id','revision','scope_attempts','lifetime_attempts_used'] as $key) $row[$key]=$row[$key]===null?null:(int)$row[$key];
                foreach (['first_score','best_score'] as $key) $row[$key]=$row[$key]===null?null:(float)$row[$key];
                $row['admitted']=(bool)$row['admitted']; $row['enrolled']=true;
            }
            unset($row);
            return ['scope'=>['course_id'=>$course,'course_name'=>$definition['name'],'class_year_id'=>$class,'academic_year_id'=>(int)$year['academic_year_id'],'year_label'=>$year['label'],'quiz_id'=>$quiz]]+$result;
        });
    }
}
