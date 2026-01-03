<?php
// Include DB connection
include "../db.php";

// === Enter the admin's email/username you want to update ===
$email = "admin@example.com";   // existing admin email
$newPassword = "NewAdmin@123";  // new password you want

// Hash the new password
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

// Update query
$sql = "UPDATE admins SET password = ? WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashedPassword, $email);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "✅ Password updated successfully for: $email <br>";
        echo "👉 New Password: $newPassword (use this for login)";
    } else {
        echo "⚠️ No admin found with email: $email";
    }
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
