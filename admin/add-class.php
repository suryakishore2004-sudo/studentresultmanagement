<?php
session_start();
include("../inc/db.php");

/* Redirect if not logged in */
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

/* Handle form submit */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = mysqli_real_escape_string($conn, $_POST['class_name']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);

    $class_code = strtoupper(substr($class_name, 0, 3)) . "-" .
                  strtoupper(substr($section, 0, 3)) . "-" .
                  rand(100, 999);

    $check = mysqli_query($conn,
        "SELECT * FROM classes WHERE class_name='$class_name' AND section='$section'"
    );

    if (mysqli_num_rows($check) > 0) {
        $error = "Class with this section already exists!";
    } else {
        if (mysqli_query($conn,
            "INSERT INTO classes (class_name, section, class_code)
             VALUES ('$class_name', '$section', '$class_code')"
        )) {
            $success = "Class added successfully!";
        } else {
            $error = "Error adding class.";
        }
    }
}

/* Pagination */
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$total_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM classes");
$total_data = mysqli_fetch_assoc($total_res);
$total_pages = ceil($total_data['total'] / $limit);

$result = mysqli_query($conn,
    "SELECT * FROM classes ORDER BY id DESC LIMIT $start, $limit"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Class</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* -------- Layout Centering -------- */
.content-wrapper {
  max-width: 1100px;
  margin: auto;
}

/* -------- Responsive Tweaks -------- */
@media (max-width: 768px) {
  h3 {
    font-size: 1.4rem;
  }

  table th,
  table td {
    white-space: nowrap;
    font-size: 14px;
  }
}
</style>
</head>

<body>

<?php include("../inc/header.php"); ?>

<div class="container-fluid">
  <div class="row">

    <?php include("../inc/sidebar.php"); ?>

    <!-- Main Content -->
    <main class="col-12 col-md-9 col-lg-10 px-3 px-md-4 mt-4">

      <!-- CENTER WRAPPER -->
      <div class="content-wrapper">

        <h3 class="text-center mb-3">Add New Class</h3>

        <?php if (isset($success)): ?>
          <div class="alert alert-success"><?= $success ?></div>
        <?php elseif (isset($error)): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <!-- Add Class Form -->
        <form method="POST" class="mx-auto">
          <div class="row justify-content-center">
            <div class="col-12 col-md-6 mb-3">
              <label class="form-label">Class Name</label>
              <input type="text" name="class_name" class="form-control"
                     placeholder="e.g., 12th, 10th" required>
            </div>

            <div class="col-12 col-md-6 mb-3">
              <label class="form-label">Section / Group</label>
              <input type="text" name="section" class="form-control"
                     placeholder="e.g., A, Bio-Maths, CS" required>
            </div>
          </div>

          <div class="text-center">
            <button class="btn btn-primary px-4">Add Class</button>
          </div>
        </form>

        <hr class="my-4">

        <!-- Class List -->
        <h5 class="text-center mb-3">Existing Classes</h5>

        <div class="table-responsive mx-auto">
          <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Class Name</th>
                <th>Section</th>
                <th>Class Code</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = $start + 1;
              while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$i}</td>
                        <td>{$row['class_name']}</td>
                        <td>{$row['section']}</td>
                        <td>{$row['class_code']}</td>
                      </tr>";
                $i++;
              }
              ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <nav class="mt-3">
          <ul class="pagination justify-content-center flex-wrap">
            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
              <li class="page-item <?= ($p == $page) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>

      </div>
      <!-- END CENTER WRAPPER -->

    </main>
  </div>
</div>

</body>
</html>
