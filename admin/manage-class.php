<?php
session_start();
include("../inc/db.php");

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

// Delete class
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM classes WHERE id=$id");
    header("Location: manage-class.php");
    exit();
}

// Update class
if (isset($_POST['update'])) {
    $id = intval($_POST['class_id']);
    $class_name = mysqli_real_escape_string($conn, $_POST['class_name']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);
    mysqli_query($conn, "UPDATE classes SET class_name='$class_name', section='$section' WHERE id=$id");
    header("Location: manage-class.php?page=" . $_GET['page']);
    exit();
}

// --- Pagination Logic ---
$limit = 10; // Rows per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Count total records
$total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM classes");
$total_row = mysqli_fetch_assoc($total_result);
$total_pages = ceil($total_row['total'] / $limit);

// Fetch paginated results
$result = mysqli_query($conn, "SELECT * FROM classes ORDER BY id ASC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Classes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .table-responsive {
      overflow-x: auto;
    }
    .pagination li a {
      padding: 6px 12px;
    }
  </style>
</head>
<body>

<?php include("../inc/header.php"); ?>
<div class="container-fluid">
  <div class="row">
    <?php include("../inc/sidebar.php"); ?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h3 class="mb-4">Manage Classes</h3>

      <div class="table-responsive">
        <table class="table table-bordered">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Class Name</th>
              <th>Section</th>
              <th>Class Code</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = $offset + 1;
            while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
              <td><?= $i++; ?></td>
              <td>
                <form method="POST" class="d-flex flex-wrap gap-2">
                  <input type="hidden" name="class_id" value="<?= $row['id']; ?>">
                  <input type="text" name="class_name" value="<?= htmlspecialchars($row['class_name']); ?>" class="form-control form-control-sm" required>
              </td>
              <td>
                  <input type="text" name="section" value="<?= htmlspecialchars($row['section']); ?>" class="form-control form-control-sm" required>
              </td>
              <td>
                  <input type="text" value="<?= htmlspecialchars($row['class_code']); ?>" class="form-control form-control-sm" readonly>
              </td>
              <td>
                  <button type="submit" name="update" class="btn btn-sm btn-primary">Update</button>
                  <a href="manage-class.php?delete=<?= $row['id']; ?>&page=<?= $page ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this class?');">Delete</a>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <nav>
        <ul class="pagination justify-content-center">
          <?php if ($page > 1): ?>
            <li class="page-item">
              <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
            </li>
          <?php endif; ?>

          <?php for ($p = 1; $p <= $total_pages; $p++): ?>
            <li class="page-item <?= ($p == $page) ? 'active' : '' ?>">
              <a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a>
            </li>
          <?php endfor; ?>

          <?php if ($page < $total_pages): ?>
            <li class="page-item">
              <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
            </li>
          <?php endif; ?>
        </ul>
      </nav>

    </main>
  </div>
</div>

</body>
</html>
