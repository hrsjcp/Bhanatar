<?php

require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

requireAdmin();

/*
|--------------------------------------------------------------------------
| Validate Inputs
|--------------------------------------------------------------------------
*/

$id = (int)($_GET['id'] ?? 0);
$status = trim($_GET['status'] ?? '');

if ($id <= 0) {
    $_SESSION['error'] = "Invalid Question ID.";
    header("Location: show-question");
    exit;
}

if ($status != "Active" && $status != "Inactive") {
    $_SESSION['error'] = "Invalid status.";
    header("Location: show-question");
    exit;
}

/*
|--------------------------------------------------------------------------
| Check Question Exists
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare(
    $conn,
    "SELECT id FROM questions WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = "Question not found.";
    header("Location: show-question");
    exit;
}

/*
|--------------------------------------------------------------------------
| Update Status
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare(
    $conn,
    "UPDATE questions
     SET status = ?
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "si",
    $status,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = "Question status updated successfully.";
} else {
    $_SESSION['error'] = "Unable to update question status.";
}

header("Location: show-question");
exit;
