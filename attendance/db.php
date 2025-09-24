<?php
$host = "localhost";
$user = "root";        // default XAMPP user
$pass = "";            // default XAMPP password is empty
$db   = "attendance_system";  // make sure this DB exists

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
