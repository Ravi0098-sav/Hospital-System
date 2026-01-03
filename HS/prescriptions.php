<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "db.php"; // DB connection

$user_id = $_SESSION['user_id'];

// Fetch prescriptions with doctor name using JOIN
$stmt = $conn->prepare("
    SELECT d.name AS doctor_name, 
           p.medicine_name, 
           p.dosage, 
           p.prescribed_date
    FROM prescriptions p
    JOIN doctors d ON p.doctor_id = d.id
    WHERE p.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Prescriptions - E-Healthcare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="mb-4 text-center">My Prescriptions</h2>
  
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Doctor</th>
        <th>Medicine</th>
        <th>Dosage</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0) { ?>
        <?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
            <td><?php echo htmlspecialchars($row['medicine_name']); ?></td>
            <td><?php echo htmlspecialchars($row['dosage']); ?></td>
            <td><?php echo htmlspecialchars($row['prescribed_date']); ?></td>
          </tr>
        <?php } ?>
      <?php } else { ?>
        <tr>
          <td colspan="4" class="text-center">No prescriptions found.</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>

</body>
</html>
