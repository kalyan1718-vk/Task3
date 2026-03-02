<?php
include "config.php";

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
$user=mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name=$_POST['name'];
$email=$_POST['email'];

mysqli_query($conn,"UPDATE users SET name='$name',email='$email' WHERE id=$id");

header("Location:view_users.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Edit User</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo $user['name']; ?>">

<input type="email" name="email" value="<?php echo $user['email']; ?>">

<button name="update">Update</button>

</form>

</div>

</body>
</html>