<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Prepare statement
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $pass);

    if ($stmt->execute()) {
        // Do NOT set session here, just redirect to login
        header("Location: login.php?registered=success");
        exit();
    } else {
        // Handle duplicate email error nicely
        if (strpos($stmt->error, 'Duplicate') !== false) {
            echo "This email is already registered. Please login or use another email.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
}
?>
