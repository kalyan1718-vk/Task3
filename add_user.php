<?php
include "config.php";

if(isset($_POST['submit'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users(name,email,password) VALUES('$name','$email','$password')");

header("Location:view_users.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Add User</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="submit">Add User</button>

</form>

</div>

</body>
</html>