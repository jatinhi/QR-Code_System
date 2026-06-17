<?php 
include "../include/header.php"; 
include "../config/config.php";




// Stats
$totalQR = $conn->query("SELECT COUNT(*) as total FROM qr_codes")->fetch_assoc()['total'];
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM auth_users")->fetch_assoc()['total'];

// Recent Activity
$activity = $conn->query("SELECT * FROM qr_codes ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>

/* BACKGROUND */
body{
    background: linear-gradient(135deg,#667eea,#764ba2) !important;
    color:black !important;
    min-height:100vh;
    font-family:'Segoe UI';
}

/* DARK MODE */
body.dark{
    background:#121212 !important;
    color:white !important;
}

/* CONTAINER */
.container{
    background:transparent !important;
}

/* TEXT FIX */
body, p, h1, h2, h3, h4, h5, h6, span {
    color:white !important;
}

/* CARD */
.card-ui{
    background: rgba(255,255,255,0.1) !important;
    backdrop-filter: blur(12px);
    border-radius:20px;
    padding:20px;
    color:white !important;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
    transition:0.3s;
}

.card-ui:hover{
    transform: translateY(-5px);
}

/* BUTTON */
.btn-custom{
    border-radius:30px;
    padding:10px 18px;
    margin:5px;
    color:white !important;
}

/* ACTIVITY */
.activity-box{
    max-height:300px;
    overflow-y:auto;
}

.activity-item{
    padding:10px;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

/* TOGGLE */
.toggle-btn{
    position:fixed;
    top:15px;
    right:15px;
}

/* MOBILE */
@media(max-width:768px){
    h3{font-size:20px;}
}

</style>

</head>

<body>

<!-- DARK MODE BUTTON -->
<button class="btn btn-dark toggle-btn" onclick="toggleMode()">🌙</button>

<div class="container mt-4">

<!-- Welcome -->
<div class="card-ui mb-3">
    <h3>Welcome, <?php echo $name; ?> 👋</h3>
    <p>Manage your QR system easily.</p>
</div>

<!-- Stats -->
<div class="row g-3">

<div class="col-12 col-md-4">
<div class="card-ui text-center">
<i class="fa fa-qrcode fa-2x text-warning"></i>
<h3><?php echo $totalQR; ?></h3>
<p>Total QR</p>
</div>
</div>

<div class="col-12 col-md-4">
<div class="card-ui text-center">
<i class="fa fa-users fa-2x text-success"></i>
<h3><?php echo $totalUsers; ?></h3>
<p>Users</p>
</div>
</div>

<div class="col-12 col-md-4">
<div class="card-ui text-center">
<i class="fa fa-calendar fa-2x text-info"></i>
<h3><?php echo date("d M"); ?></h3>
<p>Today</p>
</div>
</div>

</div>

<!-- ACTION BUTTONS -->
<div class="card-ui mt-3 text-center">

<a href="qrgenerate.php" class="btn btn-warning btn-custom">
<i class="fa fa-plus"></i> Generate
</a>

<a href="scan.php" class="btn btn-dark btn-custom">
<i class="fa fa-qrcode"></i> Scan
</a>

<a href="history.php" class="btn btn-info btn-custom">
<i class="fa fa-clock"></i> History
</a>

<a href="profile.php" class="btn btn-success btn-custom">
<i class="fa fa-user"></i> Profile
</a>

</div>

<!-- LIVE ACTIVITY -->
<div class="card-ui mt-3">

<h5>🔴 Live Activity</h5>

<div class="activity-box">

<?php while($row = $activity->fetch_assoc()){ ?>

<div class="activity-item">
    👤 <?php echo $row['name']; ?><br>
    📧 <?php echo $row['email']; ?>
</div>

<?php } ?>

</div>

</div>

</div>

<script>

// DARK MODE TOGGLE
function toggleMode(){
    document.body.classList.toggle("dark");
}

// AUTO REFRESH (LIVE FEED)
setInterval(()=>{
    location.reload();
},5000);

</script>

<?php include "../include/footer.php"; ?>

</body>
</html>