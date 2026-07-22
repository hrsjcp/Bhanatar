<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$class_id = (int)($_GET['id'] ?? 0);

$status = trim(
    $_GET['status'] ?? ''
);

if(
    $class_id <= 0 ||
    !in_array(
        $status,
        ['Active', 'Inactive']
    )
)
{
    $_SESSION['error'] =
        "Invalid request.";

    header(
        "Location:list.php"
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

$stmt = mysqli_prepare(
    $conn,
    $sql
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $class_id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$class =
    mysqli_fetch_assoc($result);

if(!$class)
{
    $_SESSION['error'] =
        "Class not found.";

    header(
        "Location:list.php"
    );

    exit;
}

mysqli_begin_transaction($conn);

try
{
    /*
    |--------------------------------------------------------------------------
    | Update Class
    |--------------------------------------------------------------------------
    */

    $sql = "
    UPDATE classes
    SET status = ?
    WHERE id = ?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $class_id
    );

    mysqli_stmt_execute($stmt);

    /*
    |--------------------------------------------------------------------------
    | Update Subjects
    |--------------------------------------------------------------------------
    */

    $sql = "
    UPDATE subjects
    SET status = ?
    WHERE class_id = ?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $class_id
    );

    mysqli_stmt_execute($stmt);

    /*
    |--------------------------------------------------------------------------
    | Update Chapters
    |--------------------------------------------------------------------------
    */

    $sql = "
    UPDATE chapters ch
    INNER JOIN subjects s
        ON s.id = ch.subject_id
    SET ch.status = ?
    WHERE s.class_id = ?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $class_id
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
    INNER JOIN subjects s
        ON s.id = ch.subject_id
    SET l.status = ?
    WHERE s.class_id = ?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $status,
        $class_id
    );

    mysqli_stmt_execute($stmt);

    mysqli_commit($conn);

    $_SESSION['success'] =
        "Class '" .
        $class['class_name'] .
        "' and all related records updated to " .
        $status .
        ".";
}
catch(Exception $e)
{
    mysqli_rollback($conn);

    $_SESSION['error'] =
        "Unable to update status.";
}

header(
    "Location:list.php"
);

exit;