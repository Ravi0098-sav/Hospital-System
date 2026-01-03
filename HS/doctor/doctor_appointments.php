<?php
session_start();
include "../db.php"; // adjust if needed

// Check doctor login
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor'){
    header("Location: login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];

// Handle status update
if(isset($_POST['appointment_id']) && isset($_POST['status'])){
    $app_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    $update = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=?");
    $update->bind_param("sii", $status, $app_id, $doctor_id);
    $update->execute();
}

// Fetch appointments for this doctor
$stmt = $conn->prepare("
    SELECT a.id, a.appointment_date, a.status, u.name AS patient_name, u.email AS patient_email 
    FROM appointments a 
    JOIN users u ON a.user_id = u.id 
    WHERE a.doctor_id=?
    ORDER BY a.appointment_date DESC
");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Doctor Appointments - MediNeste</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="doctor_dashboard.php">MediNeste Doctor</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link text-white" href="doctor_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="doctor_profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="card shadow p-4">
    <h3 class="mb-3">My Appointments</h3>

    <table class="table table-bordered table-hover">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Patient Name</th>
          <th>Email</th>
          <th>Appointment Date</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i=1;
        while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
            <td><?php echo htmlspecialchars($row['patient_email']); ?></td>
            <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
            <td>
              <span class="badge 
                <?php 
                  if($row['status'] == 'Confirmed') echo 'bg-success';
                  elseif($row['status'] == 'Cancelled') echo 'bg-danger';
                  else echo 'bg-warning text-dark';
                ?>">
                <?php echo $row['status']; ?>
              </span>
            </td>
            <td>
              <form method="post" class="d-flex">
                <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                <select name="status" class="form-select form-select-sm me-2">
                  <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                  <option value="Confirmed" <?php if($row['status']=='Confirmed') echo 'selected'; ?>>Confirmed</option>
                  <option value="Cancelled" <?php if($row['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Update</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
