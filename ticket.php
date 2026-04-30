<?php
include 'db.php';

// ==========================
// SAFE CHECK
// ==========================
if(!isset($_GET['id']) || !isset($_GET['email'])){
    die("Invalid access");
}

$event_id = intval($_GET['id']);
$email = mysqli_real_escape_string($conn, $_GET['email']);

// ==========================
// FETCH DATA (SAFE QUERY)
// ==========================
$result = mysqli_query($conn,"
    SELECT r.name, r.email, r.ticket_id,
           e.event_name, e.event_date, c.club_name
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    JOIN clubs c ON e.club_id = c.id
    WHERE r.event_id=$event_id AND r.email='$email'
    LIMIT 1
");

// ==========================
// ERROR HANDLING
// ==========================
if(!$result){
    die("Database Error: " . mysqli_error($conn));
}

$reg = mysqli_fetch_assoc($result);

if(!$reg){
    die("❌ Invalid Ticket");
}

// ==========================
// QR DATA (SAFE)
// ==========================
$data = !empty($reg['ticket_id']) 
    ? $reg['ticket_id'] 
    : "EV".$event_id."_".md5($email);

?>

<!DOCTYPE html>
<html>
<head>
<title>Event Ticket</title>

<style>
body{
  font-family:sans-serif;
  text-align:center;
  background:linear-gradient(135deg,#1a0f3c,#3b0ca3);
  color:white;
}

.ticket{
  margin:60px auto;
  padding:30px;
  width:340px;
  background: rgba(255,255,255,0.08);
  border-radius:20px;
  backdrop-filter: blur(15px);
  box-shadow:0 0 40px rgba(0,0,0,0.5);
}

h2{
  margin-bottom:10px;
}

.qr{
  margin:20px 0;
}

.info{
  margin-top:10px;
  font-size:14px;
  opacity:0.9;
}

.badge{
  margin-top:10px;
  color:#4cc9f0;
}

.ticket-id{
  margin-top:10px;
  font-size:12px;
  opacity:0.7;
}
</style>

</head>

<body>

<div class="ticket">

  <h2><?php echo $reg['event_name']; ?></h2>

  <p><?php echo $reg['club_name']; ?></p>
  <p>📅 <?php echo $reg['event_date']; ?></p>

  <div class="qr">
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=<?php echo urlencode($data); ?>">
  </div>

  <div class="info">
    👤 <?php echo $reg['name']; ?><br>
    📧 <?php echo $reg['email']; ?>
  </div>

  <div class="ticket-id">
    🎫 <?php echo $data; ?>
  </div>

  <div class="badge">
    ✔ Registered Successfully
  </div>

</div>

</body>
</html>