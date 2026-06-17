<?php
include "connection/config.php";

if(isset($_POST['submit'])){

$email = $_POST['email'];
$token = bin2hex(random_bytes(50));
$expire = date("Y-m-d H:i:s", strtotime('+1 hour'));

$conn->query("UPDATE auth_users SET reset_token='$token', reset_expire='$expire' WHERE email='$email'");

echo "<div class='alert alert-success text-center'>
Reset Link: <br>
<a href='reset.php?token=$token'>Click Here to Reset</a>
</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
<div class="col-md-5 mx-auto">
<div class="card shadow p-4">

<h4 class="text-center">Forgot Password</h4>

<form method="post">
<input type="email" name="email" class="form-control mb-3" placeholder="Enter your email" required>
<button name="submit" class="btn btn-danger w-100">Send Reset Link</button>
</form>

</div>
</div>
</div>

</body>
</html>