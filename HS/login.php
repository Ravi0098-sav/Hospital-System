<?php
session_start();
include "db.php"; // ✅ make sure db.php connection is correct

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    // ---------- 1️⃣ Check Admins ----------
    $stmt = $conn->prepare("SELECT id, username, email, password FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // comparing plain password (no hashing)
        if ($pass === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['username'];
            $_SESSION['role']    = 'admin';

            header("Location: admin/admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        // ---------- 2️⃣ Check Users ----------
$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // ✅ verify hashed password
    if (password_verify($pass, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name']    = $row['name'];
        $_SESSION['role']    = 'user';

        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid password!";
    }
} else {
    $error = "No account found with this email!";
}
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - MediCare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow-lg">
          <div class="card-body p-4">
            <h3 class="text-center mb-4">Login</h3>

            <?php if(!empty($error)) : ?>
              <p class="text-danger text-center"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="post">
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100">Login</button>
            </form>

            <p class="text-center mt-3">
              Don't have an account? <a href="register.php">Register</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
