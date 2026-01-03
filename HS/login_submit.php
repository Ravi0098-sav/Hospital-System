<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // 1️⃣ First, check admins table
    $stmt = $conn->prepare("SELECT id, username, email, password, 'admin' as role FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['username'];
            $_SESSION['role']    = $row['role'];

            header("Location: admin_dashboard.php"); // admin dashboard
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        // 2️⃣ Check users table if not an admin
        $stmt = $conn->prepare("SELECT id, name, email, password, 'user' as role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($pass, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name']    = $row['name'];
                $_SESSION['role']    = $row['role'];

                header("Location: index.php"); // user dashboard
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "No account found with this email!";
        }
    }

    $stmt->close();
}
?>
