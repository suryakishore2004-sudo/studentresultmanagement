<?php
session_start();
include("../inc/db.php");

// Redirect if admin not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $class_id = intval($_POST['class_id']);

    $check = mysqli_query($conn, "SELECT * FROM subjects WHERE subject_name='$subject_name' AND class_id='$class_id'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Subject already exists for this class.";
    } else {
        $query = "INSERT INTO subjects (subject_name, class_id) VALUES ('$subject_name', '$class_id')";
        if (mysqli_query($conn, $query)) {
            $success = "Subject added successfully.";
        } else {
            $error = "Error adding subject.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Subject</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../inc/header.php"); ?>
<div class="container-fluid">
  <div class="row">
    <?php include("../inc/sidebar.php"); ?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h3>Add New Subject</h3>

      <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
      <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

      <form method="POST" class="w-50">
        <div class="mb-3">
          <label class="form-label">Subject Name</label>
          <input type="text" name="subject_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Class</label>
          <select name="class_id" class="form-select" required>
            <option value="">-- Select Class --</option>
            <?php
            $classes = mysqli_query($conn, "SELECT * FROM classes");
            while ($row = mysqli_fetch_assoc($classes)) {
                echo "<option value='{$row['id']}'>{$row['class_name']}</option>";
            }
            ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Subject</button>
      </form>
    </main>
  </div>
</div>

</body>
</html>
