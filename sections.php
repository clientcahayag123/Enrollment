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
    $conn->query("DELETE FROM sections WHERE section_id = $delete_id");
    header("Location: sections.php");
    exit();
}

// ✅ Handle Add
if (isset($_POST['add'])) {
    $section_name = $conn->real_escape_string(trim($_POST['section_name']));
    $course_id = intval($_POST['course_id']);

    $sql = "INSERT INTO sections (section_name, course_id) VALUES ('$section_name', '$course_id')";
    $conn->query($sql);
    header("Location: sections.php");
    exit();
}

// ✅ Handle Update
if (isset($_POST['update'])) {
    $section_id = intval($_POST['section_id']);
    $section_name = $conn->real_escape_string(trim($_POST['section_name']));
    $course_id = intval($_POST['course_id']);

    $conn->query("UPDATE sections SET section_name='$section_name', course_id='$course_id' WHERE section_id=$section_id");
    header("Location: sections.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sections | Enrollment Management System</title>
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
      background-color: #003366;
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
      <h2>Section Management</h2>

      <!-- Add/Edit Form -->
      <form method="POST">
        <?php
        if (isset($_GET['edit_id'])) {
            $edit_id = intval($_GET['edit_id']);
            $edit = $conn->query("SELECT * FROM sections WHERE section_id = $edit_id")->fetch_assoc();
            echo "<input type='hidden' name='section_id' value='{$edit['section_id']}'>";
        }
        ?>
        <input type="text" name="section_name" placeholder="Section Name (e.g., BSIT-3A)" value="<?= isset($edit) ? $edit['section_name'] : '' ?>" required>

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

        <button type="submit" name="<?= isset($edit) ? 'update' : 'add' ?>">
          <?= isset($edit) ? 'Update Section' : 'Add Section' ?>
        </button>
      </form>

      <!-- Sections Table -->
      <h3>All Sections</h3>
      <?php
      $result = $conn->query("
        SELECT s.*, c.course_name 
        FROM sections s 
        LEFT JOIN courses c ON s.course_id = c.course_id
        ORDER BY s.section_id DESC
      ");

      if ($result->num_rows > 0) {
          echo "<table>
                  <tr>
                    <th>ID</th>
                    <th>Section Name</th>
                    <th>Course</th>
                    <th>Actions</th>
                  </tr>";
          while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['section_id']}</td>
                      <td>{$row['section_name']}</td>
                      <td>{$row['course_name']}</td>
                      <td class='actions'>
                        <a href='sections.php?edit_id={$row['section_id']}' class='edit' title='Edit'>
                          <i class='fa-solid fa-pen-to-square'></i>
                        </a>
                        <a href='sections.php?delete_id={$row['section_id']}' class='delete' title='Delete' onclick='return confirm(\"Are you sure you want to delete this section?\")'>
                          <i class='fa-solid fa-trash'></i>
                        </a>
                      </td>
                    </tr>";
          }
          echo "</table>";
      } else {
          echo "<p>No sections added yet.</p>";
      }
      ?>
    </div>
  </main>
</div>

</body>
</html>
