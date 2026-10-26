<?php
require_once __DIR__ . '/LessonCatalog.php';

final class LessonSocialException extends RuntimeException {}

/** Lesson identity is independent of canonical hymn/article library favorites. */
final class LessonSocialService
{
    public const CHANNELS = ['fb', 'twitter', 'whatsapp'];
    private object $repository;

    public function __construct(object $repository) { $this->repository = $repository; }

    public function stats(int $lessonId, ?int $userId): array
    {
        $this->requireReaderLesson($lessonId);
        return $this->repository->stats($lessonId, $userId);
    }

    public function setLiked(int $lessonId, int $userId, bool $liked, string $sessionId): array
    {
        if ($userId <= 0 || $sessionId === '') throw new LessonSocialException('Unauthorized', 401);
        return $this->repository->transaction(function () use ($lessonId, $userId, $liked, $sessionId): array {
            if (!$this->repository->lockActiveSession($userId, $sessionId)) {
                throw new LessonSocialException('Unauthorized', 401);
            }
            $this->requireReaderLesson($lessonId, true);
            $this->repository->setLiked($lessonId, $userId, $liked);
            return $this->repository->stats($lessonId, $userId);
        });
    }

    public function share(int $lessonId, string $channel, ?int $userId = null): array
    {
        if (!in_array($channel, self::CHANNELS, true)) throw new LessonSocialException('Invalid share channel', 400);
        return $this->repository->transaction(function () use ($lessonId, $channel, $userId): array {
            $this->requireReaderLesson($lessonId, true);
            $this->repository->recordShare($lessonId, $channel);
            return $this->repository->stats($lessonId, $userId);
        });
    }

    public function savedLessons(int $userId, int $page, string $query = '', string $school = '', ?string $stage = null): array
    {
        if ($userId <= 0) throw new LessonSocialException('Unauthorized', 401);
        LessonCatalog::filterRows([], $school, $stage);
        if (LessonCatalog::normalize($query) !== '' || $school !== '' || $stage !== null) {
            // Filter the entire small metadata collection, never just the loaded page.
            $rows = LessonCatalog::filterRows($this->repository->savedLessonMetadata($userId), $school, $stage);
            if (LessonCatalog::normalize($query) !== '') return LessonCatalog::searchRows($rows, $query, $page);
            return ['items'=>array_map([LessonCatalog::class, 'item'], array_slice($rows, ($page - 1) * LessonCatalog::PAGE_SIZE, LessonCatalog::PAGE_SIZE)),
                'page'=>$page, 'page_size'=>LessonCatalog::PAGE_SIZE, 'total'=>count($rows), 'has_more'=>$page * LessonCatalog::PAGE_SIZE < count($rows)];
        }
        $rows = $this->repository->savedLessons($userId, ($page - 1) * LessonCatalog::PAGE_SIZE, LessonCatalog::PAGE_SIZE + 1);
        return [
            'items'=>array_map([LessonCatalog::class, 'item'], array_slice($rows, 0, LessonCatalog::PAGE_SIZE)),
            'page'=>$page, 'page_size'=>LessonCatalog::PAGE_SIZE, 'has_more'=>count($rows) > LessonCatalog::PAGE_SIZE,
        ];
    }

    private function requireReaderLesson(int $id, bool $lock = false): void
    {
        $lesson = $id > 0 ? $this->repository->lesson($id, $lock) : null;
        if (!$lesson || elearning_external_content_url($lesson['content_path'] ?? null)) {
            throw new LessonSocialException('Lesson not found', 404);
        }
    }
}
