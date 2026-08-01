<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

$sql = "
        SELECT
            id,
            class_name,
            description
        FROM classes
        WHERE status = 'Active'
        ORDER BY id ASC
        ";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning | <?php echo SITE_NAME; ?></title>

    <?php include 'common_files/third_party_urls.php'; ?>

    <style>
        body {
            background: #f8f9fa;
            font-family: "Noto Sans Gujarati", sans-serif;
        }

        .page-header {
            background: linear-gradient(135deg, #1e2023, #0a58ca);
            color: #fff;
            padding: 60px 0;
        }

        .class-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all .3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            height: 100%;
        }

        .class-card:hover {
            transform: translateY(-8px);
        }

        .class-icon {
            font-size: 50px;
            color: #0d6efd;
        }

        .card-footer-custom {
            background: #fff;
            border-top: 1px solid #eee;
        }

        .breadcrumb-item a {
            text-decoration: none;
        }

        .section-title {
            font-weight: 700;
        }
    </style>
</head>

<body>

    <?php include 'common_files/navbar.php'; ?>

    <!-- Header -->
    <section class="page-header mt-5">
        <div class="container text-center">

            <h1 class="fw-bold">
                Learning Classes
            </h1>

            <p class="lead mb-0">
                Select your class and start learning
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
                <li class="breadcrumb-item active">
                    Learning
                </li>
            </ol>
        </nav>
    </div>

    <!-- Classes Section -->
    <section class="py-4">

        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">
                    Choose Your Class
                </h2>

                <p class="text-muted">
                    Select a class to view available subjects and chapters.
                </p>
            </div>

            <div class="row g-4">

                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <div class="card class-card">

                                <div class="card-body text-center p-4">

                                    <i class="bi bi-mortarboard-fill class-icon"></i>

                                    <h4 class="mt-3">
                                        <?php echo htmlspecialchars($row['class_name']); ?>
                                    </h4>

                                    <p class="text-muted mb-2">
                                        <?php echo htmlspecialchars($row['description']); ?>
                                    </p>

                                    <a
                                        href="subjects.php?class_id=<?php echo $row['id']; ?>"
                                        class="btn btn-primary mt-2">

                                        Explore

                                        <i class="bi bi-arrow-right ms-1"></i>

                                    </a>

                                </div>

                            </div>

                        </div>
                    <?php
                    }
                } else {
                    ?>

                    <div class="col-12">

                        <div class="alert alert-warning text-center shadow-sm">

                            <i class="bi bi-exclamation-triangle-fill me-2"></i>

                            No classes available at the moment.

                        </div>

                    </div>

                <?php
                }
                ?>

            </div>

        </div>

    </section>

    <?php include 'common_files/direct_access.php'; ?>

    <?php include 'common_files/footer.php'; ?>


</body>

</html>