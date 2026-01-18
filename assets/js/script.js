// Wait for full DOM load
document.addEventListener("DOMContentLoaded", function () {

  // ========== Alert Auto-Close ==========
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.display = "none";
    }, 3000); // 3 seconds
  });

  // ========== Confirm Before Delete ==========
  const deleteLinks = document.querySelectorAll('.delete-confirm');
  deleteLinks.forEach(link => {
    link.addEventListener('click', function (e) {
      const confirmed = confirm("Are you sure you want to delete this?");
      if (!confirmed) {
        e.preventDefault();
      }
    });
  });

  // ========== Password Match Check ==========
  const newPass = document.getElementById('new_password');
  const confirmPass = document.getElementById('confirm_password');
  const passError = document.getElementById('pass-error');

  if (newPass && confirmPass && passError) {
    confirmPass.addEventListener('input', function () {
      if (newPass.value !== confirmPass.value) {
        passError.style.display = "block";
        passError.textContent = "Passwords do not match!";
      } else {
        passError.style.display = "none";
      }
    });
  }

  // ========== Sidebar Toggle (Optional) ==========
  const toggleBtn = document.getElementById('sidebarToggle');
  const sidebar = document.querySelector('.sidebar');
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('d-none');
    });
  }

});
