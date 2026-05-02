<?php
include('connection.php');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirmPassword'];

  if (empty($name) || empty($email) || empty($password)) {
    $error = "All fields are required.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Invalid email format.";
  } elseif ($password !== $confirmPassword) {
    $error = "Passwords do not match.";
  } else {
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL
    $stmt = mysqli_prepare($con, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashedPassword);

    if (mysqli_stmt_execute($stmt)) {
      $success = "Account created successfully. <a href='login.php'>Login now</a>";
    } else {
      $error = "Email already exists or error occurred.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign Up - ResQHub</title>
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

    .form-text a {
      text-decoration: none;
    }

    .error-message {
      color: red;
      font-size: 0.9rem;
    }

    .success-message {
      color: green;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h3 class="text-center form-title mb-4">Create Your ResQHub Account</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="name" name="name" required>
      </div>
      <div class="mb-3">
        <label for="emailSignup" class="form-label">Email address</label>
        <input type="email" class="form-control" id="emailSignup" name="email" required>
      </div>
      <div class="mb-3">
        <label for="passwordSignup" class="form-label">Password</label>
        <input type="password" class="form-control" id="passwordSignup" name="password" required>
      </div>
      <div class="mb-3">
        <label for="confirmPassword" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
      </div>
      <button type="submit" class="btn btn-danger mt-3">Sign Up</button>
      <div class="form-text text-center mt-3">
        Already have an account? <a href="login.php" class="text-danger">Login</a>
      </div>
    </form>
  </div>
</body>
</html>
