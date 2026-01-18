<?php
include("../inc/db.php");

$student_id = intval($_POST['student_id']);

echo "<option value=''>-- Select Class --</option>";

// Current class
$current = mysqli_query($conn, "
SELECT c.id, c.class_name
FROM students s
JOIN classes c ON s.class_id = c.id
WHERE s.id = $student_id
");

if ($row = mysqli_fetch_assoc($current)) {
    echo "<option value='{$row['id']}'>{$row['class_name']} (Current)</option>";
}

// Previous classes
$history = mysqli_query($conn, "
SELECT DISTINCT c.id, c.class_name
FROM student_class_history h
JOIN classes c ON h.class_id = c.id
WHERE h.student_id = $student_id
");

while ($row = mysqli_fetch_assoc($history)) {
    echo "<option value='{$row['id']}'>{$row['class_name']} (Previous)</option>";
}
