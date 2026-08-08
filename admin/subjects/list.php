<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
$sql = "
SELECT
    s.id,
    s.subject_name,
    s.description,
    s.status,
    c.class_name
FROM subjects s
INNER JOIN classes c
    ON c.id = s.class_id
ORDER BY s.id DESC
";
$result = mysqli_query($conn, $sql);
$subject_count = mysqli_num_rows($result);
$sql = "
SELECT COUNT(*) AS total
FROM subjects
WHERE status = 'Active'
";
$row = mysqli_fetch_assoc(mysqli_query($conn, $sql));
$active_subject_count = $row['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
    <title>Manage Subjects</title>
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

        .subject-icon {
            font-size: 20px;
        }
    </style>
</head>

<body>
    <?php include '../static/admin_sidebar.php'; ?>
    <div class="main-content">
        <!-- Top Bar -->
        <?php
        $pageTitle = "Manage Subjects";
        include '../static/topbar.php';
        ?>
        <div class="container-fluid p-4">
            <!-- Session Messages -->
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
            <!-- Summary -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Total Subjects</h6>
                            <h2 class="text-primary">
                                <?php echo $subject_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Active Subjects</h6>
                            <h2 class="text-success">
                                <?php echo $active_subject_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Inactive Subjects</h6>
                            <h2 class="text-warning">
                                <?php echo $subject_count - $active_subject_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Subject Table -->
            <div class="card page-card">
                <div class="card-header bg-white">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0">
                                Subject List
                            </h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="add.php"
                                class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i>
                                Add Subject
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
                                placeholder="Search Subject...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table
                            class="table table-bordered table-hover"
                            id="subjectTable">
                            <thead>
                                <tr>
                                    <th width="80">
                                        ID
                                    </th>
                                    <th width="180">
                                        Class
                                    </th>
                                    <th width="220">
                                        Subject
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
                                                <span class="badge bg-primary">
                                                    <?php
                                                    echo htmlspecialchars(
                                                        $row['class_name']
                                                    );
                                                    ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $row['subject_name']
                                                );
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $row['description']
                                                );
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if ($row['status'] == 'Active') {
                                                ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle"></i> Active
                                                    <?php
                                                } else {
                                                    ?>
                                                        <span class="badge bg-danger">
                                                            <i class="bi bi-x-circle"></i> Inactive
                                                        <?php
                                                    }
                                                        ?>
                                            </td>
                                            <td>
                                                <!-- <a
                                        href="edit.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                    </a> -->
                                                <a
                                                    href="delete.php?id=<?php echo $row['id']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this subject?');">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                                <?php if ($row['status'] == 'Active') { ?>
                                                    <a
                                                        href="change-status.php?id=<?php echo $row['id']; ?>&status=Inactive"
                                                        class="btn btn-danger btn-sm"
                                                        title="Deactivate Class"
                                                        onclick="return confirm('Are you sure you want to deactivate this subject?');">
                                                        <i class="bi bi-x-lg"></i>
                                                    </a>
                                                <?php } else { ?>
                                                    <a
                                                        href="change-status.php?id=<?php echo $row['id']; ?>&status=Active"
                                                        class="btn btn-success btn-sm"
                                                        title="Activate Class"
                                                        onclick="return confirm('Are you sure you want to activate this subject?');">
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
                                        <td colspan="6"
                                            class="text-center">
                                            No Subjects Found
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
                        '#subjectTable tbody tr'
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