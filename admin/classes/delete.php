<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = "Invalid Class ID.";
    header(
        "Location: " .
            ADMIN_URL .
            "classes/list.php"
    );
    exit;
}
/*
|--------------------------------------------------------------------------
| Check Class Exists
|--------------------------------------------------------------------------
*/
$sql = "
SELECT
    id,
    class_name
FROM classes
WHERE id = ?
LIMIT 1
";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$class = mysqli_fetch_assoc($result);
if (!$class) {
    $_SESSION['error'] =
        "Class not found.";
    header(
        "Location: " .
            ADMIN_URL .
            "classes/list.php"
    );
    exit;
}
/*
|--------------------------------------------------------------------------
| Delete Class
|--------------------------------------------------------------------------
*/
$sql = "
DELETE FROM classes
WHERE id = ?
";
$stmt = mysqli_prepare(
    $conn,
    $sql
);
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] =
        "Class '" .
        $class['class_name'] .
        "' deleted successfully.";
} else {
    $_SESSION['error'] =
        "Unable to delete class.";
}
header(
    "Location: " .
        ADMIN_URL .
        "classes/list.php"
);
exit;
