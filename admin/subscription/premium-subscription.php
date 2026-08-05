<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
/* Summary */
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM subscriptions"))['total'];
$active = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM subscriptions WHERE status='Active'"))['total'];
$sql = "SELECT s.*, st.name, st.mobile_number
FROM subscriptions s
LEFT JOIN students st ON st.student_id=s.student_id
ORDER BY s.id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Premium Subscriptions</title>
    <?php require_once '../../common_files/third_party_urls.php'; ?>
    <link href="../css/sidebar_design.css" rel="stylesheet">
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

        .page-card,
        .count-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .table th {
            background: #f8f9fa;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <?php include '../static/admin_sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = "Manage Premium Subscriptions";
        include '../static/topbar.php'; ?>
        <div class="container-fluid p-4">
            <!-- Messages -->
            <?php if (isset($_SESSION['success'])) { ?>
                <div class="alert alert-success">
                    <?php
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php } ?>
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger">
                    <?php
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php } ?>
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Total</h6>
                            <h2 class="text-primary"><?= $total ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Active</h6>
                            <h2 class="text-success"><?= $active ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Inactive</h6>
                            <h2 class="text-warning"><?= $total - $active ?></h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card page-card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Premium Subscription List</h5>
                    <input id="searchInput" class="form-control w-25" placeholder="Search...">
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="subTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Transaction</th>
                                    <th>Bank</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Days Left</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)):
                                    $today = new DateTime();
                                    $end = new DateTime($row['end_date']);
                                ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= $row['student_id'] ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= htmlspecialchars($row['mobile_number']) ?></td>
                                        <td><?= htmlspecialchars($row['transaction_id']) ?></td>
                                        <td><?= htmlspecialchars($row['payment_bank']) ?></td>
                                        <td><?= $row['start_date'] ?></td>
                                        <td><?= $row['end_date'] ?></td>
                                        <td>
                                            <?php
                                            if ($end >= $today) {
                                                echo $today->diff($end)->days . ' Days';
                                            } else {
                                                echo "<span class='text-danger'>Expired</span>";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'Active') { ?>
                                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Active</span>
                                            <?php } else { ?>
                                                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Inactive</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a class="btn btn-danger btn-sm" href="delete-subscription.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete subscription?')"><i class="bi bi-trash"></i></a>
                                            <?php if ($row['status'] == 'Active') { ?>
                                                <a class="btn btn-warning btn-sm" href="change-subscription.php?id=<?= $row['id'] ?>&status=Inactive" onclick="return confirm('Are you sure you want to deactivate this subscription?')"><i class="bi bi-x-lg"></i></a>
                                            <?php } else { ?>
                                                <a class="btn btn-success btn-sm" href="change-subscription.php?id=<?= $row['id'] ?>&status=Active" onclick="return confirm('Are you sure you want to activate this subscription?')"><i class="bi bi-check-lg"></i></a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let f = this.value.toLowerCase();
            document.querySelectorAll('#subTable tbody tr').forEach(r => {
                r.style.display = r.innerText.toLowerCase().includes(f) ? '' : 'none';
            });
        });
    </script>
</body>

</html>