<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.html");
}

include("db.php");

$result = mysqli_query($conn,"SELECT * FROM signup");
$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="dashboard.css">
</head>

<body>

<div class="sidebar">
    <h2>Blood System</h2>
    <a href="#">Dashboard</a>
    <a href="add_donor.php">Add Donor</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="topbar">
    <h3>Welcome Admin</h3>
    <span><?php echo $_SESSION['admin']; ?></span>
</div>

<div class="card">
    <h2><?php echo $total; ?></h2>
    <p>Total Donors</p>
</div>

<a href="add_donor.php" class="add-btn">+ Add Donor</a>

<table>
<tr>
<th>Name</th>
<th>Blood</th>
<th>Gender</th>
<th>Email</th>
<th>Phone</th>
<th>City</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['blood']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['city']; ?></td>

<td>
<a href="edit_donor.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete_donor.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>