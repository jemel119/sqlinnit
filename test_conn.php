<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "jhenryatohengbe1";
$pass = "YOUR_MYSQL_PASSWORD";
$db = "jhenryatohengbe1";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    http_response_code(500);
    exit("Database connection failed. Check your connection settings.");
}

echo "Connection successful";

$conn->close();