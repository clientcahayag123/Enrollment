<?php 
include('db_connect.php');

if(!isset($_GET['id'])){
  die("<p>No enrollment selected.</p>");
}

$enrollment_id = $_GET['id'];

// Fetch current data
$enroll = $conn->query("SELECT * FROM enrollments WHERE enrollment_id = '$enrollment_id'")->fetch_assoc();

if(isset($_POST['update'])){
  $student_id = $_POST['student_id'];
  $course_id = $_POST['course_id'];
  $section_id = $_POST['section_id'];
  $school_year = $_POST['school_year'];
  $semester = $_POST['semester'];
  $year_level = $_POST['year_level'];

  $sql = "UPDATE enrollments 
          SET student_id='$student_id', course_id='$course_id', section_id='$section_id', 
              school_year='$school_year', semester='$semester', year_level='$year_level'
          WHERE enrollment_id = '$enrollment_id'";

  if($conn->query($sql)){
    echo "<script>alert('✅ Enrollment updated successfully!'); window.location='dashboard.php?page=enrollments';</script>";
  } else {
    echo "<p class='error'>❌ Error updating: " . $conn->error . "</p>";
  }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Edit Enrollment</h2>

  <form method="POST" class="form-box">
    <label>Student:</label>
    <select name="student_id" required>
      <?php
        $students = $conn->query("SELECT * FROM students");
        while($s = $students->fetch_assoc()){
          $selected = ($s['student_id'] == $enroll['student_id']) ? 'selected' : '';
          echo "<option value='{$s['student_id']}' $selected>{$s['student_no']} - {$s['firstname']} {$s['lastname']}</option>";
        }
      ?>
    </select>

    <label>Course:</label>
    <select name="course_id" required>
      <?php
        $courses = $conn->query("SELECT * FROM courses");
        while($c = $courses->fetch_assoc()){
          $selected = ($c['course_id'] == $enroll['course_id']) ? 'selected' : '';
          echo "<option value='{$c['course_id']}' $selected>{$c['course_name']}</option>";
        }
      ?>
    </select>

    <label>Section:</label>
    <select name="section_id" required>
      <?php
        $sections = $conn->query("SELECT * FROM sections");
        while($sec = $sections->fetch_assoc()){
          $selected = ($sec['section_id'] == $enroll['section_id']) ? 'selected' : '';
          echo "<option value='{$sec['section_id']}' $selected>{$sec['section_name']}</option>";
        }
      ?>
    </select>

    <label>School Year:</label>
    <input type="text" name="school_year" value="<?php echo $enroll['school_year']; ?>" required>

    <label>Semester:</label>
    <select name="semester" required>
      <?php
        $semesters = ["1st Semester", "2nd Semester", "Summer"];
        foreach($semesters as $sem){
          $selected = ($sem == $enroll['semester']) ? 'selected' : '';
          echo "<option $selected>$sem</option>";
        }
      ?>
    </select>

    <label>Year Level:</label>
    <select name="year_level" required>
      <?php
        $years = ["1st Year", "2nd Year", "3rd Year", "4th Year"];
        foreach($years as $yr){
          $selected = ($yr == $enroll['year_level']) ? 'selected' : '';
          echo "<option $selected>$yr</option>";
        }
      ?>
    </select>

    <div class="form-actions">
      <button type="submit" name="update" class="btn-primary">💾 Update</button>
      <a href="enrollment_applications.php" class="btn-secondary">↩️ Cancel</a>
    </div>
  </form>
</div>

<style>
.container {
  max-width: 600px;
  margin: 40px auto;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  padding: 25px;
}

h2 {
  text-align: center;
  color: #007bff;
  margin-bottom: 20px;
}

label {
  font-weight: 600;
  margin-top: 10px;
  display: block;
}

input, select {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
  border-radius: 6px;
  border: 1px solid #ccc;
}

.form-actions {
  text-align: center;
  margin-top: 20px;
}

.btn-primary {
  background: #007bff;
  color: white;
  border: none;
  padding: 10px 16px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 500;
}

.btn-primary:hover {
  background: #0056b3;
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

.error {
  color: red;
  font-weight: 500;
  text-align: center;
  margin-top: 10px;
}
</style>
