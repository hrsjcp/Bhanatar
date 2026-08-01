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
| Fetch Notes
|--------------------------------------------------------------------------
*/

$sql = "
SELECT

    l.id,
    l.notes_file,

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

    <title>Study Notes</title>

    <?php include 'common_files/third_party_urls.php'; ?>

    <style>
        body {
            background: #f8f9fa;
        }

        .page-title {
            font-weight: 700;
        }

        .note-card {
            border: none;
            border-radius: 15px;
            transition: .3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .note-card:hover {
            transform: translateY(-5px);
        }

        .chapter-title {
            font-size: 18px;
            font-weight: 600;
        }
    </style>

</head>

<body>

    <?php include 'common_files/navbar.php'; ?>

    <div class="container py-5 mt-5">

        <div class="text-center mb-5">

            <h1 class="page-title">

                Study Notes

            </h1>

            <p class="text-muted">

                Browse notes and improve your learning.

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

                        <div class="card note-card h-100">

                            <div class="card-body">

                                <div class="text-center mb-3">

                                    <i class="bi bi-journal-bookmark-fill
                                  text-primary"
                                        style="font-size:50px;">
                                    </i>

                                </div>

                                <hr>

                                <p class="mb-2">

                                    <strong>
                                        Class:
                                    </strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['class_name']
                                    );
                                    ?>

                                </p>

                                <p class="mb-2">

                                    <strong>
                                        Subject:
                                    </strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['subject_name']
                                    );
                                    ?>

                                </p>

                                <p class="mb-2">

                                    <strong>
                                        Chapter:
                                    </strong>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['chapter_name']
                                    );
                                    ?>

                                </p>

                            </div>

                            <div class="card-footer bg-white border-0">

                                <a
                                    href="uploads/notes/<?php echo $row['notes_file']; ?>"
                                    target="_blank"
                                    class="btn btn-primary w-100">

                                    <i class="bi bi-eye"></i>

                                    View Notes

                                </a>

                            </div>

                        </div>

                    </div>

                <?php
                }
            } else {
                ?>

                <div class="col-12">

                    <div class="alert alert-warning text-center">

                        No study notes available.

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