<?php
$servername = "localhost";
$username = "root";   // default in XAMPP
$password = "";       // leave empty unless you set one
$dbname = "enrollment_db";  // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
