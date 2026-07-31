<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';
require_once 'common_files/auth_student.php';

if(!(isStudent() || isAdmin())) {
    header("Location: login.php");
    exit;
}

$test_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($test_id <= 0) {
    require 'page-not-found.php';
    exit;
}

$stmt = $conn->prepare("SELECT * FROM tests WHERE id=? AND status='Active'");
$stmt->bind_param("i", $test_id);
$stmt->execute();
$test = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$test) {
    require 'page-not-found.php';
    exit;
}

$sessionKey = "exam_" . $test_id;

/*
|--------------------------------------------------------------------------
| Generate Random Questions Only Once
|--------------------------------------------------------------------------
*/
if (!isset($_SESSION[$sessionKey])) {

    $where = "class_id=?";
    $types = "i";
    $params = [];
    $params[] = $test['class_id'];

    if (!empty($test['subject_id'])) {
        $where .= " AND subject_id=?";
        $types .= "i";
        $params[] = $test['subject_id'];
    }

    if (!empty($test['chapter_id'])) {
        $where .= " AND chapter_id=?";
        $types .= "i";
        $params[] = $test['chapter_id'];
    }

    $sql = "
        SELECT *
        FROM questions
        WHERE
            {$where}
            AND status='Active'
        ORDER BY RAND()
        LIMIT {$test['total_questions']}
    ";

    $questionStmt = $conn->prepare($sql);
    $questionStmt->bind_param($types, ...$params);
    $questionStmt->execute();

    $result = $questionStmt->get_result();

    $questions = [];

    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }

    $questionStmt->close();

    $_SESSION[$sessionKey] = [

        "started" => time(),

        "duration" => $test['duration_minutes'] * 60,

        "questions" => $questions

    ];
}

$exam = $_SESSION[$sessionKey];

$questions = $exam['questions'];

$totalQuestions = count($questions);

$remaining = max(
    0,
    $exam['duration'] - (time() - $exam['started'])
);

$_SESSION['test_started_at'] = date('Y-m-d H:i:s');

?>
<!doctype html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($test['test_name']) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef3f8;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 999;
            background: #0d6efd;
            color: #fff;
            padding: 15px;
        }

        .topbar h4 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .timer-box {
            font-size: 22px;
            font-weight: bold;
            text-align: right;
        }

        .question-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        .question-number {
            font-size: 18px;
            font-weight: 600;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .option-item {
            display: flex;
            align-items: center;
            gap: 12px;

            border: 1px solid #dee2e6;
            border-radius: 10px;

            padding: 9px;
            margin: 0px 0px 11px 14px;

            cursor: pointer;
            transition: all .2s ease;
        }

        .option-label {
            width: 100%;
            cursor: pointer;
            margin: 0;
            font-size: 18px;
        }

        .option {
            padding: 0;
            /* border: 1px solid #dee2e6; */
            border-radius: 8px;
            /* margin-bottom: 10px; */
            cursor: pointer;
            transition: .2s;
        }

        .option-item:hover {
            background: #f8f9fa;
            border-color: #0d6efd;
        }

        .option-item.selected {
            background: #d1e7dd;
            /* border: 2px solid #198754; */
            color: #0f5132;
        }

        .option:hover {
            background: #f8f9fa;
        }

        .sticky-sidebar {
            position: sticky;
            top: 90px;
            /* Adjust according to your fixed header height */
        }

        .palette {
            position: sticky;
            top: 90px;
        }

        .palette button {
            width: 45px;
            height: 45px;
            margin: 4px;
        }

        .submit-btn {
            width: 100%;
            margin-top: 20px;
        }

        .sticky-sidebar {
            position: sticky;
            top: 90px;
        }

        /* Desktop/Laptop only */
        @media (min-width: 992px) {

            .question-palette {
                max-height: calc(100vh - 310px);
                overflow-y: auto;
                overflow-x: hidden;
            }

        }

        /* Mobile */
        @media (max-width: 991.98px) {

            .sticky-sidebar {
                position: static;
            }

            .question-palette {
                max-height: none;
                overflow: visible;
            }

        }

        .exam-modal .modal-content {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(0, 0, 0, .25);
        }

        .exam-modal .modal-header {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            color: #fff;
            border: none;
            padding: 18px 22px;
        }

        .exam-modal .modal-title {
            font-weight: 700;
        }

        .exam-modal .btn-close {
            filter: invert(1);
        }

        .exam-modal .modal-body {
            padding: 30px;
        }

        .summary-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 18px;
            margin-top: 20px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 17px;
        }

        .summary-item:not(:last-child) {
            border-bottom: 1px solid #dee2e6;
        }

        .warning-box {
            background: #fff4e5;
            border-left: 5px solid #ff9800;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
        }

        .warning-box i {
            color: #ff9800;
            margin-right: 8px;
        }

        .exam-modal .modal-footer {
            border: none;
            padding: 20px;
        }

        .btn-continue {
            border-radius: 10px;
            padding: 10px 30px;
        }

        .btn-submit {
            border-radius: 10px;
            padding: 10px 30px;
            background: #198754;
            border: none;
            font-weight: 600;
        }

        .btn-submit:hover {
            background: #157347;
        }
    </style>

</head>

<body>

    <div class="topbar">

        <div class="container-fluid">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h4><?= htmlspecialchars($test['test_name']) ?></h4>

                </div>

                <div class="col-md-4">

                    <div class="timer-box">

                        Time Left :
                        <span id="timer"></span>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <form
        method="post"
        action="submit-test.php"
        id="examForm">

        <!-- Submit Confirmation Modal -->

        <div class="modal fade exam-modal"
            id="submitModal"
            tabindex="-1">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="bi bi-patch-check-fill me-2"></i>

                            Submit Test

                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body text-center">

                        <i class="bi bi-clipboard-check"
                            style="font-size:70px;color:#198754;"></i>

                        <h3 class="mt-3">

                            Ready to Submit?

                        </h3>

                        <p class="text-muted">

                            Please review your answers before submitting.

                        </p>

                        <div class="summary-box">

                            <div class="summary-item">

                                <span>Total Questions</span>

                                <strong><?= $totalQuestions ?></strong>

                            </div>

                            <div class="summary-item">

                                <span>Answered</span>

                                <strong class="text-success"
                                    id="modalAnswered">
                                </strong>

                            </div>

                            <div class="summary-item">

                                <span>Not Answered</span>

                                <strong class="text-danger"
                                    id="modalNotAnswered">
                                </strong>

                            </div>

                            <div class="summary-item">

                                <span>Time Left</span>

                                <strong class="text-primary"
                                    id="modalTime">
                                </strong>

                            </div>

                        </div>

                        <div class="warning-box">

                            <i class="bi bi-exclamation-circle-fill"></i>

                            Once submitted, you cannot modify your answers.

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-outline-secondary btn-continue"
                            data-bs-dismiss="modal">

                            Continue Test

                        </button>

                        <button
                            type="submit"
                            class="btn btn-submit"
                            id="confirmSubmit">

                            <i class="bi bi-check-circle-fill me-2"></i>

                            Submit Test

                        </button>

                    </div>

                </div>

            </div>

        </div>

        <input
            type="hidden"
            name="test_id"
            value="<?= $test_id ?>">

        <div class="container-fluid mt-4">

            <div class="row">

                <div class="col-lg-9">

                    <?php foreach ($questions as $index => $question): ?>

                        <div
                            class="question-card"
                            id="question<?= $index + 1 ?>">

                            <div class="question-number">

                                Question <?= $index + 1 ?> of <?= $totalQuestions ?>

                            </div>

                            <p class="fw-bold">

                                <?= nl2br(htmlspecialchars($question['question'])) ?>

                            </p>

                            <?php
                            $labels = [
                                1 => 'A',
                                2 => 'B',
                                3 => 'C',
                                4 => 'D'
                            ];

                            $options = [
                                1 => $question['option1'],
                                2 => $question['option2'],
                                3 => $question['option3'],
                                4 => $question['option4']
                            ];
                            ?>

                            <?php foreach ($options as $key => $value): ?>
                                <div class="form-check option">

                                    <div class="option-item">

                                        <input
                                            class="form-check-input answer-option"
                                            type="radio"
                                            name="answers[<?= $question['id'] ?>]"
                                            id="q<?= $question['id'] . $key ?>"
                                            value="<?= $key ?>">

                                        <label
                                            class="option-label"
                                            for="q<?= $question['id'] . $key ?>">

                                            <strong><?= $labels[$key] ?>.</strong>
                                            <?= htmlspecialchars($value) ?>

                                        </label>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="col-lg-3">

                    <div class="sticky-sidebar">

                        <!-- Questions Card -->
                        <div class="card palette mb-3">

                            <div class="card-header">
                                <strong>Questions</strong>
                            </div>

                            <!-- Scrollable Question Buttons -->
                            <div class="card-body text-center question-palette">

                                <?php for ($i = 1; $i <= $totalQuestions; $i++): ?>

                                    <button
                                        type="button"
                                        class="btn btn-outline-primary question-btn"
                                        data-target="<?= $i ?>">

                                        <?= $i ?>

                                    </button>

                                <?php endfor; ?>

                            </div>

                            <div class="card-footer d-flex justify-content-around align-items-center small fw-bold">

                                <span>
                                    Answered:
                                    <span id="answeredCount" class="text-success">0</span>
                                </span>

                                <span>
                                    Not Answered:
                                    <span id="notAnsweredCount" class="text-danger"><?= $totalQuestions ?></span>
                                </span>

                            </div>

                        </div>

                        <!-- Submit Card -->
                        <div class="card">

                            <div class="card-body">

                                <button
                                    type="button"
                                    class="btn btn-success w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#submitModal">

                                    Submit Test

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>

    <script>
        let remainingSeconds = <?= $remaining ?>;

        const timer = document.getElementById("timer");
        const form = document.getElementById("examForm");

        function updateTimer() {

            let hrs = Math.floor(remainingSeconds / 3600);
            let mins = Math.floor((remainingSeconds % 3600) / 60);
            let secs = remainingSeconds % 60;

            timer.innerHTML =
                String(hrs).padStart(2, '0') + ":" +
                String(mins).padStart(2, '0') + ":" +
                String(secs).padStart(2, '0');
            document.getElementById("modalTime").textContent =
                document.getElementById("timer").textContent;

            if (remainingSeconds <= 0) {
                form.submit();
                return;
            }

            remainingSeconds--;
        }

        updateTimer();
        setInterval(updateTimer, 1000);


        // Update count for Answered and Not answered questions
        function updateQuestionSummary() {

            // Count all answered questions
            const answered = document.querySelectorAll(".answer-option:checked").length;

            // Update Answered count
            document.getElementById("answeredCount").textContent = answered;

            // Update Not Answered count
            document.getElementById("notAnsweredCount").textContent =
                <?= $totalQuestions ?> - answered;
        }


        // =========================
        // Question Palette
        // =========================

        document.querySelectorAll(".question-btn").forEach(function(btn) {

            btn.addEventListener("click", function() {

                let target = document.getElementById(
                    "question" + this.dataset.target
                );

                if (target) {

                    target.scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });

                }

            });

        });


        // =========================
        // Answer Selection
        // =========================

        document.querySelectorAll(".answer-option").forEach(function(radio) {

            radio.addEventListener("change", function() {

                // Remove previous selection
                this.closest(".question-card")
                    .querySelectorAll(".option-item")
                    .forEach(function(item) {
                        item.classList.remove("selected");
                    });

                // Highlight current selection
                this.closest(".option-item").classList.add("selected");

                let card = this.closest(".question-card");

                card.style.border = "1px solid green";

                let number = card.id.replace("question", "");

                let palette =
                    document.querySelector(
                        '.question-btn[data-target="' + number + '"]'
                    );

                if (palette) {

                    palette.classList.remove("btn-outline-primary");
                    palette.classList.add("btn-success");

                }

                updateQuestionSummary();

            });

        });


        // =========================
        // Leave Warning
        // =========================

        window.onbeforeunload = function() {

            return "Test is in progress.";

        };

        form.addEventListener("submit", function() {

            window.onbeforeunload = null;

        });

        const submitModal = document.getElementById("submitModal");

        submitModal.addEventListener("show.bs.modal", function() {

            // Calculate answered questions
            let answered =
                document.querySelectorAll(".answer-option:checked").length;

            let notAnswered =
                <?= $totalQuestions ?> - answered;

            document.getElementById("modalAnswered").textContent = answered;

            document.getElementById("modalNotAnswered").textContent = notAnswered;

            document.getElementById("modalTime").textContent =
                document.getElementById("timer").textContent;

        });
    </script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>