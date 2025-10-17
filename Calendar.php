<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: LoginPage.html");
    exit();
}

$month = isset($_GET['month']) ? (int)$_GET['month'] : date("n");
$year = isset($_GET['year']) ? (int)$_GET['year'] : date("Y");

if ($month < 1) {
    $month = 12;
    $year--;
} elseif ($month > 12) {
    $month = 1;
    $year++;
}

function build_calendar($month, $year) {
    $daysOfWeek = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    $firstDayOfMonth = mktime(0,0,0,$month,1,$year);
    $numberDays = date('t',$firstDayOfMonth);
    $monthName = date('F', $firstDayOfMonth);
    $dayOfWeek = date('w', $firstDayOfMonth);

    $calendar = "<h2 style='text-align:center;'>$monthName $year</h2>";
    $calendar .= "<table class='calendar-table'>";
    $calendar .= "<tr>";
    foreach($daysOfWeek as $day) {
        $calendar .= "<th>$day</th>";
    }
    $calendar .= "</tr><tr>";

    if ($dayOfWeek > 0) {
        for ($k = 0; $k < $dayOfWeek; $k++) {
            $calendar .= "<td></td>";
        }
    }

    $currentDay = 1;
    while ($currentDay <= $numberDays) {
        if ($dayOfWeek == 7) {
            $dayOfWeek = 0;
            $calendar .= "</tr><tr>";
        }

        $calendar .= "<td class='day' onclick='openPopup(this)'>$currentDay</td>";
        $currentDay++;
        $dayOfWeek++;
    }

    if ($dayOfWeek != 7) {
        $remainingDays = 7 - $dayOfWeek;
        for ($l = 0; $l < $remainingDays; $l++) {
            $calendar .= "<td></td>";
        }
    }

    $calendar .= "</tr></table>";
    return $calendar;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Calendar - POWER UP!</title>
<link rel="stylesheet" href="HomePageStyle.css">
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #111;
        color: white;
    }
    .calendar-container {
        max-width: 700px;
        margin: auto;
        padding: 20px;
        text-align: center;
    }
    .calendar-table {
        width: 100%;
        border-collapse: collapse; 
    }
    th {
        background: #000000ff;
        padding: 8px;
    }
    td {
        border: 1px solid #000000ff;
        height: 50px;
        text-align: center;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    td.day:hover {
        background: #000000ff;
    }
    td.done {
        background: green !important;
        color: white;
    }
    td.missed {
        background: red !important;
        color: white;
    }
    .month-nav {
        margin-bottom: 15px;
    }
    .month-nav a {
        background: #000000ff;
        padding: 8px 15px;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin: 0 5px;
        transition: background 0.2s ease;
    }
    .month-nav a:hover {
        background: #000000ff;
    }

    /* Popup Modal */
    .popup {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0; top: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.6);
        justify-content: center;
        align-items: center;
    }
    .popup-content {
        background: #222;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        width: 300px;
    }
    .popup-content h3 {
        margin-bottom: 15px;
    }
    .popup-content button {
        margin: 5px;
        padding: 8px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }
    .done-btn { background: green; color: white; }
    .missed-btn { background: red; color: white; }
    .remove-btn { background: gray; color: white; }
</style>
</head>
<body>

<header class="navbar">
  <div class="logo"><span class="power">POWER</span><span class="up"> UP!</span></div>
  <nav class="nav-links">
    <a href="HomePage.php">HOME</a>
    <a href="WorkoutsPage.php">WORKOUTS</a>
    <a href="YourWorkoutsPage.php">YOUR WORKOUTS</a>
    <a href="Calendar.php" class="active">CALENDAR</a>
  </nav>
  <form action="logout.php" method="POST" style="display:inline;">
    <button type="submit">Log out</button>
  </form>
</header>

<div class="calendar-container">
    <div class="month-nav">
        <a href="?month=<?php echo $month-1; ?>&year=<?php echo $year; ?>">&#9664; Prev</a>
        <a href="?month=<?php echo $month+1; ?>&year=<?php echo $year; ?>">Next &#9654;</a>
    </div>

    <?php echo build_calendar($month, $year); ?>
</div>

<!-- Popup Modal -->
<div id="popup" class="popup">
    <div class="popup-content">
        <h3 id="popup-date">Day</h3>
        <button class="done-btn" onclick="markDay('done')">Mark Done</button>
        <button class="missed-btn" onclick="markDay('missed')">Mark Missed</button>
        <button class="remove-btn" onclick="markDay('remove')">Remove Mark</button>
        <br><br>
        <button onclick="closePopup()">Close</button>
    </div>
</div>

<script>
let selectedCell = null;

function openPopup(cell) {
    selectedCell = cell;
    document.getElementById("popup-date").innerText = "Day " + cell.innerText;
    document.getElementById("popup").style.display = "flex";
}

function closePopup() {
    document.getElementById("popup").style.display = "none";
}

function markDay(status) {
    if (!selectedCell) return;
    selectedCell.classList.remove("done", "missed");

    if (status === "done") {
        selectedCell.classList.add("done");
    } else if (status === "missed") {
        selectedCell.classList.add("missed");
    }
    closePopup();
}
</script>

</body>
</html>
