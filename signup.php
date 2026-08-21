<?php

$n = $_POST['name'];
$blood = $_POST['blood'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$city = $_POST['city'];
$pass = $_POST['password'];

$conn = new mysqli("localhost","root","","bloodsystem");

if($conn->connect_error){
    die("Connection failed");
}

$sql = "INSERT INTO signup(name,blood,gender,email,phone,city,password)
VALUES('$n','$blood','$gender','$email','$phone','$city','$pass')";

if(mysqli_query($conn,$sql)){
    header("Location: login.html");
} else {
    echo "Error";
}

$conn->close();
?>