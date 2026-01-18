<?php
session_start();
include("../inc/db.php");

// Redirect if admin not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username already exists
    $check = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "<div class='alert alert-warning'>Username already exists!</div>";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO admins (username, password) VALUES ('$username', '$password')");
        $msg = $insert ? "<div class='alert alert-success'>Admin registered successfully!</div>" 
                       : "<div class='alert alert-danger'>Failed to register admin.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../inc/header.php"); ?>
<div class="container-fluid">
  <div class="row">
    <?php include("../inc/sidebar.php"); ?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h3 class="mb-4">📝 Register Admin / Teacher</h3>

      <?php if ($msg): ?>
        <?= $msg ?>
      <?php endif; ?>

      <form method="POST" class="w-50">
        <div class="mb-3">
          <label for="username" class="form-label">👤 Username</label>
          <input type="text" name="username" id="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">🔒 Password</label>
          <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Register</button>
      </form>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
