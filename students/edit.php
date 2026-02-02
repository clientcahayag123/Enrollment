<?php
include '../db_connect.php';
session_start();

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$id'");
$row = mysqli_fetch_assoc($query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_no = $_POST['student_no'];
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $address = $_POST['address'];
    $contact_no = $_POST['contact_no'];

    mysqli_query($conn, "UPDATE students SET 
        student_no='$student_no',
        lastname='$lastname',
        firstname='$firstname',
        middlename='$middlename',
        gender='$gender',
        birthdate='$birthdate',
        address='$address',
        contact_no='$contact_no'
        WHERE student_id='$id'");
    
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Student</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php include('../includes/sidebar.php'); ?>

<div class="main-content">
  <h2>Edit Student</h2>

  <form method="POST">
    <label>Student No:</label>
    <input type="text" name="student_no" value="<?= $row['student_no'] ?>" required>

    <label>Last Name:</label>
    <input type="text" name="lastname" value="<?= $row['lastname'] ?>" required>

    <label>First Name:</label>
    <input type="text" name="firstname" value="<?= $row['firstname'] ?>" required>

    <label>Middle Name:</label>
    <input type="text" name="middlename" value="<?= $row['middlename'] ?>">

    <label>Gender:</label>
    <select name="gender" required>
      <option <?= $row['gender']=='Male'?'selected':'' ?>>Male</option>
      <option <?= $row['gender']=='Female'?'selected':'' ?>>Female</option>
    </select>

    <label>Birthdate:</label>
    <input type="date" name="birthdate" value="<?= $row['birthdate'] ?>" required>

    <label>Address:</label>
    <input type="text" name="address" value="<?= $row['address'] ?>" required>

    <label>Contact No:</label>
    <input type="text" name="contact_no" value="<?= $row['contact_no'] ?>">

    <button type="submit" class="btn-save">Update</button>
  </form>
</div>
</body>
</html>
