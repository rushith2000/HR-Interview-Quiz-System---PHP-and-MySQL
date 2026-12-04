<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset (important for security & text handling)
$conn->set_charset("utf8mb4");
?>
