<?php
session_start();
include("../inc/db.php");

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

// Delete result
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM results WHERE id = $id");
    $msg = "Result deleted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Results</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../inc/header.php"); ?>
<div class="container-fluid">
  <div class="row">
    <?php include("../inc/sidebar.php"); ?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h3>Student Results</h3>

      <?php if (isset($msg)): ?>
        <div class="alert alert-success"><?= $msg; ?></div>
      <?php endif; ?>

      <table class="table table-bordered">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Student Name</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = "SELECT DISTINCT s.id, s.name 
                    FROM results r 
                    JOIN students s ON r.student_id = s.id 
                    ORDER BY s.name ASC";
          $results = mysqli_query($conn, $query);
          $i = 1;
          while ($row = mysqli_fetch_assoc($results)):
          ?>
            <tr>
              <td><?= $i++; ?></td>
              <td><?= htmlspecialchars($row['name']); ?></td>
              <td>
                <a href="edit-result.php?student_id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">View & Edit Results</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </main>
  </div>
</div>
</body>
</html>
