<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$error_message = '';

/*
|--------------------------------------------------------------------------
| Fetch Active Classes
|--------------------------------------------------------------------------
*/

$class_sql = "
SELECT
    id,
    class_name
FROM classes
ORDER BY id DESC
";

$classes_result = mysqli_query(
    $conn,
    $class_sql
);

/*
|--------------------------------------------------------------------------
| Save Chapter
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject_id = (int)$_POST['subject_id'];

    $chapter_name = trim(
        $_POST['chapter_name']
    );

    $description = trim(
        $_POST['description']
    );

    $status = trim(
        $_POST['status']
    );

    if (
        empty($subject_id) ||
        empty($chapter_name)
    ) {
        $error_message =
            "Please fill all required fields.";
    } else {
        $sql = "
        INSERT INTO chapters
        (
            subject_id,
            chapter_name,
            description,
            status
        )
        VALUES
        (
            ?, ?, ?, ?
        )
        ";

        $stmt = mysqli_prepare(
            $conn,
            $sql
        );

        mysqli_stmt_bind_param(
            $stmt,
            "isss",
            $subject_id,
            $chapter_name,
            $description,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] =
                "Chapter added successfully.";

            header("Location:list.php");
            exit;
        } else {
            $error_message =
                "Unable to add chapter.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Add Chapter</title>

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

        .form-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }
    </style>

</head>

<body>

    <?php include '../static/admin_sidebar.php'; ?>

    <div class="main-content">

        <!-- Top Bar -->
        <?php
        $pageTitle = "Add Chapter";
        include '../static/topbar.php';
        ?>

        <div class="container-fluid p-4">

            <div class="card form-card">

                <div class="card-header bg-white">

                    <h5 class="mb-0">
                        Chapter Information
                    </h5>

                </div>

                <div class="card-body">

                    <?php if (!empty($error_message)) { ?>

                        <div class="alert alert-danger">

                            <?php echo $error_message; ?>

                        </div>

                    <?php } ?>

                    <form method="POST">

                        <!-- Class -->

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Class

                                </label>

                                <select
                                    id="class_id"
                                    class="form-select">

                                    <option value="">
                                        Select Class
                                    </option>

                                    <?php
                                    while (
                                        $class =
                                        mysqli_fetch_assoc(
                                            $classes_result
                                        )
                                    ) {
                                    ?>

                                        <option
                                            value="<?php echo $class['id']; ?>">

                                            <?php
                                            echo htmlspecialchars(
                                                $class['class_name']
                                            );
                                            ?>

                                        </option>

                                    <?php
                                    }
                                    ?>

                                </select>

                            </div>

                            <!-- Subject -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    Subject

                                </label>

                                <select
                                    name="subject_id"
                                    id="subject_id"
                                    class="form-select"
                                    disabled
                                    required>

                                    <option value="">
                                        Select Subject
                                    </option>

                                </select>

                            </div>

                        </div>

                        <!-- Chapter Name -->

                        <div class="mb-3">

                            <label class="form-label">

                                Chapter Name

                            </label>

                            <input
                                type="text"
                                name="chapter_name"
                                class="form-control"
                                required>

                        </div>

                        <!-- Description -->

                        <div class="mb-3">

                            <label class="form-label">

                                Description

                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="3"></textarea>

                        </div>

                        <!-- Status -->

                        <div class="mb-4">

                            <label class="form-label">

                                Status

                            </label>

                            <select
                                name="status"
                                class="form-select">

                                <option value="Active">
                                    Active
                                </option>

                                <option value="Inactive" selected>
                                    Inactive
                                </option>

                            </select>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-warning">

                            <i class="bi bi-plus-circle"></i>

                            Add Chapter

                        </button>

                        <a
                            href="list.php"
                            class="btn btn-secondary">

                            Cancel

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script>
        document
            .getElementById('class_id')
            .addEventListener('change', function() {

                let classId = this.value;

                let subjectDropdown =
                    document.getElementById(
                        'subject_id'
                    );

                subjectDropdown.innerHTML =
                    '<option>Loading...</option>';

                subjectDropdown.disabled = true;

                if (classId === '') {
                    subjectDropdown.innerHTML =
                        '<option value="">Select Subject</option>';

                    return;
                }

                fetch(
                        '../ajax/get-subjects.php?class_id=' +
                        classId
                    )
                    .then(response => response.text())
                    .then(data => {

                        subjectDropdown.innerHTML =
                            data;

                        subjectDropdown.disabled =
                            false;

                    });

            });
    </script>

</body>

</html>