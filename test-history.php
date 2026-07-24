<?php
require_once 'config/constants.php';
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

/*
===========================================================
Required Table:
test_attempts

Columns:
id
student_id
test_id
total_questions
score
percentage
status
started_at
submitted_at
===========================================================
*/

$sql = "SELECT
            ta.*,
            t.test_name,
            t.test_type
        FROM test_attempts ta
        INNER JOIN tests t ON t.id = ta.test_id
        WHERE ta.student_id = ?
        ORDER BY ta.submitted_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Test History</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        .table thead {
            background: #0d6efd;
            color: #fff;
        }

        .badge-pass {
            background: #198754;
        }

        .badge-fail {
            background: #dc3545;
        }
    </style>

</head>

<body>

    <div class="container py-5">

        <div class="card">

            <div class="card-header bg-primary text-white">

                <h3 class="mb-0">
                    <i class="bi bi-clock-history"></i>
                    My Test History
                </h3>

            </div>

            <div class="card-body">

                <?php if ($result->num_rows == 0) { ?>

                    <div class="alert alert-warning text-center">

                        <h5>No Test Attempt Found</h5>

                        <p class="mb-0">
                            You haven't attempted any test yet.
                        </p>

                    </div>

                    <a href="tests.php" class="btn btn-primary">
                        Start First Test
                    </a>

                <?php } else { ?>

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead>

                                <tr>

                                    <th>#</th>

                                    <th>Test Name</th>

                                    <th>Test Type</th>

                                    <th>Score</th>

                                    <th>Percentage</th>

                                    <th>Status</th>

                                    <th>Attempt Date</th>

                                    <th width="130">Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                $i = 1;

                                while ($row = $result->fetch_assoc()) {

                                ?>

                                    <tr>

                                        <td><?= $i++ ?></td>

                                        <td><?= htmlspecialchars($row['test_name']) ?></td>

                                        <td><?= htmlspecialchars($row['test_type']) ?></td>

                                        <td>
                                            <?= $row['score'] ?>
                                            /
                                            <?= $row['total_questions'] ?>
                                        </td>

                                        <td>

                                            <span class="fw-bold">
                                                <?= $row['percentage'] ?>%
                                            </span>

                                        </td>

                                        <td>

                                            <?php if ($row['status'] == "Pass") { ?>

                                                <span class="badge badge-pass">
                                                    PASS
                                                </span>

                                            <?php } else { ?>

                                                <span class="badge badge-fail">
                                                    FAIL
                                                </span>

                                            <?php } ?>

                                        </td>

                                        <td>

                                            <?= date("d M Y h:i A", strtotime($row['submitted_at'])) ?>

                                        </td>

                                        <td>

                                            <a href="result.php?attempt=<?= $row['id'] ?>"
                                                class="btn btn-sm btn-primary">

                                                View Result

                                            </a>

                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                <?php } ?>

                <div class="mt-4">

                    <a href="tests.php" class="btn btn-success">

                        <i class="bi bi-arrow-left"></i>

                        Back to Tests

                    </a>

                </div>

            </div>

        </div>

    </div>

</body>

</html>