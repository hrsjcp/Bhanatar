<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error'] = "Invalid payment request.";
    header("Location: payment-list.php");
    exit;
}

$conn->begin_transaction();

try {

    /*
    |--------------------------------------------------------------------------
    | Get Payment Details
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        SELECT
            student_id,
            transaction_id,
            payment_bank
        FROM payment_details
        WHERE id=?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $payment = $stmt->get_result()->fetch_assoc();

    if (!$payment) {
        throw new Exception("Payment request not found.");
    }

    $student_id     = $payment['student_id'];
    $transaction_id = $payment['transaction_id'];
    $payment_bank   = $payment['payment_bank'];

    /*
    |--------------------------------------------------------------------------
    | Check Existing Active Subscription
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        SELECT id
        FROM subscriptions
        WHERE student_id = ?
        AND status='Active'
        AND end_date >= CURDATE()
        LIMIT 1
    ");

    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        throw new Exception("This student already has an active subscription.");
    }

    /*
    |--------------------------------------------------------------------------
    | Insert Subscription
    |--------------------------------------------------------------------------
    */

    $start_date = date("Y-m-d");
    $end_date   = date("Y-m-d", strtotime("+1 year"));

    $stmt = $conn->prepare("
        INSERT INTO subscriptions
        (
            student_id,
            transaction_id,
            payment_bank,
            start_date,
            end_date,
            status
        )
        VALUES
        (
            ?, ?, ?, ?, ?, 'Active'
        )
    ");

    $stmt->bind_param(
        "sssss",
        $student_id,
        $transaction_id,
        $payment_bank,
        $start_date,
        $end_date
    );

    if (!$stmt->execute()) {
        throw new Exception("Unable to create subscription.");
    }

    /*
    |--------------------------------------------------------------------------
    | Update Student Premium Status
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        UPDATE students
        SET is_premium = 1
        WHERE student_id = ?
    ");

    $stmt->bind_param("s", $student_id);

    if (!$stmt->execute()) {
        throw new Exception("Unable to update student.");
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Payment Request
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        DELETE
        FROM payment_details
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        throw new Exception("Unable to delete payment request.");
    }

    /*
    |--------------------------------------------------------------------------
    | Commit Transaction
    |--------------------------------------------------------------------------
    */

    $conn->commit();

    $_SESSION['success'] = "Premium subscription activated successfully.";
} catch (Exception $e) {

    $conn->rollback();

    $_SESSION['error'] = $e->getMessage();
}

header("Location: payment-list.php");
exit;
