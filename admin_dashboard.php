<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include('connection.php');

// Fetch counts
$requestsCount = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM emergency_requests"))['total'];
$offersCount = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM offers"))['total'];
$usersCount = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM users"))['total'];

// Fetch recent activities (replace with your activity logic)
$activities = mysqli_query($con, "SELECT * FROM activity_log ORDER BY timestamp DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard – ResQHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { background-color: #f8f9fa; }
    .sidebar {
      height: 100vh;
      width: 220px;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #dc3545;
      color: white;
      padding-top: 20px;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
    }
    .sidebar a:hover { background: rgba(255, 255, 255, 0.2); }
    main { margin-left: 220px; padding: 20px; }
    .card { border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
  </style>
</head>
<body>
<div class="sidebar">
  <h4 class="text-center">ResQHub Admin</h4>
  <a href="admin-dashboard.php">🏠 Dashboard</a>
  <a href="requests.php">📍 Manage Requests</a>
  <a href="offers.php">🔄 Manage Offers</a>
  <a href="users.php">👥 Users</a>
  <a href="logout.php">🚪 Logout</a>
</div>
<main>
  <h2>Dashboard Overview</h2>
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card text-white bg-danger">
        <div class="card-body">
          <h5>Requests</h5>
          <h3><?= $requestsCount ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success">
        <div class="card-body">
          <h5>Offers</h5>
          <h3><?= $offersCount ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-primary">
        <div class="card-body">
          <h5>Users</h5>
          <h3><?= $usersCount ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart Section -->
  <div class="mt-5">
    <h4>📈 Request & Offer Trends</h4>
    <canvas id="trendChart" height="100"></canvas>
  </div>

  <!-- Recent Activity -->
  <div class="mt-5">
    <h4>🔄 Recent Activity</h4>
    <table class="table table-bordered">
      <thead class="table-danger">
        <tr>
          <th>Timestamp</th>
          <th>User</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($activities)) : ?>
        <tr>
          <td><?= $row['timestamp'] ?></td>
          <td><?= $row['user'] ?></td>
          <td><?= $row['action'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</main>

<script>
const ctx = document.getElementById('trendChart').getContext('2d');
const trendChart = new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4'],
    datasets: [
      {
        label: 'Requests',
        data: [5, 10, 7, 12],
        borderColor: 'red',
        backgroundColor: 'rgba(255,0,0,0.1)',
        tension: 0.3
      },
      {
        label: 'Offers',
        data: [4, 8, 6, 11],
        borderColor: 'green',
        backgroundColor: 'rgba(0,255,0,0.1)',
        tension: 0.3
      }
    ]
  },
  options: {
    responsive: true,
    plugins: { legend: { position: 'top' } }
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
