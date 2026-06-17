<?php
session_start();
include "../config/config.php";

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM auth_users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update profile
if(isset($_POST['update'])){
    $name = trim($_POST['name']);

    if(!empty($name)){
        $stmt = $conn->prepare("UPDATE auth_users SET name=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
        $stmt->execute();

        $_SESSION['name'] = $name;

        header("Location: profile.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background: linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
}
.card{
    border-radius:15px;
}
</style>
</head>

<body>

<div class="container py-5">
<div class="col-md-6 mx-auto">

<div class="card shadow p-4">

<h3 class="text-center mb-4">👤 My Profile</h3>

<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success">Profile updated successfully!</div>
<?php } ?>

<form method="post">

<label class="fw-bold">Name</label>
<input type="text" name="name" class="form-control mb-3" 
value="<?php echo htmlspecialchars($user['name']); ?>" required>

<label class="fw-bold">Email</label>
<input type="email" class="form-control mb-3" 
value="<?php echo htmlspecialchars($user['email']); ?>" readonly>

<button name="update" class="btn btn-primary w-100 mb-2">
    Update Profile
</button>

<a href="index.php" class="btn btn-secondary w-100 mb-2">
    Back to Dashboard
</a>

<a href="logout.php" class="btn btn-danger w-100">
    Logout
</a>

</form>

</div>
</div>
</div>

</body>
</html>