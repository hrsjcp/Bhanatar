<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$chapter_id = (int)($_GET['id'] ?? 0);

if($chapter_id <= 0)
{
    $_SESSION['error'] =
        "Invalid Chapter ID.";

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
    c.id,
    c.chapter_name,
    s.subject_name
FROM chapters c
INNER JOIN subjects s
    ON s.id = c.subject_id
WHERE c.id = ?
LIMIT 1
";

$stmt = mysqli_prepare(
    $conn,
    $sql
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $chapter_id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$chapter =
    mysqli_fetch_assoc($result);

if(!$chapter)
{
    $_SESSION['error'] =
        "Chapter not found.";

    header("Location:list.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Delete Chapter
|--------------------------------------------------------------------------
*/

$sql = "
DELETE FROM chapters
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
    $chapter_id
);

if(mysqli_stmt_execute($stmt))
{
    $_SESSION['success'] =
        "Chapter '" .
        $chapter['chapter_name'] .
        "' from subject '" .
        $chapter['subject_name'] .
        "' deleted successfully.";
}
else
{
    $_SESSION['error'] =
        "Unable to delete chapter.";
}

header("Location:list.php");
exit;