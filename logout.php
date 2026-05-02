<?php
session_start();

// Optional: Log logout time into DB before session is destroyed
/*
if (isset($_SESSION['admin_id'])) {
    include("db_connection.php");
    $adminId = $_SESSION['admin_id'];
    $logoutTime = date("Y-m-d H:i:s");
    $query = "INSERT INTO admin_logs (admin_id, action, timestamp) VALUES ('$adminId', 'logout', '$logoutTime')";
    mysqli_query($conn, $query);
}
*/

session_unset();     // Clear session variables
session_destroy();   // Destroy session
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="5;url=admin-login.php">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout – ResQHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f7f9fb;
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .logout-box {
      background: white;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      max-width: 450px;
    }

    .logout-box h2 {
      color: #dc3545;
    }

    .logout-box .btn {
      margin-top: 20px;
      border-radius: 50px;
      padding: 10px 30px;
    }

    .spinner-border {
      width: 2rem;
      height: 2rem;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="logout-box">
  <h2>👋 You’ve Logged Out</h2>
  <p class="text-muted">Your session has ended securely.</p>

  <div class="spinner-border text-danger" role="status"></div>

  <p class="mt-3 text-muted"><small>Redirecting to login page in 5 seconds...</small></p>

  <a href="admin-login.php" class="btn btn-outline-danger">🔐 Login Again</a>
</div>

</body>
</html>
