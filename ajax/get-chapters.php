<?php

require_once '../config/db.php';

/*
|--------------------------------------------------------------------------
| Validation
|--------------------------------------------------------------------------
*/

if (
    !isset($_GET['subject_id'])
    ||
    empty($_GET['subject_id'])
) {
    echo json_encode([]);
    exit;
}

$subject_id = (int)$_GET['subject_id'];

/*
|--------------------------------------------------------------------------
| Get Active Chapters
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    id,
    chapter_name
FROM chapters
WHERE subject_id = ?
AND status = 'Active'
ORDER BY chapter_name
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

mysqli_stmt_execute(
    $stmt
);

$result =
    mysqli_stmt_get_result(
        $stmt
    );

$chapters = [];

while (
    $row =
    mysqli_fetch_assoc(
        $result
    )
) {
    $chapters[] =
        [
            'id' =>
            $row['id'],

            'chapter_name' =>
            $row['chapter_name']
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
    $chapters
);

exit;
