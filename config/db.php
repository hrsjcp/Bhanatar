<?php

require_once __DIR__ . '/constants.php';

mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect(
    DB_HOST,
    DB_USERNAME,
    DB_PASSWORD,
    DB_NAME,
    DB_PORT
);

if (!$conn) {

    include __DIR__ . "/../common_files/database-error.php";
    exit;
}
?>