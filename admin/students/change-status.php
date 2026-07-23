<?php

require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

requireAdmin();

/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET['id'])
    ||
    empty($_GET['id'])
) {
    $_SESSION['error'] =
        "Invalid Student ID.";

    header(
        "Location: show-student"
    );

    exit;
}

if (
    !isset($_GET['status'])
    ||
    empty($_GET['status'])
) {
    $_SESSION['error'] =
        "Invalid Status.";

    header(
        "Location: show-student"
    );

    exit;
}

$id =
    (int)$_GET['id'];

$status =
    trim($_GET['status']);

if (
    $status != 'Active'
    &&
    $status != 'Suspended'
) {
    $_SESSION['error'] =
        "Invalid Status Value.";

    header(
        "Location: show-student"
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| Check Student Exists
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    id
FROM students
WHERE id = ?
LIMIT 1
";

$stmt =
    mysqli_prepare(
        $conn,
        $sql
    );

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute(
    $stmt
);

mysqli_stmt_store_result(
    $stmt
);

if (
    mysqli_stmt_num_rows(
        $stmt
    ) == 0
) {
    $_SESSION['error'] =
        "Student not found.";

    header(
        "Location: show-student"
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| Update Status
|--------------------------------------------------------------------------
*/

$sql = "
UPDATE students
SET status = ?
WHERE id = ?
";

$stmt =
    mysqli_prepare(
        $conn,
        $sql
    );

mysqli_stmt_bind_param(
    $stmt,
    "si",
    $status,
    $id
);

if (
    mysqli_stmt_execute(
        $stmt
    )
) {
    $_SESSION['success'] =
        "Student status updated successfully.";
} else {
    $_SESSION['error'] =
        "Unable to update student status.";
}

header(
    "Location: show-student"
);

exit;
