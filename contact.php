<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

$student_id = $_SESSION['student_db_id'] ?? $_SESSION['student_id_db'] ?? 0;

if (!$student_id && !isAdmin()) {
    header("Location: login.php");
    exit;
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title == '' || $category == '' || $description == '') {

        $error = "Please fill all required fields.";
    } elseif (strlen($description) < 20) {

        $error = "Description must contain at least 20 characters.";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO queries
            (
                student_id,
                title,
                category,
                description,
                status
            )
            VALUES
            (
                ?,?,?,?,
                'New'
            )
        ");

        $stmt->bind_param(
            "isss",
            $student_id,
            $title,
            $category,
            $description
        );

        if ($stmt->execute()) {

            $success = "Your query has been submitted successfully.";

            $_POST = [];
        } else {

            $error = "Unable to submit your query.";
        }
    }
}

$stmt = $conn->prepare("
SELECT *
FROM queries
WHERE student_id=?
ORDER BY added_at DESC
");

$stmt->bind_param("i", $student_id);
$stmt->execute();
$queryResult = $stmt->get_result();
?>

<!doctype html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>

        Contact Us |
        <?php echo SITE_NAME; ?>

    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="assets/css/footer.css">

    <style>
        body {

            background: #f8f9fa;

        }

        .hero-section {

            background: linear-gradient(135deg, #1e2023, #0a58ca);

            padding: 70px 0;

            color: #fff;

        }

        .card {

            border: none;

            border-radius: 15px;

            box-shadow: 0 5px 18px rgba(0, 0, 0, .08);

        }

        .info-card {

            background: #ffffff;

            border-left: 2px solid #0d6efd;

            border-radius: 12px;

            padding: 10px;

            margin-bottom: 10px;

        }

        .info-card i {

            font-size: 28px;

            color: #0d6efd;

        }

        .section-title {

            font-weight: 700;

        }

        .form-control,
        .form-select {

            padding: 12px;

        }

        .btn-primary {

            padding: 10px 25px;

        }

        .table th {

            white-space: nowrap;

        }
    </style>

</head>

<body>

    <?php include 'common_files/navbar.php'; ?>

    <section class="hero-section text-center mt-5">

        <div class="container">

            <h1 class="display-5 fw-bold">

                Contact Us

            </h1>

            <p class="lead mt-3">

                Need help?
                Have suggestions?
                Raise your query and we'll get back to you.

            </p>

        </div>

    </section>

    <div class="container py-5">

        <div class="row g-4">

            <!-- LEFT PANEL -->

            <div class="col-lg-4">

                <div class="card">

                    <div class="card-body">

                        <h3 class="section-title mb-4">

                            Contact Information

                        </h3>

                        <div class="info-card">

                            <div class="d-flex">

                                <i class="bi bi-envelope-fill me-3"></i>

                                <div>

                                    <h6>Email</h6>

                                    support@bhanatar.com

                                </div>

                            </div>

                        </div>
                        <hr>

                        <div class="info-card">

                            <div class="d-flex">

                                <i class="bi bi-telephone-fill me-3"></i>

                                <div>

                                    <h6>Phone</h6>

                                    +91 98257 55123

                                </div>

                            </div>

                        </div>
                        <hr>

                        <div class="info-card">

                            <div class="d-flex">

                                <i class="bi bi-geo-alt-fill me-3"></i>

                                <div>

                                    <h6>Office</h6>

                                    Ahmedabad, GJ

                                </div>

                            </div>

                        </div>
                        <hr>

                        <div class="info-card">

                            <div class="d-flex">

                                <i class="bi bi-clock-fill me-3"></i>

                                <div>

                                    <h6>Support Hours</h6>

                                    Monday - Saturday

                                    <br>

                                    09:00 AM - 06:00 PM

                                </div>

                            </div>

                        </div>
                        <hr>

                        <div class="info-card">

                            <div class="d-flex">

                                <i class="bi bi-chat-dots-fill me-3"></i>

                                <div>

                                    <h6>Average Response</h6>

                                    Usually within 24 Hours

                                </div>

                            </div>

                        </div>
                        <hr>

                        <div class="info-card">

                            <div class="d-flex">

                                <i class="bi bi-shield-check me-3"></i>

                                <div>

                                    <h6>Support</h6>

                                    Our support team will carefully review every query.

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT PANEL -->

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <div>
                                <h3 class="section-title mb-1">
                                    Submit Your Query
                                </h3>

                                <p class="text-muted mb-0">
                                    Fill all details correctly.
                                </p>
                            </div>

                            <a href="#myRequests" class="btn btn-outline-primary">
                                <i class="bi bi-list-check"></i>
                                My Requests
                            </a>

                        </div>
                        <hr>

                        <?php if ($success) { ?>

                            <div class="alert alert-success">

                                <?= $success ?>

                            </div>

                        <?php } ?>

                        <?php if ($error) { ?>

                            <div class="alert alert-danger">

                                <?= $error ?>

                            </div>

                        <?php } ?>

                        <form method="post">

                            <div class="mb-3">

                                <label class="form-label">

                                    Title

                                    <span class="text-danger">*</span>

                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    maxlength="255"
                                    required
                                    value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Category

                                    <span class="text-danger">*</span>

                                </label>

                                <select
                                    class="form-select"
                                    name="category"
                                    required>

                                    <option value="">Select Category</option>

                                    <?php

                                    $categories = [
                                        "General",
                                        "Technical Issue",
                                        "Learning Content",
                                        "Payment",
                                        "Suggestion",
                                        "Account",
                                        "Other"
                                    ];

                                    foreach ($categories as $cat) {

                                        $selected = (($_POST['category'] ?? '') == $cat) ? "selected" : "";

                                        echo "<option $selected>$cat</option>";
                                    }

                                    ?>

                                </select>

                            </div>

                            <div class="mb-4">

                                <label class="form-label">

                                    Description

                                    <span class="text-danger">*</span>

                                </label>

                                <textarea
                                    class="form-control"
                                    rows="8"
                                    maxlength="1000"
                                    name="description"
                                    required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

                                <div class="form-text">

                                    Minimum 20 characters.

                                </div>

                            </div>

                            <div class="d-flex justify-content-between">

                                <a
                                    href="index.php"
                                    class="btn btn-secondary">

                                    <i class="bi bi-arrow-left"></i>

                                    Back

                                </a>

                                <button
                                    class="btn btn-primary">

                                    <i class="bi bi-send-fill"></i>

                                    Submit Query

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        <!-- ============================= -->
        <!-- My Submitted Queries -->
        <!-- ============================= -->

        <div class="row mt-5" id="myRequests">

            <div class="col-12">

                <div class="card">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>

                                <h3 class="section-title mb-1">
                                    <i class="bi bi-list-check text-primary"></i>
                                    My Submitted Queries
                                </h3>

                                <small class="text-muted">
                                    Below are all the queries you have submitted.
                                </small>

                            </div>

                            <span class="badge bg-primary fs-6">

                                Total :
                                <?php echo $queryResult->num_rows; ?>

                            </span>

                        </div>

                        <?php if ($queryResult->num_rows > 0) { ?>

                            <div class="table-responsive">

                                <table class="table table-hover table-bordered align-middle">

                                    <thead class="table-dark">

                                        <tr>

                                            <th width="60">
                                                #
                                            </th>

                                            <th>
                                                Title
                                            </th>

                                            <th width="180">
                                                Category
                                            </th>

                                            <th width="180">
                                                Status
                                            </th>

                                            <th width="180">
                                                Submitted On
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php

                                        $i = 1;

                                        while ($row = $queryResult->fetch_assoc()) {

                                        ?>

                                            <tr>

                                                <td>

                                                    <?php echo $i++; ?>

                                                </td>

                                                <td>

                                                    <strong>

                                                        <?php echo htmlspecialchars($row['title']); ?>

                                                    </strong>

                                                    <br>

                                                    <small class="text-muted">

                                                        <?php

                                                        if (strlen($row['description']) > 80) {

                                                            echo substr(htmlspecialchars($row['description']), 0, 80) . " ...";
                                                        } else {

                                                            echo htmlspecialchars($row['description']);
                                                        }

                                                        ?>

                                                    </small>

                                                </td>

                                                <td>

                                                    <span class="badge bg-secondary">

                                                        <?php echo htmlspecialchars($row['category']); ?>

                                                    </span>

                                                </td>

                                                <td>

                                                    <?php

                                                    if ($row['status'] == "New") {

                                                    ?>

                                                        <span class="badge bg-warning text-dark">

                                                            <i class="bi bi-hourglass"></i>

                                                            New

                                                        </span>

                                                    <?php

                                                    } elseif ($row['status'] == "Work In Progress") {

                                                    ?>

                                                        <span class="badge bg-primary">

                                                            <i class="bi bi-tools"></i>

                                                            Work In Progress

                                                        </span>

                                                    <?php

                                                    } else {

                                                    ?>

                                                        <span class="badge bg-success">

                                                            <i class="bi bi-check-circle"></i>

                                                            Completed

                                                        </span>

                                                    <?php

                                                    }

                                                    ?>

                                                </td>

                                                <td>

                                                    <?php

                                                    echo date(

                                                        "d M Y",

                                                        strtotime($row['added_at'])

                                                    );

                                                    ?>

                                                    <br>

                                                    <small class="text-muted">

                                                        <?php

                                                        echo date(

                                                            "h:i A",

                                                            strtotime($row['added_at'])

                                                        );

                                                        ?>

                                                    </small>

                                                </td>

                                            </tr>

                                        <?php

                                        }

                                        ?>

                                    </tbody>

                                </table>

                            </div>

                        <?php } else { ?>

                            <div class="text-center py-5">

                                <i class="bi bi-inbox display-1 text-secondary"></i>

                                <h4 class="mt-4">

                                    No Queries Submitted

                                </h4>

                                <p class="text-muted">

                                    You haven't submitted any queries yet.

                                </p>

                            </div>

                        <?php } ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php include 'common_files/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>