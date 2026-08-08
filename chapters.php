<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';
$class_id = (int)($_GET['class_id'] ?? 0);
$subject_id = (int)($_GET['subject_id'] ?? 0);
if ($subject_id <= 0) {
    header("Location: learning.php");
    exit;
}
$sql = "
    SELECT
        s.id,
        s.subject_name,
        s.description,
        c.class_name,
        c.id AS class_id
    FROM subjects s
    INNER JOIN classes c
        ON c.id = s.class_id
    WHERE s.id = ?
    AND s.status = 'Active'
    LIMIT 1
    ";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $subject_id
);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$subject = mysqli_fetch_assoc($result);
if (!$subject) {
    die("Invalid Subject");
}
$sql = "
    SELECT
        id,
        chapter_name,
        description
    FROM chapters
    WHERE subject_id = ?
    AND status = 'Active'
    ORDER BY id ASC
    ";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $subject_id
);
mysqli_stmt_execute($stmt);
$chapters_result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo htmlspecialchars($subject['subject_name']); ?> Chapters |
        <?php echo SITE_NAME; ?>
    </title>
    <?php include 'common_files/third_party_urls.php'; ?>
    <style>
        body {
            background: #f8f9fa;
        }

        .page-header {
            background: linear-gradient(135deg, #1e2023, #0a58ca);
            color: #fff;
            padding: 60px 0;
        }

        .chapter-card {
            border: none;
            border-radius: 15px;
            transition: .3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .chapter-card:hover {
            transform: translateY(-5px);
        }

        .chapter-number {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #0d6efd;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin: auto;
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
                <?php echo htmlspecialchars($subject['subject_name']); ?>
            </h1>
            <p class="lead mb-0">
                <?php echo $subject['class_name']; ?> <?php echo $subject['subject_name']; ?> Subject Learning Chapters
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
                    <a href="subjects.php?class=<?php echo $subject['class_name']; ?>">
                        <?php echo $subject['class_name']; ?>
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    <?php echo htmlspecialchars($subject['subject_name']); ?>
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
                <?php foreach ($chapters_result as $chapter) { ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card chapter-card h-100">
                            <div class="card-body text-center p-4">
                                <!-- <div class="chapter-number">
                                    <?php echo $chapter['id']; ?>
                                </div> -->
                                <h5>
                                    <?php echo $chapter['chapter_name']; ?>
                                </h5>
                                <p class="text-muted">
                                    <?php echo $chapter['description']; ?>
                                </p>
                                <a
                                    href="lesson.php?class_id=<?php echo urlencode($subject['class_id']); ?>&subject_id=<?php echo urlencode($subject['id']); ?>&chapter_id=<?php echo $chapter['id']; ?>"
                                    class="btn btn-primary">
                                    <i class="bi bi-book me-1"></i>
                                    Start Learning
                                </a>
                            </div>
                        </div>
                    </div>
                <?php }
                if (mysqli_num_rows($chapters_result) == 0) {
                ?>
                    <div class="col-12">
                        <div class="alert alert-warning text-center">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            No chapters available for this subject.
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <!-- Learning Features -->
    <section class="bg-white py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <a href="study-notes.php" class="text-decoration-none text-dark">
                        <i class="bi bi-file-earmark-text fs-1 text-primary"></i>
                        <h5 class="mt-3">
                            Notes
                        </h5>
                        <p class="text-muted">
                            Detailed chapter notes.
                        </p>
                    </a>
                </div>
                <div class="col-md-3 mb-4">
                    <a href="video-lessons.php" class="text-decoration-none text-dark">
                        <i class="bi bi-play-circle fs-1 text-danger"></i>
                        <h5 class="mt-3">
                            Videos
                        </h5>
                        <p class="text-muted">
                            Video lectures for concepts.
                        </p>
                    </a>
                </div>
                <div class="col-md-3 mb-4" class="text-decoration-none text-dark">
                    <a href="practice-questions.php" class="text-decoration-none text-dark">
                        <i class="bi bi-question-circle fs-1 text-success"></i>
                        <h5 class="mt-3">
                            MCQs
                        </h5>
                        <p class="text-muted">
                            Practice questions.
                        </p>
                    </a>
                </div>
                <div class="col-md-3 mb-4" class="text-decoration-none text-dark">
                    <a href="tests.php" class="text-decoration-none text-dark">
                        <i class="bi bi-award fs-1 text-warning"></i>
                        <h5 class="mt-3">
                            Tests
                        </h5>
                        <p class="text-muted">
                            Give assessments.
                        </p>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php include 'common_files/footer.php'; ?>
</body>

</html>