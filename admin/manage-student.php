<?php
session_start();
include("../inc/db.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$error = "";

/* =========================
   DELETE STUDENT
========================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $img = mysqli_fetch_assoc(mysqli_query($conn, "SELECT profile_pic FROM students WHERE id=$id"));
    if (!empty($img['profile_pic'])) {
        $path = "../assets/images/pic/" . $img['profile_pic'];
        if (file_exists($path)) unlink($path);
    }

    mysqli_query($conn, "DELETE FROM student_class_history WHERE student_id=$id");
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");

    header("Location: manage-student.php");
    exit();
}

/* =========================
   UPDATE STUDENT
========================= */
if (isset($_POST['update'])) {

    $id       = intval($_POST['student_id']);
    $roll_no  = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $class_id = intval($_POST['class_id']);
    $gender   = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob      = $_POST['dob'];

    $previous_classes = $_POST['previous_class'] ?? [];
    $prev_year = mysqli_real_escape_string($conn, $_POST['prev_year']);

    $check = mysqli_query($conn, "SELECT id FROM students WHERE roll_no='$roll_no' AND id != $id");
    if (mysqli_num_rows($check) > 0) {
        $error = "Roll number already exists.";
    } else {

        $photo_sql = "";
        if (!empty($_FILES['profile_pic']['name'])) {

            $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT profile_pic FROM students WHERE id=$id"));
            if (!empty($old['profile_pic'])) {
                $old_path = "../assets/images/pic/" . $old['profile_pic'];
                if (file_exists($old_path)) unlink($old_path);
            }

            $ext = strtolower(pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png'])) {
                $new_name = time() . "_" . $_FILES['profile_pic']['name'];
                move_uploaded_file($_FILES['profile_pic']['tmp_name'], "../assets/images/pic/$new_name");
                $photo_sql = ", profile_pic='$new_name'";
            }
        }

        mysqli_query($conn, "
            UPDATE students SET
            roll_no='$roll_no',
            name='$name',
            class_id=$class_id,
            gender='$gender',
            dob='$dob'
            $photo_sql
            WHERE id=$id
        ");

        mysqli_query($conn, "DELETE FROM student_class_history WHERE student_id=$id");
        if (!empty($previous_classes) && !empty($prev_year)) {
            foreach ($previous_classes as $pc) {
                $pc = intval($pc);
                mysqli_query($conn, "
                    INSERT INTO student_class_history (student_id, class_id, academic_year)
                    VALUES ($id, $pc, '$prev_year')
                ");
            }
        }

        header("Location: manage-student.php");
        exit();
    }
}

/* =========================
   FILTERS
========================= */
$class_filter = intval($_GET['class_id'] ?? 0);
$year_filter  = mysqli_real_escape_string($conn, $_GET['academic_year'] ?? "");

/* =========================
   WHERE CLAUSE
========================= */
$where = "WHERE 1";

if ($class_filter > 0) {
    $where .= " AND students.class_id = $class_filter";
}

if (!empty($year_filter)) {
    $where .= " AND EXISTS (
        SELECT 1 FROM student_class_history sch
        WHERE sch.student_id = students.id
        AND sch.academic_year = '$year_filter'
    )";
}

/* =========================
   PAGINATION (LIMIT 5)
========================= */
$limit = 5;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$total_students = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students $where")
)['total'];

$total_pages = ceil($total_students / $limit);

/* =========================
   FETCH STUDENTS
========================= */
$result = mysqli_query($conn, "
    SELECT students.*, classes.class_name
    FROM students
    JOIN classes ON students.class_id = classes.id
    $where
    ORDER BY students.id DESC
    LIMIT $limit OFFSET $offset
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("../inc/header.php"); ?>
<div class="container-fluid">
<div class="row">
<?php include("../inc/sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

<h3>Manage Students</h3>

<?php if (!empty($error)): ?>
<div class="alert alert-danger"><?= $error; ?></div>
<?php endif; ?>

<!-- ================= FILTER ================= -->
<form method="GET" class="row g-2 mb-3">
<div class="col-md-4">
<select name="class_id" class="form-select">
<option value="">All Classes</option>
<?php
$c = mysqli_query($conn, "SELECT * FROM classes");
while ($cl = mysqli_fetch_assoc($c)) {
    $sel = ($class_filter == $cl['id']) ? 'selected' : '';
    echo "<option value='{$cl['id']}' $sel>{$cl['class_name']}</option>";
}
?>
</select>
</div>

<div class="col-md-4">
<input type="text" name="academic_year" value="<?= htmlspecialchars($year_filter); ?>"
       class="form-control" placeholder="Batch Year (Optional)">
</div>

<div class="col-md-4">
<button class="btn btn-primary">Filter</button>
<a href="manage-student.php" class="btn btn-secondary">Reset</a>
</div>
</form>

<table class="table table-bordered table-striped align-middle">
<thead>
<tr>
<th>#</th>
<th>Photo</th>
<th>Roll No</th>
<th>Name</th>
<th>Class</th>
<th>Prev Class</th>
<th>Year</th>
<th>Gender</th>
<th>DOB</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$i = $offset + 1;
while ($row = mysqli_fetch_assoc($result)):

$history = mysqli_query($conn, "
    SELECT class_id, academic_year
    FROM student_class_history
    WHERE student_id={$row['id']}
");

$prev_classes = [];
$prev_year = "";
while ($h = mysqli_fetch_assoc($history)) {
    $prev_classes[] = $h['class_id'];
    $prev_year = $h['academic_year'];
}
?>
<tr>
<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="student_id" value="<?= $row['id']; ?>">

<td><?= $i++; ?></td>

<td>
<img src="../assets/images/pic/<?= $row['profile_pic'] ?: 'default.png'; ?>"
     width="60" height="60" class="rounded-3 mb-1"><br>
<input type="file" name="profile_pic" class="form-control form-control-sm">
</td>

<td><input name="roll_no" value="<?= $row['roll_no']; ?>" class="form-control"></td>
<td><input name="name" value="<?= $row['name']; ?>" class="form-control"></td>

<td>
<select name="class_id" class="form-select">
<?php
$c = mysqli_query($conn, "SELECT * FROM classes");
while ($cl = mysqli_fetch_assoc($c)) {
    echo "<option value='{$cl['id']}' ".($cl['id']==$row['class_id']?'selected':'').">
          {$cl['class_name']}</option>";
}
?>
</select>
</td>

<td>
<select name="previous_class[]" multiple class="form-select">
<?php
$c = mysqli_query($conn, "SELECT * FROM classes");
while ($cl = mysqli_fetch_assoc($c)) {
    echo "<option value='{$cl['id']}' ".(in_array($cl['id'],$prev_classes)?'selected':'').">
          {$cl['class_name']}</option>";
}
?>
</select>
</td>

<td><input name="prev_year" value="<?= $prev_year; ?>" class="form-control"></td>

<td>
<select name="gender" class="form-select">
<option <?= $row['gender']=='Male'?'selected':''; ?>>Male</option>
<option <?= $row['gender']=='Female'?'selected':''; ?>>Female</option>
<option <?= $row['gender']=='Other'?'selected':''; ?>>Other</option>
</select>
</td>

<td><input type="date" name="dob" value="<?= $row['dob']; ?>" class="form-control"></td>

<td>
<button name="update" class="btn btn-sm btn-success">Update</button>
<a href="?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger"
onclick="return confirm('Delete student?')">Delete</a>
</td>
</form>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<!-- ================= PAGINATION ================= -->
<nav>
<ul class="pagination">
<?php for ($p=1; $p<=$total_pages; $p++): ?>
<li class="page-item <?= $p==$page?'active':''; ?>">
<a class="page-link"
href="?page=<?= $p ?>&class_id=<?= $class_filter ?>&academic_year=<?= urlencode($year_filter); ?>">
<?= $p ?>
</a>
</li>
<?php endfor; ?>
</ul>
</nav>

</main>
</div>
</div>
</body>
</html>
