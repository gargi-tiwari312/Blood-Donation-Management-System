<?php
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

if($email == "nikitagargi300@gmail.com" && $password == "nikita123"){
    $_SESSION['admin'] = $email;
    header("Location: admin_dashboard.php");
} else {
    echo "<script>alert('Invalid Login'); window.location='admin_login.html';</script>";
}
?>