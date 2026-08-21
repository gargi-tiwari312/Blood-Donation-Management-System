<?php

$n = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$servername="localhost";
$username="root";
$password="";
$dbname="bloodsystem";
$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "successful";
}
$sql = "INSERT INTO contact(name,email,message)
VALUES('$n','$email','$message')";

if(mysqli_query($conn,$sql)){
    echo "data inserted successfully";
}
else {
    echo "data not inserted";
}
$conn->close();      

?>