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

$stmt = $conn->prepare("
SELECT
t.*,
c.class_name,
s.subject_name,
ch.chapter_name
FROM tests t
JOIN classes c ON t.class_id=c.id
JOIN subjects s ON t.subject_id=s.id
LEFT JOIN chapters ch ON t.chapter_id=ch.id
WHERE t.id=? AND t.status='Active'
");
$stmt->bind_param("i", $test_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    require 'page-not-found.php';
    exit;
}

$test = $result->fetch_assoc();

if (($test['is_premium']===1) && !($_SESSION['subscription_type'] === 'premium-user')) {
    header("Location: premium-subscription.php");
}

$instructions = trim($test['instructions']);
if ($instructions == "") {
    $instructionList = [
        "Read every question carefully before answering.",
        "Timer starts immediately after clicking Start Test.",
        "Each question carries equal marks.",
        "There is no negative marking unless mentioned.",
        "Do not refresh or close the browser.",
        "Test will auto submit when time expires.",
        "Ensure a stable internet connection.",
        "You can review answers before final submission."
    ];
} else {
    $instructionList = preg_split('/\r\n|\r|\n/', $instructions);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($test['test_name']) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb
        }

        .hero {
            background: linear-gradient(135deg, #0d6efd, #4f8cff);
            color: #fff;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        .cardx {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
            margin-bottom: 25px;
        }

        .info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
        }

        .label {
            font-size: 13px;
            color: #6c757d
        }

        .value {
            font-size: 20px;
            font-weight: 700
        }

        li {
            margin-bottom: 12px
        }

        .start-btn {
            height: 55px;
            font-size: 18px;
            font-weight: 600
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <div class="hero mb-4">
            <div class="row align-items-center">
                <div class="col-md-9">
                    <span class="badge bg-warning text-dark mb-3"><?= htmlspecialchars($test['test_type']) ?></span>
                    <?php if($test['is_premium']===1) { ?>
                        <span class="badge bg-danger mb-3">Premium</span>
                    <?php } else { ?>
                        <span class="badge bg-warning text-dark mb-3">Free</span>
                    <?php } ?>
                    <h2><?= htmlspecialchars($test['test_name']) ?></h2>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($test['short_description'])) ?></p>
                </div>
                <div class="col-md-3 text-md-end mt-3 mt-md-0">
                    <i class="bi bi-journal-check" style="font-size:70px"></i>
                </div>
            </div>
        </div>

        <div class="cardx">
            <h4 class="mb-4"><i class="bi bi-info-circle text-primary"></i> Test Information</h4>

            <div class="row g-3">
                <?php
                $items = [
                    ["Class", $test['class_name']],
                    ["Subject", $test['subject_name']],
                    ["Chapter", $test['chapter_name'] ?: '-'],
                    ["Questions", $test['total_questions']],
                    ["Duration", $test['duration_minutes'] . " Minutes"],
                    ["Total Marks", $test['total_marks']],
                    ["Passing Marks", $test['passing_marks']],
                    ["Negative Marking", "No"]
                ];
                foreach ($items as $i) {
                ?>
                    <div class="col-md-3 col-6">
                        <div class="info">
                            <div class="label"><?= $i[0] ?></div>
                            <div class="value"><?= htmlspecialchars((string)$i[1]) ?></div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="cardx">
            <h4><i class="bi bi-card-text text-success"></i> Before You Start</h4>
            <p>Please read all the instructions carefully before beginning your examination.</p>
            <ul>
                <!-- <?php foreach ($instructionList as $ins) {
                    if (trim($ins) != "") { ?>
                        <li><?= htmlspecialchars(trim($ins)) ?></li>
                <?php }
                } ?> -->
                <li>Please read all questions carefully before answering.</li>
                <li>Ensure you have a stable internet connection and complete the test within the allotted time.</li>
                <li>You can navigate between questions and change your answers anytime before submitting the test.</li>
                <li>Once submitted or when the time expires, your test will be automatically finalized and cannot be modified.</li>
            </ul><hr>
            <p style="font-weight: bold; color: green; text-align: center;">We wish you all the best for your examination!</p>
        </div>

        <div class="cardx">
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="agree">
                <label class="form-check-label fw-semibold" for="agree">
                    I have read and understood all the instructions.
                </label>
            </div>

            <button class="btn btn-success w-100 start-btn" disabled id="startBtn">
                <i class="bi bi-play-circle-fill"></i> Start Test
            </button>
        </div>

    </div>

    <div class="modal fade" id="confirmModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Start Test</h5>
                </div>
                <div class="modal-body">
                    The timer will start immediately after you continue.
                    <br><br>
                    Are you sure you want to begin?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <a href="start-test.php?id=<?= $test_id ?>" class="btn btn-success">Yes, Start Test</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const agree = document.getElementById('agree');
        const btn = document.getElementById('startBtn');
        agree.addEventListener('change', () => btn.disabled = !agree.checked);

        btn.addEventListener('click', () => {
            new bootstrap.Modal(document.getElementById('confirmModal')).show();
        });
    </script>

</body>

</html>