<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include "db.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_SESSION['user_id'];
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $notes = $_POST['notes'];

    $stmt = $conn->prepare("INSERT INTO appointments (user_id, doctor, appointment_date, appointment_time, notes) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $doctor, $date, $time, $notes);

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>Appointment booked successfully!</div>";
        $_POST = []; // Reset form
    } else {
        $message = "<div class='alert alert-danger'>Error booking appointment.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment - E-Healthcare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background: #f8f9fa; }
  .form-container {
      max-width: 600px;
      margin: 50px auto;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  }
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
        <li class="nav-item"><a class="nav-link active" href="appointment.php">Book Appointment</a></li>
        <li class="nav-item"><a class="nav-link" href="my_appointments.php">My Appointments</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Appointment Form -->
<div class="form-container">
  <h2 class="text-center mb-4">Book an Appointment</h2>
  <?php echo $message; ?>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Select Doctor</label>
      <select class="form-select" name="doctor" required>
        <option value="">-- Choose Doctor --</option>
        <option value="Dr. Smith">Dr. Smith - Cardiologist</option>
        <option value="Dr. John">Dr. John - Dermatologist</option>
        <option value="Dr. Priya">Dr. Priya - Pediatrician</option>
        <option value="Dr. Mehta">Dr. Mehta - Neurologist</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Date</label>
      <input type="date" class="form-control" name="date" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Time</label>
      <input type="time" class="form-control" name="time" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Additional Notes</label>
      <textarea class="form-control" name="notes" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
