<?php
session_start();
include("inc/db.php"); // ✅ Needed to load classes
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Result Management System</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

  <style>
    html, body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      scroll-behavior: smooth;
    }

    nav {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      background-color: rgba(0,0,0,0.8);
    }

    nav a {
      color: #fff;
      margin: 0 15px;
      text-decoration: none;
    }

    nav a:hover {
      color: #ffc107;
    }

    section {
      position: relative;
      width: 100%;
      min-height: 100vh;
      padding: 100px 20px 40px;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #fff;
      opacity: 0;
      transform: translateY(40px);
      transition: opacity 1.2s ease, transform 1.2s ease;
    }

    section.show {
      opacity: 1;
      transform: translateY(0);
    }

    section::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.55);
      z-index: 0;
    }

    section * {
      position: relative;
      z-index: 1;
    }

    #home {
      background-size: cover;
      background-position: center;
      transition: background-image 1.5s ease-in-out;
    }

    #home h1 {
      font-size: 3rem;
    }

    #view-result {
      background-image: url('assets/images/result-bg.jpg');
      background-size: cover;
    }

    #about {
      background-image: url('assets/images/about-bg.jpg');
      background-size: cover;
    }

    .card {
      max-width: 520px;
      width: 100%;
    }

    @media (max-width: 768px) {
      #home h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#home">My School</a>
    <div>
      <a href="#home">Home</a>
      <a href="#view-result">View Result</a>
      <a href="#about">About Us</a>
      <a href="login.php">Admin</a>
    </div>
  </div>
</nav>

<!-- ================= HOME ================= -->
<section id="home">
  <h1>Welcome to My School</h1>
</section>

<!-- ================= VIEW RESULT ================= -->
<section id="view-result">
  <div class="card shadow p-4 bg-light text-dark">
    <h3 class="text-center mb-4">Check Your Result</h3>

    <form action="student-result.php" method="post">

      <!-- Roll No -->
      <div class="mb-3">
        <label class="form-label">Roll Number</label>
        <input type="text" class="form-control" name="roll_no" required>
      </div>

      <!-- DOB -->
      <div class="mb-3">
        <label class="form-label">Date of Birth</label>
        <input type="date" class="form-control" name="dob" required>
      </div>

      <!-- ✅ CLASS SELECTION (NEW & IMPORTANT) -->
      <div class="mb-3">
        <label class="form-label">Class</label>
        <select class="form-select" name="class_id" required>
          <option value="">-- Select Class --</option>
          <?php
          $cls = mysqli_query($conn, "SELECT id, class_name FROM classes ORDER BY class_name");
          while ($c = mysqli_fetch_assoc($cls)) {
              echo "<option value='{$c['id']}'>{$c['class_name']}</option>";
          }
          ?>
        </select>
      </div>

      <!-- Exam Type -->
      <div class="mb-3">
        <label class="form-label">Exam Type</label>
        <select class="form-select" name="exam_type" required>
          <option value="">-- Select --</option>
          <!-- ✅ lowercase values to match DB -->
          <option value="quarterly">Quarterly</option>
          <option value="mid">Mid</option>
          <option value="annual">Annual</option>
        </select>
      </div>

      <button class="btn btn-primary w-100">View Result</button>
    </form>

    <!-- Error -->
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger mt-3">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section id="about">
  <div>
    <h2>About Us</h2>
    <p>
      We are committed to delivering quality education and shaping future leaders
      through excellence and innovation.
    </p>
  </div>
</section>

<!-- ================= JS ================= -->
<script>
  const images = [
    'assets/images/bg1.jpg',
    'assets/images/bg2.jpg',
    'assets/images/bg3.jpg'
  ];

  let index = 0;
  const home = document.getElementById('home');

  function changeBg() {
    home.style.backgroundImage = `url(${images[index]})`;
    index = (index + 1) % images.length;
  }

  setInterval(changeBg, 2500);
  changeBg();

  const sections = document.querySelectorAll("section");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
      }
    });
  }, { threshold: 0.2 });

  sections.forEach(section => observer.observe(section));
</script>

</body>
</html>
