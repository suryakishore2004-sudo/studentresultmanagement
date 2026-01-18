<?php
include("../inc/db.php");

$class_id = intval($_POST['class_id']);

echo "<option value=''>-- Select Subject --</option>";

$subjects = mysqli_query($conn, "SELECT id, subject_name FROM subjects WHERE class_id=$class_id");
while ($s = mysqli_fetch_assoc($subjects)) {
    echo "<option value='{$s['id']}'>{$s['subject_name']}</option>";
}
