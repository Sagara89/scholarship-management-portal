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

// Handle approve/reject actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'] === 'approve' ? 'Approved' : 'Rejected';

    $stmt = mysqli_prepare($conn, "UPDATE applications SET status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $action, $id);
    mysqli_stmt_execute($stmt);

    header("Location: approvals.php");
    exit;
}

// Fetch all applications with student and scholarship info
$res = mysqli_query($conn, "
    SELECT a.*, s.title AS scholarship_name, st.full_name AS student_name, st.email
    FROM applications a
    JOIN scholarships s ON a.scholarship_id = s.id
    JOIN students st ON a.student_id = st.id
    ORDER BY a.applied_at DESC
");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Application Approvals</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
    body { background-color: #f8f9fa; }
    .card { border-radius: 12px; }
    .table-hover tbody tr:hover { background-color: #f1f1f1; }
</style>
</head>
<body>
<?php include 'admin_navbar.php'; ?>

<div class="container mt-4">
  <div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Applications</h4>
      <input type="text" id="searchBox" class="form-control form-control-sm w-25" placeholder="Search...">
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Student</th>
              <th>Scholarship</th>
              <th>Marks</th>
              <th>Status</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody id="appTable">
            <?php $i=1; while($row = mysqli_fetch_assoc($res)): ?>
              <tr>
                <td><?= $i++ ?></td>
                <td>
                  <strong><?= htmlspecialchars($row['student_name'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                  <small class="text-muted"><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></small>
                </td>
                <td><?= htmlspecialchars($row['scholarship_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['marks'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                  <?php if($row['status']==='Approved'): ?>
                    <span class="badge bg-success"><i class="fa fa-check-circle"></i> Approved</span>
                  <?php elseif($row['status']==='Rejected'): ?>
                    <span class="badge bg-danger"><i class="fa fa-times-circle"></i> Rejected</span>
                  <?php else: ?>
                    <span class="badge bg-secondary"><i class="fa fa-clock"></i> Pending</span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <a class="btn btn-sm btn-success" href="approvals.php?action=approve&id=<?= (int)$row['id'] ?>"><i class="fa fa-check"></i></a>
                  <a class="btn btn-sm btn-danger" href="approvals.php?action=reject&id=<?= (int)$row['id'] ?>"><i class="fa fa-times"></i></a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <a href="admin_dashboard.php" class="btn btn-secondary mt-3"><i class="fa fa-arrow-left"></i> Back</a>
</div>

<script>
  // Simple search filter
  document.getElementById('searchBox').addEventListener('keyup', function(){
    let value = this.value.toLowerCase();
    document.querySelectorAll('#appTable tr').forEach(function(row){
      row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
  });
</script>
</body>
</html>
