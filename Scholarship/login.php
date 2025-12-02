<?php
session_start();
require 'config.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, full_name, password_hash FROM students WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $uid, $uname, $hash);

    if (mysqli_stmt_fetch($stmt)) {
        if (password_verify($password, $hash)) {
            $_SESSION['student_id'] = $uid;
            $_SESSION['student_name'] = $uname;
            header("Location: dashboard.php");
            exit;
        } else {
            $err = "Invalid credentials.";
        }
    } else {
        $err = "User not found.";
    }

    mysqli_stmt_close($stmt);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Student Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    min-height: 100vh;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .card {
    border-radius: 20px;
    overflow: hidden;
  }
  .card-header {
    background: linear-gradient(135deg, #2575fc, #6a11cb);
    border: none;
  }
  .btn-primary {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    border: none;
    transition: 0.3s;
  }
  .btn-primary:hover {
    background: linear-gradient(135deg, #2575fc, #6a11cb);
    transform: translateY(-2px);
    box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
  }
  a {
    text-decoration: none;
    color: #2575fc;
    font-weight: bold;
  }
  a:hover {
    color: #6a11cb;
  }
</style>
</head>
<body>
<div class="container" style="max-width:420px;">
  <div class="card shadow-lg">
    <div class="card-header text-white text-center py-3">
      <h4 class="mb-0">🎓 Student Login</h4>
    </div>
    <div class="card-body p-4">
      <?php if ($err): ?>
        <div class="alert alert-danger text-center"><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input name="password" type="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100 py-2">Login</button>
      </form>
      <p class="mt-3 text-center">No account? <a href="register.php">Register here</a></p>
    </div>
  </div>
</div>
</body>
</html>
