<?php
session_start();
include("../inc/db.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$student_id = intval($_GET['student_id'] ?? 0);
$selected_exam = strtolower(trim($_GET['exam_type'] ?? ''));
$selected_class = intval($_GET['class_id'] ?? 0);
$selected_full_mark = intval($_GET['full_mark'] ?? 0);

$msg = "";

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {

    $result_id = intval($_POST['result_id']);
    $marks = floatval($_POST['marks']);
    $exam_type = strtolower(trim($_POST['exam_type']));
    $full_mark = intval($_POST['full_mark']);

    if ($marks > $full_mark) {
        $msg = "❌ Marks cannot exceed full mark.";
    } else {
        mysqli_query($conn, "
            UPDATE results 
            SET marks=$marks,
                exam_type='$exam_type',
                full_mark=$full_mark
            WHERE id=$result_id
        ");
        $msg = "✅ Result updated successfully.";
    }
}

/* ================= DELETE ================= */
if (isset($_POST['delete'])) {
    $result_id = intval($_POST['result_id']);
    mysqli_query($conn, "DELETE FROM results WHERE id=$result_id");
    $msg = "🗑 Result deleted successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<?php include("../inc/header.php"); ?>
<div class="container-fluid">
<div class="row">
<?php include("../inc/sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

<h3>Edit Results</h3>

<!-- ================= FILTER FORM ================= -->
<form method="GET" class="row g-2 mb-3">

<input type="hidden" name="student_id" value="<?= $student_id ?>">

<div class="col-md-3">
<label class="form-label">Class</label>
<select name="class_id" class="form-select" onchange="this.form.submit()">
<option value="">All</option>
<?php
$class_q = mysqli_query($conn, "
    SELECT DISTINCT c.id, c.class_name
    FROM results r
    JOIN subjects s ON r.subject_id=s.id
    JOIN classes c ON s.class_id=c.id
    WHERE r.student_id=$student_id
");
while ($c = mysqli_fetch_assoc($class_q)) {
    $sel = ($selected_class == $c['id']) ? 'selected' : '';
    echo "<option value='{$c['id']}' $sel>{$c['class_name']}</option>";
}
?>
</select>
</div>

<div class="col-md-3">
<label class="form-label">Exam Type</label>
<select name="exam_type" class="form-select" onchange="this.form.submit()">
<option value="">All</option>
<option value="quarterly" <?= $selected_exam=='quarterly'?'selected':'' ?>>Quarterly</option>
<option value="mid" <?= $selected_exam=='mid'?'selected':'' ?>>Mid</option>
<option value="annual" <?= $selected_exam=='annual'?'selected':'' ?>>Annual</option>
</select>
</div>

<div class="col-md-3">
<label class="form-label">Full Mark</label>
<select name="full_mark" class="form-select" onchange="this.form.submit()">
<option value="">All</option>
<?php foreach ([50,100,200] as $fm): ?>
<option value="<?= $fm ?>" <?= $selected_full_mark==$fm?'selected':'' ?>><?= $fm ?></option>
<?php endforeach; ?>
</select>
</div>
</form>

<?php if ($msg): ?>
<div class="alert alert-info"><?= $msg ?></div>
<?php endif; ?>

<!-- ================= RESULTS TABLE ================= -->
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Class</th>
<th>Subject</th>
<th>Marks</th>
<th>Exam</th>
<th>Full</th>
<th>Date</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php
$where = ["r.student_id=$student_id"];

if ($selected_exam !== '') {
    $where[] = "LOWER(r.exam_type)='$selected_exam'";
}
if ($selected_class) {
    $where[] = "s.class_id=$selected_class";
}
if ($selected_full_mark) {
    $where[] = "CAST(r.full_mark AS UNSIGNED)=$selected_full_mark";
}

$whereSQL = "WHERE " . implode(" AND ", $where);

$q = "
SELECT r.*, s.subject_name, c.class_name
FROM results r
JOIN subjects s ON r.subject_id=s.id
JOIN classes c ON s.class_id=c.id
$whereSQL
ORDER BY c.class_name, s.subject_name
";

$res = mysqli_query($conn, $q);

while ($row = mysqli_fetch_assoc($res)):
?>
<tr>
<form method="POST">
<input type="hidden" name="result_id" value="<?= $row['id'] ?>">

<td><?= $row['class_name'] ?></td>
<td><?= $row['subject_name'] ?></td>

<td width="100">
<input type="number" name="marks" value="<?= $row['marks'] ?>" class="form-control" step="0.01">
</td>

<td width="120">
<select name="exam_type" class="form-select">
<option value="quarterly" <?= $row['exam_type']=='quarterly'?'selected':'' ?>>Quarterly</option>
<option value="mid" <?= $row['exam_type']=='mid'?'selected':'' ?>>Mid</option>
<option value="annual" <?= $row['exam_type']=='annual'?'selected':'' ?>>Annual</option>
</select>
</td>

<td width="90">
<select name="full_mark" class="form-select">
<?php foreach ([50,100,200] as $fm): ?>
<option value="<?= $fm ?>" <?= $row['full_mark']==$fm?'selected':'' ?>><?= $fm ?></option>
<?php endforeach; ?>
</select>
</td>

<td><?= date("d-m-Y", strtotime($row['exam_date'])) ?></td>

<td>
<button name="update" class="btn btn-success btn-sm">Update</button>
<button name="delete" class="btn btn-danger btn-sm"
onclick="return confirm('Delete this result?')">Delete</button>
</td>
</form>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</main>
</div>
</div>
</body>
</html>
