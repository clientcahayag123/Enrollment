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
    $conn->query("DELETE FROM courses WHERE course_id = $delete_id");
    header("Location: courses.php");
    exit();
}

// ✅ Handle Add
if (isset($_POST['add'])) {
    $course_code = $conn->real_escape_string(trim($_POST['course_code']));
    $course_name = $conn->real_escape_string(trim($_POST['course_name']));
    $description = $conn->real_escape_string(trim($_POST['description']));

    $sql = "INSERT INTO courses (course_code, course_name, description)
            VALUES ('$course_code', '$course_name', '$description')";
    $conn->query($sql);
    header("Location: courses.php");
    exit();
}

// ✅ Handle Update
if (isset($_POST['update'])) {
    $course_id = intval($_POST['course_id']);
    $course_code = $conn->real_escape_string(trim($_POST['course_code']));
    $course_name = $conn->real_escape_string(trim($_POST['course_name']));
    $description = $conn->real_escape_string(trim($_POST['description']));

    $conn->query("UPDATE courses SET 
                  course_code='$course_code',
                  course_name='$course_name',
                  description='$description'
                  WHERE course_id=$course_id");
    header("Location: courses.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Courses | Enrollment Management System</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="style.css">

  <!-- ✅ Font Awesome for icons -->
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

    form input, form textarea, form button {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    form button {
      background: ##00FF00;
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
      <h2>Course Management</h2>

      <!-- Add/Edit Form -->
      <form method="POST">
        <?php
        if (isset($_GET['edit_id'])) {
            $edit_id = intval($_GET['edit_id']);
            $edit = $conn->query("SELECT * FROM courses WHERE course_id = $edit_id")->fetch_assoc();
            echo "<input type='hidden' name='course_id' value='{$edit['course_id']}'>";
        }
        ?>
        <input type="text" name="course_code" placeholder="Course Code (e.g., BSIT101)" value="<?= isset($edit) ? $edit['course_code'] : '' ?>" required>
        <input type="text" name="course_name" placeholder="Course Name" value="<?= isset($edit) ? $edit['course_name'] : '' ?>" required>
        <textarea name="description" placeholder="Description" rows="3"><?= isset($edit) ? $edit['description'] : '' ?></textarea>

        <button type="submit" name="<?= isset($edit) ? 'update' : 'add' ?>">
          <?= isset($edit) ? 'Update Course' : 'Add Course' ?>
        </button>
      </form>

      <!-- ✅ Courses Table -->
      <h3>All Courses</h3>
      <?php
      $result = $conn->query("SELECT * FROM courses ORDER BY course_id DESC");

      if ($result->num_rows > 0) {
          echo "<table>
                  <tr>
                    <th>Code</th>
                    <th>Course Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                  </tr>";
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['course_code']}</td>
                      <td>{$row['course_name']}</td>
                      <td>{$row['description']}</td>
                      <td class='actions'>
                        <a href='courses.php?edit_id={$row['course_id']}' class='edit' title='Edit'>
                          <i class='fa-solid fa-pen-to-square'></i>
                        </a>
                        <a href='courses.php?delete_id={$row['course_id']}' class='delete' title='Delete' onclick='return confirm(\"Are you sure you want to delete this course?\")'>
                          <i class='fa-solid fa-trash'></i>
                        </a>
                      </td>
                    </tr>";
          }
          echo "</table>";
      } else {
          echo "<p>No courses added yet.</p>";
      }
      ?>
    </div>
  </main>
</div>

</body>
</html>
