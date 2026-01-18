<?php
// db.php – Database Connection File

$host = "localhost";
$username = "root";
$password = "";
$database = "student_result";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character set to UTF-8
$conn->set_charset("utf8");
?>
