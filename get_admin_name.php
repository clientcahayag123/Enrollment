<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['admin'])) {
    exit;
}

$username = $_SESSION['admin'];
$query = "SELECT name FROM admins WHERE username = '$username'";
$result = $conn->query($query);
$data = $result->fetch_assoc();

echo htmlspecialchars($data['name'] ?? $username);
?>
