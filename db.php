<?php
$host = "localhost";
$user = "root";      // change if your MySQL user is different
$pass = "";          // change if your MySQL user has a password
$dbname = "school_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set (optional but good practice)
$conn->set_charset("utf8mb4");
