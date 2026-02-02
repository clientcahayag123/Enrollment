<?php include('navbar.php'); ?>
<?php include('db_connect.php'); ?>
<link rel="stylesheet" href="style.css">

<div class="container" style="text-align:center;">
  <h1>🏫 Enrollment Management System</h1>
  <p>Welcome, Admin! Use the menu below to manage students, courses, subjects, and enrollments.</p>

  <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 30px;">

    <a href="students.php" class="dashboard-card">
      <h3>👩‍🎓 Students</h3>
      <p>Manage student profiles and information.</p>
    </a>

    <a href="courses.php" class="dashboard-card">
      <h3>📚 Courses</h3>
      <p>View and edit course offerings.</p>
    </a>

    <a href="subjects.php" class="dashboard-card">
      <h3>🧠 Subjects</h3>
      <p>Manage subjects for each course.</p>
    </a>

    <a href="teachers.php" class="dashboard-card">
      <h3>👨‍🏫 Teachers</h3>
      <p>Assign teachers to handle subjects.</p>
    </a>

    <a href="sections.php" class="dashboard-card">
      <h3>🏫 Sections</h3>
      <p>Create and manage student sections.</p>
    </a>

    <a href="schedules.php" class="dashboard-card">
      <h3>🕒 Schedules</h3>
      <p>Assign subjects, teachers, and section schedules.</p>
    </a>

    <a href="enrollments.php" class="dashboard-card">
      <h3>📝 Enrollments</h3>
      <p>Enroll students into courses and semesters.</p>
    </a>

    <a href="enrollment_subjects.php" class="dashboard-card">
      <h3>📄 Enrollment Subjects</h3>
      <p>Assign subjects to enrolled students.</p>
    </a>
  </div>
</div>
