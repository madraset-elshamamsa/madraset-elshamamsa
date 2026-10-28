<?php
require_once __DIR__.'/ClassRosterService.php';

/** Course grants never change the authenticated actor or the target's role. */
final class CourseStaffService
{
    public function __construct(private object $repository) {}
    public function account(int $actor,int $account): array
    {
        (new StaffAuthorization($this->repository))->coordinator($actor);
        ClassRosterService::id($account);
        return ['account'=>$this->repository->account($account)??throw new QuizException('Account not found',404)];
    }
    public function mutate(int $actor,array $input): array
    {
        $auth=new StaffAuthorization($this->repository);
        $auth->coordinator($actor);
        $account=ClassRosterService::id($input['account_id']??null);
        $course=ClassRosterService::id($input['course_id']??null);
        if (!is_bool($input['active']??null)) throw new QuizException('Invalid active state',400);
        $active=$input['active'];
        $this->repository->requireCourseReporting();
        return $this->repository->transaction(function () use ($actor,$account,$course,$active,$auth) {
            $this->repository->lockActor($actor);
            $auth->coordinator($actor);
            $this->repository->lockActor($account);
            $teacher=$this->repository->staff($account);
            if (!$teacher || $teacher['role']!=='teacher' || ($active && !(bool)$teacher['active'])) {
                throw new QuizException('Active teacher required; coordinator role is preserved',409);
            }
            if (!$this->repository->course($course)) throw new QuizException('Course not found',404);
            $this->repository->lockCourseAssignment($account,$course);
            $before=['account_id'=>$account,'course_id'=>$course,'active'=>$this->repository->courseAssigned($account,$course)];
            $this->repository->setCourseAssignment($account,$course,$active);
            $after=['account_id'=>$account,'course_id'=>$course,'active'=>$active];
            $this->repository->audit($actor,'staff.course',null,$before,$after);
            return ['success'=>true,'result'=>$after];
        });
    }
}
