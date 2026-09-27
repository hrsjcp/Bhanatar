<?php

require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("
    SELECT name, is_premium
    FROM students
    WHERE student_id = ?
");

$stmt->bind_param("s", $student_id);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

if (!$student || $student['is_premium'] != 1) {
    header("Location: premium_subscription.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Payment Successful</title>

    <?php include 'common_files/third_party_urls.php'; ?>

</head>

<body>

    <?php include 'common_files/navbar.php'; ?>

    <div class="container py-5 mt-5">

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card shadow border-0 text-center">

                    <div class="card-body py-5">

                        <i
                            class="bi bi-check-circle-fill text-success"
                            style="font-size:80px;">
                        </i>

                        <h2 class="fw-bold text-success mt-4">
                            Payment Successful!
                        </h2>

                        <p class="lead">
                            Congratulations <?= htmlspecialchars($student['name']) ?>!
                        </p>

                        <p class="text-muted">
                            Your Premium Membership has been activated successfully.
                        </p>

                        <div class="alert alert-success mt-4">

                            <i class="bi bi-star-fill me-2"></i>

                            You now have access to Premium content
                            for 1 year.

                        </div>

                        <a
                            href="index.php"
                            class="btn btn-primary mt-3">

                            Continue Learning

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php include 'common_files/footer.php'; ?>

</body>

</html>