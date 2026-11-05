<?php
require_once __DIR__ . '/StaffAuthorization.php';
require_once __DIR__ . '/QuizAttemptEvidence.php';

final class ClassReportService
{
    private StaffAuthorization $auth;
    public function __construct(private object $classes,private object $reports) { $this->auth=new StaffAuthorization($classes); }
    private function scope(int $actor,int $class,int $quiz): array
    {
        $this->auth->classAccess($actor,$class);
        $year=$this->classes->classYear($class)??throw new QuizException('Class not found',404);
        $definition=$this->reports->quiz($class,$quiz)??throw new QuizException('Quiz not found',404);
        return [$year,$definition];
    }
    private static function scopeLabel(array $year,array $quiz): array
    {
        return ['class_year_id'=>(int)$year['id'],'class_name'=>$year['name'],'year_label'=>$year['label'],
            'starts_on'=>$year['starts_on'],'ends_before'=>$year['ends_before'],'timezone'=>'Africa/Cairo',
            'quiz_id'=>(int)$quiz['id'],'lesson_name'=>$quiz['available']?$quiz['lesson_name']:'اختبار سابق',
            'quiz_title'=>$quiz['available']?$quiz['title']:'هذا الاختبار غير متاح الآن','available'=>(bool)$quiz['available']];
    }
    public function lessons(int $actor,int $class): array
    {
        $this->auth->classAccess($actor,$class);
        if (!$this->classes->classYear($class)) throw new QuizException('Class not found',404);
        return ['items'=>$this->reports->lessons($class)];
    }
    public function report(int $actor,int $class,int $quiz,int $offset): array
    {
        return $this->reports->snapshot(function () use ($actor,$class,$quiz,$offset) {
            [$year,$definition]=$this->scope($actor,$class,$quiz);
            $rows=$this->reports->rows($class,$quiz,$year,$offset,51);
            $totals=array_map('intval',$this->reports->totals($class,$quiz,$year));
            $totals['not_submitted']=$totals['roster_total']-$totals['unlinked']-$totals['submitted'];
            return ['scope'=>self::scopeLabel($year,$definition),'totals'=>$totals,
                'items'=>array_map([self::class,'row'],array_slice($rows,0,50)),'next_offset'=>count($rows)>50?$offset+50:null];
        });
    }
    public static function row(array $r): array
    {
        $linked=$r['account_id']!==null; $count=(int)$r['year_count'];
        return ['roster_id'=>(int)$r['id'],'name'=>$r['name'],'account_id'=>$linked?(int)$r['account_id']:null,
            'status'=>!$linked?'unlinked':($count?'submitted':'not_submitted'),
            'first_score'=>$r['first_score']===null?null:(float)$r['first_score'],'best_score'=>$r['best_score']===null?null:(float)$r['best_score'],
            'year_attempts'=>$count,'last_submission'=>QuizAttemptEvidence::date($r['last_at']),
            'lifetime_attempts_used'=>$linked?(int)$r['lifetime_count']:null,
            'attempts_remaining'=>$linked?max(0,QuizService::MAX_ATTEMPTS-(int)$r['lifetime_count']):null];
    }
    public function student(int $actor,int $class,int $quiz,int $roster,?int $attempt): array
    {
        return $this->reports->snapshot(function () use ($actor,$class,$quiz,$roster,$attempt) {
            [$year,$definition]=$this->scope($actor,$class,$quiz);
            $entry=$this->classes->entry($class,$roster)??throw new QuizException('Student not found',404);
            if (isset($entry['admitted']) && !(bool)$entry['admitted']) throw new QuizException('Student not found',404);
            if ($entry['account_id']===null) throw new QuizException('Student account not linked',404);
            $account=(int)$entry['account_id'];
            $result=['scope'=>self::scopeLabel($year,$definition),'student'=>['roster_id'=>$roster,'name'=>$entry['name'],'account_id'=>$account]];
            if ($attempt!==null) {
                $row=$this->reports->evidence($account,$quiz,$attempt,$year)??throw new QuizException('Attempt not found',404);
                $result['attempt']=QuizAttemptEvidence::project($row);
            } else $result['items']=array_map([QuizAttemptEvidence::class,'metadata'],$this->reports->attempts($account,$quiz,$year));
            return $result;
        });
    }
    public function questions(int $actor,int $class,int $quiz): array
    {
        return $this->reports->snapshot(function () use ($actor,$class,$quiz) {
            [$year,$definition]=$this->scope($actor,$class,$quiz);
            $summary=self::summarize($this->reports->firstEvidence($class,$quiz,$year));
            return ['scope'=>self::scopeLabel($year,$definition),'basis'=>'first_attempt_per_linked_student']+$summary;
        });
    }
    public static function summarize(array $rows): array
    {
        $groups=[]; $missing=0;
        foreach ($rows as $row) {
            $evidence=QuizAttemptEvidence::project($row);
            if (!$evidence['feedback_available']) { $missing++; continue; }
            // Include the saved correct key/explanations in the fingerprint as well as question text.
            $definition=json_decode($row['definition_json'],true,64,JSON_THROW_ON_ERROR);
            $key=(string)$row['quiz_version'].':'.hash('sha256',json_encode($definition,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
            if (($evidence['type']??'')==='crossword') {
                if (!isset($groups[$key])) $groups[$key]=['type'=>'crossword','quiz_version'=>$evidence['quiz_version'],
                    'definition_fingerprint'=>substr($key,strpos($key,':')+1),'students'=>0,'questions'=>[],'words'=>[]];
                $groups[$key]['students']++;
                foreach ($evidence['feedback'] as $word) {
                    $id=$word['word_id'];
                    if (!isset($groups[$key]['words'][$id])) $groups[$key]['words'][$id]=[
                        'word_id'=>$id,'clue'=>$word['clue'],'expected'=>$word['expected'],'correct'=>0,'denominator'=>0];
                    if ($word['scored']) { $groups[$key]['words'][$id]['denominator']++; $groups[$key]['words'][$id]['correct']+=$word['correct']?1:0; }
                }
                continue;
            }
            if (!isset($groups[$key])) {
                $questions=[];
                foreach ($evidence['questions'] as $q) $questions[$q['id']]=[
                    'question_id'=>$q['id'],'prompt'=>$q['prompt'],'media'=>$q['media']??null,'denominator'=>0,'correct'=>0,
                    'answers'=>array_map(static fn($a)=>$a+['selected_count'=>0],$q['answers'])];
                $groups[$key]=['quiz_version'=>$evidence['quiz_version'],'definition_fingerprint'=>substr($key,strpos($key,':')+1),'students'=>0,'questions'=>$questions];
            }
            $groups[$key]['students']++;
            foreach ($evidence['questions'] as $q) {
                $target=&$groups[$key]['questions'][$q['id']]; $target['denominator']++; $target['correct']+=$q['correct']?1:0;
                foreach ($target['answers'] as &$answer) if ($answer['id']===$q['selected_answer_id']) $answer['selected_count']++;
                unset($answer,$target);
            }
        }
        foreach ($groups as &$group) { $group['questions']=array_values($group['questions']); if (isset($group['words'])) $group['words']=array_values($group['words']); }
        return ['submitted_students'=>count($rows),'evidence_unavailable'=>$missing,'groups'=>array_values($groups)];
    }
}
