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

// Fetch student's applications with scholarship titles
$stmt = mysqli_prepare($conn, "
    SELECT a.*, s.title 
    FROM applications a 
    JOIN scholarships s ON a.scholarship_id = s.id 
    WHERE a.student_id=? 
    ORDER BY a.applied_at DESC
");
mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Applications</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
  body {
    background: linear-gradient(135deg, #74ebd5, #ACB6E5);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .card {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    padding: 20px;
    animation: fadeIn 1s ease-in-out;
  }
  table {
    border-radius: 10px;
    overflow: hidden;
  }
  .badge {
    font-size: 0.9rem;
    padding: 6px 12px;
  }
  .btn-custom {
    border-radius: 30px;
    padding: 10px 20px;
  }
  @keyframes fadeIn {
    from {opacity:0; transform: translateY(-20px);}
    to {opacity:1; transform: translateY(0);}
  }
</style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card w-100" style="max-width: 900px;">
    <h3 class="mb-4 text-center"><i class="bi bi-list-check"></i> My Applications</h3>
    <table class="table table-hover table-striped shadow-sm">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Scholarship</th>
          <th>Status</th>
          <th>Applied At</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while($row = mysqli_fetch_assoc($res)): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <?php if($row['status']==='Approved'): ?>
                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Approved</span>
              <?php elseif($row['status']==='Rejected'): ?>
                <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Rejected</span>
              <?php else: ?>
                <span class="badge bg-secondary"><i class="bi bi-hourglass-split"></i> Pending</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['applied_at'], ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <div class="text-center">
      <a href="dashboard.php" class="btn btn-secondary btn-custom"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
  </div>
</div>
</body>
</html>
