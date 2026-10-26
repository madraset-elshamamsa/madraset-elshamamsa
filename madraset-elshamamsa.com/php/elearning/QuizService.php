<?php
require_once __DIR__ . '/QuizDefinition.php';

final class QuizService
{
    public const MAX_ATTEMPTS = 3;
    private object $repository;
    public function __construct(object $repository) { $this->repository = $repository; }

    public function submit(int $userId, int $quizId, string $submissionId, array $answers): array
    {
        if ($userId < 1 || $quizId < 1 || preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/D', $submissionId) !== 1) {
            throw new QuizException('Invalid quiz or submission_id', 400);
        }
        $normalized = [];
        foreach ($answers as $question => $answer) {
            if (preg_match('/^[1-9][0-9]*$/D', (string) $question) !== 1 || !is_int($answer) || $answer < 1) {
                throw new QuizException('Answers must map question IDs to option IDs', 400);
            }
            $normalized[(int) $question] = $answer;
        }
        ksort($normalized, SORT_NUMERIC);
        $hash = hash('sha256', json_encode($normalized, JSON_THROW_ON_ERROR));

        return $this->repository->transaction(function () use ($userId, $quizId, $submissionId, $normalized, $hash) {
            // All submission and publication writers lock the same quiz row first.
            if (!$this->repository->lockPublishedQuiz($quizId)) throw new QuizException('Quiz not found', 404);
            $existing = $this->repository->findAttempt($userId, $quizId, $submissionId);
            $count = $this->repository->attemptCount($userId, $quizId);
            if ($existing) {
                if (!hash_equals($existing['request_hash'], $hash)) {
                    throw new QuizException('Submission ID already used for different answers', 409);
                }
                return array_merge($existing['result'], [
                    'replayed' => true, 'attempts_remaining' => max(0, self::MAX_ATTEMPTS - $count),
                ]);
            }
            $this->repository->requireActiveEnrollment($userId, $quizId);
            if ($count >= self::MAX_ATTEMPTS) throw new QuizException('No quiz attempts remaining', 409);
            $quiz = $this->repository->publishedQuiz($quizId);
            if (!$quiz) throw new QuizException('Quiz not found', 404);
            QuizDefinition::validate($quiz);
            if (count($normalized) !== count($quiz['questions'])) throw new QuizException('Answer every question', 400);
            $correct = 0; $feedback = [];
            foreach ($quiz['questions'] as $q) {
                $selected = $normalized[$q['id']] ?? null;
                $validIds = array_column($q['answers'], 'id');
                if (!in_array($selected, $validIds, true)) throw new QuizException('Invalid option for question', 400);
                $right = array_values(array_filter($q['answers'], static fn($a) => $a['is_correct'] === 1))[0]['id'];
                $isCorrect = $selected === $right;
                $correct += $isCorrect ? 1 : 0;
                $feedback[] = ['question_id' => $q['id'], 'selected_answer_id' => $selected,
                    'correct_answer_id' => $right, 'correct' => $isCorrect, 'explanation' => $q['explanation']];
            }
            $score = (int) round(100 * $correct / count($quiz['questions']));
            $result = ['success' => true, 'quiz_id' => $quizId, 'quiz_version' => $quiz['version'],
                'score_percentage' => $score, 'passed' => $score >= $quiz['pass_percentage'],
                'feedback' => $feedback, 'attempts_used' => $count + 1,
                'attempts_remaining' => self::MAX_ATTEMPTS - $count - 1, 'replayed' => false];
            $result['attempt_id'] = $this->repository->insertAttempt(
                $userId, $quizId, $submissionId, $hash, $normalized, $quiz, $result
            );
            return $result;
        });
    }
}
