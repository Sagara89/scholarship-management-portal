<?php
session_start();
require 'config.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = $_POST['phone'] ?? '';

    // Hash password securely
    $hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = mysqli_prepare($conn, "INSERT INTO students (full_name, email, password_hash, phone) VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hash, $phone);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['student_id'] = mysqli_insert_id($conn);
        $_SESSION['student_name'] = $name;
        header("Location: dashboard.php");
        exit;
    } else {
        $err = "Registration failed: " . mysqli_error($conn);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Student Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
  body {
    background: linear-gradient(135deg, #11998e, #38ef7d);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .card {
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    animation: fadeIn 1s ease-in-out;
  }
  .card-header {
    text-align: center;
    font-size: 1.4rem;
    font-weight: bold;
    padding: 15px;
  }
  .form-control {
    border-radius: 30px;
    padding-left: 40px;
  }
  .input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: gray;
  }
  .btn {
    border-radius: 30px;
    padding: 10px;
    font-size: 1rem;
    transition: 0.3s;
  }
  .btn:hover {
    transform: scale(1.05);
  }
  @keyframes fadeIn {
    from {opacity:0; transform: translateY(-20px);}
    to {opacity:1; transform: translateY(0);}
  }
</style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card" style="max-width: 480px; width:100%;">
    <div class="card-header bg-success text-white">
      <i class="bi bi-person-plus"></i> Student Register
    </div>
    <div class="card-body p-4">
      <?php if($err): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-3 position-relative">
          <i class="bi bi-person input-icon"></i>
          <input name="full_name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3 position-relative">
          <i class="bi bi-envelope input-icon"></i>
          <input name="email" type="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3 position-relative">
          <i class="bi bi-phone input-icon"></i>
          <input name="phone" class="form-control" placeholder="Phone">
        </div>
        <div class="mb-3 position-relative">
          <i class="bi bi-lock input-icon"></i>
          <input name="password" type="password" class="form-control" placeholder="Password" required>
        </div>
        <button class="btn btn-success w-100">Register</button>
      </form>
      <p class="mt-3 text-center">
        Already registered? <a href="login.php" class="text-success fw-bold">Login</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
