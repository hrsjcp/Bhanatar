<?php
require_once 'config/constants.php';
require_once 'config/db.php';
session_start();

$attempt_id = isset($_GET['attempt_id']) ? (int)$_GET['attempt_id'] : 0;

if ($attempt_id <= 0 || !isset($_SESSION['student_id'])) {
    require 'page-not-found.php';
    exit;
}

$stmt = $conn->prepare("
SELECT ta.*, t.test_name
FROM test_attempts ta
INNER JOIN tests t ON ta.test_id = t.id
WHERE ta.id = ?
AND ta.student_id = ?
");

$stmt->bind_param(
    "is",
    $attempt_id,
    $_SESSION['student_id']
);

$stmt->execute();

$attempt = $stmt->get_result()->fetch_assoc();

if (!$attempt) {
    require 'page-not-found.php';
    exit;
}

$review = json_decode($attempt['answer_sheet'], true);

$result = [
    'correct' => $attempt['correct_answers'],
    'wrong' => $attempt['wrong_answers'],
    'not_answered' => $attempt['unanswered']
];
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Review Answers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fb
        }

        .review-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08)
        }

        .correct {
            border-left: 6px solid #198754
        }

        .wrong {
            border-left: 6px solid #dc3545
        }

        .unanswered {
            border-left: 6px solid #ffc107
        }

        .badge-box {
            font-size: 15px
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Answer Review</h2>
            <a href="result.php?test_id=<?= $attempt['test_id'] ?>&attempt_id=<?= $attempt_id ?>" class="btn btn-primary">Back to Result</a>
        </div>

        <div class="alert alert-info">
            <strong>Correct:</strong> <?= $result['correct'] ?> |
            <strong>Wrong:</strong> <?= $result['wrong'] ?> |
            <strong>Not Answered:</strong> <?= $result['not_answered'] ?>
        </div>

        <?php
        $count = 1;

        foreach ($review as $r) {
            $questionId = $r['qid'];
            $selected = $r['selected'];
            $correct = $r['correct'];

            $stmt = $conn->prepare("SELECT * FROM questions WHERE id=?");
            $stmt->bind_param("i", $questionId);
            $stmt->execute();
            $q = $stmt->get_result()->fetch_assoc();

            $class = "correct";
            $status = '<span class="badge bg-success badge-box">Correct</span>';

            if ($selected == '') {
                $class = "unanswered";
                $status = '<span class="badge bg-warning text-dark badge-box">Not Answered</span>';
            } elseif ($selected != $correct) {
                $class = "wrong";
                $status = '<span class="badge bg-danger badge-box">Wrong</span>';
            }
        ?>
            <div class="review-card <?= $class ?>">
                <div class="d-flex justify-content-between">
                    <h5>Question <?= $count ?></h5>
                    <?= $status ?>
                </div>
                <hr>

                <p><strong><?= $q['question'] ?></strong></p>

                <?php
                for ($i = 1; $i <= 4; $i++) {

                    $text = $q['option' . $i];

                    $bg = '';

                    if ($i == $q['answer']) {
                        $bg = 'list-group-item-success';
                    }

                    if ($i == $r['selected'] && $i != $q['answer']) {
                        $bg = 'list-group-item-danger';
                    }

                    if ($i == $r['selected'] && $i == $q['answer']) {
                        $bg = 'list-group-item-success';
                    }
                ?>

                    <div class="list-group mb-2">
                        <div class="list-group-item <?= $bg ?>">
                            <b>Option <?= $i ?> :</b> <?= $text ?>

                            <?php
                            if ($i == $r['selected']) {
                                echo '<span class="badge bg-primary float-end">Your Answer</span>';
                            }

                            if ($i == $q['answer']) {
                                echo '<span class="badge bg-success float-end me-2">Correct Answer</span>';
                            }
                            ?>
                        </div>
                    </div>

                <?php } ?>

            </div>

        <?php
            $count++;
        }
        ?>

        <div class="text-center mt-4">
            <a href="tests.php" class="btn btn-success btn-lg">Back to Tests</a>
        </div>

    </div>

</body>

</html>