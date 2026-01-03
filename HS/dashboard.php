<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard - E-Healthcare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background: #f8f9fa; }
  .card { border-radius: 15px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); transition: 0.3s; }
  .card:hover { transform: translateY(-5px); }
  .dashboard-header {
      background: linear-gradient(90deg, #0d6efd, #6610f2);
      color: white;
      padding: 40px 20px;
      border-radius: 15px;
      margin-bottom: 30px;
      text-align: center;
  }
</style>
</head>
<body>
<!-- navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm Navbar -->

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">MediNest</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="appointment.php">Book Appointment</a></li>
        <li class="nav-item"><a class="nav-link" href="my_appointments.php">My Appointments</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Dashboard Header -->
<div class="container">
  <div class="dashboard-header">
    <h1 class="fw-bold">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h1>
    <p class="lead mb-0">Manage your healthcare activities from your personal dashboard</p>
  </div>
</div>

<!-- Dashboard Options -->
<div class="container">
  <div class="row g-4">
    <div class="col-md-4">
      <a href="appointment.php" class="text-decoration-none">
        <div class="card text-center p-4 bg-success text-white">
          <h4>Book Appointment</h4>
          <p>Schedule a doctor consultation easily</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="my_appointments.php" class="text-decoration-none">
        <div class="card text-center p-4 bg-info text-white">
          <h4>My Appointments</h4>
          <p>Check and manage your appointments</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="profile.php" class="text-decoration-none">
        <div class="card text-center p-4 bg-warning text-dark">
          <h4>Profile</h4>
          <p>View and update your personal details</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="prescriptions.php" class="text-decoration-none">
        <div class="card text-center p-4 bg-secondary text-white">
          <h4>Prescriptions</h4>
          <p>View your prescribed medicines</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="support.php" class="text-decoration-none">
        <div class="card text-center p-4 bg-dark text-white">
          <h4>Support</h4>
          <p>Get help and support from our team</p>
        </div>
      </a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
