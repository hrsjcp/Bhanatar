<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$sql = "
SELECT
    id,
    class_name,
    description,
    status
FROM classes
ORDER BY id DESC
";

$result = mysqli_query($conn, $sql);

$class_count = mysqli_num_rows($result);

$sql = "
SELECT COUNT(*) AS total
FROM classes
WHERE status = 'Active'
";

$row = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$active_class_count = $row['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Classes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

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

        .action-btn {
            padding: 5px 10px;
        }
    </style>

</head>

<body>

    <?php include '../static/admin_sidebar.php'; ?>

    <div class="main-content">

        <!-- Top Bar -->
        <div class="topbar d-flex justify-content-between">
            <h4 class="mb-0">
                Manage Classes
            </h4>
            <div>
                Welcome Admin
            </div>
        </div>

        <div class="container-fluid p-4">

            <!-- Summary Card -->

            <div class="row mb-4">

                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Total Classes</h6>
                            <h2 class="text-primary">
                                <?php echo $class_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Active Classes</h6>
                            <h2 class="text-success">
                                <?php echo $active_class_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Inactive Classes</h6>
                            <h2 class="text-warning">
                                <?php echo $class_count - $active_class_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

            </div>

            <?php if (isset($_SESSION['success'])) { ?>

                <div class="alert alert-success">

                    <i class="bi bi-check-circle-fill"></i>

                    <?php
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>

                </div>

            <?php } ?>

            <?php if (isset($_SESSION['error'])) { ?>

                <div class="alert alert-danger">

                    <i class="bi bi-exclamation-triangle-fill"></i>

                    <?php
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>

                </div>

            <?php } ?>

            <!-- Table Card -->

            <div class="card page-card">

                <div class="card-header bg-white">

                    <div class="row align-items-center">

                        <div class="col-md-6">

                            <h5 class="mb-0">
                                Class List
                            </h5>

                        </div>

                        <div class="col-md-6 text-end">

                            <a href="add.php"
                                class="btn btn-primary">

                                <i class="bi bi-plus-circle"></i>

                                Add Class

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
                                placeholder="Search Class...">

                        </div>

                    </div>

                    <div class="table-responsive">

                        <table
                            class="table table-bordered table-hover"
                            id="classTable">

                            <thead>

                                <tr>

                                    <th width="80">
                                        ID
                                    </th>

                                    <th>
                                        Class Name
                                    </th>

                                    <th>
                                        Description
                                    </th>

                                    <th width="120">
                                        Status
                                    </th>

                                    <th width="180">
                                        Actions
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                ?>

                                        <tr>

                                            <td>
                                                <?php echo $row['id']; ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['class_name']); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['description']); ?>
                                            </td>

                                            <td>

                                                <?php
                                                if ($row['status'] == 'Active') {
                                                ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle"></i> Active
                                                    </span>
                                                <?php
                                                } else {
                                                ?>
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-x-circle"></i> Inactive
                                                    </span>
                                                <?php
                                                }
                                                ?>

                                            </td>

                                            <td>

                                                <!-- <a
                                        href="edit.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-warning btn-sm action-btn">

                                        <i class="bi bi-pencil-square"></i>

                                    </a> -->

                                                <a
                                                    href="delete.php?id=<?php echo $row['id']; ?>"
                                                    class="btn btn-danger btn-sm action-btn"
                                                    onclick="return confirm('Are you sure you want to delete this class?');">

                                                    <i class="bi bi-trash"></i>

                                                </a>

                                                <?php if ($row['status'] == 'Active') { ?>

                                                    <a
                                                        href="change-status.php?id=<?php echo $row['id']; ?>&status=Inactive"
                                                        class="btn btn-danger btn-sm"
                                                        title="Deactivate Class"
                                                        onclick="return confirm('Are you sure you want to deactivate this class?');">

                                                        <i class="bi bi-x-lg"></i>

                                                    </a>

                                                <?php } else { ?>

                                                    <a
                                                        href="change-status.php?id=<?php echo $row['id']; ?>&status=Active"
                                                        class="btn btn-success btn-sm"
                                                        title="Activate Class"
                                                        onclick="return confirm('Are you sure you want to activate this class?');">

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

                                        <td colspan="5" class="text-center">

                                            No Classes Found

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
                        '#classTable tbody tr'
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
        console.log(result);
    </script>

</body>

</html>