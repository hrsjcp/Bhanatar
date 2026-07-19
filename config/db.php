<?php

require_once __DIR__ . '/constants.php';

$host = DB_HOST;
$username = DB_USERNAME;
$password = DB_PASSWORD;
$database = DB_NAME;
$port = DB_PORT;

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database,
    $port
);

if(!$conn){
    die("Database Connection Failed : " . mysqli_connect_error());
}
?>