<?php 
session_start();
include('db_connect.php');

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students | Enrollment Management System</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="style.css">

  <style>
    /* =================== MODERN ACTION BUTTONS =================== */
    .action-buttons {
      display: flex;
      gap: 8px;
      justify-content: center;
    }

    .icon-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      border: none;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.2s ease;
      text-decoration: none;
    }

    .edit-btn {
      background-color: #e8f0ff;
      color: #0d6efd;
      border: 1px solid #bcd0ff;
    }
    .edit-btn:hover {
      background-color: #0d6efd;
      color: white;
    }

    .delete-btn {
      background-color: #fff0f0;
      color: #dc3545;
      border: 1px solid #f5c2c7;
    }
    .delete-btn:hover {
      background-color: #dc3545;
      color: white;
    }

    table td.actions {
      text-align: center;
    }

    /* =================== MODAL STYLES =================== */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.4);
    }

    .modal-content {
      background-color: #fff;
      margin: 8% auto;
      padding: 20px;
      border-radius: 10px;
      width: 500px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    .modal-content h3 {
      margin-top: 0;
      color: #007bff;
    }

    .close-btn {
      float: right;
      font-size: 20px;
      font-weight: bold;
      cursor: pointer;
      color: #333;
    }
    .close-btn:hover {
      color: red;
    }

    input, select {
      margin-bottom: 10px;
    }

    .success {
      color: green;
      font-weight: 500;
    }
    .error {
      color: red;
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="layout">
  <!-- Sidebar -->
  <?php include('includes/sidebar.php'); ?>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <h2>Enrolled Student</h2>

      <!-- Add Student Form -->
      <form method="POST">
        <input type="text" name="student_no" placeholder="Student No" required>
        <input type="text" name="lastname" placeholder="Last Name" required>
        <input type="text" name="firstname" placeholder="First Name" required>
        <input type="text" name="middlename" placeholder="Middle Name">

        <select name="gender" required>
          <option value="">Select Gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>

        <input type="date" name="birthdate" required>
        <input type="text" name="address" placeholder="Address">
        <input type="text" name="contact_no" placeholder="Contact No">

        <button type="submit" name="add">Enroll Student</button>
      </form>

      <?php
      // ========== ADD STUDENT ==========
      if(isset($_POST['add'])){
        $student_no = trim($_POST['student_no']);
        $lastname = trim($_POST['lastname']);
        $firstname = trim($_POST['firstname']);
        $middlename = trim($_POST['middlename']);
        $gender = trim($_POST['gender']);
        $birthdate = trim($_POST['birthdate']);
        $address = trim($_POST['address']);
        $contact_no = trim($_POST['contact_no']);

        $sql = "INSERT INTO students (student_no, lastname, firstname, middlename, gender, birthdate, address, contact_no)
                VALUES ('$student_no', '$lastname', '$firstname', '$middlename', '$gender', '$birthdate', '$address', '$contact_no')";

        if($conn->query($sql)){
          echo "<p class='success'>Student added successfully!</p>";
        } else {
          echo "<p class='error'>Error adding student: " . $conn->error . "</p>";
        }
      }

      // ========== DELETE STUDENT (FIXED) ==========
      if (isset($_GET['delete'])) {
          $id = intval($_GET['delete']);

          $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
          $stmt->bind_param("i", $id);

          if ($stmt->execute()) {
              echo "<script>
                      alert('Student deleted successfully!');
                      window.location.href = 'students.php';
                    </script>";
          } else {
              echo "<script>
                      alert('Error deleting student. Please try again.');
                      window.location.href = 'students.php';
                    </script>";
          }

          $stmt->close();
      }

      // ========== EDIT STUDENT ==========
      if(isset($_POST['update'])){
        $student_id = $_POST['student_id'];
        $student_no = $_POST['student_no'];
        $lastname = $_POST['lastname'];
        $firstname = $_POST['firstname'];
        $middlename = $_POST['middlename'];
        $gender = $_POST['gender'];
        $birthdate = $_POST['birthdate'];
        $address = $_POST['address'];
        $contact_no = $_POST['contact_no'];

        $update = "UPDATE students SET 
                   student_no='$student_no', lastname='$lastname', firstname='$firstname',
                   middlename='$middlename', gender='$gender', birthdate='$birthdate',
                   address='$address', contact_no='$contact_no'
                   WHERE student_id='$student_id'";
        if($conn->query($update)){
          echo "<p class='success'>Student updated successfully!</p>";
        } else {
          echo "<p class='error'>Error updating student: " . $conn->error . "</p>";
        }
      }

      // ========== FETCH STUDENTS ==========
      $result = $conn->query("SELECT * FROM students");

      echo "<table>
              <tr>
                <th>Student No</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Birthdate</th>
                <th>Address</th>
                <th>Contact No</th>
                <th>Actions</th>
              </tr>";

      while($row = $result->fetch_assoc()){
        echo "<tr>
                <td>{$row['student_no']}</td>
                <td>{$row['firstname']} {$row['middlename']} {$row['lastname']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['birthdate']}</td>
                <td>{$row['address']}</td>
                <td>{$row['contact_no']}</td>
                <td class='actions'>
                  <div class='action-buttons'>
                    <a href='#' class='icon-btn edit-btn' title='Edit' onclick='openEditModal(" . json_encode($row) . ")'>✏️</a>
                    <a href='?delete={$row['student_id']}' class='icon-btn delete-btn' title='Delete' onclick=\"return confirm('Are you sure you want to delete this student?');\">🗑️</a>
                  </div>
                </td>
              </tr>";
      }

      echo "</table>";
      ?>
    </div>
  </main>
</div>

<!-- =================== EDIT MODAL =================== -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" onclick="closeModal()">&times;</span>
    <h3>Edit Student</h3>
    <form method="POST">
      <input type="hidden" name="student_id" id="edit_student_id">
      <input type="text" name="student_no" id="edit_student_no" placeholder="Student No" required>
      <input type="text" name="lastname" id="edit_lastname" placeholder="Last Name" required>
      <input type="text" name="firstname" id="edit_firstname" placeholder="First Name" required>
      <input type="text" name="middlename" id="edit_middlename" placeholder="Middle Name">
      <select name="gender" id="edit_gender" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>
      <input type="date" name="birthdate" id="edit_birthdate" required>
      <input type="text" name="address" id="edit_address" placeholder="Address">
      <input type="text" name="contact_no" id="edit_contact_no" placeholder="Contact No">
      <button type="submit" name="update">Save Changes</button>
    </form>
  </div>
</div>

<script>
function openEditModal(student) {
  document.getElementById('edit_student_id').value = student.student_id;
  document.getElementById('edit_student_no').value = student.student_no;
  document.getElementById('edit_lastname').value = student.lastname;
  document.getElementById('edit_firstname').value = student.firstname;
  document.getElementById('edit_middlename').value = student.middlename;
  document.getElementById('edit_gender').value = student.gender;
  document.getElementById('edit_birthdate').value = student.birthdate;
  document.getElementById('edit_address').value = student.address;
  document.getElementById('edit_contact_no').value = student.contact_no;
  document.getElementById('editModal').style.display = 'block';
}

function closeModal() {
  document.getElementById('editModal').style.display = 'none';
}

window.onclick = function(event) {
  if (event.target == document.getElementById('editModal')) {
    closeModal();
  }
}
</script>

</body>
</html>
