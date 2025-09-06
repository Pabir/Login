<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "login_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get input
$username = $_POST['username'];
$password = md5($_POST['password']); // hash for security

// Check user
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $_SESSION['username'] = $username;
    header("Location: welcome.php");
    exit();
} else {
    echo "<script>alert('Invalid username or password!'); window.location='index.html';</script>";
}

$conn->close();
?>
