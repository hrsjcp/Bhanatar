<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
$subject_id = (int)($_GET['id'] ?? 0);
$status = trim($_GET['status'] ?? '');
if (
    $subject_id <= 0 ||
    !in_array($status, ['Active', 'Inactive'])
) {
    $_SESSION['error'] = "Invalid request.";
    header("Location:list.php");
    exit;
}
/*
|--------------------------------------------------------------------------
| Check Subject Exists
|--------------------------------------------------------------------------
*/
$sql = "
SELECT
    id,
    subject_name
FROM subjects
WHERE id = ?
LIMIT 1
";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "i",
    $subject_id
);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$subject = mysqli_fetch_assoc($result);
if (!$subject) {
    $_SESSION['error'] = "Subject not found.";
    header("Location:list.php");
    exit;
}
mysqli_begin_transaction($conn);
try {
    /*
    |--------------------------------------------------------------------------
    | Update Subject
    |--------------------------------------------------------------------------
    */
    $sql = "
    UPDATE subjects
    SET status = ?
    WHERE id = ?
    ";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $subject_id
    );
    mysqli_stmt_execute($stmt);
    /*
    |--------------------------------------------------------------------------
    | Update Chapters
    |--------------------------------------------------------------------------
    */
    $sql = "
    UPDATE chapters
    SET status = ?
    WHERE subject_id = ?
    ";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $subject_id
    );
    mysqli_stmt_execute($stmt);
    /*
    |--------------------------------------------------------------------------
    | Update Lessons
    |--------------------------------------------------------------------------
    */
    $sql = "
    UPDATE lessons l
    INNER JOIN chapters ch
        ON ch.id = l.chapter_id
    SET l.status = ?
    WHERE ch.subject_id = ?
    ";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $subject_id
    );
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    $_SESSION['success'] =
        "Subject '" .
        $subject['subject_name'] .
        "' and all related chapters and lessons updated to " .
        $status .
        ".";
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] =
        "Unable to update status.";
}
header("Location:list.php");
exit;
