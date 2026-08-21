<?php
include("db.php");

$name=$_POST['name'];
$blood=$_POST['blood'];
$gender=$_POST['gender'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$city=$_POST['city'];

mysqli_query($conn,"INSERT INTO signup(name,blood,gender,email,phone,city)
VALUES('$name','$blood','$gender','$email','$phone','$city')");

header("Location: admin_dashboard.php");
?>