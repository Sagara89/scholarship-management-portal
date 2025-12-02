<?php
// Start session safely
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require 'config.php';

// Redirect if student not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['student_id'];

// Fetch active scholarships
$sch = mysqli_query($conn, "SELECT * FROM scholarships WHERE status='Active' ORDER BY deadline ASC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Student Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    background: url('images (2).jpeg') no-repeat center center fixed;
    background-size: cover;
    position: relative;
    min-height: 100vh;
  }
  body::before {
    content: "";
    position: absolute;
    top:0; left:0; right:0; bottom:0;
    background: rgba(0,0,0,0.5); /* dark overlay */
    z-index: 0;
  }
  .container, nav, .card {
    position: relative;
    z-index: 1;
  }
  nav.navbar {
    background: linear-gradient(135deg, #2575fc, #6a11cb);
  }
  .navbar-brand {
    font-weight: bold;
    font-size: 20px;
  }
  .card {
    border-radius: 15px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 20px rgba(0,0,0,0.3);
  }
  .btn-success {
    border-radius: 25px;
    padding: 6px 20px;
  }
  .btn-primary {
    border-radius: 25px;
    padding: 6px 20px;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    border: none;
  }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand">🎓 Student Dashboard</a>
    <ul class="navbar-nav ms-auto">
      
      <li class="nav-item"><a class="nav-link" href="my_applications.php">My Applications</a></li>
      <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
  <h4 class="text-white">Welcome, <?= htmlspecialchars($_SESSION['student_name'], ENT_QUOTES, 'UTF-8') ?> 👋</h4>
  <div class="row mt-3">
    <?php while($r = mysqli_fetch_assoc($sch)): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h5 class="card-title text-primary"><?= htmlspecialchars($r['title'], ENT_QUOTES, 'UTF-8') ?></h5>
            <p class="card-text"><?= htmlspecialchars($r['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Deadline:</strong> <?= htmlspecialchars($r['deadline'], ENT_QUOTES, 'UTF-8') ?></p>
            <a href="apply.php?sch=<?= (int)$r['id'] ?>" class="btn btn-success me-2">Apply</a>
            <a href="index.php" class="btn btn-primary">Back</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

</body>
</html>
