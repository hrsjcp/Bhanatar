<?php

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';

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
        "Invalid Test ID.";

    header(
        "Location: list.php"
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
        "Location: list.php"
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
    $status != 'Inactive'
) {
    $_SESSION['error'] =
        "Invalid Status Value.";

    header(
        "Location: list.php"
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| Check Test Exists
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    id
FROM tests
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
        "Test not found.";

    header(
        "Location: list.php"
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| Update Status
|--------------------------------------------------------------------------
*/

$sql = "
UPDATE tests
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
        "Test status updated successfully.";
} else {
    $_SESSION['error'] =
        "Unable to update test status.";
}

header(
    "Location: list.php"
);

exit;
