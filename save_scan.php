<?php
include "../config/config.php";

if(isset($_POST['first_name'])){

$first_name = $_POST['first_name'];
$last_name  = $_POST['last_name'];
$email      = $_POST['email'];
$stream     = $_POST['stream'];

$stmt = $conn->prepare("INSERT INTO qr_scans(first_name,last_name,email,stream) VALUES(?,?,?,?)");

$stmt->bind_param("ssss",$first_name,$last_name,$email,$stream);

$stmt->execute();

echo "Saved";

}
?>