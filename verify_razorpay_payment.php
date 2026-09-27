<?php

require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

require_once 'vendor/autoload.php';

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'User not logged in.'
    ]);

    exit;
}

$student_id = $_SESSION['student_id'];

$razorpayOrderId = $_POST['razorpay_order_id'] ?? '';
$razorpayPaymentId = $_POST['razorpay_payment_id'] ?? '';
$razorpaySignature = $_POST['razorpay_signature'] ?? '';

if (
    empty($razorpayOrderId) ||
    empty($razorpayPaymentId) ||
    empty($razorpaySignature)
) {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid payment response.'
    ]);

    exit;
}

try {

    /*
     * IMPORTANT:
     * Verify that this order belongs to the logged-in student.
     */

    $stmt = $conn->prepare("
        SELECT id, amount, status
        FROM razorpay_payments
        WHERE razorpay_order_id = ?
        AND student_id = ?
        LIMIT 1
    ");

    $stmt->bind_param(
        "ss",
        $razorpayOrderId,
        $student_id
    );

    $stmt->execute();

    $paymentRecord = $stmt->get_result()->fetch_assoc();

    if (!$paymentRecord) {

        echo json_encode([
            'success' => false,
            'message' => 'Payment order not found.'
        ]);

        exit;
    }

    /*
     * Prevent duplicate processing
     */

    if ($paymentRecord['status'] === 'paid') {

        echo json_encode([
            'success' => true,
            'message' => 'Payment already processed.'
        ]);

        exit;
    }

    /*
     * Razorpay API
     */

    $api = new Api(
        RAZORPAY_KEY_ID,
        RAZORPAY_KEY_SECRET
    );

    /*
     * Verify signature
     */

    $attributes = [
        'razorpay_order_id' => $razorpayOrderId,
        'razorpay_payment_id' => $razorpayPaymentId,
        'razorpay_signature' => $razorpaySignature
    ];

    $api->utility->verifyPaymentSignature($attributes);

    /*
     * Signature valid.
     *
     * Now update payment and activate premium.
     */

    $conn->begin_transaction();

    try {

        // Update payment
        $stmt = $conn->prepare("
            UPDATE razorpay_payments
            SET
                razorpay_payment_id = ?,
                razorpay_signature = ?,
                status = 'paid',
                paid_at = NOW()
            WHERE razorpay_order_id = ?
            AND student_id = ?
        ");

        $stmt->bind_param(
            "ssss",
            $razorpayPaymentId,
            $razorpaySignature,
            $razorpayOrderId,
            $student_id
        );

        $stmt->execute();

        /*
         * Activate Premium
         */

        $stmt = $conn->prepare("
            UPDATE students
            SET is_premium = 1
            WHERE student_id = ?
        ");

        $stmt->bind_param(
            "s",
            $student_id
        );

        $stmt->execute();

        $conn->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Payment successful. Premium activated.'
        ]);
    } catch (Exception $e) {

        $conn->rollback();

        throw $e;
    }
} catch (SignatureVerificationError $e) {

    echo json_encode([
        'success' => false,
        'message' => 'Payment signature verification failed.'
    ]);
} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to verify payment.',
        'error' => $e->getMessage()
    ]);
}
