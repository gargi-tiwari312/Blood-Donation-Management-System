<?php
session_start();

if(!isset($_SESSION['email'])){
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost","root","","bloodsystem");

$city = $_POST['city'];
$blood = $_POST['blood'];

$sql = "SELECT * FROM signup WHERE city='$city' AND blood='$blood'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){
        echo "Name: ".$row['name']."<br>";
        echo "Blood: ".$row['blood']."<br>";
        echo "City: ".$row['city']."<br>";
        echo "Phone: ".$row['phone']."<br><hr>";
    }

}else{
    echo "No donor found";
}
?>