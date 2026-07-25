<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    $_SESSION['error'] = "Invalid query selected.";
    header("Location: list.php");
    exit;
}

$id = (int)$_GET['id'];

/* Check query status */
$stmt = $conn->prepare("SELECT status FROM queries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {

    $_SESSION['error'] = "Query not found.";
    header("Location: list.php");
    exit;
}

$query = $result->fetch_assoc();
$stmt->close();

/* Allow deletion only if status is Completed */
if ($query['status'] !== 'Completed') {

    $_SESSION['error'] = "Only completed queries can be deleted.";
    header("Location: list.php");
    exit;
}

/* Delete query */
$stmt = $conn->prepare("DELETE FROM queries WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        $_SESSION['success'] = "Query deleted successfully.";
    } else {
        $_SESSION['error'] = "Unable to delete query.";
    }
} else {

    $_SESSION['error'] = "Something went wrong while deleting the query.";
}

$stmt->close();

header("Location: list.php");
exit;
