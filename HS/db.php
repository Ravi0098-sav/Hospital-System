<?php
$host = "localhost";     // your server (e.g., localhost)
$user = "root";          // DB username
$pass = "";              // DB password (default empty for XAMPP)
$db   = "hospital_system"; // database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

