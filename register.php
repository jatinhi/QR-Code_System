<?php
session_start();
include "../config/config.php";

$error = "";
$success = "";

if (isset($_POST['register'])) {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {

        // 🔎 Check if email already exists
        $check = $conn->prepare("SELECT id FROM auth_users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {

            $error = "Email already registered!";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO auth_users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                $success = "Registration Successful! Redirecting...";
                header("refresh:2;url=login.php");
            } else {
                $error = "Something went wrong!";
            }
        }

    } else {
        $error = "All fields are required!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register - QR System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(135deg,#ff758c,#ff7eb3,#667eea);
    background-size: 300% 300%;
    animation: gradientMove 8s ease infinite;
    font-family: 'Segoe UI', sans-serif;
}

@keyframes gradientMove {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}

/* Navbar */
.navbar{
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(10px);
}
.navbar-brand{
    font-weight:bold;
    font-size:22px;
    color:white !important;
}

/* Register Card */
.register-card{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 40px;
    color: white;
    box-shadow: 0 10px 40px rgba(0,0,0,0.4);
}

.input-group-text{
    border-radius: 10px 0 0 10px;
}

.form-control{
    border-radius: 0 10px 10px 0;
}

.btn-custom{
    background: linear-gradient(45deg,#ffcc00,#ff8800);
    border:none;
    border-radius: 12px;
    font-weight:bold;
    transition:0.3s;
}
.btn-custom:hover{
    transform: scale(1.05);
}

.alert{
    border-radius:12px;
}

</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">QR Generator</a>
    <div class="ms-auto">
        <a class="nav-link d-inline text-white" href="login.php">Login</a>
    </div>
</nav>

<!-- Register Section -->
<div class="container d-flex justify-content-center align-items-center" style="height:90vh;">
    <div class="col-md-5">
        <div class="register-card text-center">

            <h3 class="mb-4">Create Your Account 🚀</h3>

            <?php if($error != ""){ ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>

            <?php if($success != ""){ ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php } ?>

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
                        <i class="fa fa-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control" placeholder="Create Password" required>
                </div>

                <button name="register" class="btn btn-custom w-100 mb-3">
                    Register Now
                </button>

            </form>

            <p>
                Already have an account? 
                <a href="login.php" class="text-warning fw-bold">Login</a>
            </p>

        </div>
    </div>
</div>

</body>
</html>