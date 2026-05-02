<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';

// Fetch dynamic counts
$requestsCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests"))['total'];
$offersCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM offers"))['total'];
$usersCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$alertCount = 7; // Placeholder value; update with real logic if available

// Fetch recent activities
$activities = mysqli_query($conn, "SELECT * FROM activities ORDER BY date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ResQHub – Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 220px;
      background-color: #dc3545;
      color: white;
      padding-top: 20px;
      overflow-y: auto;
      z-index: 1000;
    }
    main {
      margin-left: 220px;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
      border-radius: 5px;
    }
    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }
    .card {
      border: none;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <nav class="sidebar d-none d-md-block">
      <div class="text-center mb-4">
        <img src="logo.png" alt="ResQHub Logo" class="mb-2 rounded-circle" style="height: 60px; width: 60px; object-fit: cover;">
        <h5 class="mt-2">ResQHub</h5>
      </div>
      <a href="index.html">🏠 Home</a>
      <a href="live-map.html">🗺️ Live Map</a>
      <a href="requests.html">📍 All Requests</a>
      <a href="offers.html">🔄 All Offers</a>
      <a href="users.html">👥 Users</a>
      <a href="settings.html">⚙️ Settings</a>
      <a href="logout.php">🚪 Logout</a>
    </nav>

    <!-- Main Content -->
    <main class="col-md-10 ms-sm-auto px-md-5 py-4">
      <h2 class="mb-4">Dashboard Overview</h2>

      <!-- Cards -->
      <div class="row g-4">
        <div class="col-md-3">
          <div class="card text-white bg-danger">
            <div class="card-body">
              <h5 class="card-title">🆘 Requests</h5>
              <h3><?= $requestsCount ?></h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-white bg-success">
            <div class="card-body">
              <h5 class="card-title">🔄 Offers</h5>
              <h3><?= $offersCount ?></h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-white bg-primary">
            <div class="card-body">
              <h5 class="card-title">👥 Users</h5>
              <h3><?= $usersCount ?></h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-white bg-warning">
            <div class="card-body">
              <h5 class="card-title">🚨 Alerts</h5>
              <h3><?= $alertCount ?></h3>
            </div>
          </div>
        </div>
      </div>

      <!-- Chart Section -->
      <div class="mt-5">
        <h4>Requests & Offers Trend</h4>
        <canvas id="trendChart" height="100"></canvas>
      </div>

      <!-- Recent Activity -->
      <div class="mt-5">
        <h4>Recent Activities</h4>
        <div class="table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="table-danger">
              <tr>
                <th>Date</th>
                <th>User</th>
                <th>Type</th>
                <th>Description</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($activities)) : ?>
              <tr>
                <td><?= $row['date'] ?></td>
                <td><?= $row['user'] ?></td>
                <td><?= $row['type'] ?></td>
                <td><?= $row['description'] ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('trendChart').getContext('2d');
  const trendChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['July 1', 'July 3', 'July 5', 'July 7', 'July 9', 'July 11'],
      datasets: [
        {
          label: 'Requests',
          data: [12, 19, 15, 22, 18, 25],
          borderColor: 'rgba(220,53,69,1)',
          backgroundColor: 'rgba(220,53,69,0.2)',
          tension: 0.3,
        },
        {
          label: 'Offers',
          data: [8, 14, 10, 17, 15, 20],
          borderColor: 'rgba(40,167,69,1)',
          backgroundColor: 'rgba(40,167,69,0.2)',
          tension: 0.3,
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'top'
        }
      }
    }
  });
</script>
</body>
</html>
