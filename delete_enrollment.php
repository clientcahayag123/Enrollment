<?php 
include('db_connect.php');

if(!isset($_GET['id'])){
  die("<p>No enrollment selected.</p>");
}

$enrollment_id = $_GET['id'];

// Fetch data for confirmation display
$enroll = $conn->query("SELECT e.*, s.firstname, s.lastname, c.course_name 
                        FROM enrollments e 
                        LEFT JOIN students s ON e.student_id = s.student_id 
                        LEFT JOIN courses c ON e.course_id = c.course_id
                        WHERE e.enrollment_id = '$enrollment_id'")->fetch_assoc();

if(isset($_POST['confirm_delete'])){
  $conn->query("DELETE FROM enrollment_subjects WHERE enrollment_id = '$enrollment_id'");
  $conn->query("DELETE FROM enrollments WHERE enrollment_id = '$enrollment_id'");

  echo "<script>alert('✅ Enrollment deleted successfully!'); window.location='dashboard.php?page=enrollments';</script>";
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Delete Enrollment</h2>
  
  <div class="confirm-box">
    <p>⚠️ Are you sure you want to delete the following enrollment?</p>

    <ul>
      <li><strong>Student:</strong> <?php echo $enroll['firstname'].' '.$enroll['lastname']; ?></li>
      <li><strong>Course:</strong> <?php echo $enroll['course_name']; ?></li>
      <li><strong>School Year:</strong> <?php echo $enroll['school_year']; ?></li>
      <li><strong>Semester:</strong> <?php echo $enroll['semester']; ?></li>
    </ul>

    <form method="POST">
      <button type="submit" name="confirm_delete" class="btn-danger">🗑️ Delete</button>
      <a href="dashboard.php?page=enrollments" class="btn-secondary">↩️ Cancel</a>
    </form>
  </div>
</div>

<style>
.container {
  max-width: 600px;
  margin: 40px auto;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  padding: 25px;
  text-align: center;
}

h2 {
  color: #dc3545;
  margin-bottom: 15px;
}

.confirm-box p {
  font-weight: 500;
  color: #333;
}

.confirm-box ul {
  text-align: left;
  margin: 15px auto;
  width: 80%;
  padding-left: 0;
  list-style: none;
}

.confirm-box li {
  background: #f8f9fa;
  margin-bottom: 6px;
  padding: 8px 10px;
  border-radius: 6px;
  border-left: 4px solid #007bff;
}

.btn-danger {
  background: #dc3545;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
}

.btn-danger:hover {
  background: #b02a37;
}

.btn-secondary {
  background: #6c757d;
  color: white;
  padding: 10px 16px;
  border-radius: 6px;
  text-decoration: none;
  margin-left: 10px;
}

.btn-secondary:hover {
  background: #5a6268;
}
</style>
