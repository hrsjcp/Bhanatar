<?php
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
$subject_id = (int)($_GET['subject_id'] ?? 0);
echo '<option value="">Select Chapter</option>';
$sql = "
SELECT
    id,
    chapter_name
FROM chapters
WHERE subject_id = ?
ORDER BY chapter_name ASC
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
$result =
    mysqli_stmt_get_result($stmt);
while (
    $row =
    mysqli_fetch_assoc($result)
) {
    echo '
    <option value="' .
        $row['id'] .
        '">
    ' .
        htmlspecialchars(
            $row['chapter_name']
        ) .
        '
    </option>';
}
