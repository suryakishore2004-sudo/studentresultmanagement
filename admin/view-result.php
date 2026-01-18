<?php
session_start();
include("../inc/db.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$studentData = [];
$results = [];
$error = "";

if (isset($_POST['search'])) {
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $roll_no    = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $exam_type  = mysqli_real_escape_string($conn, $_POST['exam_type']);
    $class_id   = intval($_POST['class_id']);

    // Fetch student
    $studentQuery = mysqli_query($conn, "
        SELECT * FROM students 
        WHERE name='$name' AND roll_no='$roll_no'
    ");

    if (mysqli_num_rows($studentQuery) > 0) {
        $studentData = mysqli_fetch_assoc($studentQuery);
        $student_id = $studentData['id'];

        // Fetch results
        $results = mysqli_query($conn, "
            SELECT 
                s.subject_name,
                r.marks,
                c.class_name
            FROM results r
            JOIN subjects s ON r.subject_id = s.id
            JOIN classes c ON s.class_id = c.id
            WHERE r.student_id = $student_id
              AND r.exam_type = '$exam_type'
              AND s.class_id = $class_id
        ");
    } else {
        $error = "No student found with the provided name and roll number.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Student Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include("../inc/header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../inc/sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

<h3>View Student Result</h3>

<?php if (!empty($error)): ?>
<div class="alert alert-danger"><?= $error; ?></div>
<?php endif; ?>

<!-- SEARCH FORM -->
<form method="POST" class="row g-3 mb-4">

<div class="col-md-3">
<label class="form-label">Student Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-3">
<label class="form-label">Roll Number</label>
<input type="text" name="roll_no" class="form-control" required>
</div>

<div class="col-md-3">
<label class="form-label">Select Class</label>
<select name="class_id" class="form-select" required>
<option value="">-- Select Class --</option>
<?php
$classes = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name");
while ($c = mysqli_fetch_assoc($classes)) {
    echo "<option value='{$c['id']}'>{$c['class_name']}</option>";
}
?>
</select>
</div>

<div class="col-md-3">
<label class="form-label">Select Exam Type</label>
<select name="exam_type" class="form-select" required>
<option value="">-- Select --</option>
<option value="Quarterly">Quarterly</option>
<option value="Mid">Mid</option>
<option value="Annual">Annual</option>
</select>
</div>

<div class="col-md-12 text-end">
<button type="submit" name="search" class="btn btn-primary">Search Result</button>
</div>
</form>

<!-- RESULT CARD -->
<?php if (!empty($studentData)): ?>
<div class="card shadow-sm">
<div class="card-header d-flex align-items-center">

<img src="../assets/images/pic/<?= !empty($studentData['profile_pic']) ? $studentData['profile_pic'] : 'default.png'; ?>"
     width="70" height="70" class="rounded-circle me-3 border">

<div>
<strong>Name:</strong> <?= htmlspecialchars($studentData['name']); ?><br>
<strong>Roll No:</strong> <?= htmlspecialchars($studentData['roll_no']); ?><br>
<strong>Gender:</strong> <?= htmlspecialchars($studentData['gender']); ?>
</div>

</div>

<div class="card-body">

<?php if (mysqli_num_rows($results) > 0): ?>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Class</th>
<th>Subject</th>
<th>Marks</th>
</tr>
</thead>

<tbody>
<?php
$i = 1;
$total = 0;
$count = 0;
while ($row = mysqli_fetch_assoc($results)):
    $total += $row['marks'];
    $count++;
?>
<tr>
<td><?= $i++; ?></td>
<td><?= htmlspecialchars($row['class_name']); ?></td>
<td><?= htmlspecialchars($row['subject_name']); ?></td>
<td><?= htmlspecialchars($row['marks']); ?></td>
</tr>
<?php endwhile; ?>
</tbody>

<tfoot>
<tr>
<th colspan="3" class="text-end">Total Marks</th>
<th><?= $total; ?></th>
</tr>
<tr>
<th colspan="3" class="text-end">Average</th>
<th><?= round($total / $count, 2); ?></th>
</tr>
</tfoot>
</table>

<?php else: ?>
<div class="alert alert-warning">
No results found for the selected class and exam type.
</div>
<?php endif; ?>

</div>
</div>
<?php endif; ?>

</main>
</div>
</div>

</body>
</html>
