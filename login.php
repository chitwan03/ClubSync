<?php 
session_start();
include 'db.php'; 

if($_SERVER["REQUEST_METHOD"] == "POST"){
  $email = $_POST['email'];
  $password = $_POST['password'];

  if(!str_ends_with($email, "@muj.manipal.edu")){
    echo "<script>alert('Login allowed only with MUJ email')</script>";
  } else {

    $result = mysqli_query($conn, "SELECT * FROM users 
    WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($result) > 0){
      $user = mysqli_fetch_assoc($result);

      $_SESSION['user'] = $user['name'];
      $_SESSION['email'] = $user['email'];

      header("Location: dashboard.php");
      exit();

    } else {
      echo "<script>alert('Invalid Email or Password')</script>";
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - ClubSync</title>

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

/* ===== LOGIN BOX ===== */
.container{
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
  padding-top:80px;
}

.login-box{
  background: rgba(255,255,255,0.08);
  padding:40px 30px;
  border-radius:20px;
  width:350px;
  text-align:center;
  backdrop-filter: blur(12px);
  box-shadow:0 20px 40px rgba(0,0,0,0.3);
}

.login-box h2{
  margin-bottom:20px;
}

.login-box input{
  width:100%;
  padding:12px;
  margin:10px 0;
  border-radius:8px;
  border:none;
  outline:none;
}

.login-box button{
  width:100%;
  padding:12px;
  border:none;
  border-radius:25px;
  background: linear-gradient(90deg,#7209b7,#4895ef);
  color:white;
  font-weight:bold;
  cursor:pointer;
}

.signup-text{
  margin-top:15px;
}

.signup-text a{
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

<!-- LOGIN -->
<div class="container">
  <div class="login-box">

    <h2>Login</h2>

    <form method="POST">
      <input type="email" name="email" placeholder="MUJ Email (@muj.manipal.edu)" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>

    <p class="signup-text">
      Don’t have an account? 
      <a href="signup.php">Signup</a>
    </p>

  </div>
</div>

</body>
</html>