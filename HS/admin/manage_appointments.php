<?php
session_start();
include "../db.php";

// Admin session check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ Handle Approve/Reject actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action == "approve") {
        $conn->query("UPDATE appointments SET status='Approved' WHERE id=$id");
    } elseif ($action == "reject") {
        $conn->query("UPDATE appointments SET status='Rejected' WHERE id=$id");
    }
    header("Location: manage_appointments.php");
    exit();
}

// Fetch appointments
$result = $conn->query("
    SELECT a.id, u.name AS patient_name, a.doctor, a.appointment_date, a.status, a.notes, a.created_at 
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    ORDER BY a.appointment_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Appointments - Hospital Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { display: flex; min-height: 100vh; font-family: Arial, sans-serif; }
    .sidebar { width: 250px; background-color: #0d6efd; color: white; padding: 20px; min-height: 100vh; }
    .sidebar h4 { margin-bottom: 20px; }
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
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_doctors.php">Manage Doctors</a>
    <a href="manage_appointments.php" class="bg-primary">Manage Appointments</a>
    <a href="logout.php">Logout</a>
</div>

<!-- Content -->
<div class="content">
    <div class="topbar">
        <h5>Manage Appointments</h5>
    </div>

    <div class="card shadow p-3">
        <?php if ($result->num_rows > 0) { ?>
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['patient_name']; ?></td>
                    <td><?= $row['doctor']; ?></td>
                    <td><?= $row['appointment_date']; ?></td>
                    <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                            <span class="badge bg-warning text-dark"><?= $row['status']; ?></span>
                        <?php } elseif ($row['status'] == 'Approved') { ?>
                            <span class="badge bg-success"><?= $row['status']; ?></span>
                        <?php } else { ?>
                            <span class="badge bg-danger"><?= $row['status']; ?></span>
                        <?php } ?>
                    </td>
                    <td><?= $row['notes']; ?></td>
                    <td><?= $row['created_at']; ?></td>
                    <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                            <a href="?action=approve&id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Approve</a>
                            <a href="?action=reject&id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                        <?php } else { ?>
                            <span class="text-muted">No action</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
            <p class="text-center">No appointments found.</p>
        <?php } ?>
    </div>
</div>

</body>
</html>
