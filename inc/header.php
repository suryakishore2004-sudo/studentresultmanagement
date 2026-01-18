<?php
// Make sure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!-- header.php – Admin Header -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>

    <div class="d-flex">
      <span class="navbar-text text-light me-3">
        👤 Logged in as: <strong><?php echo $_SESSION['admin_username']; ?></strong>
      </span>
      <a class="btn btn-sm btn-outline-light" href="../logout.php">Logout</a>
    </div>
  </div>
</nav>
