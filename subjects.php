<?php
    require_once 'config/constants.php';
    require_once 'config/db.php';

    session_start();

    $class_id = (int)($_GET['class_id'] ?? 0);

    if($class_id <= 0)
    {
        header("Location: learning.php");
        exit;
    }

    $sql = "
    SELECT *
    FROM classes
    WHERE id = ?
    AND status = 'Active'
    LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $class_id
    );

    mysqli_stmt_execute($stmt);

    $class_result = mysqli_stmt_get_result($stmt);

    $class = mysqli_fetch_assoc($class_result);

    if(!$class)
    {
        die("Invalid Class");
    }

    $sql = "
    SELECT
        id,
        subject_name,
        description,
        icon,
        color
    FROM subjects
    WHERE class_id = ?
    AND status = 'Active'
    ORDER BY subject_name ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $class_id
    );

    mysqli_stmt_execute($stmt);

    $subjects_result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects | <?php echo SITE_NAME; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/footer.css">

    <style>

        body{
            background:#f8f9fa;
        }

        .page-header{
            background: linear-gradient(135deg,#1e2023,#0a58ca);
            color:#fff;
            padding:60px 0;
        }

        .subject-card{
            border:none;
            border-radius:15px;
            overflow:hidden;
            transition:.3s;
            box-shadow:0 4px 15px rgba(0,0,0,.08);
            height:100%;
        }

        .subject-card:hover{
            transform:translateY(-8px);
        }

        .subject-icon{
            font-size:55px;
        }

        .section-title{
            font-weight:700;
        }

        .breadcrumb-item a{
            text-decoration:none;
        }

    </style>
</head>
<body>

<?php include 'common_files/navbar.php'; ?>

<!-- Header -->
<section class="page-header">
    <div class="container text-center">

        <h1 class="fw-bold">
            <?php echo htmlspecialchars($class['class_name']); ?>
        </h1>

        <p class="lead mb-0">
            Select a subject to start learning
        </p>

    </div>
</section>

<!-- Breadcrumb -->
<div class="container mt-4">

    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.php">Home</a>
            </li>

            <li class="breadcrumb-item">
                <a href="learning.php">Learning</a>
            </li>

            <li class="breadcrumb-item active">
                <?php echo htmlspecialchars($class['class_name']); ?>
            </li>
        </ol>
    </nav>

</div>

<!-- Subjects -->
<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Available Subjects
            </h2>

            <p class="text-muted">
                Choose a subject and start your learning journey.
            </p>

        </div>

        <div class="row g-4">

            <?php 
                if(mysqli_num_rows($subjects_result) > 0)
                {
                    while($subject = mysqli_fetch_assoc($subjects_result))
                    {
            ?>

                <div class="col-lg-3 col-md-4 col-sm-6">

                    <div class="card subject-card">

                        <div class="card-body text-center p-4">

                            <i class="bi <?php echo $subject['icon']; ?>
                                      text-<?php echo $subject['color']; ?>
                                      subject-icon">
                            </i>

                            <h5 class="mt-3">
                                <?php echo $subject['subject_name']; ?>
                            </h5>

                            <p class="text-muted small">
                                <?php echo $subject['description']; ?>
                            </p>

                            <a href="chapters.php?class_id=<?php echo $class['id']; ?>&subject_id=<?php echo $subject['id']; ?>"
                               class="btn btn-outline-<?php echo $subject['color']; ?>">

                                View Chapters

                            </a>

                        </div>

                    </div>

                </div>

            <?php
                }
            }
            else
                {
            ?>
            <div class="col-12">

                <div class="alert alert-warning text-center">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                    No subjects available for this class.

                </div>

            </div>

            <?php
            }
            ?>

        </div>

    </div>

</section>

<!-- Features -->
<section class="bg-white py-5">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-4 mb-4">

                <i class="bi bi-journal-bookmark fs-1 text-primary"></i>

                <h4 class="mt-3">
                    Study Notes
                </h4>

                <p class="text-muted">
                    Easy-to-understand notes prepared by experts.
                </p>

            </div>

            <div class="col-md-4 mb-4">

                <i class="bi bi-camera-video fs-1 text-danger"></i>

                <h4 class="mt-3">
                    Video Lessons
                </h4>

                <p class="text-muted">
                    Learn concepts through engaging video content.
                </p>

            </div>

            <div class="col-md-4 mb-4">

                <i class="bi bi-patch-question fs-1 text-success"></i>

                <h4 class="mt-3">
                    Practice Questions
                </h4>

                <p class="text-muted">
                    Strengthen concepts with practice exercises.
                </p>

            </div>

        </div>

    </div>

</section>

<?php include 'common_files/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>