<?php
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../common_files/auth_admin.php';
requireAdmin();

$selected_class = "";
$selected_subject = "";
$selected_chapter = "";
$selected_test = "";

$question = $option1 = $option2 = $option3 = $option4 = "";
$answer = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $selected_class = (int)$_POST['class_id'];
    $selected_subject = (int)$_POST['subject_id'];
    $selected_chapter = (int)$_POST['chapter_id'];
    $selected_test = $_POST['test_id'] == "" ? NULL : (int)$_POST['test_id'];

    $question = trim($_POST['question']);
    $option1 = trim($_POST['option1']);
    $option2 = trim($_POST['option2']);
    $option3 = trim($_POST['option3']);
    $option4 = trim($_POST['option4']);
    $answer = (int)$_POST['answer'];

    if (
        $selected_class && $selected_subject && $selected_chapter &&
        $question != "" && $option1 != "" && $option2 != "" && $answer >= 1 && $answer <= 4
    ) {
        $stmt = mysqli_prepare($conn, "INSERT INTO questions(test_id,class_id,subject_id,chapter_id,question,option1,option2,option3,option4,answer,status)
        VALUES(?,?,?,?,?,?,?,?,?,?,'Active')");

        mysqli_stmt_bind_param(
            $stmt,
            "iiiisssssi",
            $selected_test,
            $selected_class,
            $selected_subject,
            $selected_chapter,
            $question,
            $option1,
            $option2,
            $option3,
            $option4,
            $answer
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Question added successfully.";

            // clear only question fields
            $question = $option1 = $option2 = $option3 = $option4 = "";
            $answer = "";
        } else {
            $_SESSION['error'] = "Unable to add question.";
        }
    } else {
        $_SESSION['error'] = "Please fill all required fields.";
    }
}

$classes = mysqli_query($conn, "SELECT id,class_name FROM classes WHERE status='Active' ORDER BY class_name");
$tests = mysqli_query($conn, "SELECT id,test_name FROM tests WHERE status='Active' ORDER BY test_name");
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Add Question</title>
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

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08)
        }
    </style>
</head>

<body>
    <?php include '../static/admin_sidebar.php'; ?>
    <div class="main-content">
        <div class="topbar d-flex justify-content-between">
            <h4>Add Question</h4>
            <div>Welcome Admin</div>
        </div>

        <div class="container-fluid p-4">
            <?php if (isset($_SESSION['success'])) { ?><div class="alert alert-success"><?= $_SESSION['success'];
                                                                                        unset($_SESSION['success']); ?></div><?php } ?>
            <?php if (isset($_SESSION['error'])) { ?><div class="alert alert-danger"><?= $_SESSION['error'];
                                                                                    unset($_SESSION['error']); ?></div><?php } ?>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Question Details</h5>
                </div>
                <div class="card-body">
                    <form method="post">

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label">Class *</label>
                                <select name="class_id" id="class_id" class="form-select" required>
                                    <option value="">Select Class</option>
                                    <?php while ($r = mysqli_fetch_assoc($classes)) { ?>
                                        <option value="<?= $r['id'] ?>" <?= $selected_class == $r['id'] ? 'selected' : '' ?>><?= $r['class_name'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Subject *</label>
                                <select name="subject_id" id="subject_id" class="form-select" required>
                                    <option value="">Select Subject</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Chapter *</label>
                                <select name="chapter_id" id="chapter_id" class="form-select" required>
                                    <option value="">Select Chapter</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Test (Optional)</label>
                                <select name="test_id" class="form-select">
                                    <option value="">Select Test</option>
                                    <?php while ($t = mysqli_fetch_assoc($tests)) { ?>
                                        <option value="<?= $t['id'] ?>" <?= $selected_test == $t['id'] ? 'selected' : '' ?>><?= $t['test_name'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Question *</label>
                            <textarea name="question" class="form-control" rows="4" required><?= htmlspecialchars($question) ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Option 1 *</label><input class="form-control" name="option1" value="<?= htmlspecialchars($option1) ?>" required></div>
                            <div class="col-md-6 mb-3"><label>Option 2 *</label><input class="form-control" name="option2" value="<?= htmlspecialchars($option2) ?>" required></div>
                            <div class="col-md-6 mb-3"><label>Option 3</label><input class="form-control" name="option3" value="<?= htmlspecialchars($option3) ?>"></div>
                            <div class="col-md-6 mb-3"><label>Option 4</label><input class="form-control" name="option4" value="<?= htmlspecialchars($option4) ?>"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correct Answer *</label><br>
                            <?php for ($i = 1; $i <= 4; $i++) { ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="answer" value="<?= $i ?>" <?= $answer == $i ? 'checked' : '' ?> required>
                                    <label class="form-check-label">Option <?= $i ?></label>
                                </div>
                            <?php } ?>
                        </div>

                        <button class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Question</button>
                        <a href="list.php" class="btn btn-secondary">Back</a>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        var selectedSubject = "<?= $selected_subject ?>";
        var selectedChapter = "<?= $selected_chapter ?>";

        function loadSubjects(classId, selected) {
            $("#subject_id").load("../ajax/get-subjects.php?class_id=" + classId + "&selected=" + selected, function() {
                if (selected) {
                    loadChapters($("#subject_id").val(), selectedChapter);
                }
            });
        }

        function loadChapters(subjectId, selected) {
            $("#chapter_id").load("../ajax/get-chapters.php?subject_id=" + subjectId + "&selected=" + selected);
        }
        $("#class_id").change(function() {
            loadSubjects($(this).val(), "");
        });
        $("#subject_id").change(function() {
            loadChapters($(this).val(), "");
        });
        <?php if (!empty("$selected_class")) { ?>
            loadSubjects("<?= $selected_class ?>", selectedSubject);
        <?php } ?>
    </script>
</body>

</html>