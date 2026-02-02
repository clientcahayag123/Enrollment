<div class="sidebar">
  <div class="profile">
    <img src="pedro3.png" alt="School Logo" class="logo">
    <div class="admin-info">
      <h4> <?php echo strtoupper($_SESSION['admin']); ?></h4>
      <span class="role"></span>
    </div>
  </div>

  <ul class="menu">
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="enrollment_applications.php">Enrollment Application</a></li>
    <li><a href="approved.php">Approved Student</a></li>
    <li><a href="students.php">Enrolled Student</a></li>
    <a href="dashboard.php?page=enrollments">Student Assignment</a>
    <li><a href="courses.php">Courses</a></li>
    <li><a href="subjects.php">Subjects</a></li>
    <li><a href="sections.php">Sections</a></li>
<a href="dashboard.php?page=teachers">Teachers</a>
<a href="dashboard.php?page=schedules">Schedules</a>
<a href="dashboard.php?page=settings">Settings</a>
    <li><a href="logout.php" class="logout" id="logout-btn">Logout</a></li>
  </ul>
</div>
