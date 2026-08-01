<?php
require_once '../config/constants.php';
require_once '../config/db.php';
require_once '../common_files/auth_admin.php';
requireAdmin();

/*
|--------------------------------------------------------------------------
| Dashboard Counts
|--------------------------------------------------------------------------
*/

$class_count = 0;
$subject_count = 0;
$chapter_count = 0;
$student_count = 0;

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) total FROM classes WHERE status='Active'"
);
$class_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) total FROM subjects WHERE status='Active'"
);
$subject_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) total FROM chapters WHERE status='Active'"
);
$chapter_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) total FROM lessons WHERE status='Active'"
);
$lesson_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) total FROM tests WHERE status='Active'"
);
$test_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) total FROM questions WHERE status='Active'"
);
$question_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) total FROM students WHERE status='Active'"
);
$student_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) total FROM queries WHERE status='New' OR status='Work In Progress'"
);
$query_count = mysqli_fetch_assoc($result)['total'];

/*
|--------------------------------------------------------------------------
| Recent Students
|--------------------------------------------------------------------------
*/

$student_sql = "
SELECT
    student_id,
    name,
    standard,
    status,
    added_date
FROM students
ORDER BY id DESC
LIMIT 10
";

$student_result = mysqli_query(
    $conn,
    $student_sql
);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <?php require_once '../common_files/third_party_urls.php'; ?>
    <link href="css/sidebar_design.css" rel="stylesheet">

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

        .dashboard-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .dashboard-card h2 {
            font-weight: 700;
        }

        .quick-action {
            border: none;
            border-radius: 15px;
            transition: .3s;
        }

        .quick-action:hover {
            transform: translateY(-5px);
        }

        .table-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }
    </style>

</head>

<body>

    <?php include 'static/admin_sidebar.php'; ?>

    <!-- Main Content -->

    <div class="main-content">

        <!-- Top Bar -->
        <?php
        include 'static/topbar.php';
        ?>

        <div class="container-fluid p-4">

            <!-- Stats -->

            <div class="row g-4 mb-4">

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6>Active Classes</h6>
                            <h2 class="text-primary">
                                <?php echo $class_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6>Active Subjects</h6>
                            <h2 class="text-success">
                                <?php echo $subject_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6>Active Chapters</h6>
                            <h2 class="text-warning">
                                <?php echo $chapter_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6>Active Lessons</h6>
                            <h2 class="text-secondary">
                                <?php echo $lesson_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6>Active Tests</h6>
                            <h2 class="text-danger">
                                <?php echo $test_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6>Active Questions</h6>
                            <h2 class="text-info">
                                <?php echo $question_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6>Active Students</h6>
                            <h2 class="text-dark">
                                <?php echo $student_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card dashboard-card">
                        <div class="card-body">
                            <h6>Active Queries</h6>
                            <h2 class="text-success">
                                <?php echo $query_count; ?>
                            </h2>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Quick Actions -->

            <h4 class="mb-3">
                Quick Actions
            </h4>

            <div class="row g-4 mb-5">

                <div class="col-md-2">
                    <a href="classes/add.php"
                        class="btn btn-primary w-100 p-4 quick-action">
                        + Add Class
                    </a>
                </div>

                <div class="col-md-2">
                    <a href="subjects/add.php"
                        class="btn btn-success w-100 p-4 quick-action">
                        + Add Subject
                    </a>
                </div>

                <div class="col-md-2">
                    <a href="chapters/add.php"
                        class="btn btn-warning w-100 p-4 quick-action">
                        + Add Chapter
                    </a>
                </div>

                <div class="col-md-2">
                    <a href="lessons/add.php"
                        class="btn btn-secondary w-100 p-4 quick-action">
                        + Add Lesson
                    </a>
                </div>

                <div class="col-md-2">
                    <a href="tests/add.php"
                        class="btn btn-danger w-100 p-4 quick-action">
                        + Add Test
                    </a>
                </div>

                <div class="col-md-2">
                    <a href="questions/add.php"
                        class="btn btn-info w-100 p-4 quick-action">
                        + Add Question
                    </a>
                </div>

            </div>

            <!-- Recent Students -->

            <div class="card table-card">

                <div class="card-header bg-white">

                    <h5 class="mb-0">
                        Recent Student Registrations
                    </h5>

                </div>

                <div class="card-body">

                    <table class="table table-hover">

                        <thead>

                            <tr>
                                <th>SID</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Status</th>
                                <th>Added Date</th>
                            </tr>

                        </thead>

                        <tbody>
                            <?php
                            if (mysqli_num_rows($student_result) > 0) {
                                while ($student = mysqli_fetch_assoc($student_result)) {
                            ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?php echo htmlspecialchars($student['student_id']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($student['name']); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($student['standard']); ?>
                                        </td>

                                        <td>
                                            <?php if ($student['status'] == 'Active') { ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php } else { ?>
                                                <span class="badge bg-danger">Inactive</span>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <?php echo date(
                                                "d M Y",
                                                strtotime(
                                                    $student['added_date']
                                                )
                                            ); ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No students registered yet.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>