<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$sql = "
SELECT
    pd.*,
    s.name,
    s.mobile_number,
    s.email
FROM payment_details pd
LEFT JOIN students s
ON pd.student_id = s.student_id
ORDER BY pd.added_date DESC
";

$result = mysqli_query($conn, $sql);

$total_requests = mysqli_num_rows($result);

// $sql = "
// SELECT COUNT(DISTINCT student_id) total
// FROM payment_details
// ";

// $row = mysqli_fetch_assoc(mysqli_query($conn, $sql));

// $total_students = $row['total'];

// $sql = "
// SELECT COUNT(DISTINCT payment_bank) total
// FROM payment_details
// ";

// $row = mysqli_fetch_assoc(mysqli_query($conn, $sql));

// $total_banks = $row['total'];

$sql = "
SELECT COUNT(*) total
FROM subscriptions
";

$row = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$active_subscriptions = $row['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>

        Premium Subscription Requests

    </title>

    <?php require_once '../../common_files/third_party_urls.php'; ?>

    <link href="../css/sidebar_design.css"
        rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .main-content {
            margin-left: 250px;
        }

        .topbar {
            background: #fff;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .page-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .count-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .count-card h2 {
            font-weight: 700;
        }

        .table th {
            background: #f8f9fa;
        }

        .table td {
            vertical-align: middle;
        }

        .action-btn {
            padding: 5px 10px;
        }
    </style>

</head>

<body>

    <?php include '../static/admin_sidebar.php'; ?>

    <div class="main-content">

        <?php

        $pageTitle = "Premium Subscription Requests";

        include '../static/topbar.php';

        ?>

        <div class="container-fluid p-4">

            <div class="row mb-4">

                <div class="col-md-4">

                    <div class="card count-card">

                        <div class="card-body">

                            <h6>

                                Pending Requests

                            </h6>

                            <h2 class="text-primary">

                                <?= $total_requests ?>

                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card count-card">

                        <div class="card-body">

                            <h6>

                                Active Subscriptions

                            </h6>

                            <h2 class="text-success">

                                <?= $active_subscriptions ?>

                            </h2>

                        </div>

                    </div>

                </div>

                <!-- <div class="col-md-4">

                    <div class="card count-card">

                        <div class="card-body">

                            <h6>

                                Unique Students

                            </h6>

                            <h2 class="text-success">

                                <?= $total_students ?>

                            </h2>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card count-card">

                        <div class="card-body">

                            <h6>

                                Banks Used

                            </h6>

                            <h2 class="text-warning">

                                <?= $total_banks ?>

                            </h2>

                        </div>

                    </div>

                </div> -->

            </div>

            <?php if (isset($_SESSION['success'])) { ?>

                <div class="alert alert-success">

                    <i class="bi bi-check-circle-fill"></i>

                    <?= $_SESSION['success']; ?>

                </div>

            <?php unset($_SESSION['success']);
            } ?>

            <?php if (isset($_SESSION['error'])) { ?>

                <div class="alert alert-danger">

                    <i class="bi bi-exclamation-triangle-fill"></i>

                    <?= $_SESSION['error']; ?>

                </div>

            <?php unset($_SESSION['error']);
            } ?>

            <div class="card page-card">

                <div class="card-header bg-white">

                    <div class="row align-items-center">

                        <div class="col-md-6">

                            <h5 class="mb-0">

                                Premium Subscription Requests

                            </h5>

                        </div>

                        <div class="col-md-6 text-end">

                            <a href="premium-subscription.php"
                                class="btn btn-warning">

                                <i class="bi bi-plus-circle"></i>

                                Premium Members

                            </a>

                        </div>
                    </div>

                </div>

                <div class="card-body">

                    <div class="row mb-3">

                        <div class="col-md-4">

                            <input
                                type="text"
                                id="searchInput"
                                class="form-control"
                                placeholder="Search Student / Transaction ID">

                        </div>

                    </div>

                    <div class="table-responsive">

                        <table
                            class="table table-bordered table-hover"
                            id="paymentTable">

                            <thead>

                                <tr>

                                    <th width="70">

                                        ID

                                    </th>

                                    <th>

                                        Student ID

                                    </th>

                                    <th>

                                        Student Name

                                    </th>

                                    <th>

                                        Mobile

                                    </th>

                                    <th>

                                        Transaction ID

                                    </th>

                                    <th>

                                        Payment Bank

                                    </th>

                                    <th>

                                        Notes

                                    </th>

                                    <th width="170">

                                        Submitted On

                                    </th>

                                    <th width="120">

                                        Actions

                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                if (mysqli_num_rows($result) > 0) {

                                    while ($row = mysqli_fetch_assoc($result)) {

                                        $notes = trim($row['notes']);

                                        if (strlen($notes) > 40) {
                                            $notes = substr($notes, 0, 40) . "...";
                                        }
                                ?>

                                        <tr>

                                            <td>
                                                <?= $row['id']; ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['student_id']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['name']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['mobile_number']); ?>
                                            </td>

                                            <td>

                                                <span class="badge bg-success">

                                                    <?= htmlspecialchars($row['transaction_id']); ?>

                                                </span>

                                            </td>

                                            <td>

                                                <?= htmlspecialchars($row['payment_bank']); ?>

                                            </td>

                                            <td>

                                                <?= htmlspecialchars($notes); ?>

                                            </td>

                                            <td>

                                                <?= date("d M Y", strtotime($row['added_date'])); ?>

                                            </td>

                                            <td>

                                                <button
                                                    class="btn btn-primary btn-sm action-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#viewModal<?= $row['id']; ?>">

                                                    <i class="bi bi-eye"></i>

                                                </button>

                                                <a
                                                    href="payment-approve.php?id=<?= $row['id']; ?>"
                                                    class="btn btn-success btn-sm action-btn"
                                                    onclick="return confirm('Are you sure you want to approve this payment request?');">
                                                    <i class="bi bi-check2"></i>
                                                </a>

                                            </td>

                                        </tr>

                                    <?php

                                    }
                                } else {

                                    ?>

                                    <tr>

                                        <td
                                            colspan="9"
                                            class="text-center py-5">

                                            <i
                                                class="bi bi-inbox fs-1 text-muted d-block mb-3">
                                            </i>

                                            <h5 class="text-muted">

                                                No Premium Subscription Requests Found

                                            </h5>

                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        <script>
            document
                .getElementById("searchInput")
                .addEventListener("keyup", function() {

                    let value = this.value.toLowerCase();

                    let rows = document.querySelectorAll("#paymentTable tbody tr");

                    rows.forEach(function(row) {

                        row.style.display =
                            row.innerText.toLowerCase().indexOf(value) > -1 ?
                            "" :
                            "none";

                    });

                });
        </script>

    </div>

</body>

</html>