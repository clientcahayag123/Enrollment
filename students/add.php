<?php
include '../db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_no = $_POST['student_no'];
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $address = $_POST['address'];
    $contact_no = $_POST['contact_no'];

    $sql = "INSERT INTO students (student_no, lastname, firstname, middlename, gender, birthdate, address, contact_no)
            VALUES ('$student_no', '$lastname', '$firstname', '$middlename', '$gender', '$birthdate', '$address', '$contact_no')";
    
    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Student</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
  <h2>Add New Student</h2>

  <form method="POST">
    <label>Student No:</label>
    <input type="text" name="student_no" required>

    <label>Last Name:</label>
    <input type="text" name="lastname" required>

    <label>First Name:</label>
    <input type="text" name="firstname" required>

    <label>Middle Name:</label>
    <input type="text" name="middlename">

    <label>Gender:</label>
    <select name="gender" required>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>

    <label>Birthdate:</label>
    <input type="date" name="birthdate" required>

    <label>Address:</label>
    <input type="text" name="address" required>

    <label>Contact No:</label>
    <input type="text" name="contact_no">

    <button type="submit" class="btn-save">Save</button>
  </form>
</div>
</body>
</html>
