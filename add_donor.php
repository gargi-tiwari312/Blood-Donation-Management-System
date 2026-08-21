<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.html");
}
?>

<h2>Add Donor</h2>

<form action="insert_donor.php" method="post">
<input type="text" name="name" placeholder="Name" required><br>
<input type="text" name="blood" placeholder="Blood Group"><br>
<input type="text" name="gender" placeholder="Gender"><br>
<input type="email" name="email"><br>
<input type="text" name="phone"><br>
<input type="text" name="city"><br>
<button type="submit">Add</button>
</form>