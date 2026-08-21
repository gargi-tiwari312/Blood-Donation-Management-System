<?php
include("db.php");

$id=$_POST['id'];

mysqli_query($conn,"UPDATE signup SET
name='$_POST[name]',
blood='$_POST[blood]',
gender='$_POST[gender]',
email='$_POST[email]',
phone='$_POST[phone]',
city='$_POST[city]'
WHERE id=$id");

header("Location: admin_dashboard.php");
?>