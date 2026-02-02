<?php include('db_connect.php'); ?>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container">

  <h2>Student Assignment</h2>

  <!-- Enrollment Form -->
  <form method="POST">
    <select name="student_id" required>
      <option value="">Select Student</option>
      <?php
        $students = $conn->query("SELECT * FROM students");
        while($s = $students->fetch_assoc()){
          echo "<option value='{$s['student_id']}'>{$s['student_no']} - {$s['firstname']} {$s['lastname']}</option>";
        }
      ?>
    </select>

    <!-- Course Dropdown -->
    <select name="course_id" required>
      <option value="">Select Course</option>
      <?php
        $courses = $conn->query("SELECT * FROM courses");
        while($c = $courses->fetch_assoc()){
          echo "<option value='{$c['course_id']}'>{$c['course_name']}</option>";
        }
      ?>
    </select>

    <!-- Section Dropdown -->
    <select name="section_id" required>
      <option value="">Select Section</option>
      <?php
        $max_capacity = 50;

        $sections = $conn->query("
          SELECT se.section_id, se.section_name, 
                 COUNT(e.enrollment_id) AS enrolled_count
          FROM sections se
          LEFT JOIN enrollments e ON e.section_id = se.section_id
          GROUP BY se.section_id
          ORDER BY se.section_name ASC
        ");

        while($sec = $sections->fetch_assoc()){
            $enrolled = $sec['enrolled_count'];
            $disabled = ($enrolled >= $max_capacity) ? 'disabled' : '';
            echo "
              <option value='{$sec['section_id']}' $disabled>
                {$sec['section_name']} - {$enrolled}/{$max_capacity}
              </option>
            ";
        }
      ?>
    </select>

    <input type="text" name="school_year" placeholder="School Year (e.g., 2025-2026)" required>

    <select name="semester" required>
      <option value="">Select Semester</option>
      <option value="1st Semester">1st Semester</option>
      <option value="2nd Semester">2nd Semester</option>
      <option value="Summer">Summer</option>
    </select>

    <select name="year_level" required>
      <option value="">Select Year Level</option>
      <option value="1st Year">1st Year</option>
      <option value="2nd Year">2nd Year</option>
      <option value="3rd Year">3rd Year</option>
      <option value="4th Year">4th Year</option>
    </select>

    <button type="submit" name="add">Assign Student</button>
  </form>

  <?php
  // ========== STEP 1: ENROLL STUDENT ==========
  if (isset($_POST['add'])) {
    $student_id  = $conn->real_escape_string(trim($_POST['student_id']));
    $course_id   = $conn->real_escape_string(trim($_POST['course_id']));
    $section_id  = $conn->real_escape_string(trim($_POST['section_id']));
    $school_year = $conn->real_escape_string(trim($_POST['school_year']));
    $semester    = $conn->real_escape_string(trim($_POST['semester']));
    $year_level  = $conn->real_escape_string(trim($_POST['year_level']));

    $max_limit = 50;
    $check = $conn->query("SELECT COUNT(*) AS cnt FROM enrollments WHERE section_id = '{$section_id}'");
    $c = $check->fetch_assoc();
    $current_count = intval($c['cnt'] ?? 0);

    if ($current_count >= $max_limit) {
        echo "<p class='error'>⚠️ This section is already full (50 students max).</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id, section_id, school_year, semester, year_level, date_enrolled) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        if ($stmt === false) {
            echo "<p class='error'>❌ Prepare failed: " . htmlspecialchars($conn->error) . "</p>";
        } else {
            $stmt->bind_param("iiisss", $student_id, $course_id, $section_id, $school_year, $semester, $year_level);
            if ($stmt->execute()) {
                $enrollment_id = $conn->insert_id;
                echo "<p class='success'>✅ Student enrolled successfully! Now assign subjects and schedules below.</p>";

                echo "
                <div class='subject-form'>
                  <form method='POST' id='subjectForm'>
                    <input type='hidden' name='enrollment_id' value='$enrollment_id'>
                    <label><strong>Select up to 8 Subjects:</strong></label>
                    <button type='button' id='selectAllBtn'>Select All</button>
                    <div class='subject-list'>
                ";

                $subs = $conn->query("SELECT * FROM subjects WHERE course_id = '$course_id'");
                while ($sub = $subs->fetch_assoc()) {
                    echo "
                      <label class='subject-item'>
                        <input type='checkbox' name='subjects[]' value='{$sub['subject_id']}' data-name='{$sub['subject_code']} - {$sub['subject_name']}'>
                        {$sub['subject_code']} - {$sub['subject_name']}
                      </label><br>
                    ";
                }

                echo "
                    </div>
                    <div class='preview-box'>
                      <h4>📘 Selected Subjects:</h4>
                      <ul id='selectedList'></ul>
                    </div>
                    <button type='submit' name='assign_subjects'>Save Subjects</button>
                  </form>
                </div>
                ";
            } else {
                echo "<p class='error'>❌ Error enrolling student: " . htmlspecialchars($stmt->error) . "</p>";
            }
            $stmt->close();
        }
    }
  }

  // ========== STEP 2: ASSIGN SUBJECTS ==========
  if(isset($_POST['assign_subjects'])){
    $enrollment_id = $_POST['enrollment_id'];
    $subjects = $_POST['subjects'] ?? [];

    if(count($subjects) > 8){
      echo "<p class='error'>⚠️ You can only select up to 8 subjects.</p>";
    } else {
      foreach($subjects as $sub){
        $conn->query("INSERT INTO enrollment_subjects (enrollment_id, subject_id) VALUES ('$enrollment_id', '$sub')");
      }

      echo "<p class='success'>✅ Subjects assigned successfully!</p>";

      echo "
      <div class='schedule-form'>
        <form method='POST'>
          <input type='hidden' name='enrollment_id' value='$enrollment_id'>
          <label><strong>Assign Schedule:</strong></label>
          <div class='schedule-list'>
      ";

      $scheds = $conn->query("SELECT sc.schedule_id, t.firstname, t.lastname, s.subject_name, se.section_name, sc.day, sc.time_start, sc.time_end, sc.room
                              FROM schedules sc
                              LEFT JOIN teachers t ON sc.teacher_id = t.teacher_id
                              LEFT JOIN subjects s ON sc.subject_id = s.subject_id
                              LEFT JOIN sections se ON sc.section_id = se.section_id
                              ORDER BY s.subject_name");

      while($sc = $scheds->fetch_assoc()){
        echo "
          <label class='schedule-item'>
            <input type='checkbox' name='schedules[]' value='{$sc['schedule_id']}'>
            {$sc['subject_name']} — {$sc['day']} ({$sc['time_start']} - {$sc['time_end']}) | {$sc['room']} | Teacher: {$sc['firstname']} {$sc['lastname']}
          </label><br>
        ";
      }

      echo "
          </div>
          <button type='submit' name='assign_schedules'>Save Schedules</button>
        </form>
      </div>
      ";
    }
  }

  // ========== STEP 3: ASSIGN SCHEDULES ==========
  if(isset($_POST['assign_schedules'])){
    $enrollment_id = $_POST['enrollment_id'];
    $schedules = $_POST['schedules'] ?? [];

    foreach($schedules as $sc){
      $conn->query("INSERT INTO enrollment_schedules (enrollment_id, schedule_id) VALUES ('$enrollment_id', '$sc')");
    }

    echo "<p class='success'>✅ Schedules assigned successfully!</p>";
  }

  // ========== STEP 4: DISPLAY ENROLLMENT LIST ==========
  $result = $conn->query("SELECT e.*, s.student_no, s.firstname, s.lastname, c.course_name, se.section_name
                          FROM enrollments e
                          LEFT JOIN students s ON e.student_id = s.student_id
                          LEFT JOIN courses c ON e.course_id = c.course_id
                          LEFT JOIN sections se ON e.section_id = se.section_id
                          ORDER BY e.enrollment_id DESC");

  echo "<table>
          <tr>
            <th>Student No.</th>
            <th>Student</th>
            <th>Course</th>
            <th>Section</th>
            <th>Year</th>
            <th>Semester</th>
            <th>School Year</th>
            <th>Date Enrolled</th>
            <th>Action</th>
          </tr>";

  while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['student_no']}</td>
            <td><a href='student_soa.php?id={$row['enrollment_id']}' class='student-link'>{$row['firstname']} {$row['lastname']}</a></td>
            <td>{$row['course_name']}</td>
            <td>{$row['section_name']}</td>
            <td>{$row['year_level']}</td>
            <td>{$row['semester']}</td>
            <td>{$row['school_year']}</td>
            <td>{$row['date_enrolled']}</td>
            <td class='actions'>
              <a href='edit_enrollment.php?id={$row['enrollment_id']}' class='edit'><i class='fas fa-edit'></i></a>
              <a href='delete_enrollment.php?id={$row['enrollment_id']}' class='delete' onclick='return confirm(\"Are you sure you want to delete this enrollment?\");'><i class='fas fa-trash-alt'></i></a>
            </td>
          </tr>";
  }

  echo "</table>";
  ?>
</div>

</script>

<style>
.container {
  max-width: 1000px;
  margin: 20px auto;
}

.subject-form, .schedule-form {
  margin-top: 20px;
  padding: 15px;
  border: 1px solid #ccc;
  border-radius: 8px;
  background: #f9f9f9;
}

.subject-list, .schedule-list {
  margin-top: 10px;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  background: #fafafa;
  max-height: 250px;
  overflow-y: auto;
}

.subject-item, .schedule-item {
  display: block;
  margin: 4px 0;
  cursor: pointer;
}

.preview-box {
  margin-top: 15px;
  padding: 10px;
  border: 1px solid #007bff;
  border-radius: 8px;
  background: #f0f8ff;
}

.preview-box h4 {
  margin: 0 0 8px;
  color: #007bff;
}

#selectedList {
  list-style: none;
  padding-left: 15px;
}

.student-link {
  color: #007bff;
  text-decoration: none;
  font-weight: 500;
}
.student-link:hover {
  text-decoration: underline;
}

.success {
  color: green;
  font-weight: 500;
  margin-top: 15px;
}

.error {
  color: red;
  font-weight: 500;
  margin-top: 15px;
}

/* Table */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 25px;
  font-size: 14px;
}

table, th, td {
  border: 1px solid #ddd;
}

th, td {
  padding: 10px;
  text-align: left;
}

th {
  background-color: #007bff;
  color: white;
}

/* Action Buttons */
.actions {
  display: flex;
  justify-content: center;
  gap: 10px;
}

.actions a {
  width: 40px;
  height: 40px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  color: white;
  text-decoration: none;
  font-size: 18px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.2);
  transition: transform 0.15s ease, box-shadow 0.2s ease;
}

.actions a.edit {
  background: linear-gradient(145deg, #007bff, #0062cc);
}

.actions a.delete {
  background: linear-gradient(145deg, #dc3545, #b02a37);
}

.actions a:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 6px rgba(0,0,0,0.25);
}
.status-form select {
  padding: 5px;
  border-radius: 5px;
  border: 1px solid #ccc;
  background: #f9f9f9;
  font-size: 13px;
}

.status-form select:focus {
  outline: none;
  border-color: #007bff;
}
</style>
