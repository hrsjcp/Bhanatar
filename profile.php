<?php
require_once "config/constants.php";
require_once "config/db.php";
require_once 'common_files/auth_admin.php';
require_once 'common_files/auth_student.php';
requireStudent();

$student_id = $_SESSION['student_id'];

//==============================
// Student Details
//==============================
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=? LIMIT 1");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    session_destroy();
    header("Location: login.php");
    exit;
}

//==============================
// Statistics
//==============================

// Total Tests
$stmt = $conn->prepare("
SELECT COUNT(*) total
FROM test_attempts
WHERE student_id=?
");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$totalTests = $stmt->get_result()->fetch_assoc()['total'];

// Passed Tests
$stmt = $conn->prepare("
SELECT COUNT(*) total
FROM test_attempts
WHERE student_id=?
AND percentage>=35
");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$passedTests = $stmt->get_result()->fetch_assoc()['total'];

// Average Percentage
$stmt = $conn->prepare("
SELECT AVG(percentage) avgPer
FROM test_attempts
WHERE student_id=?
");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$average = round($row['avgPer'], 2);

// Recent Tests
$stmt = $conn->prepare("
SELECT
t.test_name,
s.subject_name,
ta.score,
ta.total_questions,
ta.percentage,
ta.submitted_at,
ta.id as attempt_id,
ta.test_id
FROM test_attempts ta
LEFT JOIN tests t ON ta.test_id=t.id
LEFT JOIN subjects s ON t.subject_id=s.id
WHERE ta.student_id=?
ORDER BY ta.id DESC
LIMIT 10
");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$recentTests = $stmt->get_result();

// Queries
$stmt = $conn->prepare("
SELECT q.*
FROM queries q
JOIN students s ON q.student_id = s.id
WHERE s.student_id=?
ORDER BY id DESC
LIMIT 10
");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$queries = $stmt->get_result();

$pageTitle = "My Profile";

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>My Profile</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .profile-card {

            border: 0;

            border-radius: 20px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);

        }

        .profile-header {

            background: linear-gradient(135deg, #0d6efd, #4a90ff);

            color: white;

            padding: 40px;

            border-radius: 20px 20px 0 0;

        }

        .avatar {

            width: 90px;

            height: 90px;

            border-radius: 50%;

            background: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 40px;

            color: #0d6efd;

            margin: auto;

        }

        .stat-card {

            border: 0;

            border-radius: 15px;

            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);

            transition: .3s;

        }

        .stat-card:hover {

            transform: translateY(-5px);

        }

        .table {

            background: white;

        }

        .badge {

            font-size: 13px;

        }
    </style>

</head>

<body>

    <?php include "common_files/navbar.php"; ?>

    <div class="container py-4 mt-5">

        <div class="card profile-card mb-4">

            <div class="profile-header text-center">

                <div class="avatar mb-3">

                    <i class="bi bi-person-fill"></i>

                </div>

                <h3>

                    <?= htmlspecialchars($student['name']) ?>

                </h3>

                <p class="mb-1">

                    <?= htmlspecialchars($student['student_id']) ?>

                </p>

                <span class="badge bg-light text-dark">

                    <?= htmlspecialchars($student['standard']) ?>

                </span>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>

                                <th width="180">

                                    Student ID

                                </th>

                                <td>

                                    <?= htmlspecialchars($student['student_id']) ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    Name

                                </th>

                                <td>

                                    <?= htmlspecialchars($student['name']) ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    Email

                                </th>

                                <td>

                                    <?= htmlspecialchars($student['email']) ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    Mobile

                                </th>

                                <td>

                                    <?= htmlspecialchars($student['mobile_number']) ?>

                                </td>

                            </tr>

                        </table>

                    </div>

                    <div class="col-md-6">

                        <table class="table table-borderless">

                            <tr>

                                <th width="180">

                                    Standard

                                </th>

                                <td>

                                    <?= htmlspecialchars($student['standard']) ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    Reason

                                </th>

                                <td>

                                    <?= htmlspecialchars($student['reason_for_join']) ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    Joined

                                </th>

                                <td>

                                    <?= date("d M Y", strtotime($student['added_date'])) ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    Status

                                </th>

                                <td>

                                    <?php

                                    if ($student['status'] == "Active") {

                                        echo '<span class="badge bg-success">Active</span>';
                                    } else {

                                        echo '<span class="badge bg-danger">Suspended</span>';
                                    }

                                    ?>

                                </td>

                            </tr>

                        </table>

                    </div>

                </div>

                <div class="text-end">

                    <button class="btn btn-primary disabled">

                        <i class="bi bi-pencil-square"></i>

                        Edit Profile

                    </button>

                    <button class="btn btn-warning disabled">

                        <i class="bi bi-key-fill"></i>

                        Change Password

                    </button>

                </div>

            </div>

        </div>

        <div class="row mb-4">

            <div class="col-md-4">

                <div class="card stat-card">

                    <div class="card-body text-center">

                        <h2>

                            <?= $totalTests ?>

                        </h2>

                        <p class="mb-0">

                            Total Tests

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card stat-card">

                    <div class="card-body text-center">

                        <h2 class="text-success">

                            <?= $passedTests ?>

                        </h2>

                        <p class="mb-0">

                            Passed

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card stat-card">

                    <div class="card-body text-center">

                        <h2 class="text-primary">

                            <?= $average ?>%

                        </h2>

                        <p class="mb-0">

                            Average Percentage

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <ul class="nav nav-tabs mb-3">

            <li class="nav-item">

                <button
                    class="nav-link active"
                    data-bs-toggle="tab"
                    data-bs-target="#tests">

                    Recent Tests

                </button>

            </li>

            <li class="nav-item">

                <button
                    class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#queries">

                    My Queries

                </button>

            </li>

        </ul>

        <div class="tab-content">

            <!-- ========================= -->
            <!-- Recent Tests -->
            <!-- ========================= -->

            <div class="tab-pane fade show active" id="tests">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-primary text-white">

                        <h5 class="mb-0">
                            <i class="bi bi-journal-check"></i>
                            Recent Test Attempts
                        </h5>

                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">

                                    <tr>

                                        <th>#</th>

                                        <th>Test</th>

                                        <th>Subject</th>

                                        <th>Score</th>

                                        <th>%</th>

                                        <th>Date</th>

                                        <th>Status</th>

                                        <th></th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php

                                    if ($recentTests->num_rows > 0) {

                                        $i = 1;

                                        while ($test = $recentTests->fetch_assoc()) {

                                    ?>

                                            <tr>

                                                <td><?= $i++ ?></td>

                                                <td><?= htmlspecialchars($test['test_name'] ? $test['test_name'] : '-') ?></td>

                                                <td><?= htmlspecialchars($test['subject_name'] ? $test['subject_name'] : '-') ?></td>

                                                <td>

                                                    <?= $test['score'] ?>

                                                    /

                                                    <?= $test['total_questions'] ?>

                                                </td>

                                                <td>

                                                    <?= $test['percentage'] ?>%

                                                </td>

                                                <td>

                                                    <?= date("d M Y", strtotime($test['submitted_at'])) ?>

                                                </td>

                                                <td>

                                                    <?php

                                                    if ($test['percentage'] >= 35) {

                                                        echo '<span class="badge bg-success">Passed</span>';
                                                    } else {

                                                        echo '<span class="badge bg-danger">Failed</span>';
                                                    }

                                                    ?>

                                                </td>

                                                <td>

                                                    <a
                                                        href="result.php?test_id=<?= $test['test_id'] ?>&attempt_id=<?= $test['attempt_id'] ?>"
                                                        class="btn btn-sm btn-outline-primary">

                                                        <i class="bi bi-eye"></i>

                                                        View

                                                    </a>

                                                </td>

                                            </tr>

                                        <?php

                                        }
                                    } else {

                                        ?>

                                        <tr>

                                            <td colspan="8" class="text-center py-4">

                                                No Tests Attempted.

                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ========================= -->
            <!-- My Queries -->
            <!-- ========================= -->

            <div class="tab-pane fade" id="queries">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-success text-white">

                        <h5 class="mb-0">

                            <i class="bi bi-chat-dots-fill"></i>

                            My Queries

                        </h5>

                    </div>

                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-hover mb-0">

                                <thead class="table-light">

                                    <tr>

                                        <th>#</th>

                                        <th>Title</th>

                                        <th>Category</th>

                                        <th>Status</th>

                                        <th>Date</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php

                                    if ($queries->num_rows > 0) {

                                        $i = 1;

                                        while ($q = $queries->fetch_assoc()) {

                                    ?>

                                            <tr>

                                                <td><?= $i++ ?></td>

                                                <td><?= htmlspecialchars($q['title']) ?></td>

                                                <td><?= htmlspecialchars($q['category']) ?></td>

                                                <td>

                                                    <?php

                                                    if ($q['status'] == "Completed") {

                                                        echo '<span class="badge bg-success">Completed</span>';
                                                    } elseif ($q['status'] == "Work In Progress") {

                                                        echo '<span class="badge bg-warning text-dark">Work In Progress</span>';
                                                    } else {

                                                        echo '<span class="badge bg-secondary">New</span>';
                                                    }

                                                    ?>

                                                </td>

                                                <td>

                                                    <?= date("d M Y", strtotime($q['added_at'])) ?>

                                                </td>

                                            </tr>

                                        <?php

                                        }
                                    } else {

                                        ?>

                                        <tr>

                                            <td colspan="5" class="text-center py-4">

                                                No Queries Found.

                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <footer class="mt-5">

        <div class="container">

            <div class="text-center text-muted py-4">

                © <?= date("Y") ?>

                Learning Portal

            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>