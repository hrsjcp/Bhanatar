<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';

session_start();

$success_message = '';
$error_message = '';

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $class_name = trim($_POST['class_name']);
    $description = trim($_POST['description']);
    $status = trim($_POST['status']);

    if(empty($class_name))
    {
        $error_message = "Class Name is required.";
    }
    else
    {
        // Check duplicate class

        $sql = "
        SELECT id
        FROM classes
        WHERE class_name = ?
        LIMIT 1
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $class_name
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) > 0)
        {
            $error_message =
                "Class already exists.";
        }
        else
        {
            $sql = "
            INSERT INTO classes
            (
                class_name,
                description,
                status
            )
            VALUES
            (
                ?, ?, ?
            )
            ";

            $stmt = mysqli_prepare(
                $conn,
                $sql
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $class_name,
                $description,
                $status
            );

            if(mysqli_stmt_execute($stmt))
            {
                $success_message =
                    "Class added successfully.";

                $_POST = [];
            }
            else
            {
                $error_message =
                    "Unable to add class.";
            }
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

<title>Add Class</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<link href="../css/sidebar_design.css"
      rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.main-content{
    margin-left:250px;
}

.topbar{
    background:#fff;
    padding:15px 25px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.form-card{
    border:none;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

.required{
    color:red;
}

</style>

</head>

<body>

<?php include '../static/admin_sidebar.php'; ?>

<div class="main-content">

    <!-- Topbar -->

    <div class="topbar d-flex justify-content-between">

        <h4 class="mb-0">
            Add New Class
        </h4>

        <div>
            Welcome Admin
        </div>

    </div>

    <div class="container-fluid p-4">

        <div class="row justify-content-center">

            <div class="col-lg-12 col-md-12">

                <div class="card form-card">

                    <div class="card-header bg-white">

                        <div class="d-flex justify-content-between">

                            <h5 class="mb-0">
                                Class Information
                            </h5>

                            <a href="list.php"
                               class="btn btn-secondary btn-sm">

                                <i class="bi bi-arrow-left"></i>

                                Back

                            </a>

                        </div>

                    </div>

                    <div class="card-body">

                        <?php if(!empty($success_message)) { ?>

                            <div class="alert alert-success">

                                <i class="bi bi-check-circle-fill"></i>

                                <?php echo $success_message; ?>

                            </div>

                        <?php } ?>

                        <?php if(!empty($error_message)) { ?>

                            <div class="alert alert-danger">

                                <i class="bi bi-exclamation-triangle-fill"></i>

                                <?php echo $error_message; ?>

                            </div>

                        <?php } ?>

                        <form method="POST">

                            <!-- Class Name -->

                            <div class="mb-3">

                                <label class="form-label">

                                    Class Name

                                    <span class="required">*</span>

                                </label>

                                <input
                                    type="text"
                                    name="class_name"
                                    class="form-control"
                                    value="<?php echo $_POST['class_name'] ?? ''; ?>"
                                    placeholder="Enter Class Name"
                                    required>

                            </div>

                            <!-- Description -->

                            <div class="mb-3">

                                <label class="form-label">

                                    Description

                                </label>

                                <textarea
                                    name="description"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Enter Description"><?php echo $_POST['description'] ?? ''; ?></textarea>

                            </div>

                            <!-- Status -->

                            <div class="mb-4">

                                <label class="form-label">

                                    Status

                                </label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option value="Active"
                                        <?php
                                        echo (($_POST['status'] ?? '') == 'Active')
                                            ? 'selected'
                                            : '';
                                        ?>>
                                        Active
                                    </option>

                                    <option value="Inactive"
                                        <?php
                                        echo (($_POST['status'] ?? '') == 'Inactive')
                                            ? 'selected'
                                            : '';
                                        ?>>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                            <!-- Buttons -->

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    <i class="bi bi-plus-circle"></i>

                                    Add Class

                                </button>

                                <a
                                    href="list.php"
                                    class="btn btn-outline-secondary">

                                    Cancel

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>