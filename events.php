<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Events - ClubSync</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #2b0a5a, #3a0ca3);
    color:white;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    padding:20px 50px;
    background:rgba(255,255,255,0.08);
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:20px;
}

/* TITLE */
.page-title{
    text-align:center;
    margin-top:20px;
}

/* FILTER */
.filters{
    text-align:center;
    margin:20px;
}

.filters input, .filters select, .filters button{
    padding:10px;
    border-radius:20px;
    border:none;
    margin:5px;
}

/* FEED */
.feed{
    width:40%;
    margin:auto;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.05);
    border-radius:20px;
    padding:20px;
    margin-bottom:25px;
    backdrop-filter:blur(10px);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 0 20px rgba(0,212,255,0.3);
}

/* IMAGE */
.poster{
    width:100%;
    border-radius:15px;
    max-height:250px;
    object-fit:cover;
}

/* TEXT */
.club{color:#bbb;font-size:13px;}
.time{font-size:13px;color:#aaa;}
.location{color:#00d4ff;font-size:13px;}
.desc{margin:10px 0;}

/* BADGE */
.badge{
    padding:5px 12px;
    border-radius:12px;
    font-size:12px;
}

.upcoming{background:orange;}
.past{background:red;}

/* ACTIONS */
.actions{
    margin-top:15px;
    display:flex;
    gap:12px;
    align-items:center;
    flex-wrap:wrap;
}

/* BUTTONS */
.btn{
    width:45px;
    height:45px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    font-size:18px;
    transition:0.3s;
    cursor:pointer;
}

.like{background:#ff4d6d;color:white;}
.follow{background:#ffd60a;color:black;}
.save{background:#00d4ff;color:black;}
.share{background:#7209b7;color:white;}

/* FIXED VIEW BUTTON */
.view{
    background:#00ffcc;
    color:black;
    border-radius:50px;
    padding:10px 18px;
    font-size:14px;
    width:auto;
    height:auto;
}

/* HOVER */
.btn:hover{
    transform:scale(1.15);
    box-shadow:0 0 15px rgba(255,255,255,0.4);
}

.btn:active{
    transform:scale(0.9);
}

/* READ MORE */
.more{
    color:#00d4ff;
    cursor:pointer;
    font-size:13px;
}

.more:hover{
    text-decoration:underline;
}

/* COUNTDOWN */
.countdown{
    font-size:12px;
    color:#00ffcc;
}
</style>

<script>
function toggleDesc(id){
    let desc = document.getElementById("desc-"+id);
    let shortText = desc.querySelector(".short");
    let fullText = desc.querySelector(".full");
    let btn = desc.querySelector(".more");

    if(fullText.style.display === "none"){
        fullText.style.display = "inline";
        shortText.style.display = "none";
        btn.innerHTML = " Show Less";
    } else {
        fullText.style.display = "none";
        shortText.style.display = "inline";
        btn.innerHTML = " Read More";
    }
}

function startCountdown(id, date){
    let el = document.getElementById("countdown-"+id);

    function update(){
        let diff = new Date(date) - new Date();

        if(diff <= 0){
            el.innerHTML = "LIVE NOW 🔴";
            return;
        }

        let d = Math.floor(diff/(1000*60*60*24));
        let h = Math.floor((diff/(1000*60*60))%24);
        let m = Math.floor((diff/(1000*60))%60);

        el.innerHTML = "Starts in: "+d+"d "+h+"h "+m+"m";
    }

    setInterval(update,1000);
    update();
}

/* ✅ SHARE FIX */
function shareEvent(id){
    let url = window.location.origin + "/muj_club_portal/event_details.php?id=" + id;
    navigator.clipboard.writeText(url);
    alert("Link copied!");
}
</script>

</head>

<body>

<nav class="navbar">
    <h2>ClubSync</h2>
    <div>
        <a href="index.php">Home</a>
        <a href="leaderboard.php">Insights</a>
        <a href="events.php">Events</a>
        <a href="login.php" class="login-btn">Login</a>
    </div>
</nav>

<h1 class="page-title">🔥 Discover Events</h1>

<div class="feed">

<?php
$query = "
SELECT events.*, clubs.club_name,
(SELECT COUNT(*) FROM likes WHERE event_id=events.id) as like_count
FROM events
LEFT JOIN clubs ON events.club_id = clubs.id
ORDER BY event_date DESC
";

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){

$f = mysqli_query($conn,"SELECT * FROM follows WHERE club_id=".$row['club_id']);
$followers = mysqli_num_rows($f);

/* ✅ SAVE CHECK */
$save_check = mysqli_query($conn,"SELECT * FROM saved WHERE user_id=1 AND event_id=".$row['id']);
$saved = mysqli_num_rows($save_check) > 0;

$now = date('Y-m-d H:i:s');
$status = ($row['event_date'] > $now) ? "upcoming" : "past";
?>

<div class="card">

<img src="uploads/<?php echo $row['poster']; ?>" class="poster">

<h3><?php echo $row['event_name']; ?></h3>
<p class="club"><?php echo $row['club_name']; ?></p>

<span class="badge <?php echo $status; ?>">
<?php echo strtoupper($status); ?>
</span>

<p class="desc" id="desc-<?php echo $row['id']; ?>">
<span class="short"><?php echo substr($row['description'],0,60); ?>...</span>
<span class="full" style="display:none;"><?php echo $row['description']; ?></span>
<span class="more" onclick="toggleDesc(<?php echo $row['id']; ?>)">Read More</span>
</p>

<p class="time">📅 <?php echo $row['event_date']; ?></p>
<p class="location">📍 <?php echo $row['location']; ?></p>

<p class="countdown" id="countdown-<?php echo $row['id']; ?>"></p>

<script>
startCountdown(<?php echo $row['id']; ?>, "<?php echo $row['event_date']; ?>");
</script>

<p>❤️ <?php echo $row['like_count']; ?> | ⭐ <?php echo $followers; ?></p>

<div class="actions">
<a href="like.php?id=<?php echo $row['id']; ?>" class="btn like">❤️</a>
<a href="follow.php?club_id=<?php echo $row['club_id']; ?>" class="btn follow">⭐</a>

<a href="save.php?id=<?php echo $row['id']; ?>" 
class="btn save" 
style="<?php echo $saved ? 'background:#00ffcc;' : ''; ?>">🔖</a>

<a href="#" onclick="shareEvent(<?php echo $row['id']; ?>)" class="btn share">🔗</a>

<a href="event_details.php?id=<?php echo $row['id']; ?>" class="btn view">View</a>
</div>

</div>

<?php } ?>

</div>

</body>
</html>