<?php
session_start();
// index.php - Front page for Online Hospital System
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MediCare - Online Hospital System</title>
  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{--brand:#0d6efd}
    body{padding-top:70px}
    .hero{background:linear-gradient(90deg, rgba(13,110,253,0.09), rgba(13,110,253,0.02));padding:60px 0}
    .card-icon{font-size:28px}
    .footer{padding:30px 0;background:#f8f9fa;margin-top:40px}
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">MediNest</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#doctors">Doctors</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
          <!-- ✅ If logged in -->
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        <?php else: ?>
          <!-- ❌ If not logged in -->
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-2" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-7">
        <h1 class="display-5">Quality healthcare — online and on time</h1>
        <p class="lead">Book appointments, consult doctors online, manage patient records and more. Secure, fast, and easy to use.</p>
        <p>
          <a href="register.php" class="btn btn-primary btn-lg me-2">Get Started</a>
          <a href="#services" class="btn btn-outline-primary btn-lg">Our Services</a>
        </p>
      </div>
      <div class="col-md-5 text-center">
        <img src="images/hospital12.jpeg" alt="hospital" class="img-fluid rounded">
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section id="services" class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2>Our Services</h2>
      <p class="text-muted">What we offer</p>
    </div>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card h-100 p-3">
          <div class="card-body text-center">
            <div class="card-icon mb-3">🩺</div>
            <h5 class="card-title">Book Appointments</h5>
            <p class="card-text">Find a doctor and schedule an appointment in a few clicks.</p>
            <a href="appointments.php" class="stretched-link">Learn more</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 p-3">
          <div class="card-body text-center">
            <div class="card-icon mb-3">💊</div>
            <h5 class="card-title">Pharmacy</h5>
            <p class="card-text">Order medicines online and get them delivered to your door.</p>
            <a href="prescriptions.php" class="stretched-link">Learn more</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 p-3">
          <div class="card-body text-center">
            <div class="card-icon mb-3">🩻</div>
            <h5 class="card-title">Lab Reports</h5>
            <p class="card-text">View diagnostic test results securely online.</p>
            <a href="labs.php" class="stretched-link">Learn more</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Doctors -->
<section id="doctors" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Experienced Doctors</h2>
      <p class="text-muted">Meet our specialists</p>
    </div>
    <div class="row g-4">
      <?php
      $doctors = [
        ['name'=>'Dr. A. Shah','spec'=>'Cardiologist','img'=>"images/DR_A.jpeg"],
        ['name'=>'Dr. P. Mehta','spec'=>'General Physician','img'=>"images/DR_S.jpeg"],
        ['name'=>'Dr. S. Patel','spec'=>'Pediatrician','img'=>"images/DR_P.jpeg"]
      ];
      foreach($doctors as $d): ?>
        <div class="col-md-4">
          <div class="card h-100 text-center p-3" style="border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
            <img src="<?php echo $d['img']; ?>" class="card-img-top mb-3" style="height:250px; object-fit:cover; border-radius:15px;" alt="<?php echo htmlspecialchars($d['name']); ?>">
            <div class="card-body">
              <h5 class="card-title mb-2"><?php echo htmlspecialchars($d['name']); ?></h5>
              <p class="card-text text-muted"><?php echo htmlspecialchars($d['spec']); ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- Contact -->
<section id="contact" class="py-5">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h3>Contact Us</h3>
        <p class="text-muted">Questions? Reach out and we'll get back to you.</p>
        <form action="contact_submit.php" method="post">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="4" required></textarea>
          </div>
          <button class="btn btn-primary">Send</button>
        </form>
      </div>
      <div class="col-md-6">
        <h5>Address</h5>
        <p>150 Foot Ring Road, Rajkot, Gujarat</p>
        <h5>Phone</h5>
        <p>+91 78946 15420</p>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer text-center">
  <div class="container">
    <small>© <?php echo date('Y'); ?> MediCare — All rights reserved.</small>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
