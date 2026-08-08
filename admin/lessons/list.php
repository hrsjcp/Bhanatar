<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();
$sql = "
SELECT
    l.id,
    l.lesson_no,
    l.lesson_title,
    l.short_description,
    l.status,
    c.class_name,
    s.subject_name,
    ch.chapter_name
FROM lessons l
INNER JOIN chapters ch
    ON ch.id = l.chapter_id
INNER JOIN subjects s
    ON s.id = ch.subject_id
INNER JOIN classes c
    ON c.id = s.class_id
ORDER BY l.id DESC
";
$result = mysqli_query($conn, $sql);
$lesson_count = mysqli_num_rows($result);
$sql = "
SELECT COUNT(*) AS total
FROM lessons
WHERE status = 'Active'
";
$row = mysqli_fetch_assoc(mysqli_query($conn, $sql));
$active_lesson_count = $row['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
    <title>Manage Lessons</title>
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

        .lesson-title {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <?php include '../static/admin_sidebar.php'; ?>
    <div class="main-content">
        <!-- Top Bar -->
        <?php
        $pageTitle = "Manage Lessons";
        include '../static/topbar.php';
        ?>
        <div class="container-fluid p-4">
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
                            <h6>Total Lessons</h6>
                            <h2 class="text-primary">
                                <?php echo $lesson_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Total Lessons</h6>
                            <h2 class="text-success">
                                <?php echo $active_lesson_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>Inactive Lessons</h6>
                            <h2 class="text-warning">
                                <?php echo $lesson_count - $active_lesson_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card page-card">
                <div class="card-header bg-white">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0">
                                Lesson List
                            </h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="add.php"
                                class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i>
                                Add Lesson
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
                                placeholder="Search Lesson...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table
                            class="table table-bordered table-hover"
                            id="lessonTable">
                            <thead>
                                <tr>
                                    <th width="80">
                                        ID
                                    </th>
                                    <th width="120">
                                        Class
                                    </th>
                                    <th width="180">
                                        Subject
                                    </th>
                                    <th width="220">
                                        Chapter
                                    </th>
                                    <th width="100">
                                        No.
                                    </th>
                                    <th>
                                        Lesson Title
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
                                                <?php echo htmlspecialchars($row['subject_name']); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($row['chapter_name']); ?>
                                            </td>
                                            <td>
                                                <?php echo $row['lesson_no']; ?>
                                            </td>
                                            <td class="lesson-title">
                                                <?php echo htmlspecialchars($row['lesson_title']); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($row['short_description']); ?>
                                            </td>
                                            <td>
                                                <?php if ($row['status'] == 'Active') { ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle"></i> Active
                                                    </span>
                                                <?php } else { ?>
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-x-circle"></i> Inactive
                                                    </span>
                                                <?php } ?>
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
                                                    onclick="return confirm('Are you sure you want to delete this lesson?');">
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
                                        <td colspan="9" class="text-center">
                                            No Lessons Found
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
                        '#lessonTable tbody tr'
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