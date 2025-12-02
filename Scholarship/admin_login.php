<?php
// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "config.php";

$error = "";

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Plain text check (for now)
        if ($password === $row['password']) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_user'] = $row['username'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
  body {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .card {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    animation: fadeIn 1s ease-in-out;
  }
  .card-header {
    background: #000;
    text-align: center;
    font-size: 1.3rem;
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
  }
  @keyframes fadeIn {
    from {opacity:0; transform: translateY(-20px);}
    to {opacity:1; transform: translateY(0);}
  }
</style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card" style="max-width: 420px; width:100%;">
    <div class="card-header text-white">Admin Login</div>
    <div class="card-body p-4">
      <?php if($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-3 position-relative">
          <i class="bi bi-person input-icon"></i>
          <input name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3 position-relative">
          <i class="bi bi-lock input-icon"></i>
          <input name="password" type="password" class="form-control" placeholder="Password" required>
        </div>
        <button class="btn btn-dark w-100 mb-3">Login</button>
        <a href="index.php" class="btn btn-outline-light w-100">⬅ Back to Home</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
