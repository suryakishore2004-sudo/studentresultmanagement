<?php
session_start();
include("inc/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $roll_no   = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $dob       = mysqli_real_escape_string($conn, $_POST['dob']);
    $exam_type = mysqli_real_escape_string($conn, $_POST['exam_type']);
    $class_id  = intval($_POST['class_id']);

    /* ===== STUDENT CHECK ===== */
    $student_q = "
        SELECT id, name, roll_no, profile_pic, gender, dob
        FROM students 
        WHERE roll_no='$roll_no' AND dob='$dob'
        LIMIT 1
    ";
    $student_r = mysqli_query($conn, $student_q);

    if (mysqli_num_rows($student_r) != 1) {
        $_SESSION['error'] = "Invalid Roll Number or Date of Birth!";
        header("Location: index.php");
        exit();
    }

    $student = mysqli_fetch_assoc($student_r);
    $student_id = $student['id'];

    /* ===== CLASS ===== */
    $class_r = mysqli_query($conn, "
        SELECT class_name 
        FROM classes 
        WHERE id=$class_id
        LIMIT 1
    ");
    $class = mysqli_fetch_assoc($class_r);

    /* ===== RESULTS ===== */
    $marks_q = "
        SELECT s.subject_name, r.marks, r.full_mark
        FROM results r
        JOIN subjects s ON r.subject_id = s.id
        WHERE r.student_id = $student_id
          AND r.exam_type = '$exam_type'
          AND s.class_id = $class_id
        ORDER BY s.subject_name
    ";
    $marks_r = mysqli_query($conn, $marks_q);

} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.profile-box {
    width: 120px;
    height: 120px;
    border-radius: 12px;   /* ✅ Rounded Box */
    object-fit: cover;
}
</style>
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card shadow p-4">

<h3 class="text-center mb-4">
    Student Result (<?= ucfirst(htmlspecialchars($exam_type)) ?>)
</h3>

<!-- STUDENT DETAILS BOX -->
<div class="border rounded p-3 mb-4">
<div class="row align-items-center">

<div class="col-md-3 text-center">
<img src="assets/images/pic/<?= !empty($student['profile_pic']) ? $student['profile_pic'] : 'default.png'; ?>"
     class="profile-box border shadow-sm"
     alt="Student Photo">
</div>

<div class="col-md-9">
<div class="row mb-2">
    <div class="col-md-6"><strong>Name:</strong> <?= htmlspecialchars($student['name']) ?></div>
    <div class="col-md-6"><strong>Roll No:</strong> <?= htmlspecialchars($student['roll_no']) ?></div>
</div>

<div class="row mb-2">
    <div class="col-md-6"><strong>Class:</strong> <?= htmlspecialchars($class['class_name']) ?></div>
    <div class="col-md-6"><strong>Gender:</strong> <?= htmlspecialchars($student['gender']) ?></div>
</div>

<div class="row">
    <div class="col-md-6"><strong>Date of Birth:</strong> <?= htmlspecialchars($student['dob']) ?></div>
    <div class="col-md-6"><strong>Exam:</strong> <?= ucfirst(htmlspecialchars($exam_type)) ?></div>
</div>
</div>

</div>
</div>

<!-- RESULT TABLE -->
<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>Subject</th>
    <th>Marks</th>
</tr>
</thead>
<tbody>

<?php
$total = 0;
$full_total = 0;

while ($row = mysqli_fetch_assoc($marks_r)) {
    $total += $row['marks'];
    $full_total += $row['full_mark'];

    echo "<tr>
            <td>".htmlspecialchars($row['subject_name'])."</td>
            <td>{$row['marks']} / {$row['full_mark']}</td>
          </tr>";
}

$percentage = ($full_total > 0)
    ? round(($total / $full_total) * 100, 2)
    : 0;
?>

</tbody>
</table>

<!-- SUMMARY -->
<div class="mt-3">
    <strong>Total Marks:</strong> <?= $total ?> / <?= $full_total ?><br>
    <strong>Percentage:</strong> <?= $percentage ?>%
</div>

<div class="mt-4 text-center">
    <button onclick="window.print()" class="btn btn-success">Print Result</button>
    <a href="index.php" class="btn btn-secondary">Back</a>
</div>

</div>
</div>

</body>
</html>
