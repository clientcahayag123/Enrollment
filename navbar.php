<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
?>
<link rel="stylesheet" href="style.css">

<nav class="navbar">
  <div class="nav-left">
    <h2>🏫 Enrollment System</h2>
  </div>
  <div class="nav-right">
    <span>👋 Welcome, <?php echo $_SESSION['admin']; ?></span>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</nav>
