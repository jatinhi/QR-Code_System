<?php
session_start();

include "../config/config.php";
include "../phpqrcode/qrlib.php";

$PNG_TEMP_DIR = "../temp/";

if(!file_exists($PNG_TEMP_DIR)){
mkdir($PNG_TEMP_DIR);
}

$qrImage = "";

if(isset($_POST['generate'])){

$name   = $_POST['name'];
$email  = $_POST['email'];
$stream = $_POST['stream'];
$size   = $_POST['size'];

$data = "first_name=$name&last_name=&email=$email&stream=$stream";

$fileName = time().".png";

$filePath = $PNG_TEMP_DIR.$fileName;

QRcode::png($data,$filePath,"H",$size);

$stmt = $conn->prepare("INSERT INTO qr_codes(name,email,stream,size,qr_code) VALUES(?,?,?,?,?)");

$stmt->bind_param("sssis",$name,$email,$stream,$size,$fileName);

$stmt->execute();

$qrImage = $filePath;

}
?>

<!DOCTYPE html>
<html>

<head>

<title>QR Code Generator</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#667eea,#764ba2,#6dd5ed);
background-size: 300% 300%;
animation: gradientMove 8s ease infinite;
font-family:'Segoe UI';
height:100vh;
}

@keyframes gradientMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.glass-card{

background:rgba(255,255,255,0.15);

backdrop-filter:blur(20px);

border-radius:25px;

padding:40px;

color:white;

box-shadow:0 10px 40px rgba(0,0,0,0.4);

}

.form-control{

border-radius:10px;

padding:12px;

}

.input-group-text{

background:white;

border-radius:10px 0 0 10px;

}

.btn-generate{

background:linear-gradient(45deg,#ffcc00,#ff8800);

border:none;

border-radius:12px;

font-weight:bold;

transition:0.3s;

}

.btn-generate:hover{

transform:scale(1.05);

}

.qr-box{

background:white;

padding:20px;

border-radius:20px;

display:inline-block;

}

</style>

</head>

<body>

<?php include "../include/header.php"; ?>

<div class="container d-flex justify-content-center align-items-center" style="height:90vh;">

<div class="col-md-5">

<div class="glass-card text-center">

<h3 class="mb-4">🚀 QR Code Generator</h3>

<form method="post">

<div class="input-group mb-3">

<span class="input-group-text">

<i class="fa fa-user"></i>

</span>

<input type="text" name="name" class="form-control" placeholder="Full Name" required>

</div>

<div class="input-group mb-3">

<span class="input-group-text">

<i class="fa fa-envelope"></i>

</span>

<input type="email" name="email" class="form-control" placeholder="Email Address" required>

</div>

<div class="input-group mb-3">

<span class="input-group-text">

<i class="fa fa-graduation-cap"></i>

</span>

<input type="text" name="stream" class="form-control" placeholder="Stream / Course" required>

</div>

<div class="input-group mb-3">

<span class="input-group-text">

<i class="fa fa-qrcode"></i>

</span>

<select name="size" class="form-control">

<option value="4">Small</option>

<option value="6">Medium</option>

<option value="10">Large</option>

</select>

</div>

<button name="generate" class="btn btn-generate w-100">

Generate QR Code

</button>

</form>

<?php if($qrImage!=""){ ?>

<div class="mt-4">

<div class="qr-box">

<img src="<?php echo $qrImage; ?>" width="200">

</div>

<br><br>

<a href="<?php echo $qrImage; ?>" download class="btn btn-success">

<i class="fa fa-download"></i> Download QR

</a>

</div>

<?php } ?>

</div>

</div>

</div>

</body>
</html>