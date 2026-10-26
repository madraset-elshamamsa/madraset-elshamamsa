<?php
declare(strict_types=1);

final class CourseEnrollmentException extends RuntimeException {}

final class CourseEnrollmentService
{
    public function __construct(private object $repository) {}

    public function memberships(int $userId, ?int $courseId = null): array
    {
        if ($userId < 1) throw new CourseEnrollmentException('Unauthorized', 401);
        if ($courseId !== null && $courseId < 1) throw new CourseEnrollmentException('Invalid course_id', 400);
        $rows = $this->repository->memberships($userId, $courseId);
        $items = array_map(static fn(array $row): array => [
            'course_id' => (int) $row['course_id'],
            'enrolled' => (int) $row['active'] === 1,
            'joined_at' => $row['enrolled_at'],
        ], $rows);
        if ($courseId !== null && !$items) {
            $items[] = ['course_id'=>$courseId, 'enrolled'=>false, 'joined_at'=>null];
        }
        return ['available'=>true, 'items'=>$items];
    }

    public function change(int $userId, int $courseId, string $action): array
    {
        if ($userId < 1) throw new CourseEnrollmentException('Unauthorized', 401);
        if (!in_array($action, ['join', 'leave'], true)) throw new CourseEnrollmentException('Invalid action', 400);
        return $this->repository->transaction(function () use ($userId, $courseId, $action): array {
            if ($courseId < 1) throw new CourseEnrollmentException('Invalid course_id', 400);
            if ($action === 'join') $this->validateCourse($courseId);
            $this->repository->setMembership($userId, $courseId, $action === 'join');
            return $this->memberships($userId, $courseId);
        });
    }

    private function validateCourse(int $courseId): void
    {
        if ($courseId < 1) throw new CourseEnrollmentException('Invalid course_id', 400);
        if (!$this->repository->reachableCourse($courseId)) throw new CourseEnrollmentException('Course not found', 404);
    }
}
