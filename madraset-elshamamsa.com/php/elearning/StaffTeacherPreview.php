<?php
require_once __DIR__.'/StaffAuthorization.php';

/** Request-local read identity only; never modifies the authenticated session. */
final class StaffTeacherPreview
{
    public const ROUTES=['staff_context','staff_enrollments','course_report','course_student','course_questions','class_report','class_student','class_questions'];
    public function __construct(private object $repository) {}

    public function resolve(int $actor,string $method,string $route,array $query,array $input=[]): array
    {
        $auth=new StaffAuthorization($this->repository);
        $auth->role($actor);
        if (array_key_exists('view_as_teacher',$input)) throw new QuizException('Teacher preview must use a GET query',403);
        if (!array_key_exists('view_as_teacher',$query)) return ['actor'=>$actor,'preview'=>null];
        if ($method!=='GET' || !in_array($route,self::ROUTES,true)) throw new QuizException('Teacher preview is read-only on supported reports',403);
        $auth->coordinator($actor);
        $value=$query['view_as_teacher'];
        if (!is_string($value) || !preg_match('/^[1-9][0-9]*$/D',$value) || strlen($value)>10 || (int)$value>2147483647) throw new QuizException('Invalid teacher identifier',400);
        $teacher=(int)$value;
        $staff=$this->repository->staff($teacher);
        if (!$staff || !(bool)$staff['active'] || $staff['role']!=='teacher') throw new QuizException('Teacher not found',404);
        $account=$this->repository->account($teacher);
        if (!$account) throw new QuizException('Teacher not found',404);
        $name=trim($account['name']);
        return ['actor'=>$teacher,'preview'=>['actor_role'=>'coordinator','teacher_id'=>$teacher,
            'teacher_name'=>$name!==''?$name:'#'.$teacher,'read_only'=>true]];
    }
}
