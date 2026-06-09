<?php
// db_connect.php

$host     = "localhost";
$username = "root";
$password = "";
$database = "car_showroom";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
