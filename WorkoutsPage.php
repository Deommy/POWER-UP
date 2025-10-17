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
<title>Workouts - POWER UP!</title>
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
        overflow: hidden;
        cursor: pointer;
        position: relative;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        transition: transform 0.3s ease;
    }

    .workout-box:hover {
        transform: scale(1.05);
    }

    .workout-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.7);
        transition: filter 0.3s ease;
    }

    .workout-box:hover img {
        filter: brightness(0.5);
    }

    .workout-title {
        position: absolute;
        bottom: 0;
        width: 100%;
        text-align: center;
        font-size: 1.5rem;
        font-weight: bold;
        padding: 10px;
        background: rgba(0, 0, 0, 0.6);
    }

    /* Create Workout Button */
    .create-btn {
        display: block;
        margin: 30px auto 50px auto;
        padding: 12px 25px;
        font-size: 1.2rem;
        font-weight: bold;
        color: white;
        background: #000000ff;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .create-btn:hover {
        background: #000000ff;
        transform: scale(1.05);
    }

    html, body {
    margin: 0;
    padding: 0;
    height: auto; /* Let content define height */
    overflow-y: auto; /* Allow vertical scroll */
}

</style>
</head>
<body>

<header class="navbar">
  <div class="logo"><span class="power">POWER</span><span class="up"> UP!</span></div>
  <nav class="nav-links">
    <a href="HomePage.php">HOME</a>
    <a href="WorkoutsPage.php" class="active">WORKOUTS</a>
    <a href="YourWorkoutsPage.php">YOUR WORKOUTS</a>
    <a href="Calendar.php">CALENDAR</a>
  </nav>
  <form action="logout.php" method="POST" style="display:inline;">
    <button type="submit">Log out</button>
  </form>
</header>

<h1 class="page-title">Workout Categories</h1>

<div class="workout-container">
    <div class="workout-box" onclick="location.href='CategoryPage.php?cat=chest'">
        <img src="chestpicture.jfif" alt="Chest">
        <div class="workout-title">Chest</div>
    </div>

    <div class="workout-box" onclick="location.href='CategoryPage.php?cat=back'">
        <img src="backpicture.jfif" alt="Back">
        <div class="workout-title">Back</div>
    </div>

    <div class="workout-box" onclick="location.href='CategoryPage.php?cat=shoulders'">
        <img src="shoulderpicture.jfif" alt="Shoulders">
        <div class="workout-title">Shoulders</div>
    </div>

    <div class="workout-box" onclick="location.href='CategoryPage.php?cat=arms'">
        <img src="biceppicture.jfif" alt="Arms">
        <div class="workout-title">Arms</div>
    </div>

    <div class="workout-box" onclick="location.href='CategoryPage.php?cat=legs'">
        <img src="Legs picture.jfif" alt="Legs">
        <div class="workout-title">Legs</div>
    </div>
</div>

<!-- Create Workout Button at Bottom -->
<button class="create-btn" onclick="location.href='CreateWorkoutPage.php'">+ Create Workout</button>

</body>
</html>
