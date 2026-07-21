<?php
    require_once 'config/constants.php';
    require_once 'config/db.php';

    session_start();

    $class_id = (int)($_GET['class_id'] ?? 0);
    $subject_id = (int)($_GET['subject_id'] ?? 0);
    $chapter_id = (int)($_GET['chapter_id'] ?? 0);
    $next_chapter_id = (int)($_GET['next_chapter_id'] ?? 0);

    if($subject_id <= 0 || $chapter_id <= 0)
    {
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

    if(!$subject)
    {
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

    $sql = "
    SELECT
        id,
        chapter_name,
        description
    FROM chapters
    WHERE id = ?
    AND status = 'Active'
    LIMIT 1
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $chapter_id
    );

    mysqli_stmt_execute($stmt);

    $chapter = mysqli_stmt_get_result($stmt)->fetch_assoc();

    $sql = "
    SELECT
        id,
        lesson_no,
        lesson_title,
        short_description,
        lesson_content,
        video_url,
        notes_file,
        pdf_file
    FROM lessons
    WHERE chapter_id = ?
    AND status = 'Active'
    ORDER BY lesson_no ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $chapter_id
    );

    mysqli_stmt_execute($stmt);

    $lessons_result = mysqli_stmt_get_result($stmt); // Placeholder video URL, replace with actual video URL from database if available

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?php echo $chapter['chapter_name']; ?> |
    <?php echo SITE_NAME; ?>
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/footer.css">

<style>

body{
    background:#f4f6f9;
}

.lesson-header{
    background:linear-gradient(135deg,#1e2023,#0a58ca);
    color:white;
    padding:50px 0;
}

.lesson-card{
    border:none;
    border-radius:18px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
}

.section-title{
    font-weight:700;
    margin-bottom:20px;
}

.video-frame{
    border-radius:15px;
    overflow:hidden;
}

.chapter-content{
    line-height:1.9;
    font-size:16px;
}

.quick-note{
    border-left:5px solid #0d6efd;
    background:#eef5ff;
    padding:15px;
    border-radius:10px;
}

.progress{
    height:12px;
    border-radius:20px;
}

.lesson-sidebar-card{
    border:none;
    border-radius:15px;
}

.lesson-sidebar-card a{
    text-decoration:none;
}

.chapter-item{
    padding:12px;
    border-radius:10px;
    transition:.3s;
}

.chapter-item:hover{
    background:#f8f9fa;
}

.action-btn{
    border-radius:50px;
}

</style>

</head>

<body>

<?php include 'common_files/navbar.php'; ?>

<!-- HEADER -->

<section class="lesson-header">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h1 class="fw-bold">
                    <?php echo htmlspecialchars($chapter['chapter_name']); ?>
                </h1>

                <p class="mb-0">
                    <?php echo htmlspecialchars($subject['class_name']); ?> →
                    <?php echo htmlspecialchars($subject['subject_name']); ?>
                </p>

            </div>

            <div class="col-md-4">

                <div class="text-md-end">

                    <span class="badge bg-success p-2">
                        Learning
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- CONTENT -->

<div class="container my-5">

    <div class="row">

        <!-- LEFT CONTENT -->

        <div class="col-lg-8">

            <!-- Progress -->

            <!-- <div class="card lesson-card mb-4">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <strong>Chapter Progress</strong>
                        <span>35%</span>

                    </div>

                    <div class="progress mt-2">

                        <div class="progress-bar"
                             role="progressbar"
                             style="width:35%">
                        </div>

                    </div>

                </div>

            </div> -->
            <?php
                if(mysqli_num_rows($lessons_result) > 0)
                    {
                        while($lesson = mysqli_fetch_assoc($lessons_result))
                        {
            ?>

                <!-- Video -->

                <div class="card lesson-card mb-4">

                    <div class="card-body">

                        <h4 class="section-title">

                            <i class="bi bi-play-circle-fill text-danger"></i>

                            Video Lecture

                        </h4>

                        <div class="ratio ratio-16x9 video-frame">

                            <iframe
                                src="<?php echo htmlspecialchars($lesson['video_url']); ?>"
                                allowfullscreen>
                            </iframe>

                        </div>

                    </div>

                </div>

                <!-- Quick Notes -->

                <div class="card lesson-card mb-4">

                    <div class="card-body">

                        <h4 class="section-title">

                            <i class="bi bi-lightbulb-fill text-warning"></i>

                            Quick Notes

                        </h4>

                        <div class="quick-note">

                            Real Numbers include Rational Numbers
                            and Irrational Numbers.
                            Every integer is a rational number,
                            but every rational number is not an integer.

                        </div>

                    </div>

                </div>

                <!-- Learning Content -->

                <div class="card lesson-card mb-4">

                    <div class="card-body">

                        <h4 class="section-title">

                            <i class="bi bi-book-fill text-primary"></i>

                            Chapter Explanation

                        </h4>

                        <div class="chapter-content">

                            <p>
                                Real numbers are all numbers that can be found
                                on the number line. These include natural
                                numbers, whole numbers, integers, rational
                                numbers and irrational numbers.
                            </p>

                            <p>
                                Rational numbers can be expressed in the
                                form p/q where q ≠ 0.
                            </p>

                            <p>
                                Irrational numbers cannot be represented
                                as a simple fraction. Examples include
                                √2, π and e.
                            </p>

                            <p>
                                Understanding real numbers is the foundation
                                of algebra and higher mathematics.
                            </p>

                        </div>

                    </div>

                </div>

                <!-- Resources -->

                <div class="card lesson-card mb-4">

                    <div class="card-body">

                        <h4 class="section-title">

                            <i class="bi bi-download"></i>

                            Study Resources

                        </h4>

                        <div class="d-flex flex-wrap gap-3">

                            <a href="#"
                            class="btn btn-outline-primary action-btn">

                                <i class="bi bi-file-earmark-pdf"></i>

                                Download Notes

                            </a>

                            <a href="#"
                            class="btn btn-outline-success action-btn">

                                <i class="bi bi-cloud-download"></i>

                                Download PDF

                            </a>

                        </div>

                    </div>

                </div>

            <?php } } else { ?>

                <div class="alert alert-warning">
                    No lessons available for this chapter.
                </div>
            <?php } ?>

            <!-- Practice -->

            <div class="card lesson-card">

                <div class="card-body text-center">

                    <h4 class="mb-3">

                        <i class="bi bi-patch-question-fill text-success"></i>

                        Ready To Practice?

                    </h4>

                    <p class="text-muted">

                        Test your understanding with chapter wise MCQs.

                    </p>

                    <a href="chapter-test.php"
                       class="btn btn-success btn-lg action-btn">

                        Start Practice Test

                    </a>

                </div>

            </div>

        </div>

        <!-- SIDEBAR -->

        <div class="col-lg-4">

            <!-- Chapter List -->

            <div class="card lesson-sidebar-card mb-4">

                <div class="card-body">

                    <h5 class="mb-3">

                        <i class="bi bi-list-task"></i>

                        Chapters

                    </h5>

                    <?php 
                        foreach ($chapters_result as $chapter) {
                    ?>

                        <div class="chapter-item">

                            <a href="lesson.php?class_id=<?php echo $class_id; ?>&subject_id=<?php echo $subject_id; ?>&chapter_id=<?php echo $chapter['id']; ?>">

                                <?php echo htmlspecialchars($chapter['chapter_name']); ?>

                            </a>

                        </div>

                    <?php } ?>

                </div>

            </div>

            <!-- Subject Progress -->

            <div class="card lesson-sidebar-card mb-4">

                <div class="card-body text-center">

                    <i class="bi bi-trophy-fill text-warning fs-1"></i>

                    <h5 class="mt-3">
                        Subject Progress
                    </h5>

                    <h2 class="text-success">
                        65%
                    </h2>

                    <p class="text-muted">
                        Great work. Keep learning.
                    </p>

                </div>

            </div>

            <!-- Next Chapter -->

            <div class="card lesson-sidebar-card">

                <div class="card-body text-center">

                    <h5>
                        Next Chapter
                    </h5>

                    <p class="text-muted">
                        Polynomials
                    </p>

                    <a href="#"
                       class="btn btn-primary">

                        Continue

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'common_files/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>