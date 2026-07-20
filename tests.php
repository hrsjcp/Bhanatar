<?php
header("Location: index.php");
require_once 'config/constants.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tests | <?php echo SITE_NAME; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/footer.css">

<style>

body{
    background:#f8f9fa;
}

.page-header{
    background:linear-gradient(135deg,#1e2023,#0a58ca);
    color:#fff;
    padding:60px 0;
}

.filter-card,
.test-card{
    border:none;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

.test-card{
    transition:.3s;
}

.test-card:hover{
    transform:translateY(-5px);
}

.test-icon{
    font-size:50px;
    color:#0d6efd;
}

.hidden{
    display:none;
}

</style>
</head>
<body>

<?php include 'common_files/navbar.php'; ?>

<!-- Header -->

<section class="page-header">

    <div class="container text-center">

        <h1 class="fw-bold">
            Practice Tests
        </h1>

        <p class="lead mb-0">
            Select Class & Subject to find available tests
        </p>

    </div>

</section>

<div class="container py-5">

    <!-- Filter Card -->

    <div class="card filter-card mb-5">

        <div class="card-body">

            <div class="row g-3">

                <!-- Class -->

                <div class="col-md-4">

                    <label class="form-label">
                        Select Class
                    </label>

                    <select id="classSelect"
                            class="form-select">

                        <option value="">
                            Select Class
                        </option>

                        <?php for($i=1;$i<=12;$i++) { ?>
                            <option value="<?php echo $i; ?>">
                                Std <?php echo $i; ?>
                            </option>
                        <?php } ?>

                    </select>

                </div>

                <!-- Subject -->

                <div class="col-md-4">

                    <label class="form-label">
                        Select Subject
                    </label>

                    <select id="subjectSelect"
                            class="form-select"
                            disabled>

                        <option value="">
                            Select Subject
                        </option>

                    </select>

                </div>

                <!-- Button -->

                <div class="col-md-4">

                    <label class="form-label d-block">
                        &nbsp;
                    </label>

                    <button id="getTestsBtn"
                            class="btn btn-primary w-100">

                        <i class="bi bi-search"></i>
                        Get Tests

                    </button>

                </div>

            </div>

        </div>

    </div>

    <!-- Tests Section -->

    <div id="testsContainer"
         class="row g-4 hidden">

    </div>

</div>

<?php include 'common_files/footer.php'; ?>

<script>

const subjects = {

    1: ["English","Gujarati","Mathematics"],

    2: ["English","Gujarati","Mathematics"],

    3: ["English","Gujarati","Mathematics"],

    4: ["English","Gujarati","Mathematics","Science"],

    5: ["English","Gujarati","Mathematics","Science"],

    6: ["English","Gujarati","Mathematics","Science","Social Science"],

    7: ["English","Gujarati","Mathematics","Science","Social Science"],

    8: ["English","Gujarati","Mathematics","Science","Social Science"],

    9: ["English","Gujarati","Mathematics","Science","Social Science"],

    10: ["English","Gujarati","Mathematics","Science","Social Science"],

    11: ["Physics","Chemistry","Biology","Mathematics","English"],

    12: ["Physics","Chemistry","Biology","Mathematics","English"]

};

const classSelect = document.getElementById("classSelect");
const subjectSelect = document.getElementById("subjectSelect");

classSelect.addEventListener("change", function(){

    let selectedClass = this.value;

    subjectSelect.innerHTML =
        '<option value="">Select Subject</option>';

    if(selectedClass === "")
    {
        subjectSelect.disabled = true;
        return;
    }

    subjectSelect.disabled = false;

    subjects[selectedClass].forEach(subject => {

        subjectSelect.innerHTML +=
            `<option value="${subject}">
                ${subject}
            </option>`;

    });

});

document.getElementById("getTestsBtn")
.addEventListener("click", function(){

    let selectedClass = classSelect.value;
    let selectedSubject = subjectSelect.value;

    if(selectedClass === "")
    {
        alert("Please select class");
        return;
    }

    if(selectedSubject === "")
    {
        alert("Please select subject");
        return;
    }

    const html = `

    <div class="col-md-4">

        <div class="card test-card h-100">

            <div class="card-body text-center">

                <i class="bi bi-pencil-square test-icon"></i>

                <h5 class="mt-3">
                    Chapter 1 Test
                </h5>

                <p>
                    Class : ${selectedClass}
                    <br>
                    Subject : ${selectedSubject}
                    <br>
                    Chapter : 1
                </p>

                <a href="test.php?class=${selectedClass}&subject=${selectedSubject}&chapter=1"
                   class="btn btn-primary">

                    Start Test

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card test-card h-100">

            <div class="card-body text-center">

                <i class="bi bi-pencil-square test-icon"></i>

                <h5 class="mt-3">
                    Chapter 2 Test
                </h5>

                <p>
                    Class : ${selectedClass}
                    <br>
                    Subject : ${selectedSubject}
                    <br>
                    Chapter : 2
                </p>

                <a href="test.php?class=${selectedClass}&subject=${selectedSubject}&chapter=2"
                   class="btn btn-success">

                    Start Test

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card test-card h-100">

            <div class="card-body text-center">

                <i class="bi bi-award test-icon"></i>

                <h5 class="mt-3">
                    Full Subject Test
                </h5>

                <p>
                    Class : ${selectedClass}
                    <br>
                    Subject : ${selectedSubject}
                    <br>
                    All Chapters
                </p>

                <a href="test.php?class=${selectedClass}&subject=${selectedSubject}&chapter=all"
                   class="btn btn-warning">

                    Start Test

                </a>

            </div>

        </div>

    </div>

    `;

    document.getElementById("testsContainer")
        .innerHTML = html;

    document.getElementById("testsContainer")
        .classList.remove("hidden");

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>