<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['admin'];

// ✅ Fetch admin name from session if already set
$adminName = $_SESSION['admin_name'] ?? null;

if (!$adminName) {
    // If not in session, pull from DB
    $query = "SELECT name FROM admins WHERE username = '$username'";
    $result = $conn->query($query);
    $adminData = $result->fetch_assoc();
    $adminName = $adminData['name'] ?? $username;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Enrollment Management System</title>
  <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="layout">
  <!-- Sidebar -->
  <?php include('includes/sidebar.php'); ?>

  <!-- Main Content -->
  <main class="main-content" id="content-area">
    <?php
      // ✅ This logic chooses what to show inside the dashboard
      if (isset($_GET['page']) && $_GET['page'] !== '') {
          $page = basename($_GET['page']);  // Clean input
          $file = __DIR__ . "/" . $page . ".php"; // Absolute path for reliability

          if (file_exists($file)) {
              include($file); // ✅ Show enrollments.php content here
          } else {
              echo "<h2>⚠️ Page '$page' not found!</h2>";
          }
      } else {
          include('dashboard_content.php'); // Default view
      }
    ?>
  </main>
</div>

<script>
  // ✅ Logout confirmation
  const logoutBtn = document.getElementById('logout-btn');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', function(e) {
      const confirmLogout = confirm("Are you sure you want to log out?");
      if (!confirmLogout) e.preventDefault();
    });
  }
</script>

</body>
</html>
