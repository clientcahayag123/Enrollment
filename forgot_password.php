<?php
include("db_connect.php");
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $security_answer = trim($_POST['security_answer']);

    // ✅ Fixed security answer
    $correct_answer = "iloveyouvirus";

    // Check if username exists
    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0 && strcasecmp($security_answer, $correct_answer) === 0) {
        // ✅ Update password if correct answer
        $update_sql = "UPDATE admins SET password = ? WHERE username = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ss", $new_password, $username);
        $update_stmt->execute();

        $message = "✅ Password has been reset successfully!";
    } else {
        $message = "❌ Invalid username or security answer.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: #f4f6f9;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .reset-container {
      display: flex;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      width: 850px;
      max-width: 95%;
    }

    .reset-left {
      background: #003366;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      flex: 1;
      padding: 40px;
    }

    .reset-left img {
      width: 150px;
      height: auto;
      border-radius: 10px;
    }

    .reset-right {
      flex: 1;
      padding: 50px 40px;
    }

    .reset-right h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #003366;
    }

    .message {
      text-align: center;
      margin-bottom: 15px;
      font-weight: 500;
    }
    .message.success { color: #2e8b57; }
    .message.error { color: #c0392b; }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      font-size: 14px;
      font-weight: 600;
      color: #333;
    }

    input[type="text"],
    input[type="password"] {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      transition: border-color 0.3s;
    }

    input:focus {
      border-color: #003366;
    }

    .btn-login {
      background: #003366;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s;
    }

    .btn-login:hover {
      background: #00509e;
    }

    .forgot {
      text-align: center;
      display: block;
      margin-top: 10px;
      color: #003366;
      text-decoration: none;
      font-size: 14px;
    }

    .forgot:hover {
      text-decoration: underline;
    }

    @media (max-width: 700px) {
      .reset-container {
        flex-direction: column;
      }
      .reset-left {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<div class="reset-container">
  <div class="reset-left">
    <img src="logo.png" alt="School Logo">
  </div>

  <div class="reset-right">
    <h2>Reset Password</h2>

    <?php if ($message): ?>
      <p class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
        <?= htmlspecialchars($message) ?>
      </p>
    <?php endif; ?>

    <form method="POST" action="">
      <label>Username</label>
      <input type="text" name="username" placeholder="Enter Username" required>

      <label>Security Answer</label>
      <input type="text" name="security_answer" placeholder="Enter Security Answer" required>

      <label>New Password</label>
      <input type="password" name="new_password" placeholder="Enter New Password" required>

      <button type="submit" class="btn-login">Reset Password</button>
      <a href="login.php" class="forgot">Back to Login</a>
    </form>
  </div>
</div>

</body>
</html>
