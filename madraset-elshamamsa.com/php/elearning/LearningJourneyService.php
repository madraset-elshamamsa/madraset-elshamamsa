<?php
declare(strict_types=1);
require_once __DIR__ . '/../../elearning/lesson-routing.php';

/** Journey projection over canonical published lessons and account-owned progress.
 * Browsing is read-only with respect to the home-stage choice. Stage awards are
 * reconciled idempotently, like existing dashboard badges, and never revoked.
 */
final class LearningJourneyService
{
    public const SUBJECTS = ['taqs'=>'طقس', 'al7an'=>'ألحان', 'coptic'=>'قبطي'];
    private array $stages;
    private array $artwork;

    public function __construct(private object $repository)
    {
        $this->stages = require __DIR__ . '/../../elearning/journeys/learning-stages.php';
        $this->artwork = require __DIR__ . '/../../elearning/journeys/lesson-artwork.php';
    }

    private function lessonArtwork(array $row): ?string
    {
        if (!empty($row['image_url'])) return $row['image_url'];
        $fallback = $this->artwork[(int) ($row['lesson_id'] ?? 0)] ?? null;
        // A renamed or replaced lesson should not inherit a stale illustration.
        if ($fallback && $fallback['name'] === $row['lesson_name']) return $fallback['image_url'];
        return $row['fallback_image_url'] ?? null;
    }

    private function validStage(string $key): bool
    {
        return in_array($key, array_column($this->stages, 'key'), true);
    }

    public function setHomeStage(int $userId, string $stage): void
    {
        if ($userId < 1 || !$this->validStage($stage)) {
            throw new InvalidArgumentException('Invalid learner or stage', 400);
        }
        if (!$this->repository->storageAvailable()) {
            throw new RuntimeException('Journey preferences are not available yet', 503);
        }
        $this->repository->saveStage($userId, $stage);
    }

    public function setPreferences(int $userId, string $stage, ?string $avatar): void
    {
        $avatars = require __DIR__ . '/../../elearning/journeys/learner-avatars.php';
        if ($userId < 1 || !$this->validStage($stage) || ($avatar !== null && !isset($avatars[$avatar]))) {
            throw new InvalidArgumentException('Invalid learner preferences', 400);
        }
        if (!$this->repository->storageAvailable() || !$this->repository->avatarStorageAvailable()) {
            throw new RuntimeException('Learner preferences are not available yet', 503);
        }
        $this->repository->savePreferences($userId, $stage, $avatar);
    }

    private function stageFor(array $row): ?string
    {
        $subject = $row['school_slug'];
        if (!isset(self::SUBJECTS[$subject])) return null;
        foreach ($this->stages as $stage) {
            foreach ($stage['suffixes'] as $suffix) {
                if ($row['course_slug'] === $subject . '-' . $suffix) return $stage['key'];
            }
            foreach ($stage['names'] as $name) {
                if (trim($row['course_name']) === self::SUBJECTS[$subject] . ' ' . $name) return $stage['key'];
            }
        }
        return null;
    }

    public function home(?int $userId, ?string $selectedStage = null, string $subject = 'taqs'): array
    {
        if (($selectedStage !== null && !$this->validStage($selectedStage)) || !isset(self::SUBJECTS[$subject])) {
            throw new InvalidArgumentException('Invalid stage or subject', 400);
        }
        if ($userId !== null && $userId < 1) throw new InvalidArgumentException('Invalid learner', 400);
        $available = $userId !== null && $this->repository->storageAvailable();
        $homeStage = $available ? $this->repository->homeStage($userId) : null;
        $avatarAvailable = $available && method_exists($this->repository, 'avatarStorageAvailable') && $this->repository->avatarStorageAvailable();
        $avatar = $avatarAvailable ? $this->repository->avatar($userId) : null;
        $avatars = require __DIR__ . '/../../elearning/journeys/learner-avatars.php';
        if ($avatar !== null && !isset($avatars[$avatar])) $avatar = null;
        if ($homeStage !== null && !$this->validStage($homeStage)) $homeStage = null;
        $selectedStage = $selectedStage ?? $homeStage ?? 'primary-1-2';
        $paths = [];
        foreach ($this->stages as $stage) {
            foreach (self::SUBJECTS as $key => $name) {
                $paths[$stage['key']][$key] = ['key'=>$key, 'name'=>$name, 'course_ids'=>[], 'lessons'=>[]];
            }
        }
        foreach ($this->repository->catalog($userId) as $row) {
            $key = $this->stageFor($row);
            if ($key === null) continue; // Unmapped courses remain available through the full catalog.
            $path = &$paths[$key][$row['school_slug']];
            $path['course_ids'][(int) $row['course_id']] = (int) $row['course_id'];
            if (!empty($row['lesson_id'])) {
                $status = $userId !== null ? ($row['status'] ?? 'available') : 'available';
                if (!in_array($status, ['completed', 'in_progress'], true)) $status = 'available';
                $path['lessons'][] = [
                    'id'=>(int) $row['lesson_id'], 'name'=>$row['lesson_name'],
                    'summary'=>strip_tags($row['summary'] ?? ''), 'section'=>$row['section_id'] ?? '',
                    'course_id'=>(int) $row['course_id'], 'course_name'=>$row['course_name'],
                    'image_url'=>$this->lessonArtwork($row),
                    'href'=>elearning_lesson_href(['id'=>$row['lesson_id'], 'content_path'=>$row['content_path'] ?? null]),
                    'status'=>$status,
                ];
            }
            unset($path);
        }
        $awards = $available ? $this->repository->awards($userId) : [];
        $summaries = [];
        $newAwards = [];
        foreach ($this->stages as $stage) {
            $lessons = [];
            foreach ($paths[$stage['key']] as $path) $lessons = array_merge($lessons, $path['lessons']);
            $total = count($lessons);
            $done = count(array_filter($lessons, static fn(array $l): bool => $l['status'] === 'completed'));
            $complete = $userId !== null && $total > 0 && $done === $total;
            if ($available && $complete && !isset($awards[$stage['key']])) {
                if ($this->repository->awardStage($userId, $stage['key'], $total)) $newAwards[] = $stage['key'];
            }
            $summaries[] = [
                'key'=>$stage['key'], 'label'=>$stage['label'], 'short_label'=>$stage['short_label'],
                'level_label'=>$stage['level_label'], 'short_level_label'=>$stage['short_level_label'], 'icon'=>$stage['icon'],
                'published_count'=>$total, 'completed_count'=>$done, 'complete'=>$complete,
                'earned'=>isset($awards[$stage['key']]) || in_array($stage['key'], $newAwards, true),
            ];
        }
        // Fetch ledger timestamps after reconciliation, including concurrent awards.
        if ($available) $awards = $this->repository->awards($userId);
        $achievements = [];
        foreach ($summaries as &$stage) {
            $stage['earned'] = isset($awards[$stage['key']]);
            if ($stage['earned']) {
                $achievements[] = ['stage_key'=>$stage['key'], 'label'=>'أكملت رحلة ' . $stage['level_label'],
                    'earned_at'=>$awards[$stage['key']]['earned_at'],
                    'lesson_count'=>(int) $awards[$stage['key']]['lesson_count']];
            }
        }
        unset($stage);
        $subjects = [];
        foreach ($paths[$selectedStage] as $path) {
            $subjects[] = ['key'=>$path['key'], 'name'=>$path['name'], 'published_count'=>count($path['lessons']),
                'completed_count'=>count(array_filter($path['lessons'], static fn(array $l): bool => $l['status'] === 'completed')),
                'course_ids'=>array_values($path['course_ids'])];
        }
        $lessons = $paths[$selectedStage][$subject]['lessons'];
        $resumeId = null;
        foreach (['in_progress', 'available'] as $status) {
            foreach ($lessons as $lesson) {
                if ($lesson['status'] === $status) { $resumeId = $lesson['id']; break 2; }
            }
        }
        $position = array_search($selectedStage, array_column($summaries, 'key'), true);
        return [
            'authenticated'=>$userId !== null, 'storage_available'=>$available,
            'avatar_storage_available'=>$avatarAvailable, 'avatar_key'=>$avatar,
            'home_stage'=>$homeStage, 'selected_stage'=>$selectedStage, 'selected_subject'=>$subject,
            'stages'=>$summaries, 'subjects'=>$subjects, 'lessons'=>$lessons, 'resume_lesson_id'=>$resumeId,
            'stage_achievements'=>$achievements, 'new_stage_achievements'=>$newAwards,
            'next_stage'=>$summaries[$position + 1]['key'] ?? null,
        ];
    }
}
