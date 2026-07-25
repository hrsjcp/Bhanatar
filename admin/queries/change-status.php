<?php
session_start();

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

/* Validate ID */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    $_SESSION['error'] = "Invalid query selected.";
    header("Location: list.php");
    exit;
}

/* Validate Status */
if (!isset($_GET['status'])) {

    $_SESSION['error'] = "Invalid status selected.";
    header("Location: list.php");
    exit;
}

$id = (int)$_GET['id'];
$status = trim($_GET['status']);

$allowedStatus = [
    'New',
    'Work In Progress',
    'Completed'
];

if (!in_array($status, $allowedStatus)) {

    $_SESSION['error'] = "Invalid status.";
    header("Location: list.php");
    exit;
}

/* Check Query Exists */
$stmt = $conn->prepare("SELECT id, status FROM queries WHERE id = ?");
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

/* Prevent updating to same status */
if ($query['status'] == $status) {

    $_SESSION['error'] = "Query is already in '{$status}' status.";
    header("Location: list.php");
    exit;
}

/* Update Status */
$stmt = $conn->prepare("UPDATE queries SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {

    $_SESSION['success'] = "Query status updated successfully.";
} else {

    $_SESSION['error'] = "Unable to update query status.";
}

$stmt->close();

header("Location: list.php");
exit;
