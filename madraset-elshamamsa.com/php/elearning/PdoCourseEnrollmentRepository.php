<?php
declare(strict_types=1);
require_once __DIR__ . '/CourseEnrollmentService.php';

final class PdoCourseEnrollmentRepository
{
    public function __construct(private PDO $db) {}

    public function transaction(callable $fn): array
    {
        $this->db->beginTransaction();
        try { $result = $fn(); $this->db->commit(); return $result; }
        catch (Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }

    public function reachableCourse(int $courseId): bool
    {
        $s = $this->db->prepare('SELECT c.id FROM el_courses c JOIN el_schools s ON s.id=c.school_id
            WHERE c.id=? AND EXISTS (SELECT 1 FROM el_lessons l WHERE l.course_id=c.id
                AND l.to_publish=1 AND (l.publish_date IS NULL OR l.publish_date<=NOW()))');
        $s->execute([$courseId]);
        return $s->fetchColumn() !== false;
    }

    public function memberships(int $userId, ?int $courseId): array
    {
        try {
            $s = $this->db->prepare('SELECT course_id,active,enrolled_at FROM el_course_enrollments
                WHERE user_id=?' . ($courseId === null ? '' : ' AND course_id=?') . ' ORDER BY course_id');
            $s->execute($courseId === null ? [$userId] : [$userId, $courseId]);
            return $s->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) { throw self::unavailable($e); }
    }

    public function setMembership(int $userId, int $courseId, bool $active): void
    {
        $now = (new DateTimeImmutable('now', new DateTimeZone('Africa/Cairo')))->format('Y-m-d H:i:s');
        try {
            // Account deletion takes the same owner lock before removing rows.
            // BasicInfo is InnoDB in the supported e-learning schema.
            $account = $this->db->prepare('SELECT UserID FROM BasicInfo WHERE UserID=? FOR UPDATE');
            $account->execute([$userId]);
            if (!$account->fetchColumn()) throw new CourseEnrollmentException('Unauthorized', 401);
            // The upsert locks the same user/course row as quiz submission. It
            // retains the original enrollment date and all independent history.
            if ($active) {
                $s = $this->db->prepare('INSERT INTO el_course_enrollments (user_id,course_id,active,enrolled_at,updated_at)
                    VALUES (?,?,1,?,?) ON DUPLICATE KEY UPDATE active=1,updated_at=VALUES(updated_at)');
                $s->execute([$userId, $courseId, $now, $now]);
            } else {
                $s = $this->db->prepare('UPDATE el_course_enrollments SET active=0,updated_at=? WHERE user_id=? AND course_id=?');
                $s->execute([$now, $userId, $courseId]);
            }
        } catch (PDOException $e) { throw self::unavailable($e); }
    }

    public function active(int $userId, int $courseId, bool $lock = false): bool
    {
        try {
            $s = $this->db->prepare('SELECT active FROM el_course_enrollments WHERE user_id=? AND course_id=?' . ($lock ? ' FOR UPDATE' : ''));
            $s->execute([$userId, $courseId]);
            return (int) $s->fetchColumn() === 1;
        } catch (PDOException $e) { throw self::unavailable($e); }
    }

    private static function unavailable(PDOException $e): CourseEnrollmentException
    {
        return new CourseEnrollmentException('Course enrollment unavailable; migration 020 must be reviewed and applied', 503, $e);
    }
}
