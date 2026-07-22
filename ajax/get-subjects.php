<?php
require_once '../config/db.php';

/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET['class_id'])
    ||
    empty($_GET['class_id'])
) {
    echo json_encode([]);
    exit;
}

$class_id = (int)$_GET['class_id'];

/*
|--------------------------------------------------------------------------
| Get Active Subjects
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    id,
    subject_name
FROM subjects
WHERE class_id = ?
AND status = 'Active'
ORDER BY subject_name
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

mysqli_stmt_execute(
    $stmt
);

$result =
    mysqli_stmt_get_result(
        $stmt
    );

$subjects = [];

while (
    $row =
    mysqli_fetch_assoc(
        $result
    )
) {
    $subjects[] =
        [
            'id' =>
            $row['id'],

            'subject_name' =>
            $row['subject_name']
        ];
}

/*
|--------------------------------------------------------------------------
| Response
|--------------------------------------------------------------------------
*/

header(
    'Content-Type: application/json'
);

echo json_encode(
    $subjects
);

exit;
