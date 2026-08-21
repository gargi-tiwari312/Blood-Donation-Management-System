<?php
session_start();

$email = $_POST['email'];
$pass = $_POST['password'];

$conn = new mysqli("localhost","root","","bloodsystem");

$sql = "SELECT * FROM signup WHERE email='$email' AND password='$pass'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

    $_SESSION['email'] = $email;

    header("Location: index.html");

} else {
    echo "<script>alert('Invalid Login'); window.location='login.html';</script>";
}
?>