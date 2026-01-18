<!-- sidebar.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Responsive Sidebar</title>
  <style>
    /* ===== GLOBAL STYLES ===== */
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      transition: margin-left 0.3s ease;
    }
    .admin-main {
    margin-top: 60px;       /* header height */
    margin-left: 240px;     /* sidebar width */
    padding: 20px;
}
    /* ===== SIDEBAR ===== */
    #sidebar-wrapper {
      width: 180px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #f8f9fa;
      border-right: 1px solid #ccc;
      overflow-y: auto;
      transition: transform 0.3s ease;
      z-index: 1000;
      font-size: 14px;
    }

    /* Hidden state (slides LEFT) */
    #sidebar-wrapper.hidden {
      transform: translateX(-100%);
    }
    .admin-sidebar {
    position: fixed;
    top: 60px;              /* same as header height */
    left: 0;
    width: 240px;
    height: calc(100vh - 60px);
    overflow-y: auto;
}

    .sidebar-heading {
      background-color: #343a40;
      color: white;
      padding: 10px 12px;
      font-weight: bold;
      font-size: 15px;
      text-align: center;
    }

    .list-group-item {
      border: none;
      padding: 10px 15px;
      font-size: 13px;
      white-space: nowrap;
      display: block;
      text-decoration: none;
      color: #333;
    }

    .list-group-item:hover {
      background-color: #e9ecef;
    }

    .list-group-item.active {
      background-color: #ffc107;
      color: black;
      font-weight: bold;
    }

    /* ===== TOGGLE BUTTON ===== */
  
    /* ===== MAIN CONTENT ===== */
    .main-content {
      margin-left: 180px;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }

    body.sidebar-hidden .main-content {
      margin-left: 0;
    }

    /* ===== MOBILE VIEW ===== */
    @media (max-width: 768px) {
      #sidebar-wrapper {
        width: 220px;
        transform: translateX(-100%);
      }

      #sidebar-wrapper:not(.hidden) {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
      }

      /* Overlay effect */
      body::after {
        content: '';
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.3);
        z-index: 900;
      }

      body.sidebar-open::after {
        display: block;
      }
    }

    /* Optional: Hide toggle button on desktop */
    @media (min-width: 769px) {
      #sidebar-toggle {
        display: none;
      }
    }
  </style>
</head>
<body>

  <!-- Toggle Button -->
  <button id="sidebar-toggle">☰ Menu</button>

  <!-- Sidebar -->
  <div id="sidebar-wrapper">
    <div class="sidebar-heading">📚 Admin</div>
    <div class="list-group list-group-flush">
      <a href="dashboard.php" class="list-group-item">🏠 Dashboard</a>
      <a href="register.php" class="list-group-item">➕ Admin</a>
      <a href="manage-admins.php" class="list-group-item">🛠 Manage Admin</a>
      <a href="add-class.php" class="list-group-item">➕ Add Class</a>
      <a href="manage-class.php" class="list-group-item">🛠 Manage Classes</a>
      <a href="add-subject.php" class="list-group-item">➕ Add Subject</a>
      <a href="manage-subject.php" class="list-group-item">🛠 Manage Subjects</a>
      <a href="add-student.php" class="list-group-item">➕ Add Student</a>
      <a href="manage-student.php" class="list-group-item">🛠 Manage Students</a>
      <a href="add-result.php" class="list-group-item">➕ Add Result</a>
      <a href="publish-results.php" class="list-group-item">🛠 advance Results</a>
      <a href="manage-result.php" class="list-group-item">🛠 Manage Results</a>
      <a href="view-result.php" class="list-group-item">📄 View Result</a>
    </div>
  </div>
  
  <!-- Main Content -->
  <div class="main-content">
    <h1>Welcome to Admin Dashboard</h1>
    <p>Your main content goes here.</p>
  </div>

  <!-- JavaScript -->
  <script>
    const sidebar = document.getElementById('sidebar-wrapper');
    const toggleBtn = document.getElementById('sidebar-toggle');
    const body = document.body;

    // Toggle button click
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('hidden');
      body.classList.toggle('sidebar-hidden');
      body.classList.toggle('sidebar-open');

      toggleBtn.innerText = sidebar.classList.contains('hidden')
        ? '☰ Menu'
        : '✖ Close';
    });

    // Close sidebar when clicking outside (mobile)
    body.addEventListener('click', (e) => {
      if (
        body.classList.contains('sidebar-open') &&
        !sidebar.contains(e.target) &&
        e.target !== toggleBtn
      ) {
        sidebar.classList.add('hidden');
        body.classList.remove('sidebar-open');
        body.classList.add('sidebar-hidden');
        toggleBtn.innerText = '☰ Menu';
      }
    });

    // Auto hide/show sidebar on resize
    function handleSidebarOnResize() {
      if (window.innerWidth <= 768) {
        // Mobile → hide sidebar
        sidebar.classList.add('hidden');
        body.classList.add('sidebar-hidden');
        body.classList.remove('sidebar-open');
        toggleBtn.innerText = '☰ Menu';
      } else {
        // Desktop → show sidebar
        sidebar.classList.remove('hidden');
        body.classList.remove('sidebar-hidden');
        body.classList.remove('sidebar-open');
        toggleBtn.innerText = '✖ Close';
      }
    }

    // Run on page load
    handleSidebarOnResize();

    // Run on resize
    window.addEventListener('resize', handleSidebarOnResize);
  </script>

</body>
</html>
