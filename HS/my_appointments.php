<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

$user_id = $_SESSION['user_id'];

// Fix: ensure table and column names are correct
$stmt = $conn->prepare("SELECT doctor, appointment_date, appointment_time, notes FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC, appointment_time DESC");

if(!$stmt){
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Appointments - E-Healthcare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background: #f8f9fa; }
  .container { margin: 1px auto; }
  table { background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">MediNest</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="appointment.php">Book Appointment</a></li>
        <li class="nav-item"><a class="nav-link active" href="my_appointments.php">My Appointments</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <h2 class="mb-4">My Appointments</h2>
  <?php if ($result->num_rows > 0): ?>
  <table class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Doctor</th>
        <th>Date</th>
        <th>Time</th>
        <th>Notes</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['doctor']); ?></td>
        <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
        <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
        <td><?php echo htmlspecialchars($row['notes']); ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="alert alert-info">You have no appointments booked yet.</div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
