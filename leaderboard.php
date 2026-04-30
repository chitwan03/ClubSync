<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Club Analytics - ClubSync</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#2b0a5a,#3a0ca3);
    color:white;
}

/* NAVBAR */
.navbar{
    position:fixed;
    top:0;
    width:100%;
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-sizing:border-box;
    backdrop-filter:blur(12px);
    background: rgba(20,0,60,0.6);
    z-index:1000;
}

.logo{font-size:22px;font-weight:bold;}

.nav-links{
    display:flex;
    gap:15px;
    align-items:center;
    flex-wrap:nowrap;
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
.nav-links a:hover::after{width:100%;}

.login-btn{
    background:#ff4d6d;
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    white-space:nowrap;
}

/* TITLE */
.title{
    text-align:center;
    margin-top:100px;
    font-size:36px;
}

/* STATS */
.stats{
    display:flex;
    justify-content:center;
    gap:30px;
    margin:40px;
    flex-wrap:wrap;
}

.card{
    background: rgba(255,255,255,0.08);
    padding:25px;
    border-radius:15px;
    width:220px;
    text-align:center;
    backdrop-filter: blur(10px);
}

/* LEADERBOARD */
.leaderboard{
    width:60%;
    margin:auto;
}

.club-card{
    display:flex;
    justify-content:space-between;
    background: rgba(255,255,255,0.08);
    padding:20px;
    margin:15px 0;
    border-radius:15px;
    transition:0.3s;
}
.club-card:hover{
    transform:scale(1.03);
}

/* CHART */
.chart-container{
    width:40%;
    margin:60px auto;
    background: rgba(255,255,255,0.05);
    padding:30px;
    border-radius:20px;
    box-shadow:0 0 50px rgba(0,0,0,0.4);
}

/* 🔥 FIXED CHART UI */
.chart-box{
    position:relative;
    height:350px;
}

.chart-legend{
    max-height:120px;
    overflow-y:auto;
    margin-top:15px;
    padding-right:5px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .leaderboard{width:90%;}
    .chart-container{width:90%;}
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">ClubSync</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="leaderboard.php">Insights</a>
        <a href="events.php">Events</a>
        <a href="login.php" class="login-btn">Login</a>
    </div>
</div>

<h1 class="title">📊 Club Insights Dashboard</h1>

<?php
$total = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(visits) as t FROM clubs
"))['t'];

$clubs = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as t FROM clubs
"))['t'];

$top = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT club_name AS name, visits as v
    FROM clubs
    ORDER BY visits DESC LIMIT 1
"));
?>

<div class="stats">
    <div class="card">
        <h3>Total Visits</h3>
        <h1><?php echo $total ? $total : 0; ?></h1>
    </div>

    <div class="card">
        <h3>Total Clubs</h3>
        <h1><?php echo $clubs; ?></h1>
    </div>

    <div class="card">
        <h3>🔥 Trending Club</h3>
        <h2><?php echo $top ? $top['name'] : 'No Data'; ?></h2>
    </div>
</div>

<div class="leaderboard">
<h2>🏆 Most Visited Clubs</h2>

<?php
$q = mysqli_query($conn,"
    SELECT club_name AS name, visits as v
    FROM clubs
    ORDER BY visits DESC
");

$i=1;
while($r=mysqli_fetch_assoc($q)){
?>
<div class="club-card">
    <h3>#<?php echo $i++; ?> <?php echo $r['name']; ?></h3>
    <h3><?php echo $r['v']; ?> visits</h3>
</div>
<?php } ?>
</div>

<div class="chart-container">

<div class="chart-box">
    <canvas id="pieChart"></canvas>
</div>

<div class="chart-legend" id="chartLegend"></div>

</div>

<?php
$names=[];$vals=[];

$cq=mysqli_query($conn,"
    SELECT club_name AS name, visits as v
    FROM clubs
");

while($r=mysqli_fetch_assoc($cq)){
    $names[]=$r['name'];
    $vals[]=$r['v'];
}
?>

<script>
const ctx = document.getElementById('pieChart');

const chart = new Chart(ctx,{
    type:'doughnut',
    data:{
        labels: <?php echo json_encode($names); ?>,
        datasets:[{
            data: <?php echo json_encode($vals); ?>,
            backgroundColor:[
                '#ff6b6b','#f72585','#b5179e','#7209b7',
                '#560bad','#480ca8','#3a0ca3','#4361ee',
                '#4cc9f0','#4895ef'
            ],
            borderWidth:2,
            borderColor:'#ffffff20',
            hoverOffset:25
        }]
    },
    options:{
        cutout:'65%',
        maintainAspectRatio:false,
        plugins:{
            legend:{ display:false }
        }
    },
    plugins:[{
        id:'centerText',
        beforeDraw(chart){
            const {width,height,ctx}=chart;
            ctx.restore();
            ctx.font="bold 20px Segoe UI";
            ctx.fillStyle="white";
            ctx.textAlign="center";
            ctx.fillText("Clubs",width/2,height/2);
        }
    }]
});

// 🔥 CUSTOM LEGEND
const legendContainer = document.getElementById("chartLegend");

chart.data.labels.forEach((label, i) => {
    const item = document.createElement("div");

    item.style.display = "flex";
    item.style.alignItems = "center";
    item.style.marginBottom = "6px";

    item.innerHTML = `
        <span style="
            width:12px;
            height:12px;
            background:${chart.data.datasets[0].backgroundColor[i]};
            display:inline-block;
            margin-right:8px;
            border-radius:3px;
        "></span>
        ${label}
    `;

    legendContainer.appendChild(item);
});
</script>

</body>
</html>

<script>
setInterval(() => {
    location.reload();
}, 3000);
</script>