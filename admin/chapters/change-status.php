<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
$chapter_id = (int)($_GET['id'] ?? 0);
$status = trim($_GET['status'] ?? '');
if (
    $chapter_id <= 0 ||
    !in_array($status, ['Active', 'Inactive'])
) {
    $_SESSION['error'] = "Invalid request.";
    header("Location:list.php");
    exit;
}
/*
|--------------------------------------------------------------------------
| Check Chapter Exists
|--------------------------------------------------------------------------
*/
$sql = "
SELECT
    id,
    chapter_name
FROM chapters
WHERE id = ?
LIMIT 1
";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $chapter_id
);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$chapter = mysqli_fetch_assoc($result);
if (!$chapter) {
    $_SESSION['error'] = "Chapter not found.";
    header("Location:list.php");
    exit;
}
mysqli_begin_transaction($conn);
try {
    /*
    |--------------------------------------------------------------------------
    | Update Chapter
    |--------------------------------------------------------------------------
    */
    $sql = "
    UPDATE chapters
    SET status = ?
    WHERE id = ?
    ";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $chapter_id
    );
    mysqli_stmt_execute($stmt);
    /*
    |--------------------------------------------------------------------------
    | Update Lessons
    |--------------------------------------------------------------------------
    */
    $sql = "
    UPDATE lessons
    SET status = ?
    WHERE chapter_id = ?
    ";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $chapter_id
    );
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['success'] =
        "Chapter '" .
        $chapter['chapter_name'] .
        "' and all related lessons updated to " .
        $status .
        ".";
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] =
        "Unable to update status.";
}
header("Location:list.php");
exit;
