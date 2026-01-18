<?php
session_start();
include("../inc/db.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$error = $success = "";

/* ===== DEFAULT BATCH YEAR (MANUAL BUT PREFILLED) ===== */
$currentYear = date("Y");
$default_batch = $currentYear . "-" . ($currentYear + 1);

if (isset($_POST['submit'])) {

    $roll_no    = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $gender     = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob        = $_POST['dob'];
    $class_id   = intval($_POST['class_id']);
    $batch_year = mysqli_real_escape_string($conn, $_POST['batch_year']);

    $previous_classes = $_POST['previous_class'] ?? [];
    $prev_year = mysqli_real_escape_string($conn, $_POST['prev_year']);

    /* ========= PHOTO UPLOAD ========= */
    $profile_pic = NULL;

    if (!empty($_FILES['profile_pic']['name'])) {

        $upload_dir = "../assets/images/pic/";
        $file_name  = time() . "_" . basename($_FILES['profile_pic']['name']);
        $target_file = $upload_dir . $file_name;

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png'];

        if (!in_array($file_ext, $allowed_ext)) {
            $error = "Only JPG, JPEG, and PNG files are allowed.";
        } elseif ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            $error = "Image size should not exceed 2MB.";
        } else {
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
                $profile_pic = $file_name;
            } else {
                $error = "Failed to upload student photo.";
            }
        }
    }

    /* ========= DUPLICATE ROLL CHECK ========= */
    if (empty($error)) {
        $check = mysqli_query($conn, "SELECT id FROM students WHERE roll_no='$roll_no'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Roll number already exists.";
        }
    }

    /* ========= INSERT STUDENT ========= */
    if (empty($error)) {

        $insert = mysqli_query($conn, "
            INSERT INTO students 
            (name, roll_no, class_id, batch_year, gender, dob, profile_pic)
            VALUES
            ('$name', '$roll_no', $class_id, '$batch_year', '$gender', '$dob', '$profile_pic')
        ");

        if ($insert) {

            $student_id = mysqli_insert_id($conn);

            if (!empty($previous_classes) && !empty($prev_year)) {
                foreach ($previous_classes as $pc) {
                    $pc = intval($pc);
                    mysqli_query($conn, "
                        INSERT INTO student_class_history
                        (student_id, class_id, academic_year)
                        VALUES
                        ($student_id, $pc, '$prev_year')
                    ");
                }
            }

            $success = "Student added successfully!";
        } else {
            $error = "Error adding student.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f7f8fb;
    }
    .card-custom {
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    }
</style>
</head>

<body>

<?php include("../inc/header.php"); ?>
<?php include("../inc/sidebar.php"); ?>

<main class="admin-main p-4">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-8 col-md-10">

                <div class="card card-custom p-4">

                    <h3 class="mb-4 text-center">Add Student</h3>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= $error; ?></div>
                    <?php elseif (!empty($success)): ?>
                        <div class="alert alert-success"><?= $success; ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data" class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Roll Number</label>
                            <input type="text" name="roll_no" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Student Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="">Select</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Current Class</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">Select Class</option>
                                <?php
                                $cls = mysqli_query($conn, "SELECT * FROM classes");
                                while ($c = mysqli_fetch_assoc($cls)) {
                                    echo "<option value='{$c['id']}'>{$c['class_name']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Batch Year</label>
                            <input type="text"
                                   name="batch_year"
                                   class="form-control"
                                   value="<?= $default_batch; ?>"
                                   placeholder="2023-2026"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Previous Classes (Optional)</label>
                            <select name="previous_class[]" class="form-select" multiple size="4">
                                <?php
                                $cls = mysqli_query($conn, "SELECT * FROM classes");
                                while ($c = mysqli_fetch_assoc($cls)) {
                                    echo "<option value='{$c['id']}'>{$c['class_name']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Previous Academic Year (Optional)</label>
                            <input type="text" name="prev_year" class="form-control" placeholder="2022-2023">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Student Photo (Optional)</label>
                            <input type="file" name="profile_pic" class="form-control"
                                   accept="image/png, image/jpeg, image/jpg">
                            <small class="text-muted">Max size 2MB</small>
                        </div>

                        <div class="col-12 text-center mt-3">
                            <button type="submit" name="submit" class="btn btn-primary px-5">
                                Add Student
                            </button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</main>

</body>
</html>
