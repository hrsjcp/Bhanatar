<?php
require_once 'config/constants.php';
require_once 'config/db.php';
session_start();
$test_id = isset($_GET['test_id']) ? (int)$_GET['test_id'] : 0;
$attempt_id = isset($_GET['attempt_id']) ? (int)$_GET['attempt_id'] : 0;
if ($test_id <= 0 || $attempt_id <= 0) {
    require 'page-not-found.php';
    exit;
}
// Fetch Attempt
$stmt = $conn->prepare("
SELECT ta.*,
    t.test_name,
    t.test_type,
    t.passing_marks
FROM test_attempts ta
JOIN tests t ON ta.test_id = t.id
WHERE ta.id=?
AND ta.test_id=?
");
$stmt->bind_param("ii", $attempt_id, $test_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
if (!$result) {
    require 'page-not-found.php';
    exit;
}
$result['total_marks'] = $result['max_score'];
$result['correct'] = $result['correct_answers'];
$result['wrong'] = $result['wrong_answers'];
$result['not_answered'] = $result['unanswered'];
$pass = $result['score'] >= ($result['passing_marks'] ?? 0);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Result</title>
    <?php include 'common_files/third_party_urls.php'; ?>
    <style>
        body {
            background: #f4f7fb
        }

        .hero {
            background: linear-gradient(135deg, #0d6efd, #4d8cff);
            color: #fff;
            border-radius: 18px;
            padding: 35px
        }

        .cardx {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08)
        }

        .stat {
            padding: 18px;
            border-radius: 12px;
            text-align: center;
            background: #f8f9fa
        }

        .score {
            font-size: 60px;
            font-weight: bold
        }

        .pdf-hide {
            display: none !important;
        }
    </style>
</head>

<body>
    <div id="resultPDF" class="container py-5">
        <div class="hero mb-4 text-center">
            <h2><?= htmlspecialchars($result['test_name']) ?></h2>
            <p class="mb-2"><?= htmlspecialchars($result['test_type']) ?></p>
            <div class="score"><?= $result['score'] ?> / <?= $result['total_marks'] ?></div>
            <h3>
                <?php if ($pass) { ?>
                    <span class="badge bg-success fs-5">PASSED</span>
                <?php } else { ?>
                    <span class="badge bg-danger fs-5">FAILED</span>
                <?php } ?>
            </h3>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="cardx stat">
                    <h6>Percentage</h6>
                    <h2><?= $result['percentage'] ?>%</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="cardx stat">
                    <h6>Correct</h6>
                    <h2 class="text-success"><?= $result['correct'] ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="cardx stat">
                    <h6>Wrong</h6>
                    <h2 class="text-danger"><?= $result['wrong'] ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="cardx stat">
                    <h6>Not Answered</h6>
                    <h2 class="text-warning"><?= $result['not_answered'] ?></h2>
                </div>
            </div>
        </div>
        <div class="cardx mt-4">
            <h4 class="mb-3">Performance Summary</h4>
            <div class="mb-3">
                <label>Score</label>
                <div class="progress" style="height:22px">
                    <div class="progress-bar <?= $pass ? 'bg-success' : 'bg-danger' ?>" role="progressbar"
                        style="width:<?= $result['percentage'] ?>%">
                        <?= $result['percentage'] ?>%
                    </div>
                </div>
            </div>
            <table class="table table-bordered">
                <tr>
                    <th>Total Questions</th>
                    <td><?= $result['total_marks'] ?></td>
                </tr>
                <tr>
                    <th>Obtained Marks</th>
                    <td><?= $result['score'] ?></td>
                </tr>
                <tr>
                    <th>Passing Marks</th>
                    <td><?= $result['passing_marks'] ?></td>
                </tr>
                <tr>
                    <th>Submitted At</th>
                    <td><?= $result['submitted_at'] ?></td>
                </tr>
            </table>
            <div class="d-flex gap-3 flex-wrap">
                <a href="review-test.php?attempt_id=<?= $attempt_id ?>" class="btn btn-primary review-btn">
                    <i class="bi bi-eye"></i> Review Answers
                </a>
                <a href="tests.php" class="btn btn-success back-btn">
                    <i class="bi bi-pencil-square"></i> Back to Tests
                </a>
                <button
                    class="btn btn-danger no-print"
                    onclick="downloadResult()">
                    <i class="bi bi-file-earmark-pdf"></i>
                    Download Result
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-house"></i> Home
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadResult() {
            const downloadButton = document.querySelector(".no-print");
            const backButton = document.querySelector(".back-btn");
            const reviewButton = document.querySelector(".review-btn");
            if (downloadButton)
                downloadButton.classList.add("pdf-hide");
            if (backButton)
                backButton.classList.add("pdf-hide");
            if (reviewButton)
                reviewButton.classList.add("pdf-hide");
            const element = document.getElementById("resultPDF");
            const opt = {
                margin: 0.3,
                filename: "Result.pdf",
                image: {
                    type: "jpeg",
                    quality: 1
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    scrollY: 0
                },
                jsPDF: {
                    unit: "in",
                    format: "a4",
                    orientation: "portrait"
                }
            };
            html2pdf()
                .set(opt)
                .from(element)
                .save()
                .then(function() {
                    if (downloadButton)
                        downloadButton.classList.remove("pdf-hide");
                    if (backButton)
                        backButton.classList.remove("pdf-hide");
                    if (reviewButton)
                        reviewButton.classList.remove("pdf-hide");
                });
        }
    </script>
</body>

</html>