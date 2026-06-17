<?php
session_start();
include "../config/config.php";

$error = "";

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM auth_users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

$user = $result->fetch_assoc();

if(password_verify($password,$user['password'])){

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    // ROLE BASED REDIRECT
    if($user['role'] == 'admin'){
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/index.php");
    }
    exit();
}

}else{
$error = "User Not Found";
}

}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#667eea,#764ba2);
    font-family: 'Segoe UI', sans-serif;
}
.navbar{
    background: rgba(0,0,0,0.7);
}
.card{
    border-radius:20px;
    backdrop-filter: blur(10px);
}
.btn-custom{
    background:#764ba2;
    color:white;
    border:none;
}
.btn-custom:hover{
    background:#5a3c91;
}
</style>
</head>

<body>

<!-- LOGIN CARD -->
<div class="container d-flex justify-content-center align-items-center vh-100">
<div class="col-md-4">
<div class="card shadow p-4 bg-white">

<h3 class="text-center mb-3 fw-bold">Welcome Back 👋</h3>

<?php if($error != ""){ ?>
<div class="alert alert-danger text-center">
    <?php echo $error; ?>
</div>
<?php } ?>

<form method="post">
    <input type="email" name="email" class="form-control mb-3" placeholder="Enter Email" required>

    <input type="password" name="password" class="form-control mb-3" placeholder="Enter Password" required>

    <button name="login" class="btn btn-custom w-100">Login</button>
</form>

<p class="text-center mt-3">
Don't have account? <a href="register.php">Register</a>
</p>

</div>
</div>
</div>

</body>
</html>