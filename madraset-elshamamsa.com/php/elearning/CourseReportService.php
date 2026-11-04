<?php
require_once __DIR__.'/ClassReportService.php';

/** Account-owned submissions, independent of any annual roster association. */
final class CourseReportService
{
    private StaffAuthorization $auth;
    public function __construct(private object $courses,private object $reports) { $this->auth=new StaffAuthorization($courses); }
    private function scope(int $actor,int $course,int $quiz,?int $year,?int $class): array
    {
        $this->auth->courseAccess($actor,$course);
        // Course enrollment and annual class admission remain separate populations.
        // Teachers must nevertheless select an assigned class and its year for private results.
        if ($this->auth->role($actor)==='teacher' || $class!==null) {
            if ($class===null) throw new QuizException('Assigned class required',403);
            $this->auth->classAccess($actor,$class);
            $classYear=$this->courses->classYear($class)??throw new QuizException('Class not found',404);
            if (!$this->courses->classHasCourse($class,$course)) throw new QuizException('Class does not include course',404);
            $classAcademicYear=(int)$classYear['academic_year_id'];
            if ($year!==null && $year!==$classAcademicYear) throw new QuizException('Year not found',404);
            $year=$classAcademicYear;
        }
        $definition=$this->courses->course($course)??throw new QuizException('Course not found',404);
        $questionnaire=$this->reports->quiz($course,$quiz)??throw new QuizException('Quiz not found',404);
        $dates=$year===null?null:($this->courses->academicYear($year)??throw new QuizException('Year not found',404));
        return [$definition,$questionnaire,$dates];
    }
    private static function label(array $course,array $quiz,?array $year): array
    {
        return ['course_id'=>(int)$course['id'],'course_name'=>$course['name'],'quiz_id'=>(int)$quiz['id'],
            'lesson_id'=>(int)$quiz['lesson_id'],'lesson_name'=>$quiz['available']?$quiz['lesson_name']:'اختبار سابق',
            'quiz_title'=>$quiz['available']?$quiz['title']:'هذا الاختبار غير متاح الآن','available'=>(bool)$quiz['available'],
            'academic_year_id'=>$year===null?null:(int)$year['id'],'year_label'=>$year['label']??'كل الوقت',
            'starts_on'=>$year['starts_on']??null,'ends_before'=>$year['ends_before']??null,'timezone'=>'Africa/Cairo'];
    }
    public function lessons(int $actor,int $course): array
    {
        $this->auth->courseAccess($actor,$course);
        if (!$this->courses->course($course)) throw new QuizException('Course not found',404);
        return ['items'=>$this->reports->lessons($course)];
    }
    public function report(int $actor,int $course,int $quiz,?int $year,int $offset,?int $class=null): array
    {
        return $this->reports->snapshot(function () use ($actor,$course,$quiz,$year,$offset,$class) {
            [$definition,$questionnaire,$dates]=$this->scope($actor,$course,$quiz,$year,$class);
            $rows=$this->reports->rows($course,$quiz,$dates,$offset,51);
            return ['scope'=>self::label($definition,$questionnaire,$dates),
                'totals'=>array_map('intval',$this->reports->totals($course,$quiz,$dates)),
                'items'=>array_map([self::class,'row'],array_slice($rows,0,50)),
                'next_offset'=>count($rows)>50?$offset+50:null];
        });
    }
    public static function row(array $r): array
    {
        return ['account_id'=>(int)$r['account_id'],'name'=>$r['name'],'first_score'=>(float)$r['first_score'],
            'best_score'=>(float)$r['best_score'],'scope_attempts'=>(int)$r['scope_count'],
            'last_submission'=>QuizAttemptEvidence::date($r['last_at']),
            'lifetime_attempts_used'=>(int)$r['lifetime_count'],
            'attempts_remaining'=>max(0,QuizService::MAX_ATTEMPTS-(int)$r['lifetime_count'])];
    }
    public function student(int $actor,int $course,int $quiz,?int $year,int $account,?int $attempt,?int $class=null): array
    {
        return $this->reports->snapshot(function () use ($actor,$course,$quiz,$year,$account,$attempt,$class) {
            [$definition,$questionnaire,$dates]=$this->scope($actor,$course,$quiz,$year,$class);
            $student=$this->reports->participant($course,$quiz,$account,$dates)??throw new QuizException('Student not found',404);
            $student['account_id']=(int)$student['account_id'];
            $result=['scope'=>self::label($definition,$questionnaire,$dates),'student'=>$student];
            if ($attempt===null) $result['items']=array_map([QuizAttemptEvidence::class,'metadata'],$this->reports->attempts($course,$account,$quiz,$dates));
            else {
                $saved=$this->reports->evidence($course,$account,$quiz,$attempt,$dates)??throw new QuizException('Attempt not found',404);
                $result['attempt']=QuizAttemptEvidence::project($saved);
            }
            return $result;
        });
    }
    public function questions(int $actor,int $course,int $quiz,?int $year,?int $class=null): array
    {
        return $this->reports->snapshot(function () use ($actor,$course,$quiz,$year,$class) {
            [$definition,$questionnaire,$dates]=$this->scope($actor,$course,$quiz,$year,$class);
            return ['scope'=>self::label($definition,$questionnaire,$dates),'basis'=>'first_attempt_per_submitting_account']
                +ClassReportService::summarize($this->reports->firstEvidence($course,$quiz,$dates));
        });
    }
}
