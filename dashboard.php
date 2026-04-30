<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$name  = $_SESSION['user'];
$email = $_SESSION['email'];

// ==========================
// CANCEL REGISTRATION 🔥
// ==========================
if(isset($_GET['cancel'])){
    $event_id = intval($_GET['cancel']);

    mysqli_query($conn,"
        DELETE FROM registrations
        WHERE event_id=$event_id AND email='$email'
    ");

    header("Location: dashboard.php");
    exit();
}

// USER
$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE email='$email'"));
$user_id = $user['id'] ?? 0;

// ==========================
// VISITS
// ==========================
$visits_q = mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM club_visits 
    WHERE user_id='$user_id'
");
$visits = $visits_q ? mysqli_fetch_assoc($visits_q)['total'] : 0;

// ==========================
// CLUBS JOINED
// ==========================
$joined_q = mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM club_members 
    WHERE email='$email'
");
$joined = $joined_q ? mysqli_fetch_assoc($joined_q)['total'] : 0;

// ==========================
// RECENT ACTIVITY
// ==========================
$recent = mysqli_query($conn,"
    SELECT clubs.club_name, club_visits.visit_time
    FROM club_visits
    JOIN clubs ON club_visits.club_id = clubs.id
    WHERE club_visits.user_id='$user_id'
    ORDER BY visit_time DESC
    LIMIT 5
");

// ==========================
// EVENTS (SAME QUERY)
// ==========================
$events = mysqli_query($conn,"
    SELECT e.id, e.event_name, e.event_date, e.poster, c.club_name
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    JOIN clubs c ON e.club_id = c.id
    WHERE r.email='$email'
");

// ==========================
// RANK
// ==========================
if($visits >= 20) $rank = "🔥 Elite Member";
elseif($visits >= 10) $rank = "🔥 Pro Member";
elseif($visits >= 5) $rank = "⭐ Active Member";
else $rank = "🌱 Beginner";

// ==========================
// GRAPH (7 DAYS)
// ==========================
$chart_q = mysqli_query($conn,"
SELECT DATE(visit_time) as d, COUNT(*) as v
FROM club_visits
WHERE user_id='$user_id'
AND visit_time >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
GROUP BY d
ORDER BY d ASC
");

$dates = [];
for($i = 6; $i >= 0; $i--){
    $date = date('Y-m-d', strtotime("-$i days"));
    $dates[$date] = 0;
}

if($chart_q){
    while($r = mysqli_fetch_assoc($chart_q)){
        $dates[$r['d']] = $r['v'];
    }
}

$labels = array_keys($dates);
$data = array_values($dates);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard - ClubSync</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* YOUR ORIGINAL CSS — UNTOUCHED */
body{
  margin:0;
  padding-top:60px;
  overflow-x:hidden;
  font-family:'Segoe UI', sans-serif;
  background: linear-gradient(135deg,#1a0f3c,#3b0ca3);
  color:white;
}

.navbar{
  position:fixed;
  top:0;
  width:100%;
  height:60px;
  background: rgba(20,0,60,0.95);
  z-index:1000;
}

.nav-inner{
  max-width:1200px;
  margin:auto;
  padding:0 20px;
  height:100%;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.nav-links{
  display:flex;
  gap:20px;
}

.nav-links a{
  color:white;
  text-decoration:none;
}

.container{
  padding:40px 20px;
  text-align:center;
}

.stats{
  display:flex;
  justify-content:center;
  gap:20px;
  margin:30px;
  flex-wrap:wrap;
}

.card{
  background: rgba(255,255,255,0.08);
  padding:20px;
  border-radius:15px;
  width:200px;
}

.activity-card{
  background: rgba(255,255,255,0.08);
  margin:15px auto;
  padding:15px;
  width:60%;
  border-radius:12px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.btn{
  display:inline-block;
  margin-top:40px;
  padding:12px 25px;
  border-radius:25px;
  background: linear-gradient(90deg,#7209b7,#4895ef);
  color:white;
  text-decoration:none;
}

.chart-box{
  width:60%;
  margin:40px auto;
  background: rgba(255,255,255,0.08);
  padding:20px;
  border-radius:15px;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="nav-inner">
    <h2>ClubSync</h2>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="leaderboard.php">Insights</a>
      <a href="events.php">Events</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

<h1><?php echo $name; ?></h1>
<p><?php echo $email; ?></p>
<h3><?php echo $rank; ?></h3>

<div class="stats">
  <div class="card">
    <h3>Clubs Joined</h3>
    <h1><?php echo $joined; ?></h1>
  </div>

  <div class="card">
    <h3>Visits</h3>
    <h1><?php echo $visits; ?></h1>
  </div>

  <div class="card">
    <h3>Rank</h3>
    <h2><?php echo $rank; ?></h2>
  </div>
</div>

<div class="chart-box">
<canvas id="chart"></canvas>
</div>

<script>
new Chart(document.getElementById('chart'),{
  type:'line',
  data:{
    labels: <?php echo json_encode($labels); ?>,
    datasets:[{
      label:'Your Activity',
      data: <?php echo json_encode($data); ?>,
      borderWidth:3,
      tension:0.4
    }]
  }
});
</script>

<h2>🕒 Recent Activity</h2>

<?php if($recent){ while($r = mysqli_fetch_assoc($recent)){ ?>
<div class="activity-card">
  <?php echo $r['club_name']; ?>
  <span><?php echo $r['visit_time']; ?></span>
</div>
<?php }} ?>

<h2>🎯 Events You Registered</h2>

<?php 
if(!$events || mysqli_num_rows($events) == 0){
  echo "<p>No registrations yet.</p>";
}
else{
  while($e = mysqli_fetch_assoc($events)){
?>
<div class="activity-card">

  <div style="display:flex; gap:15px; align-items:center;">
    
    <img src="uploads/<?php echo $e['poster']; ?>" 
         style="width:60px; height:60px; border-radius:10px; object-fit:cover;">

    <div>
      <strong><?php echo $e['event_name']; ?></strong><br>
      <small><?php echo $e['club_name']; ?></small><br>
      <span style="color:#4cc9f0;">✔ Registered</span>
    </div>

  </div>

  <div style="text-align:right;">
    <span><?php echo $e['event_date']; ?></span><br>

    <!-- ✅ ONLY FIXED THIS LINE -->
    <a href="ticket.php?id=<?php echo $e['id']; ?>&email=<?php echo $email; ?>" style="font-size:12px; color:#4cc9f0;">
      View Ticket
    </a><br>

    <a href="?cancel=<?php echo $e['id']; ?>" style="color:#ff6b6b; font-size:12px;">
      Cancel
    </a>
  </div>

</div>
<?php }} ?>

<a href="index.php" class="btn">Explore Clubs</a>

</div>

</body>
</html>