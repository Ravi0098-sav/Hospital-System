<?php
include "../db.php";

$username = "admin";  // change if needed
$password = "admin123"; // change if needed

$hashed_pass = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_pass);

if ($stmt->execute()) {
    echo "✅ Admin created successfully!<br>";
    echo "Username: $username <br>";
    echo "Password: $password";
} else {
    echo "❌ Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
