<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
if (!isset($_GET['id']) || !isset($_GET['status'])) {
    $_SESSION['error'] = "Invalid request.";
    header("Location: premium-subscription.php");
    exit;
}
$id = (int)$_GET['id'];
$status = trim($_GET['status']);
if ($status != "Active" && $status != "Inactive") {
    $_SESSION['error'] = "Invalid status.";
    header("Location: premium-subscription.php");
    exit;
}
mysqli_begin_transaction($conn);
try {
    // Get subscription
    $stmt = $conn->prepare("
        SELECT student_id
        FROM subscriptions
        WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        throw new Exception("Subscription not found.");
    }
    $subscription = $result->fetch_assoc();
    $student_id = $subscription['student_id'];
    // Check student exists
    $stmt = $conn->prepare("
        SELECT student_id
        FROM students
        WHERE student_id = ?
    ");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $student = $stmt->get_result();
    if ($student->num_rows == 0) {
        throw new Exception("Student not found.");
    }
    // Premium value
    $is_premium = ($status == "Active") ? 1 : 0;
    // Update student
    $stmt = $conn->prepare("
        UPDATE students
        SET is_premium = ?
        WHERE student_id = ?
    ");
    $stmt->bind_param("is", $is_premium, $student_id);
    if (!$stmt->execute()) {
        throw new Exception("Unable to update student.");
    }
    // Update subscription
    $stmt = $conn->prepare("
        UPDATE subscriptions
        SET status = ?
        WHERE id = ?
    ");
    $stmt->bind_param("si", $status, $id);
    if (!$stmt->execute()) {
        throw new Exception("Unable to update subscription.");
    }
    mysqli_commit($conn);
    $_SESSION['success'] = "Subscription status updated successfully.";
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] = $e->getMessage();
}
header("Location: premium-subscription.php");
exit;
