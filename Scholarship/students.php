<?php
// Start session safely
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require 'config.php';

// Redirect if admin not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Fetch students
$res = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'admin_navbar.php'; ?>

<div class="container mt-4">
  <h3>Registered Students</h3>
  <table class="table table-bordered shadow">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Plain Password</th>
        <th>Aadhar Number</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1;
      while ($row = mysqli_fetch_assoc($res)):
      ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($row['plain_password'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($row['Aadhar Number'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
  <button class="btn btn-primary" onclick="window.location.href='admin_dashboard.php'">back</button>

</div>
</body>
</html>
