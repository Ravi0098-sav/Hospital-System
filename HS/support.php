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
  <title>Support & Services - E-Healthcare</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; }
    .card { border-radius: 15px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); }
    .page-header {
        background: linear-gradient(90deg, #20c997, #0d6efd);
        color: white;
        padding: 40px 20px;
        border-radius: 15px;
        margin-bottom: 30px;
        text-align: center;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="page-header">
    <h1 class="fw-bold">Support & Services</h1>
    <p class="lead mb-0">Here are the healthcare services we provide for you</p>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card p-4 text-center bg-light">
        <h4>24/7 Doctor Consultation</h4>
        <p>Get access to qualified doctors anytime, anywhere.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center bg-light">
        <h4>Online Appointment Booking</h4>
        <p>Book your doctor visits with just a few clicks.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center bg-light">
        <h4>Digital Medical Records</h4>
        <p>Store and access your health history securely anytime.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center bg-light">
        <h4>Prescription Management</h4>
        <p>View, manage, and download your prescriptions easily.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center bg-light">
        <h4>Customer Support</h4>
        <p>Get help from our support team via chat, email, or phone.</p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
