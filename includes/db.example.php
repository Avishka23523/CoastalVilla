
<?php

$host = "127.0.0.1";
$username = "root";
$password = "YOUR_DATABASE_PASSWORD";
$database = "coastal_villa_db";
$port = 3306;

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    die("Database Connection Failed");
}

$conn->set_charset("utf8mb4");

?>
