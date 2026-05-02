<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ResQHub – Emergency Resource Coordination</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #fff;
    }
    .navbar {
      background-color: #ffffff !important;
    }
    .navbar-brand, .navbar-nav .nav-link {
      color: #dc3545 !important;
    }
    .navbar .btn-outline-light {
      color: #dc3545 !important;
      border-color: #dc3545;
    }
    .navbar .btn-outline-light:hover {
      background-color: #dc3545;
      color: #fff !important;
    }
    .navbar .btn-light {
      background-color: #dc3545;
      color: #fff !important;
    }
    .navbar .btn-light:hover {
      background-color: #c82333;
    }

    .hero {
      background: #dc3545;
      color: white;
      padding: 100px 20px;
      text-align: center;
    }

    .map-section {
      background-color: #dc3545;
      color: white;
    }
    .map-section h2 {
      color: #fff;
    }
    .map-section iframe {
      width: 100%;
      height: 400px;
      border: none;
      border-radius: 10px;
    }

    .card {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .footer {
      background: #343a40;
      color: white;
      padding: 20px 0;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm sticky-top">
  <div class="container-fluid">

    <!-- Logo + Brand aligned LEFT -->
    <div class="d-flex align-items-center me-auto">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="logo.png" alt="Logo" style="height: 36px;" class="me-2">
        <span class="fw-bold fs-4">ResQHub</span>
      </a>
    </div>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Links and Buttons aligned RIGHT -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="live-map.html">🗺️ Live Map</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="request.html">🆘 Post Request</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="offers.html">🔄 Offers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white fw-semibold" href="requests.html">📍 View Requests</a>
        </li>
      </ul>

      <!-- Auth Buttons -->
      <div class="d-flex">
        <a href="login.php" class="btn btn-outline-light me-2 rounded-pill px-4">Login</a>
        <a href="sign-in.php" class="btn btn-light rounded-pill px-4 text-danger fw-semibold">Sign Up</a>
      </div>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero text-center">
  <div class="container">
    <h1 class="display-4">Emergency Resource Coordination</h1>
    <p class="lead">Connect with people who can help during disasters – food, blood, shelter & more.</p>
    <a href="request.html" class="btn btn-light btn-lg">Post Emergency Request</a>
  </div>
</section>

<!-- Live Map Section -->
<section id="map" class="py-5 map-section bg-light">
  <div class="container">
    <h2 class="mb-4 text-center text-danger">🗺️ Live Map of Needs & Offers</h2>
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d3620.0490950643554!2d67.0011!3d24.8607!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1621601252790!5m2!1sen!2s" allowfullscreen=""></iframe>
  </div>
</section>

<!-- Footer -->
<footer class="footer text-center">
  <div class="container">
    <p class="mb-0">© 2025 ResQHub | Emergency Platform. Powered by Laravel & React PWA</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
