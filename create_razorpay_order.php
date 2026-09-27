<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';
require_once 'vendor/autoload.php';

use Razorpay\Api\Api;

header('Content-Type: application/json');

try {

    if (!isset($_SESSION['student_id'])) {
        throw new Exception("Student session not found.");
    }

    $student_id = $_SESSION['student_id'];

    // Check Razorpay constants
    if (!defined('RAZORPAY_KEY_ID')) {
        throw new Exception("RAZORPAY_KEY_ID is not defined in constants.php");
    }

    if (!defined('RAZORPAY_KEY_SECRET')) {
        throw new Exception("RAZORPAY_KEY_SECRET is not defined in constants.php");
    }

    // Get student
    $stmt = $conn->prepare("
        SELECT
            student_id,
            name,
            email,
            mobile_number,
            is_premium
        FROM students
        WHERE student_id = ?
    ");

    if (!$stmt) {
        throw new Exception(
            "Student query prepare failed: " . $conn->error
        );
    }

    $stmt->bind_param("s", $student_id);

    if (!$stmt->execute()) {
        throw new Exception(
            "Student query execute failed: " . $stmt->error
        );
    }

    $student = $stmt->get_result()->fetch_assoc();

    if (!$student) {
        throw new Exception("Student not found.");
    }

    if ((int)$student['is_premium'] === 1) {
        throw new Exception("Student is already Premium.");
    }

    // Razorpay API
    $api = new Api(
        RAZORPAY_KEY_ID,
        RAZORPAY_KEY_SECRET
    );

    // ₹299 = 29900 paise
    $amount = 29900;

    $receipt = 'PREMIUM_' . $student_id . '_' . time();

    $orderData = [
        'receipt' => $receipt,
        'amount' => $amount,
        'currency' => 'INR',
        'notes' => [
            'student_id' => $student_id,
            'plan' => 'Premium',
            'validity' => '1 Year'
        ]
    ];

    $razorpayOrder = $api->order->create($orderData);

    $razorpayOrderId = $razorpayOrder['id'];

    // Save order
    $amountInRupees = 299;
    $currency = 'INR';
    $status = 'created';

    $stmt = $conn->prepare("
        INSERT INTO razorpay_payments
        (
            student_id,
            razorpay_order_id,
            amount,
            currency,
            status
        )
        VALUES (?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        throw new Exception(
            "Payment insert prepare failed: " . $conn->error
        );
    }

    $stmt->bind_param(
        "ssdss",
        $student_id,
        $razorpayOrderId,
        $amountInRupees,
        $currency,
        $status
    );

    if (!$stmt->execute()) {
        throw new Exception(
            "Payment insert failed: " . $stmt->error
        );
    }

    echo json_encode([
        'success' => true,
        'order_id' => $razorpayOrderId,
        'amount' => $amount,
        'currency' => $currency,
        'key_id' => RAZORPAY_KEY_ID,
        'student' => [
            'name' => $student['name'],
            'email' => $student['email'],
            'mobile' => $student['mobile_number']
        ]
    ]);
} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}
