<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$sql = "SELECT q.*, s.student_id AS student_code, s.name
FROM queries q
INNER JOIN students s ON s.id=q.student_id
ORDER BY q.id DESC";
$result = mysqli_query($conn, $sql);

$total = mysqli_num_rows($result);
$new = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM queries WHERE status='New'"))['total'];
$wip = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM queries WHERE status='Work In Progress'"))['total'];
$completed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM queries WHERE status='Completed'"))['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Queries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../css/sidebar_design.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9
        }

        .main-content {
            margin-left: 250px
        }

        .topbar {
            background: #fff;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05)
        }

        .page-card,
        .count-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08)
        }

        .table th {
            background: #f8f9fa
        }
    </style>
</head>

<body>
    <?php include '../static/admin_sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar d-flex justify-content-between">
            <h4>Manage Queries</h4>
            <div>Welcome Admin</div>
        </div>
        <div class="container-fluid p-4">
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Total Queries</h6>
                            <h2 class="text-primary"><?= $total ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>New</h6>
                            <h2 class="text-warning"><?= $new ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Work In Progress</h6>
                            <h2 class="text-info"><?= $wip ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Completed</h6>
                            <h2 class="text-success"><?= $completed ?></h2>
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

            <div class="card page-card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Query List</h5>
                    <input id="searchInput" class="form-control w-25" placeholder="Search...">
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="queryTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= htmlspecialchars($row['student_code']) ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= htmlspecialchars($row['title']) ?></td>
                                            <td><?= htmlspecialchars($row['category']) ?></td>
                                            <td>
                                                <?php
                                                if ($row['status'] == "New") echo '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass"></i> New</span>';
                                                elseif ($row['status'] == "Work In Progress") echo '<span class="badge bg-primary"><i class="bi bi-tools"></i> Work In Progress</span>';
                                                else echo '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Completed</span>';
                                                ?>
                                            </td>
                                            <td><?= date("d M Y", strtotime($row['added_at'])) ?></td>
                                            <td>
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#m<?= $row['id'] ?>"><i class="bi bi-eye"></i></button>
                                                <?php if ($row['status'] == 'Completed') { ?>

                                                    <a href="delete.php?id=<?= $row['id'] ?>"
                                                        class="btn btn-danger btn-sm"
                                                        title="Delete Query"
                                                        onclick="return confirm('Are you sure you want to delete this completed query?');">

                                                        <i class="bi bi-trash"></i>

                                                    </a>

                                                <?php } else { ?>

                                                    <button
                                                        class="btn btn-danger btn-sm"
                                                        disabled
                                                        title="Only completed queries can be deleted">

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                <?php } ?>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="m<?= $row['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Query Details</h5>
                                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <p><strong>Student :</strong> <?= htmlspecialchars($row['name']) ?> (<?= htmlspecialchars($row['student_code']) ?>)</p>
                                                                <p><strong>Title :</strong> <?= htmlspecialchars($row['title']) ?></p>
                                                            </div>
                                                            <div class="col-6">
                                                                <p><strong>Category :</strong> <?= htmlspecialchars($row['category']) ?></p>
                                                                <p><strong>Status :</strong>
                                                                    <?php
                                                                    if ($row['status'] == "New") echo '<span class="badge bg-warning text-dark">New</span>';
                                                                    elseif ($row['status'] == "Work In Progress") echo '<span class="badge bg-primary">Work In Progress</span>';
                                                                    else echo '<span class="badge bg-success">Completed</span>';
                                                                    ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <p><?php echo $row['description']; ?></p>
                                                        <hr>
                                                        <div class="row">
                                                            <div class="col-8">
                                                                <select
                                                                    class="form-select"
                                                                    id="statusSelect<?= $row['id'] ?>"
                                                                    onchange="updateStatus('statusSelect<?= $row['id']; ?>', 'changeStatusBtn<?= $row['id']; ?>', <?= $row['id'] ?>)">
                                                                    <option value="">-- Select Status --</option>
                                                                    <option value="New">New</option>
                                                                    <option value="Work In Progress">Work In Progress</option>
                                                                    <option value="Completed">Completed</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-4">
                                                                <a
                                                                    href="javascript:void(0)"
                                                                    id="changeStatusBtn<?= $row['id'] ?>"
                                                                    class="btn btn-primary disabled">
                                                                    <i class="bi bi-arrow-repeat"></i>
                                                                    Change Status
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No Queries Found</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let f = this.value.toLowerCase();
            document.querySelectorAll('#queryTable tbody tr').forEach(r => {
                r.style.display = r.innerText.toLowerCase().includes(f) ? '' : 'none';
            });
        });

        function updateStatus(selectId, changeStatusId, queryId) {
            const statusSelect = document.getElementById(selectId);
            const changeStatusBtn = document.getElementById(changeStatusId);
            const status = statusSelect.value;
            if (status === "") {
                changeStatusBtn.classList.add("disabled");
                changeStatusBtn.href = "javascript:void(0)";
            } else {
                changeStatusBtn.classList.remove("disabled");
                changeStatusBtn.href =
                    "change-status.php?id=" +
                    queryId +
                    "&status=" +
                    encodeURIComponent(status);
            }
        }
    </script>
</body>

</html>