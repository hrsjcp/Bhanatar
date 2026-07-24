<?php
require_once 'config/constants.php';
require_once 'config/db.php';
session_start();

header('Content-Type: application/json');

$test_id = isset($_POST['test_id']) ? (int)$_POST['test_id'] : 0;
$question = isset($_POST['question']) ? (int)$_POST['question'] : 0;
$answer = isset($_POST['answer']) ? (int)$_POST['answer'] : 0;

if ($test_id <= 0 || $question <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
    exit;
}

$sessionKey = 'exam_' . $test_id;

if (!isset($_SESSION[$sessionKey])) {
    echo json_encode([
        "success" => false,
        "message" => "Exam session expired."
    ]);
    exit;
}

$exam = &$_SESSION[$sessionKey];

$totalQuestions = count($exam['questions']);

if ($question > $totalQuestions) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid question number."
    ]);
    exit;
}

if ($answer >= 1 && $answer <= 4) {
    $exam['answers'][$question] = $answer;
} else {
    unset($exam['answers'][$question]);
}

$answered = count(array_filter($exam['answers']));
$remaining = $totalQuestions - $answered;

echo json_encode([
    "success" => true,
    "question" => $question,
    "selected_option" => $answer,
    "answered" => $answered,
    "remaining" => $remaining,
    "progress" => round(($answered / max(1, $totalQuestions)) * 100, 2)
]);
