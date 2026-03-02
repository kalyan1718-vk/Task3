<?php
include "config.php";

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";
mysqli_query($conn,$sql);

echo "<script>alert('Registration Successful')</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Enter Name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button name="register">Register</button>

</form>

<p>Already have account? <a href="login.php">Login</a></p>

</div>

</body>
</html>