<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$lesson_id = (int)($_GET['id'] ?? 0);

if($lesson_id <= 0)
{
    $_SESSION['error'] =
        "Invalid Lesson ID.";

    header("Location:list.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Get Lesson Details
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    id,
    lesson_title,
    notes_file,
    pdf_file
FROM lessons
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
    $lesson_id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$lesson =
    mysqli_fetch_assoc($result);

if(!$lesson)
{
    $_SESSION['error'] =
        "Lesson not found.";

    header("Location:list.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Delete Uploaded Files
|--------------------------------------------------------------------------
*/

if(
    !empty($lesson['notes_file'])
)
{
    $notes_path =
        '../../uploads/notes/' .
        $lesson['notes_file'];

    if(file_exists($notes_path))
    {
        unlink($notes_path);
    }
}

if(
    !empty($lesson['pdf_file'])
)
{
    $pdf_path =
        '../../uploads/pdfs/' .
        $lesson['pdf_file'];

    if(file_exists($pdf_path))
    {
        unlink($pdf_path);
    }
}

/*
|--------------------------------------------------------------------------
| Delete Lesson
|--------------------------------------------------------------------------
*/

$sql = "
DELETE FROM lessons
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
    $lesson_id
);

if(mysqli_stmt_execute($stmt))
{
    $_SESSION['success'] =
        "Lesson '" .
        $lesson['lesson_title'] .
        "' deleted successfully.";
}
else
{
    $_SESSION['error'] =
        "Unable to delete lesson.";
}

header("Location:list.php");
exit;