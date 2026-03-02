<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<p>You have successfully logged in.</p>

<a href="view_users.php">Manage Users</a>

<br><br>

<a class="logout" href="logout.php">Logout</a>

</div>

</body>
</html>
