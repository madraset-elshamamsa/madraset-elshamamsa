<?php

final class PdoGamificationRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function transaction(callable $callback)
    {
        $startedHere = !$this->db->inTransaction();
        if ($startedHere) {
            $this->db->beginTransaction();
        }

        try {
            $result = $callback();
            if ($startedHere) {
                $this->db->commit();
            }
            return $result;
        } catch (Throwable $error) {
            if ($startedHere && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    public function getOrCreatePreferences(int $userId): array
    {
        $insert = $this->db->prepare(
            'INSERT IGNORE INTO el_gamification_preferences (user_id) VALUES (:user_id)'
        );
        $insert->execute([':user_id' => $userId]);

        return $this->fetchPreferences($userId);
    }

    public function activatePendingTarget(int $userId, string $today): array
    {
        $this->getOrCreatePreferences($userId);
        $update = $this->db->prepare(
            'UPDATE el_gamification_preferences
             SET current_target_days = pending_target_days,
                 pending_target_days = NULL,
                 pending_effective_on = NULL
             WHERE user_id = :user_id
               AND pending_target_days IS NOT NULL
               AND pending_effective_on <= :today'
        );
        $update->execute([
            ':user_id' => $userId,
            ':today' => $today,
        ]);

        return $this->fetchPreferences($userId);
    }

    public function scheduleTarget(
        int $userId,
        int $targetDays,
        string $effectiveOn
    ): void {
        $this->getOrCreatePreferences($userId);
        $update = $this->db->prepare(
            'UPDATE el_gamification_preferences
             SET pending_target_days = :target_days,
                 pending_effective_on = :effective_on
             WHERE user_id = :user_id'
        );
        $update->execute([
            ':target_days' => $targetDays,
            ':effective_on' => $effectiveOn,
            ':user_id' => $userId,
        ]);
    }

    public function reconcileLearningDays(int $userId): void
    {
        $statement = $this->db->prepare(
            "INSERT IGNORE INTO el_learning_days
                (user_id, activity_date, first_lesson_id, created_at)
             SELECT activity.user_id, DATE(activity.activity_at), activity.lesson_id, activity.activity_at
             FROM (
             SELECT
                p.user_id,
                p.lesson_id,
                COALESCE(p.completed_at, p.updated_at) AS activity_at
             FROM el_user_progress p
             JOIN el_lessons published_lesson
               ON published_lesson.id = p.lesson_id
              AND published_lesson.to_publish = 1
             WHERE p.user_id = :lesson_user_id
               AND p.status = 'completed'
             UNION ALL
             SELECT a.user_id, q.lesson_id, a.created_at AS activity_at
             FROM el_quiz_attempts a JOIN el_quizzes q ON q.id = a.quiz_id
             WHERE a.user_id = :quiz_user_id AND a.created_at IS NOT NULL
             ) activity
             ORDER BY activity.activity_at, activity.lesson_id"
        );
        // Canonical dates are Cairo wall time. Include recorded quizzes even after
        // retraction and regardless of score; replays never create today's activity.
        $statement->execute([':lesson_user_id' => $userId, ':quiz_user_id' => $userId]);
    }

    public function recordLearningDay(int $userId, string $date, int $lessonId): void
    {
        $statement = $this->db->prepare(
            'INSERT IGNORE INTO el_learning_days
                (user_id, activity_date, first_lesson_id)
             VALUES (:user_id, :activity_date, :lesson_id)'
        );
        $statement->execute([
            ':user_id' => $userId,
            ':activity_date' => $date,
            ':lesson_id' => $lessonId,
        ]);
    }

    public function reconcileWeeklyProgress(
        int $userId,
        int $currentTargetDays,
        ?int $pendingTargetDays,
        ?string $pendingEffectiveOn,
        string $achievedAt
    ): void {
        $statement = $this->db->prepare(
            'INSERT INTO el_weekly_progress
                (user_id, week_start, target_days, active_days, achieved_at)
             SELECT
                targeted_week.user_id,
                targeted_week.week_start,
                MAX(targeted_week.target_days),
                COUNT(*),
                CASE
                    WHEN COUNT(*) >= MAX(targeted_week.target_days)
                    THEN COALESCE(MAX(targeted_week.created_at), :achieved_at)
                    ELSE NULL
                END
             FROM (
                SELECT
                    user_id,
                    activity_date,
                    created_at,
                    DATE_SUB(
                        activity_date,
                        INTERVAL MOD(DAYOFWEEK(activity_date), 7) DAY
                    ) AS week_start,
                    CASE
                        WHEN :pending_effective_on IS NOT NULL
                         AND activity_date >= :pending_effective_date
                        THEN :pending_target_days
                        ELSE :current_target_days
                    END AS target_days
                FROM el_learning_days
                WHERE user_id = :user_id
             ) targeted_week
             GROUP BY targeted_week.user_id, targeted_week.week_start
             ON DUPLICATE KEY UPDATE
                active_days = VALUES(active_days),
                achieved_at = CASE
                    WHEN el_weekly_progress.achieved_at IS NOT NULL
                    THEN el_weekly_progress.achieved_at
                    WHEN VALUES(active_days) >= el_weekly_progress.target_days
                    THEN :recovered_at
                    ELSE NULL
                END'
        );
        $statement->execute([
            ':current_target_days' => $currentTargetDays,
            ':pending_target_days' => $pendingTargetDays ?? $currentTargetDays,
            ':pending_effective_on' => $pendingEffectiveOn,
            ':pending_effective_date' => $pendingEffectiveOn,
            ':achieved_at' => $achievedAt,
            ':recovered_at' => $achievedAt,
            ':user_id' => $userId,
        ]);
    }

    public function ensureWeeklyProgress(
        int $userId,
        string $weekStart,
        int $targetDays
    ): void {
        $statement = $this->db->prepare(
            'INSERT IGNORE INTO el_weekly_progress
                (user_id, week_start, target_days)
             VALUES (:user_id, :week_start, :target_days)'
        );
        $statement->execute([
            ':user_id' => $userId,
            ':week_start' => $weekStart,
            ':target_days' => $targetDays,
        ]);
    }

    public function refreshWeeklyProgress(
        int $userId,
        string $weekStart,
        string $weekEnd,
        string $achievedAt
    ): array {
        $count = $this->db->prepare(
            'SELECT COUNT(*)
             FROM el_learning_days
             WHERE user_id = :user_id
               AND activity_date BETWEEN :week_start AND :week_end'
        );
        $count->execute([
            ':user_id' => $userId,
            ':week_start' => $weekStart,
            ':week_end' => $weekEnd,
        ]);
        $activeDays = (int) $count->fetchColumn();

        $update = $this->db->prepare(
            'UPDATE el_weekly_progress
             SET active_days = :active_days,
                 achieved_at = CASE
                     WHEN :active_days_for_goal >= target_days AND achieved_at IS NULL
                     THEN :achieved_at
                     ELSE achieved_at
                 END
             WHERE user_id = :user_id AND week_start = :week_start'
        );
        $update->execute([
            ':active_days' => $activeDays,
            ':active_days_for_goal' => $activeDays,
            ':achieved_at' => $achievedAt,
            ':user_id' => $userId,
            ':week_start' => $weekStart,
        ]);

        $select = $this->db->prepare(
            'SELECT target_days, active_days, achieved_at
             FROM el_weekly_progress
             WHERE user_id = :user_id AND week_start = :week_start'
        );
        $select->execute([
            ':user_id' => $userId,
            ':week_start' => $weekStart,
        ]);

        return $select->fetch(PDO::FETCH_ASSOC);
    }

    public function getMetWeekStarts(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT week_start
             FROM el_weekly_progress
             WHERE user_id = :user_id AND achieved_at IS NOT NULL
             ORDER BY week_start'
        );
        $statement->execute([':user_id' => $userId]);

        return array_column($statement->fetchAll(PDO::FETCH_ASSOC), 'week_start');
    }

    public function getBadgeStats(int $userId): array
    {
        $lessons = $this->db->prepare(
            "SELECT COUNT(*)
             FROM el_user_progress p
             JOIN el_lessons l ON l.id = p.lesson_id AND l.to_publish = 1
             WHERE p.user_id = :user_id AND p.status = 'completed'"
        );
        $lessons->execute([':user_id' => $userId]);

        $weeks = $this->db->prepare(
            'SELECT COUNT(*) FROM el_weekly_progress
             WHERE user_id = :user_id AND achieved_at IS NOT NULL'
        );
        $weeks->execute([':user_id' => $userId]);

        $quizzes = $this->db->prepare(
            'SELECT
                COUNT(DISTINCT CASE WHEN p.passed = 1 THEN p.quiz_id END) AS quiz_passes,
                COUNT(DISTINCT CASE WHEN p.score_percentage = 100 THEN p.quiz_id END) AS perfect_quizzes
             FROM el_quiz_attempts p
             JOIN el_quizzes q ON q.id = p.quiz_id
             JOIN el_lessons l ON l.id = q.lesson_id AND l.to_publish = 1
             WHERE p.user_id = :user_id'
        );
        $quizzes->execute([':user_id' => $userId]);
        $quizStats = $quizzes->fetch(PDO::FETCH_ASSOC);

        $courses = $this->db->prepare(
            "SELECT COUNT(*) AS completed_courses,
                    COALESCE(SUM(school_slug = 'taqs'), 0) AS completed_taqs_courses,
                    COALESCE(SUM(school_slug = 'al7an'), 0) AS completed_al7an_courses,
                    COALESCE(SUM(school_slug = 'coptic'), 0) AS completed_coptic_courses
             FROM (
                 SELECT c.id, s.url AS school_slug
                 FROM el_courses c
                 LEFT JOIN el_schools s ON s.id = c.school_id
                 JOIN el_lessons l
                   ON l.course_id = c.id AND l.to_publish = 1
                 LEFT JOIN el_user_progress p
                   ON p.lesson_id = l.id AND p.user_id = :user_id
                 GROUP BY c.id, s.url
                 HAVING COUNT(l.id) > 0
                    AND SUM(CASE WHEN p.status = 'completed' THEN 1 ELSE 0 END) = COUNT(l.id)
             ) completed_courses"
        );
        $courses->execute([':user_id' => $userId]);
        $courseStats = $courses->fetch(PDO::FETCH_ASSOC);

        $subjects = $this->db->prepare(
            "SELECT COUNT(DISTINCT s.url)
             FROM el_user_progress p
             JOIN el_lessons l ON l.id = p.lesson_id AND l.to_publish = 1
             JOIN el_courses c ON c.id = l.course_id
             JOIN el_schools s ON s.id = c.school_id
             WHERE p.user_id = :user_id AND p.status = 'completed'
               AND s.url IN ('taqs', 'al7an', 'coptic')"
        );
        $subjects->execute([':user_id' => $userId]);

        // Match the quiz catalog/reader: only the first published quiz per
        // reachable lesson counts toward advertised higher-tier capacity.
        $availableQuizzes = $this->db->query(
            'SELECT COUNT(*) FROM el_quizzes q
             JOIN el_lessons l ON l.id = q.lesson_id
             JOIN el_courses c ON c.id = l.course_id
             WHERE q.is_published = 1 AND l.to_publish = 1
               AND (l.publish_date IS NULL OR l.publish_date <= NOW())
               AND NOT EXISTS (SELECT 1 FROM el_quizzes earlier
                   WHERE earlier.lesson_id = q.lesson_id
                     AND earlier.is_published = 1 AND earlier.id < q.id)'
        );

        return [
            'completed_lessons' => (int) $lessons->fetchColumn(),
            'met_weekly_goals' => (int) $weeks->fetchColumn(),
            'quiz_passes' => (int) ($quizStats['quiz_passes'] ?? 0),
            'perfect_quizzes' => (int) ($quizStats['perfect_quizzes'] ?? 0),
            'completed_courses' => (int) ($courseStats['completed_courses'] ?? 0),
            'completed_taqs_courses' => (int) ($courseStats['completed_taqs_courses'] ?? 0),
            'completed_al7an_courses' => (int) ($courseStats['completed_al7an_courses'] ?? 0),
            'completed_coptic_courses' => (int) ($courseStats['completed_coptic_courses'] ?? 0),
            'explored_subjects' => (int) $subjects->fetchColumn(),
            'available_quizzes' => (int) $availableQuizzes->fetchColumn(),
        ];
    }

    public function awardBadges(
        int $userId,
        array $codes,
        string $sourceType,
        ?int $sourceId,
        string $earnedAt
    ): array {
        $newCodes = [];
        $insert = $this->db->prepare(
            'INSERT IGNORE INTO el_user_badges
                (user_id, badge_code, earned_at, source_type, source_id)
             SELECT :user_id, d.code, :earned_at, :source_type, :source_id
             FROM el_badge_definitions d
             WHERE d.code = :badge_code AND d.is_active = 1'
        );

        foreach ($codes as $code) {
            $insert->execute([
                ':user_id' => $userId,
                ':badge_code' => $code,
                ':earned_at' => $earnedAt,
                ':source_type' => $sourceType,
                ':source_id' => $sourceId,
            ]);
            if ($insert->rowCount() === 1) {
                $newCodes[] = $code;
            }
        }

        if ($newCodes === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($newCodes), '?'));
        $select = $this->db->prepare(
            "SELECT code, name_ar, description_ar, icon_class
             FROM el_badge_definitions
             WHERE code IN ($placeholders)
             ORDER BY sort_order"
        );
        $select->execute($newCodes);

        return $select->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBadgeCatalog(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT
                d.code,
                d.name_ar,
                d.description_ar,
                d.icon_class,
                ub.earned_at
             FROM el_badge_definitions d
             LEFT JOIN el_user_badges ub
               ON ub.badge_code = d.code AND ub.user_id = :user_id
             WHERE d.is_active = 1 OR ub.earned_at IS NOT NULL
             ORDER BY d.sort_order'
        );
        $statement->execute([':user_id' => $userId]);

        return array_map(static function (array $row): array {
            $row['earned'] = $row['earned_at'] !== null;
            return $row;
        }, $statement->fetchAll(PDO::FETCH_ASSOC));
    }

    private function fetchPreferences(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT current_target_days, pending_target_days, pending_effective_on
             FROM el_gamification_preferences
             WHERE user_id = :user_id'
        );
        $statement->execute([':user_id' => $userId]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }
}
