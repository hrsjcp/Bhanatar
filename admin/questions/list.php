<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$records_per_page = 200;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $records_per_page;

$total_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM questions"));
$question_count = (int)$total_row['total'];

$active_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM questions WHERE status='Active'"));
$active_question_count = (int)$active_row['total'];

$total_pages = max(1, ceil($question_count / $records_per_page));

$sql = "
SELECT
    q.id,
    q.question,
    q.option1,
    q.option2,
    q.option3,
    q.option4,
    q.answer,
    q.status,
    t.test_name
FROM questions q
LEFT JOIN tests t ON t.id=q.test_id
ORDER BY q.id DESC
LIMIT $records_per_page OFFSET $offset";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Questions</title>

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

        .page-card,
        .count-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .table th {
            background: #f8f9fa;
        }
    </style>
</head>

<body>

    <?php include '../static/admin_sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between">
            <h4 class="mb-0">Manage Questions</h4>
            <div>Welcome Admin</div>
        </div>

        <div class="container-fluid p-4">

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Total Questions</h6>
                            <h2 class="text-primary"><?= $question_count ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Active Questions</h6>
                            <h2 class="text-success"><?= $active_question_count ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Inactive Questions</h6>
                            <h2 class="text-warning"><?= $question_count - $active_question_count ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (isset($_SESSION['success'])) { ?><div class="alert alert-success"><?= $_SESSION['success'];
                                                                                        unset($_SESSION['success']); ?></div><?php } ?>
            <?php if (isset($_SESSION['error'])) { ?><div class="alert alert-danger"><?= $_SESSION['error'];
                                                                                    unset($_SESSION['error']); ?></div><?php } ?>

            <div class="card page-card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Question List</h5>
                    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Question</a>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search Question...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="questionTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Test</th>
                                    <th>Question</th>
                                    <th>Correct Answer</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['test_name'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars(strlen($row['question']) > 100 ? substr($row['question'], 0, 100) . '...' : $row['question']) ?></td>
                                        <td>
                                            <?php
                                            switch ($row['answer']) {
                                                case 1:
                                                    echo htmlspecialchars($row['option1']);
                                                    break;
                                                case 2:
                                                    echo htmlspecialchars($row['option2']);
                                                    break;
                                                case 3:
                                                    echo htmlspecialchars($row['option3']);
                                                    break;
                                                case 4:
                                                    echo htmlspecialchars($row['option4']);
                                                    break;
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
                                            <a
                                                href="delete.php?id=<?php echo $row['id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                title="Delete Question"
                                                onclick="return confirm('Are you sure you want to delete this question?');">
                                                <i class="bi bi-trash"></i>
                                            </a>

                                            <?php if ($row['status'] == 'Active') { ?>
                                                <a href="change-status.php?id=<?= $row['id'] ?>&status=Inactive" class="btn btn-danger btn-sm"><i class="bi bi-x-lg"></i></a>
                                            <?php } else { ?>
                                                <a href="change-status.php?id=<?= $row['id'] ?>&status=Active" class="btn btn-success btn-sm"><i class="bi bi-check-lg"></i></a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>

                            </tbody>
                        </table>
                    </div>

                    <nav class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1) { ?>
                                <li class="page-item"><a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a></li>
                            <?php } ?>

                            <?php
                            $start = max(1, $page - 3);
                            $end = min($total_pages, $page + 3);
                            for ($i = $start; $i <= $end; $i++) {
                            ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php } ?>

                            <?php if ($page < $total_pages) { ?>
                                <li class="page-item"><a class="page-link" href="?page=<?= $page + 1 ?>">Next</a></li>
                            <?php } ?>
                        </ul>
                    </nav>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("searchInput").addEventListener("keyup", function() {
            let f = this.value.toLowerCase();
            document.querySelectorAll("#questionTable tbody tr").forEach(r => {
                r.style.display = r.innerText.toLowerCase().includes(f) ? "" : "none";
            });
        });
    </script>

</body>

</html>