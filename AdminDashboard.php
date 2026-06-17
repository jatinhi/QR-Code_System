<?php
session_start();
include "../config/config.php";

if($_SESSION['role'] != 'admin'){
    header("Location: ../user/login.php");
    exit();
}

$totalUsers = $conn->query("SELECT COUNT(*) as t FROM auth_users")->fetch_assoc()['t'];
$totalQR = $conn->query("SELECT COUNT(*) as t FROM qr_codes")->fetch_assoc()['t'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#111;color:white;">

<div class="container py-5">

<h2>👑 Admin Dashboard</h2>

<div class="row mt-4">

<div class="col-md-4">
<div class="card p-3 text-center">
<h3><?php echo $totalUsers; ?></h3>
<p>Total Users</p>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 text-center">
<h3><?php echo $totalQR; ?></h3>
<p>Total QR Codes</p>
</div>
</div>

</div>

<div class="mt-4">

<a href="users.php" class="btn btn-warning">Manage Users</a>
<a href="qr_list.php" class="btn btn-info">Manage QR</a>
<a href="../auth/logout.php" class="btn btn-danger">Logout</a>

</div>

</div>

</body>
</html>