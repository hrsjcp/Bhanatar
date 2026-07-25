<?php
require_once 'config/constants.php';
require_once 'config/db.php';
session_start();

/*
 Compatible with the new start-test.php
*/

$test_id = 0;
if (isset($_POST['test_id'])) {
    $test_id = (int)$_POST['test_id'];
} elseif (isset($_GET['id'])) {
    $test_id = (int)$_GET['id'];
}

$key = 'exam_' . $test_id;

if ($test_id <= 0 || !isset($_SESSION[$key])) {
    require 'page-not-found.php';
    exit;
}

$exam = $_SESSION[$key];
$questions = $exam['questions'];
$userAnswers = $_POST['answers'] ?? [];

$correct = 0;
$wrong = 0;
$notAnswered = 0;
$totalQuestions = count($questions);
$totalMarks = count($questions);
$obtained = 0;
$review = [];
$answerSheet = [];

foreach ($questions as $q) {

    $qid = $q['id'];
    $selected = $userAnswers[$qid] ?? '';

    $answerSheet[$qid] = $selected;

    // Try common answer column names
    $correctAnswer = '';
    foreach (['answer', 'correct_answer', 'correct_option'] as $c) {
        if (isset($q[$c])) {
            $correctAnswer = strtoupper(trim((string)$q[$c]));
            break;
        }
    }

    if ($selected === '') {
        $notAnswered++;
        $isCorrect = false;
    } else {
        $selected = strtoupper(trim($selected));
        $isCorrect = ($selected === $correctAnswer);

        if ($isCorrect) {
            $correct++;
            $obtained++;
        } else {
            $wrong++;
        }
    }

    $review[] = [
        'question_id' => $qid,
        'question' => $q['question'],
        'selected' => $selected,
        'correct' => $correctAnswer,
        'is_correct' => $isCorrect
    ];
}

$percentage = $totalMarks ? round(($obtained / $totalMarks) * 100, 2) : 0;

$_SESSION['result_' . $test_id] = [
    'test_id' => $test_id,
    'correct' => $correct,
    'wrong' => $wrong,
    'not_answered' => $notAnswered,
    'obtained_marks' => $obtained,
    'total_marks' => $totalMarks,
    'percentage' => $percentage,
    'submitted_at' => date('Y-m-d H:i:s'),
    'review' => $review
];

$student_id = $_SESSION['student_id'] ?? 'USR000000';

$started_at = $_SESSION['test_started_at'];
$submitted_at = date('Y-m-d H:i:s');
$time_taken = time() - strtotime($started_at);
$ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
$browser = $_SERVER['HTTP_USER_AGENT'] ?? '';
$userAgent = $_SERVER['HTTP_USER_AGENT'];

if (preg_match('/mobile/i', $userAgent)) {
    $device_type = 'Mobile';
} elseif (preg_match('/tablet|ipad/i', $userAgent)) {
    $device_type = 'Tablet';
} else {
    $device_type = 'Desktop';
}

$answerJson = json_encode($answerSheet);

$stmt = $conn->prepare("
INSERT INTO test_attempts
(
    student_id,
    test_id,
    started_at,
    submitted_at,
    total_questions,
    max_score,
    score,
    percentage,
    correct_answers,
    wrong_answers,
    unanswered,
    time_taken,
    ip_address,
    browser,
    device_type,
    answer_sheet,
    status
)
VALUES
(
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Submitted'
)
");

$stmt->bind_param(
    "sissiiidiiisssss",
    $student_id,
    $test_id,
    $started_at,
    $submitted_at,
    $totalQuestions,
    $totalMarks,
    $obtained,
    $percentage,
    $correct,
    $wrong,
    $notAnswered,
    $time_taken,
    $ip_address,
    $browser,
    $device_type,
    $answerJson
);

$stmt->execute();
$attempt_id = $stmt->insert_id;
$stmt->close();

unset($_SESSION[$key]);
unset($_SESSION['test_started_at']);

header("Location: result.php?test_id=" . $test_id . "&attempt_id=" . $attempt_id);
exit;
