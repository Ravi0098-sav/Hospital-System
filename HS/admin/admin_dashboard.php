<?php
session_start();
include "../db.php"; // adjust path if needed

// Only allow logged-in admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch total counts
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$totalDoctors = $conn->query("SELECT COUNT(*) AS total FROM doctors")->fetch_assoc()['total'];
$totalAppointments = $conn->query("SELECT COUNT(*) AS total FROM appointments")->fetch_assoc()['total'];

// Fetch recent appointments (limit 5)
$recentAppointments = $conn->query("
    SELECT a.id, u.name AS patient, d.name AS doctor, a.appointment_date, a.status
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    JOIN doctors d ON a.doctor_id = d.id
    ORDER BY a.created_at DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hospital Admin Dashboard</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      width: 250px;
      position: fixed;
      top: 0; left: 0;
      background: #0d6efd;
      color: #fff;
      padding-top: 20px;
    }
    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      margin: 5px 0;
      border-radius: 8px;
    }
    .sidebar a:hover {
      background: #0b5ed7;
    }
    .content {
      margin-left: 250px;
      padding: 20px;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center mb-4"><i class="bi bi-hospital"></i> Admin</h4>
    <a href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
    <a href="manage_doctors.php"><i class="bi bi-person-badge"></i> Manage Doctors</a>
    <a href="manage_appointments.php"><i class="bi bi-calendar-event"></i> Manage Appointments</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <!-- Content -->
  <div class="content">
    <nav class="navbar navbar-light bg-light shadow-sm mb-4">
      <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Hospital Management System</span>
        <span class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</span>
      </div>
    </nav>

    <!-- Dashboard Cards -->
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5>Total Users</h5>
          <h2 class="text-primary"><?= $totalUsers; ?></h2>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5>Total Doctors</h5>
          <h2 class="text-success"><?= $totalDoctors; ?></h2>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 text-center">
          <h5>Appointments</h5>
          <h2 class="text-danger"><?= $totalAppointments; ?></h2>
        </div>
      </div>
    </div>

    <!-- Recent Appointments -->
    <div class="card p-3">
      <h5>Recent Appointments</h5>
      <table class="table table-hover mt-3">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if($recentAppointments->num_rows > 0): ?>
            <?php while($row = $recentAppointments->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['patient']); ?></td>
                <td><?= htmlspecialchars($row['doctor']); ?></td>
                <td><?= $row['appointment_date']; ?></td>
                <td>
                  <?php if($row['status']=="Confirmed"): ?>
                    <span class="badge bg-success"><?= $row['status']; ?></span>
                  <?php elseif($row['status']=="Pending"): ?>
                    <span class="badge bg-warning"><?= $row['status']; ?></span>
                  <?php else: ?>
                    <span class="badge bg-danger"><?= $row['status']; ?></span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-center">No recent appointments found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
