<?php
include '../db_connect.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Students Management</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
  <h2>👩‍🎓 Student List</h2>
  <a href="add.php" class="btn-add">+ Add New Student</a>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Student No</th>
        <th>Full Name</th>
        <th>Gender</th>
        <th>Birthdate</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $query = "SELECT * FROM students";
      $result = mysqli_query($conn, $query);

      while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
              <td>{$row['student_id']}</td>
              <td>{$row['student_no']}</td>
              <td>{$row['lastname']}, {$row['firstname']} {$row['middlename']}</td>
              <td>{$row['gender']}</td>
              <td>{$row['birthdate']}</td>
              <td>{$row['address']}</td>
              <td>{$row['contact_no']}</td>
              <td>
                  <a href='edit.php?id={$row['student_id']}' class='btn-edit'>Edit</a>
                  <a href='delete.php?id={$row['student_id']}' class='btn-delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
              </td>
          </tr>";
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
