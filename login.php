<?php
session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "powerup_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Search for user
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['user'] = $username;
        header("Location: HomePage.php");
        exit();
    } else {
        echo "<script>alert('Wrong password!'); window.location.href='LoginPage.html';</script>";
    }
} else {
    echo "<script>alert('User not found!'); window.location.href='LoginPage.html';</script>";
}

$conn->close();
?>
