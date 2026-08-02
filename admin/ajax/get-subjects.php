<?php
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
$class_id = (int)(
    $_GET['class_id'] ?? 0
);
echo '<option value="">Select Subject</option>';
$sql = "
SELECT
    id,
    subject_name
FROM subjects
WHERE class_id = ?
ORDER BY id DESC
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
            $row['subject_name']
        ) .
        '
    </option>';
}
