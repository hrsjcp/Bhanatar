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
$totalMarks = count($questions);
$obtained = 0;
$review = [];

foreach ($questions as $q) {

    $qid = $q['id'];
    $selected = $userAnswers[$qid] ?? '';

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

unset($_SESSION[$key]);

header("Location: result.php?id=" . $test_id);
exit;
