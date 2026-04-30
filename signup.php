<?php 
include 'db.php'; 

if($_SERVER["REQUEST_METHOD"] == "POST"){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  if(!str_ends_with($email, "@muj.manipal.edu")){
    echo "<script>alert('Use your MUJ email only!')</script>";
  } else {

    mysqli_query($conn, "INSERT INTO users (name, email, password)
    VALUES ('$name', '$email', '$password')");

    echo "<script>alert('Signup Successful'); window.location='login.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Signup - ClubSync</title>

<style>
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  background: linear-gradient(135deg,#2b0a5a,#3a0ca3);
  color:white;
}

/* ===== NAVBAR ===== */
.navbar{
  position:fixed;
  top:0;
  width:100%;
  padding:15px 25px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  box-sizing:border-box;
  backdrop-filter:blur(12px);
  background: rgba(20,0,60,0.6);
}

.logo{
  font-size:22px;
  font-weight:bold;
}

.nav-links{
  display:flex;
  gap:18px;
  align-items:center;
}

.nav-links a{
  color:white;
  text-decoration:none;
  position:relative;
}

.nav-links a::after{
  content:"";
  width:0%;
  height:2px;
  background:#00d4ff;
  position:absolute;
  bottom:-5px;
  left:0;
  transition:0.3s;
}

.nav-links a:hover::after{
  width:100%;
}

.login-btn{
  background:#ff4d6d;
  padding:6px 14px;
  border-radius:20px;
  font-size:14px;
}

/* ===== CONTAINER ===== */
.container{
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
  padding-top:80px;
}

/* ===== SIGNUP BOX ===== */
.signup-box{
  background: rgba(255,255,255,0.08);
  padding:40px 30px;
  border-radius:20px;
  width:350px;
  text-align:center;
  backdrop-filter: blur(12px);
  box-shadow:0 20px 40px rgba(0,0,0,0.3);
}

.signup-box h2{
  margin-bottom:20px;
}

.signup-box input{
  width:100%;
  padding:12px;
  margin:10px 0;
  border-radius:8px;
  border:none;
  outline:none;
}

.primary-btn{
  width:100%;
  padding:12px;
  border:none;
  border-radius:25px;
  background: linear-gradient(90deg,#7209b7,#4895ef);
  color:white;
  font-weight:bold;
  cursor:pointer;
}

.login-text{
  margin-top:15px;
}

.login-text a{
  color:#00d4ff;
  text-decoration:none;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
  <div class="logo">ClubSync</div>

  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="leaderboard.php">Insights</a>
    <a href="events.php">Events</a>
    <a href="login.php" class="login-btn">Login</a>
  </div>
</div>

<!-- SIGNUP -->
<div class="container">
  <div class="signup-box">

    <h2>Signup</h2>

    <form method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="MUJ Email (@muj.manipal.edu)" required>
      <input type="password" name="password" placeholder="Password" required>

      <button type="submit" class="primary-btn">Signup</button>
    </form>

    <p class="login-text">
      Already have an account? 
      <a href="login.php">Login</a>
    </p>

  </div>
</div>

</body>
</html>