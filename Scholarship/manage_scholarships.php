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

$editScholarship = null;

// Add scholarship
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $title = trim($_POST['title']);
        $desc = trim($_POST['description']);
        $deadline = $_POST['deadline'] ?: null;

        $stmt = mysqli_prepare($conn, "INSERT INTO scholarships (title, description, deadline) VALUES (?,?,?)");
        mysqli_stmt_bind_param($stmt, "sss", $title, $desc, $deadline);
        mysqli_stmt_execute($stmt);

        header("Location: manage_scholarships.php");
        exit;
    }

    // Update scholarship
    if ($_POST['action'] === 'update') {
        $id = (int)$_POST['id'];
        $title = trim($_POST['title']);
        $desc = trim($_POST['description']);
        $deadline = $_POST['deadline'] ?: null;

        $stmt = mysqli_prepare($conn, "UPDATE scholarships SET title=?, description=?, deadline=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $title, $desc, $deadline, $id);
        mysqli_stmt_execute($stmt);

        header("Location: manage_scholarships.php");
        exit;
    }
}

// Delete scholarship
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM scholarships WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: manage_scholarships.php");
    exit;
}

// Load scholarship for editing
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM scholarships WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $editScholarship = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// Fetch scholarships
$res = mysqli_query($conn, "SELECT * FROM scholarships ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Scholarships</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'admin_navbar.php'; ?>

<div class="container mt-4">
  <h3>Manage Scholarships</h3>

  <!-- Add / Edit Scholarship Form -->
  <div class="card mb-3 shadow">
    <div class="card-body">
      <form method="post">
        <input type="hidden" name="action" value="<?= $editScholarship ? 'update' : 'add' ?>">
        <?php if($editScholarship): ?>
            <input type="hidden" name="id" value="<?= $editScholarship['id'] ?>">
        <?php endif; ?>
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input name="title" class="form-control" required value="<?= $editScholarship ? htmlspecialchars($editScholarship['title']) : '' ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control"><?= $editScholarship ? htmlspecialchars($editScholarship['description']) : '' ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Deadline</label>
          <input name="deadline" type="date" class="form-control" value="<?= $editScholarship ? htmlspecialchars($editScholarship['deadline']) : '' ?>">
        </div>
        <button class="btn btn-primary"><?= $editScholarship ? 'Update Scholarship' : 'Add Scholarship' ?></button>
        <?php if($editScholarship): ?>
            <a href="manage_scholarships.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
        <a href="admin_dashboard.php" class="btn btn-dark">Back</a>
      </form>
    </div>
  </div>

  <!-- Scholarships List -->
  <table class="table table-bordered shadow">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Title</th>
        <th>Deadline</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php $i=1; while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($row['deadline'], ENT_QUOTES, 'UTF-8') ?></td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="manage_scholarships.php?edit=<?= $row['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="manage_scholarships.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
