<?php
session_start();
include("../db.php"); // DB connection include

// Agar doctor login nahi hai to redirect
if (!isset($_SESSION['doctor_id'])) {
    header("Location: doctor_login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['doctor_name']; // login ke time set hua hoga

// Doctor ke appointments fetch karo
$stmt = $conn->prepare("
    SELECT a.id, u.name AS patient_name, a.appointment_date, a.appointment_time, a.status 
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    WHERE a.doctor_id = ?
    ORDER BY a.appointment_date DESC
");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$appointments = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Doctor Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .sidebar {
      height: 100vh; position: fixed; left: 0; top: 0;
      width: 240px; background: #343a40; padding-top: 20px;
    }
    .sidebar a { color: #ddd; display: block; padding: 12px 20px; text-decoration: none; margin: 4px 0; border-radius: 6px; transition: 0.3s; }
    .sidebar a:hover { background: #495057; color: #fff; }
    .content { margin-left: 260px; padding: 20px; }
    .card { border-radius: 12px; }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-white text-center mb-4"><i class="bi bi-hospital"></i> Doctor Panel</h4>
    <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-calendar-check"></i> My Appointments</a>
    <a href="#"><i class="bi bi-people"></i> Patients</a>
    <a href="#"><i class="bi bi-person-circle"></i> Profile</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Welcome, Dr. <?= htmlspecialchars($doctor_name); ?> 👨‍⚕️</h2>
      <button class="btn btn-primary"><i class="bi bi-gear"></i> Settings</button>
    </div>

    <!-- Dashboard Cards -->
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow p-3">
          <div class="d-flex align-items-center">
            <div class="bg-primary text-white p-3 rounded-circle me-3">
              <i class="bi bi-calendar-check fs-3"></i>
            </div>
            <div>
              <h5>Appointments</h5>
              <p class="mb-0 text-muted"><?= $appointments->num_rows; ?> Total</p>
            </div>
          </div>
        </div>
      </div>
      <!-- Patients and Messages card aap chahe to bhi DB se fetch kar sakte ho -->
    </div>

    <!-- Appointment Table -->
    <div class="card shadow mt-4">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-calendar-week"></i> Recent Appointments</h5>
      </div>
      <div class="card-body">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Patient</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($appointments->num_rows > 0): ?>
              <?php while($row = $appointments->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id']; ?></td>
                  <td><?= htmlspecialchars($row['patient_name']); ?></td>
                  <td><?= $row['appointment_date']; ?></td>
                  <td><?= date("h:i A", strtotime($row['appointment_time'])); ?></td>
                  <td>
                    <span class="badge 
                      <?php 
                        if($row['status']=='Confirmed') echo 'bg-success';
                        elseif($row['status']=='Cancelled') echo 'bg-danger';
                        else echo 'bg-warning text-dark';
                      ?>">
                      <?= $row['status']; ?>
                    </span>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center text-muted">No appointments found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
