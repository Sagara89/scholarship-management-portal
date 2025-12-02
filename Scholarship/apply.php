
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

// Get scholarship
$sch_id = (int)($_GET['sch'] ?? 0);
$sch = mysqli_query($conn, "SELECT * FROM scholarships WHERE id=$sch_id");
$sch_row = mysqli_fetch_assoc($sch);

if (!$sch_row) {
    header("Location: student_dashboard.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = (int)$_SESSION['student_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['Aadhar_Number']);
    $dob = $_POST['dob'] ?: null;
    $address = trim($_POST['address']);
    $marks = trim($_POST['marks']);

    $stmt = mysqli_prepare($conn, "INSERT INTO applications (student_id, scholarship_id, full_name, email, Aadhar_Number, dob, address, marks) VALUES (?,?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "iissssss", $user, $sch_id, $full_name, $email, $Aadhar_Number, $dob, $address, $marks);
    mysqli_stmt_execute($stmt);

    header("Location: my_applications.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Apply Scholarship</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }
  .card {
    border-radius: 20px;
    max-width: 800px;
    width: 100%;
  }
  .card-header {
    background: linear-gradient(135deg, #2575fc, #6a11cb);
    color: #fff;
    font-weight: bold;
    font-size: 1.2rem;
  }
  .btn-success, .btn-primary {
    border-radius: 25px;
    transition: 0.3s;
  }
  .btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
  }
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
  }
</style>
</head>
<body>

<div class="card shadow-lg">
  <div class="card-header text-center">
    Apply for: <?= htmlspecialchars($sch_row['title'], ENT_QUOTES, 'UTF-8') ?>
  </div>
  <div class="card-body p-4">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input name="full_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Aadhar Number</label>
        <input name="Aadhar_Number" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">DOB</label>
        <input name="dob" type="date" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Marks</label>
        <input name="marks" class="form-control">
      </div>
      <button class="btn btn-success w-100 mb-2">Submit Application</button>
      <button type="button" class="btn btn-primary w-100" onclick="window.location.href='dashboard.php'">Back</button>
    </form>
  </div>
</div>

</body>
</html>
