<?php
require_once '../config/db.php';
require_once '../common_files/auth_admin.php';
require_once '../common_files/auth_student.php';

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

                <div class="row">
                    <div class="col-4 text-center mb-2">

                        <i
                            class="bi bi-pencil-square"
                            style="
                        font-size:50px;
                        color:<?php echo $test['is_premium']===1 ? '#e9e914' : '#0d6efd'; ?>;
                    ">
                        </i>

                    </div>

                    <div class="col-8" style="display:flex; justify-content:center; flex-direction: column;">
                        <h6>

                            <?php
                            echo htmlspecialchars(
                                $test['test_name']
                            );
                            ?>

                        </h6>

                        <p
                            class="
                    text-muted
                    small
                    ">

                            <?php
                            echo htmlspecialchars(
                                $test['short_description']
                            );
                            ?>

                        </p>
                    </div>
                </div>

                <hr style="margin-top: 0px;">

                <div class="small">

                    <div class="row">
                        <p class="col-6">
                            <strong>Type:</strong>
                            <?php echo $test['test_type']; ?>
                        </p>

                        <p class="col-6 text-center">
                            <strong>
                                <?php if($test['is_premium'] === 1) { ?>
                                    <span class="badge bg-warning">Premium</span>
                                <?php } else { ?>
                                    <span class="badge bg-primary">Free</span>
                                <?php } ?>
                            </strong>
                        </p>
                    </div>

                    <div class="row">
                        <p class="col-6">
                            <strong>Que:</strong>
                            <?php echo $test['total_questions']; ?>
                        </p>

                        <p class="col-6">
                            <strong>Time:</strong>
                            <?php echo $test['duration_minutes']; ?>
                        Min
                    </p>
                    </div>

                    <div class="row">
                        <p class="col-6">
                            <strong>Marks:</strong>
                            <?php echo $test['total_marks']; ?>
                        </p>

                        <p class="col-6">
                            <strong>Passing:</strong>
                            <?php echo $test['passing_marks']; ?>
                        </p>
                    </div>

                </div>

                <hr>

                <div class="d-grid">
                    <?php if(isAdmin() || isStudent()) { ?>
                        <?php if(($test['is_premium']===1) && !($_SESSION['subscription_type'] === 'premium-user')) { ?>
                            <a
                                href="premium-subscription.php"
                                class="btn btn-warning">
                                Premium Subscription
                            </a>
                        <?php } else { ?>
                            <a
                                href="test.php?id=<?php echo $test['id']; ?>"
                                class="btn btn-primary">
                                Give Test
                            </a>
                        <?php } } else { ?>
                        <a
                            href="login.php"
                            class="btn btn-outline-primary">
                            Login to give test
                        </a>
                    <?php } ?>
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