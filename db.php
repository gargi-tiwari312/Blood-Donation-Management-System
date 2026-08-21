<?php
$conn = new mysqli("localhost","root","","bloodsystem");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>