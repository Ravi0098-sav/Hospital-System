<?php
session_start();
include "db.php"; // Include your DB connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get doctor name from URL
if (!isset($_GET['name'])) {
    header("Location: index.php");
    exit;
}

$doctor_name = $_GET['name'];

// Fetch doctor info from database
$stmt = $conn->prepare("SELECT * FROM doctors WHERE name = ?");
$stmt->bind_param("s", $doctor_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<p class='text-center mt-5'>Doctor not found.</p>";
    exit;
}

$doctor = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($doctor['name']); ?> - Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background:#f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .profile-card { max-width:600px; margin:50px auto; padding:30px; background:#fff; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.1); }
    .profile-card img { width:200px; height:200px; object-fit:cover; border-radius:50%; margin-bottom:20px; }
    .btn-back { margin-top:20px; }
</style>
</head>
<body>

<div class="profile-card text-center">
    <img src="<?php echo htmlspecialchars($doctor['image']); ?>" alt="<?php echo htmlspecialchars($doctor['name']); ?>">
    <h2><?php echo htmlspecialchars($doctor['name']); ?></h2>
    <p class="text-muted"><?php echo htmlspecialchars($doctor['specialization']); ?></p>
    <p><strong>Experience:</strong> <?php echo htmlspecialchars($doctor['experience']); ?> years</p>
    <p><strong>Qualification:</strong> <?php echo htmlspecialchars($doctor['qualification']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($doctor['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($doctor['phone']); ?></p>
    
    <a href="appointment.php?doctor=<?php echo urlencode($doctor['name']); ?>" class="btn btn-primary">Book Appointment</a>
    <a href="index.php#doctors" class="btn btn-secondary btn-back">Back to Doctors</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
