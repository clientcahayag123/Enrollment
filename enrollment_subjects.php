<?php include('db_connect.php'); ?>
<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Assign Subjects to Enrollment</h2>
  <form method="POST">
    <select name="enrollment_id" required>
      <option value="">Select Enrollment</option>
      <?php
        $enrollments = $conn->query("SELECT e.*, s.firstname, s.lastname 
                                     FROM enrollments e
                                     LEFT JOIN students s ON e.student_id = s.student_id");
        while($e = $enrollments->fetch_assoc()){
          echo "<option value='{$e['enrollment_id']}'>[{$e['enrollment_id']}] {$e['firstname']} {$e['lastname']}</option>";
        }
      ?>
    </select>

    <select name="subject_id" required>
      <option value="">Select Subject</option>
      <?php
        $subjects = $conn->query("SELECT * FROM subjects");
        while($sub = $subjects->fetch_assoc()){
          echo "<option value='{$sub['subject_id']}'>{$sub['subject_name']}</option>";
        }
      ?>
    </select>

    <button type="submit" name="add">Assign Subject</button>
  </form>

  <?php
  if(isset($_POST['add'])){
    $sql = "INSERT INTO enrollment_subjects (enrollment_id, subject_id)
            VALUES ('{$_POST['enrollment_id']}', '{$_POST['subject_id']}')";
    if($conn->query($sql)){
      echo "<p class='success'>✅ Subject assigned successfully!</p>";
    }
  }

  $result = $conn->query("SELECT es.*, e.enrollment_id, s.subject_name, st.firstname, st.lastname
                          FROM enrollment_subjects es
                          LEFT JOIN enrollments e ON es.enrollment_id = e.enrollment_id
                          LEFT JOIN subjects s ON es.subject_id = s.subject_id
                          LEFT JOIN students st ON e.student_id = st.student_id");

  echo "<table><tr><th>ID</th><th>Enrollment</th><th>Student</th><th>Subject</th></tr>";
  while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['enrollment_subject_id']}</td>
            <td>{$row['enrollment_id']}</td>
            <td>{$row['firstname']} {$row['lastname']}</td>
            <td>{$row['subject_name']}</td>
          </tr>";
  }
  echo "</table>";
  ?>
</div>
