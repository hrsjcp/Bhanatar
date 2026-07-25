<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

/*
|--------------------------------------------------------------------------
| Tests List
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    t.*,
    c.class_name,
    s.subject_name,
    ch.chapter_name
FROM tests t

LEFT JOIN classes c
ON t.class_id = c.id

LEFT JOIN subjects s
ON t.subject_id = s.id

LEFT JOIN chapters ch
ON t.chapter_id = ch.id

ORDER BY t.id DESC
";

$result =
    mysqli_query(
        $conn,
        $sql
    );

$test_count =
    mysqli_num_rows(
        $result
    );

/*
|--------------------------------------------------------------------------
| Active Tests
|--------------------------------------------------------------------------
*/

$sql = "
SELECT COUNT(*) AS total
FROM tests
WHERE status = 'Active'
";

$row =
    mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            $sql
        )
    );

$active_test_count = $row['total'];

$sql = "
SELECT COUNT(*) AS total
FROM tests
WHERE is_premium = 1";

$row = mysqli_fetch_assoc(mysqli_query($conn, $sql));

$premium_tests_count = $row['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Manage Tests
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css"
        rel="stylesheet">

    <link
        href="../css/sidebar_design.css"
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

        .page-card,
        .count-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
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

        <!-- Topbar -->
        <div class="topbar d-flex justify-content-between">
            <h4 class="mb-0">
                Manage Tests
            </h4>
            <div>
                Welcome Admin
            </div>
        </div>

        <div class="container-fluid p-4">

            <!-- Summary -->

            <div class="row mb-4">

                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>
                                Total Tests
                            </h6>
                            <h2 class="text-primary">
                                <?php
                                echo $test_count;
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>
                                Active Tests
                            </h6>
                            <h2 class="text-success">
                                <?php
                                echo $active_test_count;
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>
                                Inactive Tests
                            </h6>
                            <h2 class="text-warning">
                                <?php
                                echo $test_count - $active_test_count;
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card count-card">
                        <div class="card-body">
                            <h6>
                                Premium Tests
                            </h6>
                            <h2 class="text-danger">
                                <?php
                                echo $premium_tests_count;
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>

            </div>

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

            <!-- Table -->

            <div class="card page-card">

                <div class="card-header bg-white">

                    <div class="row align-items-center">

                        <div class="col-md-6">

                            <h5 class="mb-0">
                                Test List
                            </h5>

                        </div>

                        <div class="col-md-6 text-end">

                            <a
                                href="add.php"
                                class="btn btn-primary">

                                <i class="bi bi-plus-circle"></i>

                                Add Test

                            </a>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <!-- Search -->

                    <div class="row mb-3">

                        <div class="col-md-4">

                            <input
                                type="text"
                                id="searchInput"
                                class="form-control"
                                placeholder="Search Test...">

                        </div>

                    </div>

                    <div class="table-responsive">

                        <table
                            class="table table-bordered table-hover"
                            id="testTable">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>Test Name</th>

                                    <th>Class</th>

                                    <th>Subject</th>

                                    <th>Chapter</th>

                                    <th>Type</th>

                                    <th>Questions</th>

                                    <th>Marks</th>

                                    <th>Duration</th>

                                    <th>Access Type</th>

                                    <th>Status</th>

                                    <th width="180">
                                        Actions
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                if (
                                    mysqli_num_rows(
                                        $result
                                    ) > 0
                                ) {
                                    while (
                                        $row =
                                        mysqli_fetch_assoc(
                                            $result
                                        )
                                    ) {
                                ?>

                                        <tr>

                                            <td>
                                                <?php echo $row['id']; ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['test_name']); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['class_name']); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['subject_name']); ?>
                                            </td>

                                            <td>
                                                <?php echo htmlspecialchars($row['chapter_name'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                <?php echo $row['test_type']; ?>
                                            </td>

                                            <td>
                                                <?php echo $row['total_questions']; ?>
                                            </td>

                                            <td>
                                                <?php echo $row['total_marks']; ?>
                                            </td>

                                            <td>
                                                <?php echo $row['duration_minutes']; ?>
                                                Min
                                            </td>

                                            <td>
                                                <?php if($row['is_premium'] == 1) { ?>
                                                    <span class="badge bg-success"><i class="bi bi-star-fill"></i> Premium</span>
                                                <?php } else { ?>
                                                    <span class="badge bg-primary"><i class="bi bi-unlock-fill"></i> Free</span>
                                                <?php } ?>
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

                                                <!-- Edit -->

                                                <!-- <a
                                                    href="edit.php?id=<?php echo $row['id']; ?>"
                                                    class="btn btn-warning btn-sm">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a> -->

                                                <!-- Delete -->

                                                <a
                                                    href="delete.php?id=<?php echo $row['id']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete this test?');">

                                                    <i class="bi bi-trash"></i>

                                                </a>

                                                <!-- Status Change -->

                                                <?php if ($row['status'] == 'Active') { ?>

                                                    <a
                                                        href="change-status.php?id=<?php echo $row['id']; ?>&status=Inactive"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Deactivate this test?');">

                                                        <i class="bi bi-x-lg"></i>

                                                    </a>

                                                <?php } else { ?>

                                                    <a
                                                        href="change-status.php?id=<?php echo $row['id']; ?>&status=Active"
                                                        class="btn btn-success btn-sm"
                                                        onclick="return confirm('Activate this test?');">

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
                                            colspan="11"
                                            class="text-center">

                                            No Tests Found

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
            .getElementById(
                'searchInput'
            )
            .addEventListener(
                'keyup',
                function() {
                    let filter =
                        this.value.toLowerCase();

                    let rows =
                        document.querySelectorAll(
                            '#testTable tbody tr'
                        );

                    rows.forEach(
                        function(row) {
                            let text =
                                row.innerText.toLowerCase();

                            row.style.display =
                                text.includes(filter) ?
                                '' :
                                'none';
                        }
                    );
                }
            );
    </script>

</body>

</html>