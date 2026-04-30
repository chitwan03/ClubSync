<?php 
include 'db.php'; 

$id = intval($_GET['id']); 
mysqli_query($conn,"
    INSERT INTO club_visits (club_id)
    VALUES ($id)
");

// Fetch club
$club_query = "SELECT * FROM clubs WHERE id=$id"; 
$club_result = mysqli_query($conn, $club_query); 

if(!$club_result){ 
    die("Club Query Error: " . mysqli_error($conn)); 
} 

$club = mysqli_fetch_assoc($club_result); 

if(!$club){ 
    die("Club not found"); 
} 

/* 🔥 CHECK IF CYPHER CLUB */
$isCypher = (stripos($club['club_name'], "cypher") !== false);

/* ===== FALLBACK DATA ONLY FOR CYPHER ===== */
if($isCypher){

    if(empty($club['description'])){
        $club['description'] = "Cypher Club is the official technical and innovation-driven community at Manipal University Jaipur, dedicated to fostering a culture of creativity, problem-solving, and digital excellence.

The club brings together passionate students interested in technology, data science, development, and emerging trends in the digital world.

Members collaborate on real-world projects, participate in hackathons, and engage in workshops that enhance both technical and analytical skills.

With a strong focus on innovation and teamwork, Cypher Club encourages students to think beyond the classroom and build impactful solutions.";
    }

    if(empty($club['instagram'])){
        $club['instagram'] = "https://www.instagram.com/muj_cypher/";
    }

    if(empty($club['linkedin'])){
        $club['linkedin'] = "https://www.linkedin.com/in/the-cypher-club-muj-22680b298";
    }
}

/* JOIN CLUB LOGIC */
$message = ""; 

if(isset($_POST['join'])){ 

    $name = mysqli_real_escape_string($conn, $_POST['name']); 
    $email = mysqli_real_escape_string($conn, $_POST['email']); 
    $utr = mysqli_real_escape_string($conn, $_POST['utr']); 

    if(!str_ends_with($email, "@muj.manipal.edu")){ 
        $message = "❌ Only MUJ email allowed!"; 
    } else { 

        $check = "SELECT * FROM club_members 
                  WHERE club_id=$id AND email='$email'"; 

        $res = mysqli_query($conn, $check); 

        if(!$res){ 
            die("Check Error: " . mysqli_error($conn)); 
        } 

        if(mysqli_num_rows($res) > 0){ 
            $message = "⚠️ You already joined!"; 
        } else { 

            $insert = "INSERT INTO club_members (club_id, name, email, utr) 
                       VALUES ($id, '$name', '$email', '$utr')"; 

            if(!mysqli_query($conn, $insert)){ 
                die("Insert Error: " . mysqli_error($conn)); 
            } 

            $message = "🎉 Payment Submitted! Await approval."; 
        } 
    } 
} 
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $club['club_name']; ?></title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* ===== CLUB HEADER ===== */
.club-header {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  padding: 80px 20px;
}

.club-logo {
  width: 120px;
  border-radius: 20px;
  margin-bottom: 20px;
}

.club-header h1 {
  font-size: 44px;
  margin-bottom: 10px;
  background: linear-gradient(90deg, #ffffff, #00d4ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.club-header p {
  max-width: 700px;
  opacity: 0.9;
  line-height: 1.6;
}

.club-header h3 {
  margin-top: 15px;
}

/* FORM */
.join-form {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-top: 15px;
  align-items: center;
}

.join-form input {
  padding: 10px;
  border-radius: 10px;
  border: none;
  outline: none;
  width: 260px;
  text-align: center;
}

</style>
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

<!-- CLUB HEADER -->
<div class="club-header">

    <?php if(!empty($club['logo'])){ ?>
        <img src="uploads/<?php echo $club['logo']; ?>" class="club-logo">
    <?php } ?>

    <h1><?php echo $club['club_name']; ?></h1>

    <?php if($isCypher){ ?>

<p style="max-width:700px; margin:20px auto; line-height:1.7;">
Cypher Club is the official technical and innovation-driven community at Manipal University Jaipur, dedicated to fostering a culture of creativity, problem-solving, and digital excellence.

<br><br>

The club brings together passionate students interested in technology, data science, development, and emerging trends in the digital world.

<br><br>

At Cypher Club, members collaborate on real-world projects, participate in hackathons, and engage in workshops that enhance both technical and analytical skills. The club serves as a platform for students to explore domains such as coding, AI, cybersecurity, and web development while building impactful solutions.

<br><br>

With a strong focus on innovation and teamwork, Cypher Club encourages students to think beyond the classroom, develop leadership qualities, and stay ahead in the rapidly evolving tech landscape.
</p>

<?php } else { ?>

<p><?php echo $club['description']; ?></p>

<?php } ?>

    <h3>💰 Registration Fee: ₹100</h3>

    <?php if($message != ""){ ?>
        <p style="margin-top:10px;"><?php echo $message; ?></p>
    <?php } ?>

    <button class="primary-btn" onclick="showForm()">Join Club</button>

    <div id="joinForm" style="display:none; margin-top:20px;">

        <p>Scan QR to pay</p>
        <img src="uploads/qr.png" width="200" style="border-radius:10px; margin:10px 0;">

        <form method="POST" class="join-form">

            <input type="text" name="name" placeholder="Your Name" required>

            <input type="email" name="email"
            placeholder="Your MUJ Email"
            pattern=".+@muj\.manipal\.edu"
            required>

            <input type="text" name="utr" placeholder="Enter UTR / Transaction ID" required>

            <button type="submit" name="join" class="primary-btn">
                Submit Payment
            </button>

        </form>

    </div>

</div>

<!-- 🔥 SOCIAL LINKS ONLY FOR CYPHER -->
<?php if($isCypher){ ?>
<div style="text-align:center; margin:60px 0;">

    <h2>Connect With Us</h2>

    <a href="<?php echo $club['instagram']; ?>" target="_blank" 
       style="display:inline-block; margin:10px; padding:12px 25px; border-radius:30px; 
       background:linear-gradient(45deg,#f09433,#dc2743,#cc2366,#bc1888); color:white; text-decoration:none;">
       Instagram
    </a>

    <a href="<?php echo $club['linkedin']; ?>" target="_blank" 
       style="display:inline-block; margin:10px; padding:12px 25px; border-radius:30px; 
       background:#0077b5; color:white; text-decoration:none;">
       LinkedIn
    </a>

</div>
<?php } ?>

<!-- EVENTS -->
<div class="container">
    <h2 class="section-title">Upcoming Events</h2>

<?php
$query = "SELECT * FROM events WHERE club_id=$id ORDER BY event_date ASC";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    echo "<p>No events available yet.</p>";
} else {
    while($row = mysqli_fetch_assoc($result)){
?>

    <div class="event-card">

        <div class="img-box">
            <img src="uploads/<?php echo $row['poster']; ?>">
        </div>

        <div class="event-info">
            <span class="tag">🚀 Event</span>
            <h3><?php echo $row['event_name']; ?></h3>
            <p class="date">📅 <?php echo $row['event_date']; ?></p>

            <a href="event_details.php?id=<?php echo $row['id']; ?>" class="primary-btn">
                View Details
            </a>
        </div>

    </div>

<?php
    }
}
?>

</div>

<script>
function showForm(){
    document.getElementById("joinForm").style.display = "block";
}
</script>

</body>
</html>