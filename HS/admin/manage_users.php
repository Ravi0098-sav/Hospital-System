<?php
session_start();
include "../db.php";

// Admin session check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle delete user
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role IN ('patient','doctor')");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_users.php");
    exit();
}

// Fetch all patients and doctors
// Fetch all doctors and receptionists (patients)
$result = $conn->query("SELECT * FROM users WHERE role IN ('doctor','reception') ORDER BY created_at DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Hospital Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; min-height: 100vh; font-family: Arial, sans-serif; }
        .sidebar { width: 250px; background-color: #0d6efd; color: white; padding: 20px; min-height: 100vh; }
        .sidebar h4 { color: #fff; margin-bottom: 20px; }
        .sidebar a { display: block; color: white; padding: 10px; text-decoration: none; margin-bottom: 5px; border-radius: 5px; }
        .sidebar a:hover { background-color: #0b5ed7; }
        .content { flex: 1; padding: 20px; background-color: #f8f9fa; }
        .topbar { background: #0d6efd; color: white; padding: 10px 20px; margin-bottom: 20px; border-radius: 5px; }
        table { background: white; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Hospital Admin</h4>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_users.php" class="bg-primary">Manage Users</a>
        <a href="manage_doctors.php">Manage Doctors</a>
        <a href="manage_appointments.php">Manage Appointments</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="topbar">
            <h5>Manage Users (Patients & Doctors)</h5>
        </div>

        <div class="card shadow p-3">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td><?= htmlspecialchars($row['role']); ?></td>
                            <td><?= $row['created_at']; ?></td>
                            <td>
                                <a href="edit_user.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="manage_users.php?delete_id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this user?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
