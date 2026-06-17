<?php
session_start();
include "../config/config.php";


// PROTECT PAGE
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

// FETCH DATA
$result = $conn->query("SELECT * FROM qr_codes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>QR History</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
}

.card{
    border-radius:20px;
}

.btn{
    border-radius:30px;
}
</style>

</head>

<body>

<div class="container py-5">

<h3 class="text-center mb-4">📜 QR Code History</h3>

<div class="row">

<?php if($result->num_rows > 0){ ?>

<?php while($row = $result->fetch_assoc()){ ?>

<div class="col-12 col-md-4 mb-4">

<div class="card shadow border-0">
<div class="card-body text-center">

<h5 class="fw-bold text-dark"><?php echo $row['name']; ?></h5>
<p class="text-muted small mb-1"><?php echo $row['email']; ?></p>
<p class="text-muted small mb-2"><?php echo $row['stream']; ?></p>

<?php 
$imagePath = "../temp/" . $row['qr_code'];

if(!empty($row['qr_code']) && file_exists($imagePath)){
?>

<img src="<?php echo $imagePath; ?>" class="img-fluid mb-3" style="max-height:200px;">

<!-- BUTTONS -->
<div class="d-flex justify-content-center gap-2">

<!-- DOWNLOAD -->
<a href="<?php echo $imagePath; ?>" download class="btn btn-primary btn-sm">
    ⬇ Download
</a>

<!-- DELETE -->
<a href="delete_qr.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure to delete this QR?')">
   🗑 Delete
</a>

</div>

<?php } else { ?>

<p class="text-danger">QR Image Not Found</p>

<?php } ?>

</div>
</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="col-12 text-center">
<p>No QR Codes Found</p>
</div>

<?php } ?>

</div>

</div>

</body>
</html>