<?php
// ✅ Prevent session duplication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_connect.php');

// ✅ Ensure only admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// ✅ Handle Delete
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM teachers WHERE teacher_id = $delete_id");
    header("Location: dashboard.php?page=teachers");
    exit();
}

// ✅ Handle Add
if (isset($_POST['add'])) {
    $lastname = $conn->real_escape_string(trim($_POST['lastname']));
    $firstname = $conn->real_escape_string(trim($_POST['firstname']));
    $middlename = $conn->real_escape_string(trim($_POST['middlename']));
    $specialization = $conn->real_escape_string(trim($_POST['specialization']));
    $contact_no = $conn->real_escape_string(trim($_POST['contact_no']));
    $email = $conn->real_escape_string(trim($_POST['email']));

    $sql = "INSERT INTO teachers (lastname, firstname, middlename, specialization, contact_no, email)
            VALUES ('$lastname', '$firstname', '$middlename', '$specialization', '$contact_no', '$email')";
    $conn->query($sql);
    header("Location: dashboard.php?page=teachers");
    exit();
}

// ✅ Handle Update
if (isset($_POST['update'])) {
    $teacher_id = intval($_POST['teacher_id']);
    $lastname = $conn->real_escape_string(trim($_POST['lastname']));
    $firstname = $conn->real_escape_string(trim($_POST['firstname']));
    $middlename = $conn->real_escape_string(trim($_POST['middlename']));
    $specialization = $conn->real_escape_string(trim($_POST['specialization']));
    $contact_no = $conn->real_escape_string(trim($_POST['contact_no']));
    $email = $conn->real_escape_string(trim($_POST['email']));

    $conn->query("UPDATE teachers SET 
                  lastname='$lastname',
                  firstname='$firstname',
                  middlename='$middlename',
                  specialization='$specialization',
                  contact_no='$contact_no',
                  email='$email'
                  WHERE teacher_id=$teacher_id");
    header("Location: dashboard.php?page=teachers");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teachers | Enrollment Management System</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="style.css">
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

    /* ✅ Circle Icon Buttons (Styled like your screenshot) */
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

    form input, form button {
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

    .container {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
      max-width: 900px;
      margin: 20px auto;
    }

  </style>
</head>
<body>

<div class="container">
  <h2>Teacher Management</h2>

  <!-- Add/Edit Form -->
  <form method="POST">
    <?php
    if (isset($_GET['edit_id'])) {
        $edit_id = intval($_GET['edit_id']);
        $edit = $conn->query("SELECT * FROM teachers WHERE teacher_id = $edit_id")->fetch_assoc();
        echo "<input type='hidden' name='teacher_id' value='{$edit['teacher_id']}'>";
    }
    ?>
    <input type="text" name="lastname" placeholder="Last Name" value="<?= isset($edit) ? $edit['lastname'] : '' ?>" required>
    <input type="text" name="firstname" placeholder="First Name" value="<?= isset($edit) ? $edit['firstname'] : '' ?>" required>
    <input type="text" name="middlename" placeholder="Middle Name" value="<?= isset($edit) ? $edit['middlename'] : '' ?>">
    <input type="text" name="specialization" placeholder="Specialization" value="<?= isset($edit) ? $edit['specialization'] : '' ?>" required>
    <input type="text" name="contact_no" placeholder="Contact Number" value="<?= isset($edit) ? $edit['contact_no'] : '' ?>" required>
    <input type="email" name="email" placeholder="Email Address" value="<?= isset($edit) ? $edit['email'] : '' ?>" required>

    <button type="submit" name="<?= isset($edit) ? 'update' : 'add' ?>">
      <?= isset($edit) ? 'Update Teacher' : 'Add Teacher' ?>
    </button>
  </form>

  <!-- Teachers Table -->
  <h3>All Teachers</h3>
  <?php
  $result = $conn->query("SELECT * FROM teachers ORDER BY teacher_id DESC");

  if ($result->num_rows > 0) {
      echo "<table>
              <tr>
                
                <th>Full Name</th>
                <th>Specialization</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Actions</th>
              </tr>";
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  
                  <td>{$row['firstname']} {$row['middlename']} {$row['lastname']}</td>
                  <td>{$row['specialization']}</td>
                  <td>{$row['contact_no']}</td>
                  <td>{$row['email']}</td>
                  <td class='actions'>
                    <a href='dashboard.php?page=teachers&edit_id={$row['teacher_id']}' class='edit' title='Edit'>
                      <i class='fa-solid fa-pen-to-square'></i>
                    </a>
                    <a href='dashboard.php?page=teachers&delete_id={$row['teacher_id']}' class='delete' title='Delete' onclick='return confirm(\"Are you sure you want to delete this teacher?\")'>
                      <i class='fa-solid fa-trash'></i>
                    </a>
                  </td>
                </tr>";
      }
      echo "</table>";
  } else {
      echo "<p>No teachers added yet.</p>";
  }
  ?>
</div>

</body>
</html>
