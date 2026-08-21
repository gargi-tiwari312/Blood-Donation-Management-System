<?php
include("db.php");

$id=$_GET['id'];
$result=mysqli_query($conn,"SELECT * FROM signup WHERE id=$id");
$row=mysqli_fetch_assoc($result);
?>

<h2>Edit Donor</h2>

<form action="update_donor.php" method="post">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
<input type="text" name="blood" value="<?php echo $row['blood']; ?>"><br>
<input type="text" name="gender" value="<?php echo $row['gender']; ?>"><br>
<input type="email" name="email" value="<?php echo $row['email']; ?>"><br>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br>
<input type="text" name="city" value="<?php echo $row['city']; ?>"><br>

<button type="submit">Update</button>
</form>