<?php
require_once 'config/constants.php';
session_start();

$class = isset($_GET['class']) ? (int)$_GET['class'] : 1;
$subject = isset($_GET['subject']) ? $_GET['subject'] : 'Mathematics';

/*
|--------------------------------------------------------------------------
| Temporary Static Data
| Later this will come from database
|--------------------------------------------------------------------------
*/

$chapters = [

    [
        'id' => 1,
        'title' => 'Chapter 1 : Real Numbers',
        'description' => 'Learn about natural numbers, integers, rational numbers and irrational numbers.'
    ],

    [
        'id' => 2,
        'title' => 'Chapter 2 : Polynomials',
        'description' => 'Introduction to polynomials, factors and algebraic expressions.'
    ],

    [
        'id' => 3,
        'title' => 'Chapter 3 : Pair of Linear Equations',
        'description' => 'Solve linear equations using graphical and algebraic methods.'
    ],

    [
        'id' => 4,
        'title' => 'Chapter 4 : Quadratic Equations',
        'description' => 'Understanding quadratic equations and their solutions.'
    ],

    [
        'id' => 5,
        'title' => 'Chapter 5 : Arithmetic Progressions',
        'description' => 'Learn sequences, series and arithmetic progression formulas.'
    ]

];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?php echo htmlspecialchars($subject); ?> Chapters |
    <?php echo SITE_NAME; ?>
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/footer.css">

<style>

body{
    background:#f8f9fa;
}

.page-header{
    background:linear-gradient(135deg,#1e2023,#0a58ca);
    color:#fff;
    padding:60px 0;
}

.chapter-card{
    border:none;
    border-radius:15px;
    transition:.3s;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

.chapter-card:hover{
    transform:translateY(-5px);
}

.chapter-number{
    width:70px;
    height:70px;
    border-radius:50%;
    background:#0d6efd;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    font-weight:bold;
    margin:auto;
}

.breadcrumb-item a{
    text-decoration:none;
}

.section-title{
    font-weight:700;
}

</style>

</head>
<body>

<?php include 'common_files/navbar.php'; ?>

<!-- Header -->

<section class="page-header">

    <div class="container text-center">

        <h1 class="fw-bold">
            <?php echo htmlspecialchars($subject); ?>
        </h1>

        <p class="lead mb-0">
            Standard <?php echo $class; ?> Learning Chapters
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

            <li class="breadcrumb-item">
                <a href="subjects.php?class=<?php echo $class; ?>">
                    Std <?php echo $class; ?>
                </a>
            </li>

            <li class="breadcrumb-item active">
                <?php echo htmlspecialchars($subject); ?>
            </li>

        </ol>

    </nav>

</div>

<!-- Chapters Section -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Available Chapters
            </h2>

            <p class="text-muted">
                Select a chapter and start learning.
            </p>

        </div>

        <div class="row g-4">

            <?php foreach($chapters as $chapter){ ?>

                <div class="col-lg-4 col-md-6">

                    <div class="card chapter-card h-100">

                        <div class="card-body text-center p-4">

                            <div class="chapter-number">
                                <?php echo $chapter['id']; ?>
                            </div>

                            <h5 class="mt-4">
                                <?php echo $chapter['title']; ?>
                            </h5>

                            <p class="text-muted">
                                <?php echo $chapter['description']; ?>
                            </p>

                            <a
                                href="lesson.php?class=<?php echo $class; ?>&subject=<?php echo urlencode($subject); ?>&chapter=<?php echo $chapter['id']; ?>"
                                class="btn btn-primary">

                                <i class="bi bi-book me-1"></i>

                                Start Learning

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</section>

<!-- Learning Features -->

<section class="bg-white py-5">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-3 mb-4">

                <i class="bi bi-file-earmark-text fs-1 text-primary"></i>

                <h5 class="mt-3">
                    Notes
                </h5>

                <p class="text-muted">
                    Detailed chapter notes.
                </p>

            </div>

            <div class="col-md-3 mb-4">

                <i class="bi bi-play-circle fs-1 text-danger"></i>

                <h5 class="mt-3">
                    Videos
                </h5>

                <p class="text-muted">
                    Video lectures for concepts.
                </p>

            </div>

            <div class="col-md-3 mb-4">

                <i class="bi bi-question-circle fs-1 text-success"></i>

                <h5 class="mt-3">
                    MCQs
                </h5>

                <p class="text-muted">
                    Practice questions.
                </p>

            </div>

            <div class="col-md-3 mb-4">

                <i class="bi bi-award fs-1 text-warning"></i>

                <h5 class="mt-3">
                    Tests
                </h5>

                <p class="text-muted">
                    Subject-wise assessments.
                </p>

            </div>

        </div>

    </div>

</section>

<?php include 'common_files/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>