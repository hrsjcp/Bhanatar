<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Tests | <?php echo SITE_NAME; ?>
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/footer.css">

    <style>
        body {
            background: #f8f9fa;
        }

        .page-header {
            background: linear-gradient(135deg, #1e2023, #0a58ca);
            color: #fff;
            padding: 60px 0;
        }

        .filter-card,
        .test-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .test-card {
            transition: .3s;
        }

        .test-card:hover {
            transform: translateY(-5px);
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>

    <?php include 'common_files/navbar.php'; ?>

    <!-- Header -->

    <section class="page-header mt-5">

        <div class="container text-center">

            <h1 class="fw-bold">
                Practice Tests
            </h1>

            <p class="lead mb-0">
                Select Class, Subject and Chapter
            </p>

        </div>

    </section>

    <div class="container py-5">

        <!-- <div class="text-center mb-5">
            <h2 class="section-title">
                Select values 
            </h2>

            <p class="text-muted">
                Select a class, subject to view available tests.
            </p>
        </div> -->

        <div class="card filter-card mb-5">

            <div class="card-body">

                <div class="row g-3">

                    <!-- Class -->

                    <div class="col-md-3">

                        <label class="form-label">
                            Select Class
                        </label>

                        <select
                            id="classSelect"
                            class="form-select">

                            <option value="">
                                Select Class
                            </option>

                            <?php

                            $sql = "
                            SELECT
                                id,
                                class_name
                            FROM classes
                            WHERE status = 'Active'
                            ORDER BY class_name
                            ";

                            $result = mysqli_query(
                                $conn,
                                $sql
                            );

                            while (
                                $row =
                                mysqli_fetch_assoc($result)
                            ) {
                            ?>

                                <option
                                    value="<?php echo $row['id']; ?>">

                                    <?php echo $row['class_name']; ?>

                                </option>

                            <?php
                            }
                            ?>

                        </select>

                    </div>

                    <!-- Subject -->

                    <div class="col-md-3">

                        <label class="form-label">
                            Select Subject
                        </label>

                        <select
                            id="subjectSelect"
                            class="form-select"
                            disabled>

                            <option value="">
                                Select Subject
                            </option>

                        </select>

                    </div>

                    <!-- Chapter -->

                    <div class="col-md-3">

                        <label class="form-label">
                            Select Chapter
                        </label>

                        <select
                            id="chapterSelect"
                            class="form-select"
                            disabled>

                            <option value="">
                                Select Chapter
                            </option>

                        </select>

                    </div>

                    <!-- Search Button -->

                    <div class="col-md-3">

                        <label class="form-label d-block">
                            &nbsp;
                        </label>

                        <button
                            type="button"
                            id="getTestsBtn"
                            class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>

                            Search Tests

                        </button>

                    </div>

                </div>

            </div>

        </div>

        <!-- Results -->

        <div
            id="testsContainer"
            class="row g-4">

        </div>

    </div>

    <?php include 'common_files/footer.php'; ?>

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
        | Class Change
        |--------------------------------------------------------------------------
        */

        classSelect.addEventListener(
            "change",
            async function() {
                let classId =
                    this.value;

                subjectSelect.innerHTML =
                    '<option value="">Select Subject</option>';

                chapterSelect.innerHTML =
                    '<option value="">Select Chapter</option>';

                chapterSelect.disabled =
                    true;

                if (classId === "") {
                    subjectSelect.disabled =
                        true;

                    return;
                }

                try {
                    const response =
                        await fetch(
                            'ajax/get-subjects.php?class_id=' +
                            classId
                        );

                    const subjects =
                        await response.json();

                    subjectSelect.disabled =
                        false;

                    subjects.forEach(
                        subject => {
                            subjectSelect.innerHTML +=
                                `
                            <option value="${subject.id}">
                                ${subject.subject_name}
                            </option>
                            `;
                        }
                    );
                } catch (error) {
                    console.log(error);
                }
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Subject Change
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

                try {
                    const response =
                        await fetch(
                            'ajax/get-chapters.php?subject_id=' +
                            subjectId
                        );

                    const chapters =
                        await response.json();

                    chapterSelect.disabled =
                        false;

                    chapters.forEach(
                        chapter => {
                            chapterSelect.innerHTML +=
                                `
                            <option value="${chapter.id}">
                                ${chapter.chapter_name}
                            </option>
                            `;
                        }
                    );
                } catch (error) {
                    console.log(error);
                }
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Search Tests
        |--------------------------------------------------------------------------
        */

        document
            .getElementById(
                "getTestsBtn"
            )
            .addEventListener(
                "click",
                async function() {
                    let classId =
                        classSelect.value;

                    let subjectId =
                        subjectSelect.value;

                    let chapterId =
                        chapterSelect.value;

                    if (classId === "") {
                        alert(
                            "Please select class."
                        );

                        return;
                    }

                    if (subjectId === "") {
                        alert(
                            "Please select subject."
                        );

                        return;
                    }

                    try {
                        loadTests(
                            1,
                            classId,
                            subjectId,
                            chapterId
                        );

                        const html =
                            await response.text();

                        document
                            .getElementById(
                                "testsContainer"
                            )
                            .innerHTML =
                            html;
                    } catch (error) {
                        console.log(error);
                    }
                }
            );

        async function loadTests(
            page,
            classId,
            subjectId,
            chapterId
        ) {
            const response =
                await fetch(
                    'ajax/search-tests.php' +
                    '?page=' +
                    page +
                    '&class_id=' +
                    classId +
                    '&subject_id=' +
                    subjectId +
                    '&chapter_id=' +
                    chapterId
                );

            const html =
                await response.text();

            document
                .getElementById(
                    "testsContainer"
                )
                .innerHTML =
                html;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>