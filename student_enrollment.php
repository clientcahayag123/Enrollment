<?php 
include('db_connect.php'); 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enrollment Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
  <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-gray-700 mb-4 text-center">Enrollment Form</h2>

    <?php
    if (isset($_POST['enroll'])) {
      $lastname = $_POST['lastname'];
      $firstname = $_POST['firstname'];
      $middlename = $_POST['middlename'];
      $gender = $_POST['gender'];
      $birthdate = $_POST['birthdate'];
      $age = $_POST['age'];
      $email_address = $_POST['email_address'];
      $contact_no = $_POST['contact_no'];
      $address = $_POST['address'];
      $course = $_POST['course'];
      $year_level = $_POST['year_level'];
      $previous_school = $_POST['previous_school'];
      $school_year = $_POST['school_year'];
      $guardian_name = $_POST['guardian_name'];
      $guardian_contact = $_POST['guardian_contact'];
      $relationship = $_POST['relationship'];

      // Upload directory
      $upload_dir = "uploads/";
      if (!is_dir($upload_dir)) mkdir($upload_dir);

      // File uploads
      $form138 = $upload_dir . basename($_FILES["form138"]["name"]);
      $valid_id = $upload_dir . basename($_FILES["valid_id"]["name"]);
      $good_moral = $upload_dir . basename($_FILES["good_moral"]["name"]);

      move_uploaded_file($_FILES["form138"]["tmp_name"], $form138);
      move_uploaded_file($_FILES["valid_id"]["tmp_name"], $valid_id);
      move_uploaded_file($_FILES["good_moral"]["tmp_name"], $good_moral);

      // Insert into enrollment_application
      $sql = "INSERT INTO enrollment_application 
              (lastname, firstname, middlename, gender, birthdate, age, email_address, contact_no, address, 
               course, year_level, previous_school, school_year, guardian_name, guardian_contact, relationship, 
               form138, valid_id, good_moral, status, date_submitted)
              VALUES 
              ('$lastname','$firstname','$middlename','$gender','$birthdate','$age','$email_address','$contact_no','$address',
               '$course','$year_level','$previous_school','$school_year','$guardian_name','$guardian_contact','$relationship',
               '$form138','$valid_id','$good_moral','Pending', NOW())";

      if ($conn->query($sql)) {
        echo "
        <div class='text-center'>
          <h2 class='text-green-700 text-2xl font-semibold mb-2'>✅ Enrollment Submitted Successfully!</h2>
          <p class='text-gray-600 mb-4'>Your application has been recorded and is now under review.</p>
          <a href='student_enrollment.php' class='bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded'>Return</a>
        </div>";
        exit();
      } else {
        echo "<div class='text-red-600 text-center font-semibold'>Error: " . $conn->error . "</div>";
      }
    } else {
    ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">
      <!-- Personal Information -->
      <h3 class="text-lg font-semibold text-gray-700 border-b pb-2">Personal Information</h3>
      <div class="grid grid-cols-3 gap-4">
        <input type="text" name="lastname" placeholder="Last Name" class="border p-2 rounded" required>
        <input type="text" name="firstname" placeholder="First Name" class="border p-2 rounded" required>
        <input type="text" name="middlename" placeholder="Middle Name" class="border p-2 rounded">
      </div>

      <div class="grid grid-cols-3 gap-4">
        <select name="gender" class="border p-2 rounded" required>
          <option value="">Select Gender</option>
          <option>Male</option>
          <option>Female</option>
        </select>
        <input type="date" name="birthdate" class="border p-2 rounded" required>
        <input type="text" name="age" placeholder="Age" class="border p-2 rounded">
      </div>

      <input type="email" name="email_address" placeholder="Email Address" class="border p-2 rounded w-full" required>
      <input type="text" name="contact_no" placeholder="Contact Number" class="border p-2 rounded w-full" required>
      <input type="text" name="address" placeholder="Complete Address" class="border p-2 rounded w-full" required>

      <!-- Academic Information -->
      <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mt-6">Academic Information</h3>
      <div class="grid grid-cols-2 gap-4">
        <select name="course" class="border p-2 rounded" required>
          <option value="">Select Course / Strand</option>
          <option value="STEM">STEM (Science, Technology, Engineering, and Mathematics)</option>
          <option value="ABM">ABM (Accountancy, Business, and Management)</option>
          <option value="HUMSS">HUMSS (Humanities and Social Sciences)</option>
          <option value="TVL">TVL (Technical-Vocational-Livelihood)</option>
          <option value="ICT">ICT (Information and Communications Technology)</option>
          <option value="GAS">GAS (General Academic Strand)</option>
        </select>

        <select name="year_level" class="border p-2 rounded" required>
          <option value="">Select Year Level</option>
          <option value="Grade 11">Grade 11</option>
          <option value="Grade 12">Grade 12</option>
          <option value="1st Year">1st Year</option>
          <option value="2nd Year">2nd Year</option>
          <option value="3rd Year">3rd Year</option>
          <option value="4th Year">4th Year</option>
        </select>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <input type="text" name="previous_school" placeholder="Previous School Attended" class="border p-2 rounded">

        <select name="school_year" class="border p-2 rounded">
          <option value="">Select Last School Year Attended</option>
          <?php
            $current_year = date("Y");
            for ($i = 0; $i < 10; $i++) {
              $sy_start = $current_year - $i - 1;
              $sy_end = $current_year - $i;
              echo "<option value='{$sy_start}-{$sy_end}'>{$sy_start}-{$sy_end}</option>";
            }
          ?>
        </select>
      </div>

      <!-- Parent / Guardian Information -->
      <h3 class="text-lg font-semibold text-gray-700 border-b pb-2 mt-6">Parent / Guardian Information</h3>
      <input type="text" name="guardian_name" placeholder="Parent/Guardian Full Name" class="border p-2 rounded w-full" required>
      <input type="text" name="guardian_contact" placeholder="Parent/Guardian Contact Number" class="border p-2 rounded w-full" required>
      <input type="text" name="relationship" placeholder="Relationship to Student" class="border p-2 rounded w-full">

      <!-- Document Uploads -->
      <h3 class="text-lg font-semibold mt-6 text-gray-700 border-b pb-2">Upload Required Documents</h3>
      <div>
        <label class="block text-gray-600">Form 138 (Report Card)</label>
        <input type="file" name="form138" class="mt-1" required>
      </div>
      <div>
        <label class="block text-gray-600">Valid ID</label>
        <input type="file" name="valid_id" class="mt-1" required>
      </div>
      <div>
        <label class="block text-gray-600">Good Moral Certificate</label>
        <input type="file" name="good_moral" class="mt-1" required>
      </div>

      <button type="submit" name="enroll" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 mt-6">
        Submit Enrollment
      </button>
    </form>

    <?php } // end if else ?>
  </div>
</body>
</html>
