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
ORDER BY class_name ASC
";

$classes_result = mysqli_query(
    $conn,
    $class_sql
);

/*
|--------------------------------------------------------------------------
| Save Lesson
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $chapter_id =
        (int)$_POST['chapter_id'];

    $lesson_no =
        (int)$_POST['lesson_no'];

    $lesson_title =
        trim($_POST['lesson_title']);

    $short_description =
        trim($_POST['short_description']);

    $quick_notes =
        trim($_POST['quick_notes']);

    $lesson_content =
        $_POST['lesson_content'];

    $video_url =
        trim($_POST['video_url']);

    $status =
        trim($_POST['status']);

    $notes_file = '';
    $pdf_file = '';

    /*
    |--------------------------------------------------------------------------
    | Notes Upload
    |--------------------------------------------------------------------------
    */

    if (
        isset($_FILES['notes_file']) &&
        $_FILES['notes_file']['error'] == 0
    ) {
        $notes_file =
            time() .
            '_notes_' .
            basename(
                $_FILES['notes_file']['name']
            );

        move_uploaded_file(
            $_FILES['notes_file']['tmp_name'],
            '../../uploads/notes/' .
                $notes_file
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PDF Upload
    |--------------------------------------------------------------------------
    */

    if (
        isset($_FILES['pdf_file']) &&
        $_FILES['pdf_file']['error'] == 0
    ) {
        $pdf_file =
            time() .
            '_pdf_' .
            basename(
                $_FILES['pdf_file']['name']
            );

        move_uploaded_file(
            $_FILES['pdf_file']['tmp_name'],
            '../../uploads/pdfs/' .
                $pdf_file
        );
    }

    $sql = "
    INSERT INTO lessons
    (
        chapter_id,
        lesson_no,
        lesson_title,
        short_description,
        quick_notes,
        lesson_content,
        video_url,
        notes_file,
        pdf_file,
        status
    )
    VALUES
    (
        ?,?,?,?,?,?,?,?,?,?
    )
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "iissssssss",
        $chapter_id,
        $lesson_no,
        $lesson_title,
        $short_description,
        $quick_notes,
        $lesson_content,
        $video_url,
        $notes_file,
        $pdf_file,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] =
            "Lesson added successfully.";

        header("Location:list.php");
        exit;
    } else {
        $error_message =
            "Unable to add lesson.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Lesson</title>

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
            $pageTitle = "Add Lesson";
            include '../static/topbar.php';
        ?>

        <div class="container-fluid p-4">

            <div class="card form-card">

                <div class="card-body">

                    <form
                        method="POST"
                        enctype="multipart/form-data">

                        <div class="row">
                            <!-- Class -->

                            <div class="col-md-4 mb-3">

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

                                    <?php } ?>

                                </select>

                            </div>

                            <!-- Subject -->

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Subject
                                </label>

                                <select
                                    id="subject_id"
                                    class="form-select"
                                    disabled>

                                    <option>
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
                                    id="chapter_id"
                                    class="form-select"
                                    required
                                    disabled>

                                    <option>
                                        Select Chapter
                                    </option>

                                </select>

                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label>
                                    Lesson No
                                </label>

                                <input
                                    type="number"
                                    name="lesson_no"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>
                                    Lesson Title
                                </label>

                                <input
                                    type="text"
                                    name="lesson_title"
                                    class="form-control"
                                    required>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label>
                                Short Description
                            </label>

                            <textarea
                                name="short_description"
                                class="form-control"
                                rows="3"></textarea>

                        </div>

                        <div class="mb-3">

                            <label>
                                Quick Notes
                            </label>

                            <textarea
                                name="quick_notes"
                                class="form-control"
                                rows="4"></textarea>

                        </div>

                        <div class="mb-3">

                            <label>
                                Lesson Content
                            </label>

                            <textarea
                                name="lesson_content"
                                class="form-control"
                                rows="10"></textarea>

                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">

                                <label>
                                    Notes File
                                </label>

                                <input
                                    type="file"
                                    name="notes_file"
                                    class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label>
                                    PDF File
                                </label>

                                <input
                                    type="file"
                                    name="pdf_file"
                                    class="form-control">

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">

                                <label>
                                    Video URL
                                </label>

                                <input
                                    type="text"
                                    name="video_url"
                                    class="form-control">

                            </div>



                            <div class="col-md-6 mb-4">

                                <label>
                                    Status
                                </label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option value="Inactive" selected>
                                        Inactive
                                    </option>

                                    <option value="Active">
                                        Active
                                    </option>

                                </select>

                            </div>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary">

                            Save Lesson

                        </button>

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

                fetch(
                        '../ajax/get-subjects.php?class_id=' +
                        classId
                    )
                    .then(r => r.text())
                    .then(data => {

                        document.getElementById(
                            'subject_id'
                        ).innerHTML = data;

                        document.getElementById(
                            'subject_id'
                        ).disabled = false;

                    });

            });

        document
            .getElementById('subject_id')
            .addEventListener('change', function() {

                let subjectId = this.value;

                fetch(
                        '../ajax/get-chapters.php?subject_id=' +
                        subjectId
                    )
                    .then(r => r.text())
                    .then(data => {

                        document.getElementById(
                            'chapter_id'
                        ).innerHTML = data;

                        document.getElementById(
                            'chapter_id'
                        ).disabled = false;

                    });

            });
    </script>

</body>

</html>