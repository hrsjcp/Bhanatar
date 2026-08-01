<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$sql = "
SELECT
    id,
    student_id,
    name,
    mobile_number,
    email,
    standard,
    reason_for_join,
    is_premium,
    status,
    added_date
FROM students
ORDER BY id DESC
";

$result = mysqli_query($conn, $sql);

$student_count = mysqli_num_rows($result);

$sql = "
SELECT COUNT(*) AS total
FROM students
WHERE status = 'Active'
";

$row = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$active_student_count = $row['total'];

$sql = "
SELECT COUNT(*) AS total
FROM students
WHERE is_premium = 1";

$row = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$premium_student_count = $row['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Manage Students</title>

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
    </style>

</head>

<body>

    <?php include '../static/admin_sidebar.php'; ?>

    <div class="main-content">

        <!-- Top Bar -->
        <?php
        $pageTitle = "Manage Students";
        include '../static/topbar.php';
        ?>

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

            <!-- Student Count -->

            <div class="row mb-4">

                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Total Students</h6>
                            <h2 class="text-primary">
                                <?php echo $student_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Active Students</h6>
                            <h2 class="text-success">
                                <?php echo $active_student_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Suspended Students</h6>
                            <h2 class="text-warning">
                                <?php echo $student_count - $active_student_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Premium Students</h6>
                            <h2 class="text-danger">
                                <?php echo $premium_student_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Student List -->

            <div class="card page-card">

                <div class="card-header bg-white">

                    <div class="row align-items-center">

                        <div class="col-md-6">

                            <h5 class="mb-0">
                                Student List
                            </h5>

                        </div>

                        <div class="col-md-6">

                            <input
                                type="text"
                                id="searchInput"
                                class="form-control"
                                placeholder="Search Student...">

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table
                            class="table table-bordered table-hover"
                            id="studentTable">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Student ID</th>

                                    <th>Name</th>

                                    <th>Mobile</th>

                                    <th>Email</th>

                                    <th>Standard</th>

                                    <th>Reason</th>

                                    <th>Membership</th>

                                    <th>Status</th>

                                    <th>Added Date</th>

                                    <th width="140">
                                        Actions
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row =
                                        mysqli_fetch_assoc($result)
                                    ) {
                                ?>

                                        <tr>

                                            <td>

                                                <?php echo $row['id']; ?>

                                            </td>

                                            <td>

                                                <span class="badge bg-primary">

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $row['student_id']
                                                    );
                                                    ?>

                                                </span>

                                            </td>

                                            <td>

                                                <?php
                                                echo htmlspecialchars(
                                                    $row['name']
                                                );
                                                ?>

                                            </td>

                                            <td>

                                                <?php
                                                echo htmlspecialchars(
                                                    $row['mobile_number']
                                                );
                                                ?>

                                            </td>

                                            <td>

                                                <?php
                                                echo htmlspecialchars(
                                                    $row['email']
                                                );
                                                ?>

                                            </td>

                                            <td>

                                                <?php
                                                echo htmlspecialchars(
                                                    $row['standard']
                                                );
                                                ?>

                                            </td>

                                            <td>

                                                <?php
                                                echo htmlspecialchars(
                                                    $row['reason_for_join']
                                                );
                                                ?>

                                            </td>

                                            <td>
                                                <?php if($row['is_premium'] == 1) { ?>
                                                    <span class="badge bg-success"><i class="bi bi-star-fill"></i> Premium</span>
                                                <?php } else { ?>
                                                    <span class="badge bg-primary"><i class="bi bi-person-fill"></i> Normal</span>
                                                <?php } ?>
                                            </td>

                                            <td>
                                                <?php if ($row['status'] == 'Active') { ?>
                                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Active</span>
                                                <?php } else { ?>
                                                    <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Suspended</span>
                                                <?php } ?>
                                            </td>

                                            <td>

                                                <?php
                                                echo date(
                                                    "d M Y",
                                                    strtotime(
                                                        $row['added_date']
                                                    )
                                                );
                                                ?>

                                            </td>

                                            <td>

                                                <!-- <a
                                        href="view.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-info btn-sm">

                                        <i class="bi bi-eye"></i>

                                    </a> -->

                                                <a
                                                    href="delete.php?id=<?php echo $row['id']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete this student?');">

                                                    <i class="bi bi-trash"></i>

                                                </a>

                                                <?php if ($row['status'] == 'Active') { ?>

                                                    <a
                                                        href="change-status.php?id=<?php echo $row['id']; ?>&status=Suspended"
                                                        class="btn btn-danger btn-sm"
                                                        title="Suspend Student"
                                                        onclick="return confirm('Are you sure you want to suspend this student?');">

                                                        <i class="bi bi-x-lg"></i>

                                                    </a>

                                                <?php } else { ?>

                                                    <a
                                                        href="change-status.php?id=<?php echo $row['id']; ?>&status=Active"
                                                        class="btn btn-success btn-sm"
                                                        title="Activate Student"
                                                        onclick="return confirm('Are you sure you want to activate this student?');">

                                                        <i class="bi bi-check-lg"></i>

                                                    </a>

                                                <?php } ?>

                                            </td>

                                        </tr>

                                    <?php
                                    }
                                } else {
                                    ?>

                                    <tr>

                                        <td
                                            colspan="9"
                                            class="text-center">

                                            No Students Found

                                        </td>

                                    </tr>

                                <?php
                                }
                                ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        document
            .getElementById('searchInput')
            .addEventListener('keyup', function() {

                let filter =
                    this.value.toLowerCase();

                let rows =
                    document.querySelectorAll(
                        '#studentTable tbody tr'
                    );

                rows.forEach(function(row) {

                    let text =
                        row.innerText.toLowerCase();

                    row.style.display =
                        text.includes(filter) ?
                        '' :
                        'none';

                });

            });
    </script>

</body>

</html>