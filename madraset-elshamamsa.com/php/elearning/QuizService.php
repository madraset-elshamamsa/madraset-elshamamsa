<?php
require_once __DIR__ . '/QuizDefinition.php';

final class QuizService
{
    public const MAX_ATTEMPTS = 3;
    private object $repository;
    public function __construct(object $repository) { $this->repository = $repository; }

    public function submit(int $userId, int $quizId, string $submissionId, array $answers, ?int $expectedVersion = null): array
    {
        if ($userId < 1 || $quizId < 1 || preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/D', $submissionId) !== 1) {
            throw new QuizException('Invalid quiz or submission_id', 400);
        }
        if (count($answers)>529) throw new QuizException('Too many answers',400);
        $normalized = []; $numeric = true;
        foreach ($answers as $question => $answer) {
            if (preg_match('/^[1-9][0-9]*$/D', (string)$question) === 1 && is_int($answer) && $answer>0) {
                $normalized[(int)$question]=$answer;
            } elseif (preg_match('/^-?\d{1,2},-?\d{1,2}$/D', (string)$question) === 1 && is_string($answer) && strlen($answer)<=24) {
                $numeric=false; $normalized[$question]=$answer;
            } else throw new QuizException('Invalid quiz answers',400);
        }
        ksort($normalized, $numeric ? SORT_NUMERIC : SORT_STRING);
        $hash = hash('sha256', json_encode($normalized, JSON_THROW_ON_ERROR));

        return $this->repository->transaction(function () use ($userId, $quizId, $submissionId, $normalized, $hash, $expectedVersion) {
            // All submission and publication writers lock the same quiz row first.
            if (!$this->repository->lockPublishedQuiz($quizId)) throw new QuizException('Quiz not found', 404);
            $existing = $this->repository->findAttempt($userId, $quizId, $submissionId);
            $count = $this->repository->attemptCount($userId, $quizId);
            if ($existing) {
                $requiresVersion = ($existing['result']['type'] ?? '') === 'crossword';
                if (($requiresVersion && $expectedVersion === null)
                    || ($expectedVersion !== null && $expectedVersion !== ($existing['result']['quiz_version'] ?? null))
                    || !hash_equals($existing['request_hash'], $hash)) {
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
            $crossword=($quiz['type'] ?? '')==='crossword';
            $graded=null;
            if ($crossword) {
                if ($expectedVersion !== $quiz['version']) throw new QuizException('Quiz version changed; reload the lesson',409);
                $graded=CrosswordQuiz::grade($quiz,$normalized);
                $graded['crossword']=CrosswordQuiz::learner($quiz);
                $score=$graded['score_percentage']; $feedback=$graded['feedback'];
            } else {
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
            }
            $result = ['success' => true, 'quiz_id' => $quizId, 'quiz_version' => $quiz['version'],
                'score_percentage' => $score, 'passed' => $score >= $quiz['pass_percentage'],
                'feedback' => $feedback, 'attempts_used' => $count + 1,
                'attempts_remaining' => self::MAX_ATTEMPTS - $count - 1, 'replayed' => false];
            if ($graded) $result=array_merge($result,$graded);
            $result['attempt_id'] = $this->repository->insertAttempt(
                $userId, $quizId, $submissionId, $hash, $normalized, $quiz, $result
            );
            return $result;
        });
    }
}
