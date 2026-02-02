<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// ✅ Handle Delete
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM subjects WHERE subject_id = $delete_id");
    header("Location: subjects.php");
    exit();
}

// ✅ Handle Add
if (isset($_POST['add'])) {
    $subject_code = $conn->real_escape_string(trim($_POST['subject_code']));
    $subject_name = $conn->real_escape_string(trim($_POST['subject_name']));
    $units = intval($_POST['units']);
    $course_id = intval($_POST['course_id']);
    $year_level = $conn->real_escape_string(trim($_POST['year_level']));
    $semester = $conn->real_escape_string(trim($_POST['semester']));

    $sql = "INSERT INTO subjects (subject_code, subject_name, units, course_id, year_level, semester)
            VALUES ('$subject_code', '$subject_name', '$units', '$course_id', '$year_level', '$semester')";
    $conn->query($sql);
    header("Location: subjects.php");
    exit();
}

// ✅ Handle Update
if (isset($_POST['update'])) {
    $subject_id = intval($_POST['subject_id']);
    $subject_code = $conn->real_escape_string(trim($_POST['subject_code']));
    $subject_name = $conn->real_escape_string(trim($_POST['subject_name']));
    $units = intval($_POST['units']);
    $course_id = intval($_POST['course_id']);
    $year_level = $conn->real_escape_string(trim($_POST['year_level']));
    $semester = $conn->real_escape_string(trim($_POST['semester']));

    $conn->query("UPDATE subjects SET 
                  subject_code='$subject_code',
                  subject_name='$subject_name',
                  units='$units',
                  course_id='$course_id',
                  year_level='$year_level',
                  semester='$semester'
                  WHERE subject_id=$subject_id");
    header("Location: subjects.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Subjects | Enrollment Management System</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="style.css">

  <!-- ✅ Working Font Awesome CDN (for icons) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    .success { color: green; font-weight: bold; margin: 10px 0; }
    .error { color: red; font-weight: bold; margin: 10px 0; }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      font-size: 14px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #007bff;
      color: white;
    }

    .actions {
      display: flex;
      justify-content: center;
      gap: 10px;
    }
    .actions a {
      font-size: 16px;
      padding: 6px 10px;
      border-radius: 50%;
      color: white;
      text-decoration: none;
      transition: 0.2s ease;
      width: 34px;
      height: 34px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .actions a.edit {
      background-color: #007bff;
    }
    .actions a.edit:hover {
      background-color: #0056b3;
    }
    .actions a.delete {
      background-color: #dc3545;
    }
    .actions a.delete:hover {
      background-color: #a71d2a;
    }

    form input, form select, form button {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    form button {
      background: #1fad1fff;
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }
    form button:hover {
      background: #0056b3;
    }

    h3 {
      background: #003366;
      color: white;
      padding: 8px;
      border-radius: 4px;
      margin-top: 25px;
    }
  </style>
</head>
<body>

<div class="layout">
  <?php include('includes/sidebar.php'); ?>

  <main class="main-content">
    <div class="container">
      <h2>Subject Management</h2>

      <!-- Add/Edit Form -->
      <form method="POST">
        <?php
        if (isset($_GET['edit_id'])) {
            $edit_id = intval($_GET['edit_id']);
            $edit = $conn->query("SELECT * FROM subjects WHERE subject_id = $edit_id")->fetch_assoc();
            echo "<input type='hidden' name='subject_id' value='{$edit['subject_id']}'>";
        }
        ?>
        <input type="text" name="subject_code" placeholder="Subject Code" value="<?= isset($edit) ? $edit['subject_code'] : '' ?>" required>
        <input type="text" name="subject_name" placeholder="Subject Name" value="<?= isset($edit) ? $edit['subject_name'] : '' ?>" required>
        <input type="number" name="units" placeholder="Units" value="<?= isset($edit) ? $edit['units'] : '' ?>" required>

        <select name="course_id" required>
          <option value="">Select Course</option>
          <?php
          $courses = $conn->query("SELECT * FROM courses");
          while ($c = $courses->fetch_assoc()) {
              $selected = (isset($edit) && $edit['course_id'] == $c['course_id']) ? 'selected' : '';
              echo "<option value='{$c['course_id']}' $selected>{$c['course_name']}</option>";
          }
          ?>
        </select>

        <select name="year_level" required>
          <option value="">Select Year Level</option>
          <?php
          $levels = ["1st Year", "2nd Year", "3rd Year", "4th Year"];
          foreach ($levels as $level) {
              $sel = (isset($edit) && $edit['year_level'] == $level) ? 'selected' : '';
              echo "<option value='$level' $sel>$level</option>";
          }
          ?>
        </select>

        <select name="semester" required>
          <option value="">Select Semester</option>
          <?php
          $semesters = ["1st Semester", "2nd Semester"];
          foreach ($semesters as $sem) {
              $sel = (isset($edit) && $edit['semester'] == $sem) ? 'selected' : '';
              echo "<option value='$sem' $sel>$sem</option>";
          }
          ?>
        </select>

        <button type="submit" name="<?= isset($edit) ? 'update' : 'add' ?>">
          <?= isset($edit) ? 'Update Subject' : 'Add Subject' ?>
        </button>
      </form>

      <!-- Subjects Table -->
      <h3>All Subjects</h3>
      <?php
      $result = $conn->query("
        SELECT s.*, c.course_name 
        FROM subjects s 
        LEFT JOIN courses c ON s.course_id = c.course_id
        ORDER BY s.subject_id DESC
      ");

      if ($result->num_rows > 0) {
          echo "<table>
                  <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Subject</th>
                    <th>Units</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Semester</th>
                    <th>Actions</th>
                  </tr>";
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['subject_id']}</td>
                      <td>{$row['subject_code']}</td>
                      <td>{$row['subject_name']}</td>
                      <td>{$row['units']}</td>
                      <td>{$row['course_name']}</td>
                      <td>{$row['year_level']}</td>
                      <td>{$row['semester']}</td>
                      <td class='actions'>
                        <a href='subjects.php?edit_id={$row['subject_id']}' class='edit' title='Edit'>
                          <i class='fa-solid fa-pen-to-square'></i>
                        </a>
                        <a href='subjects.php?delete_id={$row['subject_id']}' class='delete' title='Delete' onclick='return confirm(\"Are you sure you want to delete this subject?\")'>
                          <i class='fa-solid fa-trash'></i>
                        </a>
                      </td>
                    </tr>";
          }
          echo "</table>";
      } else {
          echo "<p>No subjects added yet.</p>";
      }
      ?>
    </div>
  </main>
</div>

</body>
</html>
