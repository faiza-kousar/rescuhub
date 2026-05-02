<?php
// Start session and check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

include('connection.php');

// Fetch all requests for the current user (assuming user_id is linked)
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM emergency_requests WHERE user_id = ? ORDER BY timestamp DESC";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];
while ($row = $result->fetch_assoc()) {
  $requests[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ResQHub – Request Status</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }

    .section-title {
      text-align: center;
      color: #dc3545;
      font-weight: bold;
      margin-top: 30px;
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: scale(1.01);
    }

    .badge-pending {
      background-color: #ffc107;
      color: #000;
    }

    .badge-accepted {
      background-color: #28a745;
    }

    .card-title {
      color: #dc3545;
    }

    .container {
      padding-bottom: 50px;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <h2 class="section-title">📊 Emergency Request Status</h2>

    <div class="row mt-4">
      <?php if (empty($requests)): ?>
        <p class="text-center text-muted">No requests found.</p>
      <?php else: ?>
        <?php foreach ($requests as $req): ?>
          <?php
            $status = $req['status'] ?? 'Pending';
            $helper = $req['helper_name'] ?? 'Not assigned yet';
            $eta = $req['eta'] ?? 'N/A';
            $badgeClass = strtolower($status) === 'accepted' ? 'badge-accepted' : 'badge-pending';
            $types = $req['types'] ?? 'Request';
          ?>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card p-3 h-100">
              <h5 class="card-title"><?= htmlspecialchars($types) ?></h5>
              <span class="badge <?= $badgeClass ?> mb-2"><?= htmlspecialchars($status) ?></span>
              <p><strong>Location:</strong> <?= htmlspecialchars($req['location']) ?></p>
              <p><strong>Details:</strong> <?= htmlspecialchars($req['details']) ?></p>
              <p><strong>Contact:</strong> <?= htmlspecialchars($req['contact']) ?></p>
              <p><strong>Submitted:</strong> <?= date("Y-m-d H:i:s", strtotime($req['timestamp'])) ?></p>
              <hr>
              <p><strong>Helper:</strong> <?= htmlspecialchars($helper) ?></p>
              <p><strong>Estimated Time:</strong> <?= htmlspecialchars($eta) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
