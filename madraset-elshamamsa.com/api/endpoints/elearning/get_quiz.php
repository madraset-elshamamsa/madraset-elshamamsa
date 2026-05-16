<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/api/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$lessonId = isset($_GET['lesson_id']) ? (int) $_GET['lesson_id'] : 0;
if ($lessonId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid lesson_id']);
    exit;
}

$db = connect();
$quizStmt = $db->prepare('SELECT id, title, pass_percentage FROM el_quizzes WHERE lesson_id = :lesson_id LIMIT 1');
$quizStmt->execute([':lesson_id' => $lessonId]);
$quiz = $quizStmt->fetch(PDO::FETCH_ASSOC);

if (!$quiz) {
    echo json_encode(['quiz' => null]);
    exit;
}

$questionStmt = $db->prepare(
    'SELECT id, prompt
     FROM el_quiz_questions
     WHERE quiz_id = :quiz_id
     ORDER BY sort_order ASC, id ASC'
);
$questionStmt->execute([':quiz_id' => $quiz['id']]);
$questions = $questionStmt->fetchAll(PDO::FETCH_ASSOC);

$answers = [];
if (!empty($questions)) {
    $questionIds = array_column($questions, 'id');
    $placeholders = implode(',', array_fill(0, count($questionIds), '?'));

    $answerStmt = $db->prepare(
        'SELECT id, question_id, answer_text
         FROM el_quiz_answers
         WHERE question_id IN (' . $placeholders . ')
         ORDER BY sort_order ASC, id ASC'
    );
    $answerStmt->execute($questionIds);
    $answers = $answerStmt->fetchAll(PDO::FETCH_ASSOC);
}

$answersByQuestion = [];
foreach ($answers as $answer) {
    $answersByQuestion[(int) $answer['question_id']][] = [
        'id' => (int) $answer['id'],
        'answer_text' => $answer['answer_text'],
    ];
}

foreach ($questions as &$question) {
    $question['id'] = (int) $question['id'];
    $question['answers'] = $answersByQuestion[$question['id']] ?? [];
}
unset($question);

echo json_encode([
    'quiz' => [
        'id' => (int) $quiz['id'],
        'title' => $quiz['title'],
        'pass_percentage' => (int) $quiz['pass_percentage'],
        'questions' => $questions,
    ],
]);
