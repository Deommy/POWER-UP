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
  <title>POWER UP! Home</title>
  <link rel="stylesheet" href="HomePageStyle.css">
</head>
<body>
  <!-- Navbar -->
  <header class="navbar">
    <div class="logo"><span class="power">POWER</span><span class="up"> UP!</span></div>
    <nav class="nav-links">
  <a href="HomePage.php">HOME</a>
  <a href="WorkoutsPage.php">WORKOUTS</a>
  <a href="YourWorkoutsPage.php">YOUR WORKOUTS</a>
  <a href="Calendar.php">CALENDAR</a>
</nav>

<form action="logout.php" method="POST" style="display: inline;">
  <button type="submit">Log out</button>
</form>
</div>
  </header>

  <!-- Main Content -->
  <main class="main-content">
    <div class="quote">
  <p id="changing-text">EVERY DROP OF SWEAT IS XP—TRAIN LIKE A WARRIOR, POWER UP LIKE A LEGEND.</p>
</div>


    <!-- Clickable Progress Card -->
    <a href="#progress" class="progress-card">
      <h2>YOUR<br>PROGRESS</h2>
      <div class="progress-arc"></div>
    </a>
  </main>
<script>
  const quotes = [
    "EVERY DROP OF SWEAT IS XP—TRAIN LIKE A WARRIOR, POWER UP LIKE A LEGEND.",
    "NO PAIN, NO POWER—TRAIN HARD, LEVEL UP.",
    "STRONGER TODAY THAN YESTERDAY. POWER UP!",
    "YOUR BODY IS YOUR AVATAR. UPGRADE IT!",
    "THE GRIND NEVER LIES. POWER UP EVERY REP."
  ];

  let index = 0;
  const textElement = document.getElementById("changing-text");

  setInterval(() => {
    // Fade out
    textElement.style.opacity = 0;

    // Wait 500ms for fade out, then change text and fade in
    setTimeout(() => {
      index = (index + 1) % quotes.length;
      textElement.textContent = quotes[index];
      textElement.style.opacity = 1;
    }, 500);
  }, 5000);
</script>
</body>
</html>
