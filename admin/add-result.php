<?php
session_start();
include("../inc/db.php");

// Redirect if not logged in as admin
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$msg = "";

if (isset($_POST['submit'])) {

    $student_id = intval($_POST['student_id']);
    $class_id   = intval($_POST['class_id']);
    $exam_date  = $_POST['exam_date'];
    $exam_type  = mysqli_real_escape_string($conn, $_POST['exam_type']);
    $full_mark  = floatval($_POST['full_mark']); // Full mark for exam
    $subject_ids = $_POST['subject_id'];
    $marks       = $_POST['marks'];

    $subjects_seen = [];
    $error = false;

    for ($i = 0; $i < count($subject_ids); $i++) {
        $subject_id = intval($subject_ids[$i]);
        $mark = floatval($marks[$i]);

        // Check duplicate subjects
        if (in_array($subject_id, $subjects_seen)) {
            $msg = "Duplicate subject entry detected!";
            $error = true;
            break;
        }
        $subjects_seen[] = $subject_id;

        // Check mark against full mark
        if ($mark > $full_mark) {
            $msg = "Marks for subject ID $subject_id cannot exceed full mark ($full_mark)!";
            $error = true;
            break;
        }

        // Insert into DB if no error
        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO results (student_id, subject_id, marks, full_mark, exam_date, exam_type) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidss", $student_id, $subject_id, $mark, $full_mark, $exam_date, $exam_type);
            $stmt->execute();
        }
    }

    if (!$error) {
        $msg = "Results added successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

<?php include("../inc/header.php"); ?>

<div class="container-fluid">
<div class="row">
<?php include("../inc/sidebar.php"); ?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

<h3>Add Results (Class Wise)</h3>

<?php if (!empty($msg)): ?>
<div class="alert alert-<?= isset($error) && $error ? 'danger' : 'success' ?>"><?= $msg; ?></div>
<?php endif; ?>

<form method="POST" class="row g-3">

<!-- STUDENT -->
<div class="col-md-4">
<label class="form-label">Student</label>
<select name="student_id" id="studentSelect" class="form-select" required>
<option value="">-- Select Student --</option>
<?php
$students = mysqli_query($conn, "SELECT id, name, roll_no FROM students");
while ($s = mysqli_fetch_assoc($students)) {
    echo "<option value='{$s['id']}'>{$s['name']} ({$s['roll_no']})</option>";
}
?>
</select>
</div>

<!-- CLASS -->
<div class="col-md-4">
<label class="form-label">Class</label>
<select name="class_id" id="classSelect" class="form-select" required>
<option value="">-- Select Class --</option>
</select>
</div>

<!-- EXAM DATE -->
<div class="col-md-4">
<label class="form-label">Exam Date</label>
<input type="date" name="exam_date" class="form-control" required>
</div>

<!-- EXAM TYPE -->
<div class="col-md-4">
<label class="form-label">Exam Type</label>
<select name="exam_type" class="form-select" required>
<option value="">-- Select --</option>
<option value="Quarterly">Quarterly</option>
<option value="Mid">Mid</option>
<option value="Annual">Annual</option>
</select>
</div>

<!-- FULL MARKS -->
<div class="col-md-4">
<label class="form-label">Full Marks for Exam</label>
<select name="full_mark" id="fullMarkSelect" class="form-select" required>
<option value="50">50</option>
<option value="100">100</option>
<option value="200">200</option>
</select>
</div>

<!-- SUBJECT TABLE -->
<div class="col-md-12">
<table class="table table-bordered" id="resultTable">
<thead>
<tr>
<th>Subject</th>
<th>Marks Obtained</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<tr>
<td>
<select name="subject_id[]" class="form-select subject-dropdown" required>
<option value="">-- Select Subject --</option>
</select>
</td>
<td>
<input type="number" name="marks[]" step="0.01" class="form-control mark-input" required>
</td>
<td>
<button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">×</button>
</td>
</tr>
</tbody>
</table>

<button type="button" class="btn btn-secondary btn-sm" onclick="addRow()">+ Add Subject</button>
</div>

<div class="col-12">
<button type="submit" name="submit" class="btn btn-primary">Save Results</button>
</div>

</form>

</main>
</div>
</div>

<script>
function addRow() {
    const row = document.querySelector("#resultTable tbody tr");
    const clone = row.cloneNode(true);
    clone.querySelectorAll("input, select").forEach(i => i.value = "");
    document.querySelector("#resultTable tbody").appendChild(clone);
}

function removeRow(btn) {
    const rows = document.querySelectorAll("#resultTable tbody tr");
    if (rows.length > 1) {
        btn.closest("tr").remove();
    }
}

// Load classes for selected student
$('#studentSelect').change(function () {
    const studentId = $(this).val();
    $('#classSelect').html('<option value="">Loading...</option>');
    $('.subject-dropdown').html('<option value="">-- Select Subject --</option>');

    if (studentId) {
        $.post("get-student-classes.php", { student_id: studentId }, function (data) {
            $('#classSelect').html(data);
        });
    }
});

// Load subjects for selected class
$('#classSelect').change(function () {
    const classId = $(this).val();
    $('.subject-dropdown').html('<option value="">Loading...</option>');

    if (classId) {
        $.post("get-subjects-by-class.php", { class_id: classId }, function (data) {
            $('.subject-dropdown').html(data);
        });
    }
});

// Prevent duplicate subject selection
$(document).on('change', '.subject-dropdown', function () {
    const selectedSubjects = [];
    $('.subject-dropdown').each(function () {
        if ($(this).val() != "") selectedSubjects.push($(this).val());
    });

    const duplicates = selectedSubjects.filter((item, index) => selectedSubjects.indexOf(item) != index);
    if (duplicates.length > 0) {
        alert("Duplicate subject selection is not allowed!");
        $(this).val('');
    }
});

// Prevent marks exceeding selected full mark
$(document).on('input', '.mark-input', function () {
    const fullMark = parseFloat($('#fullMarkSelect').val());
    const mark = parseFloat($(this).val());
    if (fullMark && mark > fullMark) {
        alert("Marks cannot exceed the full mark of " + fullMark);
        $(this).val('');
    }
});
</script>

</body>
</html>
