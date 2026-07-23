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

if(
    !isset($_GET['id'])
    ||
    empty($_GET['id'])
)
{
    $_SESSION['error'] =
        "Invalid Test ID.";

    header(
        "Location: list.php"
    );

    exit;
}

$id =
    (int)$_GET['id'];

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

if(
    mysqli_stmt_num_rows(
        $stmt
    ) == 0
)
{
    $_SESSION['error'] =
        "Test not found.";

    header(
        "Location: list.php"
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| Delete Test
|--------------------------------------------------------------------------
*/

$sql = "
DELETE FROM tests
WHERE id = ?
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

if(
    mysqli_stmt_execute(
        $stmt
    )
)
{
    $_SESSION['success'] =
        "Test deleted successfully.";
}
else
{
    $_SESSION['error'] =
        "Unable to delete test.";
}

header(
    "Location: list.php"
);

exit;