<?php
session_start();
include('db_connect.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            $_SESSION['admin_name'] = $row['name'] ?? $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Invalid username or password.";
        }
    } else {
        $message = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PONRSHS | Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- IMPORTANT: CSS FILE -->
    <link rel="stylesheet" href="login.css?v=1">
</head>
<body>

<div class="login-page">
    <div class="login-card">

        <div class="login-header">
            <img src="pedro3.png" alt="School Logo">
            <h1>PONRSHS</h1>
            <p>Enrollment System</p>
        </div>

        <div class="login-content">
            <h2>Administrator Login</h2>

            <?php if (!empty($message)): ?>
                <div class="alert-error">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>

                <button type="submit" class="btn-login">Sign In</button>

                <div class="login-footer">
                    <a href="forgot_password.php">Forgot password?</a>
                </div>
            </form>
        </div>

    </div>
</div>

</body>
</html>
