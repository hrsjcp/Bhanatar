<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT
        student_id,
        name,
        email,
        mobile_number,
        standard,
        is_premium
    FROM students
    WHERE student_id=?
");

$stmt->bind_param("s", $_SESSION['student_id']);
$stmt->execute();

$student = $stmt->get_result()->fetch_assoc();

$amount = 299;
?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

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

        .premium-icon {
            font-size: 70px;
        }
    </style>

</head>

<body>

    <?php include 'common_files/navbar.php'; ?>

    <div class="container py-5 mt-5">

        <?php if ($student['is_premium'] == 1) { ?>

            <!-- Already Premium -->

            <div class="row justify-content-center">

                <div class="col-md-7">

                    <div class="card text-center">

                        <div class="card-body py-5">

                            <i class="bi bi-star-fill text-warning premium-icon"></i>

                            <h2 class="fw-bold mt-3">
                                You are already Premium
                            </h2>

                            <p class="text-muted">
                                Your Premium Membership is active.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        <?php } else { ?>

            <!-- Premium Purchase -->

            <div class="text-center mb-4">

                <h2 class="fw-bold">
                    Premium Subscription
                </h2>

                <p class="text-muted">
                    Get access to all Premium learning content.
                </p>

            </div>


            <div class="row g-4 justify-content-center">

                <!-- Billing -->

                <div class="col-lg-5">

                    <div class="card h-100">

                        <div class="card-header bg-primary text-white">

                            <h5 class="mb-0">
                                Billing Details
                            </h5>

                        </div>

                        <div class="card-body">

                            <table class="table table-borderless">

                                <tr>
                                    <th>Name</th>
                                    <td>
                                        <?= htmlspecialchars($student['name']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Student ID</th>
                                    <td>
                                        <?= htmlspecialchars($student['student_id']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>
                                        <?= htmlspecialchars($student['email']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Mobile</th>
                                    <td>
                                        <?= htmlspecialchars($student['mobile_number']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Standard</th>
                                    <td>
                                        <?= htmlspecialchars($student['standard']) ?>
                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>


                <!-- Order -->

                <div class="col-lg-5">

                    <div class="card h-100">

                        <div class="card-header bg-success text-white">

                            <h5 class="mb-0">
                                Premium Plan
                            </h5>

                        </div>

                        <div class="card-body text-center">

                            <i class="bi bi-star-fill text-warning premium-icon"></i>

                            <h3 class="fw-bold mt-3">
                                Premium Membership
                            </h3>

                            <h1 class="text-success fw-bold">
                                ₹<?= $amount ?>
                            </h1>

                            <p class="text-muted">
                                Validity: 1 Year
                            </p>

                            <hr>

                            <div class="text-start mb-4">

                                <p>
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    Access Premium Classes
                                </p>

                                <p>
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    Access Premium Tests
                                </p>

                                <p>
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    Access Premium Notes
                                </p>

                                <p>
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    1 Year Membership
                                </p>

                            </div>

                            <button
                                type="button"
                                id="payButton"
                                class="btn btn-primary btn-lg w-100">

                                <i class="bi bi-credit-card"></i>

                                Proceed to Pay ₹<?= $amount ?>

                            </button>

                            <p class="small text-muted mt-3">

                                <i class="bi bi-shield-check"></i>

                                Secure payment powered by Razorpay

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

    <?php include 'common_files/footer.php'; ?>


    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        document.getElementById("payButton").addEventListener("click", function() {

            const button = this;

            button.disabled = true;

            button.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2"></span>' +
                'Creating Order...';

            /*
             * Step 1:
             * Ask PHP backend to create Razorpay order
             */

            fetch("create_razorpay_order.php", {

                    method: "POST",

                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    }

                })

                .then(response => response.json())

                .then(data => {

                    if (!data.success) {

                        alert(data.message);

                        button.disabled = false;

                        button.innerHTML =
                            '<i class="bi bi-credit-card"></i> Proceed to Pay ₹299';

                        return;
                    }

                    /*
                     * Step 2:
                     * Configure Razorpay Checkout
                     */

                    const options = {

                        key: data.key_id,

                        amount: data.amount,

                        currency: data.currency,

                        name: "Bhanatar Learning",

                        description: "Premium Subscription - 1 Year",

                        order_id: data.order_id,

                        prefill: {

                            name: data.student.name,

                            email: data.student.email,

                            contact: data.student.mobile

                        },

                        theme: {

                            color: "#0d6efd"

                        },

                        modal: {

                            ondismiss: function() {

                                button.disabled = false;

                                button.innerHTML =
                                    '<i class="bi bi-credit-card"></i> Proceed to Pay ₹299';
                            }

                        },

                        handler: function(response) {

                            /*
                             * Step 3:
                             * Send Razorpay response to backend
                             */

                            const formData = new URLSearchParams();

                            formData.append(
                                "razorpay_payment_id",
                                response.razorpay_payment_id
                            );

                            formData.append(
                                "razorpay_order_id",
                                response.razorpay_order_id
                            );

                            formData.append(
                                "razorpay_signature",
                                response.razorpay_signature
                            );

                            button.innerHTML =
                                '<span class="spinner-border spinner-border-sm me-2"></span>' +
                                'Verifying Payment...';

                            fetch("verify_razorpay_payment.php", {

                                    method: "POST",

                                    headers: {

                                        "Content-Type": "application/x-www-form-urlencoded"

                                    },

                                    body: formData.toString()

                                })

                                .then(response => response.json())

                                .then(result => {

                                    if (result.success) {

                                        window.location.href =
                                            "payment-success.php";

                                    } else {

                                        alert(result.message);

                                        button.disabled = false;

                                        button.innerHTML =
                                            '<i class="bi bi-credit-card"></i> Proceed to Pay ₹299';
                                    }

                                })

                                .catch(error => {

                                    console.error(error);

                                    alert(
                                        "Payment verification failed. Please contact support."
                                    );

                                    button.disabled = false;

                                    button.innerHTML =
                                        '<i class="bi bi-credit-card"></i> Proceed to Pay ₹299';
                                });

                        }

                    };

                    /*
                     * Step 4:
                     * Open Razorpay
                     */

                    const razorpay = new Razorpay(options);

                    razorpay.open();

                })

                .catch(error => {

                    console.error(error);

                    alert(
                        "Unable to create payment order. Please try again."
                    );

                    button.disabled = false;

                    button.innerHTML =
                        '<i class="bi bi-credit-card"></i> Proceed to Pay ₹299';

                });

        });
    </script>

</body>

</html>