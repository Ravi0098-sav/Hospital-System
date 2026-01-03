<?php
session_start();
include "../db.php"; // adjust path if needed

// Check doctor login
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor'){
    header("Location: login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];

// Fetch doctor details
$stmt = $conn->prepare("SELECT name, email, phone, speciality FROM doctors WHERE id=?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $speciality = $_POST['speciality'];

    $update = $conn->prepare("UPDATE doctors SET name=?, phone=?, speciality=? WHERE id=?");
    $update->bind_param("sssi", $name, $phone, $speciality, $doctor_id);
    $update->execute();

    $_SESSION['name'] = $name; // update session
    header("Location: doctor_profile.php?updated=1");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Doctor Profile - MediNeste</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="doctor_dashboard.php">MediNeste Doctor</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link text-white" href="doctor_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="card shadow p-4">
    <h3 class="mb-3">Doctor Profile</h3>

    <?php if(isset($_GET['updated'])): ?>
      <div class="alert alert-success">Profile updated successfully!</div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($doctor['name']); ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email (read-only)</label>
        <input type="email" class="form-control" value="<?php echo htmlspecialchars($doctor['email']); ?>" readonly>
      </div>

      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($doctor['phone']); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Speciality</label>
        <input type="text" name="speciality" class="form-control" value="<?php echo htmlspecialchars($doctor['speciality']); ?>">
      </div>

      <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
