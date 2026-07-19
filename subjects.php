<?php
require_once 'config/constants.php';
session_start();

$class = isset($_GET['class']) ? (int)$_GET['class'] : 1;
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
            Standard <?php echo $class; ?>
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
                Std <?php echo $class; ?>
            </li>
        </ol>
    </nav>

</div>

<?php

/*
    Later this data will come from database.
*/

$subjects = [

    [
        'name' => 'Mathematics',
        'icon' => 'bi-calculator',
        'color' => 'primary'
    ],

    [
        'name' => 'Science',
        'icon' => 'bi-flask',
        'color' => 'success'
    ],

    [
        'name' => 'English',
        'icon' => 'bi-book',
        'color' => 'danger'
    ],

    [
        'name' => 'Gujarati',
        'icon' => 'bi-journal-text',
        'color' => 'warning'
    ],

    [
        'name' => 'Hindi',
        'icon' => 'bi-translate',
        'color' => 'secondary'
    ],

    [
        'name' => 'Social Science',
        'icon' => 'bi-globe-central-south-asia',
        'color' => 'info'
    ],

    [
        'name' => 'Sanskrit',
        'icon' => 'bi-mortarboard',
        'color' => 'dark'
    ],

    [
        'name' => 'Computer',
        'icon' => 'bi-laptop',
        'color' => 'primary'
    ]
];

?>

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

            <?php foreach($subjects as $subject){ ?>

                <div class="col-lg-3 col-md-4 col-sm-6">

                    <div class="card subject-card">

                        <div class="card-body text-center p-4">

                            <i class="bi <?php echo $subject['icon']; ?>
                                      text-<?php echo $subject['color']; ?>
                                      subject-icon">
                            </i>

                            <h5 class="mt-3">
                                <?php echo $subject['name']; ?>
                            </h5>

                            <p class="text-muted small">
                                Notes, Chapters, Videos & Practice Material
                            </p>

                            <a href="chapters.php?class=<?php echo $class; ?>&subject=<?php echo urlencode($subject['name']); ?>"
                               class="btn btn-outline-<?php echo $subject['color']; ?>">

                                View Chapters

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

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