<?php
session_start();
include("../inc/db.php");

// Redirect to login if admin not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

// Count statistics
$student_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));
$class_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM classes"));
$subject_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM subjects"));
$result_count = mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT student_id FROM results"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include("../inc/header.php"); ?>

<div class="container-fluid">
  <div class="row">
    <?php include("../inc/sidebar.php"); ?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h2 class="mb-4">Welcome, <?= $_SESSION['admin_username']; ?>!</h2>

      <div class="row">
        <!-- Students -->
        <div class="col-md-3">
          <div class="card bg-primary text-white mb-3">
            <div class="card-body">
              <h5>Total Students</h5>
              <h3><?= $student_count; ?></h3>
            </div>
          </div>
        </div>

        <!-- Classes -->
        <div class="col-md-3">
          <div class="card bg-success text-white mb-3">
            <div class="card-body">
              <h5>Total Classes</h5>
              <h3><?= $class_count; ?></h3>
            </div>
          </div>
        </div>

        <!-- Subjects -->
        <div class="col-md-3">
          <div class="card bg-warning text-dark mb-3">
            <div class="card-body">
              <h5>Total Subjects</h5>
              <h3><?= $subject_count; ?></h3>
            </div>
          </div>
        </div>

        <!-- Results -->
        <div class="col-md-3">
          <div class="card bg-danger text-white mb-3">
            <div class="card-body">
              <h5>Results Published</h5>
              <h3><?= $result_count; ?></h3>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

</body>
</html>
