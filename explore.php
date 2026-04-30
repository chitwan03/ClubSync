<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Explore Clubs</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>

/* ===== GLOBAL ===== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #1a0f3c, #2b1055, #3a0ca3);
  color: white;
}

/* ===== NAVBAR ===== */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 60px;
  backdrop-filter: blur(12px);
  background: rgba(255, 255, 255, 0.06);
}

.navbar ul {
  list-style: none;
  display: flex;
  gap: 30px;
}

.navbar a {
  color: white;
  text-decoration: none;
}

/* ===== HERO ===== */
.hero {
  text-align: center;
  padding: 60px 20px 30px;
}

.hero h1 {
  font-size: 48px;
  margin-bottom: 10px;
}

.hero p {
  opacity: 0.8;
}

/* ===== CENTER FIX 🔥 ===== */
.explore-tools {
  display: flex;
  flex-direction: column;
  align-items: center;   /* 🔥 CENTER EVERYTHING */
  justify-content: center;
  text-align: center;
  margin: 40px 0;
}

/* Total clubs */
#clubCount {
  font-size: 22px;
  margin-bottom: 15px;
}

/* Search */
#searchInput {
  padding: 12px 20px;
  width: 300px;
  border-radius: 25px;
  border: none;
  outline: none;
  margin-bottom: 15px;
  text-align: center;

  background: rgba(255,255,255,0.1);
  color: white;
  backdrop-filter: blur(10px);
}

/* Filters */
.filters {
  display: flex;
  gap: 12px;
  justify-content: center;
}

.filters button {
  padding: 8px 18px;
  border-radius: 20px;
  border: none;
  background: rgba(255,255,255,0.1);
  color: white;
  cursor: pointer;
  transition: 0.3s;
}

.filters button:hover {
  background: #00d4ff;
  color: black;
}

/* ===== CLUB GRID ===== */
.club-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
  padding: 40px;
}

/* CARD */
.club-card {
  width: 260px;
  padding: 20px;
  border-radius: 20px;
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(10px);
  text-decoration: none;
  color: white;
  transition: 0.3s;
}

.club-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}

  </style>

</head>

<body>

<!-- NAVBAR -->
<!-- NAVBAR -->
<nav class="navbar">
    <h2 class="logo">ClubSync</h2>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="leaderboard.php">Insights</a></li>
        <a href="events.php">Events</a>
        <li><a href="login.php">Login</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">
  <h1>Explore Clubs</h1>
  <p>Find your interest and join a club 🚀</p>
</section>

<!-- 🔥 CENTERED SEARCH + FILTER -->
<div class="explore-tools">

  <h3 id="clubCount"></h3>

  <input type="text" id="searchInput" placeholder="Search clubs..." />

  <div class="filters">
    <button onclick="filterClubs('all')">All</button>
    <button onclick="filterClubs('tech')">Tech</button>
    <button onclick="filterClubs('cultural')">Cultural</button>
    <button onclick="filterClubs('business')">Business</button>
  </div>

</div>

<!-- CLUBS -->
<div class="club-container">

<?php
$result = mysqli_query($conn,"SELECT * FROM clubs");

while($row = mysqli_fetch_assoc($result)){
?>

  <a href="club_details.php?id=<?php echo $row['id']; ?>" 
     class="club-card" 
     data-category="<?php echo $row['category']; ?>">

    <h3><?php echo $row['club_name']; ?></h3>

    <p style="font-size:12px; opacity:0.6; margin-top:5px;">
      <?php echo strtoupper($row['category']); ?>
    </p>

    <p style="margin-top:10px; font-size:14px; opacity:0.8;">
      <?php echo $row['description']; ?>
    </p>

  </a>

<?php } ?>

</div>

<!-- JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

  const searchInput = document.getElementById("searchInput");
  const cards = document.querySelectorAll(".club-card");
  const clubCount = document.getElementById("clubCount");

  // Total clubs
  clubCount.innerText = "Total Clubs: " + cards.length;

  // Search
  searchInput.addEventListener("keyup", function () {
    const value = this.value.toLowerCase();

    cards.forEach(card => {
      const text = card.innerText.toLowerCase();
      card.style.display = text.includes(value) ? "block" : "none";
    });
  });

});

// Filter
function filterClubs(category) {
  const cards = document.querySelectorAll(".club-card");

  cards.forEach(card => {
    if(category === "all") {
      card.style.display = "block";
    } else {
      card.style.display = 
        card.dataset.category === category ? "block" : "none";
    }
  });
}
</script>

</body>
</html>