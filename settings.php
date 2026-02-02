<?php
// session_start();
include('db_connect.php');

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['admin'];

// Fetch current admin details
$query = "SELECT * FROM admins WHERE username = '$username'";
$result = $conn->query($query);
$admin = $result->fetch_assoc();

$message = "";

// Handle profile update
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);

    // ✅ Update only the name since your table only has admin_id, username, password, security_question, and security_answer
    $update = "UPDATE admins SET name='$name' WHERE username='$username'";

    if ($conn->query($update)) {
        $_SESSION['admin_name'] = $name; // ✅ Update session so it reflects instantly in dashboard
        $message = "<p class='success'>✅ Profile name updated successfully!</p>";
        $admin['name'] = $name; // Update local variable for immediate display
    } else {
        $message = "<p class='error'>❌ Failed to update profile. Please try again.</p>";
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $old_pass = md5($_POST['old_password']);
    $new_pass = md5($_POST['new_password']);
    $confirm_pass = md5($_POST['confirm_password']);

    $check = "SELECT * FROM admins WHERE username='$username' AND password='$old_pass'";
    $check_result = $conn->query($check);

    if ($check_result->num_rows == 1) {
        if ($new_pass === $confirm_pass) {
            $update_pass = "UPDATE admins SET password='$new_pass' WHERE username='$username'";
            if ($conn->query($update_pass)) {
                $message = "<p class='success'>🔒 Password changed successfully!</p>";
            } else {
                $message = "<p class='error'>❌ Failed to change password.</p>";
            }
        } else {
            $message = "<p class='error'>⚠️ New passwords do not match!</p>";
        }
    } else {
        $message = "<p class='error'>❌ Incorrect old password!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Settings | Enrollment Management System</title>
  <link rel="stylesheet" href="dashboard.css">
  <style>
    .back-btn {
      display: inline-block;
      background-color: #007bff;
      color: white;
      padding: 8px 14px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      margin-bottom: 15px;
      transition: 0.3s;
    }
    .back-btn:hover {
      background-color: #0056b3;
    }
    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
  </style>
</head>
<body>

<main class="main-content">
  <header class="header">
    <h2>⚙️ Account Settings</h2>
    <!-- ✅ Back Button -->
    
  </header>

  <section class="settings-section">
    <div class="settings-container">
      <?php echo $message; ?>

      <!-- Profile Update -->
      <div class="settings-box">
        <h3>👤 Update Profile</h3>
        <form method="POST" class="settings-form">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($admin['name'] ?? ''); ?>" placeholder="Enter full name" required>
          </div>

          <button type="submit" name="update_profile" class="btn-save">💾 Save Changes</button>
        </form>
      </div>

      <!-- Password Change -->
      <div class="settings-box">
        <h3>🔑 Change Password</h3>
        <form method="POST" class="settings-form">
          <div class="form-group">
            <label>Old Password</label>
            <input type="password" name="old_password" placeholder="Enter old password" required>
          </div>

          <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" placeholder="Enter new password" required>
          </div>

          <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" placeholder="Confirm new password" required>
          </div>

          <button type="submit" name="change_password" class="btn-save">🔐 Update Password</button>
        </form>
      </div>
    </div>
  </section>
</main>

</body>
</html>
