<?php
session_start();
include("../inc/db.php");

// Redirect to login if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$msg = "";

// Delete logic
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM admins WHERE id = $id");
    $msg = $del ? "<div class='alert alert-success'>Admin deleted successfully.</div>" 
                : "<div class='alert alert-danger'>Failed to delete admin.</div>";
}

// Fetch all admins
$admins = mysqli_query($conn, "SELECT * FROM admins ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Admins</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../inc/header.php"); ?>
<div class="container-fluid">
  <div class="row">
    <?php include("../inc/sidebar.php"); ?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h3 class="mb-4">🛠️ Manage Registered Admins</h3>

      <?= $msg ?>

      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Username</th>
            <th>Password (Hashed)</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($admins) > 0): ?>
            <?php $i = 1; while ($row = mysqli_fetch_assoc($admins)): ?>
              <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td style="font-size: 12px;"><?= $row['password'] ?></td>
                <td>
                  <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                     onclick="return confirm('Are you sure you want to delete this admin?')">🗑️ Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="4" class="text-center">No admins found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>

      <a href="register.php" class="btn btn-primary">➕ Add New Admin</a>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
