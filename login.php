<?php
include('connection.php');
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $usernameOrEmail = $_POST["username"] ?? '';
  $password = $_POST["password"] ?? '';

  // Try admin login first
  $stmt = $con->prepare("SELECT * FROM admins WHERE username = ?");
  $stmt->bind_param("s", $usernameOrEmail);
  $stmt->execute();
  $adminResult = $stmt->get_result();

  if ($adminResult->num_rows === 1) {
    $admin = $adminResult->fetch_assoc();

    if ($password === $admin['password']) { // plain password match (not recommended)
      $_SESSION["admin_logged_in"] = true;
      $_SESSION["admin_username"] = $admin["username"];
      header("Location: admin-dashboard.php");
      exit;
    } else {
      $error = "Incorrect admin password.";
    }
  } else {
    // Try user login via email
    $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $usernameOrEmail);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult->num_rows === 1) {
      $user = $userResult->fetch_assoc();

      if (password_verify($password, $user['password'])) {
        $_SESSION["user_logged_in"] = true;
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_id"] = $user["id"];
        header("Location: dashboard.php");
        exit;
      } else {
        $error = "Incorrect user password.";
      }
    } else {
      $error = "No admin/user found with that username or email.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - ResQHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #ffcccc, #fff0f0);
      font-family: 'Segoe UI', sans-serif;
    }
    .form-container {
      max-width: 450px;
      margin: 80px auto;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    .form-title {
      font-weight: bold;
      color: #dc3545;
    }
    .btn-danger {
      width: 100%;
      border-radius: 50px;
    }
    .divider {
      text-align: center;
      margin: 20px 0;
      position: relative;
    }
    .divider::before,
    .divider::after {
      content: '';
      height: 1px;
      width: 40%;
      background: #ccc;
      position: absolute;
      top: 50%;
    }
    .divider::before { left: 0; }
    .divider::after { right: 0; }
  </style>
</head>
<body>
  <div class="form-container">
    <h3 class="text-center form-title mb-4">Login to ResQHub</h3>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validateLoginForm()">
      <div class="mb-3">
        <label for="username" class="form-label">Username (Admin) or Email (User)</label>
        <input type="text" class="form-control" id="username" name="username">
        <div class="invalid-feedback">Please enter your username or email.</div>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password">
        <div class="invalid-feedback">Please enter your password.</div>
      </div>

      <button type="submit" class="btn btn-danger mt-3">Login</button>
    </form>

    <div class="divider">or</div>

    <!-- Google Sign-In (optional) -->
    <div id="g_id_onload"
         data-client_id="YOUR_GOOGLE_CLIENT_ID"
         data-context="signin"
         data-ux_mode="popup"
         data-callback="handleGoogleLogin"
         data-auto_prompt="false">
    </div>
    <div class="g_id_signin"
         data-type="standard"
         data-shape="rectangular"
         data-theme="outline"
         data-text="sign_in_with"
         data-size="large"
         data-logo_alignment="left"></div>

    <div class="form-text text-center mt-3">
      Don't have an account? <a href="sign-in.php" class="text-danger">Sign up</a>
    </div>
  </div>

  <!-- JS Validation -->
  <script>
    function validateLoginForm() {
      let valid = true;

      const usernameField = document.getElementById("username");
      const passwordField = document.getElementById("password");

      usernameField.classList.remove("is-invalid");
      passwordField.classList.remove("is-invalid");

      if (!usernameField.value.trim()) {
        usernameField.classList.add("is-invalid");
        valid = false;
      }

      if (!passwordField.value.trim()) {
        passwordField.classList.add("is-invalid");
        valid = false;
      }

      return valid;
    }

    function handleGoogleLogin(response) {
      console.log("Google Token:", response.credential);
      // Send token to backend if needed
    }
  </script>

  <script src="https://accounts.google.com/gsi/client" async defer></script>
</body>
</html>
