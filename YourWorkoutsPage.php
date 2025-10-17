<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: LoginPage.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Workouts - POWER UP!</title>
<link rel="stylesheet" href="HomePageStyle.css">
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #111;
        color: white;
    }

    .page-title {
        text-align: center;
        margin-top: 30px;
        font-size: 2.5rem;
    }

    .workout-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 40px;
    }

    .workout-box {
        width: 220px;
        height: 280px;
        border-radius: 15px;
        background-color: #222; /* dark background instead of picture */
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: bold;
        cursor: pointer;
        position: relative;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        transition: transform 0.3s ease, background-color 0.3s ease;
    }

    .workout-box:hover {
        transform: scale(1.05);
        background-color: #333;
    }

    /* Special styling for the plus sign box */
    .plus-box {
        font-size: 5rem;
        font-weight: bold;
        color: white;
    }

    html, body {
        margin: 0;
        padding: 0;
        height: auto;
        overflow-y: auto;
    }
</style>
</head>
<body>

<header class="navbar">
  <div class="logo"><span class="power">POWER</span><span class="up"> UP!</span></div>
  <nav class="nav-links">
    <a href="HomePage.php">HOME</a>
    <a href="WorkoutsPage.php">WORKOUTS</a>
    <a href="YourWorkoutsPage.php" class="active">YOUR WORKOUTS</a>
    <a href="Calendar.php">CALENDAR</a>
  </nav>
  <form action="logout.php" method="POST" style="display:inline;">
    <button type="submit">Log out</button>
  </form>
</header>

<h1 class="page-title">Your Workouts</h1>

<div class="workout-container">
    <div class="workout-box" onclick="location.href='SavedWorkoutsPage.php'">
        Your Workouts
    </div>

    <div class="workout-box plus-box" onclick="location.href='CreateWorkoutPage.php'">
        +
    </div>
</div>

</body>
</html>
