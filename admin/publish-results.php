<?php
session_start();
include("../inc/db.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

require '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$msg = "";

/* ===== ACADEMIC YEAR FUNCTION ===== */
function getAcademicYear($date) {
    $y = date('Y', strtotime($date));
    $m = date('m', strtotime($date));
    return ($m >= 6) ? "$y-".($y+1) : ($y-1)."-$y";
}

$allowedExamTypes = ['quarterly','mid','annual'];
$createdClassMap = [];

if (isset($_POST['upload'])) {

    if ($_FILES['result_file']['error'] !== 0) {
        $msg = "❌ Invalid Excel file.";
    } else {

        try {

            $sheet = IOFactory::load($_FILES['result_file']['tmp_name'])->getActiveSheet();
            $rows  = $sheet->toArray();

            if (count($rows) < 2) {
                throw new Exception("Excel file is empty.");
            }

            /* ===== HEADER MAP ===== */
            $header = array_map(fn($h) => strtolower(trim($h)), $rows[0]);
            $map = array_flip($header);

            $required = ['roll no','student name','class','exam date','exam type','full mark'];
            $missing = array_diff($required, $header);

            if ($missing) {
                throw new Exception("Missing columns: " . implode(", ", $missing));
            }

            $inserted = 0;
            $duplicates = 0;
            $errors = [];

            /* ===== ROW LOOP ===== */
            for ($i = 1; $i < count($rows); $i++) {

                $r = $rows[$i];
                if (empty($r[$map['roll no']])) continue;

                $roll       = trim($r[$map['roll no']]);
                $class_name = trim($r[$map['class']]);
                $exam_date  = date('Y-m-d', strtotime($r[$map['exam date']]));
                $exam_type  = strtolower(trim($r[$map['exam type']]));
                $full_mark  = (float)$r[$map['full mark']];
                $acad_year  = getAcademicYear($exam_date);

                if (!in_array($exam_type, $allowedExamTypes)) {
                    $errors[] = "Invalid exam type for Roll $roll";
                    continue;
                }

                /* ===== STUDENT ===== */
                $sq = $conn->query("SELECT id FROM students WHERE roll_no='$roll' LIMIT 1");
                if ($sq->num_rows == 0) {
                    $errors[] = "Roll $roll not found";
                    continue;
                }
                $student_id = $sq->fetch_assoc()['id'];

                /* ===== CLASS ===== */
                $cq = $conn->query("SELECT id FROM classes WHERE class_name='$class_name' LIMIT 1");
                if ($cq->num_rows == 0) {
                    $errors[] = "Class $class_name not found (Roll $roll)";
                    continue;
                }
                $class_id = $cq->fetch_assoc()['id'];

                /* ===== CLASS HISTORY (ONCE PER YEAR) ===== */
                $key = $student_id . '_' . $acad_year;
                if (!isset($createdClassMap[$key])) {

                    $chk = $conn->query("
                        SELECT id FROM student_class_history
                        WHERE student_id=$student_id
                        AND academic_year='$acad_year'
                    ");

                    if ($chk->num_rows == 0) {
                        $conn->query("
                            INSERT INTO student_class_history
                            (student_id, class_id, academic_year)
                            VALUES ($student_id, $class_id, '$acad_year')
                        ");
                    }

                    $createdClassMap[$key] = true;
                }

                /* ===== SUBJECT LOOP ===== */
                for ($c = $map['full mark'] + 1; $c < count($header); $c++) {

                    $subject_name = trim($header[$c]);
                    $mark = (float)$r[$c];

                    if ($mark === 0) continue;
                    if ($mark > $full_mark) $mark = $full_mark;

                    $sub = $conn->query("
                        SELECT id FROM subjects
                        WHERE subject_name='$subject_name'
                        AND class_id=$class_id
                        LIMIT 1
                    ");

                    if ($sub->num_rows == 0) {
                        $errors[] = "Subject $subject_name not found ($class_name)";
                        continue;
                    }

                    $subject_id = $sub->fetch_assoc()['id'];

                    /* ===== DUPLICATE CHECK ===== */
                    $dup = $conn->query("
                        SELECT id FROM results
                        WHERE student_id=$student_id
                        AND subject_id=$subject_id
                        AND exam_date='$exam_date'
                        AND exam_type='$exam_type'
                    ");

                    if ($dup->num_rows > 0) {
                        $duplicates++;
                        continue;
                    }

                    /* ===== INSERT RESULT ===== */
                    $stmt = $conn->prepare("
                        INSERT INTO results
                        (student_id, subject_id, marks, full_mark, exam_date, exam_type)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->bind_param(
                        "iiidss",
                        $student_id,
                        $subject_id,
                        $mark,
                        $full_mark,
                        $exam_date,
                        $exam_type
                    );
                    $stmt->execute();

                    $inserted++;
                }
            }

            $msg = "✅ Excel Imported Successfully<br>
                    🧾 Inserted: $inserted<br>
                    ♻️ Duplicates Skipped: $duplicates";

            if ($errors) {
                $msg .= "<br><br><strong>⚠️ Warnings:</strong><br>"
                      . implode("<br>", array_unique($errors));
            }

        } catch (Exception $e) {
            $msg = "❌ Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Publish Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { margin: 0; }
.main-content {
    margin-left: 180px; /* sidebar width */
    padding: 20px;
}
@media (max-width: 768px) {
    .main-content { margin-left: 0; }
}
</style>
</head>
<body>

<?php include("../inc/header.php"); ?>
<?php include("../inc/sidebar.php"); ?>

<div class="main-content">
    <h3>Publish Results (Excel Upload)</h3>

    <?php if ($msg): ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="result_file" class="form-control mb-3" required>
        <button name="upload" class="btn btn-primary">
            Upload & Publish
        </button>
    </form>

    <div class="mt-3">
        <strong>Required Columns:</strong><br>
        roll no, student name, class, exam date, exam type, full mark<br>
        <strong>Allowed Exam Types:</strong> quarterly, mid, annual
    </div>
</div>

</body>
</html>
