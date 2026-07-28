<?php
require_once '../config/constants.php';
require_once '../config/db.php';
require_once '../common_files/auth_admin.php';
requireAdmin();

/*
|--------------------------------------------------------------------------
| Configuration
|--------------------------------------------------------------------------
*/

$allowedTables = [

    "subjects" => [
        "label" => "Subjects",
        "columns" => [
            "class_id",
            "subject_name",
            "description",
            "icon",
            "color"
        ],
        "required" => [
            "class_id",
            "subject_name"
        ]
    ],

    "chapters" => [
        "label" => "Chapters",
        "columns" => [
            "subject_id",
            "chapter_name",
            "description"
        ],
        "required" => [
            "subject_id",
            "chapter_name"
        ]
    ],

    "tests" => [
        "label" => "Tests",
        "columns" => [
            "class_id",
            "subject_id",
            "chapter_id",
            "test_name",
            "short_description",
            "instructions",
            "test_type",
            "total_questions",
            "total_marks",
            "passing_marks",
            "duration_minutes"
        ],
        "required" => [
            "class_id",
            "subject_id",
            "test_name"
        ]
    ],

    "questions" => [
        "label" => "Questions",
        "columns" => [
            "test_id",
            "class_id",
            "subject_id",
            "chapter_id",
            "question",
            "option1",
            "option2",
            "option3",
            "option4",
            "answer"
        ],
        "required" => [
            "class_id",
            "subject_id",
            "chapter_id",
            "question",
            "option1",
            "option2",
            "answer"
        ]
    ]

];

$message = "";
$messageType = "success";

$totalRows = 0;
$insertedRows = 0;
$failedRows = 0;
$errors = [];


/*
|--------------------------------------------------------------------------
| Download Sample CSV
|--------------------------------------------------------------------------
*/

if (isset($_GET['download'])) {

    $table = $_GET['download'];

    if (isset($allowedTables[$table])) {

        header("Content-Type:text/csv");
        header("Content-Disposition: attachment; filename=" . $table . "_sample.csv");

        $fp = fopen("php://output", "w");

        fputcsv($fp, $allowedTables[$table]['columns']);

        fclose($fp);

        exit;
    }
}


/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

function csvValue($row, $key)
{
    return isset($row[$key]) ? trim($row[$key]) : "";
}


function recordExists($conn, $table, $id)
{

    if ($id == "" || $id === null) {
        return true;
    }

    $stmt = $conn->prepare("SELECT id FROM $table WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->num_rows > 0;
}


/*
|--------------------------------------------------------------------------
| Bulk Upload
|--------------------------------------------------------------------------
*/

if (isset($_POST['bulk_upload'])) {

    $table = $_POST['table'];

    if (!isset($allowedTables[$table])) {

        $message = "Invalid table selected.";
        $messageType = "danger";
    } elseif (empty($_FILES['csv_file']['name'])) {

        $message = "Please choose a CSV file.";
        $messageType = "danger";
    } else {

        $file = $_FILES['csv_file']['tmp_name'];

        if (($handle = fopen($file, "r")) !== FALSE) {

            $headers = fgetcsv($handle);

            if (!$headers) {
                $message = "CSV file is empty.";
                $messageType = "danger";
            } else {

                $headers = array_map("trim", $headers);

                foreach ($allowedTables[$table]['required'] as $requiredColumn) {

                    if (!in_array($requiredColumn, $headers)) {

                        $message = "Required column missing : " . $requiredColumn;
                        $messageType = "danger";

                        fclose($handle);
                    }
                }

                mysqli_begin_transaction($conn);

                try {

                    while (($data = fgetcsv($handle)) !== FALSE) {

                        $totalRows++;

                        $row = array_combine($headers, $data);

                        /*
                        ---------------------------------------
                        Foreign Key Validation
                        ---------------------------------------
                        */

                        if ($table == "subjects") {

                            if (!recordExists($conn, "classes", csvValue($row, "class_id"))) {
                                throw new Exception("Row " . $totalRows . " : Class ID not found.");
                            }
                        }

                        if ($table == "chapters") {

                            if (!recordExists($conn, "subjects", csvValue($row, "subject_id"))) {
                                throw new Exception("Row " . $totalRows . " : Subject ID not found.");
                            }
                        }

                        if ($table == "tests") {

                            if (!recordExists($conn, "classes", csvValue($row, "class_id"))) {
                                throw new Exception("Row " . $totalRows . " : Class ID not found.");
                            }

                            if (!recordExists($conn, "subjects", csvValue($row, "subject_id"))) {
                                throw new Exception("Row " . $totalRows . " : Subject ID not found.");
                            }

                            if (csvValue($row, "chapter_id") != "") {

                                if (!recordExists($conn, "chapters", csvValue($row, "chapter_id"))) {
                                    throw new Exception("Row " . $totalRows . " : Chapter ID not found.");
                                }
                            }
                        }

                        if ($table == "questions") {

                            if (csvValue($row, "test_id") != "") {

                                if (!recordExists($conn, "tests", csvValue($row, "test_id"))) {
                                    throw new Exception("Row " . $totalRows . " : Test ID not found.");
                                }
                            }

                            if (!recordExists($conn, "classes", csvValue($row, "class_id"))) {
                                throw new Exception("Row " . $totalRows . " : Class ID not found.");
                            }

                            if (!recordExists($conn, "subjects", csvValue($row, "subject_id"))) {
                                throw new Exception("Row " . $totalRows . " : Subject ID not found.");
                            }

                            if (!recordExists($conn, "chapters", csvValue($row, "chapter_id"))) {
                                throw new Exception("Row " . $totalRows . " : Chapter ID not found.");
                            }
                        }

                        /*
                        ---------------------------------------
                        Build Query
                        ---------------------------------------
                        */

                        $insertColumns = [];
                        $placeholders = [];
                        $values = [];
                        $types = "";

                        foreach ($allowedTables[$table]['columns'] as $column) {

                            if (in_array($column, $headers)) {

                                $insertColumns[] = $column;
                                $placeholders[] = "?";

                                $value = csvValue($row, $column);

                                /*
|--------------------------------------------------------------------------
| Nullable Columns
|--------------------------------------------------------------------------
*/

                                if (
                                    ($table == "tests" && $column == "chapter_id" && $value === "") ||
                                    ($table == "questions" && $column == "test_id" && $value === "")
                                ) {

                                    $value = null;
                                }

                                $values[] = $value;

                                /*
|--------------------------------------------------------------------------
| Bind Type
|--------------------------------------------------------------------------
*/

                                if ($value === null) {

                                    // NULL is bound as string; MySQL stores it as NULL
                                    $types .= "s";
                                } elseif (is_numeric($value)) {

                                    $types .= "i";
                                } else {

                                    $types .= "s";
                                }
                            }
                        }

                        $sql = "INSERT INTO " . $table . "
                        (" . implode(",", $insertColumns) . ")
                        VALUES
                        (" . implode(",", $placeholders) . ")";

                        $stmt = $conn->prepare($sql);

                        $stmt->bind_param($types, ...$values);

                        if (!$stmt->execute()) {
                            throw new Exception(
                                "Row " . $totalRows .
                                    " : " .
                                    $stmt->error
                            );
                        }

                        $insertedRows++;
                    }

                    mysqli_commit($conn);

                    $message = "Bulk import completed successfully.";
                    $messageType = "success";
                } catch (Exception $e) {

                    mysqli_rollback($conn);

                    $failedRows = $totalRows - $insertedRows;

                    $errors[] = $e->getMessage();

                    $message = "Import failed. Transaction rolled back.";
                    $messageType = "danger";
                }

                fclose($handle);
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Bulk Insert</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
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

        .card-box {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .summary-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .summary-card:hover {
            transform: translateY(-5px);
        }

        .download-btn {
            text-decoration: none;
        }

        .table td {
            vertical-align: middle;
        }
    </style>

</head>

<body>

    <?php include "static/admin_sidebar.php"; ?>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between">

            <h4 class="mb-0">
                Bulk CSV Import
            </h4>

            <div>
                Welcome Admin
            </div>

        </div>

        <div class="container-fluid p-4">

            <?php if ($message != "") { ?>

                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>

            <?php } ?>

            <div class="card card-box mb-4">

                <div class="card-header bg-white">

                    <h5 class="mb-0">
                        Upload CSV File
                    </h5>

                </div>

                <div class="card-body">

                    <form
                        method="post"
                        enctype="multipart/form-data">

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Select Table
                                </label>

                                <select
                                    name="table"
                                    id="table"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Select Table
                                    </option>

                                    <?php
                                    foreach ($allowedTables as $key => $value) {
                                    ?>

                                        <option
                                            value="<?php echo $key; ?>"

                                            <?php
                                            if (isset($_POST['table']) && $_POST['table'] == $key)
                                                echo "selected";
                                            ?>>

                                            <?php echo $value['label']; ?>

                                        </option>

                                    <?php
                                    }
                                    ?>

                                </select>

                            </div>

                            <div class="col-md-5 mb-3">

                                <label class="form-label">
                                    CSV File
                                </label>

                                <input
                                    type="file"
                                    name="csv_file"
                                    class="form-control"
                                    accept=".csv"
                                    required>

                            </div>

                            <div class="col-md-3 mb-3 d-grid">

                                <label class="form-label">&nbsp;</label>

                                <button
                                    class="btn btn-primary"
                                    name="bulk_upload">

                                    <i class="bi bi-upload"></i>

                                    Bulk Insert

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>



            <div class="card card-box mb-4">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        Sample CSV Files

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row g-3">

                        <?php
                        foreach ($allowedTables as $key => $table) {
                        ?>

                            <div class="col-md-3">

                                <div class="border rounded p-3 text-center">

                                    <h6>
                                        <?php echo $table['label']; ?>
                                    </h6>

                                    <a
                                        class="btn btn-outline-success btn-sm download-btn"
                                        href="?download=<?php echo $key; ?>">

                                        <i class="bi bi-download"></i>

                                        Download Sample

                                    </a>

                                </div>

                            </div>

                        <?php
                        }
                        ?>

                    </div>

                </div>

            </div>



            <?php
            if ($totalRows > 0) {
            ?>

                <div class="row g-4 mb-4">

                    <div class="col-md-4">

                        <div class="card summary-card">

                            <div class="card-body">

                                <h6>Total Rows</h6>

                                <h2 class="text-primary">

                                    <?php echo $totalRows; ?>

                                </h2>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card summary-card">

                            <div class="card-body">

                                <h6>Inserted</h6>

                                <h2 class="text-success">

                                    <?php echo $insertedRows; ?>

                                </h2>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card summary-card">

                            <div class="card-body">

                                <h6>Failed</h6>

                                <h2 class="text-danger">

                                    <?php echo $failedRows; ?>

                                </h2>

                            </div>

                        </div>

                    </div>

                </div>

            <?php
            }
            ?>



            <?php
            if (count($errors) > 0) {
            ?>

                <div class="card card-box">

                    <div class="card-header bg-white">

                        <h5 class="mb-0">

                            Import Errors

                        </h5>

                    </div>

                    <div class="card-body">

                        <table class="table table-bordered">

                            <thead>

                                <tr>

                                    <th width="80">
                                        #
                                    </th>

                                    <th>
                                        Error
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php

                                foreach ($errors as $i => $err) {

                                ?>

                                    <tr>

                                        <td>

                                            <?php echo $i + 1; ?>

                                        </td>

                                        <td class="text-danger">

                                            <?php echo htmlspecialchars($err); ?>

                                        </td>

                                    </tr>

                                <?php

                                }

                                ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            <?php
            }
            ?>



            <div class="card card-box mt-4">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        CSV Instructions

                    </h5>

                </div>

                <div class="card-body">

                    <ul class="mb-0">

                        <li>
                            First row must contain column names.
                        </li>

                        <li>
                            Column names are case-sensitive.
                        </li>

                        <li>
                            Do not include
                            <strong>
                                id
                            </strong>
                            column.
                        </li>

                        <li>
                            Do not include
                            <strong>
                                status,
                                added_at,
                                added_date,
                                updated_at,
                                created_at,
                                is_premium
                            </strong>
                            columns.
                        </li>

                        <li>
                            Foreign IDs must already exist in the database.
                        </li>

                        <li>
                            If any row fails, the complete import is rolled back.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

    <script>
        document.getElementById("table").addEventListener("change", function() {

            let table = this.value;

            let links = document.querySelectorAll(".download-btn");

            links.forEach(function(link) {

                if (link.href.indexOf("download=" + table) !== -1) {
                    link.classList.remove("btn-outline-success");
                    link.classList.add("btn-success");
                } else {
                    link.classList.remove("btn-success");
                    link.classList.add("btn-outline-success");
                }

            });

        });
    </script>

</body>

</html>