<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("SELECT student_id,name,email,mobile_number,standard,is_premium FROM students WHERE student_id=?");
$stmt->bind_param("s", $_SESSION['student_id']);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

$amount = 299;
$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $student_id = $_SESSION['student_id'];
    $transaction_id = trim($_POST['transaction_id']);
    $payment_bank = trim($_POST['payment_bank']);
    $notes = trim($_POST['notes']);
    if ($transaction_id == "" || $payment_bank == "") {
        $message = "Please fill all required fields.";
        $messageType = "danger";
    } else {
        // Check duplicate transaction
        $stmt = $conn->prepare("
            SELECT id
            FROM payment_details
            WHERE transaction_id=?
        ");
        $stmt->bind_param(
            "s",
            $transaction_id
        );
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = "Transaction ID already exists.";
            $messageType = "warning";
        } else {
            $stmt->close();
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
                    ?,?,?,?
                )
            ");
            $stmt->bind_param(
                "ssss",
                $student_id,
                $transaction_id,
                $payment_bank,
                $notes
            );
            if ($stmt->execute()) {
                $message = "Payment details submitted successfully.";
                $messageType = "success";
            } else {
                $message = "Unable to submit payment details.";
                $messageType = "danger";
            }
        }
    }
}

$paymentPending = false;
$paymentDetails = null;

$stmt = $conn->prepare("
SELECT *
FROM payment_details
WHERE student_id=?
ORDER BY id DESC
LIMIT 1
");

$stmt->bind_param("s", $_SESSION['student_id']);
$stmt->execute();
$paymentDetails = $stmt->get_result()->fetch_assoc();

if ($paymentDetails) {
    $paymentPending = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Subscription</title>
    <?php include 'common_files/third_party_urls.php'; ?>
    <style>
        body {
            background: #f5f7fb;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .08);
        }

        .qr {
            max-width: 240px;
        }
    </style>
</head>

<body>
    <?php include 'common_files/navbar.php'; ?>

    <div class="container py-5 mt-5">
        <?php if (!$paymentPending) { ?>
            <div class="text-center mb-4">
                <h2 class="fw-bold">Premium Subscription</h2>
                <p class="text-muted">Complete the payment and submit the transaction details.</p>
            </div>
            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Billing Details</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th>Name</th>
                                    <td><?= htmlspecialchars($student['name']) ?></td>
                                </tr>
                                <tr>
                                    <th>Student ID</th>
                                    <td><?= htmlspecialchars($student['student_id']) ?></td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><?= htmlspecialchars($student['email']) ?></td>
                                </tr>
                                <tr>
                                    <th>Mobile</th>
                                    <td><?= htmlspecialchars($student['mobile_number']) ?></td>
                                </tr>
                                <tr>
                                    <th>Standard</th>
                                    <td><?= htmlspecialchars($student['standard']) ?></td>
                                </tr>
                                <tr>
                                    <th>Current Plan</th>
                                    <td>
                                        <?php if ($student['is_premium'] == 1) { ?>
                                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Premium</span>
                                        <?php } else { ?>
                                            <span class="badge bg-success"><i class="bi bi-unlock-fill"></i> Free</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Plan</th>
                                    <td><span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Premium</span></td>
                                </tr>
                                <tr>
                                    <th>Amount</th>
                                    <td class="fw-bold text-success">₹<?= $amount ?></td>
                                </tr>
                                <tr>
                                    <th>Validity</th>
                                    <td>1 Year</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Scan & Pay</h5>
                        </div>
                        <div class="card-body text-center">
                            <img src="assets/images/payment-qr.png" class="img-fluid qr mb-3">
                            <h4 class="text-success">₹<?= $amount ?></h4>
                            <p><strong>UPI:</strong> yourupi@bank</p>
                            <p><strong>Account:</strong> Bhanatar Learning</p>
                            <p class="small text-muted">Scan the QR and complete your payment.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">Payment Verification</h5>
                        </div>
                        <div class="card-body">
                            <form method="post">
                                <?php if ($message != ""): ?>
                                    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
                                        <?= $message ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>
                                <div class="mb-3">
                                    <label class="form-label">Transaction ID</label>
                                    <input type="text" name="transaction_id" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Payment Bank</label>
                                    <select name="payment_bank" class="form-select" required>
                                        <option value="">Select Bank</option>
                                        <option>SBI</option>
                                        <option>HDFC</option>
                                        <option>ICICI</option>
                                        <option>Axis Bank</option>
                                        <option>Bank of Baroda</option>
                                        <option>Bank of India</option>
                                        <option>Canara Bank</option>
                                        <option>Union Bank</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Notes (Optional)</label>
                                    <textarea
                                        name="notes"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Enter any additional information regarding your payment..."></textarea>
                                </div>
                                <button class="btn btn-primary w-100">Submit Payment</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        <?php } else { ?>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-hourglass-split text-warning" style="font-size:70px;"></i>
                            <h2 class="fw-bold text-warning mt-3">
                                Payment Verification Pending
                            </h2>
                            <p class="lead">
                                Thank you for submitting your payment details.
                            </p>
                            <p class="text-muted">
                                Your payment request has been received successfully.
                                Our team is currently verifying your payment.
                                Verification usually takes 12–24 hours.
                            </p>
                            <hr>
                            <div class="row text-start mt-4">
                                <div class="col-md-3">
                                    <strong>Transaction ID</strong><br>
                                    <?= htmlspecialchars($paymentDetails['transaction_id']) ?>
                                </div>
                                <div class="col-md-3">
                                    <strong>Payment Bank</strong><br>
                                    <?= htmlspecialchars($paymentDetails['payment_bank']) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Notes</strong><br>
                                    <?= htmlspecialchars($paymentDetails['notes']) ?>
                                </div>
                            </div>
                            <div class="alert alert-info mt-4">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Please do not submit another payment.
                                Your Premium Membership will be activated automatically after verification.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <?php include 'common_files/footer.php'; ?>
</body>

</html>