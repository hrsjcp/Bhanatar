<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$success_message = '';
$error_message   = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_id =
        (int)($_POST['class_id'] ?? 0);

    $subject_id =
        (int)($_POST['subject_id'] ?? 0);

    $chapter_id =
        !empty($_POST['chapter_id'])
        ?
        (int)$_POST['chapter_id']
        :
        NULL;

    $test_name =
        trim($_POST['test_name']);

    $short_description =
        trim($_POST['short_description']);

    $instructions =
        trim($_POST['instructions']);

    $test_type =
        trim($_POST['test_type']);

    $total_questions =
        (int)$_POST['total_questions'];

    $total_marks =
        (int)$_POST['total_marks'];

    $passing_marks =
        (int)$_POST['passing_marks'];

    $duration_minutes =
        (int)$_POST['duration_minutes'];

    $is_premium =
        (int)$_POST['access_type'];

    $status =
        trim($_POST['status']);

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (
        empty($class_id)
        ||
        empty($subject_id)
        ||
        empty($test_name)
    ) {
        $error_message =
            "Please fill all required fields.";
    } else {
        $sql = "
        INSERT INTO tests
        (
            class_id,
            subject_id,
            chapter_id,
            test_name,
            short_description,
            instructions,
            test_type,
            total_questions,
            total_marks,
            passing_marks,
            duration_minutes,
            status,
            is_premium
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )
        ";

        $stmt =
            mysqli_prepare(
                $conn,
                $sql
            );

        mysqli_stmt_bind_param(
            $stmt,
            "iiissssiiiisi",
            $class_id,
            $subject_id,
            $chapter_id,
            $test_name,
            $short_description,
            $instructions,
            $test_type,
            $total_questions,
            $total_marks,
            $passing_marks,
            $duration_minutes,
            $status,
            $is_premium
        );

        if (
            mysqli_stmt_execute(
                $stmt
            )
        ) {
            $success_message =
                "Test added successfully.";

            $_POST = [];
        } else {
            $error_message =
                "Unable to add test.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        Add Test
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

        .form-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .required {
            color: red;
        }
    </style>

</head>

<body>

    <?php include '../static/admin_sidebar.php'; ?>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between">

            <h4 class="mb-0">
                Add New Test
            </h4>

            <div>
                Welcome Admin
            </div>

        </div>

        <div class="container-fluid p-4">

            <div class="row justify-content-center">

                <div class="col-lg-12">

                    <div class="card form-card">

                        <div class="card-header bg-white">

                            <div class="d-flex justify-content-between">

                                <h5 class="mb-0">
                                    Test Information
                                </h5>

                                <a
                                    href="list.php"
                                    class="btn btn-secondary btn-sm">

                                    <i class="bi bi-arrow-left"></i>

                                    Back

                                </a>

                            </div>

                        </div>

                        <div class="card-body">

                            <?php if (!empty($success_message)) { ?>

                                <div class="alert alert-success">

                                    <i class="bi bi-check-circle-fill"></i>

                                    <?php echo $success_message; ?>

                                </div>

                            <?php } ?>

                            <?php if (!empty($error_message)) { ?>

                                <div class="alert alert-danger">

                                    <i class="bi bi-exclamation-triangle-fill"></i>

                                    <?php echo $error_message; ?>

                                </div>

                            <?php } ?>

                            <form method="POST">

                                <div class="row">

                                    <!-- Class -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">

                                            Class

                                            <span class="required">*</span>

                                        </label>

                                        <select
                                            name="class_id"
                                            id="classSelect"
                                            class="form-select"
                                            required>

                                            <option value="">
                                                Select Class
                                            </option>

                                            <?php

                                            $sql = "
                                        SELECT
                                            id,
                                            class_name
                                        FROM classes
                                        ORDER BY class_name
                                        ";

                                            $result =
                                                mysqli_query(
                                                    $conn,
                                                    $sql
                                                );

                                            while (
                                                $row =
                                                mysqli_fetch_assoc(
                                                    $result
                                                )
                                            ) {
                                            ?>

                                                <option
                                                    value="<?php echo $row['id']; ?>">

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $row['class_name']
                                                    );
                                                    ?>

                                                </option>

                                            <?php
                                            }
                                            ?>

                                        </select>

                                    </div>

                                    <!-- Subject -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">

                                            Subject

                                            <span class="required">*</span>

                                        </label>

                                        <select
                                            name="subject_id"
                                            id="subjectSelect"
                                            class="form-select"
                                            disabled
                                            required>

                                            <option value="">
                                                Select Subject
                                            </option>

                                        </select>

                                    </div>

                                    <!-- Chapter -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">

                                            Chapter

                                        </label>

                                        <select
                                            name="chapter_id"
                                            id="chapterSelect"
                                            class="form-select"
                                            disabled>

                                            <option value="">
                                                Select Chapter
                                            </option>

                                        </select>

                                    </div>

                                </div>

                                <!-- Test Name -->

                                <div class="mb-3">

                                    <label class="form-label">

                                        Test Name

                                        <span class="required">*</span>

                                    </label>

                                    <input
                                        type="text"
                                        name="test_name"
                                        class="form-control"
                                        value="<?php echo $_POST['test_name'] ?? ''; ?>"
                                        placeholder="Enter Test Name"
                                        required>

                                </div>

                                <!-- Short Description -->

                                <div class="mb-3">

                                    <label class="form-label">

                                        Short Description

                                    </label>

                                    <textarea
                                        name="short_description"
                                        rows="3"
                                        class="form-control"
                                        placeholder="Enter Short Description"><?php echo $_POST['short_description'] ?? ''; ?></textarea>

                                </div>

                                <!-- Instructions -->

                                <div class="mb-3">

                                    <label class="form-label">

                                        Instructions

                                    </label>

                                    <textarea
                                        name="instructions"
                                        rows="4"
                                        class="form-control"
                                        placeholder="Enter Instructions"><?php echo $_POST['instructions'] ?? ''; ?></textarea>

                                </div>

                                <div class="row">

                                    <!-- Test Type -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">

                                            Test Type

                                        </label>

                                        <select
                                            name="test_type"
                                            class="form-select">

                                            <option value="Practice">
                                                Practice
                                            </option>

                                            <option value="Mock Test">
                                                Mock Test
                                            </option>

                                            <option value="Unit Test">
                                                Unit Test
                                            </option>

                                            <option value="Chapter Test">
                                                Chapter Test
                                            </option>

                                            <option value="Final Test">
                                                Final Test
                                            </option>

                                        </select>

                                    </div>

                                    <!-- Total Questions -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">

                                            Total Questions

                                        </label>

                                        <input
                                            type="number"
                                            min="1"
                                            name="total_questions"
                                            class="form-control"
                                            value="<?php echo $_POST['total_questions'] ?? '20'; ?>"
                                            required>

                                    </div>

                                    <!-- Total Marks -->

                                    <div class="col-md-4 mb-3">

                                        <label class="form-label">

                                            Total Marks

                                        </label>

                                        <input
                                            type="number"
                                            min="1"
                                            name="total_marks"
                                            class="form-control"
                                            value="<?php echo $_POST['total_marks'] ?? '20'; ?>"
                                            required>

                                    </div>

                                </div>

                                <div class="row">

                                    <!-- Passing Marks -->

                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">

                                            Passing Marks

                                        </label>

                                        <input
                                            type="number"
                                            min="0"
                                            name="passing_marks"
                                            class="form-control"
                                            value="<?php echo $_POST['passing_marks'] ?? '7'; ?>"
                                            required>

                                    </div>

                                    <!-- Duration -->

                                    <div class="col-md-6 mb-3">

                                        <label class="form-label">

                                            Duration (Minutes)

                                        </label>

                                        <input
                                            type="number"
                                            min="1"
                                            name="duration_minutes"
                                            class="form-control"
                                            value="<?php echo $_POST['duration_minutes'] ?? '30'; ?>"
                                            required>

                                    </div>

                                </div>

                                <div class="row">

                                <!-- Access Type -->
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">
                                            Access Type
                                        </label>
                                        <select
                                            name="access_type"
                                            class="form-select">
                                            <option
                                                value=0
                                                selected>
                                                Free
                                            </option>

                                            <option value=1>
                                                Premium
                                            </option>
                                        </select>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label">
                                            Status
                                        </label>
                                        <select
                                            name="status"
                                            class="form-select">
                                            <option
                                                value="Inactive"
                                                selected>
                                                Inactive
                                            </option>
                                            <option value="Active">
                                                Active
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Buttons -->

                                <div class="d-flex gap-2">

                                    <button
                                        type="submit"
                                        class="btn btn-primary">

                                        <i class="bi bi-plus-circle"></i>

                                        Add Test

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

    <script>
        const classSelect =
            document.getElementById(
                "classSelect"
            );

        const subjectSelect =
            document.getElementById(
                "subjectSelect"
            );

        const chapterSelect =
            document.getElementById(
                "chapterSelect"
            );

        /*
        |--------------------------------------------------------------------------
        | Load Subjects
        |--------------------------------------------------------------------------
        */

        classSelect.addEventListener(
            "change",
            async function() {
                let classId = this.value;
                try {
                    const response =
                        await fetch(
                            '../ajax/get-subjects.php?class_id=' +
                            classId
                        );

                    const text =
                        await response.text();

                    subjectSelect.disabled = false;

                    subjectSelect.innerHTML = text;
                } catch (error) {
                    console.error(error);
                }
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Load Chapters
        |--------------------------------------------------------------------------
        */

        subjectSelect.addEventListener(
            "change",
            async function() {
                let subjectId =
                    this.value;

                chapterSelect.innerHTML =
                    '<option value="">Select Chapter</option>';

                if (subjectId === "") {
                    chapterSelect.disabled =
                        true;

                    return;
                }

                const response =
                    await fetch(
                        '../ajax/get-chapters.php?subject_id=' +
                        subjectId
                    );

                const chapters =
                    await response.text();

                chapterSelect.disabled = false;
                chapterSelect.innerHTML = chapters;
            }
        );
    </script>

</body>

</html>