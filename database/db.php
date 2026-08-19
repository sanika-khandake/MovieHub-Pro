<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "moviehub";
$port = 3307;

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


date_default_timezone_set("Asia/Kolkata");
?>