<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

/*
|--------------------------------------------------------------------------
| Pagination
|--------------------------------------------------------------------------
*/

$records_per_page = 32;

$page = (int)($_GET['page'] ?? 1);

if ($page <= 0) {
    $page = 1;
}

$offset =
    ($page - 1) *
    $records_per_page;

/*
|--------------------------------------------------------------------------
| Total Records
|--------------------------------------------------------------------------
*/

$count_sql = "
SELECT COUNT(*) total

FROM lessons l

JOIN chapters ch
    ON ch.id = l.chapter_id

JOIN subjects s
    ON s.id = ch.subject_id

JOIN classes c
    ON c.id = s.class_id

WHERE
    l.status='Active'
    AND l.video_url IS NOT NULL
    AND l.video_url <> ''
";

$count_result =
    mysqli_query(
        $conn,
        $count_sql
    );

$total_records =
    mysqli_fetch_assoc(
        $count_result
    )['total'];

$total_pages =
    ceil(
        $total_records /
            $records_per_page
    );

/*
|--------------------------------------------------------------------------
| Fetch Videos
|--------------------------------------------------------------------------
*/

$sql = "
SELECT

    l.id,
    l.lesson_title,
    l.video_url,

    c.class_name,

    s.subject_name,

    ch.chapter_name

FROM lessons l

JOIN chapters ch
    ON ch.id = l.chapter_id

JOIN subjects s
    ON s.id = ch.subject_id

JOIN classes c
    ON c.id = s.class_id

WHERE
    l.status='Active'
    AND l.video_url IS NOT NULL
    AND l.video_url <> ''

LIMIT $offset,
      $records_per_page
";

$result =
    mysqli_query(
        $conn,
        $sql
    );

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Video Lectures</title>

    <?php include 'common_files/third_party_urls.php'; ?>

    <style>
        body {
            background: #f5f7fb;
        }

        .page-title {
            font-weight: 700;
            color: #2d3748;
        }

        .video-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: .3s;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .video-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .12);
        }

        .video-header {
            background: linear-gradient(135deg,
                    #fef2f2,
                    #fee2e2);

            text-align: center;
            padding: 0px;
        }

        .video-icon {
            font-size: 55px;
            color: #dc2626;
        }

        .lesson-title {
            font-size: 17px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
            min-height: 48px;
        }

        .video-info {
            font-size: 14px;
            color: #4b5563;
        }

        .video-info strong {
            color: #111827;
        }

        .watch-btn {
            background: #dc2626;
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .watch-btn:hover {
            background: #b91c1c;
        }

        .pagination .page-link {
            color: #dc2626;
        }

        .pagination .active .page-link {
            background: #dc2626;
            border-color: #dc2626;
        }

        .lesson-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
        }
    </style>

</head>

<body>

    <?php include 'common_files/navbar.php'; ?>

    <div class="container py-5 mt-5">

        <div class="text-center mb-5">

            <h1 class="page-title">

                Video Lectures

            </h1>

            <p class="text-muted">

                Watch chapter-wise video lectures and learn better.

            </p>

        </div>

        <div class="row g-4">

            <?php

            if (mysqli_num_rows($result) > 0) {
                while (
                    $row =
                    mysqli_fetch_assoc(
                        $result
                    )
                ) {
            ?>

                    <div class="col-lg-3 col-md-6">
                        <div class="card video-card h-100">
                            <div class="video-header">
                                <div class="card lesson-card">
                                    <div class="card-body" style="padding: 0px;">
                                        <div class="ratio ratio-16x9 video-frame">
                                            <iframe
                                                src="<?php echo htmlspecialchars($row['video_url']); ?>"
                                                allowfullscreen>
                                            </iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body" style="padding: 8px 0px 8px 15px;">
                                <div class="video-info mb-1">
                                    <strong>Lesson:</strong>
                                    <?php echo htmlspecialchars($row['lesson_title']); ?>
                                </div>

                                <div class="video-info mb-1">
                                    <strong>Class:</strong>
                                    <?php echo htmlspecialchars($row['class_name']); ?>
                                </div>

                                <div class="video-info mb-1">
                                    <strong>Subject:</strong>
                                    <?php echo htmlspecialchars($row['subject_name']); ?>
                                </div>

                                <div class="video-info mb-1">
                                    <strong>Lesson:</strong>
                                    <?php echo htmlspecialchars($row['chapter_name']); ?>
                                </div>

                            </div>
                        </div>

                    </div>

                <?php
                }
            } else {
                ?>

                <div class="col-12">

                    <div class="alert alert-warning text-center">

                        No video lectures available.

                    </div>

                </div>

            <?php
            }
            ?>

        </div>

        <!-- Pagination -->

        <?php if ($total_pages > 1) { ?>

            <nav class="mt-5">

                <ul class="pagination justify-content-center">

                    <?php

                    for (
                        $i = 1;
                        $i <= $total_pages;
                        $i++
                    ) {
                    ?>

                        <li
                            class="page-item
                <?php
                        echo ($i == $page)
                            ? 'active'
                            : '';
                ?>">

                            <a
                                class="page-link"
                                href="?page=<?php echo $i; ?>">

                                <?php echo $i; ?>

                            </a>

                        </li>

                    <?php
                    }
                    ?>

                </ul>

            </nav>

        <?php } ?>

    </div>

    <?php include 'common_files/direct_access.php' ?>

    <?php include 'common_files/footer.php'; ?>

</body>

</html>