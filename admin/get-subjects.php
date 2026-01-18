<?php
include("../inc/db.php");

if (isset($_POST['student_id'])) {
    $student_id = intval($_POST['student_id']);

    // Get class_id of the student
    $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT class_id FROM students WHERE id = $student_id"));
    $class_id = intval($student['class_id']);

    $subjects = mysqli_query($conn, "SELECT * FROM subjects WHERE class_id = $class_id");
    echo '<option value="">-- Select Subject --</option>';
    while ($row = mysqli_fetch_assoc($subjects)) {
        echo "<option value='{$row['id']}'>{$row['subject_name']}</option>";
    }
}
?>
