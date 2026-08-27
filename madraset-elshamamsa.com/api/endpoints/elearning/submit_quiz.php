<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/SessionManager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/security_helpers/csrf.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/GamificationService.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/php/elearning/PdoGamificationRepository.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$session = SessionManager::validateSession();
if (!$session || !isset($session['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!csrf_validate('elearning-progress', false)) {
    http_response_code(403);
    echo json_encode(['error' => 'CSRF validation failed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$quizId = isset($input['quiz_id']) ? (int) $input['quiz_id'] : 0;
$answers = isset($input['answers']) && is_array($input['answers']) ? $input['answers'] : [];

if ($quizId <= 0 || empty($answers)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid quiz_id or answers']);
    exit;
}

$db = connect();

$quizStmt = $db->prepare(
    'SELECT q.id, q.pass_percentage
     FROM el_quizzes q
     JOIN el_lessons l ON l.id = q.lesson_id
     WHERE q.id = :id AND l.to_publish = 1
     LIMIT 1'
);
$quizStmt->execute([':id' => $quizId]);
$quiz = $quizStmt->fetch(PDO::FETCH_ASSOC);

if (!$quiz) {
    http_response_code(404);
    echo json_encode(['error' => 'Quiz not found']);
    exit;
}

$correctStmt = $db->prepare(
    'SELECT q.id AS question_id, a.id AS answer_id
     FROM el_quiz_questions q
     JOIN el_quiz_answers a ON a.question_id = q.id AND a.is_correct = 1
     WHERE q.quiz_id = :quiz_id'
);
$correctStmt->execute([':quiz_id' => $quizId]);
$correctRows = $correctStmt->fetchAll(PDO::FETCH_ASSOC);

$correctByQuestion = [];
foreach ($correctRows as $row) {
    $correctByQuestion[(int) $row['question_id']] = (int) $row['answer_id'];
}

$total = count($correctByQuestion);
$correct = 0;

foreach ($correctByQuestion as $questionId => $answerId) {
    $submitted = isset($answers[(string) $questionId]) ? (int) $answers[(string) $questionId] : 0;
    if ($submitted === $answerId) {
        $correct++;
    }
}

$score = $total > 0 ? (int) round(($correct / $total) * 100) : 0;
$passed = $score >= (int) $quiz['pass_percentage'];

$attemptStmt = $db->prepare(
    'INSERT INTO el_quiz_attempts (user_id, quiz_id, score_percentage, passed, answers_json)
     VALUES (:user_id, :quiz_id, :score, :passed, :answers_json)'
);
$attemptStmt->execute([
    ':user_id' => (int) $session['user_id'],
    ':quiz_id' => $quizId,
    ':score' => $score,
    ':passed' => $passed ? 1 : 0,
    ':answers_json' => json_encode($answers),
]);

$gamification = null;
$newBadges = [];
try {
    $service = new GamificationService(new PdoGamificationRepository($db));
    $result = $service->recordQuizResult(
        (int) $session['user_id'],
        $quizId,
        new DateTimeImmutable('now', new DateTimeZone('Africa/Cairo'))
    );
    $gamification = $result['gamification'];
    $newBadges = $result['new_badges'];
} catch (Throwable $error) {
    error_log('E-learning quiz gamification evaluation failed: ' . $error->getMessage());
}

echo json_encode([
    'success' => true,
    'score_percentage' => $score,
    'passed' => $passed,
    'gamification' => $gamification,
    'new_badges' => $newBadges,
]);
