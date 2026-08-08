<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
$lesson_id = (int)($_GET['id'] ?? 0);
$status = trim($_GET['status'] ?? '');
if (
    $lesson_id <= 0 ||
    !in_array($status, ['Active', 'Inactive'])
) {
    $_SESSION['error'] = "Invalid request.";
    header("Location:list.php");
    exit;
}
/*
|--------------------------------------------------------------------------
| Check Lesson Exists
|--------------------------------------------------------------------------
*/
$sql = "
SELECT
    id,
    lesson_title
FROM lessons
WHERE id = ?
LIMIT 1
";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $lesson_id
);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$lesson = mysqli_fetch_assoc($result);
if (!$lesson) {
    $_SESSION['error'] = "Lesson not found.";
    header("Location:list.php");
    exit;
}
mysqli_begin_transaction($conn);
try {
    /*
    |--------------------------------------------------------------------------
    | Update Lesson
    |--------------------------------------------------------------------------
    */
    $sql = "
    UPDATE lessons
    SET status = ?
    WHERE id = ?
    ";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $lesson_id
    );
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['success'] =
        "Lesson '" .
        $lesson['lesson_title'] .
        "' updated to " .
        $status .
        ".";
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] =
        "Unable to update status.";
}
header("Location:list.php");
exit;
