<?php
session_start();
include "config.php";

// Session check
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
  body {
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('images (2).jpeg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .navbar {
    box-shadow: 0 4px 15px rgba(0,0,0,0.5);
  }
  .card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    color: #fff;
    transition: all 0.3s ease;
    border: none;
    min-height: 250px;
  }
  .card:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
  }
  .card i {
    color: #ffc107;
    text-shadow: 0 2px 10px rgba(0,0,0,0.6);
  }
  h5 {
    font-weight: bold;
    margin-bottom: 10px;
  }
  p {
    font-size: 0.95rem;
  }
  .btn {
    border-radius: 30px;
    font-size: 0.9rem;
    padding: 8px 20px;
  }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="manage_scholarships.php"><i class="bi bi-file-earmark-plus"></i> Scholarships</a></li>
        <li class="nav-item"><a class="nav-link" href="approvals.php"><i class="bi bi-check2-circle"></i> Applications</a></li>
        <li class="nav-item"><a class="nav-link" href="students.php"><i class="bi bi-people"></i> Students</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="admin_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Dashboard Cards -->
<div class="container mt-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card text-center p-4 rounded-4 shadow-lg">
        <i class="bi bi-file-earmark-plus fs-1 mb-3"></i>
        <h5>Add Scholarships</h5>
        <p>Create and publish a new scholarship.</p>
        <a href="manage_scholarships.php" class="btn btn-primary">Go</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-center p-4 rounded-4 shadow-lg">
        <i class="bi bi-check2-circle fs-1 mb-3"></i>
        <h5>Manage Applications</h5>
        <p>Approve or reject student applications.</p>
        <a href="approvals.php" class="btn btn-success">Go</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-center p-4 rounded-4 shadow-lg">
        <i class="bi bi-people fs-1 mb-3"></i>
        <h5>Students</h5>
        <p>View student details and info.</p>
        <a href="students.php" class="btn btn-warning">Go</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
