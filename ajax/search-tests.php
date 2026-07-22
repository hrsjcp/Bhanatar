<?php
require_once '../config/db.php';

/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET['class_id'])
    ||
    empty($_GET['class_id'])
) {
    echo '
    <div class="col-12">
        <div class="alert alert-danger">
            Please select class.
        </div>
    </div>';

    exit;
}

if (
    !isset($_GET['subject_id'])
    ||
    empty($_GET['subject_id'])
) {
    echo '
    <div class="col-12">
        <div class="alert alert-danger">
            Please select subject.
        </div>
    </div>';

    exit;
}

$class_id   = (int)$_GET['class_id'];
$subject_id = (int)$_GET['subject_id'];
$chapter_id = (int)($_GET['chapter_id'] ?? 0);

/*
|--------------------------------------------------------------------------
| Pagination
|--------------------------------------------------------------------------
*/

$records_per_page = 20;

$page =
    isset($_GET['page'])
    ?
    (int)$_GET['page']
    :
    1;

if ($page <= 0) {
    $page = 1;
}

$offset =
    ($page - 1)
    *
    $records_per_page;

/*
|--------------------------------------------------------------------------
| Total Records Query
|--------------------------------------------------------------------------
*/

if ($chapter_id > 0) {
    $count_sql = "
    SELECT COUNT(*) AS total
    FROM tests
    WHERE class_id = ?
    AND subject_id = ?
    AND chapter_id = ?
    AND status = 'Active'
    ";

    $count_stmt =
        mysqli_prepare(
            $conn,
            $count_sql
        );

    mysqli_stmt_bind_param(
        $count_stmt,
        "iii",
        $class_id,
        $subject_id,
        $chapter_id
    );
} else {
    $count_sql = "
    SELECT COUNT(*) AS total
    FROM tests
    WHERE class_id = ?
    AND subject_id = ?
    AND status = 'Active'
    ";

    $count_stmt =
        mysqli_prepare(
            $conn,
            $count_sql
        );

    mysqli_stmt_bind_param(
        $count_stmt,
        "ii",
        $class_id,
        $subject_id
    );
}

mysqli_stmt_execute(
    $count_stmt
);

$count_result =
    mysqli_stmt_get_result(
        $count_stmt
    );

$count_row =
    mysqli_fetch_assoc(
        $count_result
    );

$total_records =
    $count_row['total'];

$total_pages =
    ceil(
        $total_records
            /
            $records_per_page
    );

/*
|--------------------------------------------------------------------------
| Get Tests
|--------------------------------------------------------------------------
*/

if ($chapter_id > 0) {
    $sql = "
    SELECT *
    FROM tests
    WHERE class_id = ?
    AND subject_id = ?
    AND chapter_id = ?
    AND status = 'Active'
    ORDER BY id DESC
    LIMIT ?, ?
    ";

    $stmt =
        mysqli_prepare(
            $conn,
            $sql
        );

    mysqli_stmt_bind_param(
        $stmt,
        "iiiii",
        $class_id,
        $subject_id,
        $chapter_id,
        $offset,
        $records_per_page
    );
} else {
    $sql = "
    SELECT *
    FROM tests
    WHERE class_id = ?
    AND subject_id = ?
    AND status = 'Active'
    ORDER BY id DESC
    LIMIT ?, ?
    ";

    $stmt =
        mysqli_prepare(
            $conn,
            $sql
        );

    mysqli_stmt_bind_param(
        $stmt,
        "iiii",
        $class_id,
        $subject_id,
        $offset,
        $records_per_page
    );
}

mysqli_stmt_execute(
    $stmt
);

$result =
    mysqli_stmt_get_result(
        $stmt
    );

/*
|--------------------------------------------------------------------------
| No Tests Found
|--------------------------------------------------------------------------
*/

if (
    mysqli_num_rows($result) == 0
) {
    echo '
    <div class="col-12">

        <div class="alert alert-warning text-center">

            No tests found.

        </div>

    </div>';

    exit;
}

/*
|--------------------------------------------------------------------------
| Display Tests
|--------------------------------------------------------------------------
*/

while (
    $test =
    mysqli_fetch_assoc(
        $result
    )
) {
?>

    <div class="col-md-3">

        <div class="card h-100 shadow-sm">

            <div class="card-body">

                <div class="text-center mb-2">

                    <i
                        class="bi bi-pencil-square"
                        style="
                    font-size:50px;
                    color:#0d6efd;
                ">
                    </i>

                </div>

                <h5 class="text-center">

                    <?php
                    echo htmlspecialchars(
                        $test['test_name']
                    );
                    ?>

                </h5>

                <p
                    class="
                text-muted
                small
                text-center
                ">

                    <?php
                    echo htmlspecialchars(
                        $test['short_description']
                    );
                    ?>

                </p>

                <hr>

                <div class="small">

                    <p>
                        <strong>Type:</strong>
                        <?php echo $test['test_type']; ?>
                    </p>

                    <p>
                        <strong>Questions:</strong>
                        <?php echo $test['total_questions']; ?>
                    </p>

                    <p>
                        <strong>Marks:</strong>
                        <?php echo $test['total_marks']; ?>
                    </p>

                    <p>
                        <strong>Passing:</strong>
                        <?php echo $test['passing_marks']; ?>
                    </p>

                    <p>
                        <strong>Duration:</strong>
                        <?php echo $test['duration_minutes']; ?>
                        Minutes
                    </p>

                </div>

                <hr>

                <div class="d-grid">

                    <a
                        href="test.php?id=<?php echo $test['id']; ?>"
                        class="btn btn-primary">

                        Give Test

                    </a>

                </div>

            </div>

        </div>

    </div>

<?php
}
?>

<?php if ($total_pages > 1) { ?>

    <div class="col-12 mt-4">

        <nav>

            <ul class="pagination justify-content-center">

                <?php if ($page > 1) { ?>

                    <li class="page-item">

                        <a
                            class="page-link"
                            href="#"
                            onclick="
                        loadTests(
                            <?php echo $page - 1; ?>,
                            <?php echo $class_id; ?>,
                            <?php echo $subject_id; ?>,
                            <?php echo $chapter_id; ?>
                        );
                        return false;
                        ">

                            Previous

                        </a>

                    </li>

                <?php } ?>

                <?php
                for (
                    $i = 1;
                    $i <= $total_pages;
                    $i++
                ) {
                ?>

                    <li
                        class="
                page-item
                <?php
                    echo
                    $page == $i
                        ?
                        'active'
                        :
                        '';
                ?>
                ">

                        <a
                            class="page-link"
                            href="#"
                            onclick="
                    loadTests(
                        <?php echo $i; ?>,
                        <?php echo $class_id; ?>,
                        <?php echo $subject_id; ?>,
                        <?php echo $chapter_id; ?>
                    );
                    return false;
                    ">

                            <?php echo $i; ?>

                        </a>

                    </li>

                <?php
                }
                ?>

                <?php if ($page < $total_pages) { ?>

                    <li class="page-item">

                        <a
                            class="page-link"
                            href="#"
                            onclick="
                        loadTests(
                            <?php echo $page + 1; ?>,
                            <?php echo $class_id; ?>,
                            <?php echo $subject_id; ?>,
                            <?php echo $chapter_id; ?>
                        );
                        return false;
                        ">

                            Next

                        </a>

                    </li>

                <?php } ?>

            </ul>

        </nav>

    </div>

<?php } ?>