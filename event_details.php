<?php
include 'db.php';

$id = intval($_GET['id']);

// ==========================
// FETCH EVENT
// ==========================
$query  = "SELECT * FROM events WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Event not found");
}

$event = mysqli_fetch_assoc($result);

// ==========================
// CAPACITY SYSTEM
// ==========================
$count_q = mysqli_query($conn, "
    SELECT COUNT(*) as total 
    FROM registrations 
    WHERE event_id = $id
");

$count = ($count_q && mysqli_num_rows($count_q) > 0) 
    ? mysqli_fetch_assoc($count_q)['total'] 
    : 0;

$cap = isset($event['capacity']) ? intval($event['capacity']) : 50;

// ==========================
// MESSAGE SYSTEM
// ==========================
$message = "";
$type    = "";

if (isset($_GET['success']) && isset($_GET['name'])) {
    $message = "🎉 Successfully Registered, " . htmlspecialchars($_GET['name']) . "!";
    $type    = "success";
}

// ==========================
// HANDLE REGISTRATION
// ==========================
if (isset($_POST['register'])) {

    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // MUJ email validation
    if (!preg_match("/^[a-zA-Z0-9._%+-]+@muj\.manipal\.edu$/", $email)) {
        $message = "Only MUJ email IDs are allowed!";
        $type    = "error";
    }

    elseif ($count >= $cap) {
        $message = "❌ Event Full!";
        $type    = "error";
    }

    else {

        // Duplicate check
        $check = mysqli_query($conn, "
            SELECT * FROM registrations 
            WHERE event_id = $id AND email = '$email'
        ");

        if ($check && mysqli_num_rows($check) > 0) {
            $message = "You already registered!";
            $type    = "error";
        } else {

            $ticket_id = uniqid("TICKET_");

            // Try advanced insert
            $insert = "
                INSERT INTO registrations (event_id, name, email, ticket_id)
                VALUES ($id, '$name', '$email', '$ticket_id')
            ";

            $run = mysqli_query($conn, $insert);

            // fallback (simple table)
            if (!$run) {
                $insert = "
                    INSERT INTO registrations (event_id, name, email)
                    VALUES ($id, '$name', '$email')
                ";
                $run = mysqli_query($conn, $insert);
            }

            if ($run) {
                header("Location: event_details.php?id=$id&success=1&name=" . urlencode($name));
                exit();
            } else {
                $message = mysqli_error($conn);
                $type    = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>ClubSync | <?php echo $event['event_name']; ?></title>
<link rel="stylesheet" href="style.css">

<style>
.event-page {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.event-card-detail {
    display: flex;
    gap: 50px;
    align-items: center;
    max-width: 1000px;
    width: 90%;
    padding: 40px;
    border-radius: 25px;
    background: rgba(255,255,255,0.06);
    backdrop-filter: blur(20px);
}

.event-card-detail img {
    width: 280px;
    border-radius: 20px;
}

.event-info {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.event-info h1 {
    font-size: 38px;
}

.register-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.register-form input {
    padding: 12px;
    border-radius: 12px;
    border: none;
    background: rgba(255,255,255,0.1);
    color: white;
}

.register-form button {
    padding: 12px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(90deg,#7209b7,#4895ef);
    color: white;
    cursor: pointer;
}

.registered-btn {
    padding: 12px 25px;
    border-radius: 25px;
    background: green;
    color: white;
    border: none;
}

.message {
    padding: 10px;
    border-radius: 10px;
}

.success { background: rgba(0,255,0,0.2); }
.error { background: rgba(255,0,0,0.2); }
</style>
</head>

<body>

<nav class="navbar">
<h2 class="logo">ClubSync</h2>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="leaderboard.php">Insights</a></li>
<li><a href="events.php">Events</a></li>
<li><a href="login.php">Login</a></li>
</ul>
</nav>

<div class="event-page">

<div class="event-card-detail">

<img src="uploads/<?php echo $event['poster']; ?>">

<div class="event-info">

<span>🚀 ClubSync Event</span>

<h1><?php echo $event['event_name']; ?></h1>

<p>📅 <?php echo $event['event_date']; ?></p>

<p><?php echo $event['description']; ?></p>

<p><strong>Seats:</strong> <?php echo $count; ?> / <?php echo $cap; ?></p>

<?php if ($message != "") { ?>
<div class="message <?php echo $type; ?>">
<?php echo $message; ?>
</div>
<?php } ?>

<?php if ($type != "success") { ?>

<form method="POST" class="register-form">

<input type="text" name="name" placeholder="Your Name" required>

<input type="email" name="email"
placeholder="Your MUJ Email"
pattern=".+@muj\.manipal\.edu"
required>

<?php if ($count >= $cap) { ?>
<button disabled style="background:gray;">Event Full</button>
<?php } else { ?>
<button type="submit" name="register">Register Now</button>
<?php } ?>

</form>

<?php } else { ?>

<button class="registered-btn">✔ Registered</button>

<?php } ?>

</div>
</div>
</div>

</body>
</html>