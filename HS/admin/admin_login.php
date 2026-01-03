
// session_start();
// include "../db.php"; // db connection

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $email = $_POST['email'];
//     $pass  = $_POST['password'];

    // Query the admins table instead of users
    // $stmt = $conn->prepare("SELECT id, username, email, password FROM admins WHERE email = ?");
    // $stmt->bind_param("s", $email);
    // $stmt->execute();
    // $result = $stmt->get_result();

    // if ($row = $result->fetch_assoc()) {
    //     // check password
    //     if (password_verify($pass, $row['password'])) {
    //         $_SESSION['user_id'] = $row['id'];
    //         $_SESSION['name']    = $row['username'];
    //         $_SESSION['role']    = 'admin';

    //         header("Location: admin_dashboard.php");
    //         exit();
    //     } else {
    //         $error = "Invalid password!";
    //     }
    // } else {
    //     $error = "Admin not found!";
    // }

    // $stmt->close();
// } -->
?>
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>
    <h2>Admin Login</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Login</button>
    </form>
</body>
</html>  -->
