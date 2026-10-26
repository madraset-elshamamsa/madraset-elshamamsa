<?php
require_once __DIR__ . '/StaffAuthorization.php';

final class ClassRosterService
{
    private StaffAuthorization $auth;
    public function __construct(private object $repository) { $this->auth=new StaffAuthorization($repository); }
    public static function id(mixed $value): int
    {
        if (!is_int($value) || $value<1 || $value>2147483647) throw new QuizException('Invalid identifier',400);
        return $value;
    }
    public static function name(mixed $value): string
    {
        if (!is_string($value) || !preg_match('//u',$value) || preg_match('/[\x00-\x1F\x7F]/u',$value)) throw new QuizException('Invalid name',400);
        $value=trim($value);
        if ($value==='' || preg_match_all('/./us',$value)>200) throw new QuizException('Name must contain 1 to 200 characters',400);
        return $value;
    }
    public static function yearDates(mixed $start,mixed $end): array
    {
        foreach ([$start,$end] as $date) {
            if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date)) throw new QuizException('Invalid year dates',400);
            $parsed=DateTimeImmutable::createFromFormat('!Y-m-d',$date,new DateTimeZone('Africa/Cairo'));
            if (!$parsed || $parsed->format('Y-m-d')!==$date || $date<'2000-01-01' || $date>'2100-12-31') throw new QuizException('Invalid year dates',400);
        }
        if ($start >= $end) throw new QuizException('Year end must follow start',400);
        return [$start,$end];
    }
    public function context(int $actor): array
    {
        $role=$this->auth->role($actor);
        return $this->repository->context($actor,$role)+['course_reporting'=>$this->repository->courseReportingContext($actor,$role)];
    }
    public function roster(int $actor,int $class,int $offset): array
    {
        $this->auth->classAccess($actor,$class);
        if (!$this->repository->classYear($class)) throw new QuizException('Class not found',404);
        $rows=$this->repository->roster($class,$offset,51);
        return ['items'=>array_slice($rows,0,50),'next_offset'=>count($rows)>50?$offset+50:null];
    }
    public function account(int $actor,int $class,int $id): array
    {
        $this->auth->coordinator($actor);
        $this->auth->classAccess($actor,$class);
        if (!$this->repository->classYear($class)) throw new QuizException('Class not found',404);
        return $this->repository->account($id) ?? throw new QuizException('Account not found',404);
    }
    public function mutate(int $actor,string $area,array $input): array
    {
        return $this->repository->transaction(function () use ($actor,$area,$input) {
            $class=isset($input['class_year_id'])?self::id($input['class_year_id']):0;
            $this->repository->lockActor($actor,$class);
            $action=$input['action']??'';
            if ($area==='roster' && in_array($action,['admit','unadmit'],true)) {
                $course=self::id($input['course_id']??null);
                $this->repository->requireCourseReporting();
                $this->repository->lockCourseAssignment($actor,$course);
            }
            if ($area==='roster') $this->auth->classAccess($actor,self::id($class)); else $this->auth->coordinator($actor);
            // Manual account linking remains a coordinator maintenance tool.
            if ($area==='roster' && in_array($action,['add','update'],true)) $this->auth->coordinator($actor);
            $scope=$class?$this->repository->classYear($class,true):null;
            if ($class && !$scope) throw new QuizException('Class not found',404);
            $before=[]; $after=[];
            if ($area==='staff' && $action==='teacher') {
                $user=self::id($input['account_id']??null); $active=$this->boolean($input['active']??null);
                if (!$this->repository->account($user)) throw new QuizException('Account not found',404);
                $before=$this->repository->staff($user)??[];
                $this->repository->setTeacher($user,$active); $after=['account_id'=>$user,'active'=>$active];
            } elseif ($area==='staff' && $action==='assignment') {
                self::id($class); $user=self::id($input['account_id']??null); $active=$this->boolean($input['active']??null);
                // Lock the target teacher to serialize with revocation/provisioning.
                $this->repository->lockActor($user);
                $teacher=$this->repository->staff($user);
                if (!$teacher || $teacher['role']!=='teacher' || ($active && !$teacher['active'])) throw new QuizException('Active teacher required',409);
                $before=['account_id'=>$user,'active'=>$this->repository->assigned($user,$class)];
                $this->repository->setAssignment($user,$class,$active); $after=['account_id'=>$user,'active'=>$active];
            } elseif ($area==='years' && $action==='year') {
                [$start,$end]=self::yearDates($input['starts_on']??null,$input['ends_before']??null);
                $after=['id'=>$this->repository->createYear(self::name($input['label']??null),$start,$end)];
            } elseif ($area==='years' && $action==='class') {
                $class=$this->repository->createClass(self::id($input['academic_year_id']??null),self::name($input['name']??null)); $after=['id'=>$class];
            } elseif ($area==='years' && $action==='course') {
                self::id($class); $course=self::id($input['course_id']??null);
                if (self::id($input['revision']??null)!==(int)$scope['revision']) throw new QuizException('Class changed; reload',409);
                $this->repository->addCourse($class,$course); $after=['course_id'=>$course];
            } elseif ($area==='roster' && $action==='add') {
                $after=['id'=>$this->repository->addEntry($class,self::name($input['name']??null))];
            } elseif ($area==='roster' && in_array($action,['admit','unadmit'],true)) {
                $this->auth->courseAccess($actor,$course);
                $this->repository->requireEnrollments();
                if (!$this->repository->classHasCourse($class,$course,true)) throw new QuizException('Class does not include this course',409);
                $account=self::id($input['account_id']??null);
                if ($action==='admit' && !$this->repository->activeEnrollment($course,$account)) throw new QuizException('Active course enrollment required',409);
                $student=$this->repository->account($account)??throw new QuizException('Account not found',404);
                $name=self::name($student['name']);
                $existing=$this->repository->linkedEntry($class,$account);
                if ($existing) {
                    $before=$this->repository->entry($class,(int)$existing['id'],true);
                    if (self::id($input['roster_id']??null)!==(int)$before['id'] || self::id($input['revision']??null)!==(int)$before['revision']) throw new QuizException('Student changed; reload',409);
                    $id=(int)$before['id'];
                    $this->repository->setAdmission($class,$id,$action==='admit',$actor);
                } else {
                    if ($action==='unadmit') throw new QuizException('Student not found',404);
                    $id=$this->repository->admitEntry($class,$name,$account);
                }
                $after=['id'=>$id,'name'=>$name,'account_id'=>$account,'course_id'=>$course,'admitted'=>$action==='admit'];
            } elseif ($area==='roster' && $action==='update') {
                $id=self::id($input['roster_id']??null); $before=$this->repository->entry($class,$id,true)??throw new QuizException('Student not found',404);
                if (self::id($input['revision']??null)!==(int)$before['revision']) throw new QuizException('Student changed; reload',409);
                if (!array_key_exists('account_id',$input)) throw new QuizException('Account identifier required',400);
                $account=$input['account_id']===null?null:self::id($input['account_id']);
                if ($account!==null && !$this->repository->account($account)) throw new QuizException('Account not found',404);
                $name=self::name($input['name']??null);
                $this->repository->updateEntry($class,$id,$name,$account); $after=['id'=>$id,'name'=>$name,'account_id'=>$account];
            } else { throw new QuizException('Unknown action',400); }
            $this->repository->audit($actor,$area.'.'.$action,$class?:null,$before,$after);
            return ['success'=>true,'result'=>$after];
        });
    }
    private function boolean(mixed $value): bool { if (!is_bool($value)) throw new QuizException('Invalid active state',400); return $value; }
}
