<?php
require_once 'config/constants.php';
require_once 'common_files/auth_admin.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | <?php echo SITE_NAME; ?></title>
    <?php include 'common_files/third_party_urls.php'; ?>
    <style>
        body {
            background: #f8f9fa;
        }

        .hero-section {
            background: linear-gradient(135deg, #1e2023, #0a58ca);
            color: #fff;
            padding: 80px 0;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .feature-card:hover {
            transform: translateY(-8px);
        }

        .feature-icon {
            font-size: 60px;
            color: #0d6efd;
        }

        .section-title {
            font-weight: 700;
        }
    </style>
</head>

<body>
    <?php include 'common_files/navbar.php'; ?>
    <!-- Hero Section -->
    <section class="hero-section text-center mt-5">
        <div class="container">
            <h1 class="display-4 fw-bold">
                Welcome to Learning Portal
            </h1>
            <p class="lead mt-3">
                Learn Subjects, Practice Tests and Improve Your Knowledge.
            </p>
            <a href="learning.php" class="btn btn-light mt-3">
                Start Learning
            </a>
            <a href="tests.php" class="btn btn-light mt-3">
                Give Tests
            </a>
        </div>
    </section>
    <!-- Main Features -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Explore Portal</h2>
                <p class="text-muted">
                    Choose what you want to do today
                </p>
            </div>
            <div class="row g-4">
                <!-- Learning -->
                <div class="col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-5">
                            <i class="bi bi-book-half feature-icon"></i>
                            <h3 class="mt-4">
                                Learning
                            </h3>
                            <p class="text-muted">
                                Browse Classes → Subjects → Chapters and learn
                                with structured content.
                            </p>
                            <a href="learning.php" class="btn btn-primary">
                                View Learning
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Tests -->
                <div class="col-md-6">
                    <div class="card feature-card h-100">
                        <div class="card-body text-center p-5">
                            <i class="bi bi-pencil-square feature-icon"></i>
                            <h3 class="mt-4">
                                Tests
                            </h3>
                            <p class="text-muted">
                                Take online tests subject-wise and evaluate
                                your performance.
                            </p>
                            <a href="tests.php" class="btn btn-success">
                                View Tests
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About -->
    <section class="bg-white py-5 card m-2">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold">
                        How It Works?
                    </h2>
                    <ul class="mt-4">
                        <li>Select Your Class</li>
                        <li>Choose Subject</li>
                        <li>Study Learning Material</li>
                        <li>Attempt Subject Tests</li>
                        <li>Track Your Progress</li>
                    </ul>
                </div>
                <div class="col-md-6 text-center">
                    <i class="bi bi-journal-check"
                        style="font-size:140px;color:#0d6efd;">
                    </i>
                </div>
            </div>
        </div>
    </section>
    <?php include 'common_files/footer.php'; ?>
</body>

</html>