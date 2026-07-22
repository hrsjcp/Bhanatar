<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$student_id = (int)($_GET['id'] ?? 0);

if($student_id <= 0)
{
    $_SESSION['error'] =
        "Invalid Student ID.";

    header("Location:list.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Check Student Exists
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    id,
    student_id,
    name
FROM students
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
    $student_id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$student =
    mysqli_fetch_assoc($result);

if(!$student)
{
    $_SESSION['error'] =
        "Student not found.";

    header("Location:list.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Delete Student
|--------------------------------------------------------------------------
*/

$sql = "
DELETE FROM students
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
    $student_id
);

if(mysqli_stmt_execute($stmt))
{
    $_SESSION['success'] =
        "Student '" .
        $student['name'] .
        "' (" .
        $student['student_id'] .
        ") deleted successfully.";
}
else
{
    $_SESSION['error'] =
        "Unable to delete student.";
}

header("Location:list.php");
exit;