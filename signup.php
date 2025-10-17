<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "powerup_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Get user inputs
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$entered_code = $_POST['code'];

// Check if code matches
if ($_SESSION['verification_code'] == $entered_code) {
    // proceed to save user in DB
} else {
    echo "❌ Wrong verification code. Please try again. <a href='SignupPage.html'>Back to Sign Up</a>";
    exit();
}
// Hash password (for security)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert user into database
$sql = "INSERT INTO users (username, password, email) VALUES ('$username', '$hashed_password', '$email')";

if ($conn->query($sql) === TRUE) {
    unset($_SESSION['verify_code']); // clear the code after use
header("Location: LoginPage.html");
exit();    // redirect to login
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
