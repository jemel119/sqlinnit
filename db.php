<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "jhenryatohengbe1";
$pass = "YOUR_MYSQL_PASSWORD";
$db = "jhenryatohengbe1";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $exception) {
    http_response_code(500);
    exit("Database connection failed. Please check the connection settings.");
}