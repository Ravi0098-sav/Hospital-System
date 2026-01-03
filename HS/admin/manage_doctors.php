<?php
include "../db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle Add Doctor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $speciality = $_POST['speciality'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // secure password

    $stmt = $conn->prepare("INSERT INTO doctors (name, speciality, phone, email, password) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $speciality, $phone, $email, $password);
    if (!$stmt->execute()) {
        die("Insert failed: " . $stmt->error);
    }
    $stmt->close();

    header("Location: manage_doctors.php");
    exit();
}

// Handle Delete Doctor
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_doctors.php");
    exit();
}

$result = $conn->query("SELECT * FROM doctors");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

    <!-- Header with Back Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Doctors</h2>
        <a href="admin_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </div>
2
    <!-- Add Doctor Form -->
    <form method="post" class="row g-3 mb-4">
        <div class="col-md-2">
            <input type="text" name="name" class="form-control" placeholder="Doctor Name" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="speciality" class="form-control" placeholder="Speciality">
        </div>
        <div class="col-md-2">
            <input type="text" name="phone" class="form-control" placeholder="Phone">
        </div>
        <div class="col-md-2">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="col-md-2">
            <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
            <div class="form-check mt-1">
                <input class="form-check-input" type="checkbox" id="showPassword" onclick="togglePassword()">
                <label class="form-check-label" for="showPassword">Show Password</label>
            </div>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Add Doctor</button>
        </div>
    </form>

    <!-- Doctors Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Speciality</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0) { ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['speciality'] ?></td>
                    <td><?= $row['phone'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="?delete=<?= $row['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this doctor?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr><td colspan="7" class="text-center">No doctors found</td></tr>
        <?php } ?>
        </tbody>
    </table>

    <script>
        function togglePassword() {
            let pass = document.getElementById("password");
            if (pass.type === "password") {
                pass.type = "text";
            } else {
                pass.type = "password";
            }
        }
    </script>

</body>
</html>
