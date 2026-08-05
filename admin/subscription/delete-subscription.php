<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "Invalid request.";
    header("Location: premium-subscription.php");
    exit;
}
$id = (int)$_GET['id'];
mysqli_begin_transaction($conn);
try {
    // Get Subscription Details
    $stmt = $conn->prepare("
        SELECT *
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
    $student_id     = $subscription['student_id'];
    $transaction_id = $subscription['transaction_id'];
    $payment_bank   = $subscription['payment_bank'];
    // Check Student Exists
    $stmt = $conn->prepare("
        SELECT student_id
        FROM students
        WHERE student_id = ?
    ");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows == 0) {
        throw new Exception("Student not found.");
    }
    // Make Student Non Premium
    $stmt = $conn->prepare("
        UPDATE students
        SET is_premium = 0
        WHERE student_id = ?
    ");
    $stmt->bind_param("s", $student_id);
    if (!$stmt->execute()) {
        throw new Exception("Unable to update student.");
    }
    // Store History
    $notes = "Subscription Removed By ADMIN";
    $stmt = $conn->prepare("
        INSERT INTO payment_details
        (
            student_id,
            transaction_id,
            payment_bank,
            notes
        )
        VALUES
        (
            ?, ?, ?, ?
        )
    ");
    $stmt->bind_param(
        "ssss",
        $student_id,
        $transaction_id,
        $payment_bank,
        $notes
    );
    if (!$stmt->execute()) {
        throw new Exception("Unable to save payment history.");
    }
    // Delete Subscription
    $stmt = $conn->prepare("
        DELETE FROM subscriptions
        WHERE id = ?
    ");
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        throw new Exception("Unable to delete subscription.");
    }
    mysqli_commit($conn);
    $_SESSION['success'] = "Subscription deleted successfully.";
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] = $e->getMessage();
}
header("Location: premium-subscription.php");
exit;
