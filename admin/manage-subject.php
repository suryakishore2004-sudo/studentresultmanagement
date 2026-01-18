<?php
session_start();
include("../inc/db.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

// Delete subject
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM subjects WHERE id=$id");
    header("Location: manage-subject.php?class_id=" . $_GET['class_id']);
    exit();
}

// Update subject
if (isset($_POST['update'])) {
    $id = intval($_POST['subject_id']);
    $subject_name = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $class_id = intval($_POST['class_id']);

    mysqli_query($conn, "UPDATE subjects SET subject_name='$subject_name' WHERE id=$id");
    header("Location: manage-subject.php?class_id=" . $class_id);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Subjects</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .fixed-height-box {
      height: 500px;
      overflow-y: auto;
      border: 1px solid #ddd;
      padding: 10px;
      background: #f8f9fa;
    }
  </style>
</head>
<body>

<?php include("../inc/header.php"); ?>
<div class="container-fluid">
  <div class="row">
    <?php include("../inc/sidebar.php"); ?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
      <h3>Manage Subjects</h3>

      <div class="row">
        <!-- Left Column: Class List -->
        <div class="col-md-4">
          <h5>Class List</h5>
          <div class="fixed-height-box">
            <table class="table table-bordered table-sm mb-0">
              <thead>
                <tr><th>Class Name</th></tr>
              </thead>
              <tbody>
                <?php
                $classes = mysqli_query($conn, "SELECT * FROM classes");
                while ($class = mysqli_fetch_assoc($classes)) {
                    echo "<tr><td><a href='?class_id={$class['id']}' class='btn btn-outline-primary w-100 mb-1'>" .
                         "{$class['class_name']}</a></td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Right Column: Subjects of Selected Class -->
        <div class="col-md-8">
          <?php if (isset($_GET['class_id'])): 
            $class_id = intval($_GET['class_id']);
            $class_query = mysqli_query($conn, "SELECT class_name FROM classes WHERE id=$class_id");
            $class_row = mysqli_fetch_assoc($class_query);
          ?>
            <h5>Subjects for Class: <?= htmlspecialchars($class_row['class_name']) ?></h5>
            <div class="fixed-height-box">
              <table class="table table-bordered table-sm">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $subjects = mysqli_query($conn, "SELECT * FROM subjects WHERE class_id=$class_id ORDER BY id DESC");
                $i = 1;
                while ($subject = mysqli_fetch_assoc($subjects)):
                ?>
                  <tr>
                    <form method="POST">
                      <input type="hidden" name="subject_id" value="<?= $subject['id']; ?>">
                      <input type="hidden" name="class_id" value="<?= $class_id; ?>">
                      <td><?= $i++; ?></td>
                      <td><input type="text" name="subject_name" class="form-control form-control-sm" value="<?= htmlspecialchars($subject['subject_name']); ?>" required></td>
                      <td>
                        <button type="submit" name="update" class="btn btn-sm btn-success">Update</button>
                        <a href="?delete=<?= $subject['id']; ?>&class_id=<?= $class_id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this subject?');">Delete</a>
                      </td>
                    </form>
                  </tr>
                <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p>Select a class to view its subjects.</p>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </div>
</div>

</body>
</html>
