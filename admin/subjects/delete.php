<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$subject_id = (int)($_GET['id'] ?? 0);

if($subject_id <= 0)
{
    $_SESSION['error'] =
        "Invalid Subject ID.";

    header(
        "Location: " .
        ADMIN_URL .
        "subjects/list.php"
    );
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

if(!$subject)
{
    $_SESSION['error'] =
        "Subject not found.";

    header(
        "Location: " .
        ADMIN_URL .
        "subjects/list.php"
    );
    exit;
}

/*
|--------------------------------------------------------------------------
| Delete Subject + Chapters
|--------------------------------------------------------------------------
*/

mysqli_begin_transaction($conn);

try
{
    /*
    |--------------------------------------------------------------------------
    | Delete Chapters
    |--------------------------------------------------------------------------
    */

    $sql = "
    DELETE FROM chapters
    WHERE subject_id = ?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $subject_id
    );

    mysqli_stmt_execute($stmt);

    /*
    |--------------------------------------------------------------------------
    | Delete Subject
    |--------------------------------------------------------------------------
    */

    $sql = "
    DELETE FROM subjects
    WHERE id = ?
    LIMIT 1
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $subject_id
    );

    mysqli_stmt_execute($stmt);

    mysqli_commit($conn);

    $_SESSION['success'] =
        "Subject '" .
        $subject['subject_name'] .
        "' and all related chapters deleted successfully.";
}
catch(Exception $e)
{
    mysqli_rollback($conn);

    $_SESSION['error'] =
        "Unable to delete subject.";
}

header(
    "Location: " .
    ADMIN_URL .
    "subjects/list.php"
);
exit;