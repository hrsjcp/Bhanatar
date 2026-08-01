<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$success_message = '';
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
ORDER BY class_name ASC
";

$classes_result = mysqli_query(
    $conn,
    $class_sql
);

/*
|--------------------------------------------------------------------------
| Save Subject
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id = (int)$_POST['class_id'];

    $subject_name = trim(
        $_POST['subject_name']
    );

    $description = trim(
        $_POST['description']
    );

    $icon = trim(
        $_POST['icon']
    );

    $color = trim(
        $_POST['color']
    );

    $status = trim(
        $_POST['status']
    );

    if (
        empty($class_id) ||
        empty($subject_name)
    ) {
        $error_message =
            "Please fill all required fields.";
    } else {
        $sql = "
        INSERT INTO subjects
        (
            class_id,
            subject_name,
            description,
            icon,
            color,
            status
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?
        )
        ";

        $stmt = mysqli_prepare(
            $conn,
            $sql
        );

        mysqli_stmt_bind_param(
            $stmt,
            "isssss",
            $class_id,
            $subject_name,
            $description,
            $icon,
            $color,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] =
                "Subject added successfully.";

            header("Location:list.php");
            exit;
        } else {
            $error_message =
                "Unable to add subject.";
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

    <title>Add Subject</title>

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
        $pageTitle = "Add Subject";
        include '../static/topbar.php';
        ?>

        <div class="container-fluid p-4">

            <div class="card form-card">

                <div class="card-header bg-white">

                    <h5 class="mb-0">
                        Subject Information
                    </h5>

                </div>

                <div class="card-body">

                    <?php if (!empty($error_message)) { ?>

                        <div class="alert alert-danger">

                            <?php
                            echo $error_message;
                            ?>

                        </div>

                    <?php } ?>

                    <form method="POST">

                        <!-- Class -->

                        <div class="mb-3">

                            <label class="form-label">

                                Class

                                <span class="text-danger">
                                    *
                                </span>

                            </label>

                            <select
                                name="class_id"
                                class="form-select"
                                required>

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

                        <!-- Subject Name -->

                        <div class="mb-3">

                            <label class="form-label">

                                Subject Name

                            </label>

                            <input
                                type="text"
                                name="subject_name"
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

                        <!-- Icon -->

                        <div class="mb-3">

                            <label class="form-label">

                                Bootstrap Icon

                            </label>

                            <select
                                name="icon"
                                class="form-select">

                                <option value="bi-book">
                                    bi-book
                                </option>

                                <option value="bi-calculator">
                                    bi-calculator
                                </option>

                                <option value="bi-flask">
                                    bi-flask
                                </option>

                                <option value="bi-laptop">
                                    bi-laptop
                                </option>

                                <option value="bi-globe">
                                    bi-globe
                                </option>

                            </select>

                        </div>

                        <!-- Color -->

                        <div class="mb-3">

                            <label class="form-label">

                                Color

                            </label>

                            <select
                                name="color"
                                class="form-select">

                                <option value="primary">
                                    Blue
                                </option>

                                <option value="success">
                                    Green
                                </option>

                                <option value="danger">
                                    Red
                                </option>

                                <option value="warning">
                                    Yellow
                                </option>

                                <option value="dark">
                                    Black
                                </option>

                            </select>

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
                            class="btn btn-success">

                            <i class="bi bi-plus-circle"></i>

                            Add Subject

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

</body>

</html>