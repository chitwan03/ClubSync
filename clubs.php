<?php
include 'db.php';

// Check DB connection
if (!$conn) {
    die("Database not connected ❌");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>MUJ Clubs</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <h2 class="logo">ClubSync</h2>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="leaderboard.php">Insights</a></li>
        <li><a href="events.php">Events</a></li>
        <li><a href="login.php">Login</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">
    <h1>Welcome to ClubSync</h1>
    <p>Discover • Connect • Participate in MUJ Clubs</p>

    <p class="cute-text">
    Unlock endless possibilities through MUJ clubs.<br>
    Collaborate, innovate, and create impactful experiences.<br>
    Build skills, friendships, and memories that last forever.<br>
    Your next big adventure starts right here 🌟
    </p>

    <a href="explore.php" class="primary-btn">Explore Clubs</a>
</section>

<!-- TITLE -->
<h2 class="section-title">Discover Your Vibe</h2>

<div class="club-container">

<?php
// ✅ FIXED QUERY (NO LIMIT)
$query = "SELECT * FROM clubs";
$result = mysqli_query($conn, $query);

// Check query
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

// Fetch ALL clubs
while($row = mysqli_fetch_assoc($result)){
?>

    <a href="club_details.php?id=<?php echo $row['id']; ?>" class="club-card">
        <h2><?php echo $row['club_name']; ?></h2>
    </a>

<?php } ?>

</div>

</body>
</html>