<?php
require_once __DIR__ . '/QuizService.php';

/** Session identity is supplied by the endpoint; permissions always come from DB. */
final class StaffAuthorization
{
    public function __construct(private object $repository) {}
    public function role(int $actor): string
    {
        $staff = $this->repository->staff($actor);
        if (!$staff || !(bool)$staff['active'] || !in_array($staff['role'], ['teacher','coordinator'], true)) {
            throw new QuizException('Staff access required', 403);
        }
        return $staff['role'];
    }
    public function coordinator(int $actor): void
    {
        if ($this->role($actor) !== 'coordinator') throw new QuizException('Coordinator access required',403);
    }
    public function classAccess(int $actor, int $class): void
    {
        if ($this->role($actor) !== 'coordinator' && !$this->repository->assigned($actor,$class)) {
            throw new QuizException('Class not found',404);
        }
    }
    public function courseAccess(int $actor, int $course): void
    {
        $role=$this->role($actor);
        $this->repository->requireCourseReporting();
        if ($role !== 'coordinator' && !$this->repository->courseAssigned($actor,$course)) {
            throw new QuizException('Course not found',404);
        }
    }
}
