<?php
session_start();
include "../config/config.php";
?>

<!DOCTYPE html>
<html>

<head>

<title>QR Code List</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#667eea,#764ba2);
font-family:Segoe UI;
}

.list-card{
background:white;
border-radius:20px;
padding:30px;
box-shadow:0 10px 40px rgba(0,0,0,0.3);
}

.qr-img{
border-radius:10px;
}

</style>

</head>

<body>

<?php include "../include/header.php"; ?>

<div class="container mt-5">

<div class="list-card">

<h3 class="mb-4 text-center">📋 QR Code List</h3>

<input type="text" id="search" class="form-control mb-3" placeholder="Search Name or Email">

<table class="table table-bordered table-hover text-center">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Stream</th>
<th>QR Code</th>
<th>Download</th>
<th>Delete</th>
</tr>

</thead>

<tbody id="qrTable">

<?php

$query = $conn->query("SELECT * FROM qr_codes ORDER BY id DESC");

while($row = $query->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['stream']; ?></td>

<td>

<img src="../temp/<?php echo $row['qr_code']; ?>" width="70" class="qr-img">

</td>

<td>

<a href="../temp/<?php echo $row['qr_code']; ?>" download class="btn btn-success btn-sm">

<i class="fa fa-download"></i>

</a>

</td>

<td>

<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">

<i class="fa fa-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script>

document.getElementById("search").addEventListener("keyup", function(){

let value = this.value.toLowerCase();

let rows = document.querySelectorAll("#qrTable tr");

rows.forEach(function(row){

row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";

});

});

</script>

</body>
</html>